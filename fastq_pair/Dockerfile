# install fastq-pair Software

FROM ubuntu:16.04

COPY fastq-pair fastq-pair
COPY cmake-3.22.0.tar.gz temp/cmake-3.22.0.tar.gz

# requirements installing cmake:
RUN apt-get update -q && apt-get install -q -y --no-install-recommends \
    build-essential libtool autoconf unzip wget libssl-dev

RUN cd temp && tar -xzvf cmake-3.22.0.tar.gz && \
    cd cmake-3.22.0 && \
    ./bootstrap && make -j$(nproc) && \
    make install

# install fastq-pair:
RUN cd fastq-pair && mkdir build && cd build && \
    cmake .. && \
    make && make install
