#' ---
#' title: |
#'   | \vspace{2cm} \LARGE{ATAC-Seq Analysis Toolkit Report}
#' header-includes:
#' - \usepackage[table]{xcolor}
#' - \usepackage{titling}
#' - \usepackage{fontspec}
#' - \setmainfont{FreeSans}
#' - \usepackage{booktabs}
#' - \pretitle{\vspace{5cm}\begin{center}\LARGE\includegraphics[width=12cm]{/vendor-logo.png}\\[\bigskipamount]}
#' - \posttitle{\end{center}\newpage}
#' output: 
#'   pdf_document:
#'     latex_engine: xelatex
#'     toc: true
#' always_allow_html: yes
#' ---

#' \centering
#' \raggedright
#' \newpage

#+ setup, include=FALSE

#basics
library(webshot)
library(knitr)
library(kableExtra)
library(dplyr)
library(data.table)
library(ggplot2)
library(tibble)
library(plotly)
library(fastqcr)
library(rlist)

setwd("/")
#dictate kable styling options
kableStyle <- c("striped", "condensed", "hover", "responsive")

#use plotly?
use.plotly <- TRUE

#fastqc dir
fastqcDir <- unique(dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="_fastqc.html")))
fastqcDirExists <- length(fastqcDir) == 1

#trimmed reads dir
readTrimDir <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="trim_summary.txt")
readTrimExists <- length(readTrimDir) == 1

#alignment qc dir
alignmentQcDir <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="aligment_summary_qc.txt")
alnQcExists <- length(alignmentQcDir) == 1

#debarcode dir; bap
debBapDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="parse.sumstats.log"))
debBapDirExists <- length(debBapDir) == 1

#debarcode dir; umi
debBapDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="log.sumstats.txt"))
debBapDirExists <- length(debBapDir) == 1

#debarcode dir; dbg
debBapDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="debarcode_stats.txt"))
debBapDirExists <- length(debBapDir) == 1

#filter beads dir
kneeBeadsDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="bead_kneeCurve.png"))
kneeBeadsExists <- length(kneeBeadsDir) == 1

jaccardBeadsDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="jaccard_kneeCurve.png"))
jaccardBeadsExists <- length(jaccardBeadsDir) == 1

#bead deconv dir
deconvDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="QCstats.csv"))
deconvDirExists <- length(deconvDir) == 1

#cell filter dir
cellFilterDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="final.bam$"))
cellFilterExists <- length(cellFilterDir) == 1

#bulk QC dir
bulkQcDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="insert_size_metrics.txt"))
bulkQcExists <- length(bulkQcDir) == 1

#peaks dir
peaksDir <- list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="fixedwidthpeaks.bed")
peaksExists <- length(peaksDir) == 1

#mixed species?
mixedSpeciesDir <- dirname(list.files(base_dir, recursive=TRUE, full.names=TRUE, include.dirs=TRUE, pattern="crosstalk.csv"))
mixedSpeciesExists <- length(mixedSpeciesDir) == 1


#' `r if(fastqcDirExists) { "# Read QC" }`
#+ eval=fastqcDirExists, echo=FALSE, fig.asp=1, fig.align="center", message=F

parseQcFile <- function(fileName)
{
  qc <- qc_read(fileName, modules="Per base sequence quality")
  return(qc$per_base_sequence_quality)
}

qcFiles <- list.files(fastqcDir, full.names=TRUE)[grepl("zip",list.files(fastqcDir))]

r1 <- qcFiles[grepl("_R1_",qcFiles)]
r2 <- qcFiles[grepl("_R2_",qcFiles)]

r1Qc <- sapply(r1, parseQcFile, simplify=F)

r1QcDf <- list.cbind(r1Qc)

p1 <- plot_ly(width = 700) %>% 
  layout(
    yaxis = list(title = "Q Score", range = c(0, 40)),
    xaxis = list(title = "Position in read (bp)",
                 tickvals = seq(1, dim(r1QcDf)[1], by=2),
                 tickmode = "array",
                 ticktext = r1Qc[[1]]$Base[seq(1, dim(r1QcDf)[1], by=2)],
                 tickangle = 90,
                 ticks = "outside"))

