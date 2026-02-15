<?php
session_start();
include "db.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$error_message = '';
$success_message = '';

// Traitement de la modification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["mod"]) && $_POST["mod"] === "modifier") {
    
    $required_fields = ['id_client', 'nom', 'prenom', 'email', 'adrese', 'phone'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === "") {
            $missing_fields[] = $field;
        }
    }
    
    if (empty($missing_fields)) {
        $id_client = (int)$_POST["id_client"];
        $nom = mysqli_real_escape_string($conn, trim($_POST["nom"]));
        $prenom = mysqli_real_escape_string($conn, trim($_POST["prenom"]));
        $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
        $adrese = mysqli_real_escape_string($conn, trim($_POST["adrese"]));
        $phone = mysqli_real_escape_string($conn, trim($_POST["phone"]));

        // Vérifier si l'email existe déjà pour un autre client
        $check_email = "SELECT id_client FROM client WHERE email = '$email' AND id_client != $id_client AND id_user = $id_user";
        $result = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($result) > 0) {
            $error_message = "Cet email est déjà utilisé par un autre client.";
        } else {
            $sqlUpdate = "UPDATE client 
                          SET nom='$nom', prenom='$prenom', email='$email', adrese='$adrese', phone='$phone' 
                          WHERE id_client=$id_client AND id_user=$id_user";
            
            if (mysqli_query($conn, $sqlUpdate)) {
                $_SESSION['success_message'] = "Client modifié avec succès!";
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Erreur lors de la modification. Veuillez réessayer.";
            }
        }
    } else {
        $error_message = "Veuillez remplir tous les champs obligatoires.";
    }
}

