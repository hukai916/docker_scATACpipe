FROM ubuntu:16.04

RUN apt-get update && apt-get install -y --no-install-recommends \
	less \
	wget \
	git \
  alien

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

ARG R_VERSION=4.1.2
RUN wget --no-check-certificate https://cdn.rstudio.com/r/centos-7/pkgs/R-${R_VERSION}-1-1.x86_64.rpm
RUN alien R-${R_VERSION}-1-1.x86_64.rpm && dpkg –i R-${R_VERSION}-1-1.x86_64.deb
