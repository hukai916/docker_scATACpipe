FROM hukai916/miniconda3_xenial:0.1

# Create conda env: conda_bwa
COPY conda_minimap2.yaml .
RUN \
  conda env update -n base -f conda_minimap2.yaml \
  && conda clean -a
