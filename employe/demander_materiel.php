<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAuth();

if ($_SESSION['role'] != 'employe') {
    header('Location: ../index.php');
    exit();
}

$page_title = 'Demander du matériel';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $materiel_type = $_POST['materiel_type'];
    $justification = $_POST['justification'];
    
    $stmt = $pdo->prepare("INSERT INTO demandes (employe_id, materiel_type, justification) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $materiel_type, $justification]);
    
    $success = "Votre demande a bien été enregistrée. Un technicien la traitera dans les plus brefs délais.";
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Demander du matériel</h1>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Type de matériel *</label>
                        <select name="materiel_type" class="form-select" required>
                            <option value="">Choisissez...</option>
                            <option value="pc_fixe">PC Fixe</option>
                            <option value="portable">Ordinateur portable</option>
                            <option value="ecran">Écran</option>
                            <option value="clavier">Clavier</option>
                            <option value="souris">Souris</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Justification *</label>
                        <textarea name="justification" class="form-control" rows="4" required placeholder="Expliquez pourquoi vous avez besoin de ce matériel..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class='bx bx-send'></i> Envoyer la demande</button>
                    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>