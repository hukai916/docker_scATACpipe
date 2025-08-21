#! /usr/bin/Rscript
.libPaths("/usr/lib/x86_64-linux-gnu/")

library(foreach)
library(doParallel)
library(data.table)
suppressPackageStartupMessages(library(argparse))

parser <- ArgumentParser()

parser$add_argument("bam_file", nargs=1, help="Path to bam file.")
parser$add_argument("bam_index", nargs=1, help="Path to index file.")
parser$add_argument("blacklist_bed_file", nargs=1, help="Blacklist .bed file for genome used.")
parser$add_argument("-nc", "--number_of_cores", type="double", default=parallel::detectCores() - 1, help="Number of processing cores to use. [Default: nproc - 1]")
parser$add_argument("-o", "--output_directory", type="character", default=getwd(), help="Directory to write output files. [Default: Current working directory]")
parser$add_argument("-bt", "--barcode_tag", type="character", default="XB", help="Bead barcode tag from .bam file [Default: XB]")

parser <- parser$parse_args()

bamFile = parser$bam_file
bamIdx = parser$bam_index
blacklistFile = parser$blacklist_bed_file
no_cores = parser$number_of_cores
outDir = parser$output_directory
barcodeTag = parser$barcode_tag
registerDoParallel(no_cores)

blacklist = data.frame(fread(blacklistFile))

getFragMetrics <- function(bamFile, chromosome, blacklist, barcodeTag)
{
  gr <- GenomicRanges::GRanges(
    seqnames=chromosome,
    ranges=IRanges(
      start=rep(1, length(chromosome)),
      end=chrLengths[chromosome]
    )
  )
  
  bam <- readGAlignments(
    file = bamFile, 
    index = bamIdx, 
    param = Rsamtools::ScanBamParam(
      which = range(gr),
      flag = scanBamFlag(
        isProperPair=TRUE,
        isSecondaryAlignment=FALSE),
      tag = barcodeTag,
      mapqFilter = 1,
      what = c("flag", "mrnm", "mpos", "isize")),
    use.names=TRUE
  )

  #remove alignments without a barcodeTag should they exist
  if(any(is.na(mcols(bam)[barcodeTag])))
  {
    bam <- bam[-which(is.na(mcols(bam)[barcodeTag]))]
  }
  
  if(length(bam) > 1)
  {
    #remove stray alignments that were properly paired with a MAPQ=0 read should they exist
    badPairs <- which(is.na(findMateAlignment(bam)))
    if(length(badPairs) > 0)
    {
      bam <- bam[-badPairs]
    }
    
    #fragment count
    reads <- length(bam)
    frags <- reads/2
    allBarcodes <- unique(mcols(bam)[barcodeTag])
    totalBarcodes <- nrow(allBarcodes)
    
    #count duplicated reads: same start and barcode
    #make data frame of distinct reads
    bamSmall <- data.frame(chr=seqnames(bam), start=start(bam), end=end(bam), isize=mcols(bam)["isize"], bc=mcols(bam)[barcodeTag], name=as.character(names(bam)))
    
    #remove reads that have overlapping alignment starts and barcodes, pipe to remove unpaired reads
    bamSmall %>% distinct(chr, start, get(barcodeTag), .keep_all = TRUE) %>% 
      select(-`get(barcodeTag)`) %>% 
      group_by(name) %>% 
      mutate(nName = n()) %>% 
      filter(nName == 2) -> dedupBam

    dedupBam$name <- as.character(dedupBam$name)
    uniqueReads <- nrow(dedupBam)
    rm(bamSmall)
    
    #duplicate reads
    duplicateReads <- reads - uniqueReads
    
    #unique blacklisted reads
    blFile <- data.frame(fread(blacklistFile))
    bl <- makeGRangesFromDataFrame(blFile, seqnames.field="V1", start.field="V2", end.field="V3")
    
    #dedup frags to granges
    dedupFrags <- makeGRangesFromDataFrame(dedupBam, seqnames.field="chr", start.field="start", end.field="end", keep.extra.columns = TRUE)
    blReads <- findOverlaps(dedupFrags, bl)
    
    #remove blacklist alignments
    if(length(queryHits(blReads)) > 0)
    {
      dedupFrags <- dedupFrags[-queryHits(blReads)]
    }
    
    #remove unpaired reads after blacklist filter
    names(dedupFrags) <- mcols(dedupFrags)[,"name"]
    ddTbl <- table(names(dedupFrags))
    if(min(ddTbl) < 2)
    {
      ddTbl <- ddTbl[ddTbl < 2]
      dedupFrags <- dedupFrags[-which(names(dedupFrags) %in% names(ddTbl))]
    }
    uniqueBlacklist <- uniqueReads - length(dedupFrags)
    
    #filter bam file to include only read names that are non-blacklist, non-duplicated
    bam <- bam[names(bam) %in% names(dedupFrags)]
    
    #subtract count of uniques from total alignments to get duplicate
    dupReads <- reads - uniqueReads
    
    #unique mitochondrial reads
    uniqueMito <- sum(grepl("chrM", seqnames(bam)))
    
    #unique nuclear reads
    uniqueNuclear <- length(bam) - uniqueMito
    
    #insert size metrics; 2.5% and 97.5% quantiles
    isizes <- mcols(bam)[, "isize"]
    isizes <- quantile(isizes[isizes > 0], c(0.025, 0.5, 0.975))
    
    outMetrics <- data.frame("countableFrags" = frags,
                             "duplicateReads" = dupReads,
                             "dupPercent" = dupReads / reads * 100,
                             "uniqueReads" = uniqueReads,
                             "uniqueMito" = uniqueMito,
                             "pctMito" = (uniqueMito / uniqueReads) * 100,
                             "uniqueNuclear" = uniqueNuclear,
                             "pctNuclear" = (uniqueNuclear / uniqueReads) * 100,
                             "blacklistReads" = uniqueBlacklist,
                             "pctBlacklist" = (uniqueBlacklist / uniqueReads) * 100,
                             "insertLow" = isizes[1],
                             "insertMean" = isizes[2],
                             "insertHigh" = isizes[3],
                             "totalBarcodes" = totalBarcodes)
    rownames(outMetrics) <- chromosome
    
    return(list(outMetrics = outMetrics, barcodes = allBarcodes[[barcodeTag]]))
  }
}

