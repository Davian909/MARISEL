"""Unit test suite for Task 5.2.2: Cross-Task Data Provenance Reconciliation.

Verifies:
1. Authoritative workbook Sheet1 cell J7 is 938 kg (Q4 2026 catch).
2. Authoritative workbook Sheet1 cell C7 is 721 trips (Q1 2026 effort).
3. Processed dataset scenario_A row 20 has catch_kg = 938.
4. Processed dataset scenario_A row 17 has derived_trips = 721.
5. Q4 2026 catch provenance reconciliation CSV exists and confirms resolved 938 kg.
6. Q1 2026 effort provenance reconciliation CSV exists and confirms resolved 721 trips.
7. Cross-task data lineage ledger exists and contains 60 field rows (20 quarters x 3 fields).
8. Exact two-sided sign test p-value is 1.0000 on 6 vs 5 split.
9. Exact Wilcoxon signed-rank test statistic W is 30.0 and p-value is ~0.8311.
10. Versioned reference datasets exist in task_5_reconciliation_5_2_2.
11. Task 5.2.2 readiness JSON confirms all 11 required classifications.
12. Operational forecast for 2027 remains strictly blocked.
"""

from __future__ import annotations

import csv
import json
import os
import sys
import unittest
import xml.etree.ElementTree as ET
import zipfile

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, ".."))
DATA_RAW = os.path.join(AI_ENGINE_DIR, "data", "raw")
PROCESSED_43 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_4_3")
REPORTS_5 = os.path.join(AI_ENGINE_DIR, "reports", "task_5")
RECON_DIR = os.path.join(REPORTS_5, "reconciliation_5_2_2")
VERSIONED_DATA_DIR = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5_reconciliation_5_2_2")
WORKBOOK_PATH = os.path.join(DATA_RAW, "semua tahun (2).xlsx")


