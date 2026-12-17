<?php

$dbHost = getenv('DB_HOST') ?: 'db';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);
$dbName = getenv('DB_DATABASE') ?: 'krayin_crm';
$dbUser = getenv('DB_USERNAME') ?: 'krayin';
$dbPassword = getenv('DB_PASSWORD') ?: '';

$redisHost = getenv('REDIS_HOST') ?: 'redis';
$redisPort = (int) (getenv('REDIS_PORT') ?: 6379);
$redisPassword = getenv('REDIS_PASSWORD') ?: '';

$deadline = microtime(true) + 180;
$lastError = 'not started';

do {
    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $dbHost,
            $dbPort,
            $dbName
        );

        new PDO($dsn, $dbUser, $dbPassword, [
            PDO::ATTR_TIMEOUT => 3,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        $redis = new Redis();

        if (! $redis->connect($redisHost, $redisPort, 3)) {
            throw new RuntimeException('Redis connection refused');
        }

        if ($redisPassword !== '' && $redisPassword !== 'null') {
            $redis->auth($redisPassword);
        }

        $pong = $redis->ping();

        if ($pong === true || $pong === '+PONG' || strtoupper((string) $pong) === 'PONG') {
            echo "[wait-for] MariaDB and Redis are ready.".PHP_EOL;

            exit(0);
        }

        $lastError = 'Unexpected Redis PING response';
    } catch (Throwable $e) {
        $lastError = $e->getMessage();
    }

    sleep(2);
} while (microtime(true) < $deadline);

fwrite(STDERR, '[wait-for] Timed out: '.$lastError.PHP_EOL);

exit(1);
