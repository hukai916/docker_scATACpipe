FROM r-base:4.2.2

# v.2
RUN apt-get update -q && apt-get install -y libcurl4-openssl-dev
RUN R -e 'install.packages("BiocManager")'
RUN R -e 'BiocManager::install("ChIPpeakAnno")'
