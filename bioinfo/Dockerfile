FROM continuumio/miniconda3:22.11.1

# install required dependencies
RUN apt-get update -q && apt-get install -y build-essential

# v0.1
RUN conda install numpy
RUN conda install -c anaconda pandas
RUN conda install -c bioconda samtools
RUN conda install -c conda-forge parallel
RUN conda install -c conda-forge matplotlib
RUN conda install -c conda-forge biopython
RUN conda install -c conda-forge regex
RUN conda install -c plotly plotly
