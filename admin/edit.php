<?php
session_start();
include "../config/db.php";
if(!isset($_SESSION["admin"])) header("Location: login.php");

$id = $_GET["id"];
$data = $conn->query("SELECT * FROM projects WHERE id=$id")->fetch_assoc();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $desc = $_POST["description"];
    
    if(!empty($_FILES["image"]["name"])){
        // Delete old image
        if(file_exists("../uploads/" . $data['image'])){
            unlink("../uploads/" . $data['image']);
        }
        
        // Upload new image
        $img = $_FILES["image"]["name"];
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)){
            move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $img);
            $conn->query("UPDATE projects SET image='$img', description='$desc' WHERE id=$id");
            header("Location: dashboard.php");
        } else {
            $error = "Faili la aina hiyo haliruhusiwi.";
        }
    } else {
        $conn->query("UPDATE projects SET description='$desc' WHERE id=$id");
        header("Location: dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-warning">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">SGC Admin</a>
            <a href="dashboard.php" class="btn btn-dark btn-sm">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Project</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="post" enctype="multipart/form-data">
                            <div class="text-center mb-3">
                                <img src="../uploads/<?php echo $data['image']; ?>" 
                                     class="img-thumbnail" 
                                     style="max-width: 200px;">
                                <p class="text-muted mt-2">Picha ya sasa</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Badilisha Picha (Optional)</label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                                <small class="text-muted">Acha tupu kama hutaki kubadilisha picha</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Maelezo ya Project</label>
                                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($data['description']); ?></textarea>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save"></i> Save Changes
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>