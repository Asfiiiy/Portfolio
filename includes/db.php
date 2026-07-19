<?php
/**
 * PDO database connection and lightweight query helpers.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/** @var PDO|null */
$GLOBALS['_pdo'] = null;

/**
 * Return a shared PDO instance (singleton).
 */
function db(): PDO
{
    if ($GLOBALS['_pdo'] instanceof PDO) {
        return $GLOBALS['_pdo'];
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $GLOBALS['_pdo'] = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        if (APP_DEBUG) {
            throw new PDOException('Database connection failed: ' . $e->getMessage(), (int) $e->getCode(), $e);
        }
        throw new PDOException('Database connection failed. Check includes/config.php.', (int) $e->getCode(), $e);
    }

    return $GLOBALS['_pdo'];
}

/**
 * Fetch a single setting value by key.
 */
function getSetting(string $key, $default = null)
{
    $stmt = db()->prepare('SELECT svalue FROM settings WHERE skey = :key LIMIT 1');
    $stmt->execute(['key' => $key]);
    $row = $stmt->fetch();

    if ($row === false || $row['svalue'] === null) {
        return $default;
    }

    return (string) $row['svalue'];
}

/**
 * Fetch all settings as an associative array [skey => svalue].
 *
 * @return array<string, string>
 */
function getAllSettings(): array
{
    $stmt = db()->query('SELECT skey, svalue FROM settings ORDER BY skey ASC');
    $rows = $stmt->fetchAll();
    $settings = [];

    foreach ($rows as $row) {
        $settings[$row['skey']] = (string) $row['svalue'];
    }

    return $settings;
}

/**
 * Run a prepared query and return the PDOStatement.
 *
 * @param array<int|string, mixed> $params
 */
function dbQuery(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Fetch all rows from a prepared query.
 *
 * @param array<int|string, mixed> $params
 * @return array<int, array<string, mixed>>
 */
function dbFetchAll(string $sql, array $params = []): array
{
    return dbQuery($sql, $params)->fetchAll();
}

/**
 * Fetch one row from a prepared query.
 *
 * @param array<int|string, mixed> $params
 * @return array<string, mixed>|null
 */
function dbFetchOne(string $sql, array $params = [])
{
    $row = dbQuery($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/**
 * Execute a prepared statement (INSERT/UPDATE/DELETE) and return affected row count.
 *
 * @param array<int|string, mixed> $params
 */
function dbExecute(string $sql, array $params = []): int
{
    return dbQuery($sql, $params)->rowCount();
}

/**
 * Return last insert ID.
 */
function dbLastInsertId(): string
{
    return db()->lastInsertId();
}
