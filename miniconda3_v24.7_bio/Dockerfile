FROM continuumio/miniconda3:24.7.1-0

# add curl
RUN apt-get update -q && apt-get install -q -y --no-install-recommends curl

# add gawk:
    RUN apt-get update -q && apt-get install -q -y --no-install-recommends gawk

# add Python Bio package:
RUN conda install -c conda-forge biopython

# add bs4 package:
RUN conda install bs4

# add gffread:
RUN conda install -c bioconda gffread

# add bioinfokit:
RUN pip install bioinfokit==2.0.1

# add bgzip:
RUN apt-get update -q && \
    apt-get install -q -y --no-install-recommends tabix

# add pysam:
RUN conda install -c bioconda pysam

# add regex:
RUN conda install regex

# update numpy:
RUN conda install numpy

# add dos2unix:
RUN conda install -c conda-forge dos2unix

# add bwa:
RUN conda install -c bioconda bwa

# add samtools:
RUN conda install -c bioconda samtools

# add seqkit
RUN conda install -c bioconda seqkit

# add scutls
RUN pip install scutls==0.2.1

# add multiqc:
RUN conda install bioconda::multiqc

# add bedtools:
RUN conda install -c bioconda bedtools

# add bbmap:
RUN conda install -c bioconda bbmap

# add qualimap:
RUN apt-get update && apt-get install -y libfreetype6
RUN conda install bioconda::qualimap

# add fastqc:
RUN conda install bioconda::fastqc

# add cutadapt:
RUN apt-get update && apt-get install -y pigz
RUN conda install -c bioconda -c conda-forge cutadapt

# add chromap:
RUN conda install -c bioconda -c conda-forge chromap=0.2.6

# add sinto_kai
RUN git clone https://github.com/hukai916/sinto.git && \
    cd sinto && pip install build && python -m build && \
    pip install .
# add pheniqs: seems to take too long use its own image
# RUN conda install -c bioconda pheniqs