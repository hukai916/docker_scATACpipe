FROM ubuntu:16.04

# essential tools
RUN apt-get update && apt-get install -y --no-install-recommends \
	build-essential
		# above is required by R::devtools and MACS2 (gcc)

# other utility tools
RUN apt-get update && apt-get install -y --no-install-recommends \
	less \
	wget \
	git

# install Rstudio
RUN apt-get update && apt-get install -y gdebi-core
RUN wget --no-check-certificate https://download2.rstudio.org/server/debian9/x86_64/rstudio-server-2022.02.2-485-amd64.deb
RUN gdebi rstudio-server-2022.02.2-485-amd64.deb
RUN rm rstudio-server-2022.02.2-485-amd64.deb

# prepare to install R from Rstudio
RUN apt update && apt install libcurl4-gnutls-dev
# RUN apt update && apt install

# install R
ARG R_VERSION=4.2.0
ARG OS_IDENTIFIER=ubuntu-1804
RUN wget --no-check-certificate https://cdn.rstudio.com/r/${OS_IDENTIFIER}/pkgs/r-${R_VERSION}_1_amd64.deb
#RUN apt-get update -q && \
#    DEBIAN_FRONTEND=noninteractive apt-get install -f -y ./r-${R_VERSION}_1_amd64.deb && \
#    ln -s /opt/R/${R_VERSION}/bin/R /usr/bin/R && \
#    ln -s /opt/R/${R_VERSION}/bin/Rscript /usr/bin/Rscript && \
#    ln -s /opt/R/${R_VERSION}/lib/R /usr/lib/R && \
#    rm r-${R_VERSION}_1_amd64.deb && \
#    rm -rf /var/lib/apt/lists/*

# CMD ["R"]
