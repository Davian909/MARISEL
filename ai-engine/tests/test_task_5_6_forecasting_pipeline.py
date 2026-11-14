"""
Task 5.6 — Python tests for DampedETSTrend and Pipeline
"""

import os
import sys
import tempfile
import pytest

SRC_DIR = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'src')
sys.path.insert(0, SRC_DIR)

from forecasting.task_5_6.damped_ets_trend import DampedETSTrend
from preprocessing.task_5_6.generalized_preprocessing import GeneralizedPreprocessingPipeline


def test_damped_ets_trend_fitting_and_forecast():
    series = [45.2, 50.1, 48.7, 52.3, 55.0, 53.1, 58.4, 60.2, 62.1, 64.5]
    model = DampedETSTrend()
    model.fit(series)
    params = model.get_params()
    assert 0 < params['alpha'] < 1
    assert 0 < params['beta'] <= params['alpha']
    assert 0 < params['phi'] <= 1

    forecasts = model.forecast(h=4)
    assert len(forecasts) == 4
    for f in forecasts:
        assert isinstance(f, float)
        assert f >= 0

    # Horizon > 5 returns sentinel
    long_forecasts = model.forecast(h=7)
    assert len(long_forecasts) == 7
    assert long_forecasts[5] == DampedETSTrend.HORIZON_SENTINEL
    assert long_forecasts[6] == DampedETSTrend.HORIZON_SENTINEL


def test_damped_ets_backtest():
    series = [45.2, 50.1, 48.7, 52.3, 55.0, 53.1, 58.4, 60.2, 62.1, 64.5]
    model = DampedETSTrend()
    res = model.expanding_window_backtest(series, min_train=8)
    assert 'folds' in res
    assert 'summary' in res
    assert res['summary']['n_folds'] == 2
    assert res['summary']['rmse'] is not None


def test_generalized_preprocessing(tmp_path):
    import csv
    csv_file = tmp_path / "raw.csv"
    with open(csv_file, "w", newline="", encoding="utf-8") as f:
        writer = csv.writer(f)
        writer.writerow(["Tahun", "Kuartal", "Tangkapan_KG", "Trip_Tangkap"])
        writer.writerow(["2020", "1", "1000", "10"])
        writer.writerow(["2020", "2", "1200", "12"])
        writer.writerow(["2020", "3", "0", "10"]) # zero catch
        writer.writerow(["2020", "4", "1500", "15"])

    mapping = {
        "Tahun": "year",
        "Kuartal": "quarter",
        "Tangkapan_KG": "catch_kg",
        "Trip_Tangkap": "effort_trips"
    }

    pipeline = GeneralizedPreprocessingPipeline(
        file_path=str(csv_file),
        output_dir=str(tmp_path / "out"),
        column_mapping=mapping
    )
    rep = pipeline.run()
    assert rep["total_canonical_rows"] == 4
    canonical_csv = tmp_path / "out" / "canonical_quarterly_cpue.csv"
    assert canonical_csv.exists()
