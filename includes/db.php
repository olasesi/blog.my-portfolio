<?php
// --- PDO Database Connection (singleton) ---
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST, DB_NAME, DB_CHARSET
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

/**
 * Returns a PDO connection or null if the database is unreachable.
 * Use this on public pages so the site can still render a friendly message.
 */
function db_safe(): ?PDO {
    static $attempted = false;
    static $pdo = null;
    static $failed = false;
    if ($failed) return null;
    if ($pdo instanceof PDO) return $pdo;
    if ($attempted) return null;
    $attempted = true;
    try {
        $pdo = db();
        return $pdo;
    } catch (Throwable $e) {
        $failed = true;
        error_log('[blog] Database connection failed: ' . $e->getMessage());
        return null;
    }
}

function db_connection_error(): bool {
    return db_safe() === null;
}
