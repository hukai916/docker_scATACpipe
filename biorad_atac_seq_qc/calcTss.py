#input args
#1. bam file of paired reads
#2. tssWindows file
#3. tssWindows file windowSize
#4. output prefix
#5. processing cores
import matplotlib
matplotlib.use('Agg')
import sys
import os
import pybedtools
import metaseq
import numpy as np
from matplotlib import pyplot as plt
from matplotlib import mlab

bp_edge=int(sys.argv[3])
bins=400

tss_ext = pybedtools.BedTool(os.path.expanduser(sys.argv[2]))

bam_file = os.path.expanduser(sys.argv[1])

bam = metaseq.genomic_signal(bam_file,'bam')

bam_array = bam.array(tss_ext, bins=400, shift_width = -72/2, # Shift to center the read on the cut site
                      processes=int(sys.argv[5]), stranded=True)
	
greenleaf_norm=True	
					 
if greenleaf_norm:
    # Use enough bins to cover 100 bp on either end
    num_edge_bins = int(100/(2*bp_edge/bins))
    bin_means = bam_array.mean(axis=0)
    avg_noise = (sum(bin_means[:num_edge_bins]) +
                 sum(bin_means[-num_edge_bins:]))/(2*num_edge_bins)
    bam_array /= avg_noise
else:
    bam_array /= bam.mapped_read_count() / 1e6

tss_point_val = max(bam_array.mean(axis=0))
    
fig = plt.figure()
ax = fig.add_subplot(111)
x = np.linspace(-bp_edge, bp_edge, bins)

ax.plot(x, bam_array.mean(axis=0), color='r', label='Mean')
ax.axvline(0, linestyle=':', color='k')

ax.set_xlabel('Distance from TSS (bp)')
ax.set_ylabel('Average read coverage (per million mapped reads)')
ax.legend(loc='best')

fig.savefig(sys.argv[4]+"/tss_small.png")

upper_prct = 99
if mlab.prctile(bam_array.ravel(), upper_prct) == 0.0:
    upper_prct = 100.0

plt.rcParams['font.size'] = 8
fig = metaseq.plotutils.imshow(bam_array,
                               x=x,
                               figsize=(5, 10),
                               vmin=5, vmax=upper_prct, percentile=True,
                               line_kwargs=dict(color='k', label='All'),
                               fill_kwargs=dict(color='k', alpha=0.3),
                               sort_by=bam_array.mean(axis=1))
fig.savefig(sys.argv[4]+"/tss_large.png")

fn=sys.argv[4]+"/tss.tsv"
p=open(fn,'a')
p.write('====TSS Score====\n')
p.write('TSS Score\t' + str(tss_point_val))
p.write('\nTSS Window Size\t' + str(sys.argv[3]))
p.close()