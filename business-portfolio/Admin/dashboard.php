<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
<h1>Welcome Admin</h1>
<p><a href="messages.php">View Contact Messages</a></p>
<p><a href="services_list.php">Manage Services</a></p>
<p><a href="projects_list.php">Manage Projects</a></p>
<p>Dashboard loaded successfully.</p>
<a href="logout.php">Logout</a>
</body>
</html>
