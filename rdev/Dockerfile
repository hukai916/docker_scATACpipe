## Emacs, make this -*- mode: sh; -*-

## start with the Docker rocker/r-devel:latest image
FROM rocker/r-devel:latest

## install BiocManager-devel
# include git: note that the latest FROM will be base image
RUN apt install -y --no-install-recommends git
# install BiocManager-devel
RUN Rdevel -e "install.packages('BiocManager'); BiocManager::install(version = 'devel'); BiocManager::valid()"
