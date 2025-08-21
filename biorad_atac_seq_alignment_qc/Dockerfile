FROM hukai916/biorad_atac_seq_bwa:0.1

RUN apt-get update \
   &&  apt-get install -y curl bzip2 make gcc zlib1g-dev libncurses5-dev wget python-pip libbz2-dev liblzma-dev openjdk-8-jre-headless
ENV version=2.18.4
RUN wget https://github.com/broadinstitute/picard/releases/download/${version}/picard.jar
COPY runAlignmentQC.sh .
COPY gen_db_output.py .
COPY LICENSE.txt .
