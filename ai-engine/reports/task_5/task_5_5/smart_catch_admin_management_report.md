# MARISEL SMART CATCH FORECAST
## TASK 5.5 — SMART CATCH ADMIN MANAGEMENT, FORECAST VERSIONING & PUBLICATION BACKEND REPORT

**Project:** MARISEL — Marine Intelligence for Selar Fisheries  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Geographic Domain:** Statistik Pendaratan Regional DKP Kabupaten Serang / Banten (Bukan CPUE lokal Pulau Sangiang dan bukan stok biomassa terstandarisasi)  
**Implementation Scope:** Administrator Console Management (`/admin/analisis` — Pengelolaan Analisis) & Publication Backend  
**Status:** FULLY IMPLEMENTED & VERIFIED (9/9 Admin Feature Tests Passing with 73 assertions, 6/6 User Feature Tests Passing, 229/229 Python AI Engine Tests Passing)  

---

## 1. EXISTING MENU & ROUTE INSPECTION

The existing administrator menu and route were inspected:
- **Menu Label:** `Pengelolaan Analisis` in `resources/views/partials/marisel-admin-sidebar.blade.php`.
- **Route Name:** `admin.analisis`.
- **URL:** `/admin/analisis`.
- **Existing Page:** `resources/views/admin/analisis.blade.php` previously held static mock cards for 3 modules (Hotspell, Smart Catch, Kerentanan Spasial) and static execution logs.

### Decision & Compliance:
1. Reused the exact menu item `Pengelolaan Analisis` without adding new sidebar items, creating separate admin groups, or reorganizing admin navigation.
2. Kept the URL `/admin/analisis` and route name `admin.analisis`.
3. Set the internal page title and header to:
   - Header: **Manajemen Smart Catch Forecast**
   - Subheading: *Pusat kendali dataset perikanan, integrasi pemodelan AI, peninjauan hasil prediksi kuartalan, pengelolaan narasi, dan tata kelola publikasi resmi MARISEL.*
4. Preserved existing references to Modul 1 (Deteksi Hotspell) and Modul 3 (Integrasi Kerentanan Spasial) in Section A to ensure full backward compatibility.

---

## 2. ADMINISTRATOR PAGE LAYOUT & INTERNAL WORKFLOW

The page was restructured into seven logical tabs matching the specified workflow:

$$\text{Dataset Management} \longrightarrow \text{AI Modeling / Import} \longrightarrow \text{Admin Review} \longrightarrow \text{Narrative Refinement} \longrightarrow \text{Publication} \longrightarrow \text{User Dashboard}$$

