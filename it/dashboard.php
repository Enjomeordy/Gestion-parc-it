<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Dashboard IT';

// Statistiques
$totalMateriel = $pdo->query("SELECT COUNT(*) FROM materiel")->fetchColumn();
$materielDispo = $pdo->query("SELECT COUNT(*) FROM materiel WHERE statut = 'disponible'")->fetchColumn();
$demandesAttente = $pdo->query("SELECT COUNT(*) FROM demandes WHERE statut = 'en_attente'")->fetchColumn();
$pannesActives = $pdo->query("SELECT COUNT(*) FROM pannes WHERE statut != 'resolue'")->fetchColumn();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Dashboard IT</h1>
        
        <div class="row">
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body">
                        <i class='bx bxs-devices'></i>
                        <div class="stat-number"><?php echo $totalMateriel; ?></div>
                        <div>Total Matériel</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="card-body">
                        <i class='bx bx-check-circle'></i>
                        <div class="stat-number"><?php echo $materielDispo; ?></div>
                        <div>Matériel Disponible</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                    <div class="card-body">
                        <i class='bx bxs-file-plus'></i>
                        <div class="stat-number"><?php echo $demandesAttente; ?></div>
                        <div>Demandes en attente</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <div class="card-body">
                        <i class='bx bxs-wrench'></i>
                        <div class="stat-number"><?php echo $pannesActives; ?></div>
                        <div>Pannes en cours</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Dernières demandes</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr><th>Employé</th><th>Type</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $demandes = $pdo->query("
                                    SELECT d.*, u.nom as employe_nom 
                                    FROM demandes d 
                                    JOIN utilisateurs u ON d.employe_id = u.id 
                                    ORDER BY d.date_demande DESC LIMIT 5
                                ")->fetchAll();
                                ?>
                                <?php foreach($demandes as $demande): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($demande['employe_nom']); ?></td>
                                    <td><?php echo $demande['materiel_type']; ?></td>
                                    <td><span class="badge badge-<?php echo $demande['statut']; ?>"><?php echo $demande['statut']; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <a href="demandes.php" class="btn btn-sm btn-primary">Voir toutes les demandes</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Dernières pannes signalées</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr><th>Matériel</th><th>Urgence</th><th>Statut</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $pannes = $pdo->query("
                                    SELECT p.*, m.asset_id 
                                    FROM pannes p 
                                    JOIN materiel m ON p.materiel_id = m.id 
                                    ORDER BY p.date_declaration DESC LIMIT 5
                                ")->fetchAll();
                                ?>
                                <?php foreach($pannes as $panne): ?>
                                <tr>
                                    <td><?php echo $panne['asset_id']; ?></td>
                                    <td><span class="badge bg-warning"><?php echo $panne['urgence']; ?></span></td>
                                    <td><span class="badge badge-<?php echo $panne['statut']; ?>"><?php echo $panne['statut']; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <a href="pannes.php" class="btn btn-sm btn-primary">Voir toutes les pannes</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>