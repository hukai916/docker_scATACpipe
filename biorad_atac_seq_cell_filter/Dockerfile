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
    tzdata \
    python-pip \
    dirmngr \
    libcurl4-openssl-dev \
    libssl-dev

RUN apt-get update -q && pip install numpy \
   &&  pip install scipy \
   &&  pip install pysam \
   &&  pip install pandas

RUN apt-get update -q && \
   apt-get install -q -y --no-install-recommends \
    python3-dev \
    libcurl4-openssl-dev \
    libssl-dev \
    python3-venv \
    samtools

RUN apt-get update -q && apt-get install -y apt-transport-https ca-certificates
RUN echo "deb https://cloud.r-project.org/bin/linux/ubuntu xenial-cran35/" >> /etc/apt/sources.list
RUN apt-get update -q && apt-get install -q -y --allow-unauthenticated --no-install-recommends r-base

RUN apt-get update -q && apt-get install -y --no-install-recommends \
build-essential libghc-bzlib-prof liblzma-dev

RUN Rscript -e 'install.packages(c("dplyr","ggplot2","cowplot", "BiocManager"), repos = "http://cran.us.r-project.org")'
RUN Rscript -e 'BiocManager::install(c("GenomicAlignments", "Rsamtools", "BiocParallel"))'

# install below packages for python2:
RUN apt-get update -q && apt-get install -y --no-install-recommends \
python-numpy python-scipy

COPY kneeCaller.py .
COPY pyDensityCalc.R .
COPY dropBarcodeUniqueCounts.R .
COPY beadsPerDrop.R .
COPY split_count_species.py .
COPY plotCrosstalk.R .
COPY callKnee.sh .
COPY tagBamFile.py .
COPY bedtools .
COPY LICENSE.txt .
