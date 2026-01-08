<?php
session_start();
include "../config/db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
  $u=$_POST["username"];
  $p=hash("sha256",$_POST["password"]);
  $q=$conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");
  if($q->num_rows==1){
    $_SESSION["admin"]=$u;
    header("Location: dashboard.php");
  } else {
    $error = "Username au Password sio sahihi";
  }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>SGC | Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .login-container { max-width: 400px; margin: 100px auto; }
        .card { border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="card p-4">
                <h2 class="text-center mb-4">SGC Admin Panel</h2>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Ingiza username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Ingiza password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="text-center mt-3">
                    <small>Username: admin | Password: admin123</small>
                </p>
            </div>
        </div>
    </div>
</body>
</html>