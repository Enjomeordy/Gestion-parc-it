<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Gestion du Matériel';

// Assigner du matériel
if (isset($_POST['assigner'])) {
    $materiel_id = $_POST['materiel_id'];
    $user_id = $_POST['user_id'];
    $stmt = $pdo->prepare("UPDATE materiel SET utilisateur_id = ?, statut = 'attribue' WHERE id = ?");
    $stmt->execute([$user_id, $materiel_id]);
    header('Location: materiel.php?msg=assigned');
    exit();
}

// Libérer du matériel
if (isset($_GET['liberer'])) {
    $id = $_GET['liberer'];
    $stmt = $pdo->prepare("UPDATE materiel SET utilisateur_id = NULL, statut = 'disponible' WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: materiel.php?msg=freed');
    exit();
}

$materiel = $pdo->query("
    SELECT m.*, u.nom as utilisateur_nom 
    FROM materiel m 
    LEFT JOIN utilisateurs u ON m.utilisateur_id = u.id 
    ORDER BY m.created_at DESC
")->fetchAll();

$employes = $pdo->query("SELECT id, nom, service FROM utilisateurs WHERE role = 'employe'")->fetchAll();
$msg = $_GET['msg'] ?? '';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Gestion du Parc Matériel</h1>
            <a href="add_materiel.php" class="btn btn-primary"><i class='bx bx-plus-circle'></i> Ajouter du matériel</a>
        </div>
        
        <?php if($msg == 'assigned'): ?>
            <div class="alert alert-success">Matériel assigné avec succès</div>
        <?php elseif($msg == 'freed'): ?>
            <div class="alert alert-info">Matériel libéré</div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Asset ID</th><th>Type</th><th>Modèle</th><th>Assigné à</th><th>Statut</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($materiel as $item): ?>
                        <tr>
                            <td><?php echo $item['asset_id']; ?></td>
                            <td><?php echo str_replace('_', ' ', $item['type']); ?></td>
                            <td><?php echo $item['marque'] . ' ' . $item['modele']; ?></td>
                            <td>
                                <?php if($item['statut'] == 'attribue' && $item['utilisateur_nom']): ?>
                                    <?php echo htmlspecialchars($item['utilisateur_nom']); ?>
                                    <a href="?liberer=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning btn-icon" onclick="return confirm('Libérer ce matériel ?')">
                                        <i class='bx bx-log-out'></i>
                                    </a>
                                <?php elseif($item['statut'] == 'disponible'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="materiel_id" value="<?php echo $item['id']; ?>">
                                        <select name="user_id" class="form-select form-select-sm" style="width: auto; display: inline-block;" required>
                                            <option value="">Assigner à...</option>
                                            <?php foreach($employes as $emp): ?>
                                                <option value="<?php echo $emp['id']; ?>"><?php echo htmlspecialchars($emp['nom']); ?> (<?php echo $emp['service']; ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="assigner" class="btn btn-sm btn-success btn-icon">
                                            <i class='bx bx-user-plus'></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">Non assigné</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $item['statut']; ?>"><?php echo $item['statut']; ?></span>
                            </td>
                            <td>
                                <a href="edit_materiel.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning btn-icon">
                                    <i class='bx bx-edit'></i>
                                </a>
                                <a href="delete_materiel.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger btn-icon" onclick="return confirm('Supprimer ce matériel ?')">
                                    <i class='bx bx-trash'></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>