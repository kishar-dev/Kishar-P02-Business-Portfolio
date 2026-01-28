<?php
session_start();
include "../backend/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Projects</title>
</head>
<body>

<h2>Projects List</h2>

<a href="add_project.php">+ Add Project</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>Title</th>
    <th>Description</th>
    <th>Image</th>
    <th>Date</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td>
        <img src="../images/projects/<?php echo $row['image']; ?>" width="100">
    </td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
