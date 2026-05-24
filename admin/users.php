<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

$page_title = 'Gestion des Utilisateurs';

// Suppression d'utilisateur
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ? AND role != 'admin'");
    $stmt->execute([$id]);
    header('Location: users.php?msg=deleted');
    exit();
}

// Changement de rôle
if (isset($_POST['change_role'])) {
    $user_id = $_POST['user_id'];
    $new_role = $_POST['new_role'];
    $stmt = $pdo->prepare("UPDATE utilisateurs SET role = ? WHERE id = ? AND role != 'admin'");
    $stmt->execute([$new_role, $user_id]);
    header('Location: users.php?msg=updated');
    exit();
}

$users = $pdo->query("SELECT * FROM utilisateurs ORDER BY created_at DESC")->fetchAll();
$msg = $_GET['msg'] ?? '';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Gestion des Utilisateurs</h1>
            <a href="add_user.php" class="btn btn-primary"><i class='bx bx-user-plus'></i> Ajouter un utilisateur</a>
        </div>
        
        <?php if($msg == 'deleted'): ?>
            <div class="alert alert-success">Utilisateur supprimé avec succès</div>
        <?php elseif($msg == 'updated'): ?>
            <div class="alert alert-success">Rôle modifié avec succès</div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Service</th><th>Rôle</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['nom']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['service'] ?? '-'); ?></td>
                            <td>
                                <?php if($user['role'] != 'admin'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="new_role" onchange="this.form.submit()" class="form-select form-select-sm" style="width: auto; display: inline-block;">
                                        <option value="employe" <?php echo $user['role'] == 'employe' ? 'selected' : ''; ?>>Employé</option>
                                        <option value="it" <?php echo $user['role'] == 'it' ? 'selected' : ''; ?>>IT</option>
                                    </select>
                                    <input type="hidden" name="change_role" value="1">
                                </form>
                                <?php else: ?>
                                    <span class="badge bg-danger">Administrateur</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning btn-icon">
                                    <i class='bx bx-edit'></i>
                                </a>
                                <?php if($user['role'] != 'admin'): ?>
                                <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger btn-icon" onclick="return confirm('Supprimer cet utilisateur ?')">
                                    <i class='bx bx-trash'></i>
                                </a>
                                <?php endif; ?>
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