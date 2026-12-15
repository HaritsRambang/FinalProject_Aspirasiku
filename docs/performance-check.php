<?php

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'mysql', 'database.connections.mysql.database' => 'aspirasiku_pbkk_fp_test_2026']);
DB::purge('mysql');
if (DB::connection()->getDatabaseName() !== 'aspirasiku_pbkk_fp_test_2026') {
    throw new RuntimeException('Unsafe database');
}
$admin = User::factory()->create(['role' => 'admin']);
$category = Category::create(['name' => 'Benchmark '.Str::random(8)]);
$cookie = tempnam(sys_get_temp_dir(), 'aspirasiku-perf-');
$client = curl_init();
curl_setopt_array($client, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_COOKIEJAR => $cookie, CURLOPT_COOKIEFILE => $cookie, CURLOPT_TIMEOUT => 15]);
function requestPage($client, string $path, ?array $data = null): string
{
    curl_setopt_array($client, [CURLOPT_URL => 'http://127.0.0.1:8089'.$path, CURLOPT_POST => $data !== null]);
    if ($data !== null) {
        curl_setopt($client, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    $body = curl_exec($client);
    if ($body === false || curl_getinfo($client, CURLINFO_RESPONSE_CODE) !== 200) {
        throw new RuntimeException('HTTP check failed: '.curl_error($client));
    }

    return $body;
}
try {
    $rows = [];
    for ($i = 0; $i < 1000; $i++) {
        $rows[] = ['user_id' => $admin->id, 'category_id' => $category->id, 'ticket_number' => 'PERF-'.Str::ulid(),
            'type' => 'complaint', 'title' => 'Laporan sintetis benchmark '.$i, 'description' => 'Data sintetis untuk pengujian kinerja lokal.',
            'status' => ['submitted', 'verified', 'processing', 'resolved', 'rejected', 'cancelled'][$i % 6], 'created_at' => now()->subDays($i % 30), 'updated_at' => now()];
    }
    foreach (array_chunk($rows, 200) as $chunk) {
        Complaint::insert($chunk);
    }
    $login = requestPage($client, '/login');
    preg_match('/name="_token" value="([^"]+)"/', $login, $matches);
    $body = requestPage($client, '/login', ['_token' => $matches[1] ?? '', 'email' => $admin->email, 'password' => 'password']);
    if (! str_contains($body, 'Dashboard')) {
        throw new RuntimeException('Benchmark login failed');
    }
    $results = [];
    foreach (['/dashboard', '/complaints'] as $path) {
        requestPage($client, $path); // warm-up view cache
        $times = [];
        for ($i = 0; $i < 20; $i++) {
            $start = hrtime(true);
            $body = requestPage($client, $path);
            $times[] = (hrtime(true) - $start) / 1000000;
            if (! str_contains($body, 'Dashboard')) {
                throw new RuntimeException('Unexpected benchmark response');
            }
        }
        sort($times);
        $p95 = round($times[(int) ceil(count($times) * 0.95) - 1], 2);
        $results[$path] = ['samples' => 20, 'p50_ms' => round($times[9], 2), 'p95_ms' => $p95, 'target_ms' => 2000, 'passed' => $p95 <= 2000];
    }
    $results = ['records' => 1000, 'scope' => 'Local HTTP request, session authentication, SQL and Blade rendering; excludes browser asset loading.', 'php' => PHP_VERSION, 'database' => DB::selectOne('SELECT VERSION() as v')->v, 'results' => $results];
    file_put_contents(__DIR__.'/performance-results.json', json_encode($results, JSON_PRETTY_PRINT));
    echo json_encode($results, JSON_PRETTY_PRINT).PHP_EOL;
} finally {
    curl_close($client);
    @unlink($cookie);
    Complaint::where('category_id', $category->id)->delete();
    $category->delete();
    $admin->delete();
}
