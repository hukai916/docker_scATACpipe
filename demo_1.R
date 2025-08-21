library(Signac)

fpath <- system.file("extdata", "fragments.tsv.gz", package="Signac")
cells <- colnames(x = atac_small)
names(x = cells) <- paste0("test_", cells)
frags <- CreateFragmentObject(path = fpath, cells = cells, verbose = FALSE, tolerance = 0.5)

CallPeaks(
	frags,
	macs2.path = "/opt/conda/bin/macs2",
	outdir = tempdir(),
	broad = FALSE,
	effective.genome.size = 2.7e+09,
	extsize = 200,
	additional.args = NULL,
	name = "macs2",
	cleanup = TRUE,
	verbose = TRUE,
)
