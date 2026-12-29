"""Check the generated ARFFs and descriptions against the original OpenML files."""

import argparse
import re
from pathlib import Path

# Independent expectations in UCI code order (issue #1336).
EXPECTED = {
    "typ_angina": ("asympt", "asymptomatic"),
    "atyp_angina": ("non_anginal", "non-anginal pain"),
    "non_anginal": ("atyp_angina", "atypical angina"),
    "asympt": ("typ_angina", "typical angina"),
}


def verify(source, arff, description, count):
    old_header, old_data = source.split("@data\n")
    header, data = arff.split("@data\n")
    if old_header.partition("@relation")[2] != header.partition("@relation")[2]:
        raise ValueError("ARFF schema changed")

    before, after = old_data.splitlines(), data.splitlines()
    if len(before) != count or len(after) != count:
        raise ValueError("Unexpected row count")
    for n, (old, new) in enumerate(zip(before, after), 1):
        fields = old.split(",")
        fields[2] = EXPECTED[fields[2]][0]
        if new != ",".join(fields):
            raise ValueError(f"Unexpected data change at row {n}")

    for code, (label, meaning) in enumerate(EXPECTED.values(), 1):
        for text in (header, description):
            if f"-- Value {code}: {meaning}" not in text or not re.search(
                rf"From: {code} +To: {label}\b", text
            ):
                raise ValueError(f"Incorrect documentation for code {code}")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("inputs", type=Path)
    parser.add_argument("output", type=Path)
    args = parser.parse_args()
    for did, name, count in [(49, "heart-c", 303), (51, "heart-h", 294)]:
        verify(
            (args.inputs / f"{did}.arff").read_text(encoding="ascii"),
            (args.output / f"{name}.arff").read_text(encoding="ascii"),
            (args.output / f"{name}.txt").read_text(encoding="ascii"),
            count,
        )
        print(f"{name}: {count} rows verified")
