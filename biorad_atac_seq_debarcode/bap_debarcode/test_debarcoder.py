import pytest
from dataclasses import dataclass
from typing import Dict
import debarcoder as db


@dataclass
class testCase:
    r1Seq: str
    expectedBarcodes: Dict[str, str]
    expectedSeq: str
    description: str


bc1Start = 0
bc1End = 7
bc2Start = "constant1"
bc2End = "constant2"
bc3Start = "constant2"
bc3End = "nextera_adapter"
possibleBarcodes = [
    "GGACGAC",
    "GCAGTGT",
    "GAGAGGT",
    "GAACCGT",
    "GGTTAGT",
    "GCCTTTG",
    "GATAGAC",
    "GTGGTAG",
    "GTAATAC",
    "CGAGGTC",
    "CATCAGT",
    "CCAAGCT",
    "CCTTAGG",
    "CACGGAC",
    "CAGGCGG",
    "CCGAACC",
    "CACTTCT",
    "CTGGCAT",
    "CGATTAC",
    "TCGTTCT",
    "TGCTACT",
    "TTCCTCT",
    "TACTTTC",
    "TGAATCC",
    "TAGTACC",
    "TTATCAT",
    "TGATTGT",
    "TGGCAAC",
    "TGTTTAG",
    "AGTTTCT",
    "ATGGTGT",
    "ATTGCCT",
    "ACTCAAT",
    "AGACCAT",
    "AGCGAAT",
    "ACCTACC",
    "AGATAGG",
    "AAGGTTC",
    "AGGCATG",
    "GTGGCGC",
    "GGTCGTA",
    "GTGTCCA",
    "GAGGACA",
    "GTCCTTC",
    "GAGCGTG",
    "GATCACC",
    "GTTGATG",
    "CATACGC",
    "CTGCGCC",
    "CGTAGCC",
    "CGCGGCG",
    "CATCTTA",
    "CCAGTCA",
    "CGTTTGA",
    "CCACTTG",
    "CTAACTC",
    "CGAGTGG",
    "TCCTGGC",
    "TGACCGC",
    "TAAGGTA",
    "TCGCGCA",
    "TCATACA",
    "TAAGAGG",
    "TGGAAGG",
    "TCCGCTC",
    "TAACGCC",
    "TGCGTTG",
    "TCGGATG",
    "AGCCGCC",
    "ACACGCG",
    "ACTACGA",
    "AATGGCC",
    "ATGTTCC",
    "ACGTTGG",
    "AGACTTC",
    "ATATAAC",
    "ATAGTTG",
    "GCACAGC",
    "GACAATA",
    "GAATCAA",
    "GCTCCAA",
    "GCGTAGA",
    "GGAAGTT",
    "GGAGCCT",
    "GAATATG",
    "GGTTCAC",
    "CTAGAGC",
    "CGTGATA",
    "CGCCTAA",
    "CGATGCA",
    "CTTGCGA",
    "CCATAAT",
    "CCTATGT",
    "CGCGCTT",
    "CCGCGAT",
    "CGGCCAG",
    "TTGAGGC",
    "TTTCCTA",
    "TCAGCAA",
    "TCCTTAA",
    "TGGACCA",
    "TAGTGTT",
    "TATACTT",
    "TGTCGCT",
    "TACGCAT",
    "TTGTAAG",
    "TGTAGTG",
    "AGTAAGC",
    "ATGAATA",
    "AACGTAA",
    "AATTCCA",
    "AATGATT",
    "AAGTTAT",
    "ACAGCTT",
    "AGCTGAG",
    "ACAGTAC",
    "GGCAGGC",
    "GCGCACG",
    "GAGCTAA",
    "GGTAACA",
    "GCTAATT",
    "GTCGGTT",
    "GGTGTTT",
    "GCGACTC",
    "CTTACCG",
    "CTATTCG",
    "CTAAGAA",
    "CACGCCA",
    "CGGAGGA",
    "CTTGTCC",
    "CTCATTT",
    "CGGATCT",
    "CAGAATT",
    "CGCAATC",
    "TGCGAGC",
    "TTAAGCG",
    "TCTTGTA",
    "TACCGAA",
    "TTCTGCA",
    "TCCAGTT",
    "TGGCCTT",
    "TCGGCGT",
    "TCTGAAC",
    "TCGACAG",
    "AAGCAGC",
    "ATTCACG",
    "AAGTGCG",
    "ATAGGCA",
    "ATTCGTT",
    "ACGTATT",
    "ACCGGCT",
    "AATTGGT",
    "ATTATTC",
    "AACGGTG",
    "GAGTTGC",
    "GGCGGAA",
    "GTTAGGA",
    "GTGCATT",
    "GCCTCGT",
    "GCTTTAT",
    "GTGTGTC",
    "GGCGTCC",
    "CTCTTGC",
    "CGGCTGC",
    "CGGTACG",
    "CGTACAA",
    "CACATGA",
    "CCGGTTT",
    "CGACACT",
    "CCTCCTT",
    "CATGTAT",
    "CTTCATC",
    "CAGAGAG",
    "TATGTGC",
    "TCAAGAC",
    "TTGGTTA",
    "TGGTGAA",
    "TTACAGA",
    "TGAGATT",
    "TTTGGTC",
    "TTGGACT",
    "TTCGTAC",
    "TGAGGAG",
    "ACCATGC",
    "AGAGACC",
    "AGCAACG",
    "ACGAGAA",
    "AACCACA",
    "AACTCTT",
    "ATGAGCT",
    "AGGACGT",
    "AGGATAC",
]
# comments are for the 'exact' start  and ends for the atac v2.1 assay
# to account for the range of the  phase block 0 - 3. They also allow
# for up to 2 I or D for each, there is slop built it and getting
# bigger as we go up. These are all base 0
config = {
    "anchor_defs": [
        {
            "name": "me",
            "approx_end": 86,  # 74-77 +- 9
            "approx_start": 45,  # 55-58 +- 9
            "seq": "AGATGTGTATAAGAGACAG",
        },
        {
            "name": "constant2",
            "approx_end": 41,  # 34-37 +- 4
            "approx_start": 20,  # 24-27 +-4
            "seq": "AGTCACTGAG",
        },
        {
            "name": "nextera_adapter",
            "approx_end": 65,  # 55-58 +- 7
            "approx_start": 34,  # 41-44 +- 7
            "seq": "TCGTCGGCAGCGTC",
        },
        {
            "name": "constant1",
            "approx_end": 21,  # 17-20 +- 1
            "approx_start": 6,  # 7 - 11 +- 1
            "seq": "TATGCATGAC",
        },
    ],
    "barcode_defs": [
        {
            "name": "bc1",
            "seqs": possibleBarcodes,
            "approx_end": bc1End,
            "approx_start": bc1Start,
            "approx_len": 7,
            "max_dist": 1,
        },
        {
            "name": "bc2",
            "seqs": possibleBarcodes,
            "anchor_end": bc2End,
            "anchor_start": bc2Start,
            "approx_len": 7,
            "max_dist": 1,
        },
        {
            "name": "bc3",
            "seqs": possibleBarcodes,
            "anchor_end": bc3End,
            "anchor_start": bc3Start,
            "approx_len": 7,
            "max_dist": 1,
        },
    ],
    "real_seq_def": {"anchor_start": "me", "approx_start": 75},
    "barcode_order": {"order": {"bc1": 0, "bc2": 1, "bc3": 2}},
}

