#!/bin/bash
set -e

#BEGIN ARGUMENT PARSING
function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/deconvolute -i input_alignments_dir -f input_alignments_filter -o output_dir -r reference_genome";
    echo "	";
    echo "	-i | --input_alignments_directory		: Input directory containing .bam file and index";
    echo "	-f | --input_filter_directory		: Input directory containing filtration output";
    echo "	-o | --output_directory		: Output directory to write files";
    echo "	-r | --reference_genome		: Reference genome for .bam alignments hg19, hg38, mm10, or hg19-mm10"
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
			-i | --input_alignments_directory )		input_alignments_dir="$2";		shift;;
			-f | --input_filter_directory )		input_filter_dir="$2";		shift;;
			-o | --output_directory )		output_dir="$2";		shift;;
			-r | --reference_genome )		ReferenceGenome="$2";	shift;;
			-h | --help )					usage;					exit;; # quit and show usage
			* )								args+=("$1")			# if no match, add it to the positional args
		esac
	shift # move to next kv pair
	done

	# restore positional args
	set -- "${args[@]}"

	#Input data directory selected?
	if [[ -z "$input_alignments_dir" ]]; then
		echo "No input alignments directory selected."
		usage
		exit 1;
	fi

	#Input data directory exists?
	if [[ ! -d "$input_alignments_dir" ]]; then
		echo "Input alignments directory does not exist -- provide a directory with .bam file and index."
		exit 1;
	fi

	if [[ -z "$input_filter_dir" ]]; then
		echo "No input filter directory selected."
		usage
		exit 1;
	fi

	#Input data directory exists?
	if [[ ! -d "$input_filter_dir" ]]; then
		echo "Input filter directory does not exist -- provide a directory with filtration output."
		exit 1;
	fi

	#Reference genome entered?
	if [[ -z "$ReferenceGenome" ]]; then
		echo "No reference genome selected."
		usage
		exit 1;
	fi

	#Valid reference genome?
	case "$ReferenceGenome" in
		hg19|hg38|mm10|hg19-mm10)
			echo Using "$ReferenceGenome" ;;
		*)
			echo "Invalid reference genome selected."
			usage
			exit 1 ;;
	esac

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
  echo "Input Alignments Directory: $input_alignments_dir"
  echo "Input Filter Directory: $input_filter_dir"
  echo "Output Directory: $output_dir"
  echo "Reference Genome: $ReferenceGenome"
}

run "$@";

#BEGIN RUNNING FUNCTION

set -x

# ReferenceGenome="$1"
# input_alignments_dir="$2"
# input_filter_directory="$3"
# output_dir="$4"

#find bamfile in /data/alignment
bamFile=$(find -L "$input_alignments_dir" | grep .bam$)
idxFile=$(find -L "$input_alignments_dir" | grep .bam.bai$)

# Create output dir
if [[ ! -d "$output_dir" ]]; then
	mkdir "$output_dir"
fi

mkdir -p "$output_dir"

# Source the bap venv
source /br_tools/bap_venv/bin/activate

#process bamfile with bap
bap bam -i $bamFile -bt XB -dt DB -r $ReferenceGenome -ji $(cat "$input_filter_dir"/jaccard/threshold.csv | cut -f1 -d,) -wl "$input_filter_dir"/whitelist/bap_bead_whitelist.csv -o "$output_dir"

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.deconvolute-version.txt
fi
