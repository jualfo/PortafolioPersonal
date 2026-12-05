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

/** Ejecuta un archivo .sql de /database (adaptado a SQLite en pruebas locales). */
function run_sql_file(string $file): void
{
    $sql = (string)file_get_contents(ROOT . '/database/' . $file);
    if (db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $sql = str_replace('INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
        $sql = preg_replace('/\) ENGINE=[^;]*;/', ');', $sql);
        $sql = str_replace('SET NAMES utf8mb4;', '', $sql);
    }
    foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
        $stmt = trim(preg_replace('/^--.*$/m', '', $stmt));
        if ($stmt !== '') {
            db()->exec(rtrim($stmt, ';'));
        }
    }
}

function table_exists(string $table): bool
{
    try {
        db()->query("SELECT 1 FROM {$table} LIMIT 1");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

const SCHEMA_VERSION = 6;

/**
 * Instala o actualiza la base de datos automáticamente.
 * - Base vacía: crea todas las tablas y carga el contenido inicial.
 * - Versión 1 → 2: tabla de ajustes y contenido orientado a desarrollo (desde el CV).
 */
function ensure_schema(): void
{
    if (!table_exists('users')) {
        run_sql_file('schema.sql');
        run_sql_file('seed.sql');
        run_sql_file('seed_content.sql');
        run_sql_file('seed_posts.sql');
        q('INSERT INTO settings (name, value) VALUES (?, ?)', ['schema_version', (string)SCHEMA_VERSION]);
        return;
    }
    if (!table_exists('settings')) {
        db()->exec(db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite'
            ? 'CREATE TABLE settings (name VARCHAR(60) NOT NULL PRIMARY KEY, value TEXT NULL)'
            : 'CREATE TABLE settings (name VARCHAR(60) NOT NULL PRIMARY KEY, value TEXT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    }
    $v = (int)(val("SELECT value FROM settings WHERE name = 'schema_version'") ?? 1);
    if ($v < 2) {
        run_sql_file('migrate_v2.sql');
        run_sql_file('seed.sql');
        set_schema_version(2);
    }
    if ($v < 3) {
        // CRM y ERP unificados, nueva consultoría, textos más generales y nuevo correo
        q("DELETE FROM services WHERE created_at = '2026-12-05 15:00:00'");
        q("DELETE FROM posts WHERE created_at = '2026-12-05 15:00:00'");
        $existing = array_column(rows('SELECT slug FROM services'), 'slug');
        if (!array_intersect($existing, ['desarrollo-web-a-medida', 'sistemas-crm-erp', 'consultoria-tecnologica'])) {
            run_sql_file('seed_content.sql');
        }
        q("UPDATE settings SET value = 'jjimenezsalazar27@gmail.com' WHERE name = 'email' AND value = 'j.jualfo@gmail.com'");
        set_schema_version(3);
    }
    if ($v < 4) {
        // 15 artículos optimizados para SEO y servicio CRM/ERP sin subtítulos en la introducción
        q("DELETE FROM posts WHERE created_at IN ('2026-12-05 15:00:00', '2026-12-05 16:00:00')");
        if (!(int)val("SELECT COUNT(*) FROM posts WHERE created_at = '2026-12-05 17:00:00'")) {
            run_sql_file('seed_posts.sql');
        }
        run_sql_file('migrate_v4.sql');
        set_schema_version(4);
    }
    if ($v < 5) {
        // El logo muestra el nombre completo
        q("UPDATE settings SET value = 'Julio Jiménez' WHERE name = 'logo_text' AND value = 'Julio'");
        set_schema_version(5);
    }
    if ($v < 6) {
        // Isotipos para el recuadro «Empresas que confían» y nueva lista de clientes del carrusel
        $cols = array_map('strtolower', array_keys(row('SELECT * FROM clients LIMIT 1') ?? []));
        if (!$cols) {
            $cols = db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite'
                ? array_column(rows('PRAGMA table_info(clients)'), 'name')
                : array_column(rows('SHOW COLUMNS FROM clients'), 'Field');
        }
        if (!in_array('isotype', $cols, true)) {
            db()->exec('ALTER TABLE clients ADD COLUMN isotype VARCHAR(120) NULL');
        }
        if (!in_array('in_badge', $cols, true)) {
            db()->exec('ALTER TABLE clients ADD COLUMN in_badge TINYINT(1) NOT NULL DEFAULT 0');
        }
        if (!(int)val("SELECT COUNT(*) FROM clients WHERE name = 'Gander Corporation'")) {
            run_sql_file('migrate_v6.sql');
        }
        set_schema_version(6);
    }
}

function set_schema_version(int $v): void
{
    q("DELETE FROM settings WHERE name = 'schema_version'");
    q('INSERT INTO settings (name, value) VALUES (?, ?)', ['schema_version', (string)$v]);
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
