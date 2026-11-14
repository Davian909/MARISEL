"""Non-destructive Excel loader for MARISEL fisheries research dataset.

Reads OpenXML (.xlsx) files directly using standard library zipfile and xml parsers,
ensuring zero dependencies on third-party Excel engines and complete preservation
of original file contents and metadata.
"""

from __future__ import annotations

import os
import xml.etree.ElementTree as ET
import zipfile
from dataclasses import dataclass, field
from typing import Any, Dict, List, Optional


@dataclass
class RawCell:
    """Represents a single raw spreadsheet cell with its XML type and value."""
    ref: str
    row: int
    col_letter: str
    xml_type: Optional[str]
    raw_v: Optional[str]
    resolved_value: Any


@dataclass
class RawFisheriesRecord:
    """Represents an unnormalized, raw observation extracted from the workbook."""
    row_index: int
    raw_year: Any
    raw_catch: Any
    raw_effort_trips: Any
    raw_cpue_text: Any
    raw_gear_name: Optional[str]
    raw_col_g: Any
    cell_metadata: Dict[str, RawCell] = field(default_factory=dict)


class RawExcelLoader:
    """Non-destructive parser for raw Excel files (.xlsx) in MARISEL AI Engine."""

    XML_NS = {'main': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}

    def __init__(self, file_path: str):
        if not os.path.exists(file_path):
            raise FileNotFoundError(f"Source Excel workbook not found at: {file_path}")
        self.file_path = file_path
        self._shared_strings: List[str] = []
        self._sheet_names: List[str] = []

    def get_shared_strings(self, z: zipfile.ZipFile) -> List[str]:
        """Extract all shared strings from xl/sharedStrings.xml."""
        if "xl/sharedStrings.xml" not in z.namelist():
            return []
        ss_xml = z.read("xl/sharedStrings.xml")
        ss_tree = ET.fromstring(ss_xml)
        strings = []
        for si in ss_tree.findall('main:si', self.XML_NS):
            texts = [t.text or '' for t in si.iter('{http://schemas.openxmlformats.org/spreadsheetml/2006/main}t')]
            strings.append(''.join(texts))
        return strings

    def list_sheets(self) -> List[str]:
        """Inspect sheet names in the workbook without altering the file."""
        with zipfile.ZipFile(self.file_path, 'r') as z:
            wb_xml = z.read("xl/workbook.xml")
            wb_tree = ET.fromstring(wb_xml)
            sheets = []
            for sheet in wb_tree.findall('main:sheets/main:sheet', self.XML_NS):
                sheets.append(sheet.attrib.get('name', ''))
            return sheets

    def load_raw_records(self, target_sheet_filename: str = "xl/worksheets/sheet1.xml") -> List[RawFisheriesRecord]:
        """Load raw cell records from Sheet1 exactly as written in XML."""
        with zipfile.ZipFile(self.file_path, 'r') as z:
            self._shared_strings = self.get_shared_strings(z)
            sheet_xml = z.read(target_sheet_filename)
            sheet_tree = ET.fromstring(sheet_xml)

            rows = sheet_tree.findall('main:sheetData/main:row', self.XML_NS)
            records: List[RawFisheriesRecord] = []

            for r in rows:
                row_num = int(r.attrib.get('r', 0))
                # Skip header row (row 2) and empty preceding rows
                if row_num < 3:
                    continue

                cells_by_col: Dict[str, RawCell] = {}
                for c in r.findall('main:c', self.XML_NS):
                    ref = c.attrib.get('r', '')
                    col_letter = ''.join([ch for ch in ref if ch.isalpha()])
                    xml_type = c.attrib.get('t')
                    v_el = c.find('main:v', self.XML_NS)
                    raw_v = v_el.text if v_el is not None else None

                    resolved: Any = raw_v
                    if xml_type == 's' and raw_v is not None:
                        idx = int(raw_v)
                        resolved = self._shared_strings[idx] if idx < len(self._shared_strings) else f"STRING_{idx}"
                    elif xml_type is None or xml_type == 'n':
                        if raw_v is not None:
                            try:
                                resolved = float(raw_v) if '.' in raw_v else int(raw_v)
                            except ValueError:
                                resolved = raw_v

                    cell_obj = RawCell(
                        ref=ref,
                        row=row_num,
                        col_letter=col_letter,
                        xml_type=xml_type,
                        raw_v=raw_v,
                        resolved_value=resolved
                    )
                    cells_by_col[col_letter] = cell_obj

                # Construct record from mapped columns (B to G)
                rec = RawFisheriesRecord(
                    row_index=row_num,
                    raw_year=cells_by_col.get('B').resolved_value if 'B' in cells_by_col else None,
                    raw_catch=cells_by_col.get('C').resolved_value if 'C' in cells_by_col else None,
                    raw_effort_trips=cells_by_col.get('D').resolved_value if 'D' in cells_by_col else None,
                    raw_cpue_text=cells_by_col.get('E').resolved_value if 'E' in cells_by_col else None,
                    raw_gear_name=str(cells_by_col.get('F').resolved_value) if ('F' in cells_by_col and cells_by_col.get('F').resolved_value is not None) else None,
                    raw_col_g=cells_by_col.get('G').resolved_value if 'G' in cells_by_col else None,
                    cell_metadata=cells_by_col
                )
                records.append(rec)

            return records
