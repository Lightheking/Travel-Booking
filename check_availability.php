<?php
// Set page header
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de disponibilité | Luxury Travel</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .availability-container {
            max-width: 800px;
            margin: 80px auto;
            padding: 40px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .availability-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .availability-result {
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
            text-align: center;
        }
        
        .available {
            background-color: rgba(39, 174, 96, 0.1);
            border-left: 4px solid #27ae60;
        }
        
        .not-available {
            background-color: rgba(231, 76, 60, 0.1);
            border-left: 4px solid #e74c3c;
        }
        
        .booking-details {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .booking-details p {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .booking-details p:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        @media (max-width: 576px) {
            .actions {
                flex-direction: column;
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

    <div class="availability-container">
        <div class="availability-header">
            <h2>Vérification de disponibilité</h2>
        </div>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Récupérer et nettoyer les données du formulaire
            $hotel = isset($_POST['hotel']) ? htmlspecialchars($_POST['hotel']) : '';
            $checkin = isset($_POST['checkin']) ? htmlspecialchars($_POST['checkin']) : '';
            $checkout = isset($_POST['checkout']) ? htmlspecialchars($_POST['checkout']) : '';
            $guests = isset($_POST['guests']) ? intval($_POST['guests']) : 0;
            $room = isset($_POST['room']) ? htmlspecialchars($_POST['room']) : 'standard';
            
            // Validation des données
            $errors = [];
            
            if (empty($hotel)) {
                $errors[] = "Veuillez sélectionner un hôtel.";
            }
            
            if (empty($checkin)) {
                $errors[] = "Veuillez sélectionner une date d'arrivée.";
            }
            
            if (empty($checkout)) {
                $errors[] = "Veuillez sélectionner une date de départ.";
            }
            
            if ($guests < 1) {
                $errors[] = "Le nombre de personnes doit être d'au moins 1.";
            }
            
            // Vérifier que la date de départ est après la date d'arrivée
            if (!empty($checkin) && !empty($checkout)) {
                $checkin_date = new DateTime($checkin);
                $checkout_date = new DateTime($checkout);
                
                if ($checkout_date <= $checkin_date) {
                    $errors[] = "La date de départ doit être après la date d'arrivée.";
                }
            }
            
            // Afficher les erreurs s'il y en a
            if (!empty($errors)) {
                echo '<div class="availability-result not-available">';
                echo '<h3>Erreur de validation</h3>';
                echo '<ul style="text-align: left; margin-top: 10px;">';
                foreach ($errors as $error) {
                    echo '<li>' . $error . '</li>';
                }
                echo '</ul>';
                echo '</div>';
                echo '<div class="actions">';
                echo '<a href="javascript:history.back()" class="btn-secondary">Retour au formulaire</a>';
                echo '</div>';
            } else {
                // Simuler une vérification de disponibilité (à remplacer par une requête à une base de données)
                // Pour cet exemple, nous supposons que la chambre est disponible
                $available = true;
                
                // Afficher le résultat
                if ($available) {
                    // Formater les dates pour l'affichage
                    $checkin_formatted = date('d/m/Y', strtotime($checkin));
                    $checkout_formatted = date('d/m/Y', strtotime($checkout));
                    
                    // Calculer le nombre de nuits
                    $interval = $checkin_date->diff($checkout_date);
                    $nights = $interval->days;
                    
                    // Déterminer le prix par nuit en fonction de l'hôtel et du type de chambre
                    $price_per_night = 0;
                    $hotel_name = '';
                    
                    switch ($hotel) {
                        case 'paris':
                            $hotel_name = 'Hôtel Paris';
                            $price_per_night = ($room == 'standard') ? 350 : (($room == 'deluxe') ? 450 : 600);
                            break;
                        case 'tokyo':
                            $hotel_name = 'Hôtel Tokyo';
                            $price_per_night = ($room == 'standard') ? 400 : (($room == 'deluxe') ? 500 : 650);
                            break;
                        case 'new-york':
                            $hotel_name = 'Hôtel New York';
                            $price_per_night = ($room == 'standard') ? 450 : (($room == 'deluxe') ? 550 : 700);
                            break;
                        default:
                            $hotel_name = 'Hôtel Inconnu';
                            $price_per_night = 300;
                    }
                    
                    // Calculer le prix total
                    $total_price = $price_per_night * $nights;
                    
                    // Afficher le résultat de disponibilité
                    echo '<div class="availability-result available">';
                    echo '<h3>Chambre disponible !</h3>';
                    echo '<p>Nous avons trouvé une chambre disponible pour les dates sélectionnées.</p>';
                    echo '</div>';
                    
                    // Afficher les détails de la réservation
                    echo '<div class="booking-details">';
                    echo '<h3>Détails de votre séjour</h3>';
                    echo '<p><span class="detail-label">Hôtel:</span> <span>' . $hotel_name . '</span></p>';
                    echo '<p><span class="detail-label">Type de chambre:</span> <span>' . ucfirst($room) . '</span></p>';
                    echo '<p><span class="detail-label">Date d\'arrivée:</span> <span>' . $checkin_formatted . '</span></p>';
                    echo '<p><span class="detail-label">Date de départ:</span> <span>' . $checkout_formatted . '</span></p>';
                    echo '<p><span class="detail-label">Nombre de nuits:</span> <span>' . $nights . '</span></p>';
                    echo '<p><span class="detail-label">Nombre de personnes:</span> <span>' . $guests . '</span></p>';
                    echo '<p><span class="detail-label">Prix par nuit:</span> <span>' . $price_per_night . '€</span></p>';
                    echo '<p><span class="detail-label">Prix total:</span> <span>' . $total_price . '€</span></p>';
                    echo '</div>';
                    
                    // Afficher les boutons d'action
                    echo '<div class="actions">';
                    echo '<a href="confirm_reservation.php?hotel=' . urlencode($hotel) . '&checkin=' . urlencode($checkin) . '&checkout=' . urlencode($checkout) . '&guests=' . urlencode($guests) . '&room=' . urlencode($room) . '&nights=' . urlencode($nights) . '&price=' . urlencode($total_price) . '" class="btn-primary">Confirmer la réservation</a>';
                    echo '<a href="index.html#reservation" class="btn-secondary">Modifier la recherche</a>';
                    echo '</div>';
                } else {
                    echo '<div class="availability-result not-available">';
                    echo '<h3>Aucune disponibilité</h3>';
                    echo '<p>Désolé, nous n\'avons pas de chambre disponible pour les dates sélectionnées.</p>';
                    echo '</div>';
                    
                    echo '<div class="actions">';
                    echo '<a href="index.html#reservation" class="btn-secondary">Modifier les dates</a>';
                    echo '</div>';
                }
            }
        } else {
            // Si la page est accédée directement sans soumission de formulaire
            echo '<div class="availability-result not-available">';
            echo '<h3>Erreur</h3>';
            echo '<p>Veuillez utiliser le formulaire de réservation pour vérifier la disponibilité.</p>';
            echo '</div>';
            
            echo '<div class="actions">';
            echo '<a href="index.html#reservation" class="btn-primary">Aller au formulaire de réservation</a>';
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

