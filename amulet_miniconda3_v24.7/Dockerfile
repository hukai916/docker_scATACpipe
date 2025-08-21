FROM continuumio/miniconda3:24.7.1-0

RUN pip3 install numpy pandas scipy statsmodels

COPY AMULET-v1.1 /AMULET-v1.1
ENV PATH="/AMULET-v1.1:$PATH"