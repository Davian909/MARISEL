"""Forecasting feasibility auditor and formal status generator for MARISEL AI Engine.

Evaluates data readiness against rigorous machine learning, statistical time-series,
and fisheries science standards, producing both machine-readable JSON and human-readable Markdown.
Updated in Task 2.3 to reflect standard MAPE formulation (actual denominators: 611.01%)
and rename the non-standard metric to MEAN_ABSOLUTE_FORECAST_RELATIVE_DEVIATION (73.90%).
"""

from __future__ import annotations

import json
import os
from dataclasses import asdict, dataclass
from typing import Any, Dict, List, Optional


@dataclass
class FeasibilityEvaluationItem:
    """Represents the feasibility determination for a specific forecasting method or capability."""
    category: str
    status: str
    is_supported: bool
    is_blocked: bool
    statistical_degrees_of_freedom: Optional[int]
    sample_size_n: int
    data_frequency: str
    scientific_justification: str
    minimum_data_requirements_for_readiness: str


class ForecastingFeasibilityAuditor:
    """Audits data readiness and produces formal feasibility reports."""

    def __init__(self, sample_size: int = 5, has_quarterly_data: bool = False):
        self.sample_size = sample_size
        self.has_quarterly_data = has_quarterly_data

    def evaluate_all(self) -> List[FeasibilityEvaluationItem]:
        """Perform comprehensive readiness assessment across all modeling paradigms."""
        items: List[FeasibilityEvaluationItem] = [
            FeasibilityEvaluationItem(
                category="Historical Annual CPUE Analysis",
                status="FEASIBLE",
                is_supported=True,
                is_blocked=False,
                statistical_degrees_of_freedom=3,
                sample_size_n=4,  # Complete years 2022-2025; 2026 is partial
                data_frequency="Annual (2022-2025 complete, 2026 partial)",
                scientific_justification=(
                    "Historical trajectory profiling and year-to-year change tracking are mathematically sound "
                    "for complete calendar years 2022-2025. 2026 is evaluated separately as a partial-year record."
                ),
                minimum_data_requirements_for_readiness="Satisfied by current normalized 2022–2025 dataset with 2026 partial-year annotation."
            ),
            FeasibilityEvaluationItem(
                category="Guarded Naive Forecast Baseline",
                status="FEASIBLE_AS_BENCHMARK",
                is_supported=True,
                is_blocked=False,
                statistical_degrees_of_freedom=None,
                sample_size_n=3,  # N=3 comparable complete-year evaluation transitions
                data_frequency="Annual Baseline",
                scientific_justification=(
                    "The persistence heuristic (y_hat_(t+1) = y_t) requires zero parameter estimation. "
                    "Historical backtesting yields 3 comparable complete-year transitions (2023, 2024, 2025) "
                    "with MAE=13.40 kg/trip, RMSE=22.05 kg/trip, standard MAPE=611.01% (using actual values as denominators), "
                    "and MEAN_ABSOLUTE_FORECAST_RELATIVE_DEVIATION=73.90% (using forecast denominators). "
                    "Sample size N=3 is strictly insufficient to claim predictive reliability. "
                    "The 2026 partial-year transition is excluded from aggregate metrics. "
                    "Operational execution for full-year 2027 is STRICTLY BLOCKED because 2026 covers only Jan–Oct."
                ),
                minimum_data_requirements_for_readiness="Requires verified full 12-month calendar year data before unblocking operational forecasting."
            ),
            FeasibilityEvaluationItem(
                category="Reliable Annual CPUE Machine Learning Forecast",
                status="NOT_ESTABLISHED",
                is_supported=False,
                is_blocked=True,
                statistical_degrees_of_freedom=2,
                sample_size_n=self.sample_size,
                data_frequency="Annual",
                scientific_justification=(
                    "N=5 yields only 3 degrees of freedom for simple bivariate regressions and <=2 when "
                    "environmental covariates are added. An 80/20 train/test split leaves N_test=1, "
                    "rendering R^2, RMSE, and MAPE statistically degenerate and scientifically unpublishable."
                ),
                minimum_data_requirements_for_readiness=(
                    "Minimum N >= 15-20 annual observations, or high-frequency monthly/quarterly series "
                    "with standardized fishing effort across gear types."
                )
            ),
            FeasibilityEvaluationItem(
                category="SARIMAX Seasonal Time-Series Model",
                status="NOT_JUSTIFIED_BY_CURRENT_DATA",
                is_supported=False,
                is_blocked=True,
                statistical_degrees_of_freedom=None,
                sample_size_n=self.sample_size,
                data_frequency="Annual",
                scientific_justification=(
                    "Seasonal ARIMA requires multiple complete seasonal cycles (s=4 for quarterly data, "
                    "requiring N >= 16-24 observations). With annual data and N=5, seasonal parameters cannot "
                    "be identified, and Box-Jenkins ACF/PACF identification is mathematically impossible."
                ),
                minimum_data_requirements_for_readiness=(
                    "Minimum 36 to 48 consecutive months of catch, effort, and oceanographic data "
                    "to estimate non-seasonal and seasonal AR/MA polynomials."
                )
            ),
            FeasibilityEvaluationItem(
                category="Random Forest Regressor",
                status="NOT_JUSTIFIED_BY_CURRENT_DATA",
                is_supported=False,
                is_blocked=True,
                statistical_degrees_of_freedom=None,
                sample_size_n=self.sample_size,
                data_frequency="Annual",
                scientific_justification=(
                    "Decision tree ensembles cannot learn generalizable decision splits on tabular data "
                    "with N=5 (or N=4 after lag-1 feature construction). Trees will memorize individual rows, "
                    "exhibiting extreme overfitting and producing false 100% training accuracy."
                ),
                minimum_data_requirements_for_readiness=(
                    "Minimum N >= 50-100 tabular observations with multiple cross-validated training folds."
                )
            ),
            FeasibilityEvaluationItem(
                category="XGBoost Regressor",
                status="NOT_JUSTIFIED_BY_CURRENT_DATA",
                is_supported=False,
                is_blocked=True,
                statistical_degrees_of_freedom=None,
                sample_size_n=self.sample_size,
                data_frequency="Annual",
                scientific_justification=(
                    "Gradient-boosted decision trees optimize second-order loss gradients across iterative "
                    "validation splits. With N=4, gradient calculations are unstable and early stopping "
                    "cannot evaluate out-of-fold generalization."
                ),
                minimum_data_requirements_for_readiness=(
                    "Minimum N >= 50-100 tabular observations with independent validation sets."
                )
            ),
            FeasibilityEvaluationItem(
                category="Quarterly CPUE Forecast (Q1, Q2, Q3, Q4)",
                status="BLOCKED_DUE_TO_LACK_OF_QUARTERLY_DATA",
                is_supported=False,
                is_blocked=True,
                statistical_degrees_of_freedom=0,
                sample_size_n=0,
                data_frequency="None (Zero Quarterly Records)",
                scientific_justification=(
                    "There are zero empirical quarterly observations in the research dataset. "
                    "Dividing annual projections by 4 or applying synthetic quarterly weights violates "
                    "strict scientific integrity guidelines against data fabrication."
                ),
                minimum_data_requirements_for_readiness=(
                    "Collection of empirical quarterly landing receipts from Satu Data KKP, TPI Anyer, "
                    "or PPN Karangantu (minimum 12-16 quarters)."
                )
            )
        ]
        return items

    def export_reports(self, output_json_path: str, output_md_path: str) -> Dict[str, str]:
        """Export machine-readable JSON and human-readable Markdown reports."""
        os.makedirs(os.path.dirname(output_json_path), exist_ok=True)
        os.makedirs(os.path.dirname(output_md_path), exist_ok=True)

        items = self.evaluate_all()
        dict_items = [asdict(item) for item in items]

        # 1. JSON
        with open(output_json_path, 'w', encoding='utf-8') as f:
            json.dump({
                "project": "MARISEL Smart Catch Forecast",
                "audit_revision": "Task 2.3 (Final Forecast Evaluation Metric Correction)",
                "audit_timestamp": "2026-11-07T11:51:00Z",
                "sample_size_annual": self.sample_size,
                "has_quarterly_records": self.has_quarterly_data,
                "backtest_summary": {
                    "comparable_transitions_n": 3,
                    "comparable_years": [2023, 2024, 2025],
                    "mae_kg_trip": 13.40,
                    "rmse_kg_trip": 22.05,
                    "standard_mape_pct": 611.01,
                    "mean_absolute_forecast_relative_deviation_pct": 73.90,
                    "partial_year_2026_status": "EXCLUDED_FROM_AGGREGATES",
                    "partial_year_2026_error": 2.08,
                    "partial_year_2026_standard_ape_pct": 59.94,
                    "statistical_reliability": "UNRELIABLE_DUE_TO_SMALL_SAMPLE_SIZE",
                    "accuracy_warning": "DO_NOT_CONVERT_ERROR_INTO_MODEL_ACCURACY_PERCENTAGE"
                },
                "evaluations": dict_items
            }, f, indent=2)

        # 2. Markdown
        md_lines = [
            "# MARISEL SMART CATCH FORECAST",
            "## Task 2.3: Machine Learning & Forecasting Feasibility Status Report\n",
            "- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)",
            "- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)",
            "- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia",
            "- **Date:** November 7, 2026 (Revised per Task 2.3 Metric Definition Correction)",
            "- **Module:** AI Engine — Forecasting Readiness Audit\n",
            "---",
            "\n### 1. Executive Feasibility Matrix\n",
            "| Modeling Category | Status | Supported? | Blocked? | Sample Size ($N$) | Data Frequency | Feasibility Summary |",
            "| :--- | :---: | :---: | :---: | :---: | :---: | :--- |"
        ]

        for item in items:
            sup_badge = "YES" if item.is_supported else "NO"
            blk_badge = "BLOCKED" if item.is_blocked else "UNBLOCKED"
            md_lines.append(
                f"| **{item.category}** | `{item.status}` | {sup_badge} | `{blk_badge}` | "
                f"$N={item.sample_size_n}$ | {item.data_frequency} | {item.scientific_justification.split('.')[0]}. |"
            )

        md_lines.extend([
            "\n---",
            "\n### 2. Corrected Naive Baseline Backtesting Evaluation (Task 2.3 Revision)\n",
            "The rolling one-step backtesting evaluation separates comparable complete-year transitions from the 2026 partial year, with standard and relative percentage error formulations clearly delineated:\n",
            "#### Scope A: Comparable Complete-Year Backtesting ($N=3$)",
            "Includes only complete calendar-year transitions:",
            "- **2023 from 2022:** Forecast: $40.51 \\rightarrow$ Actual: $2.36$ kg/trip",
            "  - Absolute Error: $|2.36 - 40.51| = 38.15 \\text{ kg/trip}$",
            "  - Standard APE (Actual Denominator): $\\frac{38.15}{2.36} \\times 100\\% = \\mathbf{1616.53\\%}$",
            "  - Forecast-Relative Deviation (Forecast Denominator): $\\frac{38.15}{40.51} \\times 100\\% = 94.17\\%$",
            "- **2024 from 2023:** Forecast: $2.36 \\rightarrow$ Actual: $0.85$ kg/trip",
            "  - Absolute Error: $|0.85 - 2.36| = 1.51 \\text{ kg/trip}$",
            "  - Standard APE (Actual Denominator): $\\frac{1.51}{0.85} \\times 100\\% = \\mathbf{177.65\\%}$",
            "  - Forecast-Relative Deviation (Forecast Denominator): $\\frac{1.51}{2.36} \\times 100\\% = 63.98\\%$",
            "- **2025 from 2024:** Forecast: $0.85 \\rightarrow$ Actual: $1.39$ kg/trip",
            "  - Absolute Error: $|1.39 - 0.85| = 0.54 \\text{ kg/trip}$",
            "  - Standard APE (Actual Denominator): $\\frac{0.54}{1.39} \\times 100\\% = \\mathbf{38.85\\%}$",
            "  - Forecast-Relative Deviation (Forecast Denominator): $\\frac{0.54}{0.85} \\times 100\\% = 63.53\\%$",
            "\n**Aggregate Evaluation Metrics (Complete Years Only):**",
            "- **Mean Absolute Error (MAE):** **$13.40 \\text{ kg/trip}$**",
            "- **Root Mean Squared Error (RMSE):** **$22.05 \\text{ kg/trip}$**",
            "- **Standard MAPE (Actual Denominators):** **$611.01\\%$**",
            "  $$\\text{Standard MAPE} = \\frac{1616.53\\% + 177.65\\% + 38.85\\%}{3} = \\mathbf{611.01\\%}$$",
            "- **Mean Absolute Forecast-Relative Deviation (Forecast Denominators):** **$73.90\\%$**",
            "  $$\\text{MAFRD} = \\frac{94.17\\% + 63.98\\% + 63.53\\%}{3} = \\mathbf{73.90\\%}$$",
            "\n> [!CAUTION]",
            "> **Standard Metric Definition Warning:**",
            "> Standard MAPE requires actual observed values as denominators. Because the fishery suffered an abrupt biological/operational collapse in 2023 (CPUE collapsed from $40.51$ down to $2.36$), using the small actual value ($2.36$) in the denominator produces a $1616.53\\%$ error, resulting in a standard MAPE of **$611.01\\%$**.",
            "> The previous $73.90\\%$ metric used forecast values as denominators and is therefore cataloged as `MEAN_ABSOLUTE_FORECAST_RELATIVE_DEVIATION`.",
            "\n> [!WARNING]",
            "> **Anti-Accuracy Inversion Mandate:**",
            "> Three evaluation transitions ($N=3$) are strictly insufficient to claim statistically reliable predictive accuracy.",
            "> **Do NOT convert any error metric into a misleading model accuracy percentage** (e.g. attempting to subtract MAPE from $100\\%$).",
            "\n#### Scope B: Partial-Year Experimental Comparison (2026 from 2025)",
            "- **2026 from 2025:** Forecast from 2025 full-year: $1.39 \\rightarrow$ Actual (Jan–Oct cumulative): $3.47$ kg/trip",
            "  - Absolute Error: $2.08 \\text{ kg/trip}$",
            "  - Standard APE (Actual Denominator): $\\frac{2.08}{3.47} \\times 100\\% = 59.94\\%$",
            "- **Classification:** `PARTIAL_PERIOD_NOT_COMPARABLE_TO_FULL_YEAR`",
            "- **Rule:** Strictly excluded from full-year aggregate metrics (MAE, RMSE, MAPE) because a 10-month cumulative ratio cannot be statistically pooled with full 12-month annual periods.",
            "\n---",
            "\n### 3. Data Requirements for Machine Learning Upgrades\n",
            "To transition the MARISEL forecasting engine from a statistical baseline to true Machine Learning (SARIMAX / XGBoost), the research team must acquire:",
            "1. **Monthly Landing Series:** Minimum 36 consecutive months of yellowstripe scad landings from landing bases (PPN Karangantu, TPI Anyer).",
            "2. **Standardized Fishing Effort:** Effort recorded by specific gear type to calculate Fishing Power Effort (FPE) indices.",
            "3. **Synchronized Monthly Environmental Rasters:** Monthly composite SPL, Chlorophyll-a, and TSS layers for the Pulau Sangiang polygon."
        ])

        with open(output_md_path, 'w', encoding='utf-8') as f:
            f.write("\n".join(md_lines))

        return {"json": output_json_path, "md": output_md_path}
