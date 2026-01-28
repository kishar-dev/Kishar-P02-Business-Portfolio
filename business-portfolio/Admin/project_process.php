<?php
session_start();
include "../backend/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$title = $_POST['title'];
$description = $_POST['description'];

$imageName = time() . "_" . $_FILES['image']['name'];
$targetPath = "../images/projects/" . $imageName;

move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);

$query = "INSERT INTO projects (title, description, image)
          VALUES ('$title', '$description', '$imageName')";

mysqli_query($conn, $query);

header("Location: projects_list.php");
exit();
?>