for(i in grep("Mean",names(r1QcDf)))
{
  p1 <- add_trace(p1, x = ~c(1:(length(r1QcDf[,1]))), y = r1QcDf[,i], type = 'scatter', mode ='lines', name = gsub("_fastqc.zip.Mean", " ", basename(names(r1QcDf[i]))))
}

p1 <- p1 %>% layout(
  shapes = list(
    list(type = "rect",
         fillcolor = "red",
         line = list(color="red"),
         opacity = 0.3,
         x0=0, x1=length(r1QcDf[,1]), xref="x",
         y0=0, y1=20, yref="y",
         layer = "below"),
    list(type = "rect",
         fillcolor = "yellow",
         line = list(color="yellow"),
         opacity = 0.3,
         x0=0, x1=length(r1QcDf[,1]), xref="x",
         y0=20, y1=28, yref="y",
         layer = "below"),
    list(type = "rect",
         fillcolor = "green",
         line = list(color="green"),
         opacity = 0.3,
         x0=0, x1=length(r1QcDf[,1]), xref="x",
         y0=28, y1=40, yref="y",
         layer = "below")
    ),
    legend = list(
      orientation = 'h',
      x = 10,
      y = -0.15)
)

p2 <- plot_ly(width = 700) %>% 
  layout(
    yaxis = list(title = "Q Score", range = c(0, 40)),
    xaxis = list(title = "Position in read (bp)",
                 tickvals = seq(1, 40, by=2),
                 tickmode = "array",
                 ticktext = r2Qc[[1]]$Base[seq(1, 40, by=2)],
                 tickangle = 90,
                 ticks = "outside"))

for(i in grep("Mean", names(r2QcDf)))
{
  p2 <- add_trace(p2, x = ~c(1:(length(r2QcDf[,1]))), y = r2QcDf[,i], type = 'scatter', mode ='lines', name = gsub("_fastqc.zip.Mean", " ", basename(names(r2QcDf[i]))))
}

p2 <- p2 %>% layout(
  shapes = list(
    list(type = "rect",
        fillcolor = "red",
         line = list(color="red"),
         opacity = 0.3,
         x0=0, x1=length(r2QcDf[,1]), xref="x",
         y0=0, y1=20, yref="y",
         layer = "below"),
    list(type = "rect",
        fillcolor = "yellow",
        line = list(color="yellow"),
        opacity = 0.3,
        x0=0, x1=length(r2QcDf[,1]), xref="x",
        y0=20, y1=28, yref="y",
        layer = "below"),
    list(type = "rect",
        fillcolor = "green",
        line = list(color="green"),
        opacity = 0.3,
        x0=0, x1=length(r2QcDf[,1]), xref="x",
        y0=28, y1=40, yref="y",
        layer = "below")
        ),
  legend = list(
        orientation = 'h',
        x = 10,
        y = -0.15)
)

#' `r if(exists("p1")) { "## Read 1" }`
#+ eval=exists("p1"), echo=FALSE, fig.asp=1, fig.align="center", message=F
p1

#' `r if(exists("p2")) { "## Read 2" }`
#+ eval=exists("p2"), echo=FALSE, fig.asp=1, fig.align="center", message=F
p2

#' \newpage

#' `r if(debBapDirExists) { "# Debarcoding" }`
#+ eval=debBapDirExists, echo=FALSE, fig.width=8, fig.height=5, fig.align="left"

