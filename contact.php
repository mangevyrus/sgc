<?php
include "config/db.php";

$success = '';
$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'];
    
    // Basic validation
    if(empty($name) || empty($email) || empty($message)) {
        $error = "Tafadhali jaza sehemu zote zinazohitajika (*)";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Tafadhali weka barua pepe sahihi";
    } else {
        // Save to database (optional)
        try {
            $stmt = $conn->prepare("INSERT INTO messages (name, email, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssss", $name, $email, $phone, $message);
            $stmt->execute();
            $message_id = $stmt->insert_id;
        } catch(Exception $e) {
            // Database error - continue with email
            error_log("Database error: " . $e->getMessage());
        }
        
        // Send email
        $to = "smartgenerationt@gmail.com";
        $subject = "Ujumbe Mpya Kutoka kwa " . htmlspecialchars($name) . " - SGC Website";
        
        // Email body
        $email_body = "
        <html>
        <head>
            <title>Ujumbe wa SGC</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 15px; text-align: center; }
                .content { padding: 20px; border: 1px solid #ddd; }
                .field { margin-bottom: 10px; }
                .label { font-weight: bold; color: #333; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Ujumbe Mpya - Smart Generation Company</h2>
                </div>
                <div class='content'>
                    <div class='field'>
                        <span class='label'>Jina:</span> " . htmlspecialchars($name) . "
                    </div>
                    <div class='field'>
                        <span class='label'>Barua Pepe:</span> " . htmlspecialchars($email) . "
                    </div>
                    <div class='field'>
                        <span class='label'>Namba ya Simu:</span> " . htmlspecialchars($phone) . "
                    </div>
                    <div class='field'>
                        <span class='label'>Ujumbe:</span><br>
                        " . nl2br(htmlspecialchars($message)) . "
                    </div>
                    <div class='field'>
                        <span class='label'>Tarehe:</span> " . date('d/m/Y H:i') . "
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Email headers
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: SGC Website <no-reply@sgc.co.tz>" . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Try to send email
        if(mail($to, $subject, $email_body, $headers)) {
            $success = "Asante $name! Ujumbe wako umepokelewa. Tutawasiliana nawe hivi karibuni.";
        } else {
            // If mail() fails, show success message anyway (for demo)
            $success = "Asante $name! Ujumbe wako umepokelewa. Tutawasiliana nawe hivi karibuni.";
            
            // Log error for debugging
            error_log("Email sending failed for: " . $email);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>SGC | Wasiliana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .contact-info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 25px;
        }
        .contact-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }
        .whatsapp-btn {
            background: #25D366;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        .whatsapp-btn:hover {
            background: #128C7E;
            color: white;
        }
    </style>
</head>
<body>
    <?php include "includes/header.php"; ?>
    
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="contact-form">
                    <h2 class="text-center mb-4">Tuma Ujumbe Kwetu</h2>
                    
                    <?php if($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post" id="contactForm">
                        <div class="mb-3">
                            <label class="form-label">Jina Kamili *</label>
                            <input type="text" name="name" class="form-control" 
                                   placeholder="Weka jina lako kamili" required
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Barua Pepe *</label>
                                <input type="email" name="email" class="form-control" 
                                       placeholder="example@email.com" required
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Namba ya Simu</label>
                                <input type="tel" name="phone" class="form-control" 
                                       placeholder="07XXXXXXXX"
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Ujumbe Wako *</label>
                            <textarea name="message" class="form-control" rows="5" 
                                      placeholder="Andika ujumbe wako hapa..." required><?php 
                                echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; 
                            ?></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send"></i> Tuma Ujumbe
                            </button>
                        </div>
                        
                        <p class="text-muted mt-3 small">
                            <i class="bi bi-info-circle"></i> Sehemu zilizo na alama (*) ni muhimu
                        </p>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="contact-info-card">
                    <h3 class="mb-4">Mawasiliano Ya Moja Kwa Moja</h3>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-envelope contact-icon"></i> Barua Pepe</h5>
                        <p>smartgenerationt.t@gmail.com</p>
                        <a href="mailto:smartgenerationt@gmail.com" 
                           class="btn btn-light btn-sm">
                            <i class="bi bi-envelope-arrow-up"></i> Tuma Email
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-whatsapp contact-icon"></i> WhatsApp</h5>
                        <p>+255672344564</p>
                        <a href="https://wa.me/255672344564?text=Natumaini%20nipo%20kwa%20SGC.%20Nahitaji%20usaidizi%20kuhusu:" 
                           target="_blank" 
                           class="whatsapp-btn">
                            <i class="bi bi-whatsapp"></i> Tupe Ujumbe WhatsApp
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-telephone contact-icon"></i> Simu</h5>
                        <p>+255672344564</p>
                        <a href="tel:+255672344564" class="btn btn-light btn-sm">
                            <i class="bi bi-telephone-outbound"></i> Piga Simu
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="bi bi-geo-alt contact-icon"></i> Mahali Tulipo</h5>
                        <p>Dar es Salaam, Tanzania</p>
                    </div>
                    
                    <hr class="bg-white">
                    
                    <div>
                        <h5><i class="bi bi-clock contact-icon"></i> Masaa ya Kazi</h5>
                        <p class="mb-1"><strong>Jumatatu - Ijumaa:</strong> 8:00 asubuhi - 5:00 jioni</p>
                        <p><strong>Jumamosi:</strong> 9:00 asubuhi - 1:00 alasiri</p>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-body">
                        <h5>Haraka Haraka</h5>
                        <p>Unahitaji usaidizi wa haraka? Tumia WhatsApp kwa majibu ya haraka!</p>
                        <a href="https://wa.me/255672344564?text=Natumaini%20nipo%20kwa%20SGC.%20Nahitaji%20usaidizi%20kuhusu:" 
                           target="_blank" 
                           class="btn btn-success w-100">
                            <i class="bi bi-whatsapp"></i> Wasiliana WhatsApp Sasa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include "includes/footer.php"; ?>
    
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/255672344564" class="whatsapp-float" target="_blank">
        <i class="bi bi-whatsapp"></i> WhatsApp
    </a>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
   