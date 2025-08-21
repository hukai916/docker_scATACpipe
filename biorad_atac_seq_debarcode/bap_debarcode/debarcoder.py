from dataclasses import dataclass
from Levenshtein import distance
from edlib import align
import sys


@dataclass
class Read:
    """Read holds all info realated to a single fastq read.

    The flag field is used as a bit flag for determining mismatches.
    """

    __slots__ = ["title", "seq", "sep", "qual", "flag"]
    title: str
    seq: str
    sep: str
    qual: str
    flag: int


@dataclass
class ReadPair:
    """ReadPair represents a read pair."""

    __slots__ = ["r1", "r2"]
    r1: Read
    r2: Read


def debarcode(read_pair, config):
    """Orchestrates the debarcoding.

    Args:
        fq1_fh: read1 filehandle
        fq2_fh: read2 filehandle
        config: dict containg the anchor and barcode definitions
    """
    # Find the anchors
    found_anchors = find_anchors(read_pair.r1.seq, config["anchor_defs"])

    # Extract a subsequence as dictated by the anchor and test it
    found_barcodes, flag = find_barcodes(
        read_pair.r1.seq,
        found_anchors,
        config["barcode_defs"],
        config["barcode_order"]["order"],
    )

    # Get the real sequence
    real_seq = find_seq(read_pair.r1.seq, found_anchors, config["real_seq_def"])
    return found_barcodes, real_seq, flag


def find_anchors(seq, anchor_defs):
    """Determine the start and end locations of the anchor sequences in the R1 read using a local alignment."""
    found_anchors = {}
    for anchor_conf in anchor_defs:
        text = seq[anchor_conf["approx_start"] : anchor_conf["approx_end"]]
        if text == "":
            continue
        match = align(anchor_conf["seq"], text, mode="HW", task="locations", k=2)
        if (
            not match["locations"]
            or match["editDistance"] < 0
            or match["editDistance"] > 2
        ):
            continue

        # always take the leftmost best match
        matches = sorted(match["locations"], key=lambda x: (x[0], -x[1]))
        found_anchors[anchor_conf["name"]] = (
            matches[0][0] + anchor_conf["approx_start"],
            # Plus 1 at end to account for edlib being annoying
            matches[0][1] + anchor_conf["approx_start"] + 1,
        )
    return found_anchors


def find_barcodes(seq, found_anchors, barcode_defs, barcode_order):
    """Extrat the barcode sequences from the sequence based on the anchor sequence starts and ends.

    Uses the located anchors and predefined start sites to find brcodes in the R1 seq. It compares the extracted sequence against
    its list of possible seqs and determines which seq has the smallest leven distance. If two seqs are the same dist away, the
    barcode fails. A barcode that can't be determined is returned as "N" * approxLen, and the mismatch flag is set to reflect the miss.
    """
    found_barcodes = {}
    flag = 0
    for bc_conf in barcode_defs:
        bc_name = bc_conf["name"]
        barcode_index = barcode_order[bc_name]
        start, end = -1, -1

        # Find the start
        if bc_conf.get("approx_start", None) is not None:
            start = bc_conf["approx_start"]
        elif found_anchors.get(bc_conf["anchor_start"], None) is not None:
            # Use anchor end as start
            start = found_anchors.get(bc_conf["anchor_start"])[1]
        else:
            found_barcodes[bc_name] = "N" * bc_conf["approx_len"]
            flag = flag | 1 << barcode_index + 1
            continue

        # Find the end
        if bc_conf.get("approx_end", None) is not None:
            end = bc_conf["approx_end"]
        elif found_anchors.get(bc_conf["anchor_end"], None) is not None:
            # Use anchor start as end
            end = found_anchors.get(bc_conf["anchor_end"])[0]
        else:
            found_barcodes[bc_name] = "N" * bc_conf["approx_len"]
            flag = flag | 1 << barcode_index + 1
            continue

        if start >= 0 and end >= 0:
            # Find the seq with the smallest distance under the barcode max dist
            bc = seq[start:end]

            eo = extract_one(bc, bc_conf["seqs"])
            if eo[1] is not None and eo[1] <= bc_conf["max_dist"]:
                found_barcodes[bc_name] = eo[0]
            else:
                found_barcodes[bc_name] = "N" * bc_conf["approx_len"]
                flag = flag | 1 << barcode_index + 1
        else:
            # There may be no numeric and the anchor wan't found
            found_barcodes[bc_name] = "N" * bc_conf["approx_len"]
            flag = flag | 1 << barcode_index + 1

    return found_barcodes, flag


def find_seq(seq, found_anchors, real_seq_def):
    """Extract the real sequence from the sequence based first on the anchor then on the fallback index if the anchor wasn't found."""
    if found_anchors.get(real_seq_def["anchor_start"], False):
        seq_start = found_anchors[real_seq_def["anchor_start"]][1]
    else:
        seq_start = real_seq_def["approx_start"]
    return seq[seq_start:]


def extract_one(pattern, texts):
    """Find the text that the pattern matches closest too, use the first one."""
    best = (None, None)
    two_of = False
    if pattern in texts:
        return (pattern, 0)
    for text in texts:
        d = distance(pattern, text)
        if best[1] is None or d < best[1]:
            best = (text, d)
            two_of = False
        elif best[1] is not None and best[1] == d:
            two_of = True

    if not two_of:
        return best
    else:
        return (None, None)
