<?php
require_once 'config.php';

// Accept POST id (or GET as fallback)
$rawId = $_POST['id'] ?? $_GET['id'] ?? null;
if ($rawId === null || !is_numeric($rawId)) {
    header('Location: database.php?deleted=0&error=invalid_id');
    exit;
}

$id = (int)$rawId;

// fetch photo name
$photo = '';
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = $conn->prepare('SELECT photo FROM freelancers WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $photo = $row['photo'] ?? '';
        $stmt->close();
    }
} else {
    $res = $conn->query("SELECT photo FROM freelancers WHERE id = " . (int)$id . " LIMIT 1");
    if ($res && method_exists($res, 'fetch_assoc')) {
        $row = $res->fetch_assoc();
        $photo = $row['photo'] ?? '';
    }
}

// delete row
$success = false;
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = $conn->prepare('DELETE FROM freelancers WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) $success = true;
        $stmt->close();
    }
} else {
    $ok = $conn->query("DELETE FROM freelancers WHERE id = " . (int)$id);
    if ($ok === true) $success = true;
}

if ($success) {
    if (!empty($photo)) {
        $path = __DIR__ . '/data/uploads/' . basename($photo);
        if (file_exists($path)) @unlink($path);
    }
    if (isset($conn) && method_exists($conn, 'close')) $conn->close();
    header('Location: database.php?deleted=1');
    exit;
} else {
    if (isset($conn) && method_exists($conn, 'close')) $conn->close();
    header('Location: database.php?deleted=0');
    exit;
}

?>