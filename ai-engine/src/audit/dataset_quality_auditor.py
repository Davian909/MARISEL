"""
Task 5.6 — Dataset Quality Auditor
Performs 10-stage audit (A-J) on uploaded CSV or XLSX fisheries datasets.
Outputs a structured AuditReport dict with readiness_status, issues, and diagnostics.

Readiness statuses:
  BLOCKED              — fatal issues prevent modeling
  NEEDS_REMEDIATION    — correctable issues found
  READY_WITH_WARNINGS  — minor issues but can proceed
  READY                — no issues

Issue severity levels: FATAL, ERROR, WARNING, INFO
"""

import csv
import hashlib
import io
import os
import re
import zipfile
from dataclasses import dataclass, field
from datetime import datetime
from typing import Any, Dict, List, Optional, Tuple
import xml.etree.ElementTree as ET


@dataclass
class AuditIssue:
    stage: str          # A through J
    severity: str       # FATAL, ERROR, WARNING, INFO
    code: str           # e.g., "SCHEMA_MISSING_COLUMN"
    message: str
    row_id: Optional[str] = None
    column: Optional[str] = None
    value: Optional[Any] = None
    suggestion: Optional[str] = None


class DatasetQualityAuditor:
    """
    Runs a 10-stage data quality audit on a CSV or XLSX fisheries dataset.
    
    Expected columns (flexible, remappable):
      year, quarter, catch_kg, effort_trips, cpue
    
    Zero values are VALID observations and must NOT be treated as missing.
    NULL/empty cells are truly missing.
    Partial latest quarter is excluded from full-quarter training check but NOT blocked.
    """

    REQUIRED_COLUMNS = ['year', 'quarter', 'catch_kg', 'effort_trips']
    OPTIONAL_COLUMNS = ['cpue', 'notes', 'source']
    VALID_QUARTERS = {1, 2, 3, 4}
    MIN_YEAR = 1990
    MAX_YEAR = datetime.now().year + 1
    MIN_MODELING_ROWS = 8  # At least 8 complete quarters for modeling
    MAX_FILE_SIZE_BYTES = 25 * 1024 * 1024  # 25 MB

    def __init__(self, file_path: str, column_mapping: Optional[Dict[str, str]] = None,
                 delimiter: str = ',', encoding: str = 'utf-8'):
        self.file_path = file_path
        self.column_mapping = column_mapping or {}  # user_col -> canonical_col
        self.delimiter = delimiter
        self.encoding = encoding
        self.issues: List[AuditIssue] = []
        self._raw_rows: List[Dict[str, Any]] = []
        self._headers: List[str] = []
        self._sha256: Optional[str] = ''
        self._file_size: int = 0

    # ------------------------------------------------------------------ #
    # Public entry point                                                   #
    # ------------------------------------------------------------------ #
    def run(self) -> Dict[str, Any]:
        """Execute all 10 audit stages and return a structured AuditReport."""
        self.issues = []

        # Stage A — File integrity
        ok_a = self._stage_a_file_integrity()
        if not ok_a:
            return self._build_report('BLOCKED')

        # Stage B — Schema / column mapping
        ok_b = self._stage_b_schema_mapping()
        if not ok_b:
            return self._build_report('BLOCKED')

        # Parse rows now that headers/mapping confirmed
        self._parse_rows()

        # Stage C — Data type / format
        self._stage_c_data_types()

        # Stage D — Missing value analysis
        self._stage_d_missing_values()

        # Stage E — Duplicate records
        self._stage_e_duplicates()

        # Stage F — Chronological completeness
        self._stage_f_chronological_completeness()

        # Stage G — Numerical validity
        self._stage_g_numerical_validity()

        # Stage H — CPUE / effort consistency
        self._stage_h_cpue_consistency()

        # Stage I — Source / provenance
        self._stage_i_provenance()

        # Stage J — Modeling eligibility
        self._stage_j_modeling_eligibility()

        return self._build_report(self._compute_readiness())

    # ------------------------------------------------------------------ #
    # Stage A — File Integrity                                             #
    # ------------------------------------------------------------------ #
    def _stage_a_file_integrity(self) -> bool:
        if not os.path.exists(self.file_path):
            self.issues.append(AuditIssue('A', 'FATAL', 'FILE_NOT_FOUND',
                f'File not found: {self.file_path}'))
            return False

        self._file_size = os.path.getsize(self.file_path)
        if self._file_size == 0:
            self.issues.append(AuditIssue('A', 'FATAL', 'FILE_EMPTY',
                'File is empty (0 bytes).'))
            return False

        if self._file_size > self.MAX_FILE_SIZE_BYTES:
            self.issues.append(AuditIssue('A', 'FATAL', 'FILE_TOO_LARGE',
                f'File exceeds 25 MB limit ({self._file_size} bytes).',
                suggestion='Split the dataset or reduce to relevant years.'))
            return False

        ext = os.path.splitext(self.file_path)[1].lower()
        if ext == '.xls':
            self.issues.append(AuditIssue('A', 'FATAL', 'UNSUPPORTED_FORMAT',
                'Format berkas .xls (Excel 97-2003 biner) tidak didukung. Harap simpan ulang berkas sebagai .xlsx atau .csv.',
                suggestion='Buka berkas di Microsoft Excel/LibreOffice lalu simpan ulang dalam format .xlsx atau .csv.'))
            return False

        if ext not in ('.csv', '.xlsx'):
            self.issues.append(AuditIssue('A', 'FATAL', 'UNSUPPORTED_FORMAT',
                f'Unsupported file extension: {ext}. Format yang didukung adalah .xlsx dan .csv.'))
            return False

        # Compute SHA-256
        h = hashlib.sha256()
        with open(self.file_path, 'rb') as f:
            for chunk in iter(lambda: f.read(65536), b''):
                h.update(chunk)
        self._sha256 = h.hexdigest()

        # Try to load headers
        try:
            if ext == '.csv':
                ok = self._load_csv_headers()
            else:
                ok = self._load_xlsx_headers()
            if not ok:
                return False
        except Exception as e:
            self.issues.append(AuditIssue('A', 'FATAL', 'PARSE_ERROR',
                f'Failed to read file: {e}'))
            return False

        return True

    def _load_csv_headers(self) -> bool:
        # Try UTF-8-BOM then specified encoding
        encodings_to_try = ['utf-8-sig', self.encoding, 'latin-1']
        delimiters_to_try = [self.delimiter, ',', ';', '\t']
        for enc in encodings_to_try:
            for delim in delimiters_to_try:
                try:
                    with open(self.file_path, encoding=enc, newline='') as f:
                        reader = csv.DictReader(f, delimiter=delim)
                        headers = reader.fieldnames
                        if headers and len(headers) >= 2:
                            self._headers = [h.strip() for h in headers if h is not None]
                            self.encoding = enc
                            self.delimiter = delim
                            return True
                except Exception:
                    continue
        self.issues.append(AuditIssue('A', 'FATAL', 'CSV_PARSE_FAILED',
            'Could not parse CSV headers with any supported encoding/delimiter.'))
        return False

    def _load_xlsx_headers(self) -> bool:
        try:
            with zipfile.ZipFile(self.file_path, 'r') as z:
                # Read shared strings
                shared_strings = []
                if 'xl/sharedStrings.xml' in z.namelist():
                    with z.open('xl/sharedStrings.xml') as f:
                        tree = ET.parse(f)
                        ns = {'ns': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}
                        for si in tree.findall('.//ns:si', ns):
                            t_els = si.findall('.//ns:t', ns)
                            shared_strings.append(''.join(t.text or '' for t in t_els))

                # Read first sheet
                sheet_names = [n for n in z.namelist() if n.startswith('xl/worksheets/sheet')]
                if not sheet_names:
                    self.issues.append(AuditIssue('A', 'FATAL', 'XLSX_NO_SHEETS',
                        'No worksheets found in XLSX file.'))
                    return False

                with z.open(sheet_names[0]) as f:
                    tree = ET.parse(f)
                    ns = {'ns': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}
                    rows = tree.findall('.//ns:row', ns)
                    if not rows:
                        self.issues.append(AuditIssue('A', 'FATAL', 'XLSX_EMPTY_SHEET',
                            'First worksheet is empty.'))
                        return False

                    # Check if authoritative DKP wide format
                    if self._is_dkp_wide_format(rows, shared_strings, ns):
                        self._headers = ['year', 'quarter', 'catch_kg', 'effort_trips']
                        return True

                    # First row = headers
                    headers = []
                    for c in rows[0].findall('ns:c', ns):
                        t_attr = c.get('t', '')
                        v_el = c.find('ns:v', ns)
                        if v_el is not None and v_el.text is not None:
                            if t_attr == 's':
                                idx = int(v_el.text)
                                headers.append(shared_strings[idx] if idx < len(shared_strings) else '')
                            else:
                                headers.append(str(v_el.text))
                        else:
                            headers.append('')
                    self._headers = [h.strip() for h in headers if h.strip()]
                    return bool(self._headers)
        except zipfile.BadZipFile:
            self.issues.append(AuditIssue('A', 'FATAL', 'XLSX_CORRUPT',
                'XLSX file appears corrupted (not a valid ZIP/XLSX archive).'))
            return False

    # ------------------------------------------------------------------ #
    # Stage B — Schema / Column Mapping                                    #
    # ------------------------------------------------------------------ #
    def _stage_b_schema_mapping(self) -> bool:
        # Apply user-supplied mapping
        effective_headers = set()
        for h in self._headers:
            canonical = self.column_mapping.get(h, h).lower().strip()
            effective_headers.add(canonical)

        missing_required = []
        for req in self.REQUIRED_COLUMNS:
            if req not in effective_headers:
                # Try fuzzy match
                fuzzy = self._fuzzy_match(req, list(effective_headers))
                if fuzzy:
                    self.issues.append(AuditIssue('B', 'WARNING', 'COLUMN_NAME_FUZZY',
                        f'Required column "{req}" not found exactly; closest match: "{fuzzy}". '
                        f'Consider mapping "{fuzzy}" -> "{req}".',
                        column=req, suggestion=f'Map column "{fuzzy}" to "{req}"'))
                else:
                    missing_required.append(req)

        if missing_required:
            for col in missing_required:
                self.issues.append(AuditIssue('B', 'FATAL', 'SCHEMA_MISSING_COLUMN',
                    f'Required column "{col}" not found in dataset.',
                    column=col,
                    suggestion=f'Add column "{col}" or use column mapping to remap an existing column.'))
            return False

        return True

    def _fuzzy_match(self, target: str, candidates: List[str]) -> Optional[str]:
        """Simple substring fuzzy match."""
        for c in candidates:
            if target in c or c in target:
                return c
        return None

    # ------------------------------------------------------------------ #
    # Row Parsing                                                          #
    # ------------------------------------------------------------------ #
    def _parse_rows(self) -> None:
        ext = os.path.splitext(self.file_path)[1].lower()
        try:
            if ext == '.csv':
                self._raw_rows = self._parse_csv_rows()
            else:
                self._raw_rows = self._parse_xlsx_rows()
        except Exception as e:
            self.issues.append(AuditIssue('C', 'FATAL', 'ROW_PARSE_ERROR',
                f'Failed to parse data rows: {e}'))
            self._raw_rows = []

    def _parse_csv_rows(self) -> List[Dict[str, Any]]:
        rows = []
        with open(self.file_path, encoding=self.encoding, newline='') as f:
            reader = csv.DictReader(f, delimiter=self.delimiter)
            for i, row in enumerate(reader, start=2):  # row 1 = header
                mapped = {}
                for k, v in row.items():
                    if k is None:
                        continue
                    canonical = self.column_mapping.get(k.strip(), k.strip()).lower().strip()
                    mapped[canonical] = v.strip() if v is not None else None
                mapped['_row_id'] = str(i)
                rows.append(mapped)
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

    def _parse_xlsx_rows(self) -> List[Dict[str, Any]]:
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
            with z.open(sheet_names[0]) as f:
                tree = ET.parse(f)
                ns = {'ns': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}
                xl_rows = tree.findall('.//ns:row', ns)
                if not xl_rows:
                    return rows

                # Check if this matches authoritative DKP wide format
                if self._is_dkp_wide_format(xl_rows, shared_strings, ns):
                    return self._parse_dkp_wide_rows(xl_rows, shared_strings, ns)

                # Build header map from first row
                header_row = xl_rows[0]
                headers_raw = []
                for c in header_row.findall('ns:c', ns):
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

                # Apply mapping
                mapped_headers = []
                for h in headers_raw:
                    canonical = self.column_mapping.get(h.strip(), h.strip()).lower().strip()
                    mapped_headers.append(canonical)

                # Data rows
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

    # ------------------------------------------------------------------ #
    # Stage C — Data Types / Format                                        #
    # ------------------------------------------------------------------ #
    def _stage_c_data_types(self) -> None:
        for row in self._raw_rows:
            row_id = row.get('_row_id', '?')
            for col in ['year', 'quarter', 'catch_kg', 'effort_trips']:
                val = row.get(col)
                if val is None or str(val).strip() == '':
                    continue  # Missing handled in Stage D
                try:
                    float(str(val).replace(',', '.'))
                except ValueError:
                    self.issues.append(AuditIssue('C', 'ERROR', 'TYPE_NOT_NUMERIC',
                        f'Non-numeric value in column "{col}": "{val}"',
                        row_id=row_id, column=col, value=val,
                        suggestion=f'Correct or exclude row {row_id}.'))

    # ------------------------------------------------------------------ #
    # Stage D — Missing Value Analysis                                     #
    # ------------------------------------------------------------------ #
    def _stage_d_missing_values(self) -> None:
        """Zero is valid; None/empty is missing."""
        missing_counts: Dict[str, int] = {}
        for row in self._raw_rows:
            row_id = row.get('_row_id', '?')
            for col in self.REQUIRED_COLUMNS:
                val = row.get(col)
                is_missing = (val is None or str(val).strip() == '')
                if is_missing:
                    missing_counts[col] = missing_counts.get(col, 0) + 1
                    self.issues.append(AuditIssue('D', 'ERROR', 'MISSING_VALUE',
                        f'Missing value in required column "{col}" at row {row_id}.',
                        row_id=row_id, column=col,
                        suggestion='Provide the missing value or mark as excluded.'))

        total = len(self._raw_rows)
        for col, cnt in missing_counts.items():
            pct = cnt / total * 100 if total > 0 else 0
            if pct > 50:
                self.issues.append(AuditIssue('D', 'FATAL', 'MISSING_EXCEEDS_THRESHOLD',
                    f'Column "{col}" has {pct:.1f}% missing values (>{50}% threshold). '
                    f'Dataset may be unsuitable for modeling.',
                    column=col))

    # ------------------------------------------------------------------ #
    # Stage E — Duplicate Records                                          #
    # ------------------------------------------------------------------ #
    def _stage_e_duplicates(self) -> None:
        seen: Dict[Tuple, str] = {}
        for row in self._raw_rows:
            row_id = row.get('_row_id', '?')
            year = str(row.get('year', '')).strip()
            quarter = str(row.get('quarter', '')).strip()
            key = (year, quarter)
            if '' in key:
                continue
            if key in seen:
                self.issues.append(AuditIssue('E', 'ERROR', 'DUPLICATE_PERIOD',
                    f'Duplicate record for Year={year}, Q{quarter} at row {row_id}. '
                    f'First occurrence at row {seen[key]}.',
                    row_id=row_id,
                    suggestion=f'Remove duplicate or merge records for Y{year}Q{quarter}.'))
            else:
                seen[key] = row_id

    # ------------------------------------------------------------------ #
    # Stage F — Chronological Completeness                                 #
    # ------------------------------------------------------------------ #
    def _stage_f_chronological_completeness(self) -> None:
        periods: List[Tuple[int, int]] = []
        for row in self._raw_rows:
            try:
                y = int(float(str(row.get('year', '')).replace(',', '.')))
                q = int(float(str(row.get('quarter', '')).replace(',', '.')))
                if y >= self.MIN_YEAR and q in self.VALID_QUARTERS:
                    periods.append((y, q))
            except (ValueError, TypeError):
                continue

        if not periods:
            return

        periods = sorted(set(periods))
        min_y, min_q = periods[0]
        max_y, max_q = periods[-1]

        # Build expected sequence
        expected = []
        y, q = min_y, min_q
        while (y, q) <= (max_y, max_q):
            expected.append((y, q))
            q += 1
            if q > 4:
                q = 1
                y += 1

        actual_set = set(periods)
        for (ey, eq) in expected:
            if (ey, eq) not in actual_set:
                # Partial latest quarter exemption: skip if last period
                if (ey, eq) == (max_y, max_q):
                    self.issues.append(AuditIssue('F', 'INFO', 'PARTIAL_LATEST_QUARTER',
                        f'Period Y{ey}Q{eq} is the latest period and may be partial. '
                        f'It will be excluded from full-quarter training.',
                        suggestion='No action needed; partial quarter is auto-excluded.'))
                else:
                    self.issues.append(AuditIssue('F', 'WARNING', 'CHRONOLOGICAL_GAP',
                        f'Missing period: Year {ey}, Q{eq}.',
                        suggestion=f'Add data for Y{ey}Q{eq} or note as intentional gap.'))

    # ------------------------------------------------------------------ #
    # Stage G — Numerical Validity                                         #
    # ------------------------------------------------------------------ #
    def _stage_g_numerical_validity(self) -> None:
        for row in self._raw_rows:
            row_id = row.get('_row_id', '?')
            for col in ['catch_kg', 'effort_trips']:
                val = row.get(col)
                if val is None or str(val).strip() == '':
                    continue
                try:
                    num = float(str(val).replace(',', '.'))
                    if num < 0:
                        self.issues.append(AuditIssue('G', 'ERROR', 'NEGATIVE_VALUE',
                            f'Negative value {num} in "{col}" at row {row_id}.',
                            row_id=row_id, column=col, value=num,
                            suggestion='Catch and effort cannot be negative. Check data entry.'))
                    elif num > 1_000_000_000:
                        self.issues.append(AuditIssue('G', 'WARNING', 'EXTREME_VALUE',
                            f'Extreme value {num} in "{col}" at row {row_id}. Verify unit.',
                            row_id=row_id, column=col, value=num))
                except (ValueError, TypeError):
                    pass  # Handled in Stage C

            # Year range check
            year_val = row.get('year')
            if year_val is not None and str(year_val).strip():
                try:
                    y = int(float(str(year_val).replace(',', '.')))
                    if y < self.MIN_YEAR or y > self.MAX_YEAR:
                        self.issues.append(AuditIssue('G', 'WARNING', 'YEAR_OUT_OF_RANGE',
                            f'Year {y} at row {row_id} is outside expected range '
                            f'[{self.MIN_YEAR}-{self.MAX_YEAR}].',
                            row_id=row_id, column='year', value=y))
                except (ValueError, TypeError):
                    pass

            # Quarter range check
            q_val = row.get('quarter')
            if q_val is not None and str(q_val).strip():
                try:
                    q = int(float(str(q_val).replace(',', '.')))
                    if q not in self.VALID_QUARTERS:
                        self.issues.append(AuditIssue('G', 'ERROR', 'INVALID_QUARTER',
                            f'Invalid quarter value {q} at row {row_id}. Must be 1-4.',
                            row_id=row_id, column='quarter', value=q,
                            suggestion='Quarter must be 1 (Jan-Mar), 2 (Apr-Jun), 3 (Jul-Sep), or 4 (Oct-Dec).'))
                except (ValueError, TypeError):
                    pass

    # ------------------------------------------------------------------ #
    # Stage H — CPUE / Effort Consistency                                  #
    # ------------------------------------------------------------------ #
    def _stage_h_cpue_consistency(self) -> None:
        for row in self._raw_rows:
            row_id = row.get('_row_id', '?')
            catch_v = row.get('catch_kg')
            effort_v = row.get('effort_trips')
            cpue_v = row.get('cpue')

            try:
                catch = float(str(catch_v).replace(',', '.')) if catch_v and str(catch_v).strip() else None
                effort = float(str(effort_v).replace(',', '.')) if effort_v and str(effort_v).strip() else None
                cpue = float(str(cpue_v).replace(',', '.')) if cpue_v and str(cpue_v).strip() else None
            except (ValueError, TypeError):
                continue

            # Effort > 0 but catch = 0 is valid (zero catch trip)
            # Catch > 0 but effort = 0 is suspicious
            if catch is not None and effort is not None:
                if catch > 0 and effort == 0:
                    self.issues.append(AuditIssue('H', 'ERROR', 'CATCH_WITHOUT_EFFORT',
                        f'Catch={catch} but effort=0 at row {row_id}. '
                        f'Non-zero catch is impossible without fishing effort.',
                        row_id=row_id, suggestion='Verify effort value or exclude row.'))

            # Cross-check CPUE if supplied
            if catch is not None and effort is not None and cpue is not None and effort > 0:
                expected_cpue = catch / effort
                if abs(expected_cpue - cpue) / max(abs(cpue), 1e-9) > 0.05:
                    self.issues.append(AuditIssue('H', 'WARNING', 'CPUE_INCONSISTENT',
                        f'Row {row_id}: catch/effort={expected_cpue:.4f} but cpue={cpue:.4f} '
                        f'(>5% discrepancy). Values may have different derivation.',
                        row_id=row_id, suggestion='Verify CPUE derivation or remove cpue column.'))

    # ------------------------------------------------------------------ #
    # Stage I — Source / Provenance                                        #
    # ------------------------------------------------------------------ #
    def _stage_i_provenance(self) -> None:
        """Check for provenance metadata columns."""
        has_source = any(h in {'source', 'sumber', 'data_source'} for h in self._headers)
        if not has_source:
            self.issues.append(AuditIssue('I', 'INFO', 'NO_SOURCE_COLUMN',
                'No "source" or "sumber" column found. '
                'Adding data provenance information is recommended.',
                suggestion='Add a "source" column indicating data origin (e.g., DKP Serang).'))

        # Check year column is not all the same (duplicated sheet)
        years = set()
        for row in self._raw_rows:
            y = row.get('year')
            if y:
                years.add(str(y).strip())
        if len(years) == 1 and len(self._raw_rows) > 4:
            self.issues.append(AuditIssue('I', 'WARNING', 'SINGLE_YEAR_DATASET',
                f'All rows have the same year: {list(years)[0]}. '
                f'This may be a single-year extract rather than a multi-year time series.',
                suggestion='Verify the dataset covers multiple years for meaningful forecasting.'))

    # ------------------------------------------------------------------ #
    # Stage J — Modeling Eligibility                                       #
    # ------------------------------------------------------------------ #
    def _stage_j_modeling_eligibility(self) -> None:
        """Check if enough complete rows exist for modeling."""
        complete_rows = 0
        for row in self._raw_rows:
            required_ok = all(
                row.get(col) is not None and str(row.get(col, '')).strip() != ''
                for col in self.REQUIRED_COLUMNS
            )
            if required_ok:
                try:
                    q = int(float(str(row.get('quarter', '0')).replace(',', '.')))
                    if q in self.VALID_QUARTERS:
                        complete_rows += 1
                except (ValueError, TypeError):
                    pass

        if complete_rows < self.MIN_MODELING_ROWS:
            self.issues.append(AuditIssue('J', 'FATAL', 'INSUFFICIENT_COMPLETE_ROWS',
                f'Only {complete_rows} complete, valid rows found. '
                f'Minimum {self.MIN_MODELING_ROWS} required for quarterly CPUE modeling.',
                suggestion='Add more historical data periods.'))
        elif complete_rows < self.MIN_MODELING_ROWS * 2:
            self.issues.append(AuditIssue('J', 'WARNING', 'LOW_COMPLETE_ROW_COUNT',
                f'Only {complete_rows} complete rows. Models may have limited accuracy.',
                suggestion='Adding more historical years will improve forecast reliability.'))

    # ------------------------------------------------------------------ #
    # Helpers                                                              #
    # ------------------------------------------------------------------ #
    def _compute_readiness(self) -> str:
        severities = {i.severity for i in self.issues}
        if 'FATAL' in severities:
            return 'BLOCKED'
        if 'ERROR' in severities:
            return 'NEEDS_REMEDIATION'
        if 'WARNING' in severities:
            return 'READY_WITH_WARNINGS'
        return 'READY'

    def _build_report(self, readiness: str) -> Dict[str, Any]:
        issue_dicts = []
        for iss in self.issues:
            d = {
                'stage': iss.stage,
                'severity': iss.severity,
                'code': iss.code,
                'message': iss.message,
            }
            if iss.row_id:
                d['row_id'] = iss.row_id
            if iss.column:
                d['column'] = iss.column
            if iss.value is not None:
                d['value'] = str(iss.value)
            if iss.suggestion:
                d['suggestion'] = iss.suggestion
            issue_dicts.append(d)

        # Chronological matrix
        chron_matrix = self._build_chronological_matrix()

        # Missing value summary
        missing_summary: Dict[str, int] = {}
        for iss in self.issues:
            if iss.code == 'MISSING_VALUE' and iss.column:
                missing_summary[iss.column] = missing_summary.get(iss.column, 0) + 1

        # Counts by severity
        severity_counts = {'FATAL': 0, 'ERROR': 0, 'WARNING': 0, 'INFO': 0}
        for iss in self.issues:
            severity_counts[iss.severity] = severity_counts.get(iss.severity, 0) + 1

        return {
            'readiness_status': readiness,
            'file_path': self.file_path,
            'file_size_bytes': self._file_size,
            'sha256': self._sha256,
            'total_rows': len(self._raw_rows),
            'headers_detected': self._headers,
            'column_mapping_applied': self.column_mapping,
            'severity_counts': severity_counts,
            'issues': issue_dicts,
            'chronological_matrix': chron_matrix,
            'missing_value_summary': missing_summary,
            'audit_timestamp': datetime.utcnow().isoformat() + 'Z',
        }

    def _build_chronological_matrix(self) -> List[Dict[str, Any]]:
        """Build a year x quarter presence matrix."""
        matrix: Dict[int, Dict[int, bool]] = {}
        for row in self._raw_rows:
            try:
                y = int(float(str(row.get('year', '')).replace(',', '.')))
                q = int(float(str(row.get('quarter', '')).replace(',', '.')))
                if y >= self.MIN_YEAR and q in self.VALID_QUARTERS:
                    if y not in matrix:
                        matrix[y] = {1: False, 2: False, 3: False, 4: False}
                    matrix[y][q] = True
            except (ValueError, TypeError):
                continue

        result = []
        for y in sorted(matrix.keys()):
            result.append({
                'year': y,
                'q1': matrix[y][1],
                'q2': matrix[y][2],
                'q3': matrix[y][3],
                'q4': matrix[y][4],
                'complete': all(matrix[y].values()),
            })
        return result