// Récupération des données du client à modifier
$nom = $prenom = $email = $adrese = $phone = "";
if (isset($_POST["modifier"]) && $_POST["modifier"] !== "") {
    $id_client_mod = (int)$_POST["modifier"];
    $sqlMod = "SELECT * FROM client WHERE id_client=$id_client_mod AND id_user=$id_user";
    $resMod = mysqli_query($conn, $sqlMod);

    if ($rowMod = mysqli_fetch_assoc($resMod)) {
        $nom = $rowMod["nom"];
        $prenom = $rowMod["prenom"];
        $email = $rowMod["email"];
        $adrese = $rowMod["adrese"];
        $phone = $rowMod["phone"];
        $id_client = $rowMod["id_client"];
    } else {
        header("Location: dashboard.php");
        exit();
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Client</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #4158D0 0%, #C850C0 46%, #FFCC70 100%);
            min-height: 100vh;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Éléments décoratifs animés */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 30s infinite linear;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 25s infinite linear reverse;
            pointer-events: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .container {
            max-width: 650px;
            width: 100%;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 50px;
            padding: 50px;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transform: translateY(0);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            animation: slideUpFade 0.8s ease;
            position: relative;
            z-index: 1;
        }

        .container:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 60px 120px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.8);
        }

        @keyframes slideUpFade {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* En-tête avec icône */
        .header-icon {
            text-align: center;
            font-size: 5em;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
            filter: drop-shadow(0 20px 30px rgba(193, 80, 192, 0.4));
            position: relative;
        }

        .header-icon::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #4158D0, #C850C0);
            border-radius: 50%;
            opacity: 0.1;
            z-index: -1;
            animation: pulse 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        @keyframes pulse {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 0.1; }
            50% { transform: translate(-50%, -50%) scale(1.3); opacity: 0.05; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 0.1; }
        }

        h2 {
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 30px;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #4158D0, #C850C0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            padding-bottom: 20px;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: linear-gradient(135deg, #4158D0, #C850C0);
            border-radius: 5px;
            transition: width 0.4s ease;
        }

        h2:hover::after {
            width: 150px;
        }

        /* Messages d'erreur/succès */
        .message {
            padding: 18px 25px;
            border-radius: 30px;
            margin-bottom: 30px;
            font-weight: 600;
            text-align: center;
            animation: slideDown 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .message-error {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(229, 62, 62, 0.3);
        }

        .message-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(56, 161, 105, 0.3);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .form-group {
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2d3748;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        label:hover {
            color: #C850C0;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            font-size: 1.3em;
            color: #a0aec0;
            transition: all 0.3s ease;
            z-index: 1;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 18px 20px 18px 58px;
            border: 2px solid #e2e8f0;
            border-radius: 30px;
            font-size: 16px;
            background-color: white;
            transition: all 0.3s ease;
            outline: none;
            font-family: inherit;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #C850C0;
            box-shadow: 0 0 0 5px rgba(200, 80, 192, 0.15);
            transform: translateY(-2px);
            background-color: white;
        }

        input[type="text"]:hover,
        input[type="email"]:hover {
            border-color: #4158D0;
        }

        .input-wrapper:focus-within .input-icon {
            color: #C850C0;
            transform: scale(1.1) translateY(-50%);
        }

        /* Indicateur de champ requis */
        .required::after {
            content: '*';
            color: #f56565;
            margin-left: 4px;
            font-size: 1.2em;
        }

        /* Bouton de soumission */
        .btn-submit {
            background: linear-gradient(135deg, #4158D0 0%, #C850C0 100%);
            color: white;
            border: none;
            padding: 20px 30px;
            border-radius: 40px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 20px;
            box-shadow: 0 20px 40px rgba(65, 88, 208, 0.3);
            border: 1px solid rgba(255,255,255,0.2);
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 30px 50px rgba(65, 88, 208, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit i {
            font-size: 1.2em;
            transition: transform 0.3s ease;
        }

        .btn-submit:hover i {
            transform: rotate(360deg);
        }

        /* Bouton retour */
        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
            padding: 16px 30px;
            background: linear-gradient(135deg, #4f5b62 0%, #2d3748 100%);
            color: white;
            text-decoration: none;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(45, 55, 72, 0.3);
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
            overflow: hidden;
        }

        .btn-back::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-back:hover::before {
            left: 100%;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(45, 55, 72, 0.4);
            background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
        }

        .btn-back i {
            transition: transform 0.3s ease;
        }

        .btn-back:hover i {
            transform: translateX(-5px);
        }

        /* Barre de progression */
        .progress-steps {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 20px 0 30px;
        }

        .step {
            width: 12px;
            height: 12px;
            border-radius: 12px;
            background: rgba(200, 80, 192, 0.2);
            transition: all 0.3s ease;
        }

        .step.active {
            width: 40px;
            background: linear-gradient(135deg, #4158D0, #C850C0);
            animation: glow 1.5s infinite;
        }

        @keyframes glow {
            0% { box-shadow: 0 0 5px rgba(200, 80, 192, 0.5); }
            50% { box-shadow: 0 0 20px rgba(200, 80, 192, 0.8); }
            100% { box-shadow: 0 0 5px rgba(200, 80, 192, 0.5); }
        }

        /* Badge d'information */
        .info-badge {
            background: linear-gradient(135deg, #f8fafc, #edf2f7);
            border-radius: 20px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: #2d3748;
            border-left: 5px solid #C850C0;
            animation: slideRight 0.6s ease;
        }

        @keyframes slideRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .info-badge i {
            font-size: 1.5em;
            color: #C850C0;
        }

        /* Responsive design */
        @media (max-width: 640px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 30px 20px;
                border-radius: 30px;
            }

            h2 {
                font-size: 2em;
            }

            .header-icon {
                font-size: 4em;
            }

            input[type="text"],
            input[type="email"] {
                padding: 16px 15px 16px 50px;
                font-size: 15px;
            }

            .btn-submit {
                padding: 16px;
                font-size: 1.1em;
            }
        }

        /* Animation de chargement */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Validation visuelle */
        input:valid {
            border-color: #48bb78;
        }

        input:invalid:not(:placeholder-shown) {
            border-color: #f56565;
        }

        /* Tooltip personnalisé */
        [data-tooltip] {
            position: relative;
            cursor: help;
        }

        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 8px 15px;
            background: #2d3748;
            color: white;
            border-radius: 12px;
            font-size: 0.85em;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 10;
        }

        [data-tooltip]:hover:before {
            opacity: 1;
            visibility: visible;
            bottom: 130%;
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- Icône d'en-tête -->
    <div class="header-icon">
        <i class="fas fa-user-edit"></i>
    </div>

    <!-- Titre -->
    <h2>Modifier le client</h2>

    <!-- Barre de progression -->
    <div class="progress-steps">
        <div class="step"></div>
        <div class="step active"></div>
        <div class="step"></div>
        <div class="step"></div>
    </div>

    <!-- Badge d'information -->
    <div class="info-badge">
        <i class="fas fa-info-circle"></i>
        <span>Vous êtes en train de modifier les informations de <strong><?= htmlspecialchars($nom . ' ' . $prenom) ?></strong></span>
    </div>

    <!-- Message d'erreur -->
    <?php if (!empty($error_message)): ?>
        <div class="message message-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

    <!-- Formulaire de modification -->
    <form method="post" action="modifier_client.php" id="modifyForm">
        <input type="hidden" name="mod" value="modifier">
        <input type="hidden" name="id_client" value="<?= $id_client ?>">

        <div class="form-group">
            <label class="required" data-tooltip="Nom du client">Nom</label>
            <div class="input-wrapper">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="nom" required value="<?= htmlspecialchars($nom) ?>" placeholder="Ex: Dupont" pattern="[A-Za-z\s\-]+" title="Veuillez entrer un nom valide">
            </div>
        </div>

        <div class="form-group">
            <label class="required" data-tooltip="Prénom du client">Prénom</label>
            <div class="input-wrapper">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="prenom" required value="<?= htmlspecialchars($prenom) ?>" placeholder="Ex: Jean" pattern="[A-Za-z\s\-]+" title="Veuillez entrer un prénom valide">
            </div>
        </div>

        <div class="form-group">
            <label class="required" data-tooltip="Adresse email">Email</label>
            <div class="input-wrapper">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" required value="<?= htmlspecialchars($email) ?>" placeholder="exemple@email.com" title="Veuillez entrer un email valide">
            </div>
        </div>

        <div class="form-group">
            <label class="required" data-tooltip="Adresse complète">Adresse</label>
            <div class="input-wrapper">
                <i class="fas fa-map-marker-alt input-icon"></i>
                <input type="text" name="adrese" required value="<?= htmlspecialchars($adrese) ?>" placeholder="123 Rue Principale">
            </div>
        </div>

        <div class="form-group">
            <label class="required" data-tooltip="Numéro de téléphone">Téléphone</label>
            <div class="input-wrapper">
                <i class="fas fa-phone input-icon"></i>
                <input type="text" name="phone" required value="<?= htmlspecialchars($phone) ?>" placeholder="+33 6 12 34 56 78" pattern="[0-9\s\+\-]+" title="Veuillez entrer un numéro de téléphone valide">
            </div>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
            <i class="fas fa-save"></i>
            Enregistrer les modifications
            <i class="fas fa-check-circle"></i>
        </button>
    </form>

    <!-- Bouton retour -->
    <a href="dashboard.php" class="btn-back">
        <i class="fas fa-arrow-left"></i>
        Retour au tableau de bord
    </a>
</div>

<script>
    // Animation de chargement lors de la soumission
    document.getElementById('modifyForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<span class="loading"></span> Modification en cours...';
        btn.disabled = true;
    });

    // Validation en temps réel
    const inputs = document.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.style.borderColor = '#48bb78';
            } else {
                this.style.borderColor = '#f56565';
            }
        });
    });

    // Animation au focus
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.parentElement.classList.remove('focused');
        });
    });

    // Confirmation avant modification
    document.getElementById('modifyForm').addEventListener('submit', function(e) {
        if (!confirm('Êtes-vous sûr de vouloir modifier ce client ?')) {
            e.preventDefault();
        }
    });
</script>

</body>
</html>