#read inputs
if("log.sumstats.txt" %in% list.files(debBapDir)) #umi tools was used
{
  deb <- read.table(paste(debBapDir,"log.sumstats.txt", sep="/"), fill=T)
  inputReads <- as.numeric(as.character(deb[1,3]))
  validBcReads <- as.numeric(as.character(deb[2,3]))
}else if("parse.sumstats.log" %in% list.files(debBapDir))
{
  deb <- read.table(paste(debBapDir,"parse.sumstats.log", sep="/"), fill=T)
  inputReads <- as.numeric(as.character(deb$V5[5])) + as.numeric(as.character(deb$V1[4]))
  validBcReads <- as.numeric(as.character(deb$V1[4]))
}else if("debarcode_stats.txt" %in% list.files(debBapDir))
{
  deb <- read.table(paste(debBapDir,"debarcode_stats.txt", sep="/"), fill=T)
  inputReads <- as.numeric(as.character(deb$V3[1]))
  validBcReads <- as.numeric(as.character(deb$V3[2]))
}

invalidBcReads <- inputReads-validBcReads

#format data frame
df <- data.frame(
  Metric = c("Input Reads", "Reads with Valid Barcode", "% Reads with Valid Barcode"),
  Value = prettyNum(c(inputReads, validBcReads, signif(validBcReads/inputReads, 3) * 100), big.mark = ",", scientific=FALSE),
  stringsAsFactors = FALSE
)

#create kable output
kable(df, "latex", booktabs = T) %>%
  kable_styling(latex_options = c("striped", "hold_position"))

#special data frame for plotly
dfx <- data.frame(" "="barcode", "valid"=validBcReads, "invalid"=inputReads-validBcReads)

#generate plotly chart
pl <- plot_ly(dfx, x = ~valid, y= ~" ", type = "bar", name="Valid", orientation = "h", hoverinfo = 'text', text = ~paste("Valid Reads: ", valid)) %>% 
    add_trace(x = ~invalid, name = "Invalid", hoverinfo = 'text', text = ~paste("Invalid Reads: ", invalid)) %>% 
    layout(barmode = 'stack', xaxis = list(title = "Reads"), yaxis = list(title = ""),
      legend = list(orientation = 'h', x = 0.3, y = -0.4))

#render plotly chart
pl

#to this point, the number of passed reads are those with valid barcodes -- this variable is passed through to alignment qc if read trimming was not done
den <- validBcReads

#' \newpage

#' `r if(readTrimExists) { "# Read Trimming" }`
#+ eval=readTrimExists, echo=FALSE, fig.asp=0.5, fig.align="center"

#read inputs
rt <- read.table(readTrimDir, sep=":")
names(rt) <- c("Metric","Value")
den <- rt$Value[2]

#special data frame for plotly
dfx <- data.frame(" "="Reads",
                  "Both Surviving"=rt$Value[rt$Metric=="Both Surviving Reads"],
                  "Forward Only"=rt$Value[rt$Metric=="Forward Only Surviving Reads"],
                  "Reverse Only"=rt$Value[rt$Metric=="Reverse Only Surviving Reads"],
                  "Dropped"=rt$Value[rt$Metric=="Dropped Reads"], check.names=FALSE)

#generate plotly chart
pl <- plot_ly(dfx, x = ~`Both Surviving`, y= ~" ", type = "bar", name="Both Surviving", orientation = "h", hoverinfo = 'text', text = ~paste("Both Surviving: ", dfx$`Both Surviving`)) %>% 
  add_trace(x = ~`Forward Only`, name = "Forward Only", hoverinfo = 'text', text = ~paste("Forward Only: ", dfx$`Forward Only`)) %>%
  add_trace(x = ~`Reverse Only`, name = "Reverse Only", hoverinfo = 'text', text = ~paste("Reverse Only: ", dfx$`Reverse Only`)) %>%
  add_trace(x = ~`Dropped`, name = "Dropped", hoverinfo = 'text', text = ~paste("Dropped: ", dfx$`Dropped`)) %>%
  layout(barmode = 'stack', xaxis = list(title = "Reads"), yaxis = list(title = ""), legend = list(orientation = 'h', x=10, y=-0.3))

rt$Value <- prettyNum(rt$Value)

