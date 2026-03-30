<?php
$db_server = "127.0.0.1";
$db_username = "root";
$db_pwd = "";
$db_name = "agence_de_voyage";
$cnx = new PDO("mysql:host=$db_server;dbname=$db_name;charset=utf8", $db_username, $db_pwd);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de réservation | Luxury Travel</title>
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
            position: relative;
            transform: scaleX(-1);
        }
        .confirmation-icon::before,
        .confirmation-icon::after {
            content: '';
            position: absolute;
            background-color: white;
        }
        .confirmation-icon::before {
            width: 40px;
            height: 4px;
            transform: rotate(45deg) translate(2px, 12px);
        }
        .confirmation-icon::after {
            width: 20px;
            height: 4px;
            transform: rotate(-45deg) translate(-4px, 22px);
        }
        .confirmation-title {
            color: #27ae60;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .reservation-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 25px;
            max-width: 500px;
            margin: 0 auto 30px;
            text-align: left;
            animation: slideInUp 0.5s ease-out;
        }
        .reservation-details p {
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
        }
        .reservation-details p:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #2c3e50;
        }
        .detail-value {
            color: #3498db;
            font-weight: 500;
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
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        @media (max-width: 576px) {
            .actions {
                flex-direction: column;
            }
        }
        @keyframes slideInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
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
                <li><a href="index.html#contact">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="confirmation-container">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['hotel']) && isset($_GET['checkin']) && isset($_GET['checkout'])) {
        $hotel = htmlspecialchars($_GET['hotel']);
        $checkin = htmlspecialchars($_GET['checkin']);
        $checkout = htmlspecialchars($_GET['checkout']);
        $guests = isset($_GET['guests']) ? intval($_GET['guests']) : 1;
        $room = isset($_GET['room']) ? htmlspecialchars($_GET['room']) : 'standard';
        $nights = isset($_GET['nights']) ? intval($_GET['nights']) : 1;
        $price = isset($_GET['price']) ? floatval($_GET['price']) : 0.0;

        $confirmation_number = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));

        // Insert reservation into DB
        $stmt = $cnx->prepare("INSERT INTO reservations (num_conf, hotel, room_type, checkin, checkout, guests, price)
                               VALUES (:num_conf, :hotel, :room_type, :checkin, :checkout, :guests, :price)");
        $stmt->execute([
            ':num_conf' => $confirmation_number,
            ':hotel' => $hotel,
            ':room_type' => $room,
            ':checkin' => $checkin,
            ':checkout' => $checkout,
            ':guests' => $guests,
            ':price' => $price
        ]);

        $hotel_name = match ($hotel) {
            'paris' => 'Hôtel Paris',
            'tokyo' => 'Hôtel Tokyo',
            'new-york' => 'Hôtel New York',
            default => 'Hôtel Inconnu'
        };

        $checkin_formatted = date('d/m/Y', strtotime($checkin));
        $checkout_formatted = date('d/m/Y', strtotime($checkout));

        echo '<div class="confirmation-icon"></div>';
        echo '<h1 class="confirmation-title">Réservation Confirmée!</h1>';
        echo '<div class="reservation-details">';
        echo '<p><span class="detail-label">Numéro de confirmation:</span> <span class="confirmation-number">' . $confirmation_number . '</span></p>';
        echo '<p><span class="detail-label">Hôtel:</span> <span class="detail-value">' . $hotel_name . '</span></p>';
        echo '<p><span class="detail-label">Type de chambre:</span> <span class="detail-value">' . ucfirst($room) . '</span></p>';
        echo '<p><span class="detail-label">Date d\'arrivée:</span> <span class="detail-value">' . $checkin_formatted . '</span></p>';
        echo '<p><span class="detail-label">Date de départ:</span> <span class="detail-value">' . $checkout_formatted . '</span></p>';
        echo '<p><span class="detail-label">Nombre de nuits:</span> <span class="detail-value">' . $nights . '</span></p>';
        echo '<p><span class="detail-label">Nombre de personnes:</span> <span class="detail-value">' . $guests . '</span></p>';
        echo '<p><span class="detail-label">Prix total:</span> <span class="detail-value">' . $price . '€</span></p>';
        echo '</div>';
        echo '<p>Un email de confirmation a été envoyé à votre adresse.</p>';
        echo '<div class="actions">';
        echo '<a href="index.html" class="btn-primary">Retour à l\'accueil</a>';
        echo '<a href="#" class="btn-secondary" onclick="window.print(); return false;">Imprimer confirmation</a>';
        echo '</div>';
    } else {
        echo '<h2>Erreur</h2>';
        echo '<p>Aucune information de réservation trouvée.</p>';
        echo '<div class="actions">';
        echo '<a href="index.html#reservation" class="btn-primary">Faire une réservation</a>';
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
