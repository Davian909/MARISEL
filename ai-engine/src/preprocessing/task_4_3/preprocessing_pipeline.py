"""Task 4.3 Preprocessing Pipeline: Exploratory Data Preprocessing and Scenario Construction.

Extracts raw fisheries observations from authoritative workbook (semua tahun (2).xlsx),
normalizes numbers and locale artifacts, calculates provisional quarterly CPUE,
constructs the row-level inclusion/exclusion ledger, and produces Scenarios A, B, and C.
"""

from __future__ import annotations

import csv
import hashlib
import json
import os
import xml.etree.ElementTree as ET
import zipfile
from dataclasses import asdict, dataclass
from typing import Any, Dict, List, Optional, Tuple


@dataclass
class MasterQuarterlyRow:
    year: int
    quarter: str
    period_id: str  # e.g. "2022-Q1"
    time_index: int  # 1 to 20
    catch_kg: int
    derived_trips: int
    allocation_pct: float
    provisional_cpue: float
    period_completeness: str
    catch_provenance: str
    trip_provenance: str
    cpue_reliability: str
    scenario_a_target_eligible: bool
    scenario_b_target_eligible: bool
    exclusion_reason: Optional[str]
    scenario_b2_target_eligible: bool = True
    scenario_b2_lag_eligible: bool = True


@dataclass
class AnnualReferenceRow:
    year: int
    annual_catch_kg: int
    annual_trips: int
    recalculated_annual_cpue: float
    source_reported_cpue_text: str
    source_reported_cpue_numeric: float
    cpue_delta: float
    cpue_validation_status: str
    quarterly_sum_catch_kg: int
    catch_reconciliation_difference_kg: int
    catch_reconciliation_status: str
    temporal_completeness: str


