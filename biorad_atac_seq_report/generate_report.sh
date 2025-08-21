#!/bin/bash
set -e

#BEGIN ARGUMENT PARSING
function usage
{
    echo "  ";
    echo "usage: docker run -v /path/to/sample/:/data/ bioraddbg/atac-seq-report -i input_directory -o output_directory";
    echo "  ";
    echo "  -i | --input_directory     : Top level directory containing all container outputs as subdirectories";
    echo "  -o | --output_directory     : Output directory in which to write reports";
    echo "  -h | --help                 : This message";
    echo "  ";
}

function parse_args
{
    # positional args
    args=()

    # named args
    while [ "$1" != "" ]; do
        case "$1" in
            -i | --input_directory )        input_dir="$2";     shift;;
            -o | --output_directory )        output_dir="$2";     shift;;
            -h | --help )                   usage;                  exit;; # quit and show usage
            * )                             args+=("$1")            # if no match, add it to the positional args
        esac
    shift # move to next kv pair
    done

    # restore positional args
    set -- "${args[@]}"

    #validate required args

    #Input data directory selected?
    if [[ -z "$input_dir" ]]; then
        echo "No input directory selected."
        usage
        exit 1;
    fi

    #Input data directory exists?
    if [[ ! -d "$input_dir" ]]; then
        echo "Input directory does not exist -- provide a directory containing analysis outputs."
        exit 1;
    fi

    #Output data directory exists?
    if [[ -d "$output_dir" ]]; then
        echo "Output directory already exists -- will not overwrite."
        exit 1;
    fi
    
    mkdir -p "$output_dir"
    OUT_DIR=$(realpath "$output_dir")
    BASE_DIR=$(realpath "$input_dir")
}

function run
{
    parse_args "$@"
    echo "you passed in..."
    echo "Will tar all files in: $BASE_DIR"
    echo "Will write output to: $OUT_DIR"
}

run "$@";

#BEGIN RUNNING FUNCTION
set -x

export LC_ALL=C.UTF-8
export LANG=C.UTF-8

mkdir -p "$OUT_DIR"/tmp
TMP_DIR=$(realpath "${OUT_DIR}"/tmp)
cp /atacReport.R "${TMP_DIR}"/atacReport.R
cp /pdfReport.R "${TMP_DIR}"/pdfReport.R
Rscript /quickQcReport.R "$BASE_DIR" "$OUT_DIR"
Rscript /generateRmdReport.R "$BASE_DIR" "${TMP_DIR}"
/multiqc_venv/bin/multiqc -o "$OUT_DIR" "$BASE_DIR"
mv "${TMP_DIR}"/atacReport.html "$OUT_DIR"
mv "${TMP_DIR}"/pdfReport.pdf "$OUT_DIR"
rm -r "${TMP_DIR}"

echo "Copy $OUT_DIR into $BASE_DIR for tarring"
cp -r "${OUT_DIR}" "${BASE_DIR}/"
echo "Output dirctory: $OUT_DIR" >&2
echo "Tarring everything in: $OUT_DIR" >&2
tar -zcvf "$OUT_DIR"/report.tar.gz "$OUT_DIR" || [[ $? -eq 1 ]]
echo "Tarring complete: $OUT_DIR/report.tar.gz" >&2

