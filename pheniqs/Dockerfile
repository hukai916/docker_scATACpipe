FROM continuumio/miniconda3:22.11.1

# v0.1
RUN conda config --add channels defaults && conda config --add channels conda-forge && conda config --add channels bioconda && conda install pheniqs
RUN conda install -c bioconda samtools
RUN conda install -c conda-forge biopython