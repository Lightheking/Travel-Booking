<?php
$db_server = "127.0.0.1";
$db_username = "root";
$db_pwd = "";
$db_name = "agence_de_voyage";
$cnx = new PDO("mysql:host=$db_server;dbname=$db_name;charset=utf8", $db_username, $db_pwd);

// Set page header
header('Content-Type: text/html; charset=utf-8');

// Initialize variables
$message = '';
$messageType = '';
$confirmationDetails = null;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $confirmationNumber = isset($_POST['confirmation_number']) ? strtoupper(trim($_POST['confirmation_number'])) : '';

    // Validate confirmation number format
    if (empty($confirmationNumber)) {
        $message = "Veuillez saisir un numéro de confirmation.";
        $messageType = "error";
    } elseif (!preg_match('/^[A-Z0-9]{8}$/', $confirmationNumber)) {
        $message = "Le format du numéro de confirmation est invalide. Il doit contenir 8 caractères alphanumériques.";
        $messageType = "error";
    } else {
        // Check if the reservation exists
        $stmt = $cnx->prepare("SELECT * FROM reservations WHERE num_conf = :num");
        $stmt->execute(['num' => $confirmationNumber]);
        $nbligne = $stmt->rowCount();

        // Check if already cancelled
        $stmt2 = $cnx->prepare("SELECT * FROM annulations WHERE num_conf = :num");
        $stmt2->execute(['num' => $confirmationNumber]);
        $nba = $stmt2->rowCount();

        if ($nba != 0) {
            $message = "Cette réservation a déjà été annulée.";
            $messageType = "error";
        } elseif ($nbligne == 0) {
            $message = "Numéro de confirmation non trouvé. Veuillez vérifier et réessayer.";
            $messageType = "error";
        } else {
            // Load reservation details
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            $confirmationDetails = [
                'confirmation_number' => $confirmationNumber,
                'hotel' => $reservation['hotel'] ?? 'Inconnu',
                'room_type' => $reservation['room_type'] ?? 'Inconnu',
                'checkin' => $reservation['checkin'] ?? '',
                'checkout' => $reservation['checkout'] ?? '',
                'guests' => $reservation['guests'] ?? 0,
                'price' => $reservation['price'] ?? 0
            ];

            // Handle cancellation confirmation
            if (isset($_POST['confirm_cancellation']) && $_POST['confirm_cancellation'] === 'yes') {
                // First insert into annulations
                $cnx->prepare("INSERT INTO annulations (num_conf) VALUES (:num)")->execute(['num' => $confirmationNumber]);

                // Then delete from reservations
                $cnx->prepare("DELETE FROM reservations WHERE num_conf = :num")->execute(['num' => $confirmationNumber]);

                $message = "Votre réservation a été annulée avec succès. Un email de confirmation d'annulation vous sera envoyé.";
                $messageType = "success";
                $confirmationDetails = null;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuler une réservation | Luxury Travel</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .cancellation-container {
            max-width: 800px;
            margin: 80px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .cancellation-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .message {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid #e74c3c;
            color: #e74c3c;
        }

        .success {
            background-color: rgba(39, 174, 96, 0.1);
            border-left: 4px solid #27ae60;
            color: #27ae60;
        }

        .reservation-details {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
        }

        .reservation-details p {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .reservation-details p:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
        }

        .confirmation-number {
            font-family: monospace;
            background-color: #f1f1f1;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .cancellation-warning {
            background-color: rgba(243, 156, 18, 0.1);
            border-left: 4px solid #f39c12;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        @media (max-width: 576px) {
            .actions {
                flex-direction: column;
            }

            .reservation-details p {
                flex-direction: column;
            }

            .detail-label {
                margin-bottom: 5px;
            }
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

<div class="cancellation-container">
    <div class="cancellation-header">
        <h2>Annuler une réservation</h2>
        <p class="subtitle">Entrez votre numéro de confirmation pour annuler votre réservation</p>
    </div>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if ($confirmationDetails): ?>
        <div class="reservation-details">
            <h3>Détails de la réservation</h3>
            <p><span class="detail-label">Numéro de confirmation:</span> <span class="confirmation-number"><?php echo $confirmationDetails['confirmation_number']; ?></span></p>
            <p><span class="detail-label">Hôtel:</span> <span><?php echo $confirmationDetails['hotel']; ?></span></p>
            <p><span class="detail-label">Type de chambre:</span> <span><?php echo $confirmationDetails['room_type']; ?></span></p>
            <p><span class="detail-label">Date d'arrivée:</span> <span><?php echo date('d/m/Y', strtotime($confirmationDetails['checkin'])); ?></span></p>
            <p><span class="detail-label">Date de départ:</span> <span><?php echo date('d/m/Y', strtotime($confirmationDetails['checkout'])); ?></span></p>
            <p><span class="detail-label">Nombre de personnes:</span> <span><?php echo $confirmationDetails['guests']; ?></span></p>
            <p><span class="detail-label">Prix total:</span> <span><?php echo $confirmationDetails['price']; ?>€</span></p>
        </div>

        <div class="cancellation-warning">
            <h4>Attention</h4>
            <p>L'annulation de votre réservation est définitive et ne peut pas être annulée. Veuillez confirmer que vous souhaitez annuler cette réservation.</p>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <input type="hidden" name="confirmation_number" value="<?php echo $confirmationDetails['confirmation_number']; ?>">
            <input type="hidden" name="confirm_cancellation" value="yes">

            <div class="actions">
                <button type="submit" class="btn-primary">Confirmer l'annulation</button>
                <a href="index.html" class="btn-secondary">Retour à l'accueil</a>
            </div>
        </form>
    <?php else: ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" class="reservation-form">
            <div class="form-group">
                <label for="confirmation_number">Numéro de confirmation</label>
                <input type="text" id="confirmation_number" name="confirmation_number" placeholder="Exemple: ABC12345" required>
                <small>Vous trouverez votre numéro de confirmation dans l'email de confirmation de réservation.</small>
            </div>

            <button type="submit" class="btn-primary">Rechercher ma réservation</button>
        </form>

        <div class="actions">
            <a href="index.html" class="btn-secondary">Retour à l'accueil</a>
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
