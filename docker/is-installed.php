<?php

use Illuminate\Contracts\Console\Kernel;
use Webkul\Installer\Helpers\DatabaseManager;

require '/var/www/html/vendor/autoload.php';

$app = require '/var/www/html/bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

$installed = $app->make(DatabaseManager::class)->isInstallationComplete();

echo $installed
    ? '[is-installed] Installation complete.'.PHP_EOL
    : '[is-installed] Installation not complete.'.PHP_EOL;

exit($installed ? 0 : 1);