#create kable output
kable(rt, "latex", booktabs = T) %>%
  kable_styling(latex_options = c("striped", "hold_position"))

#render plotly chart
pl

#' \newpage

#' `r if(alnQcExists & debBapDirExists) { "# Alignment QC" }`
#+ eval=alnQcExists, echo=FALSE, fig.width=8, fig.height=6, fig.align="left"

#read input
aln <- read.table(alignmentQcDir, fill=T, header=T)

#if new bam metrics exist, read them and compute downstream metrics
if(file.exists(paste0(dirname(kneeBeadsDir),"/bamMetrics.csv")))
{
  bamMetrics <- read.csv(paste0(dirname(kneeBeadsDir),"/bamMetrics.csv"))
  df <- data.frame("Total Input Read Pairs" = den,
                   "Total PF Read Pairs" = aln$PF_READS[3]/2, 
                   "Read 1 PF" = aln$PF_READS[1], 
                   "Read 2 PF" = aln$PF_READS[2],
                   "PF Read 1 Aligned" = aln$PF_READS_ALIGNED[1],
                   "% PF Read 1 Aligned" = signif(aln$PCT_PF_READS_ALIGNED[1],3)*100,
                   "% Input Read 1 Aligned" = signif(aln$PF_READS[1]/den,3)*100,
                   "PF Read 2 Aligned" = aln$PF_READS_ALIGNED[2],
                   "% PF Read 2 Aligned" = signif(aln$PCT_PF_READS_ALIGNED[2],3)*100,
                   "% Input Read 2 Aligned" = signif(aln$PF_READS[2]/den,3)*100,
                   "Countable Fragments" = bamMetrics$countableFrags,
                   "% Input Pairs as Countable Fragments" = signif(bamMetrics$countableFrags/den,3)*100,
                   "Duplicate Fragments" = bamMetrics$duplicateReads/2,
                   "% Duplicate Fragments" = signif(bamMetrics$dupPercent,3),
                   "Unique Mitochondrial Fragments" = bamMetrics$uniqueMito/2,
                   "% Mitochondrial Fragments" = signif(bamMetrics$pctMito,3),
                   "Unique Nuclear Fragments" = bamMetrics$uniqueNuclear/2,
                   "% Unique Nuclear Fragments" = signif(bamMetrics$pctNuclear,3),
                   "Blacklisted Fragments" = bamMetrics$blacklistReads/2,
                   "% Blacklisted Fragments" = signif(bamMetrics$pctBlacklist,3),
                   "5th Percentile Insert Size" = bamMetrics$insertLow,
                   "Mean Insert Size" = signif(bamMetrics$insertMean,3),
                   "95th Percentile Insert Size" = bamMetrics$insertHigh,
                   "Total Barcodes Observed" = bamMetrics$totalBarcodes,
                   check.names= F)
  df <- as.data.frame(t(df)) %>% rownames_to_column()
  names(df) <- c("Metric", "Value")
  
  #make plots before blowing up data frame
  bamMetrics$inputFrags <- den
  bamMetrics$uncountableFrags <- den - bamMetrics$countableFrags
  bamMetrics %>% select(c(inputFrags, uncountableFrags, duplicateReads, uniqueMito, uniqueNuclear, blacklistReads)) -> bm
  bm$duplicateReads <- bm$duplicateReads/2
  bm$uniqueNuclear <- bm$uniqueNuclear/2
  bm$blacklistReads <- bm$blacklistReads/2
  bm$uniqueMito <- bm$uniqueMito/2
  bm <- as.data.frame(t(bm)) %>% rownames_to_column(var="Fragments")
  bm <- bm[-which(bm$Fragments=="inputFrags"),]
  bm$Fragments[which(bm$Fragments=="uncountableFrags")] <- "Uncountable"
  bm$Fragments[which(bm$Fragments=="duplicateReads")] <- "Duplicate"
  bm$Fragments[which(bm$Fragments=="uniqueMito")] <- "Mitochondrial"
  bm$Fragments[which(bm$Fragments=="uniqueNuclear")] <- "Nuclear"
  bm$Fragments[which(bm$Fragments=="blacklistReads")] <- "Blacklist"
  bm$Fragments <- factor(bm$Fragments, c("Nuclear", "Mitochondrial", "Blacklist", "Duplicate", "Uncountable"))
  
  names(bm)[2] <- "Value"
  if(use.plotly==FALSE)
  {
    pl <- ggplot(bm, aes(x="", y=Value, fill=Fragments)) + 
      geom_bar(width=1, stat="identity") +
      theme(axis.title.y=element_blank(),
            axis.text.y=element_blank(),
            axis.ticks.y=element_blank()) +
      labs(y = "Fragments") +
      coord_flip()

  }else{
    dfx <- data.frame(" "="Fragments",
                      "Uncountable"=bm$Value[bm$Fragments=="Uncountable"],
                      "Duplicate"=bm$Value[bm$Fragments=="Duplicate"],
                      "Mitochondrial"=bm$Value[bm$Fragments=="Mitochondrial"],
                      "Nuclear"=bm$Value[bm$Fragments=="Nuclear"],
                      "Blacklist"=bm$Value[bm$Fragments=="Blacklist"],
                      check.names=FALSE)
    
    pl <- plot_ly(dfx, x = ~`Uncountable`, y= ~" ", type = "bar", name="Uncountable", orientation = "h", hoverinfo = 'text', text = ~paste("Uncountable: ", dfx$`Uncountable`)) %>% 
      add_trace(x = ~`Duplicate`, name = "Duplicate", hoverinfo = 'text', text = ~paste("Duplicate: ", dfx$`Duplicate`)) %>%
      add_trace(x = ~`Mitochondrial`, name = "Mitochondrial", hoverinfo = 'text', text = ~paste("Mitochondrial: ", dfx$`Mitochondrial`)) %>%
      add_trace(x = ~`Blacklist`, name = "Blacklist", hoverinfo = 'text', text = ~paste("Blacklist: ", dfx$`Blacklist`)) %>%
      add_trace(x = ~`Nuclear`, name = "Nuclear", hoverinfo = 'text', text = ~paste("Nuclear: ", dfx$`Nuclear`)) %>%
      layout(barmode = 'stack', xaxis = list(title = "Fragments"), yaxis = list(title = ""),
      legend = list(orientation = 'h', x = 10, y = -0.3))
  }

}else{

  #otherwise new bam metrics don't exist, calculate minimal set of downstream metrics
  df <- data.frame("Total Input Read Pairs" = den,
                   "Total PF Read Pairs" = aln$PF_READS[3]/2, 
                   "Read 1 PF" = aln$PF_READS[1], 
                   "Read 2 PF" = aln$PF_READS[2],
                   "PF Read 1 Aligned" = aln$PF_READS_ALIGNED[1],
                   "% PF Read 1 Aligned" = signif(aln$PCT_PF_READS_ALIGNED[1],3)*100,
                   "% Input Read 1 Aligned" = signif(aln$PF_READS[1]/den,3)*100,
                   "PF Read 2 Aligned" = aln$PF_READS_ALIGNED[2],
                   "% PF Read 2 Aligned" = signif(aln$PCT_PF_READS_ALIGNED[2],3)*100,
                   "% Input Read 2 Aligned" = signif(aln$PF_READS[2]/den,3)*100,
                   check.names = F)
  df <- as.data.frame(t(df)) %>% rownames_to_column()
  names(df) <- c("Metric", "Value")

  #generate kable output
  df$Value <- prettyNum(df$Value, big.mark = ",", scientific=FALSE)
  
  bm <- data.frame("Fragments" = c("Aligned", "Unaligned"), "Value" = c(aln$READS_ALIGNED_IN_PAIRS[1], den-aln$READS_ALIGNED_IN_PAIRS[1]))

  if(use.plotly == FALSE)
  {
    pl <- ggplot(bm, aes(x="", y=Value, fill=Fragments)) + 
      geom_bar(width=1, stat="identity") +
      theme(axis.title.y=element_blank(),
            axis.text.y=element_blank(),
            axis.ticks.y=element_blank()) +
      labs(y = "Fragments") +
      coord_flip()
  }else{
    dfx <- data.frame(" "="Fragments",
                      "Aligned"=bm$Value[bm$Fragments=="Aligned"],
                      "Unaligned"=bm$Value[bm$Fragments=="Unaligned"],
                      check.names=FALSE)
    
    pl <- plot_ly(dfx, x = ~`Aligned`, y= ~" ", type = "bar", name="Aligned", orientation = "h", hoverinfo = 'text', text = ~paste("Aligned: ", dfx$`Aligned`)) %>% 
      add_trace(x = ~`Unaligned`, name = "Unaligned", hoverinfo = 'text', text = ~paste("Unaligned: ", dfx$`Duplicate`)) %>%
      layout(barmode = 'stack', xaxis = list(title = "Fragments"), yaxis = list(title = ""),
      legend = list(orientation = 'h', x = 10, y = -0.3))
  }
}

