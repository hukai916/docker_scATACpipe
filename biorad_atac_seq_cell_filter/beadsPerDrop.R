library(dplyr)

comArgs <- commandArgs(TRUE)

#input above knee barcodes
aboveKneeFile <- comArgs[1]
aboveKneeBc <- read.table(aboveKneeFile,sep=",",header=T)

#count things and write a report
bapDrops <- unique(aboveKneeBc$barcode)
strLen <- length(strsplit(as.character(bapDrops[1]),split="_")[[1]])
bapDropSize <- table(as.numeric(gsub("N","",unlist(lapply(strsplit(as.character(bapDrops),split="_"),'[[',strLen)))))
write.table(bapDropSize,file=paste0(comArgs[2],"/",comArgs[3],".barcodesPerDrop.csv"),row.names=F,col.names=c("DropSize","Frequency"),quote=F,sep=",")
png(filename=paste0(comArgs[2],"/",comArgs[3],".barcodesPerDrop.png"))
plot(bapDropSize,xlab="Barcodes Per Drop",ylab="Frequency",main="Genomic/BAP")
dev.off()