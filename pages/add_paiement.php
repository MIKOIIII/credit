<?php
include "db.php";

if (isset($_GET['id_client'])) {
    $id_client = $_GET['id_client'];

    if (isset($_POST['payer'])) {
        $montant = $_POST['montant'];
        $date = date("Y-m-d");

        $sql = "INSERT INTO paiement (id_client, amount, date)
                VALUES ('$id_client', '$montant', '$date')";
        
        if (mysqli_query($conn, $sql)) {
            $success_message = "✓ Paiement enregistré avec succès";
        } else {
            $error_message = "✗ Erreur lors de l'enregistrement";
        }
    }
} else {
    $error_message = "⚠ Aucun client spécifié";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Paiement</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 450px;
            width: 100%;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px 35px;
            border-radius: 25px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid rgba(255,255,255,0.2);
            animation: slideUp 0.8s ease;
        }

        .container:hover {
            transform: translateY(-8px);
            box-shadow: 0 40px 80px rgba(0,0,0,0.4);
        }

        h2 {
            text-align: center;
            color: #2d3748;
            font-size: 2.2em;
            margin-bottom: 30px;
            font-weight: 700;
            letter-spacing: -0.5px;
            position: relative;
            padding-bottom: 15px;
        }

        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        h2:hover:after {
            width: 100px;
        }

        label {
            display: block;
            margin-bottom: 25px;
            font-weight: 600;
            color: #4a5568;
            font-size: 1.1em;
            transition: color 0.3s ease;
        }

        label:hover {
            color: #667eea;
        }

        .input-wrapper {
            position: relative;
            margin-top: 8px;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2em;
            color: #a0aec0;
            transition: all 0.3s ease;
            z-index: 1;
        }

        input[type="number"] {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 16px;
            background-color: white;
            transition: all 0.3s ease;
            outline: none;
            font-family: inherit;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        input[type="number"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            background-color: white;
            transform: scale(1.02);
        }

        input[type="number"]:hover {
            border-color: #cbd5e0;
        }

        .input-wrapper:focus-within .input-icon {
            color: #667eea;
            transform: translateY(-50%) scale(1.1);
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 16px 20px;
            border-radius: 15px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 20px;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46a1 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .btn-back {
            background: linear-gradient(135deg, #718096 0%, #4a5568 100%);
            margin-top: 15px;
            box-shadow: 0 10px 20px rgba(74, 85, 104, 0.3);
        }

        .btn-back:hover {
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(74, 85, 104, 0.4);
        }

        .message {
            max-width: 450px;
            width: 100%;
            margin: 20px auto;
            padding: 18px 25px;
            border-radius: 15px;
            font-weight: 600;
            text-align: center;
            animation: slideDown 0.5s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .message-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(72, 187, 120, 0.3);
        }

        .message-error {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(245, 101, 101, 0.3);
        }

        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        /* Icônes animées */
        .payment-icon {
            text-align: center;
            font-size: 3.5em;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
            filter: drop-shadow(0 10px 15px rgba(102, 126, 234, 0.4));
        }

        /* Style pour l'input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            opacity: 0.6;
            height: 28px;
        }

        /* Responsive design */
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 30px 20px;
            }

            h2 {
                font-size: 1.8em;
            }

            input[type="number"] {
                padding: 14px 15px 14px 45px;
            }

            button {
                padding: 14px;
                font-size: 1em;
            }
        }

        /* Effet de brillance */
        .shine-effect {
            position: relative;
            overflow: hidden;
        }

        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 50%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(25deg);
            transition: all 0.6s ease;
        }

        .shine-effect:hover::after {
            left: 120%;
        }

        /* Statistique en temps réel (optionnel) */
        .quick-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 0.9em;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-weight: 700;
            color: #2d3748;
            font-size: 1.2em;
        }
    </style>
</head>
<body>

    <?php if (isset($success_message)): ?>
        <div class="message message-success">
            <span>💰</span>
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
        <div class="message message-error">
            <span>⚠️</span>
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

    <div class="container shine-effect">
        <div class="payment-icon">💳</div>
        <h2>Nouveau Paiement</h2>
        
        <form method="post">
            <label>
                Montant du paiement
                <div class="input-wrapper">
                    <span class="input-icon">💰</span>
                    <input type="number" name="montant" placeholder="Entrez le montant" step="0.01" min="0" required>
                </div>
            </label>
            
            <button type="submit" name="payer">
                <span>💳</span>
                Enregistrer le paiement
            </button>
        </form>

        <div class="quick-stats">
            <div class="stat-item">
                <div>Nouveau</div>
                <div class="stat-value">+0%</div>
            </div>
            <div class="stat-item">
                <div>Total</div>
                <div class="stat-value">€0</div>
            </div>
        </div>
    </div>

    <a href="dashboard.php" style="text-decoration: none; width: 100%; max-width: 450px;">
        <button class="btn-back" type="button">
            <span>←</span>
            Retour au Tableau de Bord
        </button>
    </a>

</body>
</html>