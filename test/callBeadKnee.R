library(kneecallr)
library(data.table)
library(ggplot2)
library(dplyr)
library(cowplot)
suppressPackageStartupMessages(library(argparse))

parser <- ArgumentParser()
parser$add_argument("barcode_quants", nargs=1, help="Path to barcode quants csv.")
parser$add_argument("-o", "--output_directory", type="character", default=getwd(), help="Directory to write output files. [Default: Current working directory]")
parser$add_argument("-bt", "--bead_threshold", type="character", default=NULL, help="An integer value of beads to pass through. Takes the top bt beads; supersedes --ft [Default: NULL]")
parser$add_argument("-ft", "--frag_threshold", type="character", default=NULL, help="An integer value for the fragment threshold. Passes through all beads with at least ft fragments. [Default: NULL]")
parser <- parser$parse_args()

beadsToPass <- if(parser$bead_threshold=="NULL") { beadsToPass = NULL } else { as.numeric(parser$bead_threshold) }
fragmentThreshold <- if(parser$frag_threshold=="NULL") { fragmentThreshold = NULL } else { as.numeric(parser$frag_threshold) }
barcodeQuants <- parser$barcode_quants
outDir <- parser$output_directory

df <- fread(barcodeQuants, col.names=c("sample", "count")) %>% arrange(-count)

knee <- kneecallr::callKnee(df)

#if a bead n is dictated, move knee to that point
if(!is.null(beadsToPass))
{
	knee$threshold <- df$count[beadsToPass]
	knee$local_min <- which(knee$density$x > log10(knee$threshold))[1]
	knee$num_accepted_samples <- beadsToPass
	knee$local_mins <- sort(unique(c(knee$local_mins, knee$local_min)))
}

#if a fragment threshold is dictated, move knee to that point; note that bead threshold supersedes
if(is.null(beadsToPass) & !is.null(fragmentThreshold))
{
	knee$threshold <- df$count[which(df$count<=fragmentThreshold)[1]]
	knee$local_min <- which(knee$density$x > log10(knee$threshold))[1]
	knee$num_accepted_samples <- which(df$count<=fragmentThreshold)[1]
	knee$local_mins <- sort(unique(c(knee$local_mins, knee$local_min)))
}

#sanity check the knee call if done automatically: need > 200 beads passed
if(!is.null(beadsToPass) & knee$num_accepted_samples < 200)
{
	#filter down local minima to try to those that
	#are to the right of peak in density distribution; is there a dplyr for vectors?!
	newMinima <- knee$local_mins[which(knee$local_mins > which(knee$density$y == max(knee$density$y)))]
	newMinima <- newMinima[which(newMinima < knee$local_min)]

	#if there's just one local min remaining, use that one
	#otherwise move from top-down to meet criteria
	if(length(newMinima) == 1)
	{
		knee$local_min <- newMinima
		knee$threshold <- 10^knee$density$x[newMinima]
		knee$num_accepted_samples <- sum(df$count > 10^knee$density$x[newMinima])
	}else{
		altThresh <- data.frame(minimum=newMinima,
								threshold=sapply(newMinima, function(x) 10^knee$density$x[x]),
								samples=sapply(newMinima, function(x) sum(df$count > 10^knee$density$x[x])))
		local_min <- altThresh %>% filter(threshold > 1000) %>% filter(samples < 100000)
		local_min <- max(local_min$minimum)
		if(local_min != -Inf)
		{
			knee$local_min <- local_min
			knee$num_accepted_samples <- altThresh$samples[which(altThresh$minimum==local_min)]
			knee$threshold <- altThresh$threshold[which(altThresh$minimum==local_min)]
		}
	}

}

sample_count_density_x <- 10^(knee$density$x)

thresholds <- sample_count_density_x[knee$local_mins]

#countThresholds <- knee$filtered_data$count > thresholds
lineThresh <- rep("Rejected", length(knee$local_mins))
lineThresh[knee$local_mins==knee$local_min] <- "Selected"

tbl <- data.frame(threshold=rev(unlist(lapply(thresholds, function(x) sum(knee$filtered_data$count > x)))), action=rev(lineThresh))

write.table(tbl, paste0(outDir,"/thresholds.csv"), sep=",", row.names=F, col.names=T, quote=F)

samplePlot <- kneecallr::plotSampleCounts(df,knee) + theme_classic() + ylab("Reads per barcode") + xlab("Barcodes in rank-descending order") + 
	annotation_logticks() + 
	scale_x_log10(breaks=c(1,c(1,10) %o% 10^(1:nchar(trunc(nrow(df)))-1)), labels=c(1,c(1,10) %o% 10^(1:nchar(trunc(nrow(df)))-1))) +
	scale_y_log10(breaks=c(1,c(1,10) %o% 10^(1:nchar(trunc(max(df$count))))), labels=c(1,c(1,10) %o% 10^(1:nchar(trunc(max(df$count))))))

densityPlot <- kneecallr::plotCountDensity(knee) + theme_classic() + ylab("Density") + xlab("Count per barcode (log10)")

kneePlot <- kneecallr::plotKnee(df,knee) + theme_classic() + ylab("Cumulative read count") + xlab("Barcode rank")

write.table(knee$filtered_data %>% filter(count >= knee$threshold) %>% arrange(-count), paste0(outDir,"/aboveKneeBarcodes.csv"), sep=",", row.names=F, col.names=T, quote=F)

cp <- cowplot::plot_grid(densityPlot, kneePlot, samplePlot, nrow=1)
title <- ggdraw() + draw_label(paste("Bead knee threshold =", signif(knee$threshold, 3), "fragments /", knee$num_accepted_samples, "beads"), fontface='bold')
pg <- plot_grid(title, cp, ncol=1, rel_heights=c(0.1, 1))
ggsave(pg, filename=paste0(outDir,"/bead_kneeCurve.png"), width=24, height=8)

saveRDS(knee, file=paste0(outDir,"/bead_kneeCall.rds"))
