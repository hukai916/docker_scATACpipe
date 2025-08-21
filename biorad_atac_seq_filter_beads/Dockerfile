FROM ubuntu:16.04

LABEL maintainer="Kai Hu@UMMS"

ENV LANG=C.UTF-8 LC_ALL=C.UTF-8

# hadolint ignore=DL3008
RUN apt-get update -q && \
    apt-get install -q -y --no-install-recommends \
        bzip2 \
        ca-certificates \
        git \
        libglib2.0-0 \
        libsm6 \
        libxext6 \
        libxrender1 \
        mercurial \
        subversion \
        wget \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

ENV PATH /opt/conda/bin:$PATH

CMD [ "/bin/bash" ]

# Leave these args here to better use the Docker build cache
ARG CONDA_VERSION=py38_4.9.2
ARG CONDA_MD5=122c8c9beb51e124ab32a0fa6426c656

RUN wget --quiet https://repo.anaconda.com/miniconda/Miniconda3-${CONDA_VERSION}-Linux-x86_64.sh -O miniconda.sh && \
    echo "${CONDA_MD5}  miniconda.sh" > miniconda.md5 && \
    if ! md5sum --status -c miniconda.md5; then exit 1; fi && \
    mkdir -p /opt && \
    sh miniconda.sh -b -p /opt/conda && \
    rm miniconda.sh miniconda.md5 && \
    ln -s /opt/conda/etc/profile.d/conda.sh /etc/profile.d/conda.sh && \
    echo ". /opt/conda/etc/profile.d/conda.sh" >> ~/.bashrc && \
    echo "conda activate base" >> ~/.bashrc && \
    find /opt/conda/ -follow -type f -name '*.a' -delete && \
    find /opt/conda/ -follow -type f -name '*.js.map' -delete && \
    /opt/conda/bin/conda clean -afy

RUN apt-get update -q && \
    apt-get install -q -y --no-install-recommends \
    tzdata

RUN git clone https://895978976479a9979702704923ed384c0c6c4713@github.com/caleblareau/bap.git /bap # buildkit

RUN apt-get update -q \
   &&  apt-get install -y python3 \
   &&  apt-get install -y python3-dev \
   &&  apt-get install -y libcurl4-openssl-dev \
   &&  apt-get install -y libssl-dev \
   &&  apt-get install -y dirmngr \
   &&  apt-get install -y samtools \
   &&  apt-get install -y python3-venv \
   &&  apt-get install -y parallel \
   &&  apt-get install -y libxml2-dev \
   &&  apt-key adv --keyserver keyserver.ubuntu.com --recv-keys 51716619E084DAB9
RUN apt-get update -q && apt-get install -y apt-transport-https ca-certificates
RUN echo "deb https://cloud.r-project.org/bin/linux/ubuntu xenial-cran35/" >> /etc/apt/sources.list
RUN apt-get update -q && apt-get install -q -y --allow-unauthenticated --no-install-recommends r-base

RUN python3 -m venv /br_tools/bap_venv
RUN /br_tools/bap_venv/bin/pip install pysam #this is timing out when done as part of the bap install...
RUN /br_tools/bap_venv/bin/pip install /bap/
RUN apt-get install -y python-pip
# RUN python2.7 -m pip install numpy scipy
RUN pip install numpy scipy pysam

RUN apt-get install -y software-properties-common
RUN add-apt-repository ppa:cran/libgit2
RUN apt-get update && apt-get install -y libssh2-1-dev libgit2-dev libghc-bzlib-prof lzma liblzma-dev

RUN Rscript -e 'install.packages("openssl")'
RUN Rscript -e 'install.packages("RCurl")'

RUN Rscript -e 'install.packages(c("devtools","dplyr","data.table","cowplot", "BiocManager"), repos = "http://cran.us.r-project.org"); devtools::install_github("caleblareau/BuenColors")'
RUN Rscript -e 'BiocManager::install(c("GenomicAlignments", "SummarizedExperiment", "GenomicRanges", "BiocParallel", "Rsamtools"))'
# RUN Rscript -e 'devtools::install_github("digitalbiology/kneecallr", auth_token=as.character("895978976479a9979702704923ed384c0c6c4713"))'
RUN Rscript -e 'install.packages(c("argparse","doParallel","foreach"))'
COPY lib1/kneecallr /usr/local/lib/R/site-library/kneecallr
# COPY lib3 /usr/lib/R/library



COPY callBeadKnee.R /callBeadKnee.R
COPY callJaccardKnee.R /callJaccardKnee.R
COPY filterBeads.sh /filterBeads.sh
COPY getImplicatedBarcodes.R /getImplicatedBarcodes.R
COPY quantNuclearFrags.py /quantNuclearFrags.py
COPY bamCounter.R /bamCounter.R
COPY LICENSE.txt /LICENSE.txt
