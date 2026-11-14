# Task 5.6 - 06: Admin KPI Reconciliation

## 1. Issue Analysis
Prior implementation counted active runs using restrictive query scopes, causing completed historical runs to be miscounted or omitted when archived.

## 2. KPI Formulas
- **Dataset Tersedia**: Distinct active datasets with `readiness_status` in `['READY', 'READY_WITH_WARNINGS']`.
- **Total Pemodelan**: Count of all distinct successful forecast runs in states `['draft', 'review', 'approved', 'published', 'archived']`, excluding `failed` and `processing`.
- **Menunggu Review**: Completed runs with `review_status = 'pending'`.
- **Versi Dipublikasikan**: Distinct active published configurations in `forecast_publications`.
