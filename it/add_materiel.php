<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Ajouter du matériel';
$error = '';
$success = '';

// Générer un asset_id automatique
$lastId = $pdo->query("SELECT MAX(id) as max_id FROM materiel")->fetch();
$newId = ($lastId['max_id'] ?? 0) + 1;
$suggestedAssetId = "EQ-" . str_pad($newId, 4, '0', STR_PAD_LEFT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $asset_id = $_POST['asset_id'];
    $type = $_POST['type'];
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $numero_serie = $_POST['numero_serie'];
    $date_achat = $_POST['date_achat'] ?: null;
    $fin_garantie = $_POST['fin_garantie'] ?: null;
    $localisation = $_POST['localisation'];
    $notes = $_POST['notes'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO materiel (asset_id, type, marque, modele, numero_serie, date_achat, fin_garantie, localisation, notes, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'disponible')");
        $stmt->execute([$asset_id, $type, $marque, $modele, $numero_serie, $date_achat, $fin_garantie, $localisation, $notes]);
        $success = "Matériel ajouté avec succès";
        
        // Réinitialiser le formulaire
        $lastId = $pdo->query("SELECT MAX(id) as max_id FROM materiel")->fetch();
        $newId = ($lastId['max_id'] ?? 0) + 1;
        $suggestedAssetId = "EQ-" . str_pad($newId, 4, '0', STR_PAD_LEFT);
        
        // Vider les valeurs POST
        $_POST = [];
    } catch(PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4"><i class='bx bx-plus-circle'></i> Ajouter du matériel</h1>
        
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
                            <input type="text" name="asset_id" class="form-control" value="<?php echo htmlspecialchars($_POST['asset_id'] ?? $suggestedAssetId); ?>" required>
                            <small class="text-muted">Identifiant unique du matériel (ex: PC-ADMIN-01)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type *</label>
                            <select name="type" class="form-select" required>
                                <option value="pc_fixe" <?php echo ($_POST['type'] ?? '') == 'pc_fixe' ? 'selected' : ''; ?>>PC Fixe</option>
                                <option value="portable" <?php echo ($_POST['type'] ?? '') == 'portable' ? 'selected' : ''; ?>>Ordinateur portable</option>
                                <option value="ecran" <?php echo ($_POST['type'] ?? '') == 'ecran' ? 'selected' : ''; ?>>Écran</option>
                                <option value="clavier" <?php echo ($_POST['type'] ?? '') == 'clavier' ? 'selected' : ''; ?>>Clavier</option>
                                <option value="souris" <?php echo ($_POST['type'] ?? '') == 'souris' ? 'selected' : ''; ?>>Souris</option>
                                <option value="serveur" <?php echo ($_POST['type'] ?? '') == 'serveur' ? 'selected' : ''; ?>>Serveur</option>
                                <option value="autre" <?php echo ($_POST['type'] ?? '') == 'autre' ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Marque</label>
                            <input type="text" name="marque" class="form-control" value="<?php echo htmlspecialchars($_POST['marque'] ?? ''); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Modèle</label>
                            <input type="text" name="modele" class="form-control" value="<?php echo htmlspecialchars($_POST['modele'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Numéro de série</label>
                            <input type="text" name="numero_serie" class="form-control" value="<?php echo htmlspecialchars($_POST['numero_serie'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date d'achat</label>
                            <input type="date" name="date_achat" class="form-control" value="<?php echo $_POST['date_achat'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fin de garantie</label>
                            <input type="date" name="fin_garantie" class="form-control" value="<?php echo $_POST['fin_garantie'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Localisation</label>
                            <input type="text" name="localisation" class="form-control" value="<?php echo htmlspecialchars($_POST['localisation'] ?? ''); ?>" placeholder="Ex: Bureau 101, Stock, Salle serveur...">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Ajouter</button>
                    <a href="materiel.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>