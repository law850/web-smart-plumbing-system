<?php
/**
 * db.php — Database connection + DB-backed sessions
 * Every PHP file in this project includes this file first.
 */

// ---------- Cookie settings for Railway proxy ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);

// ---------- Load .env file ----------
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

// ---------- Database credentials (from .env or Railway env vars) ----------
$DB_HOST = $_ENV['DB_HOST'] ?? getenv('MYSQLHOST') ?? 'localhost';
$DB_NAME = $_ENV['DB_NAME'] ?? getenv('MYSQLDATABASE') ?? 'smart_plumbing';
$DB_USER = $_ENV['DB_USER'] ?? getenv('MYSQLUSER') ?? 'root';
$DB_PASS = $_ENV['DB_PASS'] ?? $_ENV['MYSQLPASSWORD'] ?? getenv('MYSQLPASSWORD') ?? '';

// ---------- Connect via PDO ----------
try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $e->getMessage()
    ]);
    exit;
}

// ---------- DB-backed session handler ----------
class DBSessionHandler implements SessionHandlerInterface {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function open($savePath, $sessionName): bool { return true; }
    public function close(): bool { return true; }

    public function read($id): string|false {
        $stmt = $this->pdo->prepare("SELECT data FROM sessions WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $row['data'] : '';
    }

    public function write($id, $data): bool {
        $stmt = $this->pdo->prepare("REPLACE INTO sessions (id, data, timestamp) VALUES (?, ?, ?)");
        return $stmt->execute([$id, $data, time()]);
    }

    public function destroy($id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM sessions WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function gc($maxlifetime): int|false {
        $stmt = $this->pdo->prepare("DELETE FROM sessions WHERE timestamp < ?");
        $stmt->execute([time() - $maxlifetime]);
        return $stmt->rowCount();
    }
}

session_set_save_handler(new DBSessionHandler($pdo), true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tell the browser we always return JSON (except for HTML pages)
header("Content-Type: application/json; charset=utf-8");

/**
 * respond() — Standard JSON response helper.
 * Every API endpoint calls this to return data + stop execution.
 */
function respond(array $data): void {
    echo json_encode($data);
    exit;
}

/**
 * require_login() — Blocks access if the user isn't logged in.
 * Optional $role parameter locks the endpoint to a specific role.
 */
function require_login(?string $role = null): void {
    if (!isset($_SESSION['user_id'])) {
        respond(["success" => false, "message" => "Not logged in"]);
    }
    if ($role !== null && ($_SESSION['role'] ?? '') !== $role) {
        respond(["success" => false, "message" => "Access denied — $role only"]);
    }
}
