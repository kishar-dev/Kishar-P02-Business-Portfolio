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
    <title>Add Project</title>
</head>
<body>

<h2>Add New Project</h2>

<form method="POST" action="project_process.php" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Project Title" required><br><br>
    <textarea name="description" placeholder="Project Description" required></textarea><br><br>
    <input type="file" name="image" required><br><br>
    <button type="submit">Add Project</button>
</form>

</body>
</html>
