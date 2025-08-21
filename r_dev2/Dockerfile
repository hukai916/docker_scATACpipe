## Emacs, make this -*- mode: sh; -*-

FROM debian:testing

LABEL org.label-schema.license="GPL-2.0" \
      org.label-schema.vcs-url="https://github.com/rocker-org/r-base" \
      org.label-schema.vendor="Rocker Project" \
      maintainer="Dirk Eddelbuettel <edd@debian.org>"

## Set a default user. Available via runtime flag `--user docker`
## Add user to 'staff' group, granting them write privileges to /usr/local/lib/R/site.library
## User should also have & own a home directory (for rstudio or linked volumes to work properly).
RUN useradd docker \
	&& mkdir /home/docker \
	&& chown docker:docker /home/docker \
	&& addgroup docker staff

RUN apt-get update \
	&& apt-get install -y --no-install-recommends \
		ed \
		less \
		locales \
		vim-tiny \
		wget \
		ca-certificates \
		fonts-texgyre \
	&& rm -rf /var/lib/apt/lists/*

## Configure default locale, see https://github.com/rocker-org/rocker/issues/19
RUN echo "en_US.UTF-8 UTF-8" >> /etc/locale.gen \
	&& locale-gen en_US.utf8 \
	&& /usr/sbin/update-locale LANG=en_US.UTF-8

ENV LC_ALL en_US.UTF-8
ENV LANG en_US.UTF-8

## Use Debian unstable via pinning -- new style via APT::Default-Release
RUN echo "deb http://http.debian.net/debian sid main" > /etc/apt/sources.list.d/debian-unstable.list \
        && echo 'APT::Default-Release "testing";' > /etc/apt/apt.conf.d/default \
        && echo 'APT::Install-Recommends "false";' > /etc/apt/apt.conf.d/90local-no-recommends

## During the freeze, new (source) packages are in experimental and we place the binaries in our PPA
RUN echo "deb http://deb.debian.org/debian experimental main" > /etc/apt/sources.list.d/experimental.list \
    && echo "deb [trusted=yes] https://eddelbuettel.github.io/ppaR400 ./" > /etc/apt/sources.list.d/edd-r4.list

    RUN apt-get update -qq \
    	&& apt-get install -t unstable -y --no-install-recommends \
    		bash-completion \
    		bison \
    		debhelper \
    		default-jdk \
    		g++ \
    		gcc \
    		gdb \
    		gfortran \
    		groff-base \
    		libblas-dev \
    		libbz2-dev \
    		libcairo2-dev/unstable \
    		libcurl4-openssl-dev \
    		libjpeg-dev \
    		liblapack-dev \
    		liblzma-dev \
    		libncurses5-dev \
    		libpango1.0-dev \
    		libpcre3-dev \
    		libpng-dev \
    		libreadline-dev \
    		libtiff5-dev \
    		libx11-dev \
    		libxt-dev \
    		mpack \
    		subversion \
    		tcl8.6-dev \
    		texinfo \
    		texlive-base \
    		texlive-extra-utils \
    		texlive-fonts-extra \
    		texlive-fonts-recommended \
    		texlive-generic-recommended \
    		texlive-latex-base \
    		texlive-latex-extra \
    		texlive-latex-recommended \
    		tk8.6-dev \
    		x11proto-core-dev \
    		xauth \
    		xdg-utils \
    		xfonts-base \
    		xvfb \
    		zlib1g-dev

COPY R-devel_2021-04-15.tar.gz .
