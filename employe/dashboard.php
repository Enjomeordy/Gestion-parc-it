<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAuth();

if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'it') {
    header('Location: ../index.php');
    exit();
}

$page_title = 'Mon Espace';

$user_id = $_SESSION['user_id'];

// Statistiques personnelles
$mesDemandes = $pdo->prepare("SELECT COUNT(*) FROM demandes WHERE employe_id = ?");
$mesDemandes->execute([$user_id]);
$nbDemandes = $mesDemandes->fetchColumn();

$mesPannes = $pdo->prepare("SELECT COUNT(*) FROM pannes WHERE employe_id = ?");
$mesPannes->execute([$user_id]);
$nbPannes = $mesPannes->fetchColumn();

$demandesEnAttente = $pdo->prepare("SELECT COUNT(*) FROM demandes WHERE employe_id = ? AND statut = 'en_attente'");
$demandesEnAttente->execute([$user_id]);
$nbEnAttente = $demandesEnAttente->fetchColumn();

// Mon matériel assigné
$monMateriel = $pdo->prepare("SELECT * FROM materiel WHERE utilisateur_id = ?");
$monMateriel->execute([$user_id]);
$mesEquipements = $monMateriel->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <!-- <h1 class="h3 mb-4">Bonjour, <?php echo htmlspecialchars($_SESSION['nom']); ?> !</h1> -->
        
        <div class="row">
            <div class="col-md-4">
                <div class="card stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body">
                        <i class='bx bxs-shopping-bag-alt'></i>
                        <div class="stat-number"><?php echo $nbDemandes; ?></div>
                        <div>Demandes effectuées</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body">
                        <i class='bx bxs-error-alt'></i>
                        <div class="stat-number"><?php echo $nbPannes; ?></div>
                        <div>Pannes déclarées</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                    <div class="card-body">
                        <i class='bx bx-time'></i>
                        <div class="stat-number"><?php echo $nbEnAttente; ?></div>
                        <div>Demandes en attente</div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if(count($mesEquipements) > 0): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class='bx bxs-devices'></i> Matériel qui m'est assigné</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Asset ID</th><th>Type</th><th>Marque / Modèle</th><th>Numéro de série</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($mesEquipements as $equip): ?>
                        <tr>
                            <td><?php echo $equip['asset_id']; ?></td>
                            <td><?php echo str_replace('_', ' ', $equip['type']); ?></td>
                            <td><?php echo $equip['marque'] . ' ' . $equip['modele']; ?></td>
                            <td><?php echo $equip['numero_serie']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <i class='bx bxs-shopping-bag-alt' style="font-size: 3rem; color: #667eea;"></i>
                        <h5 class="mt-3">Demander du matériel</h5>
                        <p>Vous avez besoin d'un nouvel équipement ? Faites une demande.</p>
                        <a href="demander_materiel.php" class="btn btn-primary">Faire une demande</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <i class='bx bxs-wrench' style="font-size: 3rem; color: #dc3545;"></i>
                        <h5 class="mt-3">Déclarer une panne</h5>
                        <p>Un équipement ne fonctionne plus ? Signalez-le rapidement.</p>
                        <a href="declarer_panne.php" class="btn btn-danger">Déclarer une panne</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>