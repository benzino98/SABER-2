<?php

declare(strict_types=1);

/**
 * Token-protected post-deployment runner for shared hosting without terminal access.
 *
 * Usage:
 *   POST/GET https://your-domain/deploy-post.php
 *   Header: X-Deploy-Token: <DEPLOY_TOKEN>   (or ?token=<DEPLOY_TOKEN>)
 *   Optional: ?seed=1 to run DatabaseSeeder (RolePermissionSeeder & DocumentLibrarySeeder)
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

header('Content-Type: application/json; charset=utf-8');

$basePath = match (true) {
    is_dir(__DIR__.'/core/vendor') => __DIR__.'/core',
    is_dir(__DIR__.'/../../saber-2/vendor') => __DIR__.'/../../saber-2',
    default => dirname(__DIR__),
};

if (! file_exists($basePath.'/vendor/autoload.php')) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'vendor/autoload.php not found.']);
    exit(1);
}

require $basePath.'/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require $basePath.'/bootstrap/app.php';
if ($basePath !== dirname(__DIR__)) {
    $app->usePublicPath(__DIR__);
}
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$expectedToken = trim((string) env('DEPLOY_TOKEN', ''));
if ($expectedToken === '' && is_file($basePath.'/.env')) {
    $envLines = @file($basePath.'/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($envLines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || ! str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        if (trim($key) === 'DEPLOY_TOKEN') {
            $expectedToken = trim(trim($val), "\"' \t\r\n");
            break;
        }
    }
}

$providedToken = '';
foreach ([$_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? null, $_POST['token'] ?? null, $_GET['token'] ?? null] as $candidate) {
    if (is_string($candidate) && trim($candidate) !== '') {
        $providedToken = trim($candidate);
        break;
    }
}

if ($expectedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
    http_response_code(403);
    echo json_encode([
        'ok' => false,
        'error' => $expectedToken === ''
            ? 'Forbidden: DEPLOY_TOKEN is not configured in .env.'
            : 'Forbidden: invalid or missing deploy token.',
    ]);
    exit(1);
}

@set_time_limit(300);

$results = [];

$runArtisan = static function (string $command, array $parameters = []) use (&$results): void {
    $exitCode = Artisan::call($command, $parameters);
    $results[] = [
        'command' => $command,
        'exit_code' => $exitCode,
        'output' => trim(Artisan::output()),
    ];

    if ($exitCode !== 0) {
        throw new RuntimeException("Command '{$command}' failed with exit code {$exitCode}: ".trim(Artisan::output()));
    }
};

try {
    // 1. Ensure writable storage and cache directories exist
    $requiredDirs = [
        $basePath.'/storage/app/public',
        $basePath.'/storage/framework/cache/data',
        $basePath.'/storage/framework/sessions',
        $basePath.'/storage/framework/views',
        $basePath.'/storage/logs',
        $basePath.'/bootstrap/cache',
    ];

    foreach ($requiredDirs as $dir) {
        if (! is_dir($dir) && ! @mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new RuntimeException("Unable to create directory: {$dir}");
        }
    }

    // 2. Generate APP_KEY if missing
    if (empty(config('app.key'))) {
        $runArtisan('key:generate', ['--force' => true]);
    } else {
        $results[] = ['command' => 'key:generate', 'exit_code' => 0, 'output' => 'Skipped (APP_KEY already set).'];
    }

    // 3. Create public/storage symlink (handle shared hosts where symlink() may be disabled)
    $storageLink = $app->publicPath('storage');
    if (! file_exists($storageLink)) {
        try {
            $runArtisan('storage:link');
        } catch (Throwable $e) {
            $results[] = [
                'command' => 'storage:link',
                'exit_code' => 0,
                'output' => 'Warning: '.$e->getMessage(),
            ];
        }
    } else {
        $results[] = ['command' => 'storage:link', 'exit_code' => 0, 'output' => 'Skipped (public/storage already exists).'];
    }

    // 4. Clear stale caches before migrating
    $runArtisan('optimize:clear');

    // 5. Run database migrations
    $runArtisan('migrate', ['--force' => true]);

    // 6. Optionally run seeders (?seed=1)
    if (isset($_GET['seed']) && $_GET['seed'] === '1') {
        $runArtisan('db:seed', ['--force' => true]);
    }

    // 7. Rebuild production caches
    $runArtisan('config:cache');
    $runArtisan('route:cache');
    $runArtisan('view:cache');

    echo json_encode([
        'ok' => true,
        'timestamp' => date('c'),
        'steps' => $results,
    ], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage(),
        'steps' => $results,
    ], JSON_PRETTY_PRINT);
    exit(1);
}
