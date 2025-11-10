<?php
require_once __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');

if (!isset($conn)) {
    echo "ERROR: no DB connection (check config.php)\n";
    exit;
}

function runQuery($conn, $sql) {
    $res = @$conn->query($sql);
    if ($res === false || $res === null) {
        $err = isset($conn->error) ? $conn->error : 'unknown';
        echo "QUERY ERROR: $err\n\n";
        return null;
    }
    return $res;
}

echo "-- SHOW CREATE TABLE freelancers --\n\n";
$res = runQuery($conn, "SHOW CREATE TABLE freelancers");
if ($res) {
    // mysqli_result-like or wrapper
    if (is_object($res) && method_exists($res, 'fetch_assoc')) {
        $row = $res->fetch_assoc();
        // For mysqli SHOW CREATE TABLE returns array with 'Create Table'
        if (isset($row['Create Table'])) {
            echo $row['Create Table'] . "\n";
        } else {
            // sometimes wrapper returns numeric keys
            $cols = array_values($row);
            echo implode("\n", $cols) . "\n";
        }
    } else {
        // non-object result (unlikely for SHOW CREATE TABLE)
        echo var_export($res, true) . "\n";
    }
}

echo "\n-- CHECK CONSTRAINT DETAILS (information_schema) --\n\n";
$dbname = getenv('DB_NAME') ?: 'campus_freelancer';
$sql = "SELECT tc.CONSTRAINT_NAME, cc.CHECK_CLAUSE
FROM information_schema.table_constraints tc
LEFT JOIN information_schema.check_constraints cc ON tc.CONSTRAINT_NAME = cc.CONSTRAINT_NAME AND tc.CONSTRAINT_SCHEMA = cc.CONSTRAINT_SCHEMA
WHERE tc.TABLE_SCHEMA = '" . addslashes($dbname) . "' AND tc.TABLE_NAME = 'freelancers' AND tc.CONSTRAINT_TYPE = 'CHECK'";

$res2 = runQuery($conn, $sql);
if ($res2) {
    if (is_object($res2) && method_exists($res2, 'fetch_assoc')) {
        while ($r = $res2->fetch_assoc()) {
            echo "Constraint: " . ($r['CONSTRAINT_NAME'] ?? '(unknown)') . "\n";
            echo "Clause: " . ($r['CHECK_CLAUSE'] ?? '(none)') . "\n\n";
        }
    } else {
        echo "Result: " . var_export($res2, true) . "\n";
    }
}

echo "\n-- End --\n";

?>