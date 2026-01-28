<?php
include "backend/db.php";
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Our Services</title>
</head>
<body>

<h2>Our Services</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <h3><?php echo $row['title']; ?></h3>
    <p><?php echo $row['description']; ?></p>
    <hr>
<?php } ?>

</body>
</html>
