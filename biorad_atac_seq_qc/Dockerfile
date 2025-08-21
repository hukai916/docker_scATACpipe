ADD file:c02de920036d851cccaedd7f9ed93d48c960ada8e7e839bd2e79ab7b0d7a12d6 in / 118MB 
RUN set -xe
   &&  echo '#!/bin/sh' > /usr/sbin/policy-rc.d
   &&  echo 'exit 101' >> /usr/sbin/policy-rc.d
   &&  chmod +x /usr/sbin/policy-rc.d
   &&  dpkg-divert --local --rename --add /sbin/initctl
   &&  cp -a /usr/sbin/policy-rc.d /sbin/initctl
   &&  sed -i 's/^exit.*/exit 0/' /sbin/initctl
   &&  echo 'force-unsafe-io' > /etc/dpkg/dpkg.cfg.d/docker-apt-speedup
   &&  echo 'DPkg::Post-Invoke { "rm -f /var/cache/apt/archives/*.deb /var/cache/apt/archives/partial/*.deb /var/cache/apt/*.bin || true"; };' > /etc/apt/apt.conf.d/docker-clean
   &&  echo 'APT::Update::Post-Invoke { "rm -f /var/cache/apt/archives/*.deb /var/cache/apt/archives/partial/*.deb /var/cache/apt/*.bin || true"; };' >> /etc/apt/apt.conf.d/docker-clean
   &&  echo 'Dir::Cache::pkgcache ""; Dir::Cache::srcpkgcache "";' >> /etc/apt/apt.conf.d/docker-clean
   &&  echo 'Acquire::Languages "none";' > /etc/apt/apt.conf.d/docker-no-languages
   &&  echo 'Acquire::GzipIndexes "true"; Acquire::CompressionTypes::Order:: "gz";' > /etc/apt/apt.conf.d/docker-gzip-indexes
   &&  echo 'Apt::AutoRemove::SuggestsImportant "false";' > /etc/apt/apt.conf.d/docker-autoremove-suggests 745B 
RUN rm -rf /var/lib/apt/lists/* 0B 
RUN mkdir -p /run/systemd
   &&  echo 'docker' > /run/systemd/container 7B 
CMD ["/bin/bash"] 0B 
MAINTAINER Bio-Rad Support <support@bio-rad.com> 0B 
RUN apt-get update
   &&  apt-get install -y openjdk-8-jre-headless wget python-pip bedtools zlib1g-dev liblzo2-dev python-tk samtools r-base bc 720MB 
RUN apt-get update
   &&  apt-get install -y python3
   &&  apt-get install -y python3-dev
   &&  apt-get install -y libcurl4-openssl-dev
   &&  apt-get install -y libssl-dev
   &&  apt-get install -y python3-venv 99.3MB 
RUN pip install --upgrade pip 9.35MB 
RUN pip install pybedtools
   &&  pip install numpy
   &&  pip install metaseq
   &&  pip install matplotlib 486MB 
ENV version=2.18.4 0B 
RUN wget https://github.com/broadinstitute/picard/releases/download/${version}/picard.jar 13.3MB 
COPY file:9dcf88de8c7ff12a5211e10af0ea626a7a0708bd9de65717cfacf841cc50ac00 in /calcTss.py 2.21kB 
COPY file:cd46b7dbf80b3556799c03ddfc470933bbb547f9ae4895f70cf04c292786727d in /getBulkQC.sh 3.99kB 
COPY dir:227397179c03519f0bb7d46784b167269fd648b380a122adfee1e3d60c1d4f9d in /TSS 3.75MB 
COPY file:845c5d9cf00c5c636046eb233c49dd49fcfe5458ffa542f4e546ff88848295fb in /LICENSE.txt 203kB 
ARG IMAGE_NAME 0B 
ARG SOURCE_BRANCH 0B 
ARG SOURCE_COMMIT 0B 
|3 IMAGE_NAME=index.docker.io/bioraddbg/atac-seq-qc:v1.0.0 SOURCE_BRANCH=v1.0.0 SOURCE_COMMIT=e95f2715da5777ab9ccc7fde035414583b9533cb /bin/sh -c printf "Container Name: $IMAGE_NAME\n" > imageInfo.txt 61B 
|3 IMAGE_NAME=index.docker.io/bioraddbg/atac-seq-qc:v1.0.0 SOURCE_BRANCH=v1.0.0 SOURCE_COMMIT=e95f2715da5777ab9ccc7fde035414583b9533cb /bin/sh -c printf "Source Branch: $SOURCE_BRANCH\n" >> imageInfo.txt 83B 
|3 IMAGE_NAME=index.docker.io/bioraddbg/atac-seq-qc:v1.0.0 SOURCE_BRANCH=v1.0.0 SOURCE_COMMIT=e95f2715da5777ab9ccc7fde035414583b9533cb /bin/sh -c printf "Source Commit: $SOURCE_COMMIT" >> imageInfo.txt 138B 
ENTRYPOINT ["/bin/bash" "/getBulkQC.sh"] 0B 
ENTRYPOINT [] 0B 
SIZE COMMENT
