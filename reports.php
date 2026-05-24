<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireIT();

$page_title = 'Rapports';

$totalUsers = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$totalMateriel = $pdo->query("SELECT COUNT(*) FROM materiel")->fetchColumn();

$totalDemandes = $pdo->query("SELECT COUNT(*) FROM demandes")->fetchColumn();
$demandeAttente = $pdo->query("SELECT COUNT(*) FROM demandes WHERE statut = 'en_attente'")->fetchColumn();
$demandeValidee = $pdo->query("SELECT COUNT(*) FROM demandes WHERE statut = 'validee'")->fetchColumn();
$demandeAnnulee = $pdo->query("SELECT COUNT(*) FROM demandes WHERE statut = 'annulee'")->fetchColumn();

$totalPannes = $pdo->query("SELECT COUNT(*) FROM pannes")->fetchColumn();
$pannesEnCours = $pdo->query("SELECT COUNT(*) FROM pannes WHERE statut != 'resolue'")->fetchColumn();
$pannesResolues = $pdo->query("SELECT COUNT(*) FROM pannes WHERE statut = 'resolue'")->fetchColumn();

$recentDemandes = $pdo->query("SELECT d.*, u.nom AS employe_nom FROM demandes d JOIN utilisateurs u ON d.employe_id = u.id ORDER BY d.date_demande DESC LIMIT 5")->fetchAll();
$recentPannes = $pdo->query("SELECT p.*, m.asset_id FROM pannes p LEFT JOIN materiel m ON p.materiel_id = m.id ORDER BY p.date_declaration DESC LIMIT 5")->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3">Rapports</h1>
                <p class="text-muted">Synthèse des indicateurs et impressions</p>
            </div>
            <button type="button" class="btn btn-secondary no-print" onclick="window.print();">
                <i class='bx bx-printer'></i> Imprimer le rapport
            </button>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <i class='bx bx-user'></i>
                        <div class="stat-number"><?php echo $totalUsers; ?></div>
                        <div>Utilisateurs</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="card-body">
                        <i class='bx bxs-devices'></i>
                        <div class="stat-number"><?php echo $totalMateriel; ?></div>
                        <div>Matériel total</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                    <div class="card-body">
                        <i class='bx bxs-file-plus'></i>
                        <div class="stat-number"><?php echo $totalDemandes; ?></div>
                        <div>Demandes</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <div class="card-body">
                        <i class='bx bxs-wrench'></i>
                        <div class="stat-number"><?php echo $totalPannes; ?></div>
                        <div>Pannes</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Demandes en attente</h5>
                        <p class="display-6"><?php echo $demandeAttente; ?></p>
                        <small class="text-muted">Total des demandes non traitées</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Demandes validées</h5>
                        <p class="display-6"><?php echo $demandeValidee; ?></p>
                        <small class="text-muted">Demandes acceptées</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Demandes annulées</h5>
                        <p class="display-6"><?php echo $demandeAnnulee; ?></p>
                        <small class="text-muted">Demandes refusées ou annulées</small>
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
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Employé</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($recentDemandes) === 0): ?>
                                        <tr><td colspan="3" class="text-center">Aucune demande</td></tr>
                                    <?php else: ?>
                                        <?php foreach($recentDemandes as $demande): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($demande['date_demande'])); ?></td>
                                                <td><?php echo htmlspecialchars($demande['employe_nom']); ?></td>
                                                <td><?php echo ucfirst(str_replace('_', ' ', $demande['statut'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Dernières pannes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Matériel</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($recentPannes) === 0): ?>
                                        <tr><td colspan="3" class="text-center">Aucune panne</td></tr>
                                    <?php else: ?>
                                        <?php foreach($recentPannes as $panne): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($panne['date_declaration'])); ?></td>
                                                <td><?php echo htmlspecialchars($panne['asset_id'] ?? 'N/A'); ?></td>
                                                <td><?php echo ucfirst(str_replace('_', ' ', $panne['statut'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
