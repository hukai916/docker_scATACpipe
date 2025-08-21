#!/bin/bash
set -e

#BEGIN ARGUMENT PARSING
function usage
{
    echo "  ";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/trimreads -t trim_program -i input_dir -o output_dir";
    echo "  ";
    echo "  -t | --trim_program     : Read trimming program, one of: [trimmomatic, cutadapt]";
    echo "  -i | --input_directory      : Input directory containing fastq files";
    echo "  -o | --output_directory     : Output directory to write files";
    echo "  -h | --help         : This message";
    echo "  ";
}

function parse_args
{
    # positional args
    args=()

    # named args
    while [ "$1" != "" ]; do
        case "$1" in
            -t | --trim_program )       TRIMMER="$2";   shift;;
            -i | --input_directory )        IN_DIR="$2";     shift;;
            -o | --output_directory )       OUT_DIR="$2";        shift;;
            -h | --help )                   usage;                  exit;; # quit and show usage
            * )                             args+=("$1")            # if no match, add it to the positional args
        esac
    shift # move to next kv pair
    done

    if [[ -z "$TRIMMER" ]]; then
        TRIMMER="trimmomatic"
    fi

    #validate trim_program
    case "$TRIMMER" in
        trimmomatic|cutadapt)
            echo Using "$trim_program" ;;
        *)
            echo "Invalid trim program name."
            usage
            exit 1 ;;
    esac

    #Input data directory selected?
    if [[ -z "$IN_DIR" ]]; then
        echo "No input directory selected."
        usage
        exit 1;
    fi

    #Input data directory exists?
    if [[ ! -d "$IN_DIR" ]]; then
        echo "Input directory does not exist -- provide a directory containing fastq files."
        exit 1;
    fi

    #Input data has fastq files?
    if [[ -z "$(find -L "$IN_DIR" -maxdepth 1 | grep fastq.gz)" ]]; then
        echo "Input directory has no FASTQ files.";
        exit 1;
    fi

    #Output data directory selected?
    if [[ -d "$OUT_DIR" ]]; then
        echo "Output directory already exists -- will not overwrite."
        exit 1;
    fi
}

function run
{
    parse_args "$@"
    echo "you passed in..."
    echo "Trim Program: $trim_program"
    echo "Input Directory: $IN_DIR"
    echo "Output Directory: $OUT_DIR"
}

run "$@";

#BEGIN RUNNING FUNCTION
set -x

# POSITIONAL=()
# while [[ $# -gt 0 ]]; do
#     key="$1"
#     case $key in
#         -t|--trim_program)
#         TRIMMER="$2"  # the name of the trimming program to run
#         shift 2
#         ;;
#         -i|--input_dir)
#         IN_DIR="$2"
#         shift 2
#         ;;
#         -o|--out_dir) # opts
#         OUT_DIR="$2"
#         shift 2
#         ;;
#         *) # Args
#         POSITIONAL+=("$1")
#         shift
#         ;;
#     esac
# done
# set -- "${POSITIONAL[@]}" # restore args

mkdir -p "$OUT_DIR"

input_forward="$(find -L "$IN_DIR" -type f -name '*R1*.fastq.gz')"
input_reverse="$(find -L "$IN_DIR" -type f -name '*R2*.fastq.gz')"

if [[ "$TRIMMER" = "trimmomatic" ]]; then
    echo "Running Trimmomatic" >&2
    java -jar /opt/Trimmomatic-0.38/trimmomatic-0.38.jar PE -phred33 -trimlog "$OUT_DIR"/trimlog.log -summary "$OUT_DIR"/trim_summary.txt "$input_forward" "$input_reverse" "$OUT_DIR"/R1.fastq.gz "$OUT_DIR"/R1_unpaired.fastq.gz "$OUT_DIR"/R2.fastq.gz "$OUT_DIR"/R2_unpaired.fastq.gz ILLUMINACLIP:/opt/Trimmomatic-0.38/adapters/NexteraPE-PE.fa:2:30:10 LEADING:3 TRAILING:3 SLIDINGWINDOW:4:15 MINLEN:20
elif [[ "$TRIMMER" = "cutadapt" ]]; then
    # This option is more stringent and will remove a lot more reads
    echo "Running Cutadapt / TrimGalore" >&2
    /opt/TrimGalore-0.4.5/trim_galore -o "$OUT_DIR" --paired --nextera "$input_forward" "$input_reverse"
    mv "$OUT_DIR"/R1_val_1.fq.gz "$OUT_DIR"/R1.fastq.gz
    mv "$OUT_DIR"/R2_val_2.fq.gz "$OUT_DIR"/R2.fastq.gz
else
    echo "Unknown trimming option $TRIMMER selected. Exiting"
    exit 1
fi

if [[ -f "/imageInfo.txt" ]]; then
    cp /imageInfo.txt "$output_dir"/.read-trimmer-version.txt
fi
