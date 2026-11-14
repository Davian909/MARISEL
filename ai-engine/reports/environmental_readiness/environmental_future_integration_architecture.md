# Environmental Future Integration Architecture Report
# MARISEL Smart Catch Forecast — Task 3.1

**Report Generated:** 2026-11-07  
**Task:** Task 3.1 — Environmental Database Statistics Audit, Data Provenance & Integration Readiness  
**Prepared by:** Senior Software Architect, Laravel Specialist & Marine Database Engineer  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. ARCHITECTURAL MANDATE & SCOPE

This report designs the future backend architecture for integrating supplementary environmental statistics (Minimum, Maximum, Standard Deviation) alongside the existing Mean values, ensuring:
1. **Zero Disruption to Existing Frontend:** The user-facing Hotspell & Lingkungan page (`/hotspell`) MUST continue displaying exclusively **MEAN** statistics and existing map layouts without layout deformation.
2. **Data Model Collision Prevention:** Multiple statistics for the same parameter and year must coexist without overwriting each other.
3. **Strict Non-Destructive Policy:** In accordance with task rules, **NO migrations, code edits, or database modifications are executed during Task 3.1.** This document serves as the formal design blueprint for future tasks.

---

## 2. EXISTING SCHEMA CAPACITY ANALYSIS

A key finding from the Phase C database inspection is that the database was **already designed with multi-statistic capability**:

```sql
-- Existing definition in 2026_11_06_000002_create_environmental_annual_statistics_table.php:
Schema::create('environmental_annual_statistics', function (Blueprint $table) {
    $table->id();
    $table->string('parameter', 50)->comment('spl, tss, chlorophyll_a');
    $table->unsignedSmallInteger('year')->comment('2022-2026');
    $table->string('statistic_type', 50)->default('mean')->comment('mean, median, etc.');
    $table->decimal('value', 18, 6);
    $table->string('unit', 50);
    $table->foreignId('source_dataset_id')->nullable()->constrained('environmental_datasets')->nullOnDelete();
    $table->text('notes')->nullable();
    $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('verified_at')->nullable();
    $table->timestamps();

    // COMPOSITE UNIQUE KEY ALREADY SUPPORTS MULTIPLE STATISTIC TYPES!
    $table->unique(['parameter', 'year', 'statistic_type'], 'env_stats_param_year_type_unique');
    $table->index(['parameter', 'year']);
});
```

Because the composite unique index is on `['parameter', 'year', 'statistic_type']`, inserting a row with `statistic_type = 'min'` or `'max'` or `'std_dev'` **will NOT collide with or overwrite** the existing `statistic_type = 'mean'` row!

---

## 3. PROPOSED DATA TAXONOMY FOR `statistic_type`

To standardize database storage across Python AI Engine and Laravel PHP, the following standard string enumeration is recommended:

| Standard Key | Display Name (ID) | Description | Priority |
|---|---|---|---|
| `mean` | Rata-Rata Tahunan | Baseline official average (Active in UI) | **Tier 1 (Current)** |
| `min` | Nilai Minimum | Spatial/temporal lowest bound | Tier 2 (Supplementary) |
| `max` | Nilai Maksimum | Spatial/temporal highest bound | Tier 2 (Supplementary) |
| `std_dev` | Standar Deviasi | Spatial/temporal dispersion measure | Tier 2 (Supplementary) |

---

## 4. FUTURE BACKEND IMPLEMENTATION BLUEPRINT

When the project owner authorizes the integration of supplementary research statistics in a future task, the integration should follow this 3-tier architecture:

```mermaid
flowchart TD
    subgraph Data_Storage["1. MariaDB Relational Storage"]
        DBMean["Record: [spl, 2024, 'mean', 29.20]"]
        DBMin["Record: [spl, 2024, 'min', 27.80]"]
        DBMax["Record: [spl, 2024, 'max', 30.60]"]
        DBStd["Record: [spl, 2024, 'std_dev', 0.65]"]
    end

    subgraph Service_Layer["2. Laravel Business Logic & Query Layer"]
        OfficialScope["scopeOfficial() -> where('statistic_type', 'mean')"]
        AllStatsScope["scopeForParameterYear(param, year) -> get all 4 types"]
        SummaryService["EnvironmentalDatasetSummaryService"]
        ChartService["EnvironmentalAnnualStatisticsService"]
    end

    subgraph Presentation_Layer["3. Consuming Interfaces"]
        HotspellUI["User Hotspell Page (/hotspell)<br/>STRICTLY MEAN ONLY"]
        AdminUI["Admin Dataset Management (/admin/dataset)<br/>View & Edit All 4 Statistics"]
        AIEngine["Python AI Engine (Smart Catch)<br/>Consumes Mean, Min, Max, StdDev as ML Features"]
    end

    DBMean --> OfficialScope
    DBMin --> AllStatsScope
    DBMax --> AllStatsScope
    DBStd --> AllStatsScope

    OfficialScope --> HotspellUI
    OfficialScope --> ChartService
    AllStatsScope --> AdminUI
    AllStatsScope --> AIEngine
```

### 4.1 Laravel Model Extensions (`App\Models\EnvironmentalAnnualStatistic`)
In the future implementation, helper scopes and constants will be added without breaking existing contracts:

```php
// Future Model Enhancements (Do not apply yet):
class EnvironmentalAnnualStatistic extends Model
{
    public const TYPE_MEAN    = 'mean';
    public const TYPE_MIN     = 'min';
    public const TYPE_MAX     = 'max';
    public const TYPE_STD_DEV = 'std_dev';

    public function scopeMin($query)
    {
        return $query->where('statistic_type', self::TYPE_MIN);
    }

    public function scopeMax($query)
    {
        return $query->where('statistic_type', self::TYPE_MAX);
    }

    public function scopeStdDev($query)
    {
        return $query->where('statistic_type', self::TYPE_STD_DEV);
    }
}
```

### 4.2 Protecting the Hotspell User Interface
In `app/Services/EnvironmentalAnnualStatisticsService.php`:
- The existing method `getChartData()` already executes:
  `->where('statistic_type', 'mean')`
- This filter **guarantees** that adding Min, Max, and StdDev to the database will NOT pollute or distort the line and bar charts rendered on the public Hotspell explorer.
- The public Hotspell interface will remain completely stable and unaffected.

### 4.3 Future Admin Dataset Form Enhancement
In the future task, the Admin Dataset form (`resources/views/admin/dataset.blade.php` and `StoreEnvironmentalDatasetRequest.php`) can be enhanced with an optional accordion or tab:
- *"Statistik Lanjutan (Opsional)"*:
  - Input: Minimum Value (`statistic_min`)
  - Input: Maximum Value (`statistic_max`)
  - Input: Standard Deviation (`statistic_std_dev`)
  - Dropdown: Metodologi Standar Deviasi (Spasial / Temporal)

---

## 5. AUDIT LOGGING & PROVENANCE TRACKING

Any insertion or update of supplementary statistics must trigger an automatic entry into `environmental_dataset_activity_logs`:
- `action`: `'statistic_supplementary_added'`
- `description`: Record creation of Min, Max, or StdDev with timestamp, user ID, and provenance reference.

---

## 6. STRICT BOUNDARY COMPLIANCE SUMMARY

- ✅ **No database modifications were made during this task.**
- ✅ **No frontend views or scripts were modified.**
- ✅ **The recommended architecture requires zero disruptive table schema changes**, as the composite index on `(parameter, year, statistic_type)` is already live in production.

---
*Report end. See `smart_catch_environmental_readiness.md` for AI forecasting readiness evaluation.*
