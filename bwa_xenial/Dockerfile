FROM hukai916/miniconda3_xenial:0.1

# Create conda env: conda_bwa
COPY conda_bwa.yaml .
RUN \
  conda env update -n base -f conda_bwa.yaml \
  && conda clean -a

# V.2: add pysam, regex, Bio, bedtools already installed
RUN conda install -c conda-forge biopython
RUN conda install -c bioconda pysam
RUN conda install -c conda-forge regex

# V.3: add scutls v0.1.5
RUN pip install scutls==0.1.5

# V.4: add BBMap
RUN conda install -c bioconda bbmap
