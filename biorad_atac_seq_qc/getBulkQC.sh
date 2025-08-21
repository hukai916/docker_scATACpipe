#!/bin/bash

#BEGIN ARGUMENT PARSING
set -e

function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/atac-seq-qc -r reference_genome -d deconvolution_input_directory -p peaks_input_directory -o output_dir"
    echo "	";
    echo "	-r | --reference_genome		: Reference genome: hg19, mm10, or hg19-mm10";
    echo "	-d | --deconvolution_input_directory	: Directory containing output of deconvolution";
    echo "	-p | --peaks_input_directory	: Directory containing output of peak calling"
    echo "	-o | --output_directory		: Output directory to write files";
    echo "	-h | --help		: This message";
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
			-d | --deconvolution_input_directory )		input_dir_deconvolution="$2";		shift;;
			-p | --peaks_input_directory )		input_dir_peaks="$2";		shift;;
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
			exit 1 ;;
	esac

	#Input deconvolution directory selected?
	if [[ -z "$input_dir_deconvolution" ]]; then
		echo "No input deconvolution directory selected."
		usage
		exit 1;
	fi

	#Input deconvolution directory exists?
	if [[ ! -d "$input_dir_deconvolution" ]]; then
		echo "Input deconvolution directory does not exist -- provide a directory with a .bam file and index."
		exit 1;
	fi

	#Input peaks directory selected?
	if [[ -z "$input_dir_peaks" ]]; then
		echo "No input peaks directory selected."
		usage
		exit 1;
	fi

	#Input peaks directory exists?
	if [[ ! -d "$input_dir_peaks" ]]; then
		echo "Input peaks directory does not exist -- provide a directory with peak calls."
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
	echo "Input Deconvolution Directory: $input_dir_deconvolution"
	echo "Input Peaks Directory: $input_dir_peaks"
	echo "Output Directory: $output_dir"
}

run "$@";

#BEGIN RUNNING FUNCTION
set -x

# ReferenceGenome="$1"
# input_dir_deconvolution="$2"
# input_dir_peaks="$3"
# output_dir="$4"

mkdir -p "$output_dir"

bamFile=$(find "$input_dir_deconvolution" | grep bam$)

tssFile=$(find /TSS | grep TSS/"$ReferenceGenome".refGene.tss.2k.bed)

python2 /calcTss.py $bamFile $tssFile 2000 "$output_dir" $(nproc)

peakFile=$(find "$input_dir_peaks" | grep .fixedwidthpeaks.bed)

bedtools intersect -a $bamFile -b $peakFile > "$output_dir"/readsInPeaks.bam

readsInPeaks=$(samtools view -c "$output_dir"/readsInPeaks.bam)
totalReads=$(samtools view -c $bamFile)

printf %.2f $(echo $readsInPeaks/$totalReads | bc -l) >> "$output_dir"/frip.txt

rm "$output_dir"/readsInPeaks.bam

bedtools intersect -a $bamFile -b $tssFile > "$output_dir"/readsInTss.bam

readsInTSS=$(samtools view -c "$output_dir"/readsInTss.bam)

printf %.2f $(echo $readsInTSS | bc -l) >> "$output_dir"/readsInTss.txt
printf %.2f $(echo $totalReads | bc -l) >> "$output_dir"/totalDedupedReads.txt

rm "$output_dir"/readsInTss.bam

java -jar /picard.jar CollectInsertSizeMetrics I=$bamFile O="$output_dir"/insert_size_metrics.txt H="$output_dir"/insert_size_histogram.pdf VALIDATION_STRINGENCY=SILENT

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.atac-qc-version.txt
fi
