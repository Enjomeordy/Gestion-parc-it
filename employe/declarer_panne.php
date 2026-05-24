<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAuth();

if ($_SESSION['role'] != 'employe') {
    header('Location: ../index.php');
    exit();
}

$page_title = 'Déclarer une panne';
$success = '';
$error = '';

// Récupérer le matériel assigné à l'employé
$monMateriel = $pdo->prepare("SELECT * FROM materiel WHERE utilisateur_id = ? AND statut != 'reforme'");
$monMateriel->execute([$_SESSION['user_id']]);
$mesEquipements = $monMateriel->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $materiel_id = $_POST['materiel_id'];
    $description = $_POST['description'];
    $urgence = $_POST['urgence'];
    
    // Vérifier que le matériel appartient bien à l'employé
    $check = $pdo->prepare("SELECT id FROM materiel WHERE id = ? AND utilisateur_id = ?");
    $check->execute([$materiel_id, $_SESSION['user_id']]);
    
    if ($check->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO pannes (materiel_id, employe_id, description, urgence) VALUES (?, ?, ?, ?)");
        $stmt->execute([$materiel_id, $_SESSION['user_id'], $description, $urgence]);
        
        // Mettre à jour le statut du matériel
        $update = $pdo->prepare("UPDATE materiel SET statut = 'en_panne' WHERE id = ?");
        $update->execute([$materiel_id]);
        
        $success = "Panne déclarée avec succès. Le service IT va prendre en charge votre demande.";
    } else {
        $error = "Matériel non trouvé ou ne vous appartient pas.";
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Déclarer une panne</h1>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(count($mesEquipements) == 0): ?>
            <div class="alert alert-warning">
                <i class='bx bx-info-circle'></i> Vous n'avez aucun matériel assigné pour le moment.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Matériel concerné *</label>
                            <select name="materiel_id" class="form-select" required>
                                <option value="">Sélectionnez l'équipement...</option>
                                <?php foreach($mesEquipements as $equip): ?>
                                    <option value="<?php echo $equip['id']; ?>">
                                        <?php echo $equip['asset_id']; ?> - <?php echo $equip['marque'] . ' ' . $equip['modele']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Niveau d'urgence *</label>
                            <select name="urgence" class="form-select" required>
                                <option value="basse">Basse - Peut attendre quelques jours</option>
                                <option value="moyenne">Moyenne - Gênant mais fonctionnel</option>
                                <option value="haute">Haute - Bloquant partiellement</option>
                                <option value="critique">Critique - Totalement bloqué</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description du problème *</label>
                            <textarea name="description" class="form-control" rows="5" required placeholder="Décrivez précisément la panne..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger"><i class='bx bx-error-circle'></i> Déclarer la panne</button>
                        <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>