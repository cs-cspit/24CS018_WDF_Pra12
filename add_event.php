<?php
include 'db_connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    if ($conn->query("INSERT INTO events (name, date, description, status) VALUES ('$name','$date','$description','$status')")) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Event</title></head>
<body>
<h2>Add Event</h2>
<form method="POST">
Name: <input type="text" name="name" required><br><br>
Date: <input type="date" name="date" required><br><br>
Description: <textarea name="description"></textarea><br><br>
Status:
<select name="status">
<option value="open">Open</option>
<option value="closed">Closed</option>
</select><br><br>
<input type="submit" value="Add Event">
</form>
<a href="index.php">Back to List</a>
</body>
</html>
