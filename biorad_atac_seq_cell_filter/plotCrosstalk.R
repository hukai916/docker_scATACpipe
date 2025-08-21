library(ggplot2)
library(dplyr)
options(warn=-1)
comArgs <- commandArgs(TRUE)
dataDir <- comArgs[1]

hg19_reads <- read.csv(paste0(dataDir,"/hg19_reads.csv"), header=F)
mm10_reads <- read.csv(paste0(dataDir,"/mm10_reads.csv"), header=F)
aboveKneeBc <- read.csv(paste0(dataDir,"/aboveKneeBarcodes.csv"), header=T)

crosstalk <- merge(hg19_reads,mm10_reads,by="V1",all.x=TRUE,all.y=TRUE)
crosstalk[is.na(crosstalk)] <- 0
names(crosstalk) <- c("barcode","hg19","mm10")
crosstalk <- crosstalk %>% filter(barcode %in% aboveKneeBc$barcode) %>% mutate(pct.hg19=hg19/(hg19+mm10)) %>% mutate(pct.mm10=mm10/(hg19+mm10))

crosstalk$cellType <- cut(crosstalk$pct.hg19, breaks=c(-Inf,0.15,0.85,Inf), labels=c("mm10","mixed","hg19"))

mouseCells <- sum(crosstalk$cellType=="mm10")
humanCells <- sum(crosstalk$cellType=="hg19")
mixedCells <- sum(crosstalk$cellType=="mixed")
if(any(humanCells==0,mouseCells==0))
{
	cellPurity <- 100
}else{
	humanReadsInHumanCells <- sum(crosstalk %>% filter(cellType=="hg19") %>% select(hg19))
	mouseReadsInMouseCells <- sum(crosstalk %>% filter(cellType=="mm10") %>% select(mm10))
	humanReadsInMouseCells <- sum(crosstalk %>% filter(cellType=="mm10") %>% select(hg19))
	mouseReadsInHumanCells <- sum(crosstalk %>% filter(cellType=="hg19") %>% select(mm10))

	cellPurity <- signif((humanReadsInHumanCells + mouseReadsInMouseCells) / (humanReadsInHumanCells + mouseReadsInMouseCells + humanReadsInMouseCells + mouseReadsInHumanCells) * 100, 3)
}

df <- data.frame(Mouse_cells=mouseCells,
Human_cells=humanCells, 
Mixed_cells=mixedCells,
Crosstalk=paste(signif(mixedCells/(humanCells+mouseCells+mixedCells) * 100,3), "%"),
Cell_purity=cellPurity)

write.table(df,file=paste0(dataDir,"/crosstalk.csv"),sep=",",row.names=F,quote=F)

y1 <- floor(log10(range(crosstalk$hg19)))
if(y1[1]==-Inf){y1[1]=0}
pow <- seq(y1[1], y1[2]+1)
ticksat.y <- as.vector(sapply(pow, function(p) (1:10)*10^p))

x1 <- floor(log10(range(crosstalk$mm10)))
if(x1[1]==-Inf){x1[1]=0}
pow <- seq(x1[1], x1[2]+1)
ticksat.x <- as.vector(sapply(pow, function(p) (1:10)*10^p))

#no log scale
noLog <- ggplot(crosstalk, aes(x=hg19,y=mm10,col=cellType)) + geom_point() + xlab("hg19_reads") + ylab("mm10_reads") + ggtitle(paste("Crosstalk=",paste(signif(mixedCells/(humanCells+mouseCells+mixedCells) * 100,3), "%")))
ggsave(paste0(dataDir,"/crosstalk.noLogScale.png"),noLog,width=8,height=8,units="in")

#with log scale
withLog <- ggplot(crosstalk, aes(x=hg19,y=mm10,col=cellType)) + geom_point() + xlab("hg19_reads") + ylab("mm10_reads") + ggtitle(paste("Crosstalk=",paste(signif(mixedCells/(humanCells+mouseCells+mixedCells) * 100,3), "%"))) +
  scale_y_log10(breaks=ticksat.y, labels=as.integer(ticksat.y)) +
  scale_x_log10(breaks=ticksat.x, labels=as.integer(ticksat.x)) +
  theme(axis.text.x=element_text(angle=90))
ggsave(paste0(dataDir,"/crosstalk.withLogScale.png"),withLog,width=8,height=8,units="in")
