<?php

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use App\Services\ComplaintService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Isolated concurrency check. Never point this script at the application's database.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'mysql', 'database.connections.mysql.database' => 'aspirasiku_pbkk_fp_test_2026']);
DB::purge('mysql');
if (DB::connection()->getDatabaseName() !== 'aspirasiku_pbkk_fp_test_2026') {
    throw new RuntimeException('Unsafe database');
}

if (($argv[1] ?? '') === 'worker') {
    [$script,$mode,$complaintId,$actorId,$start] = $argv;
    $delay = (float) $start - microtime(true);
    if ($delay > 0) {
        usleep((int) ($delay * 1000000));
    }
    try {
        app(ComplaintService::class)->transition(Complaint::findOrFail($complaintId), User::findOrFail($actorId), 'verified', 'Verifikasi bersamaan.');
        echo 'committed';
    } catch (ValidationException $e) {
        echo 'rejected';
    }
    exit;
}
$admin = User::factory()->create(['role' => 'admin']);
$user = User::factory()->create();
$category = Category::create(['name' => 'Concurrency '.Str::random(8)]);
$complaint = app(ComplaintService::class)->save($user, ['category_id' => $category->id, 'type' => 'complaint', 'title' => 'Pengujian paralel', 'description' => 'Data sintetis untuk menguji dua perubahan status secara bersamaan.'], []);
try {
    $start = microtime(true) + 1;
    $processes = [];
    for ($i = 0; $i < 2; $i++) {
        $pipes = [];
        $process = proc_open([PHP_BINARY, __FILE__, 'worker', (string) $complaint->id, (string) $admin->id, (string) $start], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, null, null, ['bypass_shell' => true]);
        $processes[] = [$process, $pipes];
    }
    $results = [];
    foreach ($processes as [$process,$pipes]) {
        $results[] = trim(stream_get_contents($pipes[1]));
        $errors = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $code = proc_close($process);
        if ($code !== 0) {
            throw new RuntimeException($errors);
        }
    }
    sort($results);
    $historyCount = $complaint->histories()->count();
    if ($results !== ['committed', 'rejected'] || $historyCount !== 2) {
        throw new RuntimeException('Concurrency invariant failed');
    }
    $result = ['database' => 'MariaDB / InnoDB', 'workers' => 2, 'results' => $results, 'histories' => $historyCount, 'status' => $complaint->fresh()->status->value, 'passed' => true];
    file_put_contents(__DIR__.'/concurrency-results.json', json_encode($result, JSON_PRETTY_PRINT));
    echo json_encode($result, JSON_PRETTY_PRINT).PHP_EOL;
} finally {
    DB::transaction(function () use ($complaint, $category, $user, $admin) {
        $complaint->histories()->delete();
        $complaint->delete();
        $category->delete();
        $user->delete();
        $admin->delete();
    });
}
