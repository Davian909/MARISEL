# Task 5.6 - 05: Backtesting Methodology

## 1. Expanding Window Chronological Backtest
- Strictly prevents lookahead bias (future leakage).
- Initial training size: 8 quarters.
- Window incrementally expands by 1 step, evaluating 1-step-ahead forecast error against realized provisional CPUE.
- Evaluation metrics: RMSE, MAE, MAPE (excluding zero-division anomalies).
