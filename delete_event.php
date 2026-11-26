<?php
// delete_event.php - Delete event
require_once "db.php";

// Get event id from URL
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

// Delete event from database
if ($id > 0) {
    $sql = "DELETE FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to dashboard
header("Location: dashboard.php?msg=deleted");
exit;