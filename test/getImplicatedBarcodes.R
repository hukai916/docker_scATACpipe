suppressMessages(suppressWarnings(library(data.table)))
suppressMessages(suppressWarnings(library(dplyr)))
suppressMessages(suppressWarnings(library(tools)))

args <- commandArgs(TRUE)

rdsDir <- args[1]
nbcIn <- args[2]
tblOut <- args[3]
wl <- args[4]

rdsFiles <- list.files(rdsDir, full.names = TRUE)
rdsFiles <- rdsFiles[sapply(lapply(rdsFiles,file.info), function(x) x$size) > 0]

# Import the number of barcodes per bead
nBC <- data.frame(fread(nbcIn, header = TRUE)) %>% arrange(desc(UniqueNuclear));
if(ncol(nBC) == 4){
  colnames(nBC) <- c("BeadBarcode", "UniqueFragCount", "TotalFragCount", "TotalMitoCount")
} else {
  colnames(nBC) <- c("BeadBarcode", "UniqueFragCount", "TotalFragCount", "TotalMitoCount", "TotalNC")
}

#import whitelist and filter barcodequants
whitelist <- fread(wl)
nBC <- nBC %>% filter(BeadBarcode %in% whitelist$sample)
                            
# Set up vector of unique fragment counts to annotate in the overlap df
nBCv <- nBC$UniqueFragCount; names(nBCv) <- nBC$BeadBarcode

# Implicate overlapping fragments
lapply(rdsFiles, readRDS) %>%
  rbindlist(fill = TRUE) %>% as.data.frame() %>%
  group_by(barc1, barc2) %>%
  summarise(N_both = sum(n_both)/2) %>% # overlaps called twice
  filter(N_both > 1) %>% mutate(N_barc1 = nBCv[barc1], N_barc2 = nBCv[barc2]) %>% 
  mutate(jaccard_frag = round((N_both)/(N_barc1 + N_barc2 - N_both + 1),4)) %>% 
  filter(jaccard_frag > 0) %>% 
  arrange(desc(jaccard_frag)) %>% data.frame() -> ovdf

# Export the implicated barcodes
write.table(ovdf, file = tblOut,
            quote = FALSE, row.names = FALSE, col.names = TRUE, sep = ",")
system(paste0("gzip ", tblOut))
