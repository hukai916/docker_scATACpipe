FROM r-base:4.4.1

CMD ["bash"]

# install some essential libraries for installing devtools
RUN R -e 'install.packages("BiocManager")'
RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    libssl-dev \
    libxml2-dev \
    build-essential \
    libfontconfig1-dev \
    libcairo2-dev \
    libpango1.0-dev \
    libglib2.0-dev \
    libgit2-dev \
    libfreetype6-dev \
    libpng-dev \
    libtiff5-dev \
    libjpeg-dev \
	cmake \
	libgdal-dev \
	libudunits2-dev \
	libxt-dev \
	libbz2-dev \
	liblzma-dev \
	libhdf5-dev \
	libgeos-dev \
	libgsl-dev

COPY Miniconda3-latest-Linux-x86_64.sh .
RUN sh Miniconda3-latest-Linux-x86_64.sh -b -p /bin/conda
ENV PATH /bin/conda/bin:$PATH

RUN conda install python==3.9 # macs2 requires
RUN pip install MACS2
COPY samtools-1.14.tar.bz2 ./
RUN tar -xf samtools-1.14.tar.bz2
RUN cd samtools-1.14 && ./configure && make && make install

RUN R -e 'install.packages("devtools")'
RUN R -e 'install.packages("BiocManager")'
RUN R -e 'install.packages("optparse")'
RUN R -e 'install.packages("pheatmap")' # required by ArchR heatmap plotting
RUN R -e 'BiocManager::install("scran")' # required by ArchR clustering with scran
RUN R -e 'install.packages("hexbin")' # required by ArchR plotting
RUN R -e 'install.packages("collections")'
RUN R -e 'install.packages("hdf5r")' # required by Seurat::Read10X_h5
RUN R -e 'install.packages("Seurat")'
RUN R -e 'BiocManager::install("BSgenome.Hsapiens.UCSC.hg19")' # required by ArchR native supported genomes
RUN R -e 'BiocManager::install("BSgenome.Hsapiens.UCSC.hg38")' # required by ArchR native supported genomes
RUN R -e 'BiocManager::install("BSgenome.Mmusculus.UCSC.mm10")' # required by ArchR native supported genomes
RUN R -e 'BiocManager::install("BSgenome.Mmusculus.UCSC.mm9")' # required by ArchR native supported genomes
RUN R -e 'BiocManager::install("TFBSTools")' # required by chromVAR
RUN R -e 'BiocManager::install("chromVAR")' # required by ArchR
RUN R -e 'install.packages("devtools")'
RUN R -e 'devtools::install_github("GreenleafLab/chromVARmotifs")' # required by ArchR: motif deviation
RUN R -e 'install.packages("future")'
RUN R -e 'install.packages("Cairo")' # required by ArchR
RUN R -e 'devtools::install_github("haibol2016/ArchR", ref="master", repos = BiocManager::repositories())'
RUN R -e 'library(ArchR);ArchR::installExtraPackages()'

RUN R -e 'install.packages("campfin")'
RUN R -e 'BiocManager::install("GenomicFeatures")'
RUN R -e 'BiocManager::install("ShortRead")'
RUN R -e 'BiocManager::install("biomaRt")'
RUN R -e 'BiocManager::install("plyranges")'