#generate kable output
df$Value <- prettyNum(df$Value, big.mark = ",", scientific=FALSE)

kable(df, "latex", booktabs = T) %>%
    kable_styling(latex_options = c("striped", "hold_position"))

#render plotly chart
pl

#' \newpage

#' `r if(kneeBeadsExists) { "# Bead Filtration" }`
#+ eval=kneeBeadsExists, echo=FALSE

#import thresholds
beadKneeData <- read.csv(paste(kneeBeadsDir, "thresholds.csv", sep="/"))
beadKneeThresh <- beadKneeData$threshold[beadKneeData$action=="Selected"]

#import fragment counts
beadKneeCounts <- read.csv(paste(kneeBeadsDir, "aboveKneeBarcodes.csv", sep="/"))
beadKneeMin <- min(beadKneeCounts$count)

#format data frame
df <- data.frame("Beads Above Threshold" = beadKneeThresh,
                 "Bead Fragment Threshold" = beadKneeMin, 
                 check.names=F)

df <- as.data.frame(t(df)) %>% rownames_to_column()
names(df) <- c("Metric", "Value")
df$Value <- prettyNum(df$Value, big.mark = ",", scientific = FALSE)

#generate kable output
kable(df, "latex", booktabs = T) %>%
  kable_styling(latex_options = c("striped", "hold_position"))

