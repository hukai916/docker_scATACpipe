#!/usr/bin/env bash

set -e

#BEGIN ARGUMENT PARSING
function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ -v /path/to/genome.fa/:/genome/ bioraddbg/alignmentqc -r reference_genome_fasta -i input_dir -o output_dir";
    echo "	";
    echo "	-r | --reference_genome_fasta		: Path to FASTA sequence for the reference genome used in alignment";
    echo "	-i | --input_directory		: Input directory containing a .bam file and index";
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
			-r | --reference_genome_fasta )		ReferenceGenome="$2";	shift;;
			-i | --input_directory )		input_dir="$2";		shift;;
			-o | --output_directory )		output_dir="$2";		shift;;
			-h | --help )					usage;					exit;; # quit and show usage
			* )								args+=("$1")			# if no match, add it to the positional args
		esac
	shift # move to next kv pair
	done

	# restore positional args
	set -- "${args[@]}"

	#validate required args

	#Reference genome entered?
	if [[ -z "$ReferenceGenome" ]]; then
		echo "No reference genome FASTA path input."
		usage
		exit 1;
	fi

	#Input data directory selected?
	if [[ -z "$input_dir" ]]; then
		echo "No input directory selected."
		usage
		exit 1;
	fi

	#Input data directory exists?
	if [[ ! -d "$input_dir" ]]; then
		echo "Input directory does not exist -- provide a directory with a .bam file and index."
		exit 1;
	fi

	#Output data directory selected?
	if [[ -d "$output_dir" ]]; then
		echo "Output directory already exists -- will not overwrite."
		exit 1;
	fi
}

function run
{
	parse_args "$@"
	echo "you passed in..."
	echo "Reference Genome: $ReferenceGenome"
	echo "Input Directory: $input_dir"
	echo "Output Directory: $output_dir"
}

run "$@";

#BEGIN RUNNING FUNCTION
set -x

# input_dir="$1"
# output_dir="$2"
# ReferenceGenome="$3"

# Total aligned read 1
# samtools view -f 64 -F 4 -c /mnt/scratch/data/N701_Exp69_sample1_S1.bam

# Total aligned read 2
# samtools view -f 128 -F 4 -c /mnt/scratch/data/N701_Exp69_sample1_S1.bam

# Total aligned read pairs
# samtools view -f 64 -F 12 -c /mnt/scratch/data/N701_Exp69_sample1_S1.bam

# Percent mismatches
# ??

# Total Duplicate aligned reads
# samtools view -f 1024 -F 4 -c /mnt/scratch/data/N701_Exp69_sample1_S1.bam

# Percent unique mitochondrial reads
# ??

mkdir -p "$output_dir"

for bam in $(find -L "$input_dir" -type f -name '*.bam'); do
    name=$(basename "$bam" .bam)
    # Picard Stats
    java -jar /picard.jar CollectAlignmentSummaryMetrics R="$ReferenceGenome" INPUT="$bam" OUTPUT="$output_dir"/"$name".aligment_summary_qc.txt
done

python /gen_db_output.py "$output_dir" "$output_dir"/"$name".aligment_summary_qc.txt

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.alignment-qc-version.txt
fi
