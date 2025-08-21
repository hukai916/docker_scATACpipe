FROM ubuntu:16.04

# essential tools
RUN apt-get update && apt-get install -y --no-install-recommends \
	poppler-utils \
	imagemagick \
		# above 2 required for converting pdf to jpeg and merging jpeg
	build-essential
		# above is required by R::devtools and MACS2 (gcc)

# other utility tools
RUN apt-get update && apt-get install -y --no-install-recommends \
	less \
	wget \
	git

# install base R: adapted from https://github.com/rocker-org/rocker/blob/master/r-ubuntu/focal/Dockerfile
	# step1: preparation
RUN useradd docker \
	&& mkdir /home/docker \
	&& chown docker:docker /home/docker \
	&& addgroup docker staff
RUN apt-get update && apt-get install -y --no-install-recommends \
	software-properties-common \
  dirmngr \
  ed \
	locales \
	vim-tiny \
	ca-certificates \
	&& add-apt-repository --enable-source --yes "ppa:marutter/rrutter4.0" \
  && add-apt-repository --enable-source --yes "ppa:c2d4u.team/c2d4u4.0+"
RUN echo "en_US.UTF-8 UTF-8" >> /etc/locale.gen \
	&& locale-gen en_US.utf8 \
	&& /usr/sbin/update-locale LANG=en_US.UTF-8
ENV LC_ALL en_US.UTF-8
ENV LANG en_US.UTF-8
ENV DEBIAN_FRONTEND noninteractive
ENV TZ UTC

	# step2: install specific version of R
RUN apt-get update && apt-get install -y --no-install-recommends apt-transport-https
# above is required for fetching r sources
RUN apt-key adv --keyserver keyserver.ubuntu.com --recv-keys E298A3A825C0D65DFD57CBB651716619E084DAB9
RUN add-apt-repository "deb https://cloud.r-project.org/bin/linux/ubuntu $(lsb_release -cs)-cran40/"
RUN apt-get update \
  && apt-get install -y --no-install-recommends \
  littler \
  r-base=4.1.2-1.1604.0 \
  r-recommended=4.1.2-1.1604.0 \
  r-base-core=4.1.2-1.1604.0 \
  r-base-dev=4.1.2-1.1604.0 \
  && ln -s /usr/lib/R/site-library/littler/examples/install.r /usr/local/bin/install.r \
 	&& ln -s /usr/lib/R/site-library/littler/examples/install2.r /usr/local/bin/install2.r \
 	&& ln -s /usr/lib/R/site-library/littler/examples/installGithub.r /usr/local/bin/installGithub.r \
 	&& ln -s /usr/lib/R/site-library/littler/examples/testInstalled.r /usr/local/bin/testInstalled.r \
 	&& install.r docopt \
 	&& rm -rf /tmp/downloaded_packages/ /tmp/*.rds \
 	&& rm -rf /var/lib/apt/lists/*

RUN R -e 'install.packages("BiocManager")'
RUN R -e 'BiocManager::install("GEOquery")'
RUN R -e 'BiocManager::install("oligo")'
RUN R -e 'BiocManager::install("affycoretools")'
RUN R -e 'BiocManager::install("limma")'
RUN R -e 'BiocManager::install("pd.hg.u133.plus.2")'
RUN R -e 'BiocManager::install("hgu133plus2.db")'
RUN R -e 'BiocManager::install("magrittr")'
RUN R -e 'BiocManager::install("limma")'
RUN R -e 'install.packages("WriteXLS")'
RUN R -e 'install.packages("umap")'
RUN R -e 'install.packages("data.table")'
RUN R -e 'install.packages("maptools")'
