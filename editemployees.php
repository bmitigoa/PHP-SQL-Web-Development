<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header('Location: listemployees.php');
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT employeeId, fname, surname, height FROM Employee WHERE employeeId = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$employee = $res->fetch_assoc();
$stmt->close();

if (!$employee) {
    echo "Employee not found.";
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Employee</title></head>
<body>
  <a href="listemployees.php">Back to list</a>
  <h3>Edit Employee #<?= htmlspecialchars($employee['employeeId']) ?></h3>
  <form action="updateemployee.php" method="post">
    <input type="hidden" name="employeeId" value="<?= htmlspecialchars($employee['employeeId']) ?>">
    First name: <input type="text" name="fname" value="<?= htmlspecialchars($employee['fname']) ?>" required><br>
    Surname: <input type="text" name="surname" value="<?= htmlspecialchars($employee['surname']) ?>" required><br>
    Height: <input type="number" name="height" value="<?= htmlspecialchars($employee['height']) ?>"><br>
    <input type="submit" value="Update">
  </form>
</body>
</html>