class Task43PreprocessingPipeline:
    """Non-destructive preprocessing and scenario builder for Task 4.3."""

    XML_NS = {'main': 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'}

    def __init__(
        self,
        workbook_path: str = "ai-engine/data/raw/semua tahun (2).xlsx",
        output_dir: str = "ai-engine/data/processed/task_4_3"
    ):
        self.workbook_path = os.path.abspath(workbook_path)
        self.output_dir = os.path.abspath(output_dir)
        self.master_rows: List[MasterQuarterlyRow] = []
        self.annual_rows: List[AnnualReferenceRow] = []
        self.checksum_sha256: str = ""
        self.file_size_bytes: int = 0

    def verify_and_load(self) -> None:
        """Verify workbook integrity and parse raw data programmatically."""
        if not os.path.exists(self.workbook_path):
            raise FileNotFoundError(f"Authoritative workbook not found: {self.workbook_path}")

        self.file_size_bytes = os.path.getsize(self.workbook_path)
        with open(self.workbook_path, 'rb') as f:
            content = f.read()
            self.checksum_sha256 = hashlib.sha256(content).hexdigest()

        # Parse XML
        with zipfile.ZipFile(self.workbook_path, 'r') as z:
            strings: List[str] = []
            if "xl/sharedStrings.xml" in z.namelist():
                ss_tree = ET.fromstring(z.read("xl/sharedStrings.xml"))
                for si in ss_tree.findall('main:si', self.XML_NS):
                    texts = [t.text or '' for t in si.iter('{http://schemas.openxmlformats.org/spreadsheetml/2006/main}t')]
                    strings.append(''.join(texts))

            sheet_tree = ET.fromstring(z.read("xl/worksheets/sheet1.xml"))
            rows = sheet_tree.findall('.//main:row', self.XML_NS)

            raw_rows: Dict[int, Dict[str, Any]] = {}
            for r in rows:
                row_idx = int(r.attrib.get('r', 0))
                if row_idx < 3:
                    continue  # skip headers
                cells: Dict[str, Any] = {}
                for c in r.findall('main:c', self.XML_NS):
                    ref = c.attrib.get('r', '')
                    col = ''.join([ch for ch in ref if ch.isalpha()])
                    t = c.attrib.get('t')
                    v_node = c.find('main:v', self.XML_NS)
                    raw_v = v_node.text if v_node is not None else None
                    resolved = raw_v
                    if t == 's' and raw_v is not None:
                        idx = int(raw_v)
                        resolved = strings[idx] if idx < len(strings) else f"STR_{idx}"
                    elif raw_v is not None:
                        try:
                            resolved = float(raw_v) if '.' in raw_v else int(raw_v)
                        except ValueError:
                            resolved = raw_v
                    cells[col] = resolved
                raw_rows[row_idx] = cells

        # Build records
        time_idx = 1
        for row_idx in sorted(raw_rows.keys()):
            c = raw_rows[row_idx]
            year = int(c['B'])
            q1_t = int(round(float(c['C'])))
            q1_c = self._parse_catch_int(c['D'])
            q2_t = int(round(float(c['E'])))
            q2_c = self._parse_catch_int(c['F'])
            q3_t = int(round(float(c['G'])))
            q3_c = self._parse_catch_int(c['H'])
            q4_t = int(round(float(c['I'])))
            q4_c = self._parse_catch_int(c['J'])
            ann_c = self._parse_catch_int(c['K'])
            ann_t = int(round(float(c['L'])))
            rep_cpue_txt = str(c['M'])
            rep_cpue_num = self._parse_cpue(rep_cpue_txt)

            recalc_ann_cpue = round(ann_c / ann_t, 4) if ann_t > 0 else 0.0
            ann_delta = round(recalc_ann_cpue - rep_cpue_num, 4)
            cpue_status = "MATCH_WITHIN_ROUNDING" if abs(ann_delta) <= 0.01 else "CRITICAL_MATHEMATICAL_DISCREPANCY"

            q_sum = q1_c + q2_c + q3_c + q4_c
            q_diff = q_sum - ann_c
            rec_status = "MATCH" if q_diff == 0 else "SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT"
            temp_comp = "PARTIAL_YEAR_THROUGH_OCTOBER" if year == 2026 else "COMPLETE_CALENDAR_YEAR"

            self.annual_rows.append(AnnualReferenceRow(
                year=year,
                annual_catch_kg=ann_c,
                annual_trips=ann_t,
                recalculated_annual_cpue=recalc_ann_cpue,
                source_reported_cpue_text=rep_cpue_txt,
                source_reported_cpue_numeric=rep_cpue_num,
                cpue_delta=ann_delta,
                cpue_validation_status=cpue_status,
                quarterly_sum_catch_kg=q_sum,
                catch_reconciliation_difference_kg=q_diff,
                catch_reconciliation_status=rec_status,
                temporal_completeness=temp_comp
            ))

            quarters = [
                ('Q1', q1_c, q1_t, 30.0),
                ('Q2', q2_c, q2_t, 20.0),
                ('Q3', q3_c, q3_t, 15.0),
                ('Q4', q4_c, q4_t, 35.0),
            ]

            for q_name, q_catch, q_trips, q_pct in quarters:
                period_id = f"{year}-{q_name}"
                prov_cpue = round(q_catch / q_trips, 4) if q_trips > 0 else 0.0

                if year == 2026 and q_name == 'Q4':
                    period_comp = "PARTIAL_PERIOD_OCTOBER_ONLY"
                    catch_prov = "SOURCE_REPORTED_PARTIAL_MONTH_CATCH"
                    trip_prov = "DERIVED_QUARTERLY_TRIPS"
                    reliability = "INCOMPLETE_PERIOD_UNRELIABLE"
                    scen_a_eligible = False
                    scen_b_eligible = False
                    scen_b2_target_eligible = False
                    scen_b2_lag_eligible = False
                    excl_reason = "Excluded from training targets: partial period (October only; missing November-December)."
                elif year == 2026 and q_name == 'Q1':
                    period_comp = "COMPLETE_CALENDAR_QUARTER"
                    catch_prov = "SOURCE_REPORTED_ZERO_TEAM_CONFIRMED_UNDER_DATA_DISCREPANCY"
                    trip_prov = "DERIVED_QUARTERLY_TRIPS"
                    reliability = "PROVISIONAL_ZERO_CATCH_DISCREPANCY"
                    scen_a_eligible = True
                    scen_b_eligible = False
                    scen_b2_target_eligible = False
                    scen_b2_lag_eligible = False
                    excl_reason = "Scenario B exclusion: unverified source-reported zero catch; excluded to test model sensitivity."
                else:
                    period_comp = "COMPLETE_CALENDAR_QUARTER"
                    catch_prov = "SOURCE_REPORTED_QUARTERLY_CATCH"
                    trip_prov = "DERIVED_QUARTERLY_TRIPS"
                    reliability = "PROVISIONAL_QUARTERLY_CPUE_UNVERIFIED_DENOMINATOR"
                    scen_a_eligible = True
                    scen_b_eligible = True
                    scen_b2_target_eligible = True
                    scen_b2_lag_eligible = True
                    excl_reason = None

                self.master_rows.append(MasterQuarterlyRow(
                    year=year,
                    quarter=q_name,
                    period_id=period_id,
                    time_index=time_idx,
                    catch_kg=q_catch,
                    derived_trips=q_trips,
                    allocation_pct=q_pct,
                    provisional_cpue=prov_cpue,
                    period_completeness=period_comp,
                    catch_provenance=catch_prov,
                    trip_provenance=trip_prov,
                    cpue_reliability=reliability,
                    scenario_a_target_eligible=scen_a_eligible,
                    scenario_b_target_eligible=scen_b_eligible,
                    exclusion_reason=excl_reason,
                    scenario_b2_target_eligible=scen_b2_target_eligible,
                    scenario_b2_lag_eligible=scen_b2_lag_eligible
                ))
                time_idx += 1

    @staticmethod
    def _parse_catch_int(val: Any) -> int:
        if val is None:
            return 0
        if isinstance(val, (int, float)):
            f_val = float(val)
            if 0 < f_val < 1000 and round(f_val, 3) != float(int(f_val)):
                return int(round(f_val * 1000.0))
            return int(round(f_val))
        s_val = str(val).strip().replace('.', '').replace(',', '')
        return int(s_val)

    @staticmethod
    def _parse_cpue(text: str) -> float:
        cleaned = text.lower().replace('kg/trip.', '').replace('kg/trip', '').strip()
        cleaned = cleaned.replace(',', '.')
        return float(cleaned)

    def export_processed_datasets(self) -> Dict[str, str]:
        """Export all 5 required processed CSV files to data/processed/task_4_3/."""
        os.makedirs(self.output_dir, exist_ok=True)
        paths: Dict[str, str] = {}

        # 1. quarterly_inclusion_exclusion_ledger.csv
        p_ledger = os.path.join(self.output_dir, "quarterly_inclusion_exclusion_ledger.csv")
        self._write_ledger(p_ledger)
        paths["ledger"] = p_ledger

        # 2. quarterly_data_quality_flags.csv
        p_flags = os.path.join(self.output_dir, "quarterly_data_quality_flags.csv")
        self._write_flags(p_flags)
        paths["flags"] = p_flags

        # 3. scenario_A_quarterly_cpue.csv
        p_scen_a = os.path.join(self.output_dir, "scenario_A_quarterly_cpue.csv")
        self._write_scenario_a(p_scen_a)
        paths["scenario_a"] = p_scen_a

        # 4. scenario_B_quarterly_cpue.csv
        p_scen_b = os.path.join(self.output_dir, "scenario_B_quarterly_cpue.csv")
        self._write_scenario_b(p_scen_b)
        paths["scenario_b"] = p_scen_b

        # 5. scenario_C_annual_cpue.csv
        p_scen_c = os.path.join(self.output_dir, "scenario_C_annual_cpue.csv")
        self._write_scenario_c(p_scen_c)
        paths["scenario_c"] = p_scen_c

        # 6. scenario_B2_quarterly_cpue.csv
        p_scen_b2 = os.path.join(self.output_dir, "scenario_B2_quarterly_cpue.csv")
        self._write_scenario_b2(p_scen_b2)
        paths["scenario_b2"] = p_scen_b2

        return paths

    def _write_ledger(self, file_path: str) -> None:
        fieldnames = [
            "time_index", "year", "quarter", "period_id", "catch_kg",
            "derived_trips", "period_completeness", "cpue_calculable",
            "provisional_cpue", "scenario_a_target_eligible",
            "scenario_b_target_eligible", "exclusion_reason"
        ]
        with open(file_path, 'w', newline='', encoding='utf-8') as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in self.master_rows:
                w.writerow({
                    "time_index": r.time_index,
                    "year": r.year,
                    "quarter": r.quarter,
                    "period_id": r.period_id,
                    "catch_kg": r.catch_kg,
                    "derived_trips": r.derived_trips,
                    "period_completeness": r.period_completeness,
                    "cpue_calculable": True,
                    "provisional_cpue": r.provisional_cpue,
                    "scenario_a_target_eligible": r.scenario_a_target_eligible,
                    "scenario_b_target_eligible": r.scenario_b_target_eligible,
                    "exclusion_reason": r.exclusion_reason or "None (eligible complete-quarter target)"
                })

    def _write_flags(self, file_path: str) -> None:
        fieldnames = [
            "period_id", "year", "quarter", "catch_provenance",
            "trip_provenance", "period_completeness", "cpue_reliability",
            "catch_reconciliation_gap_present", "synthetic_effort_warning"
        ]
        with open(file_path, 'w', newline='', encoding='utf-8') as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in self.master_rows:
                gap_present = r.year in (2025, 2026)
                w.writerow({
                    "period_id": r.period_id,
                    "year": r.year,
                    "quarter": r.quarter,
                    "catch_provenance": r.catch_provenance,
                    "trip_provenance": r.trip_provenance,
                    "period_completeness": r.period_completeness,
                    "cpue_reliability": r.cpue_reliability,
                    "catch_reconciliation_gap_present": gap_present,
                    "synthetic_effort_warning": "EFFORT_ALLOCATED_FIXED_PROPORTION_30_20_15_35"
                })

    def _write_scenario_a(self, file_path: str) -> None:
        fieldnames = [
            "time_index", "period_id", "year", "quarter", "catch_kg",
            "derived_trips", "provisional_cpue", "target_eligible",
            "period_completeness", "reliability_flag"
        ]
        with open(file_path, 'w', newline='', encoding='utf-8') as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in self.master_rows:
                w.writerow({
                    "time_index": r.time_index,
                    "period_id": r.period_id,
                    "year": r.year,
                    "quarter": r.quarter,
                    "catch_kg": r.catch_kg,
                    "derived_trips": r.derived_trips,
                    "provisional_cpue": r.provisional_cpue,
                    "target_eligible": r.scenario_a_target_eligible,
                    "period_completeness": r.period_completeness,
                    "reliability_flag": r.cpue_reliability
                })

    def _write_scenario_b(self, file_path: str) -> None:
        fieldnames = [
            "time_index", "period_id", "year", "quarter", "catch_kg",
            "derived_trips", "provisional_cpue", "target_eligible",
            "period_completeness", "reliability_flag", "exclusion_note"
        ]
        with open(file_path, 'w', newline='', encoding='utf-8') as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in self.master_rows:
                w.writerow({
                    "time_index": r.time_index,
                    "period_id": r.period_id,
                    "year": r.year,
                    "quarter": r.quarter,
                    "catch_kg": r.catch_kg,
                    "derived_trips": r.derived_trips,
                    "provisional_cpue": r.provisional_cpue,
                    "target_eligible": r.scenario_b_target_eligible,
                    "period_completeness": r.period_completeness,
                    "reliability_flag": r.cpue_reliability,
                    "exclusion_note": r.exclusion_reason or "Included"
                })

    def _write_scenario_b2(self, file_path: str) -> None:
        fieldnames = [
            "time_index", "period_id", "year", "quarter", "catch_kg",
            "derived_trips", "provisional_cpue", "target_eligible",
            "lag_origin_eligible", "period_completeness", "reliability_flag",
            "exclusion_note"
        ]
        with open(file_path, 'w', newline='', encoding='utf-8') as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in self.master_rows:
                if r.year == 2026 and r.quarter == 'Q1':
                    note = "Scenario B2 exclusion: zero excluded from both predictive targets and subsequent lag history without imputation or row deletion."
                elif r.year == 2026 and r.quarter == 'Q4':
                    note = "Partial period (October only)."
                else:
                    note = "Included"
                w.writerow({
                    "time_index": r.time_index,
                    "period_id": r.period_id,
                    "year": r.year,
                    "quarter": r.quarter,
                    "catch_kg": r.catch_kg,
                    "derived_trips": r.derived_trips,
                    "provisional_cpue": r.provisional_cpue,
                    "target_eligible": r.scenario_b2_target_eligible,
                    "lag_origin_eligible": r.scenario_b2_lag_eligible,
                    "period_completeness": r.period_completeness,
                    "reliability_flag": r.cpue_reliability,
                    "exclusion_note": note
                })

    def _write_scenario_c(self, file_path: str) -> None:
        fieldnames = [
            "year", "annual_catch_kg", "annual_trips", "recalculated_annual_cpue",
            "source_reported_cpue_text", "source_reported_cpue_numeric",
            "cpue_delta", "cpue_validation_status", "quarterly_sum_catch_kg",
            "catch_reconciliation_difference_kg", "catch_reconciliation_status",
            "temporal_completeness"
        ]
        with open(file_path, 'w', newline='', encoding='utf-8') as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in self.annual_rows:
                w.writerow(asdict(r))


if __name__ == "__main__":
    pipe = Task43PreprocessingPipeline()
    pipe.verify_and_load()
    outputs = pipe.export_processed_datasets()
    print("Successfully exported Task 4.3 processed datasets:")
    for k, v in outputs.items():
        print(f"  - {k}: {v}")
