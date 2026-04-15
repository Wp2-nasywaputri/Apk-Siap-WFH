import zipfile
import xml.etree.ElementTree as ET
from pathlib import Path


def main() -> None:
    xlsx_path = Path(r"e:\absen\data.xlsx")

    if not xlsx_path.exists():
        print("FILE_NOT_FOUND")
        return

    with zipfile.ZipFile(xlsx_path, "r") as zf:
        if "xl/worksheets/sheet4.xml" not in zf.namelist():
            print("SHEET2_NOT_FOUND")
            return

        with zf.open("xl/worksheets/sheet4.xml") as f:
            tree = ET.parse(f)
            root = tree.getroot()
            ns = {"a": "http://schemas.openxmlformats.org/spreadsheetml/2006/main"}

        shared_strings = []

        if "xl/sharedStrings.xml" in zf.namelist():
            with zf.open("xl/sharedStrings.xml") as f:
                sst = ET.parse(f).getroot()
                base_ns = "{http://schemas.openxmlformats.org/spreadsheetml/2006/main}"
                for si in sst.findall(base_ns + "si"):
                    texts = [t.text or "" for t in si.iter(base_ns + "t")]
                    shared_strings.append("".join(texts))

    def col_to_index(ref: str) -> int:
        col = "".join(ch for ch in ref if ch.isalpha())
        idx = 0
        for c in col:
            idx = idx * 26 + (ord(c.upper()) - ord("A") + 1)
        return idx

    rows_out = []

    for row in root.findall(".//a:sheetData/a:row", ns):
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

        max_col = 3
        row_vals = [cells.get(i, "") for i in range(1, max_col + 1)]
        rows_out.append(row_vals)

    for vals in rows_out:
        emp_id = (vals[0] or "").strip()
        if not emp_id or not emp_id.isdigit():
            continue

        address = (vals[1] or "").strip()
        work_unit = (vals[2] or "").strip()

        print(
            "\t".join(
                [
                    emp_id,
                    address,
                    work_unit,
                ]
            )
        )


if __name__ == "__main__":
    main()
