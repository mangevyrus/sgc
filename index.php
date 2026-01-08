<?php
// Start session and include database connection
session_start();
include 'config/db.php';
?>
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
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Custom Logo Styling */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-text {
            font-weight: 700;
            color: #2c3e50;
        }
        
        .logo-text span {
            color: #007bff;
        }
        
        /* Hero Section Enhancement */
        .hero-badge {
            background: rgba(0, 123, 255, 0.2);
            color: #007bff;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        /* Stats Counter */
        .stat-card {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: #007bff;
            line-height: 1;
        }
        
        /* Testimonial */
        .testimonial-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            position: relative;
        }
        
        .testimonial-card:before {
            content: '"';
            font-size: 5rem;
            color: #007bff;
            opacity: 0.2;
            position: absolute;
            top: -20px;
            left: 20px;
        }
        
        .client-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #007bff;
        }
        
        /* Project Image Fallback */
        .project-img-fallback {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #007bff, #0056b3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <!-- Logo Area -->
            <a class="navbar-brand logo-container" href="index.php">
                <!-- Logo - Kama una logo file -->
                <?php if(file_exists('images/logos/logo.png')): ?>
                    <img src="images/logos/logo.png" alt="SGC Logo" height="50">
                <?php else: ?>
                    <div class="logo-text">
                        <span>S</span>MART <span>G</span>ENERATION <span>C</span>OMPANY
                    </div>
                <?php endif; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house"></i> Nyumbani
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">
                            <i class="bi bi-info-circle"></i> Kuhusu Sisi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="projects.php">
                            <i class="bi bi-images"></i> Miradi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">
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

    <!-- Hero Section -->
    <section class="hero-section mt-5 pt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="hero-badge">
                        <i class="bi bi-award"></i> #1 Tanzania
                    </span>
                    <h1 class="display-4 fw-bold mb-4">
                        Viwanja Bora & Nyumba Za Kisasa
                    </h1>
                    <p class="lead mb-4">
                        Tunakuza ndoto zako za umiliki wa nyumba. Kuanzia viwanja bora hadi 
                        ujenzi wa nyumba za kisasa, tunakupa suluhisho kamili.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="projects.php" class="btn btn-light btn-custom">
                            <i class="bi bi-eye"></i> Angalia Miradi
                        </a>
                        <a href="contact.php" class="btn btn-outline-light btn-custom">
                            <i class="bi bi-chat"></i> Wasiliana Nasi
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                             alt="Modern House" class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Huduma Zetu</h2>
                <p class="text-muted">Tunakupa huduma bora katika sekta ya mali isiyohamishika</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card p-4">
                        <div class="service-icon text-center">
                            <i class="bi bi-map"></i>
                        </div>
                        <h4 class="fw-bold">Uuzaji wa Viwanja</h4>
                        <p class="text-muted">
                            Viwanja vilivyokubaliwa na serikali, vyenye hati miliki na mpangilio 
                            mzuri katika maeneo bora.
                        </p>
                        <a href="#" class="btn btn-outline-primary">Soma Zaidi</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="service-card p-4">
                        <div class="service-icon text-center">
                            <i class="bi bi-house"></i>
                        </div>
                        <h4 class="fw-bold">Ujenzi wa Nyumba</h4>
                        <p class="text-muted">
                            Ujenzi wa nyumba za kisasa kuanzia design, uzinduzi hadi ukamilishaji 
                            wa mradi mzima.
                        </p>
                        <a href="#" class="btn btn-outline-primary">Soma Zaidi</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="service-card p-4">
                        <div class="service-icon text-center">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <h4 class="fw-bold">kutoa elimu juu ya umiliki wa ardhi</h4>
                        <p class="text-muted">
                           tunatoa elimu juu ya umiliki wa ardhi na umuhimu wake kwa jamii yetu ili
                           kuhamasisha umiliki salama wa ardhi.
                        </p>
                        <a href="#" class="btn btn-outline-primary">Soma Zaidi</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Miradi Iliyokwisha</h2>
                <p class="text-muted">Angalia baadhi ya miradi yetu iliyokamilika</p>
            </div>
            
            <div class="row g-4">
                <?php
                // Show 3 featured projects
                $featured = $conn->query("SELECT * FROM projects ORDER BY id DESC LIMIT 3");
                
                if($featured->num_rows > 0):
                    while($project = $featured->fetch_assoc()):
                        $image_path = "uploads/" . $project['image'];
                        $full_path = $_SERVER['DOCUMENT_ROOT'] . "/sgc/" . $image_path;
                ?>
                <div class="col-md-4">
                    <div class="project-card">
                        <?php if(file_exists($full_path) && !empty($project['image'])): ?>
                            <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                 class="project-img" 
                                 alt="<?php echo htmlspecialchars($project['description']); ?>">
                        <?php else: ?>
                            <div class="project-img-fallback">
                                <i class="bi bi-house" style="font-size: 4rem;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="p-3">
                            <h5>Mradi wa Nyumba</h5>
                            <p class="text-muted">
                                <?php 
                                $description = htmlspecialchars($project['description']);
                                if(strlen($description) > 100) {
                                    echo substr($description, 0, 100) . '...';
                                } else {
                                    echo $description;
                                }
                                ?>
                            </p>
                            <a href="projects.php" class="btn btn-sm btn-primary">
                                <i class="bi bi-arrow-right"></i> Angalia Zaidi
                            </a>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Hakuna miradi bado. Tunaongoza mradi wako wa kwanza!
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="projects.php" class="btn btn-primary btn-custom">
                    <i class="bi bi-grid-3x3-gap"></i> Angalia Miradi Yote
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">50+</div>
                        <p class="mb-0">Miradi Imekamilika</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">200+</div>
                        <p class="mb-0">Wateja Waliostarehe</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">15+</div>
                        <p class="mb-0">Miaka ya Uzoefu</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <p class="mb-0">Huduma ya Wateja</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Wateja Wanachosema</h2>
                <p class="text-muted">Usikilize kutoka kwa wateja wetu walioridhika</p>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <p class="mb-3">
                            "SGC walinisaidia kupata kiwanja kizuri na wenye hati miliki. 
                            Huduma yao ilikuwa bora na walinifuata hatua kwa hatua."
                        </p>
                        <div class="d-flex align-items-center">
                            <img src="" 
                                 class="client-img me-3" alt="img">
                            <div>
                                <h6 class="mb-0">John Steven</h6>
                                <small class="text-muted">Mteja, Dar es Salaam</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <p class="mb-3">
                            "Nyumba yangu ilijengwa kwa wakati na ubora. Wafanyakazi wao 
                            ni wataalam na wenye uzoefu. Ningewapendekeza kwa mtu yeyote."
                        </p>
                        <div class="d-flex align-items-center">
                            <img src="" 
                                 class="client-img me-3" alt="Client">
                            <div>
                                <h6 class="mb-0">Rehema Mange</h6>
                                <small class="text-muted">Mmiliki wa Nyumba, Smart City</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <p class="mb-3">
                            "Nilijenga nyumba ya biashara kupitia SGC. Ufanisi wao na 
                            usimamizi mzuri wa mradi ulinifanya nifikie malengo yangu."
                        </p>
                        <div class="d-flex align-items-center">
                            <img src="" 
                                 class="client-img me-3" alt="image">
                            <div>
                                <h6 class="mb-0">Mr Ochali</h6>
                                <small class="text-muted">Mfanya Biashara, Mwanza</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5">
        <div class="container">
            <div class="contact-cta text-center">
                <h2 class="fw-bold mb-3">Tayari Kuanzisha Mradi Wako?</h2>
                <p class="mb-4">Wasiliana nasi leo na upate ushauri wa bure</p>
                <a href="contact.php" class="btn btn-light btn-custom">
                    <i class="bi bi-calendar-check"></i> Panga Mkutano
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="logo-container mb-3">
                        <div class="logo-text text-white">
                            <span>S</span>GC
                        </div>
                    </div>
                    <p>
                        Smart Generation Company inajihusisha na uuzaji wa viwanja 
                        na ujenzi wa nyumba za kisasa nchini Tanzania.
                    </p>
                    <div class="social-links">
                        <a href="#" class="text-white me-3">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="text-white me-3">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="text-white me-3">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="text-white">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Harusi Haraka</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50">Nyumbani</a></li>
                        <li><a href="about.html" class="text-white-50">Kuhusu Sisi</a></li>
                        <li><a href="projects.php" class="text-white-50">Miradi</a></li>
                        <li><a href="contact.php" class="text-white-50">Mawasiliano</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Huduma Zetu</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50">Uuzaji wa Viwanja</a></li>
                        <li><a href="#" class="text-white-50">Ujenzi wa Nyumba</a></li>
                        <li><a href="#" class="text-white-50">Ukarabati</a></li>
                        <li><a href="#" class="text-white-50">Usimamizi wa Mali</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h5>Mawasiliano</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-geo-alt"></i>
                            <span class="ms-2">Dar es Salaam, Tanzania</span>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-telephone"></i>
                            <span class="ms-2">+255 672 344 564</span>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-envelope"></i>
                            <span class="ms-2">smartgenerationt.t@gmail.com</span>
                        </li>
                        <li>
                            <i class="bi bi-clock"></i>
                            <span class="ms-2">08:00 - 17:00</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="bg-white">
            
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 Smart Generation Company. Haki zote zimehifadhiwa.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="admin/login.php" class="text-white-50">Admin Panel</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float -->
    <a href="https://wa.me/255672344564" class="whatsapp-float" target="_blank">
        <i class="bi bi-whatsapp"></i> Tupe Ujumbe
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        // Counter animation (simple version)
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target + "+";
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current) + "+";
                }
            }, 20);
        }

        // Initialize counters when in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('.stat-number');
                    counters.forEach(counter => {
                        const target = parseInt(counter.textContent);
                        animateCounter(counter, target);
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const statsSection = document.querySelector('.bg-primary');
            if(statsSection) {
                observer.observe(statsSection);
            }
            
            // Highlight active nav link
            const currentPage = location.pathname.split('/').pop();
            document.querySelectorAll('.nav-link').forEach(link => {
                if(link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>