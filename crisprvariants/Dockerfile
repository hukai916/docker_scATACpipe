FROM hukai916/r_4.2.0:0.1

# for CrispRVariants:
RUN R -e 'BiocManager::install("CrispRVariants")'
RUN R -e 'BiocManager::install("rtracklayer")'
RUN R -e 'BiocManager::install("GenomicFeatures")'
RUN R -e 'BiocManager::install("BSgenome.Drerio.UCSC.danRer11")'
RUN R -e 'BiocManager::install("TxDb.Drerio.UCSC.danRer11.refGene")'

# install samtools v1.13
COPY samtools-1.13.tar.bz2 ./
RUN tar -xvf samtools-1.13.tar.bz2 && cd samtools-1.13 && make
ENV PATH /samtools-1.13:$PATH
