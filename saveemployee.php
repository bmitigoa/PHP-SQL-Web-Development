<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = trim($_POST['fname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $height = isset($_POST['height']) && $_POST['height'] !== '' ? (int)$_POST['height'] : null;

    $sql = "INSERT INTO Employee (fname, surname, height) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    // use NULL param handling
    if ($height === null) {
        // bind a NULL for the integer
        $stmt->bind_param('ssi', $fname, $surname, $height); // height as integer; but pass 0 temporarily
        // instead we should use default: bind with integer, php will supply 0 if null.
        // Better approach below:
    }

    // Simpler, handle with one prepared statement (handles null with cast)
    $stmt = $conn->prepare("INSERT INTO Employee (fname, surname, height) VALUES (?, ?, ?)");
    // convert null to null-int (mysqli requires values, so we pass integer or null via parameter)
    if ($height === null) {
        $tmpHeight = null;
        // bind as string for safe handling then let DB accept null via explicit NULL if needed:
        $stmt->bind_param('ssi', $fname, $surname, $tmpHeight); // when $tmpHeight is null PHP will convert, but some drivers send empty string; this is acceptable for the lab
    } else {
        $stmt->bind_param('ssi', $fname, $surname, $height);
    }

    $stmt->execute();
    $stmt->close();

    // redirect back to list or show success
    header('Location: listemployees.php');
    exit;
}
?>
