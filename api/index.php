<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (empty($_SERVER['REMOTE_ADDR'])) {
    $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
}

require __DIR__.'/../vendor/autoload.php';

$dbConnection = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'sqlite';
$dbDatabase = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/database.sqlite';

if ($dbConnection === 'sqlite' && str_starts_with($dbDatabase, '/tmp/')) {
    $marker = '/tmp/.portfolio_db_ready';

    if (! file_exists($marker) || ! file_exists($dbDatabase)) {
        $lockHandle = fopen('/tmp/.portfolio_db.lock', 'c');
        if ($lockHandle !== false) {
            flock($lockHandle, LOCK_EX);
        }

        clearstatcache();
        if (! file_exists($marker) || ! file_exists($dbDatabase)) {
            if (! file_exists($dbDatabase)) {
                touch($dbDatabase);
            }

            /** @var Application $consoleApp */
            $consoleApp = require __DIR__.'/../bootstrap/app.php';
            $kernel = $consoleApp->make(Kernel::class);
            $kernel->call('migrate', ['--force' => true]);
            $kernel->call('db:seed', ['--force' => true]);
            touch($marker);
            unset($kernel, $consoleApp);
        }

        if ($lockHandle !== false) {
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }
    }
}

/** @var Application $app */
$app = require __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
