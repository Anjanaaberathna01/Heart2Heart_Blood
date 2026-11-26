<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    DB::statement('DROP TABLE IF EXISTS migrations');
    echo "Dropped migrations table (if it existed)\n";
    // Recreate migrations table
    DB::statement("CREATE TABLE migrations (\n        id INT AUTO_INCREMENT PRIMARY KEY,\n        migration VARCHAR(255) NOT NULL,\n        batch INT NOT NULL\n    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "Created migrations table\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Done.\n";
