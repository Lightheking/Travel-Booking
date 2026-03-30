<?php
// Set page header
header('Content-Type: text/html; charset=utf-8');

// Initialize variables
$message_sent = false;
$error_message = '';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize form data
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : 'Message du site web';
    $message_content = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
    
    // Validate data
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Le nom est requis.";
    } elseif (strlen($name) > 50) {
        $errors[] = "Le nom ne doit pas dépasser 50 caractères.";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide.";
    }
    
    if (empty($message_content)) {
        $errors[] = "Le message est requis.";
    } elseif (strlen($message_content) > 2000) {
        $errors[] = "Le message ne doit pas dépasser 2000 caractères.";
    }
    
    // Check for spam (simple honeypot technique)
    if (isset($_POST['website']) && !empty($_POST['website'])) {
        // This is a hidden field that should remain empty
        // If it's filled, it's likely a bot
        $errors[] = "Soumission détectée comme spam.";
    }
    
    // If no errors, send email using PHPMailer
    if (empty($errors)) {
        // Include PHPMailer autoloader
        // You need to install PHPMailer via Composer or download it manually
        // composer require phpmailer/phpmailer
        
        // Uncomment these lines if you have PHPMailer installed
        /*
        require 'vendor/autoload.php';
        
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\Exception;
        
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.example.com'; // Replace with your SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'your_username'; // Replace with your SMTP username
            $mail->Password = 'your_password'; // Replace with your SMTP password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            
            // Recipients
            $mail->setFrom('contact@luxurytravel.com', 'Luxury Travel Contact Form');
            $mail->addAddress('epi.projet7@gmail.com');
            $mail->addReplyTo($email, $name);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Contact Luxury Travel: ' . $subject;
            
            $email_body = "
            <h2>Nouveau message du formulaire de contact</h2>
            <p><strong>Nom:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Sujet:</strong> {$subject}</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br($message_content) . "</p>
            ";
            
            $mail->Body = $email_body;
            $mail->AltBody = strip_tags($email_body);
            
            $mail->send();
            $message_sent = true;
        } catch (Exception $e) {
            $error_message = "Une erreur s'est produite lors de l'envoi de l'email: {$mail->ErrorInfo}";
        }
        */
        
        // For now, we'll use the basic mail() function since PHPMailer might not be available
        $to = "epi.projet7@gmail.com";
        $email_subject = "Contact Luxury Travel: " . $subject;
        
        $email_body = "Vous avez reçu un nouveau message du formulaire de contact.\n\n";
        $email_body .= "Nom: " . $name . "\n";
        $email_body .= "Email: " . $email . "\n";
        $email_body .= "Sujet: " . $subject . "\n";
        $email_body .= "Message:\n" . $message_content . "\n";
        
        $headers = "From: " . $email . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Send email
        if (mail($to, $email_subject, $email_body, $headers)) {
            $message_sent = true;
        } else {
            $error_message = "Une erreur s'est produite lors de l'envoi de l'email. Veuillez réessayer.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

// The rest of the HTML remains the same as in the previous example
?>
<!DOCTYPE html>
<!-- HTML content same as previous example -->