getMetrics <- function(zl)
{
  rowsOut <- zl[[1]]
  return(rowsOut)
}

getBarcodes <- function(zl)
{
  barcodesOut <- zl[[2]]
  return(barcodesOut)
}

collapseMetrics <- function(metricsOut, allBarcodes)
{
  dfOut <- data.frame("countableFrags" = sum(metricsOut$countableFrags),
                      "duplicateReads" = sum(metricsOut$duplicateReads),
                      "dupPercent" = ((sum(metricsOut$duplicateReads) / (sum(metricsOut$countableFrags)*2))) * 100,
                      "uniqueReads" = sum(metricsOut$uniqueReads),
                      "uniqueMito" = sum(metricsOut$uniqueMito),
                      "pctMito" = (sum(metricsOut$uniqueMito)/sum(metricsOut$uniqueReads))*100,
                      "uniqueNuclear" = sum(metricsOut$uniqueNuclear),
                      "pctNuclear" = (sum(metricsOut$uniqueNuclear)/sum(metricsOut$uniqueReads))*100,
                      "blacklistReads" = sum(metricsOut$blacklistReads),
                      "pctBlacklist" = (sum(metricsOut$blacklistReads)/sum(metricsOut$uniqueReads))*100,
                      "insertLow" = round(mean(metricsOut$insertLow)),
                      "insertMean" = round(mean(metricsOut$insertMean)),
                      "insertHigh" = round(mean(metricsOut$insertHigh)),
                      "totalBarcodes" = allBarcodes)
}

chrLengths <- GenomeInfoDb::seqlengths(Rsamtools::BamFile(bamFile))
chroms2use = names(chrLengths)

z <- foreach(
  chromosome = chroms2use, 
  .packages=c("GenomicRanges", "GenomicAlignments", "dplyr", "data.table")
  ) %dopar% getFragMetrics(bamFile, chromosome, blacklist, barcodeTag)

metricsOut <- do.call(rbind, lapply(z, getMetrics))
allBarcodes <- length(unique(do.call(c, lapply(z, getBarcodes))))
stopImplicitCluster()
gc()

metricsOut <- collapseMetrics(metricsOut, allBarcodes)

write.table(metricsOut, file=paste0(outDir,"/bamMetrics.csv"), row.names=FALSE, col.names=T, quote=F, sep=",")
