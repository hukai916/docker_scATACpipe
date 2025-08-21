bioraddbg/atac-seq-debarcode-dbg
========
This Docker container provides an easy to use Docker interface to our debarcoding tool with settings tailored for Bio-Rad Single Cell ATAC-seq chemistry.

Simply point the container at a directory of FASTQ files to parse bead barcodes from reads and append them to the read name for downstream processing.

Bio-Rad Single Cell ATAC-seq Pipeline
========
This container is a mandatory step in any Bio-Rad Single Cell ATAC-seq workflow. This container takes in and writes out FASTQ files, parsing the barcode sequence out of Read 1 and appending it to the read name for both Read 1 and Read 2. These barcodes are processed out of the read name after alignment. At this point, multiple FASTQ files are merged into a single R1 and R2 file.

__Upstream:__ FASTQ files generated from an Illumina sequencer, optionally quality and adapter trimmed.

__Downstream:__ A single R1 and R2 FASTQ for alignment.

How to use this container
========

Containers in the Bio-Rad Single Cell ATAC-seq Toolkit are designed to process files in an input directory and write to an output directory, both mounted from the local filesystem as a Docker volume. 

Each container expects as input the path to a directory containing its input file(s) and the path to a directory to write its output.

__Typical Usage:__

A directory on the local filesystem containing FASTQ files is exposed inside the Docker container. The Docker container then finds the R1 and R2 FASTQ file, performs barcode parsing from R1, appends the barcode to the read name, then merges all input R1 files together and all input R2 files together such that a single R1 and R2 FASTQ are output. Only reads that are correctly debarcoded are merged.

In the example below, `/path/to/sample` is a directory on the local filesystem containing FASTQ files.

`-v` exposes `/path/to/sample` on the local filesystem as `/data/` inside the Docker container.

`-i` is the path to the directory containing input FASTQ files inside the Docker container.

`-o` is the path to the directory to write debarcoded FASTQ outputs.

`-f` is the barcode format. The only accepted format is v2.1.

```bash

> docker run \
	-v /path/to/sample/:/data/ \
	bioraddbg/atac-seq-debarcode-dbg \
	-i /data/fastq_files/ \
	-o /data/debarcoded_fastq_files/ \
	-f v2.1

```

The user will then see a results written to a new directory on the local filesystem at `/path/to/sample/debarcoded_fastq_files/`

__Advanced Usage:__

The Entrypoint to this Docker container can be overridden if the user wishes to use the container interactively. The user can simply pass `--entrypoint "/bin/bash"` after mounting volumes. BAP can then be launched manually from the command line.

```bash

> docker run -it \
	-v /path/to/sample/:/data/ \
	--entrypoint "/bin/bash" \
	bioraddbg/atac-seq-debarcode-dbg

```

Help
========
All Docker containers in the Bio-Rad Single Cell ATAC-seq Toolkit have a basic help file.
```bash
> docker run bioraddbg/atac-seq-debarcode-dbg --help
```
```console
usage: docker run -v /path/to/sample/:/data/ bioraddbg/atac-seq-debarcode-dbg -i input_dir -o output_dir -f v2.1

	-i | --input_directory		: Input directory containing fastq files for debarcoding.
	-o | --output_directory		: Output directory to write files
	-f | --barcode_format		: v2.1
	-h | --help			: This message
```