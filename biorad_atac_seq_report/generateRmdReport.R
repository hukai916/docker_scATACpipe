library(knitr)
library(rmarkdown)
options(warn = -1)
options(tinytex.verbose = TRUE)
comArgs <- commandArgs(TRUE)

base_dir <- comArgs[1]
temp_dir <- comArgs[2]

setwd(temp_dir)

atacReportR <- paste(temp_dir, "atacReport.R", sep="/")
pdfReportR <- paste(temp_dir, "pdfReport.R", sep="/")
atacReportRmd <- paste(temp_dir, "atacReport.Rmd", sep="/")
pdfReportRmd <- paste(temp_dir, "pdfReport.Rmd", sep="/")
spin(atacReportR, knit=FALSE)
spin(pdfReportR, knit=FALSE)
rmarkdown::render(atacReportRmd)
rmarkdown::render(pdfReportRmd)
unlink(atacReportRmd)
unlink(pdfReportRmd)