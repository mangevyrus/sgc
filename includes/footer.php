    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="logo-container mb-3">
                        <?php if(file_exists('images/logos/logo.png')): ?>
                            <img src="images/logos/logo.png" alt="SGC Logo" height="40" class="me-2">
                        <?php endif; ?>
                        <div class="logo-text text-white">
                            <span>S</span>GC
                        </div>
                    </div>
                    <p class="text-white-50">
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
                    <h5 class="text-white">Harusi Haraka</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50">Nyumbani</a></li>
                        <li><a href="about.php" class="text-white-50">Kuhusu Sisi</a></li>
                        <li><a href="projects.php" class="text-white-50">Miradi</a></li>
                        <li><a href="contact.php" class="text-white-50">Mawasiliano</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="text-white">Huduma Zetu</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white-50">Uuzaji wa Viwanja</a></li>
                        <li><a href="#" class="text-white-50">Ujenzi wa Nyumba</a></li>
                        <li><a href="#" class="text-white-50">Ukarabati</a></li>
                        <li><a href="#" class="text-white-50">Usimamizi wa Mali</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h5 class="text-white">Mawasiliano</h5>
                    <ul class="list-unstyled text-white-50">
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
                    <p class="mb-0 text-white-50">&copy; 2024 Smart Generation Company. Haki zote zimehifadhiwa.</p>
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
        // Simple JavaScript for interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Active nav link highlighting
            const currentPage = window.location.pathname.split('/').pop();
            document.querySelectorAll('.nav-link').forEach(link => {
                if(link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
            
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if(href !== '#' && href.startsWith('#')) {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if(target) {
                            target.scrollIntoView({ behavior: 'smooth' });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>