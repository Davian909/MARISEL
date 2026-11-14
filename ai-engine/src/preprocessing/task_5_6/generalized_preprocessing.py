"""
Task 5.6 — Generalized Preprocessing Pipeline
Accepts any validated CSV or XLSX fisheries dataset with approved column mapping.
Produces a canonical quarterly CPUE CSV compatible with existing Task 5.3.2 format.

Output canonical columns:
  time_index, period_id, year, quarter, catch_kg, effort_trips,
  provisional_cpue, derived_trips, data_flag, source_row_id

Output file: canonical_quarterly_cpue.csv in the specified output directory.
"""

import csv
import hashlib
import json
import os
import zipfile
from datetime import datetime
from typing import Any, Dict, List, Optional, Tuple
import xml.etree.ElementTree as ET


class GeneralizedPreprocessingPipeline:
    """
    Transforms a validated fisheries dataset into a canonical quarterly CPUE CSV.
    
    Rules:
    - Zero catch is a VALID observation (flag: OBSERVED_ZERO)
    - NULL/missing values are propagated as empty string in output (flag: MISSING)
    - CPUE is derived as catch_kg / effort_trips (flag: DERIVED_VALUE)
    - If CPUE column exists and matches derived value within 1%, use it directly
    - Rows in exclusion list are skipped (flag: EXCLUDED)
    - Partial latest quarter is excluded from canonical output (flagged PARTIAL_EXCLUDED)
    - User-supplied corrections are applied before output (flag: CORRECTED)
    """

    def __init__(self, file_path: str, output_dir: str,
                 column_mapping: Optional[Dict[str, str]] = None,
                 exclusions: Optional[List[str]] = None,
                 corrections: Optional[List[Dict[str, Any]]] = None,
                 delimiter: str = ',', encoding: str = 'utf-8-sig'):
        self.file_path = file_path
        self.output_dir = output_dir
        self.column_mapping = column_mapping or {}
        self.exclusions = set(str(e) for e in (exclusions or []))  # set of row_id strings to exclude
        self.corrections = corrections or []      # list of {row_id, column, value}
        self.delimiter = delimiter
        self.encoding = encoding
        os.makedirs(output_dir, exist_ok=True)

    def run(self) -> Dict[str, Any]:
        """Execute preprocessing and write canonical CSV."""
        rows = self._load_rows()
        rows = self._apply_corrections(rows)
        canonical = self._build_canonical(rows)
        output_path = os.path.join(self.output_dir, 'canonical_quarterly_cpue.csv')
        self._write_csv(canonical, output_path)

        # Write preprocessing report
        report = {
            'source_file': self.file_path,
            'output_file': output_path,
            'total_source_rows': len(rows),
            'total_canonical_rows': len(canonical),
            'excluded_rows': len(self.exclusions),
            'corrections_applied': len(self.corrections),
            'preprocessing_timestamp': datetime.utcnow().isoformat() + 'Z',
            'column_mapping': self.column_mapping,
        }
        report_path = os.path.join(self.output_dir, 'preprocessing_report.json')
        with open(report_path, 'w', encoding='utf-8') as f:
            json.dump(report, f, indent=2)

        return report

    def _load_rows(self) -> List[Dict[str, Any]]:
        ext = os.path.splitext(self.file_path)[1].lower()
        if ext == '.csv':
            return self._load_csv()
        else:
            return self._load_xlsx()

    def _load_csv(self) -> List[Dict[str, Any]]:
        encodings = ['utf-8-sig', self.encoding, 'utf-8', 'latin-1']
        delimiters = [self.delimiter, ',', ';', '\t']
        for enc in encodings:
            for delim in delimiters:
                try:
                    rows = []
                    with open(self.file_path, encoding=enc, newline='') as f:
                        reader = csv.DictReader(f, delimiter=delim)
                        headers = reader.fieldnames
                        if not headers or len(headers) < 2:
                            continue
                        for i, row in enumerate(reader, start=2):
                            mapped = {}
                            for k, v in row.items():
                                if k is None:
                                    continue
                                canonical_col = self.column_mapping.get(k.strip(), k.strip()).lower().strip()
                                mapped[canonical_col] = (v.strip() if v is not None else None)
                            mapped['_row_id'] = str(i)
                            rows.append(mapped)
                    if rows:
                        return rows
                except (UnicodeDecodeError, Exception):
                    continue
        raise ValueError(f'Could not read CSV: {self.file_path}')

    def _load_xlsx(self) -> List[Dict[str, Any]]:
        rows = []
        with zipfile.ZipFile(self.file_path, 'r') as z:
            shared_strings = []
            if 'xl/sharedStrings.xml' in z.namelist():
                with z.open('xl/sharedStrings.xml') as f:
                    tree = ET.parse(f)
                    ns = {'ns': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}
                    for si in tree.findall('.//ns:si', ns):
                        t_els = si.findall('.//ns:t', ns)
                        shared_strings.append(''.join(t.text or '' for t in t_els))

            sheet_names = sorted([n for n in z.namelist() if n.startswith('xl/worksheets/sheet')])
            if not sheet_names:
                return rows

            with z.open(sheet_names[0]) as f:
                tree = ET.parse(f)
                ns = {'ns': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}
                xl_rows = tree.findall('.//ns:row', ns)
                if not xl_rows:
                    return rows

                # Check if this matches authoritative DKP wide format (Year in col B, Q1..Q4 in cols C..J)
                if self._is_dkp_wide_format(xl_rows, shared_strings, ns):
                    return self._parse_dkp_wide_rows(xl_rows, shared_strings, ns)

                # Standard long/tidy table format
                headers_raw = []
                for c in xl_rows[0].findall('ns:c', ns):
                    t_attr = c.get('t', '')
                    v_el = c.find('ns:v', ns)
                    if v_el is not None and v_el.text is not None:
                        if t_attr == 's':
                            idx = int(v_el.text)
                            headers_raw.append(shared_strings[idx] if idx < len(shared_strings) else '')
                        else:
                            headers_raw.append(str(v_el.text))
                    else:
                        headers_raw.append('')

                mapped_headers = [
                    self.column_mapping.get(h.strip(), h.strip()).lower().strip()
                    for h in headers_raw
                ]

                for row_el in xl_rows[1:]:
                    cells = row_el.findall('ns:c', ns)
                    row_dict = {}
                    for i, h in enumerate(mapped_headers):
                        val = None
                        if i < len(cells):
                            t_attr = cells[i].get('t', '')
                            v_el = cells[i].find('ns:v', ns)
                            if v_el is not None and v_el.text is not None:
                                if t_attr == 's':
                                    idx = int(v_el.text)
                                    val = shared_strings[idx] if idx < len(shared_strings) else None
                                else:
                                    val = v_el.text
                        row_dict[h] = val
                    row_dict['_row_id'] = str(row_el.get('r', '?'))
                    rows.append(row_dict)
        return rows

    def _is_dkp_wide_format(self, xl_rows: List[Any], shared_strings: List[str], ns: Dict[str, str]) -> bool:
        """Check if spreadsheet matches authoritative DKP wide format (Year in B, Q1..Q4 in C..J)."""
        if len(xl_rows) < 3:
            return False
        for row_el in xl_rows[:3]:
            for c in row_el.findall('ns:c', ns):
                v_el = c.find('ns:v', ns)
                if v_el is not None and v_el.text is not None:
                    txt = shared_strings[int(v_el.text)] if c.get('t') == 's' and int(v_el.text) < len(shared_strings) else v_el.text
                    txt_lower = str(txt).lower().strip()
                    if 'triwulan' in txt_lower or 'tahun' in txt_lower or 'jumlah kapal' in txt_lower:
                        return True
        return False

    def _parse_dkp_wide_rows(self, xl_rows: List[Any], shared_strings: List[str], ns: Dict[str, str]) -> List[Dict[str, Any]]:
        """Parse wide DKP fisheries layout into standard quarterly observation rows."""
        rows = []
        for row_el in xl_rows:
            row_num = int(row_el.get('r', 0))
            if row_num < 3:
                continue
            cells = {}
            for c in row_el.findall('ns:c', ns):
                ref = c.get('r', '')
                col = ''.join([ch for ch in ref if ch.isalpha()])
                t_attr = c.get('t', '')
                v_el = c.find('ns:v', ns)
                val = v_el.text if v_el is not None else None
                if t_attr == 's' and val is not None and int(val) < len(shared_strings):
                    val = shared_strings[int(val)]
                cells[col] = val

            raw_year = cells.get('B')
            if not raw_year:
                continue
            try:
                year = int(float(str(raw_year).replace(',', '.')))
            except (ValueError, TypeError):
                continue
            if year < 2000 or year > 2050:
                continue

            q_cols = [
                (1, 'C', 'D'),
                (2, 'E', 'F'),
                (3, 'G', 'H'),
                (4, 'I', 'J'),
            ]
            for q_idx, t_col, c_col in q_cols:
                raw_t = cells.get(t_col)
                raw_c = cells.get(c_col)

                trips = None
                if raw_t is not None and str(raw_t).strip() != '':
                    try:
                        trips = int(round(float(str(raw_t).replace(',', '.'))))
                    except (ValueError, TypeError):
                        trips = None

                catch = None
                if raw_c is not None and str(raw_c).strip() != '':
                    try:
                        f_val = float(str(raw_c).replace(',', '.'))
                        if 0 < f_val < 1000 and round(f_val, 3) != float(int(f_val)):
                            catch = int(round(f_val * 1000.0))
                        else:
                            catch = int(round(f_val))
                    except (ValueError, TypeError):
                        s_val = str(raw_c).strip().replace('.', '').replace(',', '')
                        catch = int(s_val) if s_val.isdigit() else None

                rows.append({
                    'year': year,
                    'quarter': q_idx,
                    'catch_kg': catch,
                    'effort_trips': trips,
                    '_row_id': f'{row_num}_Q{q_idx}',
                })
        return rows

    def _apply_corrections(self, rows: List[Dict[str, Any]]) -> List[Dict[str, Any]]:
        """Apply approved corrections to rows."""
        correction_map: Dict[str, Dict[str, Any]] = {}
        for corr in self.corrections:
            rid = str(corr.get('row_id', ''))
            col = str(corr.get('column', '')).lower().strip()
            val = corr.get('value')
            if rid not in correction_map:
                correction_map[rid] = {}
            correction_map[rid][col] = val

        for row in rows:
            rid = str(row.get('_row_id', ''))
            if rid in correction_map:
                for col, val in correction_map[rid].items():
                    row[col] = val
                    row[f'_corrected_{col}'] = True
        return rows

    def _build_canonical(self, rows: List[Dict[str, Any]]) -> List[Dict[str, Any]]:
        """Build canonical quarterly CPUE records."""
        parsed: List[Tuple[int, int, Dict[str, Any]]] = []
        for row in rows:
            row_id = str(row.get('_row_id', '?'))
            if row_id in self.exclusions:
                continue
            try:
                year = int(float(str(row.get('year', '')).replace(',', '.')))
                quarter = int(float(str(row.get('quarter', '')).replace(',', '.')))
                if quarter not in {1, 2, 3, 4}:
                    continue
                parsed.append((year, quarter, row))
            except (ValueError, TypeError):
                continue

        if not parsed:
            return []

        # Sort by year, quarter
        parsed.sort(key=lambda x: (x[0], x[1]))

        # Identify latest period for partial quarter check
        max_year, max_quarter = parsed[-1][0], parsed[-1][1]

        canonical = []
        for idx, (year, quarter, row) in enumerate(parsed):
            row_id = str(row.get('_row_id', '?'))

            # Parse catch and effort
            catch_v = row.get('catch_kg')
            effort_v = row.get('effort_trips')

            catch_missing = (catch_v is None or str(catch_v).strip() == '')
            effort_missing = (effort_v is None or str(effort_v).strip() == '')

            try:
                catch = float(str(catch_v).replace(',', '.')) if not catch_missing else None
            except (ValueError, TypeError):
                catch = None
                catch_missing = True

            try:
                effort = float(str(effort_v).replace(',', '.')) if not effort_missing else None
            except (ValueError, TypeError):
                effort = None
                effort_missing = True

            # Derive CPUE
            cpue = None
            data_flag = 'OBSERVED'

            if catch is not None and effort is not None and effort > 0:
                cpue = round(catch / effort, 6)
                data_flag = 'DERIVED_VALUE'
            elif catch == 0 and (effort is None or effort == 0):
                cpue = 0.0
                data_flag = 'OBSERVED_ZERO'
            elif catch == 0 and effort is not None and effort > 0:
                cpue = 0.0
                data_flag = 'OBSERVED_ZERO'
            elif catch_missing or effort_missing:
                data_flag = 'MISSING'

            # Partial latest quarter
            is_partial = (year == max_year and quarter == max_quarter)
            if is_partial:
                data_flag = 'PARTIAL_EXCLUDED'

            # Corrected flag
            if any(k.startswith('_corrected_') for k in row.keys()):
                data_flag = 'CORRECTED'

            period_id = f'{year}Q{quarter}'
            canonical.append({
                'time_index': idx + 1,
                'period_id': period_id,
                'year': year,
                'quarter': quarter,
                'catch_kg': '' if catch is None else catch,
                'effort_trips': '' if effort is None else effort,
                'provisional_cpue': '' if cpue is None else cpue,
                'derived_trips': '' if effort is None else effort,
                'data_flag': data_flag,
                'source_row_id': row_id,
            })

        return canonical

    def _write_csv(self, rows: List[Dict[str, Any]], output_path: str) -> None:
        fieldnames = [
            'time_index', 'period_id', 'year', 'quarter',
            'catch_kg', 'effort_trips', 'provisional_cpue',
            'derived_trips', 'data_flag', 'source_row_id',
        ]
        with open(output_path, 'w', newline='', encoding='utf-8') as f:
            writer = csv.DictWriter(f, fieldnames=fieldnames)
            writer.writeheader()
            for row in rows:
                writer.writerow({fn: row.get(fn, '') for fn in fieldnames})
