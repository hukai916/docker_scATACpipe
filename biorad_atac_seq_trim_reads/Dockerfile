FROM ubuntu:16.04

RUN apt-get update &&  apt-get install -y curl unzip perl openjdk-8-jre-headless python3-pip

ENV TRIMMO_URL=http://www.usadellab.org/cms/uploads/supplementary/Trimmomatic/
ENV TRIMMO_VERSION=0.38
ENV TRIMMO_RELEASE=Trimmomatic-0.38.zip
ENV DEST_DIR=/opt/
RUN mkdir -p $DEST_DIR
RUN mkdir -p /data/

WORKDIR /data/
RUN curl -SLO ${TRIMMO_URL}/${TRIMMO_RELEASE} \
   &&  unzip ${TRIMMO_RELEASE} -d ${DEST_DIR} \
   &&  rm ${TRIMMO_RELEASE}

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

RUN conda install python=3.6
RUN conda install -c bioconda cutadapt=2.1
# RUN pip3 install --user --upgrade cutadapt

RUN curl -fsSL https://github.com/FelixKrueger/TrimGalore/archive/0.4.5.tar.gz -o trim_galore.tar.gz
RUN tar xvzf trim_galore.tar.gz
RUN mv TrimGalore-0.4.5 /opt/
RUN ln -s /opt/conda/bin/cutadapt /usr/bin/

COPY LICENSE.txt .
COPY run_read_trimmer.sh .
