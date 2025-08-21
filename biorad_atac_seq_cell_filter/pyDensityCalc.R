library(dplyr)
library(ggplot2)
library(cowplot)
library(scales)

comArgs=commandArgs(TRUE)
outDir=comArgs[2]
type=comArgs[4]
expect_cells=comArgs[5]
if(expect_cells=="NULL") { expect_cells = NULL } else { expect_cells = as.numeric(expect_cells) }
cell_number=comArgs[6]
if(cell_number=="NULL") { cell_number = NULL } else { cell_number = as.numeric(cell_number) }

if(!is.null(cell_number) & !is.null(expect_cells)) { stop("Exact and expected cell counts entered. Pick one or the other and retry.") }

if(!dir.exists(outDir))
{
  dir.create(outDir)
}
df <- read.csv(comArgs[1], header=F, col.names=c("barcode","count")) %>% arrange(-count)

counts <- df$count
thresh <- 0.001 * max(counts)
counts_thresh <- counts[counts>thresh]
log_counts <- log10(counts_thresh)

write.table(file=paste0(outDir,"/log_counts.tsv"),log_counts, row.names=F, col.names=F, quote=F)

xx_values <- 10000
xx <- seq(min(log_counts), max(log_counts), length.out=xx_values)

#python for density calculation
dens <- system2("python2", args=c("/kneeCaller.py",paste0(outDir,"/log_counts.tsv"),paste0(outDir,"/local_mins.csv"),paste0(outDir,"/local_maxs.csv"),paste0(outDir,"/density.csv")), stdout=TRUE)

#import files from density calculation
local_mins <- read.table(paste0(outDir,"/local_mins.csv"))$V1+1
local_maxs <- read.table(paste0(outDir,"/local_maxs.csv"))$V1+1
dens <- read.table(paste0(outDir,"/density.csv"))$V1
local_mins_counts <- vector()

#select local minimum threshold
if(!is.null(cell_number))
{
  threshold <- counts[cell_number]
  local_min_approx <- which(xx > log10(threshold))[1]

}else if(length(local_mins)==1){

	local_min <- local_mins
  local_mins_counts <- sum(counts > 10^xx[local_min])

}else if(type=="drops" & is.null(expect_cells)){

  #get highest local maximum; can just take the peak of the density distribution
  maxMax <- local_maxs[which(dens[local_maxs]==max(dens[local_maxs]))]

  #if no local minima are left of the maxMax, cell-free droplets likely exist
  if(!any(local_mins < maxMax))
  {
    #if that's the case, pick the first threshold to the right of the maxMax
    local_min <- local_mins[min(which(local_mins > maxMax))]
  }else{
    #otherwise get the local min furthest to the left of the maxMax
    local_min <- local_mins[min(which(local_mins < maxMax))]
  }

  local_mins_counts <- sapply(local_mins, function(x) sum(counts > 10^xx[x]))

}else{

  for(poss_local_min in rev(local_mins))
  {
    Selected_threshold <- sum(counts > 10^xx[poss_local_min])
    local_mins_counts <- c(local_mins_counts, Selected_threshold)

    if(!exists("local_min"))
    {
      if(!is.null(expect_cells))
      {
        if(Selected_threshold > expect_cells * 0.1 & Selected_threshold <= expect_cells)
        {
          local_min = poss_local_min
        }
      }else{
        if(poss_local_min >= 0.2 * xx_values & max(log_counts) - xx[poss_local_min] > 0.1 || xx[poss_local_min] < max(log_counts) / 2) #very permissive...
        {
          local_min <- poss_local_min
        }
      }
    }
  }
}

if(exists("local_min"))
{
  threshold <- 10^xx[local_min]
}

if(!is.null(cell_number) || exists("local_min"))
{
  df %>% filter(count >= threshold) %>% dplyr::select(barcode) -> final_barcodes
}

#make density plot
if(is.null(cell_number))
{
  densPlot <- data.frame(x=xx,y=dens)
  lineColors <- rep("gray",length(local_mins))
  lineColors[local_mins==local_min] <- "green"
  dp <- ggplot(densPlot) + geom_line(aes(x=x,y=y)) + ylab("Density") + xlab("Count per barcode (log10)") + geom_vline(xintercept = xx[local_mins], colour=lineColors)
}else{
  densPlot <- data.frame(x=xx,y=dens)
  dp <- ggplot(densPlot) + geom_line(aes(x=x,y=y)) + ylab("Density") + xlab("Count per barcode (log10") + geom_vline(xintercept = xx[local_min_approx], colour="green")
}

