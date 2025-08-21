#!/bin/bash

set -e

#BEGIN ARGUMENT PARSING
function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/atac-seq-cell-filter -r reference_genome -i input_dir -o output_dir -e expected_cells -n cell_number";
    echo "	";
    echo "	-r | --reference_genome		: Reference genome: hg19, mm10, or hg19-mm10";
    echo "	-i | --input_directory		: Input directory containing a .bam file and index";
    echo "	-o | --output_directory		: Output directory to write files";
    echo " 	-e | --expected_cells		: Expected cell count [Default: NULL]"
    echo " 	-n | --cell_number		: Returns exactly this cell number; overrides --expected_cells if both arguments contain non-NULL values. [Default: NULL]"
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
			-r | --reference_genome )		ReferenceGenome="$2";	shift;;
			-i | --input_directory )		input_dir="$2";		shift;;
			-o | --output_directory )		output_dir="$2";		shift;;
			-e | --expected_cells )			expected_cells="$2";		shift;;
			-n | --cell_number )			cell_number="$2";		shift;;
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
		hg19|hg38|mm10|hg19-mm10)
			echo Using "$ReferenceGenome" ;;
		*)
			echo "Invalid reference genome selected."
			usage
			exit 1 ;;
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

	#Handle expected cells; first check if is empty or NULL, set to NULL if yes
	if [[ -z "$expected_cells" ]] || [[ "$expected_cells" == "NULL" ]]; then
		expected_cells="NULL";
	fi

	#Otherwise expected cells exists, check for integer.
	case "$expected_cells" in
		NULL)
			expected_cells="NULL" ;;
		''|*[!0-9]*)
			echo "Invalid expected cells input. Enter an integer, NULL, or omit."
			usage
			exit 1 ;;
		*)
			echo "Expecting $expected_cells cells." ;;
	esac

	#Handle cell number; first check if is empty or NULL, set to NULL if yes
	if [[ -z "$cell_number" ]] || [[ "$cell_number" == "NULL" ]]; then
		cell_number="NULL"
	fi

	#Otherwise cell number exists, check for integer. If integer, set expected_cells to null
	case "$cell_number" in
		NULL)
			cell_number="NULL" ;;
		''|*[!0-9]*)
			echo "Invalid cell number input. Enter an integer, NULL, or omit."
			usage
			exit 1;;
		*)
			echo "Will return exactly $cell_number cells."
			expected_cells="NULL" ;;
	esac
}

function run
{
	parse_args "$@"
	echo "you passed in..."
	echo "Reference Genome: $ReferenceGenome"
	echo "Input Directory: $input_dir"
	echo "Output Directory: $output_dir"
	echo "Expected Cells: $expected_cells"
	echo "Cell Number: $cell_number"
}

run "$@";

#BEGIN RUNNING FUNCTION
set -x

# ReferenceGenome="$1"
# input_dir="$2"
# output_dir="$3"
# expected_cells="$4"
# cell_number="$5"

mkdir -p "$output_dir"

bamFile=$(find "$input_dir"| grep .bam$)
idxFile=$(find "$input_dir" | grep .bam.bai$)

sampleName=$(basename $bamFile .bap.bam)

Rscript /dropBarcodeUniqueCounts.R $bamFile "$output_dir"/ $sampleName 6

wait

Rscript /pyDensityCalc.R "$output_dir"/$sampleName.dropBarcodeUniqueReadCounts.csv "$output_dir" $sampleName drops "$expected_cells" "$cell_number"

wait

#count beads per drop
kneeCallFile=$(find "$output_dir" | grep aboveKneeBarcodes.csv)

Rscript /beadsPerDrop.R $kneeCallFile "$output_dir" $sampleName

#crosstalk if ReferenceGenome is set to hg19_mm10
if [ $ReferenceGenome = "hg19-mm10" ]; then
        python2 /split_count_species.py $bamFile /bedtools/chrom_hg19-mm10.sizes $(nproc) "$output_dir"
        wait
        Rscript /plotCrosstalk.R "$output_dir"
fi

samtools idxstats $bamFile | cut -f1 | grep chr > "$output_dir"/idxstats.txt

python2 /tagBamFile.py $bamFile "$output_dir"/idxstats.txt "$output_dir" $kneeCallFile $(nproc)

samtools cat "$output_dir"/*.bam | samtools sort -@ $(nproc) - > "$output_dir"/$sampleName.final.bam

rm $(find "$output_dir" | grep chr)
rm "$output_dir"/idxstats.txt

samtools index -@ $(nproc) "$output_dir"/$sampleName.final.bam

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.cell-filter-version.txt
fi
