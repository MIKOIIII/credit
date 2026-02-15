<?php
session_start();
include "db.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
$sql = "SELECT * FROM client WHERE id_user = $id_user";
$result = mysqli_query($conn, $sql);

// حساب الإحصائيات
$total_clients = mysqli_num_rows($result);
$sql_credits = "SELECT SUM(amount) as total_credits FROM cridit c JOIN client cl ON c.id_client = cl.id_client WHERE cl.id_user = $id_user";
$result_credits = mysqli_query($conn, $sql_credits);
$total_credits = mysqli_fetch_assoc($result_credits)['total_credits'] ?? 0;

$sql_payments = "SELECT SUM(amount) as total_payments FROM paiement p JOIN client cl ON p.id_client = cl.id_client WHERE cl.id_user = $id_user";
$result_payments = mysqli_query($conn, $sql_payments);
$total_payments = mysqli_fetch_assoc($result_payments)['total_payments'] ?? 0;

$remaining_balance = $total_credits - $total_payments;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #6c5ce7;
            --secondary: #a29bfe;
            --success: #00b894;
            --warning: #fdcb6e;
            --danger: #d63031;
            --dark: #2d3436;
            --light: #f5f6fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #f8f9fa, #e1f5fe);
            margin: 0;
            padding: 0;
            color: #333;
            min-height: 100vh;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .welcome-section h2 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }

        .welcome-section p {
            color: #666;
            font-size: 1.1rem;
        }

        .top-bar {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .top-bar a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #fff;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(108, 92, 231, 0.3);
        }

        .top-bar a:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4);
        }

        .top-bar a.logout {
            background: linear-gradient(135deg, var(--danger) 0%, #e17055 100%);
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .stat-card.clients { border-left-color: var(--primary); }
        .stat-card.credits { border-left-color: var(--warning); }
        .stat-card.payments { border-left-color: var(--success); }
        .stat-card.balance { border-left-color: var(--danger); }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-card.clients .stat-icon { background: var(--primary); }
        .stat-card.credits .stat-icon { background: var(--warning); }
        .stat-card.payments .stat-icon { background: var(--success); }
        .stat-card.balance .stat-icon { background: var(--danger); }

        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 0.2rem;
            color: var(--dark);
        }

        .stat-info p {
            color: #666;
            font-size: 0.9rem;
        }

        .clients-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section-header h3 {
            color: var(--dark);
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-bar {
            display: flex;
            gap: 0.5rem;
        }

        .search-bar input {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 50px;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-bar input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(108, 92, 231, 0.2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: var(--primary);
            color: white;
            font-size: 16px;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 0.3rem;
            flex-wrap: wrap;
        }

        .actions a,
        .actions button {
            margin: 2px;
            padding: 6px 10px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .btn-view {
            background-color: #26a69a;
            color: white;
        }

        .btn-cridit {
            background-color: #ffa726;
            color: white;
        }

        .btn-paiement {
            background-color: #66bb6a;
            color: white;
        }

        .btn-edit {
            background-color: #fdd835;
            color: black;
        }

        .btn-delete {
            background-color: #ef5350;
            color: white;
        }

        .btn-view:hover,
        .btn-cridit:hover,
        .btn-paiement:hover,
        .btn-edit:hover,
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #ddd;
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                text-align: center;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 8px;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="welcome-section">
                <h2><i class="fas fa-tachometer-alt"></i> Bienvenue, <?= $username ?></h2>
                <p>Gérez vos clients et leurs dettes efficacement</p>
            </div>
            <div class="top-bar">
                <a href="ajouter_client.php"><i class="fas fa-user-plus"></i> Ajouter un client</a>
                <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </div>

        <div class="stats-cards">
            <div class="stat-card clients">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $total_clients ?></h3>
                    <p>Clients Totaux</p>
                </div>
            </div>
            <div class="stat-card credits">
                <div class="stat-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="stat-info">
                    <h3><?= number_format($total_credits, 2) ?> DH</h3>
                    <p>Total des Crédits</p>
                </div>
            </div>
            <div class="stat-card payments">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3><?= number_format($total_payments, 2) ?> DH</h3>
                    <p>Total des Paiements</p>
                </div>
            </div>
            <div class="stat-card balance">
                <div class="stat-icon">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <div class="stat-info">
                    <h3><?= number_format($remaining_balance, 2) ?> DH</h3>
                    <p>Solde Restant</p>
                </div>
            </div>
        </div>

        <div class="clients-section">
            <div class="section-header">
                <h3><i class="fas fa-list"></i> Liste des clients</h3>
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Rechercher un client...">
                    <button style="background: var(--primary); color: white; border: none; padding: 0.5rem 1rem; border-radius: 50px; cursor: pointer;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <table id="clientsTable">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['prenom']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['adrese']) ?></td>
                        <td class="actions">
                            <a href="view_clients.php?id=<?= $row['id_client'] ?>" class="btn-view" title="Voir détails">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="add_cridit.php?id_client=<?= $row['id_client'] ?>" class="btn-cridit" title="Ajouter crédit">
                                <i class="fas fa-plus"></i> Crédit
                            </a>
                            <a href="add_paiement.php?id_client=<?= $row['id_client'] ?>" class="btn-paiement" title="Ajouter paiement">
                                <i class="fas fa-money-bill-wave"></i> Paiement
                            </a>
                            <form method="post" action="modifier_client.php" style="display:inline;">
                                <input type="hidden" name="modifier" value="<?= $row['id_client'] ?>">
                                <button type="submit" class="btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </form>
                            <form method="post" action="supprimer_client.php" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
                                <input type="hidden" name="supprimer" value="<?= $row['id_client'] ?>">
                                <button type="submit" class="btn-delete" title="Supprimer">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h3>Aucun client trouvé</h3>
                <p>Commencez par ajouter votre premier client</p>
                <a href="ajouter_client.php" class="login-btn" style="display: inline-flex; margin-top: 1rem;">
                    <i class="fas fa-user-plus"></i> Ajouter un client
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Recherche en temps réel
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#clientsTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>