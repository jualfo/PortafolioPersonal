<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $c = $GLOBALS['config']['db'];
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    if (($c['driver'] ?? 'mysql') === 'sqlite') {
        // Solo para pruebas locales
        $pdo = new PDO('sqlite:' . $c['path'], null, null, $opts);
    } else {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $c['host'], $c['name'], $c['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $c['user'], $c['pass'], $opts);
    }
    return $pdo;
}

/**
 * Crea las tablas la primera vez (si la base de datos está vacía)
 * y carga el contenido de ejemplo de database/seed.sql.
 */
function ensure_schema(): void
{
    try {
        db()->query('SELECT 1 FROM users LIMIT 1');
        return;
    } catch (PDOException $e) {
        $missing = $e->getCode() === '42S02' || stripos($e->getMessage(), 'no such table') !== false;
        if (!$missing) {
            throw $e;
        }
    }
    foreach (['schema.sql', 'seed.sql'] as $file) {
        $sql = (string)file_get_contents(ROOT . '/database/' . $file);
        if ((db()->getAttribute(PDO::ATTR_DRIVER_NAME)) === 'sqlite') {
            $sql = str_replace('INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
            $sql = preg_replace('/\) ENGINE=[^;]*;/', ');', $sql);
            $sql = str_replace('SET NAMES utf8mb4;', '', $sql);
        }
        foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
            $stmt = trim(preg_replace('/^--.*$/m', '', $stmt));
            if ($stmt !== '') {
                db()->exec($stmt);
            }
        }
    }
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function rows(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

function row(string $sql, array $params = []): ?array
{
    $r = q($sql, $params)->fetch();
    return $r === false ? null : $r;
}

function val(string $sql, array $params = [])
{
    $v = q($sql, $params)->fetchColumn();
    return $v === false ? null : $v;
}
