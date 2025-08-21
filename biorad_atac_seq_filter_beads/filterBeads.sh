#!/bin/bash

set -e

#BEGIN ARGUMENT PARSING
function usage
{
	echo "	";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/filter-beads -r reference_genome -i input_dir -o output_dir";
    echo "	";
    echo "	-r | --reference_genome		: Reference genome: hg19, hg38, mm10, or hg19-mm10";
    echo "	-i | --input_directory		: Input directory containing a .bam file and index";
    echo "	-o | --output_directory		: Output directory to write files";
    echo "	-b | --bead_threshold		: Number of beads to pass through bead filtration [Default: NULL]";
    echo "	-f | --fragment_threshold	: Minimum fragment count to pass through bead filtration [Default: NULL]";
    echo "	-sc | --skip_count		: Skips .bam quantification step and allows overwrite of output directory, used when manually adjusting thresholds [Default: FALSE]";
    echo "  -bt | --barcode_tag		: Tag on bam file containing bead barcode [Default: XB]";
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
			-b | --bead_threshold )			beadThreshold="$2";		shift;;
			-f | --frag_threshold )			fragThreshold="$2";		shift;;
			-sc | --skip_count )			skipCount="$2";			shift;;
			-bt | --barcode_tag )			barcodeTag="$2";		shift;;
			-h | --help )					usage;					exit;; # quit and show usage
			* )								args+=("$1")			# if no match, add it to the positional args
		esac
	shift # move to next kv pair
	done

	# restore positional args
	set -- "${args[@]}"

	#validate required args

	#skip bamCounter.R?
	case "$skipCount" in TRUE|T|True|true|t) skip_count="TRUE" ;; *) skip_count="FALSE" ;; esac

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

	#Input dir contains only one bam and index?
	if [[ ! $(ls "$input_dir" | grep .bam | wc -l) -eq 2 ]]; then
		echo "Invalid input alignments; provide a directory with one .bam file and index."
		exit 1;
	fi

	#Output dir input?
	if [[ -z "$output_dir" ]]; then
		echo "No output directory input."
		exit 1;
	fi

	#Output dir exists?
	if [[ -d "$output_dir" ]] && [[ "$skip_count" == "FALSE" ]]; then
		echo "Output directory already exists -- will not overwrite."
		exit 1;
	fi

	#Bead threshold provided?
	if [[ -z "$beadThreshold" ]] || [[ "$beadThreshold" == "NULL" ]]; then
		beadThreshold="NULL";
	fi

	#Bead threshold numeric
	case "$beadThreshold" in
		NULL)
			beadThreshold="NULL" ;;
		''|*[!0-9]*)
			echo "Invalid bead threshold input. Enter an integer, NULL, or omit."
			usage
			exit 1 ;;
		*)
			echo "Whitelist will consist of $beadThreshold beads." ;;
	esac

	#Frag threshold provided?
	if [[ -z "$fragThreshold" ]] || [[ "$fragThreshold" == "NULL" ]]; then
		fragThreshold="NULL";
	fi

	#Frag threshold numeric
	case "$fragThreshold" in
		NULL)
			fragThreshold="NULL" ;;
		''|*[!0-9]*)
			echo "Invalid fragment threshold input. Enter an integer, NULL, or omit."
			usage
			exit 1 ;;
		*)
			echo "Passing through all beads above $fragThreshold." ;;
	esac

	#Barcode tag, default to XB
	if [[ -z "$barcodeTag" ]]; then
		barcodeTag="XB";
	fi

}

function run
{
	parse_args "$@"
	echo "you passed in..."
	echo "Reference Genome: $ReferenceGenome"
	echo "Input Directory: $input_dir"
	echo "Output Directory: $output_dir"
	echo "Bead Threshold: $beadThreshold"
	echo "Barcode Tag: $barcodeTag"
	echo "Fragment Threshold: $fragThreshold"
	echo "Skip Count set to: $skip_count"
}

run "$@";

#BEGIN RUNNING FUNCTION
set -x

# input_dir="$1"
# output_dir="$2"
# ReferenceGenome="$3"

mkdir -p "$output_dir"

bamFile=$(find -L "$input_dir" | grep .bam$)
bamIndex=$(find -L "$input_dir" | grep .bam.bai$)
Name=$(basename $bamFile .bam)
mkdir -p "$output_dir"/whitelist
bedGenome=$(find -L /bap/bap/anno/bedtools/ | grep chrom_$ReferenceGenome.sizes)
blacklistFile=$(find -L /bap/bap/anno/blacklist/ | grep /$ReferenceGenome.full)

if [[ "$skip_count" == "FALSE" ]]; then
	Rscript /bamCounter.R -nc $(nproc) -o $output_dir -bt $barcodeTag $bamFile $bamIndex $blacklistFile
fi

source /br_tools/bap_venv/bin/activate