# Test cases
testCases = [
    testCase(
        r1Seq="ATGAATA CG TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="All exact matches",
    ),
    testCase(
        r1Seq="ATGAATC CG TATGCATTC CTTAGGA AGTCACTCAG CTTCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAC TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="All inexact matches via 1 substitution",
    ),
    testCase(
        r1Seq="ATGAATA CG TATGCATCAC GTTAGGA AGTCACTGAG CACTTA TCGTCGGCAGCGGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Inexact 1S1I1D",
    ),
    testCase(
        r1Seq="ATGAGTA CG TATGCGTGAC GTTAGGA AGTCACTGAG CATCTTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Inexact 2S1I",
    ),
    testCase(
        r1Seq="ATGATATA CG TATGCATGAC GTTAGGA AGTCACGTGAG CATCTT TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "NNNNNNN"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Inexact 2I1D - Known bad call for bc1",
    ),
    testCase(
        r1Seq="ATGAATA CG TATGATGAC GTTAGA AGTCACTGAG CATCTTA TCGTCGGCGGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Inexact 2D1S",
    ),
    testCase(
        r1Seq="ATGAATA CG TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="2S in non-bc",
    ),
    testCase(
        r1Seq="ATGAATA CG TATGGTTGAC GTTAGGA CGTCACTGAT CATCTTA TCGTCGCCAGCATC AGATGTGTATATGAGATAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="2D in non-bc",
    ),
    testCase(
        r1Seq="ATGAATA CG TATGCCATGACC GTTAGGA AGCTCACTGCAG CATCTTA TCGTCTGGCAGCGGTC AGATGTGCTATAAGAGACAGC TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="CTTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="2I in non-bc - Known extra C at start of seq",
    ),
    testCase(
        r1Seq="ATGAATA A TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Phase block A",
    ),
    testCase(
        r1Seq="ATGAATA TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Phase block none",
    ),
    testCase(
        r1Seq="ATGAATA C TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Phase block GCC",
    ),
    testCase(
        r1Seq="ATGAATA AGGC TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "CATCTTA", "bc1": "ATGAATA"},
        expectedSeq="TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        description="Phase block AGGC",
    ),
    testCase(
        r1Seq="ATGAATA AGGC TATGCATGAC GTTAGGA AGTCACTGAG CATC",  # TTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "GTTAGGA", "bc3": "NNNNNNN", "bc1": "ATGAATA"},
        expectedSeq="",
        description="Short Sequence",
    ),
    testCase(
        r1Seq="ATGAATA AGGC TATGCAT",  # GAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "NNNNNNN", "bc3": "NNNNNNN", "bc1": "ATGAATA"},
        expectedSeq="",
        description="Short Sequence - missing anchors",
    ),
    testCase(
        r1Seq="ATG",  # AATA AGGC TATGCATGAC GTTAGGA AGTCACTGAG CATCTTA TCGTCGGCAGCGTC AGATGTGTATAAGAGACAG TTTCAGGGTTGTGTCTCCCTCTAAATATAAGCTGCTGATAAC",
        expectedBarcodes={"bc2": "NNNNNNN", "bc3": "NNNNNNN", "bc1": "NNNNNNN"},
        expectedSeq="",
        description="Short Sequence - missing all",
    ),
    testCase(
        r1Seq="AATGATT CG TATGCATGAC TAAGAGG AGTCACTGAG GCT",
        expectedBarcodes={"bc2": "TAAGAGG", "bc3": "NNNNNNN", "bc1": "AATGATT"},
        expectedSeq="",
        description="Avoid Seq fault",
    ),
]


def test_debarcode():
    """Test various debarcoding possibilities."""
    for test in testCases:
        r1Seq = test.r1Seq.replace(" ", "")
        read_pair = db.ReadPair(
            r1=db.Read(
                title=test.description,
                seq=r1Seq,
                sep="+",
                qual="@" * len(r1Seq),
                flag=0,
            ),
            r2=db.Read(
                title=test.description,
                seq=r1Seq,
                sep="+",
                qual="@" * len(r1Seq),
                flag=0,
            ),
        )
        barcodes, seq, flag = db.debarcode(read_pair, config)
        # check barcodes
        for bc_name, bc_seq in test.expectedBarcodes.items():
            if barcodes[bc_name] != bc_seq:
                pytest.fail(
                    "{}: {} expected seq {} != found seq {}".format(
                        test.description, bc_name, bc_seq, barcodes[bc_name]
                    )
                )
        if test.expectedSeq != seq:
            pytest.fail(
                "{}: Expected seq {} != to found seq {}".format(
                    test.description, test.expectedSeq, seq
                )
            )

