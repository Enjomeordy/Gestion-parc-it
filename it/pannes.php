<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Gestion des Pannes';

// Mettre à jour le statut d'une panne
if (isset($_POST['update_panne'])) {
    $panne_id = $_POST['panne_id'];
    $statut = $_POST['statut'];
    $notes = $_POST['notes'];
    $date_resolution = $statut == 'resolue' ? date('Y-m-d H:i:s') : null;
    
    $stmt = $pdo->prepare("UPDATE pannes SET statut = ?, notes_technicien = ?, date_resolution = ? WHERE id = ?");
    $stmt->execute([$statut, $notes, $date_resolution, $panne_id]);
    
    // Si la panne est résolue, remettre le matériel en état
    if ($statut == 'resolue') {
        $stmt2 = $pdo->prepare("UPDATE materiel m JOIN pannes p ON m.id = p.materiel_id SET m.statut = 'disponible' WHERE p.id = ?");
        $stmt2->execute([$panne_id]);
    }
    
    header('Location: pannes.php?msg=updated');
    exit();
}

$pannes = $pdo->query("
    SELECT p.*, m.asset_id, m.type as materiel_type, u.nom as employe_nom 
    FROM pannes p 
    JOIN materiel m ON p.materiel_id = m.id 
    JOIN utilisateurs u ON p.employe_id = u.id 
    ORDER BY 
        CASE p.statut 
            WHEN 'en_attente' THEN 1 
            WHEN 'en_cours' THEN 2 
            ELSE 3 
        END,
        p.urgence DESC,
        p.date_declaration DESC
")->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Gestion des Pannes</h1>
        
        <?php if($msg == 'updated'): ?>
            <div class="alert alert-success">Panne mise à jour avec succès</div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Date</th><th>Matériel</th><th>Employé</th><th>Description</th><th>Urgence</th><th>Statut</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($pannes as $panne): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($panne['date_declaration'])); ?></td>
                            <td><?php echo $panne['asset_id']; ?><br><small><?php echo $panne['materiel_type']; ?></small></td>
                            <td><?php echo htmlspecialchars($panne['employe_nom']); ?></td>
                            <td><?php echo htmlspecialchars(substr($panne['description'], 0, 60)); ?>...</td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $panne['urgence'] == 'critique' ? 'danger' : 
                                        ($panne['urgence'] == 'haute' ? 'warning' : 
                                        ($panne['urgence'] == 'moyenne' ? 'info' : 'secondary')); 
                                ?>">
                                    <?php echo $panne['urgence']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $panne['statut']; ?>">
                                    <?php echo $panne['statut']; ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#modal<?php echo $panne['id']; ?>">
                                    <i class='bx bx-edit'></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php foreach($pannes as $panne): ?>
            <!-- Modal de gestion de panne -->
            <div class="modal fade" id="modal<?php echo $panne['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Gérer la panne - <?php echo $panne['asset_id']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="panne_id" value="<?php echo $panne['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label">Description initiale</label>
                                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($panne['description'])); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Statut</label>
                                    <select name="statut" class="form-select" required>
                                        <option value="en_attente" <?php echo $panne['statut'] == 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                        <option value="en_cours" <?php echo $panne['statut'] == 'en_cours' ? 'selected' : ''; ?>>En cours</option>
                                        <option value="resolue" <?php echo $panne['statut'] == 'resolue' ? 'selected' : ''; ?>>Résolue</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Notes du technicien</label>
                                    <textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($panne['notes_technicien'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                <button type="submit" name="update_panne" class="btn btn-primary">Mettre à jour</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
<?php include '../includes/footer.php'; ?>