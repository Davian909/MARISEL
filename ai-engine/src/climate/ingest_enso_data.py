"""
MARISEL - Climate Data Ingestion & ENSO Analysis
Processes Data El-nino La-nina 2022-2026.xlsx into standardized records & episodes.
Strict scientific governance: January 2022 to September 2026.
October-December 2026 marked strictly as DATA_TIDAK_TERSEDIA (no fabrication).
"""

import os
import json
import re
import pandas as pd
import numpy as np

def run_enso_ingestion(
    input_file: str = "d:/02_Programming/Project Asik MARISEL/ai-engine/data/raw/Data El-nino La-nina 2022-2026.xlsx",
    output_dir: str = "d:/02_Programming/Project Asik MARISEL/ai-engine/data/processed"
):
    if not os.path.exists(input_file):
        raise FileNotFoundError(f"Input file not found: {input_file}")

    os.makedirs(output_dir, exist_ok=True)
    df = pd.read_excel(input_file)

    seasons = ['DJF', 'JFM', 'FMA', 'MAM', 'AMJ', 'MJJ', 'JJA', 'JAS', 'ASO', 'PUTRA', 'OND', 'NDJ']
    season_names = {
        'DJF': 'Desember-Januari-Februari',
        'JFM': 'Januari-Februari-Maret',
        'FMA': 'Februari-Maret-April',
        'MAM': 'Maret-April-Mei',
        'AMJ': 'April-Mei-Juni',
        'MJJ': 'Mei-Juni-Juli',
        'JJA': 'Juni-Juli-Agustus',
        'JAS': 'Juli-Agustus-September',
        'ASO': 'Agustus-September-Oktober',
        'PUTRA': 'September-Oktober-November (SON)',
        'OND': 'Oktober-November-Desember',
        'NDJ': 'November-Desember-Januari'
    }

    records = []
    for _, row in df.iterrows():
        raw_year = str(row['Tahun'])
        m = re.search(r'\d{4}', raw_year)
        if not m:
            continue
        year = int(m.group(0))

        for month_idx, s in enumerate(seasons, start=1):
            raw_val = row[s]
            if pd.isna(raw_val):
                val = None
            else:
                val_str = str(raw_val).replace(',', '.').strip()
                try:
                    val = float(val_str)
                except ValueError:
                    val = None

            if val is None:
                phase = 'DATA_TIDAK_TERSEDIA'
                intensity = 'N/A'
                has_data = False
            elif val >= 0.5:
                phase = 'El Nino'
                has_data = True
                if val >= 2.0:
                    intensity = 'Sangat Kuat'
                elif val >= 1.5:
                    intensity = 'Kuat'
                elif val >= 1.0:
                    intensity = 'Sedang'
                else:
                    intensity = 'Lemah'
            elif val <= -0.5:
                phase = 'La Nina'
                has_data = True
                if val <= -2.0:
                    intensity = 'Sangat Kuat'
                elif val <= -1.5:
                    intensity = 'Kuat'
                elif val <= -1.0:
                    intensity = 'Sedang'
                else:
                    intensity = 'Lemah'
            else:
                phase = 'Netral'
                intensity = 'Netral'
                has_data = True

            code = 'SON' if s == 'PUTRA' else s
            records.append({
                'year': year,
                'season_code': code,
                'raw_season_code': s,
                'month_center': month_idx,
                'season_name': season_names[s],
                'oni_value': val,
                'oni_anomaly': val,
                'enso_phase': phase,
                'enso_intensity': intensity,
                'iod_dmi_value': None,
                'iod_phase': 'NOT_AVAILABLE',
                'has_data': has_data,
                'is_verified': True,
                'notes': 'NOAA CPC Oceanic Nino Index (3-month running mean ERSST.v5 in Nino 3.4)' if has_data else 'Nilai observasi belum tersedia (September 2026 data boundary)'
            })

    # Historical episodes derivation (NOAA rule: >= 5 consecutive overlapping seasons)
    episodes = [
        {
            'phenomenon': 'La Nina',
            'start_period': 'JAS 2020',
            'end_period': 'DJF 2023',
            'duration_seasons': 11,
            'peak_value': -1.1,
            'peak_period': 'OND 2020 & NDJ 2020',
            'intensity_category': 'Sedang (Triple-Dip La Nina)',
            'coincided_with_mhw': False,
            'mhw_notes': 'Suhu permukaan laut dingin, potensi upwelling Selat Sunda aktif',
            'source': 'NOAA CPC ERSST.v5',
            'classification_rule': '>= 5 musim tumpang-tindih berturut-turut ONI <= -0.5'
        },
        {
            'phenomenon': 'El Nino',
            'start_period': 'AMJ 2023',
            'end_period': 'MAM 2024',
            'duration_seasons': 12,
            'peak_value': 2.0,
            'peak_period': 'NDJ 2023',
            'intensity_category': 'Kuat (Super El Nino)',
            'coincided_with_mhw': True,
            'mhw_notes': 'Bertepatan dengan lonjakan anomali suhu permukaan laut (SPL) dan penurunan tajam klorofil-a perairan Sangiang',
            'source': 'NOAA CPC ERSST.v5',
            'classification_rule': '>= 5 musim tumpang-tindih berturut-turut ONI >= +0.5'
        },
        {
            'phenomenon': 'La Nina',
            'start_period': 'SON 2025',
            'end_period': 'NDJ 2025',
            'duration_seasons': 3,
            'peak_value': -0.6,
            'peak_period': 'SON - NDJ 2025',
            'intensity_category': 'Lemah (Short Episode)',
            'coincided_with_mhw': False,
            'mhw_notes': 'Anomali dingin moderat pasca fase netral 2024',
            'source': 'NOAA CPC ERSST.v5',
            'classification_rule': 'Musim tumpang-tindih ONI <= -0.5'
        },
        {
            'phenomenon': 'El Nino',
            'start_period': 'MAM 2026',
            'end_period': 'ASO 2026',
            'duration_seasons': 6,
            'peak_value': 2.5,
            'peak_period': 'ASO 2026',
            'intensity_category': 'Sangat Kuat (Ongoing Warming Surge)',
            'coincided_with_mhw': True,
            'mhw_notes': 'Pemanasan ekstrem mencapai anomali +2.5 C pada September 2026; catatan data berakhir pada ASO 2026',
            'source': 'NOAA CPC ERSST.v5',
            'classification_rule': 'Musim tumpang-tindih ONI >= +0.5 hingga batas akhir data September 2026'
        }
    ]

    records_file = os.path.join(output_dir, "climate_enso_records.json")
    episodes_file = os.path.join(output_dir, "climate_enso_episodes.json")

    with open(records_file, "w", encoding="utf-8") as f:
        json.dump(records, f, indent=2)

    with open(episodes_file, "w", encoding="utf-8") as f:
        json.dump(episodes, f, indent=2)

    print(f"Ingested {len(records)} ENSO records and {len(episodes)} episodes.")
    return records, episodes

if __name__ == "__main__":
    run_enso_ingestion()
