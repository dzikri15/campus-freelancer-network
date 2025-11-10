<?php
// Database configuration
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'campus_freelancer';

// Attempt to use mysqli if available
if (class_exists('mysqli')) {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Ensure utf8mb4
    $conn->set_charset('utf8mb4');

} elseif (class_exists('PDO')) {
    // PDO fallback with a minimal mysqli-compatible wrapper for this project
    try {
        $pdo = new PDO("mysql:host={$db_host};dbname={$db_name};charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // Minimal wrapper implementing the methods used in the project (query, set_charset, close)
        $conn = new class($pdo) {
            private $pdo;
            public $connect_error = null;
            public $error = null;

            public function __construct(PDO $pdo) {
                $this->pdo = $pdo;
            }

            public function query(string $sql) {
                try {
                    $trim = ltrim($sql);
                    $is_select = (stripos($trim, 'select') === 0);

                    if ($is_select) {
                        $stmt = $this->pdo->query($sql);
                        if ($stmt === false) {
                            $this->error = implode('; ', $this->pdo->errorInfo() ?: []);
                            return false;
                        }
                        $this->error = null;
                        return new class($stmt) {
                            private $stmt;
                            public function __construct(PDOStatement $stmt) { $this->stmt = $stmt; }
                            public function fetch_assoc() { return $this->stmt->fetch(PDO::FETCH_ASSOC); }
                            public function num_rows() { return $this->stmt->rowCount(); }
                        };
                    } else {
                        // non-SELECT (INSERT/UPDATE/DELETE) -- use exec() and return true on success to mimic mysqli
                        $count = $this->pdo->exec($sql);
                        if ($count === false) {
                            $this->error = implode('; ', $this->pdo->errorInfo() ?: []);
                            return false;
                        }
                        $this->error = null;
                        return true;
                    }
                } catch (Exception $e) {
                    $this->error = $e->getMessage();
                    return false;
                }
            }

            public function real_escape_string($str) {
                // Use PDO::quote and strip surrounding quotes if available
                try {
                    $q = $this->pdo->quote((string)$str);
                    if ($q === false) return addslashes((string)$str);
                    // PDO::quote returns quoted string like 'abc', so strip first and last char
                    if (strlen($q) >= 2 && $q[0] === "'" && $q[strlen($q)-1] === "'") {
                        return substr($q, 1, -1);
                    }
                    return $q;
                } catch (Exception $e) {
                    return addslashes((string)$str);
                }
            }

            public function set_charset($cs) {
                // PDO already configured via DSN; noop for compatibility
                return true;
            }

            public function close() {
                $this->pdo = null;
            }
        };

    } catch (Exception $e) {
        die("Koneksi gagal (PDO): " . $e->getMessage());
    }

} else {
    die("Koneksi gagal: ekstensi 'mysqli' dan 'PDO' tidak ditemukan. Aktifkan ekstensi mysqli atau PDO di php.ini dan restart server.");
}

// Expose $conn globally as before
return;
?>