## build a base miniconda3 image based on Xenial
## adapted from: https://github.com/ContinuumIO/docker-images/blob/master/miniconda3/debian/Dockerfile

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
        parallel \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*
