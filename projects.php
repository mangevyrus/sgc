<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
 <?php include "includes/header.php"; ?>
    
<div class="container">
<h2 class="text-center my-4">Miradi Yetu</h2>
<div class="row">

<?php
$res = $conn->query("SELECT * FROM projects ORDER BY id DESC");
while($r = $res->fetch_assoc()){
?>
<div class="col-md-4 mb-3">
<img src="uploads/<?php echo $r['image']; ?>" class="img-fluid rounded">
<p><?php echo $r['description']; ?></p>
</div>
<?php } ?>

</div>
</div>
<?php include "includes/footer.php"; ?>
</body>
</html>
