""" This is a ported version of the debarcoder shipped with BAP """
import click
import json
import os
import sys
import debarcoder


@click.command()
@click.argument("mode", type=click.Choice(["v1.0", "v2.0", "v2.1", "v2.1-multi"]))
@click.option(
    "--input", "-i", type=str, help="Path to input tsv, or - if reading from stdin"
)
@click.option("--filterfailed", "-f", is_flag=True, help="Filter out failed reads")
def main(mode, input, filterfailed):
    """
    bap-barcode: De-barcode samples from BioRad bead single cell atac \n
    Caleb Lareau, clareau <at> broadinstitute <dot> org \n

    --nmismatches has been moved to the config \n

    mode = ['v1.0', 'v2.0', 'v2.1', 'v2.1-multi'] for bead design\n
    """
    script_dir = os.path.dirname(os.path.realpath(__file__))
    config_path = os.path.join(
        script_dir, "configs", "biorad_atac_{}.json".format(mode)
    )
    if not os.path.isfile(config_path):
        print("Can't locate config file for {}".format(mode), file=sys.Stderr)
        sys.exit(1)
    with open(config_path, "r") as config_fh:
        config = json.load(config_fh)

    # Open the fastq files
    if input == "-":
        in_fh = sys.stdin
    else:
        in_fh = open(input, "r")

    out_fh = sys.stdout

    barcodes_in_order = sorted(
        list(config["barcode_order"]["order"].keys()),
        key=lambda x: config["barcode_order"]["order"][x],
    )

    for line in in_fh:
        r1_title, r1_seq, r1_sep, r1_qual, r2_title, r2_seq, r2_sep, r2_qual = line.rstrip(
            "\n"
        ).split(
            "\t"
        )
        read_pair = debarcoder.ReadPair(
            debarcoder.Read(r1_title, r1_seq, r1_sep, r1_qual, 0),
            debarcoder.Read(r2_title, r2_seq, r2_sep, r2_qual, 0),
        )
        found_barcodes, real_seq, flag = debarcoder.debarcode(read_pair, config)
        barcode = "".join([found_barcodes[bc] for bc in barcodes_in_order])

        if flag == 0 and real_seq != "":
            out_fh.write(
                "{}\t{}\t{}\t{}\t{}\t{}\t{}\t{}\n".format(
                    "@{}_{}".format(barcode, read_pair.r1.title[1:]),
                    real_seq,
                    read_pair.r1.sep,
                    read_pair.r1.qual[len(read_pair.r1.seq) - len(real_seq) :],
                    "@{}_{}".format(barcode, read_pair.r2.title[1:]),
                    read_pair.r2.seq,
                    read_pair.r2.sep,
                    read_pair.r2.qual,
                )
            )
        elif not filterfailed:
            out_fh.write(
                "MM{}\t{}\t{}\t{}\t{}\t{}\t{}\t{}\n".format(
                    "@{}_{}".format(barcode, read_pair.r1.title[1:]),
                    real_seq,
                    read_pair.r1.sep,
                    read_pair.r1.qual[len(read_pair.r1.seq) - len(real_seq) :],
                    "@{}_{}".format(barcode, read_pair.r2.title[1:]),
                    read_pair.r2.seq,
                    read_pair.r2.sep,
                    read_pair.r2.qual,
                )
            )


if __name__ == "__main__":
    main()
