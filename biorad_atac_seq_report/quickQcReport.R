##find and traverse through directories containing known outputs
##to generate a QC report for manufacturing

options(warn=-1)

library(dplyr)

comArgs <- commandArgs(TRUE)
base_dir <- comArgs[1]
out_dir <- comArgs[2]

##define min & desired as vectors##
lowCountThresh <- c(600, 700)
highCountThresh <- c(3000, 3500)
crosstalkThresh <- c(10, 10)
purityThresh <- c(90, 95)
alignmentThresh <- c(80, 85)
meanFragThresh <- c(10000, 15000)
tssThresh <- c(5, 10)
fripThresh <- c(20, 30)

##cell counts##
#find directory with local_maxs, open thresholds
allFiles <- as.data.frame(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE))
countsDir <- dplyr::filter(allFiles, grepl("local_maxs.csv", allFiles[,1]))
countsDir <- dirname(as.character(countsDir[1,1]))
countsFile <- paste(countsDir, "thresholds.csv", sep="/")

if(length(countsFile) == 1)
{
	counts <- read.csv(countsFile)
	cellCount <- counts %>% filter(action=="Selected") %>% select(threshold)
	cellCountVal <- cellCount$threshold
}else{
	cellCountVal <- NA
}

#pass?
passCellLowMin <- cellCountVal >= min(lowCountThresh)
passCellLowMax <- cellCountVal >= max(lowCountThresh)

passCellHighMin <- cellCountVal >= min(highCountThresh)
passCellHighMax <- cellCountVal >= max(highCountThresh)


##crosstalk and purity##
crosstalk <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="crosstalk.csv")
if(length(crosstalk) == 1)
{
	crosstalk <- read.csv(crosstalk)
	crosstalkVal <- as.numeric(gsub(" %", "", crosstalk$Crosstalk))
	purityVal <- as.numeric(crosstalk$Cell_purity)
}else{
	crosstalkVal <- NA
	purityVal <- NA
}

#pass?
passCrosstalkMin <- crosstalkVal <= min(crosstalkThresh)
passPurityMin <- purityVal >= min(purityThresh)

passCrosstalkMax <- crosstalkVal <= max(crosstalkThresh)
passPurityMax <- purityVal >= max(purityThresh)


##alignment qc##
alignmentQC <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="aligment_summary_qc.txt")

if(length(alignmentQC) == 1)
{
	aln <- read.table(alignmentQC, fill=T, header=T)
	alignedPairs <- aln$PCT_PF_READS_ALIGNED[3] * 100
}else{
	alignedPairs <- NA
}

#pass?
passAlignmentMin <- alignedPairs >= min(alignmentThresh)
passAlignmentMax <- alignedPairs >= max(alignmentThresh)

##frags per above-knee drop##
#import bap qc stats; MAPQ is set at 0 for BAP QC metrics
dropBcFile <- paste(countsDir, "aboveKneeBarcodes.csv", sep="/")
if(length(dropBcFile) == 1)
{
	dropBC <- read.csv(dropBcFile)
	meanFragCount <- mean(dropBC$count)
}else{
	meanFragCount <- NA
}

#pass?
passFragMin <- meanFragCount >= min(meanFragThresh)
passFragMax <- meanFragCount >= max(meanFragThresh)

##tss and frip##
tssFile <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="tss.tsv")
if(length(tssFile) == 1)
{
	tss <- read.table(tssFile, fill=T)
	tssScore <- as.numeric(as.character(tss[2,3]))
}else{
	tssScore <- NA
}

fripFile <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="frip.txt")
if(length(fripFile) == 1)
{
	fripScore <- as.numeric(as.character(read.table(fripFile))) * 100
}else{
	fripScore <- NA
}

#pass?
passTssMin <- tssScore >= min(tssThresh)
passTssMax <- tssScore >= max(tssThresh)

passFripMin <- fripScore >= min(fripThresh)
passFripMax <- fripScore >= max(fripThresh)


df <- data.frame(
	"Metric"=c("Low Cell", "High Cell", "Crosstalk", "Purity", "Alignment %", "Mean Uniq. Frag/Cell", "Bulk TSS", "Bulk FRIP"),
	"Value"=c(signif(cellCountVal), 
		signif(cellCountVal), 
		signif(crosstalkVal,3), 
		signif(purityVal,3),
		alignedPairs, 
		signif(meanFragCount), 
		signif(tssScore,3), 
		floor(fripScore)),
	"Min"=c(lowCountThresh[1], highCountThresh[1], crosstalkThresh[1], purityThresh[1], alignmentThresh[1], meanFragThresh[1], tssThresh[1], fripThresh[1]),
	"Pass Min"=c(passCellLowMin, passCellHighMin, passCrosstalkMin, passPurityMin, passAlignmentMin, passFragMin, passTssMin, passFripMin),
	"Desired"=c(lowCountThresh[2], highCountThresh[2], crosstalkThresh[2], purityThresh[2], alignmentThresh[2], meanFragThresh[2], tssThresh[2], fripThresh[2]),
	"Pass Desired"=c(passCellLowMax, passCellHighMax, passCrosstalkMax, passPurityMax, passAlignmentMax, passFragMax, passTssMax, passFripMax)
)

df$Value <- prettyNum(df$Value)

write.table(df, file=paste(out_dir, "qcMetricsReport.csv", sep="/"), row.names=F, col.names=T, quote=F)

