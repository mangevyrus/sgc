<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGC | Smart Generation Company</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand logo-container" href="index.php">
                <!-- Logo -->
                <?php if(file_exists('images/logos/logo.png')): ?>
                    <img src="images/logos/logo.png" alt="SGC Logo" height="50">
                <?php else: ?>
                    <div class="logo-fallback">SGC</div>
                <?php endif; ?>
                
                <div class="logo-text">
                    <span>S</span>MART <span>G</span>ENERATION <span>C</span>OMPANY
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                           href="index.php">
                            <i class="bi bi-house"></i> Nyumbani
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" 
                           href="about.php">
                            <i class="bi bi-info-circle"></i> Kuhusu Sisi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" 
                           href="projects.php">
                            <i class="bi bi-images"></i> Miradi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" 
                           href="contact.php">
                            <i class="bi bi-telephone"></i> Mawasiliano
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-custom btn-primary-custom ms-2" 
                           href="contact.php">
                            <i class="bi bi-chat-dots"></i> Omba Usaidizi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Add spacing for fixed navbar -->
    <div style="height: 80px;"></div>