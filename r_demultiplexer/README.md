# A docker image containing R-4.0.5 (See Notes1) built on Xenial (Ubuntu-16.04)
## Version 0.2: ensure R is fixed to 4.0.5
**Docker image:** docker pull hukai916/r_demultiplexer:0.4

Changes from version 0.1:
- apt-transport-https \ (needed by add-apt-repository)
- RUN apt-key adv --keyserver keyserver.ubuntu.com --recv-keys E298A3A825C0D65DFD57CBB651716619E084DAB9
- RUN add-apt-repository "deb https://cloud.r-project.org/bin/linux/ubuntu $(lsb_release -cs)-cran40/"
- RUN apt-get update \
    && apt-get install -y --no-install-recommends \
    r-base=4.0.5-1.1604.0 \
    r-recommended=4.0.5-1.1604.0 \ # required, otherwise will attempt to install recommended r-base version and fail
    r-base-core=4.0.5-1.1604.0 # required, otherwise installed r-base 4.0.5 will be auto-upgraded to latest version
- build-essential (we now mysteriously need to manually install build-essential too)
  (The followings are now required for the installation of ShortRead R package.)
  libjpeg-turbo8-dev
  libpng-dev
  libbz2-dev
  liblzma-dev

## Version 0.1: initial version
**Docker image:** docker pull hukai916/r_demultiplexer:0.3

Build step summary:
1. install latest released R (4.0.5)
2. install other essential tools: git
3. install required R packages:
BiocManager, purrr, dplyr, stringr, campfin, ShortRead, etc

Notes for version 0.1:
1. The following command will always install the latest released version of R, which may not always be 4.0.5:
- RUN apt-get update && apt-get install -y \
    --no-install-recommends \
    littler \
    r-base \
    r-base-dev \
    r-recommended
