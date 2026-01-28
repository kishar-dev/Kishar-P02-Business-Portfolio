<?php
session_start();
include "../backend/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$title = $_POST['title'];
$description = $_POST['description'];

$query = "INSERT INTO services (title, description)
          VALUES ('$title', '$description')";

mysqli_query($conn, $query);

header("Location: services_list.php");
exit();
?>
