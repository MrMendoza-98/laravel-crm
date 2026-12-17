<?php

use Illuminate\Contracts\Console\Kernel;
use Webkul\Installer\Database\Seeders\DatabaseSeeder;

require '/var/www/html/vendor/autoload.php';

$app = require '/var/www/html/bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

$app->make(DatabaseSeeder::class)->run([
    'locale' => getenv('APP_LOCALE') ?: 'en',
    'currency' => getenv('APP_CURRENCY') ?: 'USD',
]);

echo '[seed] Krayin base data seeded.'.PHP_EOL;
