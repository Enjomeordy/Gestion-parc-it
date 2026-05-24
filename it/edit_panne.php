<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Gérer la panne';
$error = '';
$success = '';

$panne_id = $_GET['id'] ?? 0;

// Récupérer les infos de la panne
$stmt = $pdo->prepare("
    SELECT p.*, m.asset_id, m.type as materiel_type, u.nom as employe_nom 
    FROM pannes p 
    JOIN materiel m ON p.materiel_id = m.id 
    JOIN utilisateurs u ON p.employe_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$panne_id]);
$panne = $stmt->fetch();

if (!$panne) {
    header('Location: pannes.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statut = $_POST['statut'];
    $notes = $_POST['notes'];
    $date_resolution = ($statut == 'resolue') ? date('Y-m-d H:i:s') : null;
    
    try {
        $update = $pdo->prepare("UPDATE pannes SET statut = ?, notes_technicien = ?, date_resolution = ? WHERE id = ?");
        $update->execute([$statut, $notes, $date_resolution, $panne_id]);
        
        // Si la panne est résolue, remettre le matériel en état
        if ($statut == 'resolue') {
            $updateMateriel = $pdo->prepare("UPDATE materiel SET statut = 'disponible' WHERE id = ?");
            $updateMateriel->execute([$panne['materiel_id']]);
        } elseif ($statut == 'en_cours') {
            $updateMateriel = $pdo->prepare("UPDATE materiel SET statut = 'maintenance' WHERE id = ?");
            $updateMateriel->execute([$panne['materiel_id']]);
        }
        
        $success = "Panne mise à jour avec succès";
        
        // Recharger les données
        $stmt = $pdo->prepare("
            SELECT p.*, m.asset_id, m.type as materiel_type, u.nom as employe_nom 
            FROM pannes p 
            JOIN materiel m ON p.materiel_id = m.id 
            JOIN utilisateurs u ON p.employe_id = u.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$panne_id]);
        $panne = $stmt->fetch();
        
    } catch(PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}

// Récupérer l'historique des interventions
$historique = $pdo->prepare("
    SELECT * FROM pannes 
    WHERE materiel_id = ? AND id != ? 
    ORDER BY date_declaration DESC LIMIT 5
");
$historique->execute([$panne['materiel_id'], $panne_id]);
$anciennesPannes = $historique->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Gérer la panne</h1>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informations de la panne</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 30%;">Matériel</th>
                                <td><?php echo $panne['asset_id']; ?> (<?php echo str_replace('_', ' ', $panne['materiel_type']); ?>)</td>
                            </tr>
                            <tr>
                                <th>Employé concerné</th>
                                <td><?php echo htmlspecialchars($panne['employe_nom']); ?></td>
                            </tr>
                            <tr>
                                <th>Date de déclaration</th>
                                <td><?php echo date('d/m/Y H:i', strtotime($panne['date_declaration'])); ?></td>
                            </tr>
                            <tr>
                                <th>Niveau d'urgence initial</th>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $panne['urgence'] == 'critique' ? 'danger' : 
                                            ($panne['urgence'] == 'haute' ? 'warning' : 
                                            ($panne['urgence'] == 'moyenne' ? 'info' : 'secondary')); 
                                    ?>">
                                        <?php echo ucfirst($panne['urgence']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Description du problème</th>
                                <td><?php echo nl2br(htmlspecialchars($panne['description'])); ?></td>
                            </tr>
                        </table>
                        
                        <form method="POST" class="mt-4">
                            <div class="mb-3">
                                <label class="form-label">Statut de l'intervention</label>
                                <select name="statut" class="form-select" required>
                                    <option value="en_attente" <?php echo $panne['statut'] == 'en_attente' ? 'selected' : ''; ?>>
                                        📋 En attente de traitement
                                    </option>
                                    <option value="en_cours" <?php echo $panne['statut'] == 'en_cours' ? 'selected' : ''; ?>>
                                        🔧 En cours de réparation
                                    </option>
                                    <option value="resolue" <?php echo $panne['statut'] == 'resolue' ? 'selected' : ''; ?>>
                                        ✅ Résolue
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Notes du technicien</label>
                                <textarea name="notes" class="form-control" rows="5" placeholder="Décrivez les actions effectuées, les pièces changées, etc..."><?php echo htmlspecialchars($panne['notes_technicien'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class='bx bx-save'></i> Mettre à jour</button>
                            <a href="pannes.php" class="btn btn-secondary">Retour à la liste</a>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Historique des pannes</h5>
                    </div>
                    <div class="card-body">
                        <?php if(count($anciennesPannes) > 0): ?>
                            <div class="list-group">
                                <?php foreach($anciennesPannes as $ancienne): ?>
                                    <div class="list-group-item">
                                        <small class="text-muted"><?php echo date('d/m/Y', strtotime($ancienne['date_declaration'])); ?></small>
                                        <div><?php echo htmlspecialchars(substr($ancienne['description'], 0, 50)); ?>...</div>
                                        <span class="badge badge-<?php echo $ancienne['statut']; ?>"><?php echo $ancienne['statut']; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">Aucun historique pour ce matériel</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>