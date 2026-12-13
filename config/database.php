<?php
declare(strict_types=1);
date_default_timezone_set('UTC');
function setting(string $name): string {
    $value = getenv("AIES_$name");
    if(!$value && $name==='KEY'){
        $path=dirname(__DIR__,3).'/private/AgriSphere2/recovery.key';
        if(is_file($path)) $value=trim(file_get_contents($path));
    }
    if (!$value) throw new RuntimeException("Missing AIES_$name");
    return $value;
}
require_once __DIR__.'/../app/SqlStore.php';

function databaseName(): string {
    $name = getenv('AIES_DB') ?: 'agrisphere';
    if (!preg_match('/^[a-zA-Z0-9_]{1,64}$/D', $name)) throw new RuntimeException('Invalid database name');
    return $name;
}

function connect(bool $selectDatabase = true): PDO {
    $host = getenv('AIES_DB_HOST') ?: 'localhost';
    $port = (int)(getenv('AIES_DB_PORT') ?: 3306);
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    if ($selectDatabase) $dsn .= ';dbname='.databaseName();
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_FOUND_ROWS => true,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => false,
    ];
    if ($host !== 'localhost' && $host !== '127.0.0.1') {
        $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . '/ca.pem';
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }
    $pdo = new PDO($dsn, getenv('AIES_DB_USER') ?: 'root', (string)getenv('AIES_DB_PASSWORD'), $options);
    // Protect read-then-write operations such as stock reservations.
    // $pdo->exec("SET SESSION TRANSACTION ISOLATION LEVEL SERIALIZABLE");
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}

// Command-line tasks share one fallback. Browser requests handle errors separately.
if (PHP_SAPI === 'cli') {
    set_exception_handler(function (Throwable $error): void {
        global $db;
        if (isset($db) && $db->inTransaction()) $db->rollBack();
        $message = match (true) {
            $error instanceof PDOException => 'Database operation failed. Check the server, database settings and schema.',
            $error instanceof RuntimeException => $error->getMessage(),
            default => 'Command failed. Check the input and runtime requirements.'
        };
        fwrite(STDERR, basename($_SERVER['SCRIPT_NAME']).": $message\n");
        exit(1);
    });
}
