import gzip
import pysam
import sys
import pandas as pd
from multiprocessing import Pool

samfile = pysam.AlignmentFile(sys.argv[1],"rb")
idxfile = sys.argv[2]
outDir = sys.argv[3]
whitelist = sys.argv[4]
nproc = sys.argv[5]
cpu = int(nproc)

wl = pd.read_csv(whitelist, delimiter=',')
goodbc = wl["barcode"]
goodbc = goodbc.tolist()

idxstats=open(idxfile, 'r')
chrs = idxstats.read().split()
idxstats.close()

def processOneChromosome(chromosome):
	Itr = samfile.fetch(str(chromosome), multiple_iterators=True)
	taggedBam = pysam.AlignmentFile(outDir + "/" + str(chromosome) + ".bam", "wb", template=samfile)
	for read in Itr:
		if read.has_tag("RG"):
			read.set_tag("XG", read.get_tag("RG"))
			read.set_tag("RG", None)
		if read.has_tag("DB"):
			readtag = read.get_tag("DB")
			if readtag in goodbc:
				read.set_tag("RG", readtag)
		taggedBam.write(read)
	taggedBam.close()


pool = Pool(processes=cpu)
toy_out = pool.map(processOneChromosome, chrs)
pool.close()