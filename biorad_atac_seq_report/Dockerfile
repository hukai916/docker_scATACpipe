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

    RUN apt-get update -q \
       &&  apt-get install -y python3 \
       &&  apt-get install -y python3-dev \
       &&  apt-get install -y libcurl4-openssl-dev \
       &&  apt-get install -y libssl-dev \
       &&  apt-get install -y dirmngr \
       &&  apt-get install -y samtools \
       &&  apt-get install -y python3-venv \
       &&  apt-get install -y parallel \
       &&  apt-get install -y tzdata \
       &&  apt-get install -y pandoc \
       &&  apt-get install -y libxml2-dev \
       &&  apt-get install -y fonts-freefont-ttf \
       texlive-xetex build-essential chrpath libssl-dev \
       libxft-dev libfreetype6 libfreetype6-dev \
       libfontconfig1 libfontconfig1-dev

RUN apt-get update -q && apt-get install -y apt-transport-https ca-certificates
RUN echo "deb https://cloud.r-project.org/bin/linux/ubuntu xenial-cran35/" >> /etc/apt/sources.list
RUN apt-get update -q && apt-get install -q -y --allow-unauthenticated --no-install-recommends r-base

RUN Rscript -e 'install.packages(c("dplyr", "knitr", "rmarkdown", "kableExtra", "data.table", "ggplot2", "plotly", "fastqcr", "rlist", "tinytex", "webshot"), repos = "http://cran.r-project.org")'
RUN Rscript -e 'tinytex::install_tinytex()'
RUN Rscript -e 'webshot::install_phantomjs()'
RUN python3 -m venv /multiqc_venv
# RUN /multiqc_venv/bin/pip install multiqc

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
RUN conda install -c bioconda -c conda-forge multiqc=1.11

RUN Rscript -e 'tinytex::tlmgr_install(pkgs = c("pdftexcmds", "xcolor", "colortbl", "multirow", "wrapfig", "float", "tabu", "varwidth", "threeparttable", "threeparttablex", "environ", "trimspaces", "ulem", "makecell"))'

RUN wget https://github.com/Medium/phantomjs/releases/download/v2.1.1/phantomjs-2.1.1-linux-x86_64.tar.bz2
RUN tar xvjf phantomjs-2.1.1-linux-x86_64.tar.bz2
RUN mv phantomjs-2.1.1-linux-x86_64 /usr/local/share
RUN ln -sf /usr/local/share/phantomjs-2.1.1-linux-x86_64/bin/phantomjs /usr/local/bin
COPY generate_report.sh .
COPY quickQcReport.R .
COPY atacReport.R .
COPY generateRmdReport.R .
COPY pdfReport.R .
# COPY vendor-logo.png .
COPY LICENSE.txt .

RUN printf "Container Name: $IMAGE_NAME\n" > imageInfo.txt 17B
RUN printf "Source Branch: $SOURCE_BRANCH\n" >> imageInfo.txt 33B
RUN printf "Source Commit: $SOURCE_COMMIT" >> imageInfo.txt 48B
# ENTRYPOINT ["/bin/bash" "/generate_report.sh"]
