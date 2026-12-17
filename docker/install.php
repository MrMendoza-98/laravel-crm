<?php

use Illuminate\Contracts\Console\Kernel;
use Webkul\Installer\Helpers\DatabaseManager;
use Webkul\User\Models\User;

require '/var/www/html/vendor/autoload.php';

$app = require '/var/www/html/bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

$email = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
$password = getenv('ADMIN_PASSWORD') ?: 'admin123';

$user = User::find(1);

if (! $user) {
    fwrite(STDERR, '[install] Seeded administrator not found.'.PHP_EOL);

    exit(1);
}

$user->forceFill([
    'name' => 'Krayin Admin',
    'email' => $email,
    'password' => bcrypt($password),
    'role_id' => 1,
    'status' => 1,
    'view_permission' => 'global',
])->save();

file_put_contents('/var/www/html/storage/installed', 'Krayin is successfully installed');

$app->make(DatabaseManager::class)->markInstallationCompleted();

echo "[install] Administrator ready: {$email} / {$password}".PHP_EOL;
