<?php
include 'dbconn.php';

// handle delete (via GET for simplicity) - uses prepared statement
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) {
        $stmt = $mysqli->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: index.php?msg=deleted");
    exit;
}
