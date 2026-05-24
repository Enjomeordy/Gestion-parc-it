<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

$page_title = 'Modifier un utilisateur';
$error = '';
$success = '';

$user_id = $_GET['id'] ?? 0;

// Récupérer les infos de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: users.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $service = $_POST['service'];
    $telephone = $_POST['telephone'];
    
    try {
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, role = ?, service = ?, telephone = ? WHERE id = ?");
        $stmt->execute([$nom, $email, $role, $service, $telephone, $user_id]);
        $success = "Utilisateur modifié avec succès";
        
        // Recharger les données
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    } catch(PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Modifier l'utilisateur</h1>
        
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
                            <label class="form-label">Nom complet *</label>
                            <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rôle *</label>
                            <select name="role" class="form-select" <?php echo $user['role'] == 'admin' ? 'disabled' : ''; ?> required>
                                <option value="employe" <?php echo $user['role'] == 'employe' ? 'selected' : ''; ?>>Employé</option>
                                <option value="it" <?php echo $user['role'] == 'it' ? 'selected' : ''; ?>>IT</option>
                                <?php if($user['role'] == 'admin'): ?>
                                    <option value="admin" selected>Administrateur</option>
                                <?php endif; ?>
                            </select>
                            <?php if($user['role'] == 'admin'): ?>
                                <small class="text-muted">Le rôle Admin ne peut pas être modifié</small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Service</label>
                            <input type="text" name="service" class="form-control" value="<?php echo htmlspecialchars($user['service'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="<?php echo htmlspecialchars($user['telephone'] ?? ''); ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Enregistrer</button>
                    <a href="users.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>