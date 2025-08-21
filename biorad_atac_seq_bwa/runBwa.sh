#!/bin/bash
set -e

#BEGIN ARGUMENT PARSING
function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ /path/to/reference/index/:/genome/ bioraddbg/bwa -i input_fastq_dir -r input_reference_directory -o output_dir";
    echo "	";
    echo "	-i | --input_fastq_directory		: Input directory containing debarcoded fastq files";
    echo "	-r | --input_reference_directory		: Input directory containing BWA genome index files";
    echo "	-o | --output_directory		: Output directory to write files";
    echo "	-h | --help			: This message";
    echo "	";
}

function parse_args
{
	# positional args
	args=()

	# named args
	while [ "$1" != "" ]; do
		case "$1" in
			-i | --input_fastq_directory )		fastq_dir="$2";		shift;;
			-r | --input_reference_directory )	ReferenceGenome="$2";	shift;;
			-o | --output_directory )		output_dir="$2";		shift;;
			-h | --help )					usage;					exit;; # quit and show usage
			* )								args+=("$1")			# if no match, add it to the positional args
		esac
	shift # move to next kv pair
	done

	# restore positional args
	set -- "${args[@]}"

	#Input data directory selected?
	if [[ -z "$fastq_dir" ]]; then
		echo "No input fastq directory selected."
		usage
		exit 1;
	fi

	#Input data directory exists?
	if [[ ! -d "$fastq_dir" ]]; then
		echo "Input directory does not exist -- provide a directory with fastq files."
		exit 1;
	fi

	#Output data directory selected?
	if [[ -d "$output_dir" ]]; then
		echo "Output directory already exists -- will not overwrite."
		exit 1;
	fi

	if [[ -z "$ReferenceGenome" ]]; then
		echo "No reference genome directory provided.";
		exit 1;
	fi

	#check for bwa index files
	numBwaFiles=$(ls "$ReferenceGenome" | grep -E "amb|ann|bwt|pac|sa" | wc -l)
	if [[ ! "$numBwaFiles" -eq "5" ]]; then
		echo "No BWA index found / incorrect number of index files found in input_reference_directory."
		exit 1;
	fi

	refReport=$(basename "$ReferenceGenome"/*.pac .pac)
}

function run
{
  parse_args "$@"

  echo "you passed in..."
  echo "FASTQ Directory: $fastq_dir"
  echo "Output Directory: $output_dir"
  echo "Reference genome: $refReport"
}

run "$@";

#BEGIN FUNCTION

set -x

# ReferenceGenome="$1"
# fastq_dir="$2"
# out_dir="$3"

mkdir -p "$output_dir"
mkdir -p "$output_dir"/tmp

fastqR1=$(find -L "$fastq_dir"/R1.fastq.gz)
fastqR2=$(find -L "$fastq_dir"/R2.fastq.gz)

/bwa-0.7.17/bwa mem -M -t $(nproc) -L 5 "$ReferenceGenome"/"$refReport" $fastqR1 $fastqR2 | /samtools-1.9/samtools sort -@ $(nproc) -T "$output_dir"/tmp/alignments -O bam -o "$output_dir"/alignments.possorted.bam

rm -r "$output_dir"/tmp

/samtools-1.9/samtools index -@ $(nproc) "$output_dir"/alignments.possorted.bam

/samtools-1.9/samtools idxstats "$output_dir"/alignments.possorted.bam | cut -f1 | grep chr > "$output_dir"/idxstats.txt

python2 /tagBamFile.py "$output_dir"/alignments.possorted.bam "$output_dir"/idxstats.txt "$output_dir" $(nproc)

/samtools-1.9/samtools merge -@ $(nproc) "$output_dir"/alignments.possorted.tagged.bam $(find -L "$output_dir" | grep chr)

/samtools-1.9/samtools index -@ $(nproc) "$output_dir"/alignments.possorted.tagged.bam

rm $(find -L "$output_dir" | grep chr)
rm "$output_dir"/alignments.possorted.bam
rm "$output_dir"/alignments.possorted.bam.bai

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.bwa-version.txt
fi
