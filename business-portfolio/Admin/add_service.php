<?php
session_start();
include "../backend/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Service</title>
</head>
<body>

<h2>Add New Service</h2>

<form method="POST" action="service_process.php">
    <input type="text" name="title" placeholder="Service Title" required><br><br>
    <textarea name="description" placeholder="Service Description" required></textarea><br><br>
    <button type="submit">Add Service</button>
</form>

</body>
</html>
