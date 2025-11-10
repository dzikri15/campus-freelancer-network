<?php
require_once __DIR__ . '/config.php';

header('Content-Type: text/plain; charset=utf-8');
$out = [];

// PHP runtime info
$out[] = 'PHP version: ' . phpversion();
$out[] = 'SAPI: ' . php_sapi_name();

// Connection object
if (!isset($conn)) {
    $out[] = 'ERROR: $conn is not set (config.php did not create a $conn variable).';
    echo implode("\n", $out);
    exit;
}

$out[] = 'Connection variable type: ' . gettype($conn);
if (is_object($conn)) {
    $out[] = 'Connection class: ' . get_class($conn);
}

// Check for mysqli-style properties
if (isset($conn->connect_error) && $conn->connect_error) {
    $out[] = 'Connection error: ' . $conn->connect_error;
} else {
    $out[] = 'No connect_error reported.';
}

// Try a simple query
$sql = "SELECT 1 as ok";
$res = @($conn->query($sql));
if ($res === false || $res === null) {
    $err = isset($conn->error) ? $conn->error : 'unknown';
    $out[] = "Query failed. conn->error: " . $err;
} else {
    // result may be a mysqli_result-like object or a PDOStatement wrapper
    $out[] = 'Query executed successfully.';
    if (is_object($res)) {
        if (method_exists($res, 'fetch_assoc')) {
            $row = $res->fetch_assoc();
            $out[] = 'fetch_assoc returned: ' . json_encode($row);
        } elseif (method_exists($res, 'fetch')) {
            /* @var PDOStatement $res */
            
            $out[] = 'PDO fetch returned: ' . json_encode($row);
        } else {
            $out[] = 'Result object has no fetch methods; class=' . get_class($res);
        }
        if (isset($res->num_rows)) {
            $out[] = 'num_rows: ' . $res->num_rows;
        }
    } else {
        // non-selects may return TRUE
        $out[] = 'Query returned non-object (likely boolean): ' . var_export($res, true);
    }
}

echo implode("\n", $out);
