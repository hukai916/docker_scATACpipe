#!/usr/bin/python

from multiprocessing import Pool
from collections import Counter
import pysam
import sys
import csv

bamname=sys.argv[1]
bedtoolsGenomeFile=sys.argv[2]
minChromosomeSize=1000000
cpu=int(sys.argv[3])
out=sys.argv[4]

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

humanChrs = [name for name in chrs if 'hg19' in name]

mouseChrs = [name for name in chrs if 'mm10' in name]

def countSpeciesReads(chrom):
   barcodes = []
   bam = pysam.AlignmentFile(bamname,'rb')
   Itr = bam.fetch(str(chrom),multiple_iterators=True)
   for read2 in Itr:
      if read2.mapq >= 10 and read2.is_reverse == False and read2.is_proper_pair == True:
         readbc = read2.get_tag('DB')
         barcodes.append(readbc)
	
   return(dict(Counter(barcodes)))

pool = Pool(processes=cpu)
hg19_reads = pool.map(countSpeciesReads, humanChrs)
mm10_reads = pool.map(countSpeciesReads, mouseChrs)
pool.close()

sum_dict_hg19 = dict.fromkeys(set().union(*hg19_reads), 0)
sum_dict_mm10 = dict.fromkeys(set().union(*mm10_reads), 0)

for d in hg19_reads:
   for k in d.keys():
      sum_dict_hg19[k] += d[k]

for d in mm10_reads:
    for k in d.keys():
        sum_dict_mm10[k] += d[k]

with open(out + '/hg19_reads.csv', 'w') as f:
    for key in sum_dict_hg19.keys():
        f.write("%s,%s\n"%(key,sum_dict_hg19[key]))

with open(out + '/mm10_reads.csv', 'w') as f:
    for key in sum_dict_mm10.keys():
        f.write("%s,%s\n"%(key,sum_dict_mm10[key]))
