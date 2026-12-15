<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$connection = DB::connection('mysql')->getPdo();
$target = 'aspirasiku_pbkk_fp_restore_2026';
$exists = $connection->prepare('SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?');
$exists->execute([$target]);
if ($exists->fetchColumn()) {
    throw new RuntimeException('Restore database already exists; stopping to preserve it.');
}
$connection->exec('CREATE DATABASE `aspirasiku_pbkk_fp_restore_2026` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$source = config('database.connections.mysql.database');
if ($source !== 'aspirasiku_pbkk_fp_2026') {
    throw new RuntimeException('Unexpected source database');
}
$sql = file_get_contents(__DIR__.'/../database/database.sql');
$connection->exec('USE `aspirasiku_pbkk_fp_restore_2026`');
$connection->exec($sql);
$results = [];
foreach (['users', 'categories', 'complaints', 'attachments', 'responses', 'status_histories'] as $table) {
    $a = (int) $connection->query("SELECT COUNT(*) FROM `{$source}`.`{$table}`")->fetchColumn();
    $b = (int) $connection->query("SELECT COUNT(*) FROM `{$target}`.`{$table}`")->fetchColumn();
    $results[$table] = ['source' => $a, 'restored' => $b, 'equal' => $a === $b];
    if ($a !== $b) {
        throw new RuntimeException('Restore mismatch');
    }
}
$result = ['target' => $target, 'tables' => $results, 'passed' => true, 'attachment_files' => 'Current demo has no physical attachments; private-file round trip is covered by feature tests.'];
file_put_contents(__DIR__.'/restore-results.json', json_encode($result, JSON_PRETTY_PRINT));
echo json_encode($result, JSON_PRETTY_PRINT).PHP_EOL;