# python /quantNuclearFrags.py -i /$bamFile --name $Name --output "$output_dir"/whitelist --barcode-tag "$barcodeTag" --min-fragments 0 --bedtools-genome $bedGenome --ncores $(nproc) --mapq 30
python /quantNuclearFrags.py -i $bamFile --name $Name --output "$output_dir"/whitelist --barcode-tag "$barcodeTag" --min-fragments 0 --bedtools-genome $bedGenome --ncores $(nproc) --mapq 30


cat "$output_dir"/whitelist/$Name.barcodequants.csv | cut -d, -f1,2 | tail -n +2 - > "$output_dir"/whitelist/$Name.filtered.barcodequants.csv

/usr/bin/Rscript /callBeadKnee.R -o "$output_dir"/whitelist/ -bt $beadThreshold -ft $fragThreshold "$output_dir"/whitelist/$Name.filtered.barcodequants.csv

cat "$output_dir"/whitelist/aboveKneeBarcodes.csv | cut -d, -f1 | tail -n +2 - > "$output_dir"/whitelist/bap_bead_whitelist.csv

mkdir -p "$output_dir"/bap_out/.internal/samples/
mkdir -p "$output_dir"/bap_out/
mkdir -p "$output_dir"/bap_out/final/
mkdir -p "$output_dir"/bap_out/temp/
mkdir -p "$output_dir"/bap_out/temp/filt_split/
mkdir -p "$output_dir"/bap_out/logs/
mkdir -p "$output_dir"/bap_out/temp/frag_overlap/
mkdir -p "$output_dir"/bap_out/temp/drop_barcode/
mkdir -p "$output_dir"/bap_out/knee/

python /bap/bap/bin/python/10_quantBarcode_Filt.py -i $bamFile --name $Name --output "$output_dir"/bap_out/temp/filt_split \
 --barcode-tag "$barcodeTag" --min-fragments 1 --bedtools-genome $bedGenome --ncores $(nproc) --mapq 30 --barcode-whitelist "$output_dir"/whitelist/bap_bead_whitelist.csv

#compute NC per read; can be RAM intensive so using semaphore
inbams=$(ls "$output_dir"/bap_out/temp/filt_split | grep raw.bam)
for bam in $inbams
do
	sem --bg -j 10 /usr/bin/Rscript /bap/bap/bin/R/11a_computeNCperRead.R "$output_dir"/bap_out/temp/filt_split/$bam "$barcodeTag"
done
sem --wait

#not ram intensive, can run in embarrassingly parallel fashion
for bam in $inbams
do
	outbam=$(basename $bam .raw.bam).bam
	outtsv=$(echo $bam | awk '{ gsub (/.bam/,"_ncRead.tsv"); print } ')
	python /bap/bap/bin/python/11b_annoFiltNC.py --input "$output_dir"/bap_out/temp/filt_split/$bam --output "$output_dir"/bap_out/temp/filt_split/$outbam \
	--nc-filt 6 --dict-file "$output_dir"/bap_out/temp/filt_split/$outtsv --bead-barcode "$barcodeTag" &
done
wait

#compute fragment overlaps; can be RAM intensive so using semaphore
bams=$(find -L "$output_dir"/bap_out/temp/filt_split/ | grep .bam | grep -v raw)
for file in $bams
do
	sem --bg -j 10 /usr/bin/Rscript /bap/bap/bin/R/12_fragOverlapMetricsChr.R $file "$barcodeTag" "$output_dir"/bap_out/final/$Name.barcodequants.csv $blacklistFile
done
sem --wait

#get implicated barcode pairs
/usr/bin/Rscript /getImplicatedBarcodes.R "$output_dir"/bap_out/temp/frag_overlap/ "$output_dir"/bap_out/final/$Name.barcodequants.csv "$output_dir"/bap_out/final/$Name.implicatedBarcodes.csv "$output_dir"/whitelist/aboveKneeBarcodes.csv

mkdir -p "$output_dir"/bap_out/final/jaccard

#call knee
zcat "$output_dir"/bap_out/final/$Name.implicatedBarcodes.csv | cut -d, -f1,6 | tail -n +2 - > "$output_dir"/bap_out/final/$Name.temp.implicatedBarcodes.csv

#use kneecallr to find threshold
/usr/bin/Rscript /callJaccardKnee.R "$output_dir"/bap_out/final/$Name.temp.implicatedBarcodes.csv "$output_dir"/bap_out/final/jaccard
# rm "$output_dir"/bap_out/final/$Name.temp.implicatedBarcodes.csv

#move around outputs
cp -r "$output_dir"/bap_out/final/jaccard/ "$output_dir"/jaccard/
# rm -r "$output_dir"/bap_out

if [[ -f "/imageInfo.txt" ]]; then
	cp /imageInfo.txt "$output_dir"/.filter-beads-version.txt
fi
