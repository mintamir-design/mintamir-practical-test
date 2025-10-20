$res = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Records</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Student Records</h2>
<table border="1" cellpadding="8" style="margin:auto; border-collapse:collapse;">
<tr>
<th>Name</th>
<th>Year</th>
<th>Dept</th>
<th>Phone</th>
<th>Address</th>
<th>Action</th>
</tr>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['student_name']); ?></td>
<td><?= $r['academic_year']; ?></td>
<td><?= htmlspecialchars($r['department']); ?></td>
<td><?= htmlspecialchars($r['phone_number']); ?></td>
<td><?= htmlspecialchars($r['address']); ?></td>
<td>
<a href="delete.php?id=<?= $r['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<br>
<a class="view-btn" href="index.html">+ Add New Student</a>
</body>
</html>