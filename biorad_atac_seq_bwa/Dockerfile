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

ENV BWA_VERSION=0.7.17
RUN apt-get update && apt-get install -y curl bzip2 make gcc zlib1g-dev libncurses5-dev wget python-pip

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

RUN pip install --upgrade pip && pip2 install pysam
RUN curl -SLO http://downloads.sourceforge.net/project/bio-bwa/bwa-${BWA_VERSION}.tar.bz2 \
   &&  tar -xvjf bwa-${BWA_VERSION}.tar.bz2 \
   &&  rm bwa-${BWA_VERSION}.tar.bz2 \
   &&  cd /bwa-${BWA_VERSION} \
   &&  make
RUN wget "https://github.com/samtools/samtools/releases/download/1.9/samtools-1.9.tar.bz2" \
   &&  tar xfj samtools-1.9.tar.bz2 \
   &&  (cd samtools-1.9 \
   &&  ./configure --disable-bz2 --disable-lzma \
   &&  make) \
   &&  rm /samtools-1.9.tar.bz2

COPY runBwa.sh .
COPY tagBamFile.py .
COPY LICENSE.txt .
