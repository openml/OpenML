# Chest-pain labels in heart-c and heart-h

[Issue #1336](https://github.com/openml/OpenML/issues/1336) concerns the third
attribute of [heart-c v1](https://www.openml.org/d/49) (`cp`) and
[heart-h v1](https://www.openml.org/d/51) (`chest_pain`). The ARFF comments
and values follow the historical [UCI documentation](https://doi.org/10.24432/C52P4X).
[Pattabhi's preprint](https://doi.org/10.5281/zenodo.24358545) reports that the
stored codes run in reverse, based on the original Cleveland study and raw
symptom fields at other sites.

| Stored UCI code | OpenML v1 | Corrected label | heart-c rows | heart-h rows |
| --- | --- | --- | ---: | ---: |
| 1 | `typ_angina` | `asympt` | 23 | 11 |
| 2 | `atyp_angina` | `non_anginal` | 50 | 106 |
| 3 | `non_anginal` | `atyp_angina` | 87 | 54 |
| 4 | `asympt` | `typ_angina` | 143 | 123 |

## Reproduce locally

Run from the repository root with Python 3.8+ and a fresh output directory.
The scripts use only the standard library and do not publish anything.

```sh
mkdir inputs
curl -fLsS https://openml.org/data/v1/download/49/heart-c.arff -o inputs/49.arff
curl -fLsS https://openml.org/data/v1/download/51/heart-h.arff -o inputs/51.arff
curl -fLsS https://archive.ics.uci.edu/static/public/45/heart+disease.zip -o inputs/uci.zip
python3 scripts/heart/prepare.py inputs corrected
python3 scripts/heart/verify.py inputs corrected
```

Preparation checks both source SHA-256 hashes and matches each row to the UCI
processed file by age, resting blood pressure, cholesterol and maximum heart
rate. Each key must give exactly one code consistent with v1. This establishes
how v1 encoded the data. The interpretation comes from the preprint above.
There are 302 and 293 distinct keys, respectively. Verification checks all
303 and 294 rows in order, the full schema and both sets of label definitions.

## Publication by a dataset maintainer

Upload each reviewed `.arff` with its corresponding `.txt` description under
the original dataset name and target `num`. Preserve attribution and licensing.
Let [OpenML assign new versions](https://docs.openml.org/concepts/data/#dataset-id-and-versions).
Leave existing files and tasks intact. Link the new IDs from the old descriptions.

The following warning also applies to the binary derivatives (982 and 963).

> The chest-pain labels in this version follow the historical UCI documentation.
> Read `typ_angina` as `asympt` and vice versa, and `atyp_angina` as `non_anginal`
> and vice versa. See [Pattabhi](https://doi.org/10.5281/zenodo.24358545).

For numeric copies 194, 786, 53 and 1565, document the stored codes from the
table without changing values. In 1574, `att_3` uses -1, -0.333333, 0.333333
and 1 respectively for codes 1 through 4.
