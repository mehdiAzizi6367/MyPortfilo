<?php
/* ============================================================
   DATABASE CONNECTION
   Myportfilo/config/database.php
============================================================ */

// ===== LARAGON CREDENTIALS =====
define('DB_HOST',    'localhost');
define('DB_NAME',    'portfolio_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_PORT',    '3306');
define('DB_CHARSET', 'utf8mb4');

// define('DB_HOST',    'sql106.infinityfree.com');
// define('DB_NAME',    'if0_42637336_portfolio_db');
// define('DB_USER',    'if0_42637336');
// define('DB_PASS',    'mVcpIzobDkd');
// define('DB_PORT',    '3306');
// define('DB_CHARSET', 'utf8mb4');

class Database {

    private static ?Database $instance = null;
    private ?PDO $connection = null;

    private function __construct() {
        $this->connect();
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    private function connect(): void {
        $dsn = "mysql:host=" . DB_HOST
             . ";port=" . DB_PORT
             . ";dbname=" . DB_NAME
             . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->showError($e->getMessage());
        }
    }

    private function showError(string $msg): void {
        die("
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <title>Database Error</title>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap' rel='stylesheet'>
            <style>
                * { margin:0; padding:0; box-sizing:border-box; }
                body {
                    font-family:'Poppins',sans-serif;
                    background:#0f172a;
                    display:flex; align-items:center; justify-content:center;
                    min-height:100vh; padding:2rem;
                }
                .box {
                    background:#1e293b; border:1px solid #ef4444;
                    border-radius:20px; padding:2.5rem;
                    max-width:600px; width:100%; text-align:center;
                }
                h2 { color:#ef4444; margin-bottom:1rem; }
                .err {
                    background:#0f172a; border:1px solid #334155;
                    border-radius:12px; padding:1rem; color:#fca5a5;
                    font-family:monospace; font-size:0.85rem;
                    margin-bottom:1.5rem; text-align:left;
                }
                .steps { text-align:left; background:#0f172a;
                    border-radius:12px; padding:1.25rem; margin-bottom:1.5rem; }
                .step { color:#94a3b8; font-size:0.83rem;
                    margin-bottom:0.5rem; display:flex; gap:0.5rem; }
                .num {
                    background:linear-gradient(135deg,#6366f1,#8b5cf6);
                    color:white; border-radius:50%; width:20px; height:20px;
                    display:flex; align-items:center; justify-content:center;
                    font-size:0.65rem; font-weight:700; flex-shrink:0;
                }
                code {
                    background:#334155; color:#a5b4fc;
                    padding:0.1rem 0.4rem; border-radius:4px;
                    font-family:monospace; font-size:0.8rem;
                }
                .btn {
                    display:inline-flex; align-items:center; gap:0.5rem;
                    padding:0.75rem 1.75rem;
                    background:linear-gradient(135deg,#6366f1,#8b5cf6);
                    color:white; border-radius:50px; text-decoration:none;
                    font-weight:600; font-size:0.88rem;
                }
            </style>
        </head>
        <body>
            <div class='box'>
                <div style='font-size:3rem;margin-bottom:1rem;'>🗄️</div>
                <h2>Database Connection Failed</h2>
                <div class='err'>{$msg}</div>
                <div class='steps'>
                    <div class='step'>
                        <span class='num'>1</span>
                        <span>Open <strong style='color:#e2e8f0;'>Laragon</strong>
                        → Click <code>Start All</code></span>
                    </div>
                    <div class='step'>
                        <span class='num'>2</span>
                        <span>Make sure <strong style='color:#22c55e;'>MySQL is GREEN</strong></span>
                    </div>
                    <div class='step'>
                        <span class='num'>3</span>
                        <span>Run database setup:
                        <code>localhost/Myportfilo/database/setup.php</code></span>
                    </div>
                    <div class='step'>
                        <span class='num'>4</span>
                        <span>Check credentials in
                        <code>config/database.php</code></span>
                    </div>
                </div>
                <a href='javascript:location.reload()' class='btn'>
                    🔄 Try Again
                </a>
            </div>
        </body>
        </html>
        ");
    }

    public function getConnection(): PDO {
        return $this->connection;
    }

    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    public function fetchOne(string $sql, array $params = []): array|false {
        return $this->query($sql, $params)->fetch();
    }

    public function insert(string $sql, array $params = []): string {
        $this->query($sql, $params);
        return $this->connection->lastInsertId();
    }

    public function count(string $sql, array $params = []): int {
        return (int) $this->query($sql, $params)->fetchColumn();
    }

    public function execute(string $sql, array $params = []): int {
        return $this->query($sql, $params)->rowCount();
    }

    private function __clone() {}
}

function db(): Database {
    return Database::getInstance();
}