#make knee plot
cs <- cumsum(counts)
kneePlot <- data.frame(x=1:length(counts),y=cs)
kp <- ggplot(kneePlot) + geom_line(aes(x=x,y=y)) + ylab("Cumulative read count") + xlab("Barcode rank")

if(!is.null(cell_number))
{
  kp <- kp + geom_vline(xintercept = cell_number, colour="green")
}else if(!exists("local_min"))
{
  kp <- kp + geom_vline(xintercept=local_mins_counts, colour="gray")
}else{
  lineColors <- rep("gray",length(local_mins))
  lineColors[local_mins==local_min] <- "green"
  kp <- kp + geom_vline(xintercept=local_mins_counts, colour=lineColors)
}

#make cell barcode counts plot
df$rank <- 1:nrow(df)
y1 <- floor(log10(range(df$count)))
if(y1[1]==-Inf){y1[1]=0}
pow <- seq(y1[1], y1[2]+1)
ticksat.y <- as.vector(sapply(pow, function(p) (1:10)*10^p))

x1 <- floor(log10(range(df$rank)))
if(x1[1]==-Inf){x1[1]=0}
pow <- seq(x1[1], x1[2]+1)
ticksat.x <- as.vector(sapply(pow, function(p) (1:10)*10^p))

##initialize empty plot
bcp0 <- ggplot(df, aes(x=rank,y=counts)) +
  scale_y_log10(breaks=ticksat.y, labels=as.integer(ticksat.y)) +
  scale_x_log10(breaks=ticksat.x, labels=as.integer(ticksat.x)) +
  theme(axis.text.x=element_text(angle=90)) +
  xlab("Barcode in rank-descending order") +
  ylab("Reads per barcode")

if(!is.null(cell_number))
{
  pointColors <- c(rep("green",cell_number),rep("black",nrow(df)-cell_number))
  bcpx <- bcp0 +
    geom_vline(
      aes(xintercept = cell_number, linetype=Threshold),
      colour="green",
      data = data.frame(x=cell_number,Threshold="Selected")) +
    geom_point(colour=pointColors)

}else if(!exists("local_min")){
  bcpx <- bcp0 +
    geom_vline(
      aes(xintercept=local_mins_counts, linetype=Threshold),
      colour="gray",
      data = data.frame(x=local_mins_counts,Threshold="Rejected")) +
    geom_point()
}else{
	if(length(local_mins)==1)
	{
		local_min_count <- local_mins_counts
	}else{
		local_min_count <- local_mins_counts[which(local_mins==local_min)]
	}
  pointColors <- c(rep("green",local_min_count),rep("black",nrow(df)-local_min_count))
  lineColors <- rep("gray",length(local_mins))
  lineColors[local_mins==local_min] <- "green"
  lineThresh <- rep("Rejected",length(local_mins_counts))
  lineThresh[local_mins==local_min] <- "Selected"
  linedf <- data.frame(x=local_mins_counts, int=lineThresh, d=lineColors)

  bcpx <- ggplot(df, mapping = aes(x=rank,y=counts)) +
    scale_y_log10(breaks=ticksat.y, labels=as.integer(ticksat.y)) +
    scale_x_log10(breaks=ticksat.x, labels=as.integer(ticksat.x)) +
    theme(axis.text.x=element_text(angle=90)) +
    xlab("Barcode in rank-descending order") +
    ylab("Reads per barcode") + geom_point(colour=pointColors)

  for(row in 1:nrow(linedf))
  {
    bcpx <- bcpx + geom_vline(mapping = aes_(xintercept=linedf$x[row],color=linedf$int[row]))
  }

  bcpx <- bcpx + scale_color_manual(name="Threshold", values = c(Rejected="gray",Selected="green"))
}

#outputs

##plot
#cowplot::ggsave(cowplot::plot_grid(dp, kp, bcpx, nrow = 1), filename=paste0(outDir,"/kneeCurve.png"), width=24, height=8)

## plot

cp <- cowplot::plot_grid(dp, kp, bcpx, nrow = 1)
if(!is.null(cell_number))
{
  title <- ggdraw() + draw_label(paste(comArgs[3],"Knee Threshold =", cell_number, "cells"), fontface='bold')
}else{
  title <- ggdraw() + draw_label(paste(comArgs[3],"Knee Threshold =", local_mins_counts[which(local_mins==local_min)], "cells") , fontface='bold')
}

