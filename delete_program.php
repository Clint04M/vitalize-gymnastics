<?php

require_once __DIR__ . "/inc/logic.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    
    $stmt = $conn->prepare("DELETE FROM programs WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        set_message('success', 'Program deleted successfully.');
    } else {
        set_message('error', 'Error deleting program.');
    }
    $stmt->close();
}

header("Location: program_listing.php"); 
exit;
?>