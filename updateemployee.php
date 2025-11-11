<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['employeeId'] ?? 0);
    $fname = trim($_POST['fname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $height = isset($_POST['height']) && $_POST['height'] !== '' ? (int)$_POST['height'] : null;

    $sql = "UPDATE Employee SET fname = ?, surname = ?, height = ? WHERE employeeId = ?";
    $stmt = $conn->prepare($sql);
    // bind height as integer (if null set to NULL by using NULL coalescing)
    // simplest: cast null to 0 if you don't care. We'll pass actual integer and store 0 if empty.
    if ($height === null) { $height = 0; } // lab-friendly approach
    $stmt->bind_param('ssii', $fname, $surname, $height, $id);
    $stmt->execute();
    $stmt->close();

    header('Location: listemployees.php');
    exit;
}
?>
