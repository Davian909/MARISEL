"""CPUE validation and end-to-end normalization pipeline for MARISEL AI Engine.

Coordinates raw Excel extraction, catch normalization, CPUE string parsing,
mathematical recalculation, delta tracking, and structured export.
Updated in Task 2.1 to reflect:
- 2026 temporal status: PARTIAL_YEAR_THROUGH_OCTOBER (Jan-Oct 2026).
- Fishing gear decoupling: Representation of top-three ranking across 2022-2026.
"""

from __future__ import annotations

import json
import os
import re
from dataclasses import asdict, dataclass
from typing import Any, Dict, List, Optional

import pandas as pd

from .catch_normalization import CatchNormalizer, CatchNormalizationResult
from .excel_loader import RawExcelLoader, RawFisheriesRecord


@dataclass
class TopThreeGearRankingItem:
    """Represents one rank item in the cross-period Top Three Fishing Gear Ranking (2022-2026)."""
    rank: int
    gear_name: str
    source_metric_value: int
    metric_unit: str
    ranking_period_start: int
    ranking_period_end: int
    selection_basis: str
    source_reference: str


@dataclass
class NormalizedFisheriesRecord:
    """Fully normalized and audited fisheries record for an annual observation."""
    year: int
    raw_catch: Any
    normalized_catch_kg: int
    effort_trips: int
    raw_cpue_text: str
    reported_cpue: float
    recalculated_cpue_exact: float
    recalculated_cpue_round2: float
    cpue_delta: float
    cpue_match_status: str
    temporal_completeness: str
    geographic_scope: str
    normalization_status: str
    audit_notes: str


