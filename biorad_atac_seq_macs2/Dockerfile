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

RUN apt-get update \
   &&  apt-get install -y --no-install-recommends ca-certificates curl netbase wget \
   &&  rm -rf /var/lib/apt/lists/*

RUN set -ex; if ! command -v gpg > /dev/null; then apt-get update; apt-get install -y --no-install-recommends gnupg dirmngr ; rm -rf /var/lib/apt/lists/*; fi
RUN apt-get update \
   &&  apt-get install -y --no-install-recommends git mercurial openssh-client subversion procps \
   &&  rm -rf /var/lib/apt/lists/*

RUN set -ex && apt-get update -q && apt-get install -y --no-install-recommends \
  autoconf automake bzip2 dpkg-dev \
  file g++ gcc imagemagick libbz2-dev \
  libc6-dev libcurl4-openssl-dev libdb-dev \
  libevent-dev libffi-dev libgdbm-dev \
  libglib2.0-dev libgmp-dev libjpeg-dev \
  libkrb5-dev liblzma-dev libmagickcore-dev \
  libmagickwand-dev libmaxminddb-dev \
  libncurses5-dev libncursesw5-dev libpng-dev \
  libpq-dev libreadline-dev libsqlite3-dev \
  libssl-dev libtool libwebp-dev libxml2-dev \
  libxslt-dev libyaml-dev make patch unzip xz-utils \
  zlib1g-dev libbluetooth-dev tk-dev uuid-dev

RUN apt-get update -q && apt-get install -y libmysqlclient-dev

# RUN $( if apt-cache show 'default-libmysqlclient-dev' 2>/dev/null | grep -q '^Version:'; then echo 'default-libmysqlclient-dev'; else echo 'libmysqlclient-dev'; fi ) && rm -rf /var/lib/apt/lists/*

ENV PATH=/usr/local/bin:/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin
ENV LANG=C.UTF-8

ENV GPG_KEY=0D96DF4D4110E5C43FBFB17F2D347EA6AA65421D
ENV PYTHON_VERSION=3.7.9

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

ENV PATH /opt/conda/bin:$PATH

RUN conda install python=3.7.9

RUN cd /usr/local/bin \
   &&  ln -s idle3 idle \
   &&  ln -s pydoc3 pydoc \
   &&  ln -s python3 python \
   &&  ln -s python3-config python-config
ENV PYTHON_PIP_VERSION=20.2.3
ENV PYTHON_GET_PIP_URL=https://github.com/pypa/get-pip/raw/fa7dc83944936bf09a0e4cb5d5ec852c0d256599/get-pip.py
ENV PYTHON_GET_PIP_SHA256=6e0bb0a2c2533361d7f297ed547237caf1b7507f197835974c0dd7eba998c53c
RUN set -ex; wget -O get-pip.py "$PYTHON_GET_PIP_URL"; echo "$PYTHON_GET_PIP_SHA256 *get-pip.py" | sha256sum --check --strict -; python get-pip.py --disable-pip-version-check --no-cache-dir "pip==$PYTHON_PIP_VERSION" ; pip --version; find /usr/local -depth \( \( -type d -a \( -name test -o -name tests -o -name idle_test \) \) -o \( -type f -a \( -name '*.pyc' -o -name '*.pyo' \) \) \) -exec rm -rf '{}' +; rm -f get-pip.py
# CMD ["python3"]

RUN pip install numpy && pip install MACS2

RUN apt-get update -q && apt-get install -y apt-transport-https ca-certificates
RUN echo "deb https://cloud.r-project.org/bin/linux/ubuntu xenial-cran35/" >> /etc/apt/sources.list
RUN apt-get update -q && apt-get install -q -y --allow-unauthenticated --no-install-recommends r-base
RUN Rscript -e 'install.packages(c("data.table", "argparse", "BiocManager"), repos = "http://cran.us.r-project.org")'
RUN Rscript -e 'BiocManager::install("GenomicRanges")'

COPY callPeaks.sh .
COPY summitsToCleanPeaks.R .
COPY bedtools .
COPY blacklist .
COPY LICENSE.txt .
RUN printf "Container Name: $IMAGE_NAME\n" > imageInfo.txt 17B
RUN printf "Source Branch: $SOURCE_BRANCH\n" >> imageInfo.txt 33B
RUN printf "Source Commit: $SOURCE_COMMIT" >> imageInfo.txt 48B
# ENTRYPOINT ["/bin/bash" "/callPeaks.sh"]
