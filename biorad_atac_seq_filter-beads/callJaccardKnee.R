library(kneecallr)
library(data.table)
library(ggplot2)
library(cowplot)
library(dplyr)

args <- commandArgs(TRUE)

df <- fread(args[1], col.names=c("sample", "count"))

knee <- kneecallr::callKnee(df)

#if a small number of merges occur and there are multiple local minima, try to pick a new one
if(knee$num_accepted_samples < 500 & length(knee$local_mins) > 1)
{
	#filter down local minima to try to those that
	#are to the right of peak in density distribution; is there a dplyr for vectors?!
	newMinima <- knee$local_mins[which(knee$local_mins > which(knee$density$y == max(knee$density$y)))]
	newMinima <- newMinima[which(newMinima < knee$local_min)]
	
	if(!length(newMinima) == 0)
	{

		if(length(newMinima) == 1)
		{
			knee$local_min <- newMinima
			local_min <- newMinima
		}else{
			altThresh <- data.frame(minimum=newMinima,
									threshold=sapply(newMinima, function(x) 10^knee$density$x[x]),
									samples=sapply(newMinima, function(x) sum(df$count > 10^knee$density$x[x])))

			#if a narrow range of minima exist, choose the most permissive merge threshold
			if ((min(altThresh$samples) / max(altThresh$samples)) >= 0.9)
			{
				local_min <- min(altThresh$minimum)
			} else {
				#a broad range of minima exist, choose the least permissive merge threshold
				local_min <- max(altThresh$minimum)
			}
		}

		if(local_min != -Inf)
		{
			knee$local_min <- local_min
			knee$threshold <- 10^knee$density$x[local_min]
			knee$num_accepted_samples <- sum(df$count > knee$threshold)
		}
	}
}

jaccardReport <- data.frame(threshold = knee$threshold, merges = knee$num_accepted_samples)

write.table(jaccardReport, paste0(args[2],"/threshold.csv"), sep=",", row.names=F, col.names=F, quote=F)

getLocalMinCounts = function(called_data, knee) {
    local_min_counts <- sapply(knee$local_mins, function(x) {
        length(dplyr::filter(called_data, count > 10^knee$density$x[x])$sample)
    })
    # local_min_count <- local_min_counts[which(knee$local_mins == knee$local_min)]
    return(local_min_counts)
}

local_min_counts <- getLocalMinCounts(df, knee)

#downsample data frame for plotting
df$rank <- frank(-df$count) 
df %>% group_by(count) %>% summarise(points = min(rank)) -> df2
pointColors <- c(rep("black", sum(df2$count < knee$threshold)), rep("blue", sum(df2$count >= knee$threshold)))
line_colors <- rep("pink", length(knee$local_mins))
line_colors[knee$local_mins == knee$local_min] <- "blue"
line_thresh <- rep("Rejected", length(local_min_counts))
line_thresh[knee$local_mins == knee$local_min] <- "Selected"
line_tbl <- dplyr::tibble(x = local_min_counts, int = line_thresh, d = line_colors)

samplePlot <- ggplot(df2, aes(x=points, y=count)) + geom_point(colour = pointColors) + 
  theme_classic() + 
  ylab("Jaccard index") + 
  xlab("Bead pairs in rank-descending order") +
  annotation_logticks() +
  scale_x_log10(breaks=c(1,c(1,10) %o% 10^(1:nchar(trunc(max(df2$points)))-1)), labels=c(1,c(1,10) %o% 10^(1:nchar(trunc(max(df2$points)))-1))) +
  scale_y_log10(breaks = scales::trans_breaks("log10", function(x) 10^x), labels = scales::trans_format("log10", scales::math_format(10^.x)))

for (row in 1:nrow(line_tbl)) {
        samplePlot <- samplePlot + ggplot2::geom_vline(mapping = ggplot2::aes_(xintercept = line_tbl$x[row],
            color = line_tbl$int[row]))
    }

samplePlot <- samplePlot + ggplot2::scale_color_manual(name = "knee",
        values = c(Rejected = "pink", Selected = "blue"))

densityPlot <- kneecallr::plotCountDensity(knee) + theme_classic() + ylab("Density") + xlab("Jaccard index (log10)")

cp <- cowplot::plot_grid(densityPlot, samplePlot, nrow=1)
title <- ggdraw() + draw_label(paste("Jaccard index =", signif(knee$threshold, 3), "/",  knee$num_accepted_samples, "merges"), fontface='bold')
pg <- plot_grid(title, cp, ncol=1, rel_heights=c(0.1, 1))
ggsave(pg, filename=paste0(args[2],"/jaccard_kneeCurve.png"), width=16, height=8)
