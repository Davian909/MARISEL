"""Fishing gear analysis and top-three ranking module for MARISEL AI Engine.

Implements the corrected research interpretation:
- The three gear categories represent the TOP THREE fishing gear types selected
  based on cumulative catch production acquisition across the entire 2022-2026 period.
- They are decoupled from annual CPUE observations.
- Empty cells for 2025 and 2026 in the source spreadsheet are recognized as the termination
  of a three-item ranking summary, NOT missing annual observations.
"""

from __future__ import annotations

import os
import tempfile
from typing import Any, Dict, List, Optional
import pandas as pd

# Configure matplotlib headless backend
os.environ['MPLCONFIGDIR'] = os.path.join(tempfile.gettempdir(), 'marisel_mpl')
os.makedirs(os.environ['MPLCONFIGDIR'], exist_ok=True)

import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt


class FishingGearAnalyzer:
    """Manages cross-period top-three fishing gear ranking analytics and visualization."""

    # Confirmed Top-Three Fishing Gear Ranking across overall 2022-2026 research period
    TOP_THREE_GEAR = [
        {
            "rank": 1,
            "gear_name": "Pancing Bejoran",
            "source_metric_value": 1312,
            "metric_unit": "UNKNOWN_OR_UNVERIFIED",
            "ranking_period_start": 2022,
            "ranking_period_end": 2026,
            "selection_basis": "Top cumulative catch production acquisition over 2022-2026 research period",
            "source_reference": "Workbook Sheet1 Columns F & G (Row 3)"
        },
        {
            "rank": 2,
            "gear_name": "Jaring Insang Hanyut",
            "source_metric_value": 1192,
            "metric_unit": "UNKNOWN_OR_UNVERIFIED",
            "ranking_period_start": 2022,
            "ranking_period_end": 2026,
            "selection_basis": "Top cumulative catch production acquisition over 2022-2026 research period",
            "source_reference": "Workbook Sheet1 Columns F & G (Row 5)"
        },
        {
            "rank": 3,
            "gear_name": "Pancing Ulur",
            "source_metric_value": 672,
            "metric_unit": "UNKNOWN_OR_UNVERIFIED",
            "ranking_period_start": 2022,
            "ranking_period_end": 2026,
            "selection_basis": "Top cumulative catch production acquisition over 2022-2026 research period",
            "source_reference": "Workbook Sheet1 Columns F & G (Row 4)"
        }
    ]

    def __init__(self, gear_ranking_csv_path: Optional[str] = None):
        if gear_ranking_csv_path and os.path.exists(gear_ranking_csv_path):
            self.df = pd.read_csv(gear_ranking_csv_path)
        else:
            self.df = pd.DataFrame(self.TOP_THREE_GEAR)

    def get_ranking_table(self) -> pd.DataFrame:
        """Return the confirmed top-three ranking dataframe."""
        return self.df.sort_values('rank').copy()

    def generate_ranking_chart(self, output_dir: str) -> str:
        """Generate high-resolution ranking bar chart for the top three fishing gears."""
        os.makedirs(output_dir, exist_ok=True)
        chart_path = os.path.join(output_dir, "fishing_gear_ranking.png")

        df = self.get_ranking_table().sort_values('rank', ascending=False)
        gear_names = df['gear_name'].tolist()
        metric_values = df['source_metric_value'].tolist()
        ranks = df['rank'].tolist()

        fig, ax = plt.subplots(figsize=(8.5, 4.8), dpi=300)
        bars = ax.barh(gear_names, metric_values, color=['#0284c7', '#059669', '#d97706'], height=0.55, edgecolor='#334155', linewidth=1.1)

        ax.set_title("Top 3 Fishing Gear Types for Yellowstripe Scad (2022–2026)", fontsize=12, fontweight='bold', pad=12)
        ax.set_xlabel("Source Metric Value (Unit: Unverified / Under Investigation)", fontsize=10, labelpad=8)
        ax.set_ylabel("Selected Fishing Gear Category", fontsize=10, labelpad=8)
        ax.grid(axis='x', linestyle='--', alpha=0.5)

        for bar, rank, val in zip(bars, ranks, metric_values):
            w = bar.get_width()
            ax.text(w + 25, bar.get_y() + bar.get_height() / 2.0, f"Rank #{rank}: {val:,}",
                    ha='left', va='center', fontsize=9.5, fontweight='bold')

        ax.set_xlim(0, max(metric_values) * 1.22)

        disclaimer_text = (
            "Source: Consolidated research ranking across the entire 5-year study period (2022–2026).\n"
            "Methodological Note: These represent cross-period top gear types, NOT annual observations. "
            "Metric units (1312, 1192, 672) are preserved as source values."
        )
        plt.figtext(0.5, -0.06, disclaimer_text, wrap=True, horizontalalignment='center',
                    fontsize=8, style='italic', color='#475569')

        plt.tight_layout()
        plt.savefig(chart_path, bbox_inches='tight')
        plt.close(fig)
        return chart_path

    def generate_report(self, output_report_path: str, figures_relative_dir: str = "figures") -> str:
        """Generate markdown fishing gear analysis report reflecting corrected metadata."""
        os.makedirs(os.path.dirname(output_report_path), exist_ok=True)
        ranking_df = self.get_ranking_table()

        lines = [
            "# MARISEL SMART CATCH FORECAST",
            "## Task 2.1: Fishing Gear Selection & Ranking Analysis Report\n",
            "- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)",
            "- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)",
            "- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia",
            "- **Ranking Period:** 2022–2026 (Full 5-Year Research Scope)",
            "- **Date:** November 7, 2026 (Revised per Task 2.1 Research Clarification)\n",
            "---",
            "\n### 1. Corrected Fishing Gear Interpretation\n",
            "Following direct clarification from the research team in Task 2.1, the interpretation of the fishing gear data in the research workbook has been corrected:",
            "1. **Cross-Period Top-Three Ranking:** The three gear types listed in `semua tahun.xlsx` represent the **top three fishing gear categories** selected based on overall catch production acquisition across the entire 2022–2026 research period.",
            "2. **Decoupling from Annual Observations:** They are **NOT** annual dominant gear records. The row alignment in Sheet1 (where Pancing Bejoran was beside 2022, Pancing Ulur beside 2023, and Jaring Insang Hanyut beside 2024) was purely a layout artifact of the summary table.",
            "3. **Non-Missing Status for 2025 and 2026:** Rows 6 and 7 (2025 and 2026) have blank gear cells because the ranking consists of exactly three items (Rank 1, Rank 2, Rank 3). They must **NOT** be reported as missing annual observations.\n",
            "\n### 2. Confirmed Top-Three Ranking Matrix\n",
            "| Rank | Fishing Gear Name | Source Metric Value | Unit Status | Evaluation Scope | Selection Basis |",
            "| :---: | :---: | :---: | :---: | :---: | :--- |"
        ]

        for _, r in ranking_df.iterrows():
            lines.append(
                f"| **#{r['rank']}** | **{r['gear_name']}** | {int(r['source_metric_value']):,} | "
                f"`{r['metric_unit']}` | {r['ranking_period_start']}–{r['ranking_period_end']} | {r['selection_basis']} |"
            )

        lines.extend([
            "\n---",
            "\n### 3. Metric Value Integrity & Unit Status\n",
            "- **Rank 1 — Pancing Bejoran (1,312):** Pole-and-line variant with bamboo rod.",
            "- **Rank 2 — Jaring Insang Hanyut (1,192):** Drift gillnet.",
            "- **Rank 3 — Pancing Ulur (672):** Handline.",
            "- **Preservation of Raw Values:** The source values (`1312`, `1192`, `672`) are preserved without arbitrary scaling or modification. Their unit (active boats, registered gear sets, or total trips over the period) remains unverified and is documented as `UNKNOWN_OR_UNVERIFIED` until formally confirmed by source ledgers.\n",
            "\n---",
            "\n### 4. Ranking Visualization\n",
            f"![Top Three Fishing Gear Ranking]({figures_relative_dir}/fishing_gear_ranking.png)\n",
            "\n---",
            "\n### 5. Methodological & Machine Learning Implications\n",
            "1. **Decoupled from Time Series:** Fishing gear is not an annual feature variable for time-series forecasting ($X_t$). It represents categorical fleet profile metadata for the fishery.",
            "2. **Effort Standardization Confirmation:** Because annual trips in Column D encompass all fleet operations, CPUE represents nominal aggregate catch per trip rather than gear-standardized effort.",
            "3. **Absence of Secondary Categories:** Secondary categories mentioned in preliminary discussions (*Jaring liongbung*, *666*, *607*) do not exist in the source workbook and remain excluded from official MARISEL datasets."
        ])

        with open(output_report_path, 'w', encoding='utf-8') as f:
            f.write("\n".join(lines))

        return output_report_path
