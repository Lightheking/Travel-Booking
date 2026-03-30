<?php
// Set page header
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annulation confirmée | Luxury Travel</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 80px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .confirmation-icon {
            width: 80px;
            height: 80px;
            background-color: #27ae60;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 40px;
            color: white;
        }
        
        .confirmation-title {
            color: #27ae60;
            font-size: 28px;
            margin-bottom: 20px;
        }
        
        .confirmation-content {
            max-width: 600px;
            margin: 0 auto 30px;
        }
        
        .confirmation-number {
            font-family: monospace;
            background-color: #f1f1f1;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .actions {
            margin-top: 30px;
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

    <div class="confirmation-container">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['confirmation'])) {
            // Get and sanitize the confirmation number
            $confirmationNumber = htmlspecialchars($_GET['confirmation']);
            
            echo '<div class="confirmation-icon">✓</div>';
            echo '<h1 class="confirmation-title">Annulation Confirmée</h1>';
            echo '<div class="confirmation-content">';
            echo '<p>Votre réservation avec le numéro de confirmation <span class="confirmation-number">' . $confirmationNumber . '</span> a été annulée avec succès.</p>';
            echo '<p></p>';
            echo '</div>';
            echo '<div class="actions">';
            echo '<a href="index.html" class="btn-primary">Retour à l\'accueil</a>';
            echo '</div>';
        } else {
            // If the page is accessed directly without the required parameters
            echo '<div class="confirmation-icon">❌</div>';
            echo '<h1 class="confirmation-title">Erreur</h1>';
            echo '<div class="confirmation-content">';
            echo '<p>Aucune information d\'annulation trouvée.</p>';
            echo '</div>';
            echo '<div class="actions">';
            echo '<a href="cancel_reservation.php" class="btn-primary">Annuler une réservation</a>';
            echo '</div>';
        }
        ?>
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