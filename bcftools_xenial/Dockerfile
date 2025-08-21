FROM hukai916/miniconda3_xenial:0.1

# Install bcftools
COPY bcftools-1.16 ./bcftools-1.16
RUN apt-get update && apt-get install -y  build-essential
RUN apt-get update && apt-get install -y zlib1g-dev libbz2-dev liblzma-dev

RUN cd bcftools-1.16 && ./configure --prefix=/ && make && make install

# Install samtools
RUN conda install -c bioconda samtools
