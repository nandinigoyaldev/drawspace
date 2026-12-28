<?php
declare(strict_types=1);

namespace DrawSpace\Config;

use PDO;
use RuntimeException;

final class Database
{
    public static function connection(): PDO
    {
        $url = getenv('DATABASE_URL');
        if (!$url) {
            throw new RuntimeException('DATABASE_URL is not configured');
        }

        $parts = parse_url($url);
        $host = $parts['host'] ?? '';
        $port = $parts['port'] ?? '5432';
        $database = ltrim($parts['path'] ?? '', '/');
        $user = $parts['user'] ?? '';
        $password = rawurldecode($parts['pass'] ?? '');
        $query = [];
        if (isset($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        $sslmode = $query['sslmode'] ?? 'require';

        $dsn = "pgsql:host={$host};port={$port};dbname={$database};sslmode={$sslmode}";
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    }
}
