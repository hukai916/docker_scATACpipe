FROM continuumio/miniconda3:22.11.1

# install required dependencies
RUN apt-get update -q && apt-get install -y build-essential

# install other dependencies per knock-knock author requested:
RUN conda install -c bioconda blast
RUN conda install -c bioconda minimap2
RUN conda install -c bioconda samtools
RUN conda install -c bioconda star
RUN conda install -c conda-forge parallel

# install knock-knock via pip:
RUN pip install knock-knock==0.4.1