#render the bead knee plot
knitr::include_graphics(paste0(kneeBeadsDir,"/bead_kneeCurve.png"))

#' \newpage

#' `r if(jaccardBeadsExists) { "# Bead Merging" }`
#+ eval=jaccardBeadsExists, echo=FALSE

#import data
beadJaccardData <- read.csv(paste(jaccardBeadsDir,"threshold.csv", sep="/"), header=F)
beadJaccardThresh <- as.numeric(signif(beadJaccardData[1], 3))

beadJaccardMerges <- as.numeric(beadJaccardData[2])

#format data frame
df <- data.frame("Bead Jaccard Index" = beadJaccardThresh,
                 "Bead Merges" = beadJaccardMerges, 
                 check.names=F)

df <- as.data.frame(t(df)) %>% rownames_to_column(var = "Metric")
names(df)[2] <- "Value"
df$Value <- prettyNum(df$Value, big.mark = ",", scientific = FALSE)

#render the jaccard knee curve
knitr::include_graphics(paste0(jaccardBeadsDir,"/jaccard_kneeCurve.png"))

#' \newpage

#' `r if(cellFilterExists & mixedSpeciesExists) { "# Cell Filtration" }`
#+ eval=cellFilterExists & mixedSpeciesExists, echo=FALSE, fig.align="center"

#import data