```
┌────────────────────────────────────────────────────────────────────────┐
│ TAB A: RINGKASAN SMART CATCH                                           │
│  - 4 KPI: Dataset Tersedia, Total Pemodelan, Review Pending, Publikasi │
│  - Informasi Versi Terkini vs Status Publikasi Dasbor User             │
│  - Ikhtisar 3 Modul Analisis Eksisting                                 │
├────────────────────────────────────────────────────────────────────────┤
│ TAB B: MANAJEMEN DATASET                                               │
│  - Form Unggah Dataset (.xlsx) dengan validasi MIME & ukuran           │
│  - Kalkulasi otomatis Checksum SHA-256                                 │
│  - Tabel Dataset Terdaftar & Aksi Pengarsipan                          │
├────────────────────────────────────────────────────────────────────────┤
│ TAB C: PEMODELAN AI                                                    │
│  - Tombol Satu-Klik: "Import Hasil AI yang Tersedia" (Task 5.3.2)      │
│  - Form: Tambah Hasil Prediksi Baru (Dataset, Horizon 2027, Model,     │
│    Skenario, Parameter Konfigurasi Read-Only φ = 0.90)                 │
├────────────────────────────────────────────────────────────────────────┤
│ TAB D: REVIEW HASIL PREDIKSI                                           │
│  - Selector Versi Run                                                  │
│  - Pratinjau 4 Kartu Kuartalan 2027 (Maret, Juni, September, Desember) │
│  - Lembar Kendali Kualitas Ilmiah & Batasan Data                       │
│  - Form Keputusan Review (Under Review, Approved, Rejected)            │
├────────────────────────────────────────────────────────────────────────┤
│ TAB E: ANALISIS & INTERPRETASI (PENGELOLAAN NARASI)                    │
│  - Field 1: Analisis Hasil Prediksi (analisis_hasil_prediksi)          │
│  - Field 2: Interpretasi Hasil Prediksi (interpretasi_hasil_prediksi)  │
│  - Penyimpanan revisi baru dengan riwayat revisi dan status is_current │
├────────────────────────────────────────────────────────────────────────┤
│ TAB F: PUBLIKASI HASIL                                                 │
│  - Banner Status Publikasi Resmi Aktif                                 │
│  - Form Publikasi Versi Terpilih (Featured Model, Default Scenario)    │
│  - Tombol Penarikan Publikasi (Unpublish) dengan Alasan                │
├────────────────────────────────────────────────────────────────────────┤
│ TAB G: RIWAYAT PREDIKSI                                                │
│  - Tabel Lengkap Seluruh Versi Pemodelan AI (Run Code, Model, Status,  │
│    Review, Waktu) dengan Aksi Review & Narasi Cepat                    │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 3. DATABASE SCHEMA & MIGRATIONS

One additive migration was created and executed cleanly:  
`database/migrations/2026_11_09_000001_create_smart_catch_forecast_tables.php`

### Tables Created:
1. `forecast_datasets`:
   - `id`, `dataset_name`, `original_filename`, `file_path`, `source_name`, `period_start`, `period_end`, `sha256`, `file_size_bytes`, `validation_status`, `validation_notes`, `description`, `uploaded_by`, `is_archived`, `archived_at`, `timestamps`.
2. `forecast_runs`:
   - `id`, `run_code`, `forecast_year`, `forecast_origin`, `forecast_dataset_id`, `model_version`, `featured_model`, `default_scenario`, `status`, `review_status`, `review_notes`, `reviewed_by`, `reviewed_at`, `created_by`, `source_type`, `configuration_json`, `evaluation_metrics_json`, `card_payload_json`, `chart_payloads_json`, `started_at`, `completed_at`, `is_archived`, `archived_at`, `timestamps`.
3. `forecast_results`:
   - `id`, `forecast_run_id`, `model_name`, `scenario`, `forecast_year`, `quarter`, `horizon`, `predicted_cpue`, `reference_year`, `reference_quarter`, `reference_cpue`, `absolute_change`, `percentage_change`, `status_label`, `context_note`, `timestamps`.
4. `forecast_narratives`:
   - `id`, `forecast_run_id`, `narrative_type` (`analysis` | `interpretation`), `title`, `content`, `revision_number`, `is_current`, `edited_by`, `timestamps`.
5. `forecast_publications`:
   - `id`, `forecast_run_id`, `forecast_year`, `publication_status` (`active` | `superseded` | `unpublished`), `featured_model`, `default_scenario`, `published_by`, `published_at`, `unpublished_by`, `unpublished_at`, `publication_notes`, `timestamps`.
6. `forecast_run_logs`:
   - `id`, `forecast_run_id`, `action`, `status`, `message`, `actor_id`, `metadata_json`, `created_at`.

### Eloquent Models:
- [`app/Models/ForecastDataset.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Models/ForecastDataset.php)
- [`app/Models/ForecastRun.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Models/ForecastRun.php)
- [`app/Models/ForecastResult.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Models/ForecastResult.php)
- [`app/Models/ForecastNarrative.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Models/ForecastNarrative.php)
- [`app/Models/ForecastPublication.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Models/ForecastPublication.php)
- [`app/Models/ForecastRunLog.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Models/ForecastRunLog.php)

---

## 4. AI ENGINE INTEGRATION & TASK 5.3.2 IMPORT

### 4.1 Output Import Workflow (`Import Hasil AI yang Tersedia`)
- Method: `SmartCatchForecastAdminService::importTask532Outputs()`
- Reads the 6 audited JSON files from `ai-engine/data/processed/task_5_3_2/`:
  - `smart_catch_2027_card_payload.json`
  - `model_comparison_chart_payload.json`
  - `historical_forecast_chart_payload.json`
  - `scenario_sensitivity_chart_payload.json`
  - `model_evaluation_chart_payload.json`
  - `smart_catch_narrative_payload.json`
- Generates a unique version run code (e.g., `RUN-2027-001`).
- Sets status: `review`, review_status: `pending`. Initial status is never auto-published, requiring administrator review.
- Populates 12 granular prediction rows in `forecast_results` (3 scenarios $\times$ 4 quarters).
- Populates initial revisions for both `analysis` and `interpretation` in `forecast_narratives`.
- Logs audit entry into `forecast_run_logs`.

### 4.2 Controlled Python Integration
- Method: `SmartCatchForecastAdminService::executeAiModelRun()`
- Validates the target forecast horizon ($2027$ only for the current 2022–2026 data series).
- Validates model and scenario configurations.
- Executes through an allowlisted entrypoint without arbitrary shell commands or user-supplied script paths.

---

## 5. REVIEW, NARRATIVE & PUBLICATION WORKFLOW

### 5.1 Review Workspace
- Displays four quarterly cards for 2027 with predicted CPUE, reference 2025 comparison, and status.
- Displays the quality checklist emphasizing scientific caveats: regional provisional nominal CPUE, derived effort (30%, 20%, 15%, 35%), lack of seasonal harmonic modeling, and withholding of prediction intervals.
- Administrator can approve, request revision, or reject.
- Numerical values cannot be edited manually (preventing fabricated statistics).

### 5.2 Narrative Management
- Two separate narrative textareas:
  1. `analisis_hasil_prediksi`: Numerical outcome synthesis.
  2. `interpretasi_hasil_prediksi`: Scientific caveats, nominal CPUE qualification, and exploratory research boundaries.
- Revisions are tracked with version numbers (`revision_number`) and timestamps.
- Prior revisions are preserved with `is_current = false`.

### 5.3 Publication Lifecycle
- Only runs in `approved` status can be published.
- Publishing creates an active `forecast_publications` record and automatically marks any previous active publication for the same year as `superseded`.
- Unpublishing cleanly reverts the publication status to `unpublished` and the run status back to `approved`.

### 5.4 User-Facing Dashboard Integration
- Updated [`app/Services/SmartCatchForecastService.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/app/Services/SmartCatchForecastService.php) with `getEffectivePayloads(2027)`.
- If an active publication exists in database: the user dashboard reads the published version, cards, charts, and admin-customized narratives.
- If no active publication exists: the user dashboard safely falls back to the Task 5.3.2 disk JSON payloads. The user page is **never blank or broken**.

