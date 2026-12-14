<?php
// Temporarily connect without the DB session handler
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        list($k, $v) = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

$DB_HOST = $_ENV['DB_HOST'] ?? getenv('MYSQLHOST') ?? 'localhost';
$DB_NAME = $_ENV['DB_NAME'] ?? getenv('MYSQLDATABASE') ?? 'smart_plumbing';
$DB_USER = $_ENV['DB_USER'] ?? getenv('MYSQLUSER') ?? 'root';
$DB_PASS = $_ENV['DB_PASS'] ?? $_ENV['MYSQLPASSWORD'] ?? getenv('MYSQLPASSWORD') ?? '';

$pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);

$sql = "
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(128) NOT NULL,
  `data` text NOT NULL,
  `timestamp` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

try {
    $pdo->exec($sql);
    echo "SUCCESS: Sessions table created!";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
