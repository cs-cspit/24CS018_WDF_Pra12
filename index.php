<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM events ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Event Manager</title>
</head>
<body>
<h2>Event List</h2>
<a href="add_event.php">Add Event</a>
<table border="1" cellpadding="8">
<tr><th>ID</th><th>Name</th><th>Date</th><th>Description</th><th>Status</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo ucfirst($row['status']); ?></td>
<td>
<a href="edit_event.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_event.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
