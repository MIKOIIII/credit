<?php
session_start();
include "db.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ajouter"])) {
    
    $required_fields = ['nom', 'prenom', 'email', 'adrese', 'phone'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === "") {
            $missing_fields[] = $field;
        }
    }
    
    if (empty($missing_fields)) {
        $nom = mysqli_real_escape_string($conn, trim($_POST["nom"]));
        $prenom = mysqli_real_escape_string($conn, trim($_POST["prenom"]));
        $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
        $adrese = mysqli_real_escape_string($conn, trim($_POST["adrese"]));
        $phone = mysqli_real_escape_string($conn, trim($_POST["phone"]));

        // Vérification si l'email existe déjà
        $check_email = "SELECT id_client FROM client WHERE email = '$email'";
        $result = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($result) > 0) {
            $error_message = "Cet email est déjà utilisé par un autre client.";
        } else {
            $insert = "INSERT INTO client (nom, prenom, email, adrese, phone, id_user) 
                       VALUES ('$nom', '$prenom', '$email', '$adrese', '$phone', $id_user)";
            
            if (mysqli_query($conn, $insert)) {
                $_SESSION['success_message'] = "Client ajouté avec succès!";
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Erreur lors de l'ajout du client. Veuillez réessayer.";
            }
        }
    } else {
        $error_message = "Veuillez remplir tous les champs obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un client</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', system-ui, -apple-system, sans-serif;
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

        /* Particules de fond animées */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: float 20s infinite linear;
            pointer-events: none;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -20px) rotate(120deg); }
            66% { transform: translate(-20px, 30px) rotate(240deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        .container {
            max-width: 600px;
            width: 100%;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transform: translateY(0);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            animation: slideUpFade 0.8s ease;
            position: relative;
            z-index: 1;
        }

        .container:hover {
            transform: translateY(-10px);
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

        .header-icon {
            text-align: center;
            font-size: 5em;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
            filter: drop-shadow(0 20px 30px rgba(193, 80, 192, 0.4));
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        h2 {
            text-align: center;
            color: #1a1a2e;
            font-size: 2.5em;
            margin-bottom: 30px;
            font-weight: 700;
            letter-spacing: -0.5px;
            position: relative;
            padding-bottom: 20px;
            background: linear-gradient(135deg, #4158D0, #C850C0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            position: relative;
            margin-bottom: 5px;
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
            left: 16px;
            font-size: 1.3em;
            color: #a0aec0;
            transition: all 0.3s ease;
            z-index: 1;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 16px 20px 16px 55px;
            border: 2px solid #e2e8f0;
            border-radius: 20px;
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
            box-shadow: 0 0 0 4px rgba(200, 80, 192, 0.15);
            transform: translateY(-2px);
            background-color: white;
        }

        input[type="text"]:hover,
        input[type="email"]:hover {
            border-color: #4158D0;
        }

        .input-wrapper:focus-within .input-icon {
            color: #C850C0;
            transform: scale(1.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #4158D0 0%, #C850C0 100%);
            color: white;
            border: none;
            padding: 18px 30px;
            border-radius: 30px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 30px 50px rgba(65, 88, 208, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 16px;
            background: linear-gradient(135deg, #4f5b62 0%, #2d3748 100%);
            color: white;
            text-decoration: none;
            border-radius: 30px;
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

        .message {
            max-width: 600px;
            width: 100%;
            margin: 20px auto;
            padding: 20px 30px;
            border-radius: 30px;
            font-weight: 600;
            text-align: center;
            animation: slideDown 0.5s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 1.1em;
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

        /* Progrès en temps réel (effet décoratif) */
        .progress-steps {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0 30px;
        }

        .step {
            width: 10px;
            height: 10px;
            border-radius: 10px;
            background: rgba(200, 80, 192, 0.2);
            transition: all 0.3s ease;
        }

        .step.active {
            width: 30px;
            background: linear-gradient(135deg, #4158D0, #C850C0);
        }

        /* Style pour les champs requis */
        .required::after {
            content: '*';
            color: #f56565;
            margin-left: 4px;
            font-size: 1.2em;
        }

        /* Responsive design */
        @media (max-width: 640px) {
            body {
                padding: 20px;
            }

            .container {
                padding: 30px 20px;
            }

            h2 {
                font-size: 2em;
            }

            .header-icon {
                font-size: 4em;
            }

            input[type="text"],
            input[type="email"] {
                padding: 14px 15px 14px 50px;
                font-size: 15px;
            }

            .btn-submit {
                padding: 16px;
                font-size: 1.1em;
            }
        }

        /* Validation visuelle */
        input:valid {
            border-color: #48bb78;
        }

        input:invalid:not(:placeholder-shown) {
            border-color: #f56565;
        }

        /* Tooltip personnalisé */
        .tooltip {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 0.9em;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <?php if (!empty($error_message)): ?>
        <div class="message message-error">
            <span>⚠️</span>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="header-icon">👤✨</div>
        
        <h2>Nouveau Client</h2>

        <div class="progress-steps">
            <div class="step active"></div>
            <div class="step"></div>
            <div class="step"></div>
            <div class="step"></div>
            <div class="step"></div>
        </div>

        <form method="post" action="ajouter_client.php" id="clientForm">
            <div class="form-group">
                <label class="required">Nom</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" name="nom" placeholder="Ex: Dupont" required pattern="[A-Za-z\s\-]+" title="Veuillez entrer un nom valide">
                    <span class="tooltip">Obligatoire</span>
                </div>
            </div>

            <div class="form-group">
                <label class="required">Prénom</label>
                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input type="text" name="prenom" placeholder="Ex: Jean" required pattern="[A-Za-z\s\-]+" title="Veuillez entrer un prénom valide">
                </div>
            </div>

            <div class="form-group">
                <label class="required">Email</label>
                <div class="input-wrapper">
                    <span class="input-icon">📧</span>
                    <input type="email" name="email" placeholder="exemple@email.com" required title="Veuillez entrer un email valide">
                </div>
            </div>

            <div class="form-group">
                <label class="required">Adresse</label>
                <div class="input-wrapper">
                    <span class="input-icon">🏠</span>
                    <input type="text" name="adrese" placeholder="123 Rue Principale" required>
                </div>
            </div>

            <div class="form-group">
                <label class="required">Téléphone</label>
                <div class="input-wrapper">
                    <span class="input-icon">📱</span>
                    <input type="text" name="phone" placeholder="+33 6 12 34 56 78" required pattern="[0-9\s\+\-]+" title="Veuillez entrer un numéro de téléphone valide">
                </div>
            </div>

            <button type="submit" name="ajouter" class="btn-submit">
                <span>✨</span>
                Ajouter le client
                <span>✨</span>
            </button>
        </form>

        <a href="dashboard.php" class="btn-back">
            <span>←</span>
            Retour au tableau de bord
        </a>
    </div>

    <script>
        // Animation supplémentaire pour les champs
        const inputs = document.querySelectorAll('input');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.classList.remove('focused');
            });
        });

        // Validation en temps réel
        const form = document.getElementById('clientForm');
        form.addEventListener('submit', function(e) {
            const required = document.querySelectorAll('input[required]');
            let valid = true;
            
            required.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#f56565';
                    valid = false;
                } else {
                    field.style.borderColor = '#48bb78';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires');
            }
        });
    </script>

</body>
</html>