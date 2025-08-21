FROM continuumio/miniconda3:24.7.1-0

COPY cellranger-atac-2.1.0.tar.gz /opt

RUN cd /opt && tar -zxvf cellranger-atac-2.1.0.tar.gz

ENV PATH="/opt/cellranger-atac-2.1.0:${PATH}"
