<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Crédit</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        h2 {
            text-align: center;
            color: white;
            font-size: 2.2em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            font-weight: 600;
            letter-spacing: -0.5px;
            animation: fadeInDown 0.8s ease;
        }

        form {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            max-width: 450px;
            width: 100%;
            margin: 20px auto;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: slideUp 0.8s ease;
        }

        form:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 70px rgba(0,0,0,0.4);
        }

        label {
            display: block;
            margin-bottom: 25px;
            font-weight: 500;
            color: #2d3748;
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

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            transition: color 0.3s ease;
        }

        input[type="number"],
        textarea {
            width: 100%;
            padding: 14px 20px 14px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background-color: white;
            transition: all 0.3s ease;
            outline: none;
            font-family: inherit;
        }

        textarea {
            padding: 14px 20px;
            min-height: 120px;
            resize: vertical;
            background-image: linear-gradient(to bottom, white, #fafafa);
        }

        input[type="number"]:focus,
        textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background-color: white;
        }

        input[type="number"]:hover,
        textarea:hover {
            border-color: #cbd5e0;
        }

        .input-wrapper:focus-within i {
            color: #667eea;
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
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
            margin-top: 10px;
        }

        button:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46a1 100%);
            transform: scale(1.02);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: scale(0.98);
        }

        .message {
            text-align: center;
            margin: 20px auto;
            padding: 15px 25px;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            font-weight: 600;
            border-radius: 12px;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(72, 187, 120, 0.3);
            animation: slideDown 0.5s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .error {
            text-align: center;
            margin: 20px auto;
            padding: 15px 25px;
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
            font-weight: 600;
            border-radius: 12px;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(245, 101, 101, 0.3);
            animation: slideDown 0.5s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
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

        /* Effet de brillance pour les inputs */
        .input-wrapper::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 12px;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .input-wrapper:focus-within::after {
            opacity: 1;
        }

        /* Style pour le placeholder */
        input::placeholder,
        textarea::placeholder {
            color: #a0aec0;
            font-size: 0.95em;
        }

        /* Style pour le compteur sur input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            opacity: 0.5;
            height: 24px;
        }

        /* Responsive design */
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            h2 {
                font-size: 1.8em;
            }

            form {
                padding: 25px;
            }

            button {
                padding: 14px;
                font-size: 1em;
            }
        }

        /* Icônes en CSS pur (optionnel) */
        .icon-credit::before {
            content: '💰';
            margin-right: 8px;
            font-size: 1.2em;
        }
    </style>
</head>
<body>

<?php
include "db.php";

if (isset($_GET['id_client'])) {
    $id_client = $_GET['id_client'];

    if (isset($_POST['ajouter'])) {
        $montant = $_POST['montant'];
        $note = $_POST['note'];
        $date = date("Y-m-d");

        $sql = "INSERT INTO cridit (id_client, amount, date, note)
                VALUES ('$id_client', '$montant', '$date', '$note')";
        mysqli_query($conn, $sql);

        echo '<div class="message">✓ Credit ajouté avec succès</div>';
        header("refresh:2;url=dashboard.php");
        exit();
    }
} else {
    echo '<div class="error">⚠ Aucun client spécifié</div>';
}
?>

<h2 class="icon-credit">Ajouter un Crédit</h2>
<form method="post">
    <label>
        Montant
        <div class="input-wrapper">
            <i>💰</i>
            <input type="number" name="montant" placeholder="Entrez le montant" required>
        </div>
    </label>

    <label>
        Remarque
        <div class="input-wrapper">
            <textarea name="note" placeholder="Ajoutez une remarque (optionnel)"></textarea>
        </div>
    </label>

    <button type="submit" name="ajouter">
        <span>➕</span>
        Ajouter le crédit
    </button>
</form>

</body>
</html>