<?php
require 'db.php';

// handle delete if requested via GET (id present)
if (isset($_GET['cmd']) && $_GET['cmd'] === 'del' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // prepared delete
    $stmt = $conn->prepare("DELETE FROM Employee WHERE employeeId = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    // redirect to avoid re-submission on reload
    header('Location: listemployees.php');
    exit;
}

// fetch all employees
$result = $conn->query("SELECT employeeId, fname, surname, height FROM Employee ORDER BY employeeId ASC");

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Employee list</title></head>
<body>
  <a href="addemployee.html">Add new Employee</a>
  <h3>Employees</h3>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>First Name</th><th>Surname</th><th>Height</th><th>Actions</th></tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['employeeId']) ?></td>
        <td><?= htmlspecialchars($row['fname']) ?></td>
        <td><?= htmlspecialchars($row['surname']) ?></td>
        <td><?= htmlspecialchars($row['height']) ?></td>
        <td>
          <a href="editemployees.php?id=<?= urlencode($row['employeeId']) ?>">Edit</a>
          &nbsp;|&nbsp;
          <a href="listemployees.php?cmd=del&id=<?= urlencode($row['employeeId']) ?>"
             onclick="return confirm('Delete employee #<?= htmlspecialchars($row['employeeId']) ?>?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