class CPUEValidationPipeline:
    """End-to-end normalization and validation pipeline."""

    # Confirmed Top-Three Fishing Gear Ranking across overall 2022-2026 research period
    TOP_THREE_GEAR_DATA = [
        {
            "rank": 1,
            "gear_name": "Pancing Bejoran",
            "source_metric_value": 1312,
            "metric_unit": "UNKNOWN_OR_UNVERIFIED",
            "ranking_period_start": 2022,
            "ranking_period_end": 2026,
            "selection_basis": "Top fishing production / catch acquisition ranking over overall 2022-2026 research period",
            "source_reference": "Workbook Sheet1 Column F & G summary ranking (Row 3)"
        },
        {
            "rank": 2,
            "gear_name": "Jaring Insang Hanyut",
            "source_metric_value": 1192,
            "metric_unit": "UNKNOWN_OR_UNVERIFIED",
            "ranking_period_start": 2022,
            "ranking_period_end": 2026,
            "selection_basis": "Top fishing production / catch acquisition ranking over overall 2022-2026 research period",
            "source_reference": "Workbook Sheet1 Column F & G summary ranking (Row 5)"
        },
        {
            "rank": 3,
            "gear_name": "Pancing Ulur",
            "source_metric_value": 672,
            "metric_unit": "UNKNOWN_OR_UNVERIFIED",
            "ranking_period_start": 2022,
            "ranking_period_end": 2026,
            "selection_basis": "Top fishing production / catch acquisition ranking over overall 2022-2026 research period",
            "source_reference": "Workbook Sheet1 Column F & G summary ranking (Row 4)"
        }
    ]

    @staticmethod
    def parse_reported_cpue(raw_cpue_text: Any) -> float:
        """Parse raw text string into a float, handling commas, dots, and trailing units."""
        if raw_cpue_text is None:
            raise ValueError("CPUE text cannot be None.")
        text = str(raw_cpue_text).strip()
        m = re.search(r'(\d+[\.,]\d+|\d+)', text)
        if not m:
            raise ValueError(f"Could not parse numeric CPUE from string: {text}")
        num_str = m.group(1).replace(',', '.')
        return float(num_str)

    def get_top_three_gear_ranking(self) -> List[TopThreeGearRankingItem]:
        """Return structured top-three fishing gear ranking."""
        return [TopThreeGearRankingItem(**item) for item in self.TOP_THREE_GEAR_DATA]

    def process_workbook(self, excel_path: str) -> List[NormalizedFisheriesRecord]:
        """Execute complete normalization pipeline on raw Excel workbook."""
        loader = RawExcelLoader(excel_path)
        raw_records = loader.load_raw_records()

        processed_records: List[NormalizedFisheriesRecord] = []

        for rec in raw_records:
            year = int(rec.raw_year)
            effort = int(rec.raw_effort_trips)
            raw_cpue_str = str(rec.raw_cpue_text)
            reported_cpue = self.parse_reported_cpue(raw_cpue_str)

            # Apply catch normalization
            norm_catch = CatchNormalizer.normalize_record(
                year=year,
                raw_catch=rec.raw_catch,
                effort_trips=effort,
                reported_cpue_val=reported_cpue
            )

            # Recalculate CPUE
            exact_cpue = norm_catch.normalized_catch_kg / effort
            round2_cpue = round(exact_cpue, 2)
            delta = round(round2_cpue - reported_cpue, 4)

            # Determine CPUE match status
            if abs(delta) < 0.0001:
                match_status = "EXACT_MATCH"
            elif year == 2026 and abs(round2_cpue - 3.47) < 0.0001 and abs(reported_cpue - 3.48) < 0.0001:
                match_status = "DOCUMENTED_DISCREPANCY_2026_ROUNDING"
            else:
                match_status = f"DISCREPANCY_DELTA_{delta}"

            # Temporal completeness qualification (Task 2.1 Update)
            if year == 2026:
                temporal_comp = "PARTIAL_YEAR_THROUGH_OCTOBER"
            else:
                temporal_comp = "COMPLETE_CALENDAR_YEAR"

            # Geographic scope qualification
            geo_scope = "MACRO_REGIONAL_KKP_AGGREGATE"

            record = NormalizedFisheriesRecord(
                year=year,
                raw_catch=rec.raw_catch,
                normalized_catch_kg=norm_catch.normalized_catch_kg,
                effort_trips=effort,
                raw_cpue_text=raw_cpue_str,
                reported_cpue=reported_cpue,
                recalculated_cpue_exact=round(exact_cpue, 6),
                recalculated_cpue_round2=round2_cpue,
                cpue_delta=delta,
                cpue_match_status=match_status,
                temporal_completeness=temporal_comp,
                geographic_scope=geo_scope,
                normalization_status=norm_catch.status,
                audit_notes=norm_catch.audit_notes
            )
            processed_records.append(record)

        return processed_records

    def export_processed_datasets(
        self,
        records: List[NormalizedFisheriesRecord],
        output_dir: str
    ) -> Dict[str, str]:
        """Export normalized annual records and top-three gear ranking to CSV and JSON formats."""
        os.makedirs(output_dir, exist_ok=True)

        # 1. Annual Catch, Effort, CPUE Dataset
        csv_path = os.path.join(output_dir, "annual_catch_effort_cpue_normalized.csv")
        json_path = os.path.join(output_dir, "annual_catch_effort_cpue_normalized.json")

        dicts = [asdict(r) for r in records]
        df = pd.DataFrame(dicts)
        df.to_csv(csv_path, index=False)

        with open(json_path, 'w', encoding='utf-8') as f:
            json.dump(dicts, f, indent=2)

        # 2. Separate Top-Three Fishing Gear Ranking Dataset (Task 2.1 Update)
        gear_csv_path = os.path.join(output_dir, "top_three_fishing_gear_ranking_2022_2026.csv")
        gear_json_path = os.path.join(output_dir, "top_three_fishing_gear_ranking_2022_2026.json")

        gear_items = self.get_top_three_gear_ranking()
        gear_dicts = [asdict(item) for item in gear_items]
        gear_df = pd.DataFrame(gear_dicts)
        gear_df.to_csv(gear_csv_path, index=False)

        with open(gear_json_path, 'w', encoding='utf-8') as f:
            json.dump(gear_dicts, f, indent=2)

        return {
            "annual_csv": csv_path,
            "annual_json": json_path,
            "gear_ranking_csv": gear_csv_path,
            "gear_ranking_json": gear_json_path
        }

    def generate_normalization_report(
        self,
        records: List[NormalizedFisheriesRecord],
        report_path: str
    ) -> str:
        """Generate comprehensive markdown normalization and validation report."""
        os.makedirs(os.path.dirname(report_path), exist_ok=True)

        lines = [
            "# MARISEL SMART CATCH FORECAST",
            "## Task 2 & 2.1: Data Preprocessing & CPUE Normalization Report\n",
            "- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)",
            "- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)",
            "- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia",
            "- **Source Workbook:** `ai-engine/data/raw/semua tahun.xlsx` (Preserved Unmodified)",
            "- **Pipeline:** `ai-engine/src/preprocessing/`",
            "- **Last Revision Date:** November 7, 2026 (Task 2.1 Updates Incorporated)\n",
            "---",
            "\n### 1. Preprocessing Summary\n",
            "A safe, non-destructive data preprocessing pipeline was developed and executed on `semua tahun.xlsx`. "
            "The original research file was read directly via standard library OpenXML XML parsers without third-party Excel dependencies. "
            "All raw cell representations are retained alongside explicitly audited normalized values.\n",
            "\n### 2. Normalized Annual Fisheries Dataset (Decoupled from Fishing Gear Ranking)\n",
            "| Year | Raw Catch | Normalized Catch (kg) | Trips | Raw CPUE Text | Reported CPUE | Recalculated CPUE | Delta | CPUE Status | Temporal Coverage Status |",
            "| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |"
        ]

        for r in records:
            lines.append(
                f"| **{r.year}** | `{r.raw_catch}` | {r.normalized_catch_kg:,} | {r.effort_trips:,} | "
                f"`{r.raw_cpue_text}` | {r.reported_cpue:.2f} | **{r.recalculated_cpue_round2:.2f}** | "
                f"{r.cpue_delta:+.2f} | `{r.cpue_match_status}` | `{r.temporal_completeness}` |"
            )

        lines.extend([
            "\n---",
            "\n### 3. Confirmed Top-Three Fishing Gear Ranking (2022–2026)\n",
            "As clarified by the research team in Task 2.1, the fishing gear categories listed in Sheet1 do NOT represent annual dominant gear. "
            "Instead, they represent the **top three fishing gears based on cumulative catch acquisition across the entire 2022–2026 research period**:\n",
            "| Rank | Fishing Gear | Source Metric Value | Unit | Period | Selection Basis |",
            "| :---: | :---: | :---: | :---: | :---: | :--- |",
            "| **1** | **Pancing Bejoran** | 1,312 | *Unverified* | 2022–2026 | Top cumulative catch production ranking |",
            "| **2** | **Jaring Insang Hanyut** | 1,192 | *Unverified* | 2022–2026 | Top cumulative catch production ranking |",
            "| **3** | **Pancing Ulur** | 672 | *Unverified* | 2022–2026 | Top cumulative catch production ranking |\n",
            "> [!IMPORTANT]",
            "> Fishing gear data has been decoupled from individual annual CPUE observations. "
            "> Empty gear cells for 2025 and 2026 in the Excel file are not missing annual records; they simply mark the end of the top-three list.",
            "\n---",
            "\n### 4. Rule-by-Rule Normalization Decisions\n",
            "#### Rule 1: Resolution of Indonesian Thousand-Separator Dot Bug (Years 2022, 2023, 2026)",
            "- Raw floats `356.94099999999997`, `13.456`, and `23.582999999999998` were scaled by 1,000 to recover the intended integers ($356,941$ kg, $13,456$ kg, and $23,583$ kg).",
            "- Confirmed by CPUE formula consistency ($356,941 / 8,812 = 40.51$ kg/trip; $13,456 / 5,711 = 2.36$ kg/trip).\n",
            "#### Rule 2: Native Integer Preservation (Years 2024, 2025)",
            "- Preserved as whole numbers without scaling ($3,701$ kg and $3,342$ kg).\n",
            "#### Rule 3: 2026 CPUE Rounding Discrepancy",
            "- Recalculated CPUE: $23,583 / 6,787 = 3.4747... \\approx 3.47$ kg/trip.",
            "- Reported text: `3.48 kg/trip`.",
            "- Both values preserved; delta $-0.01$ documented.\n",
            "#### Rule 4: 2026 Temporal Coverage Update (Task 2.1)",
            "- Classified as `PARTIAL_YEAR_THROUGH_OCTOBER` (January–October 2026).",
            "- Not annualized; excluded from standard full-year YoY comparisons.\n",
            "\n---",
            "\n### 5. Exported Processed Datasets\n",
            "- `ai-engine/data/processed/annual_catch_effort_cpue_normalized.csv`",
            "- `ai-engine/data/processed/annual_catch_effort_cpue_normalized.json`",
            "- `ai-engine/data/processed/top_three_fishing_gear_ranking_2022_2026.csv`",
            "- `ai-engine/data/processed/top_three_fishing_gear_ranking_2022_2026.json`"
        ])

        report_content = "\n".join(lines)
        with open(report_path, 'w', encoding='utf-8') as f:
            f.write(report_content)

        return report_path
