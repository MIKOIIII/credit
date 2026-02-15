<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du client</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(145deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            padding: 30px;
            position: relative;
            overflow-x: hidden;
        }

        /* Éléments décoratifs */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(52,152,219,0.03) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 30s infinite linear;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(46,204,113,0.03) 0%, transparent 70%);
            border-radius: 50%;
            animation: rotate 25s infinite linear reverse;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* En-tête avec carte client */
        .client-header {
            background: white;
            border-radius: 30px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.5);
            animation: slideDown 0.8s ease;
            position: relative;
            overflow: hidden;
        }

        .client-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            opacity: 0.1;
            border-radius: 50%;
            transform: translate(50%, -50%);
        }

        .client-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5em;
            color: white;
            box-shadow: 0 15px 30px rgba(52,152,219,0.3);
            animation: pulse 2s infinite;
            position: relative;
            border: 4px solid white;
        }

        .client-avatar::after {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            opacity: 0.5;
            z-index: -1;
            animation: ping 2s infinite;
        }

        @keyframes ping {
            75%, 100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        .client-info {
            flex: 1;
        }

        .client-name {
            font-size: 2.5em;
            font-weight: 700;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .client-meta {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            background: #f8fafc;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .meta-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            background: white;
        }

        .meta-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2em;
        }

        .meta-text {
            font-weight: 600;
            color: #2c3e50;
        }

        .meta-text small {
            display: block;
            font-weight: 400;
            color: #7f8c8d;
            font-size: 0.85em;
        }

        /* Sections de titres */
        .section-title {
            font-size: 1.8em;
            margin: 40px 0 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            padding-left: 20px;
        }

        .section-title i {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3em;
            box-shadow: 0 10px 20px rgba(52,152,219,0.3);
        }

        .section-title span {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 20px;
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .section-title:hover::after {
            width: 150px;
        }

        /* Tables modernes */
        .table-wrapper {
            background: white;
            border-radius: 25px;
            padding: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            overflow-x: auto;
            animation: slideUp 0.8s ease;
            border: 1px solid rgba(255,255,255,0.5);
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th {
            text-align: left;
            padding: 18px 20px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            font-weight: 600;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        th:first-child {
            border-radius: 15px 0 0 15px;
        }

        th:last-child {
            border-radius: 0 15px 15px 0;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #ecf0f1;
            color: #2c3e50;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            transform: scale(1.01);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Badges pour les montants */
        .amount-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            background: linear-gradient(135deg, #3498db15, #2ecc7115);
            color: #2c3e50;
        }

        .note-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #ecf0f1;
            border-radius: 50px;
            font-size: 0.9em;
            color: #7f8c8d;
        }

        /* Carte de résumé */
        .summary-card {
            background: white;
            border-radius: 30px;
            padding: 30px;
            margin: 40px 0;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            animation: slideUp 0.8s ease 0.2s both;
            border: 1px solid rgba(255,255,255,0.5);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(52,152,219,0.03) 0%, transparent 70%);
            animation: rotate 30s infinite linear;
        }

        .summary-item {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            border-radius: 20px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .summary-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 1.5em;
        }

        .summary-label {
            color: #7f8c8d;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .summary-value {
            font-size: 2.2em;
            font-weight: 700;
            color: #2c3e50;
        }

        .summary-value.positive {
            color: #27ae60;
        }

        .summary-value.negative {
            color: #e74c3c;
        }

        .summary-value small {
            font-size: 0.5em;
            font-weight: 400;
            color: #95a5a6;
        }

        /* Boutons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 32px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1em;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(44,62,80,0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(44,62,80,0.4);
        }

        .btn i {
            font-size: 1.2em;
            transition: transform 0.3s ease;
        }

        .btn:hover i {
            transform: translateX(-5px);
        }

        .btn-container {
            text-align: center;
            margin: 50px 0 20px;
        }

        /* Message vide */
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #95a5a6;
        }

        .empty-state i {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        /* Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .client-header {
                flex-direction: column;
                text-align: center;
                padding: 30px;
            }

            .client-meta {
                justify-content: center;
            }

            .client-name {
                font-size: 2em;
            }

            .section-title {
                font-size: 1.5em;
            }

            .summary-card {
                grid-template-columns: 1fr;
            }

            .btn {
                padding: 14px 28px;
                font-size: 1em;
            }
        }

        /* Tooltips personnalisés */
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
            background: #2c3e50;
            color: white;
            border-radius: 8px;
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
    <?php
    include "db.php";

    if (isset($_GET['id'])) {
        $id_client = mysqli_real_escape_string($conn, $_GET['id']);

        $client = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM client WHERE id_client = '$id_client'"));

        if (!$client) {
            echo "<div style='text-align:center; padding:50px;'><i class='fas fa-exclamation-circle' style='font-size:4em; color:#e74c3c;'></i><p style='margin-top:20px;'>Client non trouvé</p></div>";
            exit();
        }

        $cridits = mysqli_query($conn, "SELECT * FROM cridit WHERE id_client = '$id_client' ORDER BY date DESC");
        $total_cridit = 0;

        $paiements = mysqli_query($conn, "SELECT * FROM paiement WHERE id_client = '$id_client' ORDER BY date DESC");
        $total_paiement = 0;
    } else {
        echo "<div style='text-align:center; padding:50px;'><i class='fas fa-exclamation-circle' style='font-size:4em; color:#e74c3c;'></i><p style='margin-top:20px;'>Aucun client sélectionné</p></div>";
        exit();
    }
    ?>

    <!-- En-tête client -->
    <div class="client-header">
        <div class="client-avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="client-info">
            <div class="client-name">
                <?= htmlspecialchars($client['nom'] . " " . $client['prenom']) ?>
            </div>
            <div class="client-meta">
                <div class="meta-item" data-tooltip="Email du client">
                    <div class="meta-icon"><i class="fas fa-envelope"></i></div>
                    <div class="meta-text">
                        <?= htmlspecialchars($client['email']) ?>
                        <small>Email</small>
                    </div>
                </div>
                <div class="meta-item" data-tooltip="Téléphone du client">
                    <div class="meta-icon"><i class="fas fa-phone"></i></div>
                    <div class="meta-text">
                        <?= htmlspecialchars($client['phone']) ?>
                        <small>Téléphone</small>
                    </div>
                </div>
                <div class="meta-item" data-tooltip="Adresse du client">
                    <div class="meta-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="meta-text">
                        <?= htmlspecialchars($client['adrese']) ?>
                        <small>Adresse</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Crédits -->
    <div class="section-title">
        <i class="fas fa-hand-holding-usd"></i>
        <span>Historique des crédits</span>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Montant</th>
                    <th>Remarque</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($cridits) > 0) {
                    while ($row = mysqli_fetch_assoc($cridits)) {
                        $total_cridit += $row['amount']; ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                        <td><span class="amount-badge"><i class="fas fa-coins"></i> <?= number_format($row['amount'], 2) ?> DH</span></td>
                        <td><?= $row['note'] ? '<span class="note-badge"><i class="fas fa-sticky-note"></i> ' . htmlspecialchars($row['note']) . '</span>' : '<span class="note-badge" style="background:transparent;">—</span>' ?></td>
                    </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="3" class="empty-state">
                            <i class="fas fa-credit-card"></i>
                            <p>Aucun crédit enregistré pour ce client</p>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Paiements -->
    <div class="section-title">
        <i class="fas fa-money-bill-wave"></i>
        <span>Historique des paiements</span>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Montant</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($paiements) > 0) {
                    while ($row = mysqli_fetch_assoc($paiements)) {
                        $total_paiement += $row['amount']; ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                        <td><span class="amount-badge"><i class="fas fa-coins"></i> <?= number_format($row['amount'], 2) ?> DH</span></td>
                    </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="2" class="empty-state">
                            <i class="fas fa-credit-card"></i>
                            <p>Aucun paiement enregistré pour ce client</p>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Résumé financier -->
    <div class="summary-card">
        <div class="summary-item">
            <div class="summary-icon"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="summary-label">Total des crédits</div>
            <div class="summary-value"><?= number_format($total_cridit, 2) ?> <small>DH</small></div>
        </div>
        <div class="summary-item">
            <div class="summary-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="summary-label">Total des paiements</div>
            <div class="summary-value"><?= number_format($total_paiement, 2) ?> <small>DH</small></div>
        </div>
        <div class="summary-item">
            <div class="summary-icon"><i class="fas fa-balance-scale"></i></div>
            <div class="summary-label">Solde restant</div>
            <div class="summary-value <?= ($total_cridit - $total_paiement) > 0 ? 'negative' : 'positive' ?>">
                <?= number_format($total_cridit - $total_paiement, 2) ?> <small>DH</small>
            </div>
        </div>
    </div>

    <!-- Bouton retour -->
    <div class="btn-container">
        <a href="dashboard.php" class="btn">
            <i class="fas fa-arrow-left"></i>
            Retour au tableau de bord
        </a>
    </div>
</div>

</body>
</html>