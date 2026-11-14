<?php

namespace App\Services;

use App\Models\ForecastDataIssue;
use App\Models\ForecastDataset;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class SmartCatchDataQualityService
{
    protected string $pythonPath;
    protected string $aiEnginePath;

    public function __construct(
        ?string $pythonPath = null,
        ?string $aiEnginePath = null
    ) {
        $this->pythonPath = $pythonPath ?? 'C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python39\\python.exe';
        $this->aiEnginePath = $aiEnginePath ?? base_path('ai-engine');
    }

    /**
     * Execute Python data quality auditor on dataset file.
     */
    public function auditDataset(ForecastDataset $dataset, array $columnMapping = []): array
    {
        $filePath = Storage::disk('local')->path($dataset->file_path);
        if (! File::exists($filePath)) {
            $filePath = storage_path('app/' . $dataset->file_path);
        }
        if (! File::exists($filePath)) {
            $filePath = public_path($dataset->file_path);
        }
        if (! File::exists($filePath)) {
            $filePath = base_path($dataset->file_path);
        }

        $effectiveMapping = ! empty($columnMapping) ? $columnMapping : ($dataset->column_mapping_json ?? []);
        $mappingJson = json_encode($effectiveMapping);

        $script = <<<PYTHON
import sys, json, os
sys.path.insert(0, os.path.join(r"{$this->aiEnginePath}", "src"))
from audit.dataset_quality_auditor import DatasetQualityAuditor

file_path = r"{$filePath}"
mapping = json.loads(r'''{$mappingJson}''')
auditor = DatasetQualityAuditor(file_path, column_mapping=mapping)
report = auditor.run()
print(json.dumps(report))
PYTHON;

        $tempScript = tempnam(sys_get_temp_dir(), 'marisel_audit_') . '.py';
        File::put($tempScript, $script);

        $process = new Process([$this->pythonPath, $tempScript]);
        $process->setTimeout(60);
        $process->run();

        @unlink($tempScript);

        if (! $process->isSuccessful()) {
            return [
                'readiness_status' => 'BLOCKED',
                'issues' => [
                    [
                        'stage' => 'A',
                        'severity' => 'FATAL',
                        'code' => 'AUDIT_EXECUTION_FAILED',
                        'message' => 'Auditor execution failed: ' . $process->getErrorOutput(),
                    ]
                ],
                'severity_counts' => ['FATAL' => 1, 'ERROR' => 0, 'WARNING' => 0, 'INFO' => 0],
                'chronological_matrix' => [],
                'missing_value_summary' => [],
            ];
        }

        $output = trim($process->getOutput());
        $report = json_decode($output, true);

        return is_array($report) ? $report : [
            'readiness_status' => 'BLOCKED',
            'issues' => [
                [
                    'stage' => 'A',
                    'severity' => 'FATAL',
                    'code' => 'AUDIT_PARSE_ERROR',
                    'message' => 'Could not parse auditor JSON output: ' . $output,
                ]
            ],
            'severity_counts' => ['FATAL' => 1, 'ERROR' => 0, 'WARNING' => 0, 'INFO' => 0],
            'chronological_matrix' => [],
            'missing_value_summary' => [],
        ];
    }

    /**
     * Persist audit report into database (dataset + forecast_data_issues).
     */
    public function persistAuditResults(ForecastDataset $dataset, array $auditReport): void
    {
        $readiness = $auditReport['readiness_status'] ?? 'READY_WITH_WARNINGS';
        $sha = (! empty($auditReport['sha256']) && strlen($auditReport['sha256']) === 64)
            ? $auditReport['sha256']
            : $dataset->sha256;
        
        $dataset->update([
            'readiness_status'  => $readiness,
            'audit_report_json' => $auditReport,
            'sha256'            => $sha,
            'validation_status' => in_array($readiness, ['READY', 'READY_WITH_WARNINGS']) ? 'valid' : 'invalid',
        ]);

        // Clear existing unresolved issues for this dataset
        ForecastDataIssue::where('forecast_dataset_id', $dataset->id)->delete();

        // Populate new issues
        $issues = $auditReport['issues'] ?? [];
        foreach ($issues as $iss) {
            $severity = 'info';
            if ($iss['severity'] === 'FATAL' || $iss['severity'] === 'ERROR') {
                $severity = 'critical';
            } elseif ($iss['severity'] === 'WARNING') {
                $severity = 'warning';
            }

            ForecastDataIssue::create([
                'forecast_dataset_id' => $dataset->id,
                'row_identifier'      => (string) ($iss['row_id'] ?? 'N/A'),
                'year'                => isset($iss['year']) ? (int) $iss['year'] : null,
                'quarter'             => isset($iss['quarter']) ? (string) $iss['quarter'] : null,
                'field_name'          => (string) ($iss['column'] ?? 'general'),
                'current_value'       => isset($iss['value']) ? (string) $iss['value'] : null,
                'issue_type'          => (string) ($iss['code'] ?? 'GENERAL'),
                'severity'            => $severity,
                'recommended_action'  => (string) ($iss['suggestion'] ?? $iss['message'] ?? null),
                'resolution_status'   => 'unresolved',
            ]);
        }
    }

    /**
     * Re-audit dataset after column mapping or remediation.
     */
    public function triggerReaudit(ForecastDataset $dataset): array
    {
        $report = $this->auditDataset($dataset, $dataset->column_mapping_json ?? []);
        $this->persistAuditResults($dataset, $report);
        return $report;
    }
}