class TestTask522ProvenanceReconciliation(unittest.TestCase):
    """Test suite for Task 5.2.2 Data Provenance Reconciliation."""

    @classmethod
    def setUpClass(cls):
        cls.q4_csv = os.path.join(RECON_DIR, "q4_2026_catch_provenance_reconciliation.csv")
        cls.q1_csv = os.path.join(RECON_DIR, "q1_2026_effort_provenance_reconciliation.csv")
        cls.lineage_csv = os.path.join(RECON_DIR, "cross_task_data_lineage_ledger.csv")
        cls.readiness_json = os.path.join(RECON_DIR, "task_5_2_2_readiness.json")

    def test_01_authoritative_workbook_cell_j7_is_938(self):
        """1. Verify authoritative workbook Sheet1 cell J7 is 938 kg (Q4 2026 catch)."""
        with zipfile.ZipFile(WORKBOOK_PATH, "r") as z:
            strings = []
            if "xl/sharedStrings.xml" in z.namelist():
                tree = ET.fromstring(z.read("xl/sharedStrings.xml"))
                for si in tree.findall("{http://schemas.openxmlformats.org/spreadsheetml/2006/main}si"):
                    texts = [t.text or "" for t in si.iter("{http://schemas.openxmlformats.org/spreadsheetml/2006/main}t")]
                    strings.append("".join(texts))
            sheet_tree = ET.fromstring(z.read("xl/worksheets/sheet1.xml"))
            j7_val = None
            for c in sheet_tree.findall(".//{http://schemas.openxmlformats.org/spreadsheetml/2006/main}c"):
                if c.attrib.get("r") == "J7":
                    t = c.attrib.get("t")
                    v = c.find("{http://schemas.openxmlformats.org/spreadsheetml/2006/main}v")
                    j7_val = v.text if v is not None else None
                    if t == "s" and j7_val is not None:
                        j7_val = strings[int(j7_val)]
                    break
        self.assertEqual(j7_val, "938")

    def test_02_authoritative_workbook_cell_c7_is_721(self):
        """2. Verify authoritative workbook Sheet1 cell C7 is 721 trips (Q1 2026 effort)."""
        with zipfile.ZipFile(WORKBOOK_PATH, "r") as z:
            strings = []
            if "xl/sharedStrings.xml" in z.namelist():
                tree = ET.fromstring(z.read("xl/sharedStrings.xml"))
                for si in tree.findall("{http://schemas.openxmlformats.org/spreadsheetml/2006/main}si"):
                    texts = [t.text or "" for t in si.iter("{http://schemas.openxmlformats.org/spreadsheetml/2006/main}t")]
                    strings.append("".join(texts))
            sheet_tree = ET.fromstring(z.read("xl/worksheets/sheet1.xml"))
            c7_val = None
            for c in sheet_tree.findall(".//{http://schemas.openxmlformats.org/spreadsheetml/2006/main}c"):
                if c.attrib.get("r") == "C7":
                    t = c.attrib.get("t")
                    v = c.find("{http://schemas.openxmlformats.org/spreadsheetml/2006/main}v")
                    c7_val = v.text if v is not None else None
                    if t == "s" and c7_val is not None:
                        c7_val = strings[int(c7_val)]
                    break
        self.assertEqual(c7_val, "721")

    def test_03_processed_dataset_row_20_catch_is_938(self):
        """3. Verify processed dataset scenario_A row 20 has catch_kg = 938."""
        scen_a = os.path.join(PROCESSED_43, "scenario_A_quarterly_cpue.csv")
        with open(scen_a, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        r20 = [r for r in rows if r["period_id"] == "2026-Q4"][0]
        self.assertEqual(int(r20["catch_kg"]), 938)

    def test_04_processed_dataset_row_17_effort_is_721(self):
        """4. Verify processed dataset scenario_A row 17 has derived_trips = 721."""
        scen_a = os.path.join(PROCESSED_43, "scenario_A_quarterly_cpue.csv")
        with open(scen_a, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        r17 = [r for r in rows if r["period_id"] == "2026-Q1"][0]
        self.assertEqual(int(r17["derived_trips"]), 721)
        self.assertEqual(int(r17["catch_kg"]), 0)
        self.assertAlmostEqual(float(r17["provisional_cpue"]), 0.0, places=4)

    def test_05_reconciliation_q4_csv_exists_and_verified(self):
        """5. Verify Q4 2026 catch provenance reconciliation CSV exists and confirms resolved 938 kg."""
        self.assertTrue(os.path.exists(self.q4_csv))
        with open(self.q4_csv, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        resolved_row = [r for r in rows if "Resolved" in r["attribute"]][0]
        self.assertIn("938", resolved_row["value"])

    def test_06_reconciliation_q1_csv_exists_and_verified(self):
        """6. Verify Q1 2026 effort provenance reconciliation CSV exists and confirms resolved 721 trips."""
        self.assertTrue(os.path.exists(self.q1_csv))
        with open(self.q1_csv, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        resolved_row = [r for r in rows if "Resolved" in r["attribute"]][0]
        self.assertIn("721", resolved_row["value"])

    def test_07_cross_task_lineage_ledger_has_60_field_rows(self):
        """7. Verify cross-task data lineage ledger exists and contains 60 field rows (20 quarters x 3 fields)."""
        self.assertTrue(os.path.exists(self.lineage_csv))
        with open(self.lineage_csv, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        self.assertEqual(len(rows), 60)

    def test_08_exact_sign_test_p_value_is_1_0(self):
        """8. Verify exact two-sided sign test p-value is 1.0000 on 6 vs 5 split."""
        stat_report = os.path.join(RECON_DIR, "statistical_test_reconciliation.md")
        with open(stat_report, "r", encoding="utf-8") as f:
            text = f.read()
        self.assertIn("1.0000", text)
        self.assertIn("k = 6", text)

    def test_09_wilcoxon_signed_rank_w_is_30_and_p_is_0831(self):
        """9. Verify exact Wilcoxon signed-rank test statistic W is 30.0 and p-value is ~0.8311."""
        stat_report = os.path.join(RECON_DIR, "statistical_test_reconciliation.md")
        with open(stat_report, "r", encoding="utf-8") as f:
            text = f.read()
        self.assertIn("W = 30.0", text)
        self.assertIn("0.8311", text)

    def test_10_versioned_datasets_exist_in_reconciliation_dir(self):
        """10. Verify versioned reference datasets exist in task_5_reconciliation_5_2_2."""
        for s in ["scenario_A", "scenario_B", "scenario_B2"]:
            p = os.path.join(VERSIONED_DATA_DIR, f"{s}_quarterly_cpue_v522.csv")
            self.assertTrue(os.path.exists(p))

    def test_11_readiness_json_flags_match_spec(self):
        """11. Verify Task 5.2.2 readiness JSON confirms all 11 required classifications."""
        self.assertTrue(os.path.exists(self.readiness_json))
        with open(self.readiness_json, "r", encoding="utf-8") as f:
            data = json.load(f)
        rc = data["readiness_classifications"]
        self.assertTrue(rc["AUTHORITATIVE_SOURCE_TRACEABLE"])
        self.assertTrue(rc["Q4_2026_CATCH_DISCREPANCY_RESOLVED"])
        self.assertTrue(rc["Q1_2026_EFFORT_DISCREPANCY_RESOLVED"])
        self.assertTrue(rc["CROSS_TASK_DATA_LINEAGE_VERIFIED"])
        self.assertTrue(rc["STATISTICAL_TESTS_SEPARATELY_VERIFIED"])
        self.assertFalse(rc["HUBER_FORMULATION_APPROPRIATE"])
        self.assertTrue(rc["TASK_5_METRICS_REMAIN_VALID"])
        self.assertFalse(rc["TASK_5_REEVALUATION_REQUIRED"])
        self.assertFalse(rc["ROBUST_SUPERIOR_MODEL_ESTABLISHED"])
        self.assertFalse(rc["FIVE_STEP_FORECAST_EVIDENCE_SUFFICIENT"])
        self.assertTrue(rc["OPERATIONAL_FORECAST_NOT_VALIDATED"])

    def test_12_no_operational_2027_forecast_generated(self):
        """12. Verify operational forecast for 2027 remains strictly blocked."""
        for root, _, files in os.walk(AI_ENGINE_DIR):
            for file in files:
                self.assertNotIn("operational_2027_forecast", file.lower())


if __name__ == "__main__":
    unittest.main()
