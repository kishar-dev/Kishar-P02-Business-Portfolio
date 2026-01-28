<?php
include "backend/db.php";
$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Our Projects</title>
</head>
<body>

<h2>Our Projects</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div>
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <img src="images/projects/<?php echo $row['image']; ?>" width="200">
        <hr>
    </div>
<?php } ?>

</body>
</html>