cellThreshData <- read.csv(paste0(cellFilterDir, "/thresholds.csv"))
cellThresh <- cellThreshData$threshold[cellThreshData$action=="Selected"]
bcPerDropFile <- list.files(cellFilterDir, pattern="barcodesPerDrop.csv$")
bcPerDrop <- read.csv(paste(cellFilterDir, bcPerDropFile, sep="/"))
fragsPerDrop <- read.csv(paste0(cellFilterDir, "/aboveKneeBarcodes.csv"))
meanFragCount <- round(mean(fragsPerDrop$count))

#format data frame for mixed species
msData <- read.csv(paste0(mixedSpeciesDir,"/crosstalk.csv"))
df <- data.frame("Total Cells" = cellThresh,
                 "Average Unique Fragments per Cell" = meanFragCount,
                 "Mouse Cells" = msData$Mouse_cells,
                 "Human Cells" = msData$Human_cells,
                 "Crosstalk %" = msData$Crosstalk,
                 "Cell Purity" = paste(msData$Cell_purity, "%"),
                 check.names=F)
df <- as.data.frame(t(df)) %>% rownames_to_column(var="Metric")
names(df)[2] <- "Value"
df$Value <- prettyNum(df$Value, big.mark = ",", scientific = FALSE)

#create mixed species kable output
kable(df, "latex", booktabs = T) %>%
  kable_styling(latex_options = c("striped", "hold_position"))

#' `r if(cellFilterExists & !mixedSpeciesExists) { "# Cell Filtration" }`
#+ eval=cellFilterExists & !mixedSpeciesExists, echo=FALSE, fig.align="center"

#import data
cellThreshData <- read.csv(paste0(cellFilterDir, "/thresholds.csv"))
cellThresh <- cellThreshData$threshold[cellThreshData$action=="Selected"]
bcPerDrop <- read.csv(paste(cellFilterDir, list.files(cellFilterDir, pattern="barcodesPerDrop.csv"),sep="/"))
fragsPerDrop <- read.csv(paste0(cellFilterDir, "/aboveKneeBarcodes.csv"))
meanFragCount <- round(mean(fragsPerDrop$count))

#format data frame for single species
df <- data.frame("Total Cells" = cellThresh,
                 "Average Unique Fragments per Cell" = meanFragCount,
                 check.names=F)
df <- as.data.frame(t(df)) %>% rownames_to_column(var="Metric")
names(df)[2] <- "Value"
df$Value <- prettyNum(df$Value, big.mark = ",", scientific = FALSE)

#generate kable output
kable(df, "latex", booktabs = T) %>%
  kable_styling(latex_options = c("striped", "hold_position"))

#' `r if(cellFilterExists) { "## Cell Knee Call" }`
#+ eval=cellFilterExists, echo=FALSE, fig.align="left"

#render cell level knee cal plot
knitr::include_graphics(paste0(cellFilterDir,"/kneeCurve.png"), dpi=1107.692)

#' \newpage

#' `r if(cellFilterExists) { "## Beads Per Droplet" }`
#+ eval=cellFilterExists, echo=FALSE, fig.align="left"

#format ggplot
ggplot(bcPerDrop, aes(x=as.factor(DropSize), y=Frequency)) + 
  geom_bar(stat="identity", width=0.10) + 
  scale_x_discrete("Beads per Droplet", breaks=0:6, labels=as.character(c(0:6)))

#' \newpage

#' `r if(cellFilterExists) { "## Fragments by Beads Per Droplet" }`
#+ eval=cellFilterExists, echo=FALSE, fig.align="center"

#render beads per drop distribution plot
knitr::include_graphics(paste0(cellFilterDir,"/fragsByBeadsPerDropDist.png"), dpi=400)

#' \newpage

#' `r if(cellFilterExists & mixedSpeciesExists) { "## Crosstalk" }`
#+ eval=cellFilterExists & mixedSpeciesExists, echo=FALSE, fig.align="center"

#render crosstalk plot
knitr::include_graphics(paste0(mixedSpeciesDir,"/crosstalk.noLogScale.png"), dpi=400)

