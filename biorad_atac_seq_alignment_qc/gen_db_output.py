#!/usr/bin/env python
"""
SYNOPSIS
    A short script to convert the output of this container into a
    format that can be read into the database by pipe_tools

DESCRIPTION
    pipe_tools, as run by the meta container, will look for a
    db_output.csv file. The header of that file must match up
    to the fields in the schema for the table corresponding to
    this container. All values must be written in a format that
    ast.literal_eval will be able to turn them into a python
    type. For example, strings must be in quotes.

EXAMPLE
    python ./gen_db_output.py <output_dir> <files>...

AUTHOR
    Seth Stadick
"""
from __future__ import print_function
from csv import DictReader, DictWriter
import os
import sys


def special_str(thing):
    """ Make a string with quotes """
    return '"{}"'.format(thing)


# The schema name is the table that this will all push into, it must be
# a 'special str' so that literal_eval turns it into a string
SCHEMA_NAME = 'alignmentQc'
conversions = dict(
    table=special_str,
    category=special_str,
    totalReads=int,
    pfReads=int,
    pctPfReads=float,
    pfNoiseReads=int,
    pfReadsAligned=int,
    pctPfReadsAligned=float,
    pfAlignedBases=int,
    pfHqAlignedReads=int,
    pfHqAlignedBases=int,
    pfHqAlignedQ20Bases=int,
    pfHqMedianMismatches=int,
    pfMismatchRate=float,
    pfHqErrorRate=float,
    pfIndelRate=float,
    meanReadLength=float,
    readsAlignedInPairs=int,
    pctReadsAlignedInPairs=float,
    pfReadsImproperPairs=int,
    pctPfReadsImproperPairs=float,
    badCycles=int,
    strandBalance=float,
    pctChimeras=float,
    pctAdapter=float)


def convert_to_camel(word):
    """Convert snake case to camel case"""
    parts = word.lower().split('_')
    ending_parts = [p[0].upper() + p[1:] for p in parts[1:]]
    new = ''.join(parts[0:1] + ending_parts)
    print('{} -> {}'.format(word, new), file=sys.stderr)
    return new


def convert_types(row):
    """ This function also removes any key values that aren't in conversions.
    It also injects a 'table' column with the name of the table to insert the
    row into
    """
    delete = []
    row['table'] = SCHEMA_NAME
    for k, v in row.items():
        try:
            row[k] = conversions[k](v)
        except KeyError:
            print("No conversion defined for {}, removing".format(k), file=sys.stderr)
            delete.append(k)
        except ValueError:
            print("Inappropriate conversion for ({},{})".format(k, v), file=sys.stderr)
    for k in delete:
        del row[k]
    return row


def parse_input(input_file):
    headers = []
    with open(input_file, 'r') as in_fh:
        for line in in_fh:
            line = line.rstrip('\n')
            if line.startswith('#') or not line:
                continue
            headers = line.split('\t')
            break
        headers = [convert_to_camel(header) for header in headers]
        reader = DictReader(in_fh, fieldnames=headers, delimiter='\t')
        # headers = [header for header in headers if header in conversions.keys()]
        rows = [convert_types(row) for row in reader]
    headers = list(rows[0].keys())
    return headers, rows


def main(args):
    if not all([os.path.exists(path) for path in args[1:]]):
        print("Path doesn't exist, check all input paths", file=sys.stderr)
        sys.exit(1)

    try:
        output_dir = args[1]
        input_file = args[2]
    except IndexError as e:
        print('Output dir and or file was not provided', file=sys.stderr)
        sys.exit(1)

    headers, rows = parse_input(input_file)
    with open('{}/{}'.format(output_dir, 'db_output.csv'), 'w') as out_fh:
        writer = DictWriter(out_fh, headers, delimiter=',')
        writer.writeheader()
        writer.writerows(rows)


if __name__ == '__main__':
    main(sys.argv)
