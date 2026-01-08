<?php
session_start();
include "../config/db.php";
if(!isset($_SESSION["admin"])) header("Location: login.php");
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>SGC | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-speedometer2"></i> SGC Dashboard
            </a>
            <div class="d-flex">
                <a href="upload.php" class="btn btn-success btn-sm me-2">
                    <i class="bi bi-plus-circle"></i> Upload
                </a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="mb-4">Projects Management</h3>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Picha</th>
                        <th>Maelezo</th>
                        <th>Tarehe</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM projects ORDER BY id DESC");
                    $count = 1;
                    while($r = $res->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td>
                            <img src="../uploads/<?php echo $r['image']; ?>" 
                                 class="img-thumbnail" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        </td>
                        <td><?php echo htmlspecialchars($r['description']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($r['created_at'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $r['id']; ?>" 
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="delete.php?id=<?php echo $r['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Unahakika unataka kufuta?')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>