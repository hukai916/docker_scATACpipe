#!/bin/bash
set -e

#BEGIN ARGUMENT PARSING
function usage
{
  echo "  ";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/debarcode-bap -i input_dir -o output_dir -f v2.1";
    echo "  ";
    echo "  -i | --input_directory    : Input directory containing fastq files for debarcoding.";
    echo "  -o | --output_directory   : Output directory to write files";
    echo "  -f | --barcode_format   : Bead barcode format: v1.0, v2.0, v2.1, v2.1-multi [DEFAULT: v2.1]";
    echo "  -h | --help     : This message";
    echo "  ";
}

function parse_args
{
  # positional args
  args=()

  # named args
  while [ "$1" != "" ]; do
    case "$1" in
      -i | --input_directory )    input_dir="$2";   shift;;
      -o | --output_directory )   output_dir="$2";    shift;;
      -f | --barcode_format )   barcode_format="$2";    shift;;
      -h | --help )         usage;          exit;; # quit and show usage
      * )               args+=("$1")      # if no match, add it to the positional args
    esac
  shift # move to next kv pair
  done

  # restore positional args
  set -- "${args[@]}"

  #Input data directory selected?
  if [[ -z "$input_dir" ]]; then
    echo "No input directory selected."
    usage
    exit 1;
  fi

  #Input data directory exists?
  if [[ ! -d "$input_dir" ]]; then
    echo "Input directory does not exist -- provide a directory with fastq files."
    exit 1;
  fi

  #Input data has fastq files?
  if [[ -z "$(find -L "$input_dir" -maxdepth 1 | grep fastq.gz)" ]]; then
    echo "Input directory has no FASTQ files.";
    exit 1;
  fi

  #Output data directory selected?
  if [[ -d "$output_dir" ]]; then
    echo "Output directory already exists -- will not overwrite."
    exit 1;
  fi

  if [[ -z "$barcode_format" ]]; then
    barcode_format="v2.1";
  fi
}

function run
{
  parse_args "$@"

  echo "you passed in..."
  echo "Input Directory: $input_dir"
  echo "Output Directory: $output_dir"
  echo "Barcode format: $barcode_format"
}

run "$@";

#BEGIN FUNCTION

set -x

mkdir -p "${output_dir}/tmp"
tmp_dir="${output_dir}/tmp"

read1s=$(find -L "$input_dir" -maxdepth 1 -type f -name '*R1_*.fastq.gz' | sort)
read2s=$(find -L "$input_dir" -maxdepth 1 -type f -name '*R2_*.fastq.gz' | sort)
cat $read1s > $tmp_dir/orig_R1.fastq.gz
cat $read2s > $tmp_dir/orig_R2.fastq.gz


bash /opt/dbg-debarcode/scripts/fastq_to_tsv.sh "${tmp_dir}"/orig_R1.fastq.gz "${tmp_dir}"/orig_R2.fastq.gz \
  | parallel --pipe /opt/dbg-debarcode/venv/bin/python /opt/dbg-debarcode/bap_debarcode/cli.py "${barcode_format}" -i - \
  | tee >(awk '/^MM/{bad=bad+1}/^@/{good=good+1}END{print "Total Reads: " good + bad; print "Good Reads: " good; print "Bad Reads: " bad}' > "${output_dir}"/debarcode_stats.txt) \
  | grep -ve '^MM' \
  | bash /opt/dbg-debarcode/scripts/tsv_to_fastq.sh "${output_dir}"/R1.fastq.gz "${output_dir}"/R2.fastq.gz compress

# mv "${tmp_dir}"/* "${output_dir}"
rm -rf "${tmp_dir}"

# cp dbg-debarcode/imageInfo.txt "${output_dir}"/.dbg-debarcode-version.txt
