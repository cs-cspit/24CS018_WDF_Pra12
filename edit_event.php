<?php
include 'db_connect.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM events WHERE id=$id");
$row = $res->fetch_assoc();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    if ($conn->query("UPDATE events SET name='$name', date='$date', description='$description', status='$status' WHERE id=$id")) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Event</title></head>
<body>
<h2>Edit Event</h2>
<form method="POST">
Name: <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>
Date: <input type="date" name="date" value="<?php echo $row['date']; ?>" required><br><br>
Description: <textarea name="description"><?php echo $row['description']; ?></textarea><br><br>
Status:
<select name="status">
<option value="open" <?php if($row['status']=='open') echo 'selected'; ?>>Open</option>
<option value="closed" <?php if($row['status']=='closed') echo 'selected'; ?>>Closed</option>
</select><br><br>
<input type="submit" value="Update Event">
</form>
<a href="index.php">Back to List</a>
</body>
</html>
