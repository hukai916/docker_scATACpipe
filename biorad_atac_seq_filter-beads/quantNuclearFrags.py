import sys
import re
import pysam
import shutil
import os 

from multiprocessing import Pool
from optparse import OptionParser
from collections import Counter
from contextlib import contextmanager

opts = OptionParser()
usage = "usage: %prog [options] [inputs] Script to process aligned .bam files to 1) filter based on prevalent cell barcodes;  2) split based on valid chromosomes; and 3) filter for unique fragments (at the barcode level)"
opts = OptionParser(usage=usage)

opts.add_option("--input", "-i", help="Name of the .bam file to parse")
opts.add_option("--name", "-n", help="Name of the set of .bam files to collate")
opts.add_option("--output", "-o", help="Path to the output directory for these")

opts.add_option("--mapq", default = 30, help="Minimum mapq for a read to be kept")
opts.add_option("--barcode-whitelist", default = "none", help="Specify a whitelist of barcodes rather than determining them")

opts.add_option("--barcode-tag", default = 'XB', help="Name of the first .bam file")
opts.add_option("--min-fragments", default = 100, help="Minimum number of fragments for barcode consideration")
opts.add_option("--bedtools-genome", help="Filepath to bedtools genome.")
opts.add_option("--min_chromosome_size", default = 1000000, help="Minimum chromosome size (in bp) to be considered for fragment overlap analysis.")
opts.add_option("--ncores", default = 4, help="Number of cores for parallel processing.")

options, arguments = opts.parse_args()

bamname = options.input
name = options.name
out = options.output

minmapq = float(options.mapq)
barcode_whitelist = options.barcode_whitelist

barcodeTag = options.barcode_tag
minFrag = int(options.min_fragments)
bedtoolsGenomeFile = options.bedtools_genome
minChromosomeSize = int(options.min_chromosome_size)
cpu = int(options.ncores)

def intersection(lst1, lst2):
	lst3 = [value for value in lst1 if value in lst2]
	return lst3

def listDictToCounter(lst):
	dct = Counter()
	for d in lst:
		for k, v in d.items():
			dct[k] += v 
	return(dct)

def getBarcode(intags):
	'''
	Parse out the barcode per-read
	'''
	for tg in intags:
		if(barcodeTag == tg[0]):
			return(tg[1])
	return("NA")

#---------------------------------------------------------------
# Function for extracting barcodes corresponding to unique reads
#---------------------------------------------------------------
def getUniqueBarcodes(chrom):

	# Note that the de-duplication logic here is such that
	# we don't care about the specific read being counted
	# as a singleton since we are only counting them.
	
	# Use dictionary logic
	barcodes = dict()
	barcodes_all = dict()
	
	# Keep track of the base pair for indexing unique reads
	barcode_bp = ['NA']
	bp = 0

	bam = pysam.AlignmentFile(bamname,'rb')
	Itr = bam.fetch(str(chrom),multiple_iterators=True)
	
	for read in Itr:
		if(read.mapping_quality > minmapq):
			read_barcode = getBarcode(read.tags)
			barcodes_all[read_barcode] = barcodes_all.get(read_barcode, 0) + 1
	
			# New base pair -- no duplicates
			if(read.reference_start != bp):
				bp = read.reference_start
				barcode_bp = [read_barcode]
				barcodes[read_barcode] = barcodes.get(read_barcode, 0) + 1
	
			# Same base pair -- verify that it's not existing barcodes
			else:
				if( not read_barcode in barcode_bp):
					barcodes[read_barcode] = barcodes.get(read_barcode, 0) + 1
					barcode_bp.append(read_barcode)
	return(barcodes, barcodes_all)

# Handle the chromosomes
chrlens = {}
with open(bedtoolsGenomeFile) as f:
	for line in f:
		tok = line.split("\t")
		chrlens[tok[0]] = tok[1].strip()

# Split into those that are short (mitochondria) and long (nuclear)
chrlenfail = {x : chrlens[x] for x in chrlens if int(chrlens[x]) < minChromosomeSize }
chrsOther = list(chrlenfail.keys())

chrlenpass = {x : chrlens[x] for x in chrlens if int(chrlens[x]) >= minChromosomeSize }
chrs = list(chrlenpass.keys())

# Quantify the barcodes into a list of dictionaries
pool = Pool(processes=cpu)
unique_barcodes, all_barcodes = zip(*pool.map(getUniqueBarcodes, chrs))
pool.close()

unique_barcodes = listDictToCounter(unique_barcodes)
all_barcodes = listDictToCounter(all_barcodes)

# Quantify read numbers for short chromosomes ==> mitochondria
pool = Pool(processes=cpu)
unique_bc_short, all_bc_short = zip(*pool.map(getUniqueBarcodes, chrsOther))
pool.close()
unique_bc_short = listDictToCounter(unique_bc_short)
all_bc_short = listDictToCounter(all_bc_short)

# Determine how bead barcodes are nominated
if(os.path.isfile(barcode_whitelist)):
	knownBarcodes = True
	preDeterminedBarcodes =[line.rstrip('\n') for line in open(barcode_whitelist)]
elif(minFrag == 0):
	knownBarcodes = False
	# do the knee call
else:
	knownBarcodes = False

# Flatten list and determine barcodes passing filter or whitelist
if(knownBarcodes):
	barcodes = {x : unique_barcodes[x] for x in unique_barcodes if x in preDeterminedBarcodes}
else:
	barcodes = {x : unique_barcodes[x] for x in unique_barcodes if unique_barcodes[x] >= minFrag and x != "NA"}
global bc
bc = list(barcodes.keys())

#-------
# Loop back through, filter for positive barcodes, split by chr
#-------

# Write out barcode file
bcfile = open(out + "/" + name + ".barcodequants.csv", "w") 
bcfile.write("Barcode,UniqueNuclear,TotalNuclear,TotalMito"+ "\n")
for k, v in barcodes.items():
	if(all_bc_short.get(k) == None):
		mito = 0
	else:
		mito = all_bc_short.get(k)
	bcfile.write(k +","+ str(v)+"," + str(all_barcodes.get(k)) + "," + str(mito) + "\n")
bcfile.close() 
