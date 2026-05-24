<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

$page_title = 'Dashboard Admin';

// Statistiques
$totalUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$totalMateriel = $pdo->query("SELECT COUNT(*) FROM materiel")->fetchColumn();
$totalDemandes = $pdo->query("SELECT COUNT(*) FROM demandes WHERE statut = 'en_attente'")->fetchColumn();
$totalPannes = $pdo->query("SELECT COUNT(*) FROM pannes WHERE statut = 'en_attente'")->fetchColumn();

// Derniers utilisateurs
$users = $pdo->query("SELECT * FROM utilisateurs ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Dashboard Administrateur</h1>
        
        <div class="row">
            <div class="col-md-3">
                <div class="card stat-card text-white">
                    <div class="card-body">
                        <i class='bx bx-users'></i>
                        <div class="stat-number"><?php echo $totalUsers; ?></div>
                        <div>Utilisateurs</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body">
                        <i class='bx bxs-devices'></i>
                        <div class="stat-number"><?php echo $totalMateriel; ?></div>
                        <div>Matériels</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body">
                        <i class='bx bxs-file-plus'></i>
                        <div class="stat-number"><?php echo $totalDemandes; ?></div>
                        <div>Demandes en attente</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="card-body">
                        <i class='bx bxs-wrench'></i>
                        <div class="stat-number"><?php echo $totalPannes; ?></div>
                        <div>Pannes actives</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Derniers utilisateurs inscrits</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['nom']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><span class="badge bg-info"><?php echo $user['role']; ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>