pg <- plot_grid(title,cp,ncol=1,rel_heights=c(0.1,1))
ggsave(pg, filename=paste0(outDir,"/kneeCurve.png"), width=24, height=8)

##threshold report
if(!is.null(cell_number))
{
  outRep <- data.frame(threshold=cell_number,action="Selected")
}else if(!exists("local_min")){
  outRep <- data.frame(threshold=local_mins_counts,action=rep("Rejected",length(local_mins_counts)))
}else{
  act <- lineThresh
  outRep <- data.frame(threshold=local_mins_counts,action=act)
}
write.table(outRep,file=paste0(outDir,"/thresholds.csv"),sep=",",quote=F,row.names=F,col.names=T)

##above-knee barcodes
if(!is.null(cell_number))
{
  write.table(df %>% filter(rank<=cell_number), file=paste0(outDir,"/aboveKneeBarcodes.csv"),sep=",",row.names=F,col.names=T,quote=F)
  write.table(df %>% filter(rank>cell_number), file=paste0(outDir,"/belowKneeBarcodes.csv"),sep=",",row.names=F,col.names=T,quote=F)

  dfn <- df %>% filter(rank<=cell_number)
  strLen <- length(strsplit(as.character(dfn[,1]),split="_")[[1]])

  bapDropSize <- table(as.numeric(gsub("N","",unlist(lapply(strsplit(as.character(dfn[,1]),split="_"),'[[',strLen)))))

  dfn$n <- as.factor(as.numeric(gsub("N","",unlist(lapply(strsplit(as.character(dfn[,1]),split="_"),'[[',strLen)))))

  dfn$beads <- cut(as.numeric(dfn$n), breaks=c(-Inf,1,Inf), labels=c("single","multiple"))

  bp <- ggplot(dfn, aes(x=n,y=count)) + geom_boxplot(aes(x=n)) + xlab("Beads per Drop") + ylab("Unique Fragments")
  ggsave(bp, filename=paste0(outDir, "/fragsByBeadsPerDropDist.png"))

  bp2 <- ggplot(dfn, aes(x=beads,y=count)) + geom_boxplot(aes(x=beads)) + xlab("Beads per Drop") + ylab("Unique Fragments")
  ggsave(bp2, filename=paste0(outDir, "/fragsByBeadsPerDropBin.png"))

  write.table(dfn %>% group_by(n) %>% summarise(medianFragCount=median(count),meanFragCount=mean(count)), file=paste0(outDir,"/fragsByBeadsPerDrop.csv"), row.names=F, col.names=T, sep=",", quote=F)

}else if(!exists("local_min")){

  write.table("No threshold determined.", file=paste0(outDir,"/aboveKneeBarcodes.csv"),sep=",",row.names=F,col.names=T)

}else{
  write.table(df %>% filter(rank<=local_min_count), file=paste0(outDir,"/aboveKneeBarcodes.csv"),sep=",",row.names=F,col.names=T,quote=F)
  write.table(df %>% filter(rank>local_min_count), file=paste0(outDir,"/belowKneeBarcodes.csv"),sep=",",row.names=F,col.names=T,quote=F)

  dfn <- df %>% filter(rank<=local_min_count)

  strLen <- length(strsplit(as.character(dfn[,1]),split="_")[[1]])

  bapDropSize <- table(as.numeric(gsub("N","",unlist(lapply(strsplit(as.character(dfn[,1]),split="_"),'[[',strLen)))))

  dfn$n <- as.factor(as.numeric(gsub("N","",unlist(lapply(strsplit(as.character(dfn[,1]),split="_"),'[[',strLen)))))

  dfn$beads <- cut(as.numeric(dfn$n), breaks=c(-Inf,1,Inf), labels=c("single","multiple"))

  bp <- ggplot(dfn, aes(x=n,y=count)) + geom_boxplot(aes(x=n)) + xlab("Beads per Drop") + ylab("Unique Fragments")
  ggsave(bp, filename=paste0(outDir, "/fragsByBeadsPerDropDist.png"))

  bp2 <- ggplot(dfn, aes(x=beads,y=count)) + geom_boxplot(aes(x=beads)) + xlab("Beads per Drop") + ylab("Unique Fragments")
  ggsave(bp2, filename=paste0(outDir, "/fragsByBeadsPerDropBin.png"))

  write.table(dfn %>% group_by(n) %>% summarise(medianFragCount=median(count),meanFragCount=mean(count)), file=paste0(outDir,"/fragsByBeadsPerDrop.csv"), row.names=F, col.names=T, sep=",", quote=F)
}
