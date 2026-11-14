<?php

use App\Models\User;

test('performance benchmark of marisel pages', function () {
    $admin = User::factory()->adminMaster()->create();
    $user  = User::factory()->create();

    $routes = [
        'Dashboard (Guest)' => ['url' => '/', 'user' => null],
        'Dashboard (User)'  => ['url' => '/dashboard', 'user' => $user],
        'Hotspell (/hotspell)' => ['url' => '/hotspell', 'user' => $user],
        'Smart Catch (/smart-catch)' => ['url' => '/smart-catch', 'user' => $user],
        'Peta Integratif (/peta)' => ['url' => '/peta', 'user' => $user],
        'ENSO & IOD (/enso-iod)' => ['url' => '/enso-iod', 'user' => $user],
        'Admin Dashboard (/admin)' => ['url' => '/admin', 'user' => $admin],
        'Admin Pengguna (/admin/pengguna)' => ['url' => '/admin/pengguna', 'user' => $admin],
        'Admin Dataset (/admin/dataset)' => ['url' => '/admin/dataset', 'user' => $admin],
        'Admin Iklim (/admin/iklim)' => ['url' => '/admin/iklim', 'user' => $admin],
        'Admin Spasial (/admin/spasial)' => ['url' => '/admin/spasial', 'user' => $admin],
        'Admin Analisis (/admin/analisis)' => ['url' => '/admin/analisis', 'user' => $admin],
    ];

    $results = [];
    $tableRows = [];

    foreach ($routes as $name => $cfg) {
        $times = [];
        $queryCounts = [];
        $queryTimes = [];
        $lastStatus = 0;
        $htmlSize = 0;

        // Run 3 iterations
        for ($i = 0; $i < 3; $i++) {
            \Illuminate\Support\Facades\DB::flushQueryLog();
            \Illuminate\Support\Facades\DB::enableQueryLog();

            $testClient = $cfg['user'] ? $this->actingAs($cfg['user']) : $this;

            $start = microtime(true);
            $response = $testClient->get($cfg['url']);
            $duration = (microtime(true) - $start) * 1000;

            $lastStatus = $response->status();
            $htmlSize = strlen($response->getContent());

            $queries = \Illuminate\Support\Facades\DB::getQueryLog();
            $times[] = $duration;
            $queryCounts[] = count($queries);
            $queryTimes[] = array_sum(array_column($queries, 'time'));
        }

        $avgTime = array_sum($times) / count($times);
        $avgQ = round(array_sum($queryCounts) / count($queryCounts));
        $avgQTime = array_sum($queryTimes) / count($queryTimes);

        $results[$name] = [
            'status' => $lastStatus,
            'queries' => $avgQ,
            'query_time_ms' => round($avgQTime, 2),
            'response_time_ms' => round($avgTime, 2),
            'html_size_kb' => round($htmlSize / 1024, 2),
        ];

        $tableRows[] = sprintf(
            "%-32s | %-6d | %-7d | %-10.2f ms | %-10.2f ms | %-8.2f KB",
            $name,
            $lastStatus,
            $avgQ,
            $avgQTime,
            $avgTime,
            $htmlSize / 1024
        );
    }

    echo "\n\n" . str_repeat('=', 95) . "\n";
    echo sprintf("%-32s | %-6s | %-7s | %-13s | %-13s | %-10s\n", "Page Name", "Status", "Queries", "Query Time", "Response Time", "HTML Size");
    echo str_repeat('=', 95) . "\n";
    foreach ($tableRows as $row) {
        echo $row . "\n";
    }
    echo str_repeat('=', 95) . "\n\n";

    file_put_contents(base_path('benchmark_results.json'), json_encode($results, JSON_PRETTY_PRINT));

    expect($lastStatus)->toBe(200);
});
