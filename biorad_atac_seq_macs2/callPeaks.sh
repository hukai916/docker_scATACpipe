#!/bin/bash

set -e

#BEGIN ARGUMENT PARSING
function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/macs2 -r reference_genome -i input_deconvolution_directory -o output_dir";
    echo "	";
    echo "	-r | --reference_genome		: Reference genome: hg19, mm10, or hg19-mm10";
    echo "	-i | --input_deconvolution_directory		: Input directory containing a .bam file and index";
    echo "	-o | --output_directory		: Output directory to write files";
    echo "	-h | --help					: This message";
    echo "	";
}

function parse_args
{
	# positional args
	args=()

	# named args
	while [ "$1" != "" ]; do
		case "$1" in
			-r | --reference_genome )		ReferenceGenome="$2";	shift;;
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
		echo "No reference genome selected."
		usage
		exit 1;
	fi

	#Valid reference genome?
	case "$ReferenceGenome" in 
		hg19|mm10|hg19-mm10)
			echo Using "$ReferenceGenome" ;; 
		*)
			echo "Invalid reference genome selected."
			usage
			exit 1;;
	esac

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

bamFile=$(find "$input_dir" | grep .bap.bam$)
sampleName=$(basename $bamFile .bap.bam)

if [[ -d "$output_dir" ]]; then
	echo "Peak calls already exist -- will not overwrite -- exiting."
	exit 1
fi

mkdir -p "$output_dir"

macs2 callpeak --treatment $bamFile --format BAMPE --name $sampleName --nomodel --nolambda --call-summits --outdir "$output_dir"

chromSizesFile=/bedtools/chrom_$ReferenceGenome.sizes
blacklistFile=/blacklist/$ReferenceGenome.full.blacklist.bed

Rscript /summitsToCleanPeaks.R --peak_width 250 --fdr_threshold 0.01 --output_directory "$output_dir" --name $sampleName "$output_dir"/"$sampleName"_summits.bed $chromSizesFile $blacklistFile

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.call-peaks-version.txt
fi
