import sys
import numpy as np
from scipy.stats import gaussian_kde
from scipy.signal import argrelextrema
np.set_printoptions(threshold=np.inf)

log_counts = np.loadtxt(sys.argv[1])
log_counts = log_counts.astype(np.float)

density = gaussian_kde(log_counts, bw_method=0.1)

xx_values = 10000
xx = np.linspace(log_counts.min(), log_counts.max(), xx_values)
local_min = None

local_mins = argrelextrema(density(xx), np.less)[0]
local_maxs = argrelextrema(density(xx), np.greater)[0]
np.savetxt(sys.argv[2],local_mins,delimiter=",")
np.savetxt(sys.argv[3],local_maxs,delimiter=",")
np.savetxt(sys.argv[4],density(xx),delimiter=",")
