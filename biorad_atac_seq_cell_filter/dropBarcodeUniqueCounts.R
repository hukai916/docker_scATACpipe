library(Rsamtools)
library(GenomicAlignments)

comArgs <- commandArgs(TRUE)
bamFile <- comArgs[1]
outDir <- comArgs[2]
sampleName <- comArgs[3]
mergedDropThreshold <- as.numeric(comArgs[4])

GA <- readGAlignments(file=bamFile, param = ScanBamParam(
  flag = scanBamFlag(isMinusStrand = FALSE, isProperPair = TRUE),
  tag = c("DB"), mapqFilter=10))

bcCounts <- sort(table(mcols(GA)[,"DB"]), decreasing=TRUE)
len <- length(strsplit(names(bcCounts), split="_")[[1]])
mergedDrops <- as.numeric(gsub("N","",unlist(lapply(strsplit(names(bcCounts), split="_"),'[[',len))))

if(any(mergedDrops > mergedDropThreshold))
{
	write.table(names(bcCounts[mergedDrops>mergedDropThreshold]), file=paste0(outDir,"/",sampleName,".mergedDroplets.csv"), sep=",", row.names=F, col.names=F, quote=F)
	write.table(bcCounts[mergedDrops<=mergedDropThreshold], file=paste0(outDir,"/",sampleName,".dropBarcodeUniqueReadCounts.csv"), sep=",", row.names=F, col.names=F, quote=F)
	
}else{
	write.table(bcCounts, file=paste0(outDir,"/",sampleName,".dropBarcodeUniqueReadCounts.csv"), sep=",", row.names=F, col.names=F, quote=F)
}