#' \newpage

#' `r if(cellFilterExists & mixedSpeciesExists) { "## Crosstalk (log10)" }`
#+ eval=cellFilterExists & mixedSpeciesExists, echo=FALSE, fig.align="center"

#render crosstalk log10 axis plot
knitr::include_graphics(paste0(mixedSpeciesDir,"/crosstalk.withLogScale.png"), dpi=400)

#' \newpage

#' `r if(bulkQcExists) { "# ATAC-Seq Metrics" }`
#+ eval=bulkQcExists, echo=FALSE, fig.align="center", warning=FALSE

#import data
fripData <- read.table(paste0(bulkQcDir, "/frip.txt"))
tssData <- read.table(paste0(bulkQcDir,"/tss.tsv"), fill=T)
inSize <- fread(paste0(bulkQcDir,"/insert_size_metrics.txt"), skip="## HISTOGRAM")
inSize <- as.data.frame(inSize[2:nrow(inSize),])
colnames(inSize) <- c("InsertSize", "Count")
inSize <- as.data.frame(apply(inSize, 2, as.numeric))

#check if tss read counts exists
if(file.exists(paste0(bulkQcDir, "/readsInTss.txt")))
{
  readsInTss <- prettyNum(read.table(paste0(bulkQcDir, "/readsInTss.txt"), fill=T))
}else{
  readsInTss <- "NA"
}

#check if total deduped read counts exists
if(file.exists(paste0(bulkQcDir, "/totalDedupedReads.txt")))
{
  totalDedupedReads <- prettyNum(read.table(paste0(bulkQcDir, "/totalDedupedReads.txt"), fill=T))
  tssPct <- 0
}else{
  totalDedupedReads <- "NA"
  tssPct <- "NA"
}

if(exists("tssPct") & tssPct != "NA")
{
  tssPct <- signif(as.numeric(readsInTss) / as.numeric(totalDedupedReads),3)*100
}

if(peaksExists) 
{ 
  peakCount <- prettyNum(as.numeric(system(paste("cat", peaksDir, "| wc -l"), intern=T)))
}else{
  peakCount <- "NA"
} 

#build data frame
df <- data.frame("Fraction of reads in peaks (FRIP)" = as.numeric(fripData),
                 "TSS Enrichment Score" = prettyNum(signif(as.numeric(as.character(tssData[2,3])),3)),
                 "Total TSS Reads" = readsInTss,
                 "TSS Read Percentage" = paste(tssPct, "%"),
                 "Peaks Called" = peakCount,
                 check.names=F)

df <- as.data.frame(t(df)) %>% rownames_to_column(var="Metric")
names(df)[2] <- "Value"
df$Value <- prettyNum(df$`Value`, big.mark = ",", scientific = FALSE)

#generate kable output
kable(df, "latex", booktabs = T) %>%
  kable_styling(latex_options = c("striped", "hold_position"))

#' `r if(bulkQcExists) { "## Fragment Size Distribution" }`
#+ eval=bulkQcExists, echo=FALSE, fig.align="center", warning=FALSE

#render ggplot
ggplot(data=inSize, aes(x=InsertSize, y=Count)) + geom_line() + geom_area(fill="green")


#' `r if(bulkQcExists) { "## TSS Fragment Distribution" }`
#+ eval=bulkQcExists, echo=FALSE, fig.align="center", warning=FALSE

#render plot
knitr::include_graphics(paste0(bulkQcDir,"/tss_large.png"))

#' # Pipeline Metadata
#+ echo=FALSE, results="asis", fig.align="center", warning=FALSE
df <- data.frame("Report Generated" = format(Sys.time(), "%a %b %d %Y %X %Z"),
  check.names=F)
df <- as.data.frame(t(df)) %>% rownames_to_column(var = " ")
names(df)[2] <- " "
kable(df, escape = FALSE) %>% 
  kable_styling(latex_options = c("striped", "hold_position"))
