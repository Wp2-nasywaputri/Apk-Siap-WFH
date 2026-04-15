import zipfile
import xml.etree.ElementTree as ET
from pathlib import Path
from datetime import date, timedelta


def main() -> None:
    xlsx_path = Path(r"e:\absen\data.xlsx")

    if not xlsx_path.exists():
        print("FILE_NOT_FOUND")
        return

    with zipfile.ZipFile(xlsx_path, "r") as zf:
        shared_strings = []

        if "xl/sharedStrings.xml" in zf.namelist():
            with zf.open("xl/sharedStrings.xml") as f:
                tree = ET.parse(f)
                root = tree.getroot()
                ns = "{http://schemas.openxmlformats.org/spreadsheetml/2006/main}"

                for si in root.findall(ns + "si"):
                    texts = [t.text or "" for t in si.iter(ns + "t")]
                    shared_strings.append("".join(texts))

        with zf.open("xl/worksheets/sheet1.xml") as f:
            tree = ET.parse(f)
            root = tree.getroot()
            ns = {"a": "http://schemas.openxmlformats.org/spreadsheetml/2006/main"}

            def col_to_index(ref: str) -> int:
                col = "".join(ch for ch in ref if ch.isalpha())
                idx = 0
                for c in col:
                    idx = idx * 26 + (ord(c.upper()) - ord("A") + 1)
                return idx

            rows_out = []

            for row in root.findall(".//a:sheetData/a:row", ns):
                row_index = int(row.attrib.get("r", "0"))
                cells: dict[int, str] = {}

                for c in row.findall("a:c", ns):
                    r = c.attrib.get("r")
                    if not r:
                        continue

                    col_idx = col_to_index(r)
                    v = c.find("a:v", ns)
                    value = ""

                    if v is not None and v.text is not None:
                        if c.attrib.get("t") == "s":
                            try:
                                value = shared_strings[int(v.text)]
                            except Exception:
                                value = v.text
                        else:
                            value = v.text

                    cells[col_idx] = value

                max_col = 8
                row_vals = [cells.get(i, "") for i in range(1, max_col + 1)]
                rows_out.append((row_index, row_vals))

    rows_out.sort(key=lambda x: x[0])

    base = date(1899, 12, 30)

    for _, vals in rows_out:
        emp_id = vals[0].strip() if vals else ""
        name = vals[1].strip() if len(vals) > 1 else ""

        if not emp_id or not name or not emp_id.isdigit():
            continue

        nik = vals[2].strip() if len(vals) > 2 else ""
        nip = vals[3].strip() if len(vals) > 3 else ""
        place = vals[4].strip() if len(vals) > 4 else ""
        raw_dob = vals[5].strip() if len(vals) > 5 else ""
        gender = vals[6].strip() if len(vals) > 6 else ""
        position = vals[7].strip() if len(vals) > 7 else ""

        dob_iso = ""

        if raw_dob:
            if raw_dob.isdigit():
                serial = int(raw_dob)
                dob_iso = str(base + timedelta(days=serial))
            elif "/" in raw_dob:
                parts = raw_dob.split("/")
                if len(parts) == 3:
                    d, m, y = parts
                    dob_iso = f"{int(y):04d}-{int(m):02d}-{int(d):02d}"
            else:
                dob_iso = raw_dob

        print(
            "\t".join(
                [
                    emp_id,
                    name,
                    nik,
                    nip,
                    place,
                    dob_iso,
                    gender,
                    position,
                ]
            )
        )


if __name__ == "__main__":
    main()
