"""Historical fisheries analysis and visualization engine for MARISEL AI Engine.

Revised in Task 2.1 to reflect:
- 2026 is strictly PARTIAL_YEAR_THROUGH_OCTOBER (January-October 2026).
- 2026 is excluded from full-year YoY comparisons.
- Visual charts visually distinguish complete-year records (2022-2025) from partial-year 2026.
"""

from __future__ import annotations

import os
import tempfile

# Configure matplotlib headless backend and writable cache directory before imports
os.environ['MPLCONFIGDIR'] = os.path.join(tempfile.gettempdir(), 'marisel_mpl')
os.makedirs(os.environ['MPLCONFIGDIR'], exist_ok=True)

import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
import numpy as np
import pandas as pd


class HistoricalFisheriesAnalyzer:
    """Performs historical time-series analytics and chart generation with partial-year guarding."""

    def __init__(self, normalized_csv_path: str):
        if not os.path.exists(normalized_csv_path):
            raise FileNotFoundError(f"Normalized dataset not found: {normalized_csv_path}")
        self.df = pd.read_csv(normalized_csv_path)

    def calculate_year_over_year_changes(self) -> pd.DataFrame:
        """Calculate YoY changes for complete years (2022-2025) and flag 2026 as non-comparable."""
        df = self.df.sort_values('year').copy()

        catch_diff = []
        catch_pct = []
        effort_diff = []
        effort_pct = []
        cpue_diff = []
        cpue_pct = []
        comparison_notes = []

        for i in range(len(df)):
            yr = int(df.iloc[i]['year'])
            if i == 0:
                catch_diff.append(None)
                catch_pct.append(None)
                effort_diff.append(None)
                effort_pct.append(None)
                cpue_diff.append(None)
                cpue_pct.append(None)
                comparison_notes.append("Base Year (Complete Calendar Year)")
            elif yr == 2026:
                # 2026 is partial year (Jan-Oct 10 months). Excluded from standard full-year YoY comparisons!
                raw_c_diff = df.iloc[i]['normalized_catch_kg'] - df.iloc[i - 1]['normalized_catch_kg']
                raw_e_diff = df.iloc[i]['effort_trips'] - df.iloc[i - 1]['effort_trips']
                raw_cpue_diff = df.iloc[i]['recalculated_cpue_round2'] - df.iloc[i - 1]['recalculated_cpue_round2']

                catch_diff.append(raw_c_diff)
                catch_pct.append(None)  # Percentage excluded to prevent misleading annual rate
                effort_diff.append(raw_e_diff)
                effort_pct.append(None)
                cpue_diff.append(raw_cpue_diff)
                cpue_pct.append(None)
                comparison_notes.append("NON_COMPARABLE: 10-Month Partial Year (Jan-Oct) vs 12-Month Full Year")
            else:
                # Complete years 2023, 2024, 2025
                c_diff = df.iloc[i]['normalized_catch_kg'] - df.iloc[i - 1]['normalized_catch_kg']
                c_pct = (c_diff / df.iloc[i - 1]['normalized_catch_kg']) * 100.0

                e_diff = df.iloc[i]['effort_trips'] - df.iloc[i - 1]['effort_trips']
                e_pct = (e_diff / df.iloc[i - 1]['effort_trips']) * 100.0

                cp_diff = df.iloc[i]['recalculated_cpue_round2'] - df.iloc[i - 1]['recalculated_cpue_round2']
                cp_pct = (cp_diff / df.iloc[i - 1]['recalculated_cpue_round2']) * 100.0

                catch_diff.append(c_diff)
                catch_pct.append(c_pct)
                effort_diff.append(e_diff)
                effort_pct.append(e_pct)
                cpue_diff.append(cp_diff)
                cpue_pct.append(cp_pct)
                comparison_notes.append("Complete Calendar Year YoY Comparison")

        df['catch_diff_kg'] = catch_diff
        df['catch_pct_change'] = catch_pct
        df['effort_diff_trips'] = effort_diff
        df['effort_pct_change'] = effort_pct
        df['cpue_diff_kg_trip'] = cpue_diff
        df['cpue_pct_change'] = cpue_pct
        df['comparison_validity'] = comparison_notes

        return df

    def generate_charts(self, output_dir: str) -> dict[str, str]:
        """Generate high-resolution PNG charts with required scientific disclaimers and partial-year distinctions."""
        os.makedirs(output_dir, exist_ok=True)
        df = self.df.sort_values('year')

        years = df['year'].values
        catch_kg = df['normalized_catch_kg'].values
        effort_trips = df['effort_trips'].values
        cpue_recalc = df['recalculated_cpue_round2'].values
        cpue_rep = df['reported_cpue'].values

        disclaimer_text = (
            "Source: Macro-regional KKP fisheries aggregate (Serang/Banten) — Not localized Pulau Sangiang specific\n"
            "Temporal Qualification: 2026 data covers January–October only (10 months); "
            "NOT annualized or directly comparable with complete 12-month periods."
        )

        chart_paths = {}

        # Bar styling: 2022-2025 blue/green, 2026 amber/orange hatched
        colors_catch = ['#0284c7', '#0284c7', '#0284c7', '#0284c7', '#f59e0b']
        edgecolors_catch = ['#0369a1', '#0369a1', '#0369a1', '#0369a1', '#b45309']
        hatches = ['', '', '', '', '///']

        # 1. Catch Trend Chart
        fig, ax = plt.subplots(figsize=(9.2, 5.8), dpi=300)
        bars = ax.bar(years, catch_kg / 1000.0, color=colors_catch, width=0.55,
                      edgecolor=edgecolors_catch, linewidth=1.3, hatch=hatches)
        ax.set_title("Yellowstripe Scad Annual Catch Production (2022–2026)", fontsize=13, fontweight='bold', pad=12)
        ax.set_xlabel("Observation Period", fontsize=11, labelpad=8)
        ax.set_ylabel("Catch Production (Metric Tons)", fontsize=11, labelpad=8)
        ax.set_xticks(years)
        ax.set_xticklabels(['2022', '2023', '2024', '2025', '2026 (Jan–Oct)*'], fontweight='semibold')
        ax.grid(axis='y', linestyle='--', alpha=0.5)

        for i, (bar, val_kg) in enumerate(zip(bars, catch_kg)):
            yval = bar.get_height()
            label = f"{val_kg:,} kg\n({yval:.1f} t)"
            if i == 4:
                label += "\n[10-Mo. Partial]"
            ax.text(bar.get_x() + bar.get_width() / 2.0, yval + 5, label,
                    ha='center', va='bottom', fontsize=8.5, fontweight='bold')

        # Annotation pointing out partial year
        ax.annotate("Partial Year (10 Months)\nNot full-year annualized",
                    xy=(2026, catch_kg[-1] / 1000.0), xytext=(2025.2, 120),
                    arrowprops=dict(arrowstyle="->", color='#b45309', lw=1.5),
                    fontsize=8.5, fontweight='bold', color='#b45309',
                    bbox=dict(boxstyle="round,pad=0.3", fc="#fef3c7", ec="#f59e0b", lw=1))

        plt.figtext(0.5, -0.06, disclaimer_text, wrap=True, horizontalalignment='center',
                    fontsize=8, style='italic', color='#475569')

        catch_path = os.path.join(output_dir, "catch_trend.png")
        plt.tight_layout()
        plt.savefig(catch_path, bbox_inches='tight')
        plt.close(fig)
        chart_paths['catch_trend'] = catch_path

        # 2. Effort Trend Chart
        colors_effort = ['#059669', '#059669', '#059669', '#059669', '#f59e0b']
        edgecolors_effort = ['#047857', '#047857', '#047857', '#047857', '#b45309']

        fig, ax = plt.subplots(figsize=(9.2, 5.8), dpi=300)
        bars = ax.bar(years, effort_trips, color=colors_effort, width=0.55,
                      edgecolor=edgecolors_effort, linewidth=1.3, hatch=hatches)
        ax.set_title("Annual Capture Fisheries Effort (2022–2026)", fontsize=13, fontweight='bold', pad=12)
        ax.set_xlabel("Observation Period", fontsize=11, labelpad=8)
        ax.set_ylabel("Total Fishing Trips (Trips)", fontsize=11, labelpad=8)
        ax.set_xticks(years)
        ax.set_xticklabels(['2022', '2023', '2024', '2025', '2026 (Jan–Oct)*'], fontweight='semibold')
        ax.grid(axis='y', linestyle='--', alpha=0.5)

        for i, (bar, val) in enumerate(zip(bars, effort_trips)):
            yval = bar.get_height()
            label = f"{int(yval):,} trips"
            if i == 4:
                label += "\n[10-Mo. Partial]"
            ax.text(bar.get_x() + bar.get_width() / 2.0, yval + 100, label,
                    ha='center', va='bottom', fontsize=9, fontweight='bold')

        ax.annotate("Partial Year (Jan–Oct 2026)\n6,787 trips across 10 months",
                    xy=(2026, effort_trips[-1]), xytext=(2024.8, 7800),
                    arrowprops=dict(arrowstyle="->", color='#b45309', lw=1.5),
                    fontsize=8.5, fontweight='bold', color='#b45309',
                    bbox=dict(boxstyle="round,pad=0.3", fc="#fef3c7", ec="#f59e0b", lw=1))

        plt.figtext(0.5, -0.06, disclaimer_text, wrap=True, horizontalalignment='center',
                    fontsize=8, style='italic', color='#475569')

        effort_path = os.path.join(output_dir, "effort_trend.png")
        plt.tight_layout()
        plt.savefig(effort_path, bbox_inches='tight')
        plt.close(fig)
        chart_paths['effort_trend'] = effort_path

        # 3. CPUE Trend Chart (Distinct line/marker to avoid continuous full-year illusion)
        fig, ax = plt.subplots(figsize=(9.2, 5.8), dpi=300)

        # Plot complete years 2022-2025 with solid line
        ax.plot(years[:4], cpue_recalc[:4], marker='o', linewidth=2.5, markersize=8, color='#dc2626',
                label='Recalculated CPUE (Complete 12-Month Years)')
        ax.scatter(years[:4], cpue_rep[:4], color='#2563eb', s=60, zorder=5, label='Reported CPUE in Excel')

        # Connect 2025 to 2026 with a dashed line to indicate non-continuous/partial period
        ax.plot([2025, 2026], [cpue_recalc[3], cpue_recalc[4]], linestyle='--', linewidth=2.0, color='#d97706',
                label='Partial-Year Cumulative CPUE (Jan–Oct 2026)')
        # 2026 marker: diamond
        ax.scatter([2026], [cpue_recalc[4]], color='#d97706', marker='D', s=90, zorder=6)
        ax.scatter([2026], [cpue_rep[4]], color='#2563eb', s=60, zorder=5)

        ax.set_title("Annual CPUE Trajectory — Catch Per Unit Effort (2022–2026)", fontsize=13, fontweight='bold', pad=12)
        ax.set_xlabel("Observation Period", fontsize=11, labelpad=8)
        ax.set_ylabel("CPUE (kg / Fishing Trip)", fontsize=11, labelpad=8)
        ax.set_xticks(years)
        ax.set_xticklabels(['2022', '2023', '2024', '2025', '2026 (Jan–Oct)*'], fontweight='semibold')
        ax.grid(True, linestyle='--', alpha=0.5)
        ax.legend(loc='upper right', frameon=True, fontsize=8.5)

        for i, (yr, val_calc, val_rep) in enumerate(zip(years, cpue_recalc, cpue_rep)):
            if yr == 2026:
                label = f"3.47 kg/trip (Jan–Oct)*\n(Rep: {val_rep:.2f})"
                ax.annotate(label, (yr, val_calc), textcoords="offset points", xytext=(0, 12),
                            ha='center', fontsize=8.5, fontweight='bold', color='#b45309')
            else:
                ax.annotate(f"{val_calc:.2f} kg/trip", (yr, val_calc), textcoords="offset points", xytext=(0, 10),
                            ha='center', fontsize=9, fontweight='semibold')

        plt.figtext(0.5, -0.06, disclaimer_text, wrap=True, horizontalalignment='center',
                    fontsize=8, style='italic', color='#475569')

        cpue_path = os.path.join(output_dir, "cpue_trend.png")
        plt.tight_layout()
        plt.savefig(cpue_path, bbox_inches='tight')
        plt.close(fig)
        chart_paths['cpue_trend'] = cpue_path

        # 4. Synchronized Combined 3-Panel Dashboard
        fig, (ax1, ax2, ax3) = plt.subplots(3, 1, figsize=(10, 11.5), dpi=300, sharex=True)

        # Panel 1: Catch
        ax1.bar(years, catch_kg / 1000.0, color=colors_catch, width=0.5, edgecolor=edgecolors_catch, hatch=hatches)
        ax1.set_ylabel("Catch (t)", fontsize=10, fontweight='semibold')
        ax1.set_title("A. Catch Production (Metric Tons) — 2026 is Jan–Oct Partial Period", fontsize=11, fontweight='bold', loc='left')
        ax1.grid(axis='y', linestyle=':', alpha=0.6)
        for i, (yr, val) in enumerate(zip(years, catch_kg)):
            lbl = f"{val:,} kg"
            if i == 4:
                lbl += " [Part.]"
            ax1.text(yr, (val / 1000.0) + 5, lbl, ha='center', va='bottom', fontsize=8, fontweight='semibold')

        # Panel 2: Effort
        ax2.bar(years, effort_trips, color=colors_effort, width=0.5, edgecolor=edgecolors_effort, hatch=hatches)
        ax2.set_ylabel("Effort (trips)", fontsize=10, fontweight='semibold')
        ax2.set_title("B. Fishing Effort (Trips) — 2026 is Jan–Oct Partial Period", fontsize=11, fontweight='bold', loc='left')
        ax2.grid(axis='y', linestyle=':', alpha=0.6)
        for i, (yr, val) in enumerate(zip(years, effort_trips)):
            lbl = f"{val:,}"
            if i == 4:
                lbl += " [Part.]"
            ax2.text(yr, val + 150, lbl, ha='center', va='bottom', fontsize=8, fontweight='semibold')

        # Panel 3: CPUE
        ax3.plot(years[:4], cpue_recalc[:4], marker='s', color='#dc2626', linewidth=2.2, markersize=7)
        ax3.plot([2025, 2026], [cpue_recalc[3], cpue_recalc[4]], linestyle='--', color='#d97706', linewidth=2.0)
        ax3.scatter([2026], [cpue_recalc[4]], marker='D', color='#d97706', s=70)
        ax3.set_ylabel("CPUE (kg/trip)", fontsize=10, fontweight='semibold')
        ax3.set_title("C. Annual Catch Per Unit Effort (kg/trip) — 2026 is Cumulative 10-Mo. Ratio", fontsize=11, fontweight='bold', loc='left')
        ax3.set_xlabel("Observation Period", fontsize=11, labelpad=8)
        ax3.set_xticks(years)
        ax3.set_xticklabels(['2022', '2023', '2024', '2025', '2026 (Jan–Oct)*'], fontweight='semibold')
        ax3.grid(True, linestyle=':', alpha=0.6)
        for i, (yr, val) in enumerate(zip(years, cpue_recalc)):
            lbl = f"{val:.2f}"
            if i == 4:
                lbl += " (10m)*"
            ax3.annotate(lbl, (yr, val), textcoords="offset points", xytext=(0, 8),
                         ha='center', fontsize=8.5, fontweight='bold')

        plt.figtext(0.5, -0.04, disclaimer_text, wrap=True, horizontalalignment='center',
                    fontsize=8, style='italic', color='#475569')

        combined_path = os.path.join(output_dir, "combined_dashboard.png")
        plt.tight_layout()
        plt.savefig(combined_path, bbox_inches='tight')
        plt.close(fig)
        chart_paths['combined_dashboard'] = combined_path

        return chart_paths

    def generate_report(self, output_report_path: str, figures_relative_dir: str = "figures") -> str:
        """Generate revised markdown historical analysis report reflecting Task 2.1 clarifications."""
        os.makedirs(os.path.dirname(output_report_path), exist_ok=True)
        yoy_df = self.calculate_year_over_year_changes()

        lines = [
            "# MARISEL SMART CATCH FORECAST",
            "## Task 2.1: Revised Historical Fisheries & CPUE Trend Analysis Report\n",
            "- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)",
            "- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)",
            "- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia",
            "- **Date:** November 7, 2026 (Revised per Task 2.1 Clarifications)\n",
            "---",
            "\n### 1. Executive Summary & Revised Analytical Scope\n",
            "Historical capture fisheries metrics for yellowstripe scad were evaluated across 2022–2026. "
            "Following the research team's confirmation in Task 2.1, **calendar year 2026 is strictly classified as a partial-year observation covering January through October 2026 (10 months)**. "
            "Consequently, 2026 is excluded from full-year Year-over-Year (YoY) percentage rate comparisons to avoid distorted conclusions.\n",
            "\n### 2. Year-to-Year Statistical Change Table (Excluding 2026 from Full-Year Rates)\n",
            "| Period | Catch (kg) | YoY Catch Change | Catch % Change | Effort (Trips) | YoY Effort Change | Effort % Change | CPUE (kg/trip) | YoY CPUE Change | CPUE % Change | Period Completeness | Comparison Validity |",
            "| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |"
        ]

        for _, r in yoy_df.iterrows():
            yr = int(r['year'])
            period_label = f"**{yr}**" if yr != 2026 else "**2026 (Jan–Oct)***"
            c_kg = f"{int(r['normalized_catch_kg']):,}"

            if yr == 2026:
                c_diff = f"{int(r['catch_diff_kg']):+,}*"
                c_pct = "*N/A (Partial)*"
                eff = f"{int(r['effort_trips']):,}"
                eff_diff = f"{int(r['effort_diff_trips']):+,}*"
                eff_pct = "*N/A (Partial)*"
                cpue = f"{r['recalculated_cpue_round2']:.2f}*"
                cpue_diff = f"{r['cpue_diff_kg_trip']:+.2f}*"
                cpue_pct = "*N/A (Partial)*"
            elif yr == 2022:
                c_diff = "*Base*"
                c_pct = "*Base*"
                eff = f"{int(r['effort_trips']):,}"
                eff_diff = "*Base*"
                eff_pct = "*Base*"
                cpue = f"{r['recalculated_cpue_round2']:.2f}"
                cpue_diff = "*Base*"
                cpue_pct = "*Base*"
            else:
                c_diff = f"{int(r['catch_diff_kg']):+,}"
                c_pct = f"{r['catch_pct_change']:+.1f}%"
                eff = f"{int(r['effort_trips']):,}"
                eff_diff = f"{int(r['effort_diff_trips']):+,}"
                eff_pct = f"{r['effort_pct_change']:+.1f}%"
                cpue = f"{r['recalculated_cpue_round2']:.2f}"
                cpue_diff = f"{r['cpue_diff_kg_trip']:+.2f}"
                cpue_pct = f"{r['cpue_pct_change']:+.1f}%"

            lines.append(
                f"| {period_label} | {c_kg} | {c_diff} | {c_pct} | {eff} | {eff_diff} | {eff_pct} | "
                f"**{cpue}** | {cpue_diff} | {cpue_pct} | `{r['temporal_completeness']}` | `{r['comparison_validity']}` |"
            )

        lines.extend([
            "\n---",
            "\n### 3. Historical Trajectory Findings\n",
            "1. **Complete-Year Trend (2022–2025):**",
            "   - **2022 Peak:** Catch reached 356,941 kg with 8,812 trips (CPUE = 40.51 kg/trip).",
            "   - **2023 Contraction:** Catch plummeted by **-96.2%** to 13,456 kg (CPUE = 2.36 kg/trip).",
            "   - **2024 Trough:** Catch dropped to 3,701 kg (-72.5%) and CPUE reached its historic low of **0.85 kg/trip** (-64.0%).",
            "   - **2025 Stabilization:** Catch was 3,342 kg with 2,403 trips, lifting CPUE slightly to **1.39 kg/trip** (+63.5%).",
            "2. **The 2026 Partial-Year Observation (January–October):**",
            "   - 2026 figures represent cumulative 10-month performance: **23,583 kg catch across 6,787 trips**.",
            "   - The recalculated CPUE of **3.47 kg/trip** is the cumulative 10-month ratio ($\Delta = -0.01$ from the reported 3.48).",
            "   - **Strict Non-Annualization:** In accordance with Task 2.1 rules, 2026 data is NOT multiplied by 12/10 or artificially annualized. Because equivalent January–October records do not exist for 2022–2025, same-period historical YoY rates are not calculated.",
            "3. **Nominal CPUE Disclaimer:**",
            "   - Nominal CPUE is an unstandardized ratio. Changes in fuel prices, fleet targeting, and operational range heavily influence CPUE independently of biological stock abundance.\n",
            "\n---",
            "\n### 4. Visual Charts Generated\n",
            f"- **Combined Dashboard:** `![Combined Dashboard]({figures_relative_dir}/combined_dashboard.png)`",
            f"- **Annual Catch Trend:** `![Catch Trend]({figures_relative_dir}/catch_trend.png)`",
            f"- **Annual Effort Trend:** `![Effort Trend]({figures_relative_dir}/effort_trend.png)`",
            f"- **Annual CPUE Trend:** `![CPUE Trend]({figures_relative_dir}/cpue_trend.png)`\n",
            "\n---",
            "\n### 5. Methodological & Geographic Disclaimers\n",
            "- **Geographic Scope:** Macro-regional KKP capture fisheries aggregate (Kabupaten Serang / Banten Province). It does not represent localized extraction specifically bounded to Pulau Sangiang waters.",
            "- **2026 Temporal Qualification:** 2026 covers January–October only. It must not be used as an annual observation for 12-month projections."
        ])

        with open(output_report_path, 'w', encoding='utf-8') as f:
            f.write("\n".join(lines))

        return output_report_path
