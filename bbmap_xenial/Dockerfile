FROM hukai916/miniconda3_xenial:0.1

# Create conda env: conda_bwa
COPY BBMap_38.99.tar.gz .
RUN \
  tar -xvzf BBMap_38.99.tar.gz

ENV PATH="/bbmap:${PATH}"

# java is required for bbmap
RUN apt-get update && apt-get install -q -y --no-install-recommends default-jre

# also install bc
RUN apt-get update && apt-get install -q -y --no-install-recommends bc 
