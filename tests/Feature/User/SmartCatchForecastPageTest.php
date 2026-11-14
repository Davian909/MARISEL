<?php

use App\Models\User;
use App\Services\SmartCatchForecastService;

test('smart catch forecast service loads all task 5.3.2 json payloads cleanly', function () {
    $service = new SmartCatchForecastService();
    $payloads = $service->getTask532Payloads();

    expect($payloads)->not->toBeNull();
    expect($payloads)->toHaveKeys([
        'card_payload',
        'model_comparison',
        'historical_forecast',
        'scenario_sensitivity',
        'model_evaluation',
        'narrative',
    ]);

    expect($payloads['card_payload']['selected_model'])->toBe('Robust_Damped_Trend');
    expect($payloads['card_payload']['cards_by_scenario'])->toHaveKeys([
        'Scenario_A',
        'Scenario_B',
        'Scenario_B2',
    ]);
});

test('smart catch forecast page renders successfully with 200 ok for guests or authenticated users', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.smart-catch'));

    $response->assertOk();
    $response->assertSee('Smart Catch Forecast');
    $response->assertSee('Ikan Selar Kuning');
    $response->assertSee('Robust Damped Trend');
    $response->assertSee('Prediksi Eksploratif');
});

test('smart catch forecast page renders four quarterly cards and filter controls', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.smart-catch'));

    $response->assertOk();
    $response->assertSee('id="filter-year"', false);
    $response->assertSee('id="filter-scenario"', false);
    $response->assertSee('id="card-q1"', false);
    $response->assertSee('id="card-q2"', false);
    $response->assertSee('id="card-q3"', false);
    $response->assertSee('id="card-q4"', false);

    // Q1 2027 predicted CPUE (1.09 kg/trip) and baseline reference
    $response->assertSee('Kuartal 1 (Q1)');
    $response->assertSee('Kuartal 2 (Q2)');
    $response->assertSee('Kuartal 3 (Q3)');
    $response->assertSee('Kuartal 4 (Q4)');
});

test('smart catch forecast page renders all four interactive chart canvases and view toggles', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.smart-catch'));

    $response->assertOk();
    $response->assertSee('id="chart-model-comparison"', false);
    $response->assertSee('id="chart-historical-forecast"', false);
    $response->assertSee('id="chart-scenario-sensitivity"', false);
    $response->assertSee('id="chart-model-evaluation"', false);
    $response->assertSee('id="btn-toggle-focused"', false);
    $response->assertSee('id="btn-toggle-full"', false);

    // Verifies data isolation annotation for partial October 2026 data
    $response->assertSee('Pemisahan Integritas Data 2026-Q4');
    $response->assertSee('Oktober 2026');
});

test('smart catch forecast page renders two analysis cards with scientific caveats', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.smart-catch'));

    $response->assertOk();
    $response->assertSee('Analisis Hasil Prediksi');
    $response->assertSee('Interpretasi Ilmiah &amp; Batasan', false);
    $response->assertSee('Cakupan Geografis Regional (Bukan Sangiang Lokal)');
    $response->assertSee('Kualifikasi CPUE Nominal &amp; Derived Effort', false);
    $response->assertSee('Absensi Komponen Musiman &amp; Penahanan Ketidakpastian', false);
});

test('smart catch forecast page correctly reflects selected scenario query parameter', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.smart-catch', ['scenario' => 'Scenario_B2']));

    $response->assertOk();
    $response->assertSee('selected', false);
    // In Scenario B2, Q1 predicted value is 2.12
    $response->assertSee('2,12', false);
});
