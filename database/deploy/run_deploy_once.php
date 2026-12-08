<?php
/**
 * One-time deploy runner for servers with SFTP access only (no shell, no DB client).
 *
 * Upload this file AND the deploy_*.sql file(s) to run to the PROJECT ROOT
 * (the folder that has index.php, artisan, app/, public/ ...), then open:
 *
 *     https://YOUR-DOMAIN/run_deploy_once.php?key=98caa803fece3db32fe6a79f
 *
 * It runs every deploy_*.sql in the project root (name order), clears the
 * application + view cache, and then deletes itself and the SQL files. If the
 * page says it could not delete them, delete them by SFTP.
 * The SQL is idempotent, so opening the page twice is harmless.
 */

const DEPLOY_KEY = '98caa803fece3db32fe6a79f';

if (($_GET['key'] ?? '') !== DEPLOY_KEY) {
    http_response_code(404);
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

// Some statements (e.g. ALTER TABLE on the 760k-row products table) take minutes:
// don't let PHP time out, and keep going even if the browser gives up waiting.
set_time_limit(0);
ignore_user_abort(true);

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

$sqlFiles = glob(__DIR__ . '/deploy_*.sql');
sort($sqlFiles);
if (!$sqlFiles) {
    exit("STOP: no deploy_*.sql file found next to this file.\n");
}

// 0. This code needs the new catalog schema already on the live database.
foreach (['part_number', 'vendor_stock', 'unit_price', 'main_image'] as $col) {
    if (!Illuminate\Support\Facades\Schema::hasColumn('products', $col)) {
        exit("STOP: products.{$col} is missing - the live database is not on the new catalog schema yet.\n"
            . "Do not continue: import the new catalog first (nothing has been changed).\n");
    }
}
$packet = (int) (DB::selectOne('SELECT @@max_allowed_packet AS p')->p ?? 0);
echo 'max_allowed_packet: ' . round($packet / 1048576) . " MB" . ($packet < 64 * 1048576 ? "  (WARNING: ask hosting to raise it to 64 MB+)" : '') . "\n";

// 1. Every image file the SQL registers must already be on the server.
$allSql = implode("\n", array_map('file_get_contents', $sqlFiles));
preg_match_all("#'(uploads/all/[A-Za-z0-9_-]+\.(?:png|jpe?g|webp))'#", $allSql, $m);
$files   = array_unique($m[1]);
$missing = array_filter($files, fn ($f) => !is_file(__DIR__ . '/public/' . $f));
echo 'Image files found: ' . (count($files) - count($missing)) . ' / ' . count($files) . "\n";
if ($missing) {
    echo "STOP: upload these to public/uploads/all/ first, then reload this page:\n  " . implode("\n  ", $missing) . "\n";
    exit;
}

// 2. Run each SQL file statement by statement (comment lines stripped first).
// Buffered + fully read, so guard statements that return a row (EXECUTE of a
// 'SELECT 1') never block the next statement.
$pdo = DB::connection()->getPdo();
$pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
foreach ($sqlFiles as $sqlFile) {
    $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents($sqlFile));
    $done = 0;
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        try {
            $result = $pdo->query($statement);
            if ($result) {
                $result->fetchAll();
                $result->closeCursor();
            }
            $done++;
        } catch (\Throwable $e) {
            echo basename($sqlFile) . " FAILED after {$done} statements:\n{$statement}\n\n" . $e->getMessage() . "\n";
            exit;
        }
    }
    echo basename($sqlFile) . ": {$done} statements run\n";
}

// 3. Clear caches (settings, homepage sections, compiled views).
Artisan::call('cache:clear');
Artisan::call('view:clear');
Artisan::call('config:clear');
Artisan::call('route:clear');
echo "Cache cleared.\n";

// 4. Quick result check.
echo 'Top-level categories with image: ' . DB::table('categories')->whereNull('parent_id')->whereNotNull('banner')->count() . ' / ' . DB::table('categories')->whereNull('parent_id')->count() . "\n";
echo 'Brands with logo: ' . DB::table('brands')->whereNotNull('logo')->where('logo', '<>', '')->count() . "\n";
if (Illuminate\Support\Facades\Schema::hasColumn('products', 'commission')) {
    echo 'Products commission column: present, ' . DB::table('products')->where('commission', 10)->count() . " products at 10%\n";
}
foreach (['featured', 'todays_deal'] as $col) {
    echo "Products {$col} column: " . (Illuminate\Support\Facades\Schema::hasColumn('products', $col) ? 'present' : 'MISSING') . "\n";
}
echo 'cache.value type: ' . (DB::selectOne("SELECT DATA_TYPE t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cache' AND COLUMN_NAME = 'value'")->t ?? '?') . "\n";

// 5. Remove this runner and the SQL file.
$removed = true;
foreach ($sqlFiles as $sqlFile) {
    $removed = @unlink($sqlFile) && $removed;
}
$removed = @unlink(__FILE__) && $removed;
echo $removed
    ? "\nDONE. This script and the SQL file have deleted themselves.\n"
    : "\nDONE. Could not delete files automatically - delete run_deploy_once.php and the deploy_*.sql file(s) by SFTP now.\n";