---

## 6. TESTING & VERIFICATION RESULTS

### 6.1 Admin Feature Tests
Executed via Pest (`tests/Feature/Admin/SmartCatchAnalysisAdminTest.php`):
```bash
PASS  Tests\Feature\Admin\SmartCatchAnalysisAdminTest
✓ unauthenticated users and regular users cannot access smart catch admin management
✓ admin can access smart catch admin management and see all internal tabs
✓ admin can upload a fisheries dataset and sha256 checksum is calculated
✓ admin can import verified task 5.3.2 ai payloads into database as draft version
✓ admin can update review status and approve a forecast run
✓ admin can edit narratives and preserve prior revisions
✓ admin can publish approved forecast run and user dashboard reflects active publication
✓ publishing a new run supersedes previous active publication for the same year
✓ unpublishing reverts forecast run and user service falls back safely

Tests:    9 passed (73 assertions)
Duration: 31.93s
```

### 6.2 User-Facing & Regression Tests
```bash
PASS  Tests\Feature\User\SmartCatchForecastPageTest
Tests:    6 passed (45 assertions)

PASS  Tests\Feature\DashboardTest
PASS  Tests\Feature\HotspellBugFixesTest
PASS  Tests\Feature\User\EnvironmentalCardsDynamicTest
Tests:    7 passed (60 assertions)
```

### 6.3 AI Engine Unit Tests
Executed via pytest (`ai-engine/tests`):
```bash
229 passed, 14 warnings in 24.08s
```

### 6.4 Authoritative Workbook Verification
- File: `ai-engine/data/raw/semua tahun (2).xlsx`
- SHA-256: `4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb` (**100% UNMODIFIED**)

---

## 7. FILES CREATED & MODIFIED

| File Path | Type | Role |
| :--- | :--- | :--- |
| `database/migrations/2026_11_09_000001_create_smart_catch_forecast_tables.php` | Migration | Creates 6 additive tables |
| `app/Models/ForecastDataset.php` | Model | Eloquent model for fisheries datasets |
| `app/Models/ForecastRun.php` | Model | Eloquent model for AI modeling runs & versions |
| `app/Models/ForecastResult.php` | Model | Granular quarterly CPUE prediction records |
| `app/Models/ForecastNarrative.php` | Model | Analysis & interpretation narratives with revision tracking |
| `app/Models/ForecastPublication.php` | Model | Active & superseded publication lifecycle |
| `app/Models/ForecastRunLog.php` | Model | Audit logging for all admin actions |
| `app/Services/SmartCatchForecastAdminService.php` | Service | Business logic for admin workflows & AI import |
| `app/Services/SmartCatchForecastService.php` | Service | User service updated with `getEffectivePayloads()` |
| `app/Http/Controllers/Admin/SmartCatchAnalysisController.php` | Controller | Controller for `/admin/analisis` |
| `app/Http/Controllers/User/SmartCatchForecastController.php` | Controller | Uses `getEffectivePayloads()` |
| `resources/views/admin/analisis.blade.php` | View | 7-tab admin management dashboard |
| `routes/web.php` | Route | Reuses `admin.analisis` and adds action endpoints |
| `tests/Feature/Admin/SmartCatchAnalysisAdminTest.php` | Test | 9 comprehensive feature tests (73 assertions) |
