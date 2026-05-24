<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Modifier le matériel';
$error = '';
$success = '';

$materiel_id = $_GET['id'] ?? 0;

// Récupérer les infos du matériel
$stmt = $pdo->prepare("SELECT * FROM materiel WHERE id = ?");
$stmt->execute([$materiel_id]);
$materiel = $stmt->fetch();

if (!$materiel) {
    header('Location: materiel.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $asset_id = $_POST['asset_id'];
    $type = $_POST['type'];
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $numero_serie = $_POST['numero_serie'];
    $date_achat = $_POST['date_achat'] ?: null;
    $fin_garantie = $_POST['fin_garantie'] ?: null;
    $statut = $_POST['statut'];
    $localisation = $_POST['localisation'];
    $notes = $_POST['notes'];
    
    try {
        $stmt = $pdo->prepare("UPDATE materiel SET asset_id = ?, type = ?, marque = ?, modele = ?, numero_serie = ?, date_achat = ?, fin_garantie = ?, statut = ?, localisation = ?, notes = ? WHERE id = ?");
        $stmt->execute([$asset_id, $type, $marque, $modele, $numero_serie, $date_achat, $fin_garantie, $statut, $localisation, $notes, $materiel_id]);
        $success = "Matériel modifié avec succès";
        
        // Recharger les données
        $stmt = $pdo->prepare("SELECT * FROM materiel WHERE id = ?");
        $stmt->execute([$materiel_id]);
        $materiel = $stmt->fetch();
    } catch(PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Modifier le matériel</h1>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Asset ID *</label>
                            <input type="text" name="asset_id" class="form-control" value="<?php echo htmlspecialchars($materiel['asset_id']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type *</label>
                            <select name="type" class="form-select" required>
                                <option value="pc_fixe" <?php echo $materiel['type'] == 'pc_fixe' ? 'selected' : ''; ?>>PC Fixe</option>
                                <option value="portable" <?php echo $materiel['type'] == 'portable' ? 'selected' : ''; ?>>Ordinateur portable</option>
                                <option value="ecran" <?php echo $materiel['type'] == 'ecran' ? 'selected' : ''; ?>>Écran</option>
                                <option value="clavier" <?php echo $materiel['type'] == 'clavier' ? 'selected' : ''; ?>>Clavier</option>
                                <option value="souris" <?php echo $materiel['type'] == 'souris' ? 'selected' : ''; ?>>Souris</option>
                                <option value="serveur" <?php echo $materiel['type'] == 'serveur' ? 'selected' : ''; ?>>Serveur</option>
                                <option value="autre" <?php echo $materiel['type'] == 'autre' ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Marque</label>
                            <input type="text" name="marque" class="form-control" value="<?php echo htmlspecialchars($materiel['marque']); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Modèle</label>
                            <input type="text" name="modele" class="form-control" value="<?php echo htmlspecialchars($materiel['modele']); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Numéro de série</label>
                            <input type="text" name="numero_serie" class="form-control" value="<?php echo htmlspecialchars($materiel['numero_serie']); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date d'achat</label>
                            <input type="date" name="date_achat" class="form-control" value="<?php echo $materiel['date_achat']; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fin de garantie</label>
                            <input type="date" name="fin_garantie" class="form-control" value="<?php echo $materiel['fin_garantie']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select name="statut" class="form-select">
                                <option value="disponible" <?php echo $materiel['statut'] == 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                                <option value="attribue" <?php echo $materiel['statut'] == 'attribue' ? 'selected' : ''; ?>>Attribué</option>
                                <option value="en_panne" <?php echo $materiel['statut'] == 'en_panne' ? 'selected' : ''; ?>>En panne</option>
                                <option value="maintenance" <?php echo $materiel['statut'] == 'maintenance' ? 'selected' : ''; ?>>En maintenance</option>
                                <option value="reforme" <?php echo $materiel['statut'] == 'reforme' ? 'selected' : ''; ?>>Réformé</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Localisation</label>
                            <input type="text" name="localisation" class="form-control" value="<?php echo htmlspecialchars($materiel['localisation']); ?>">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($materiel['notes']); ?></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Enregistrer</button>
                    <a href="materiel.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>