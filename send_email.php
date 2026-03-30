<?php
// Set error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Load Composer's autoloader (if you installed PHPMailer via Composer)
    // require 'vendor/autoload.php';
    
    // Or include the PHPMailer files manually
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    
    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = '';                  // SMTP username (CHANGED)
        $mail->Password   = 'keng dupq nffz siog';                    // SMTP password (use App Password, not regular password)
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption
        $mail->Port       = 587;                                    // TCP port to connect to; use 587 for TLS
        
        // Recipients
        $mail->setFrom('', 'Themer');            // CHANGED sender
        $mail->addAddress('', 'Reclamations Clients'); // CHANGED recipient
        
        // Get form data
        $subject = isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : 'Nouvelle réclamation';
        $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
        $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = $subject;
        
        // Create email body
        $emailBody = "
        <html>
        <head>
            <title>$subject</title>
        </head>
        <body>
            <h2>$subject</h2>
            " . ($name ? "<p><strong>Nom:</strong> $name</p>" : "") . "
            " . ($email ? "<p><strong>Email d'utilisateur :</strong> $email</p>" : "") . "
            <p><strong>Message:</strong></p>
            <p>" . nl2br($message) . "</p>
        </body>
        </html>
        ";
        
        $mail->Body    = $emailBody;
        $mail->AltBody = strip_tags($emailBody);
        
        $mail->send();
        $success = true;
        $statusMessage = "Le message a été envoyé avec succès!";
    } catch (Exception $e) {
        $success = false;
        $statusMessage = "Le message n'a pas pu être envoyé. Erreur: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoyer un Email | Luxury Travel</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .email-container {
            max-width: 800px;
            margin: 80px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .email-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .status-message {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background-color: rgba(39, 174, 96, 0.1);
            border-left: 4px solid #27ae60;
            color: #27ae60;
        }
        
        .error {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid #e74c3c;
            color: #e74c3c;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form-group textarea {
            min-height: 150px;
        }
        
        .btn-primary {
            background-color: #2accc9;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #229e9c;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <h1>Luxury Travel</h1>
            <nav>
                <ul>
                    <li><a href="index.html#accueil">Accueil</a></li>
                    <li><a href="index.html#destinations">Destinations</a></li>
                    <li><a href="index.html#reservation">Réserver</a></li>
                    <li><a href="cancel_reservation.php">Annuler</a></li>
                    <li><a href="index.html#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="email-container">
        <div class="email-header">
            <h2>Email envoyer</h2>
            <p class="subtitle">Merci pour nos contacter , Nous vous répondrons bientôt</p>
        </div>
        
        <?php if (isset($statusMessage)): ?>
            <div class="status-message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo $statusMessage; ?>
            </div>
        <?php endif; ?>
        
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-info">
                <h3>Luxury Travel</h3>
                <p>Votre agence de voyage de luxe depuis 2010</p>
            </div>
            <div class="footer-links">
                <div class="footer-column">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="index.html#accueil">Accueil</a></li>
                        <li><a href="index.html#destinations">Destinations</a></li>
                        <li><a href="index.html#reservation">Réserver</a></li>
                        <li><a href="cancel_reservation.php">Annuler</a></li>
                        <li><a href="index.html#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Destinations</h4>
                    <ul>
                        <li><a href="index.html#destinations">Paris</a></li>
                        <li><a href="index.html#destinations">Tokyo</a></li>
                        <li><a href="index.html#destinations">New York</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Légal</h4>
                    <ul>
                        <li><a href="#">Mentions légales</a></li>
                        <li><a href="#">Politique de confidentialité</a></li>
                        <li><a href="#">Conditions générales</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 Luxury Travel. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>