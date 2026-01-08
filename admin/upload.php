<?php
session_start();
include "../config/db.php";
if(!isset($_SESSION["admin"])) header("Location: login.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $desc = $_POST["description"];
    $img = $_FILES["image"]["name"];
    $tmp_name = $_FILES["image"]["tmp_name"];
    $upload_dir = "../uploads/";
    
    // Debug: Check if uploads directory exists
    if (!is_dir($upload_dir)) {
        die("Error: Uploads directory does not exist at: " . realpath($upload_dir));
    }
    
    // Debug: Check if directory is writable
    if (!is_writable($upload_dir)) {
        die("Error: Uploads directory is not writable. Permissions: " . decoct(fileperms($upload_dir)));
    }
    
    // Debug: Show file info
    echo "<pre>";
    echo "File name: " . $img . "\n";
    echo "Temp name: " . $tmp_name . "\n";
    echo "Upload dir: " . realpath($upload_dir) . "\n";
    echo "File size: " . $_FILES["image"]["size"] . "\n";
    echo "File error: " . $_FILES["image"]["error"] . "\n";
    echo "</pre>";
    
    // Validate file type
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    
    if(in_array($ext, $allowed)){
        // Create full path
        $target_file = $upload_dir . basename($img);
        
        // Check if file already exists
        if (file_exists($target_file)) {
            $img = time() . "_" . $img;
            $target_file = $upload_dir . $img;
        }
        
        // Try to move uploaded file
        if(move_uploaded_file($tmp_name, $target_file)){
            echo "<p>File uploaded successfully to: " . $target_file . "</p>";
            
            // Save to database
            $stmt = $conn->prepare("INSERT INTO projects(image,description) VALUES(?,?)");
            $stmt->bind_param("ss", $img, $desc);
            
            if($stmt->execute()){
                echo "<p>Project saved to database!</p>";
                header("Location: dashboard.php");
                exit();
            } else {
                echo "<p>Database error: " . $conn->error . "</p>";
            }
        } else {
            echo "<p>Failed to move uploaded file. Check permissions!</p>";
            echo "<p>Error: " . error_get_last()['message'] . "</p>";
        }
    } else {
        $error = "Faili la aina hiyo haliruhusiwi. Tumia jpg, png au gif tu.";
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Upload Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">SGC Admin</a>
            <a href="dashboard.php" class="btn btn-light btn-sm">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-cloud-upload"></i> Upload Project</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Chagua Picha</label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                                <small class="text-muted">Ruhusiwa: JPG, PNG, GIF (Max: 5MB)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Maelezo ya Project</label>
                                <textarea name="description" class="form-control" rows="4" 
                                          placeholder="Andika maelezo ya project..." required></textarea>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-upload"></i> Upload Project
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