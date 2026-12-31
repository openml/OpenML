"""Prepare corrected copies of OpenML 49 and 51 locally (issue #1336)."""

import argparse
from collections import defaultdict
from hashlib import sha256
from pathlib import Path
from zipfile import ZipFile

# Only these v1 files have the exact dense layout and comments handled below.
SOURCES = {
    49: ("heart-c", "cleveland", "ac6ab4168b6acb8a675ff1f174f1b15e2a80ae194f15db7d2d52ec9b2eb1b3d8"),
    51: ("heart-h", "hungarian", "b8b409062bd4d9c0571740f944aeba3627a00bbe80073e7c5293d1139684565d"),
}
# In order of stored UCI codes 1 through 4, as labeled in OpenML v1.
LABELS = ("typ_angina", "atyp_angina", "non_anginal", "asympt")
MEANINGS = ("typical angina", "atypical angina", "non-anginal pain", "asymptomatic")
CORRECTED = LABELS[::-1]


def match_key(row):
    # Age, resting blood pressure, cholesterol and maximum heart rate.
    return tuple(None if row[i] == "?" else float(row[i]) for i in (0, 3, 4, 7))


def prepare(did, source, uci):
    name, site, digest = SOURCES[did]
    if sha256(source).hexdigest() != digest:
        raise ValueError(f"Expected the original OpenML {did} v1 ARFF")

    codes = defaultdict(set)
    for line in uci.read(f"processed.{site}.data").decode("ascii").splitlines():
        row = line.split(",")
        codes[match_key(row)].add(float(row[2]))

    header, data = source.decode("ascii").split("@data\n")
    rows = []
    for n, line in enumerate(data.splitlines(), 1):
        row = line.split(",")
        code = LABELS.index(row[2]) + 1
        # Check the source mapping without relying on row order or unique keys.
        if codes[match_key(row)] != {code}:
            raise ValueError(f"OpenML {did} row {n}: missing, conflicting or ambiguous UCI code")
        row[2] = CORRECTED[code - 1]
        rows.append(",".join(row))

    # Update both comment blocks. Keep the nominal declaration and its order.
    for code, label in enumerate(LABELS, 1):
        header = header.replace(
            f"-- Value {code}: {MEANINGS[code - 1]}", f"-- Value {code}: {MEANINGS[-code]}"
        )
        prefix = f"From: {code:<24}To: "
        header = header.replace(prefix + label, prefix + CORRECTED[code - 1])

    note = (
        f"Derived from https://www.openml.org/d/{did} ({name} v1). Only chest-pain labels "
        "and their documentation changed.\n"
        "Stored UCI codes 1 to 4 correspond to asymptomatic, non-anginal pain, "
        "atypical angina and typical angina, respectively.\n"
        "See T. T. Pattabhi, https://doi.org/10.5281/zenodo.24358545 (preprint) "
        "and https://github.com/openml/OpenML/issues/1336."
    )
    comments = "".join(f"% {line}\n" for line in note.splitlines())
    arff = comments + header + "@data\n" + "\n".join(rows) + "\n"
    comment_lines = header.partition("@relation")[0].splitlines()
    description = "\n".join(line[2:].rstrip() for line in comment_lines)
    return arff, note + "\n\n" + description + "\n"


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("inputs", type=Path, help="directory containing 49.arff, 51.arff and uci.zip")
    parser.add_argument("output", type=Path, help="new directory for corrected files")
    args = parser.parse_args()

    with ZipFile(args.inputs / "uci.zip") as uci:
        copies = {}
        for did, (name, _, _) in SOURCES.items():
            source = (args.inputs / f"{did}.arff").read_bytes()
            copies[name] = prepare(did, source, uci)

    try:
        args.output.mkdir()
    except FileExistsError:
        parser.error(f"Output already exists: {args.output}")
    for name, (arff, description) in copies.items():
        (args.output / f"{name}.arff").write_bytes(arff.encode("ascii"))
        (args.output / f"{name}.txt").write_bytes(description.encode("ascii"))


if __name__ == "__main__":
    main()
