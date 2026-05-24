<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAuth();

$page_title = 'Mes demandes';

$user_id = $_SESSION['user_id'];

$demandes = $pdo->prepare("
    SELECT d.*, CONCAT(u.nom, ' (', u.role, ')') as traite_par_nom
    FROM demandes d 
    LEFT JOIN utilisateurs u ON d.traite_par = u.id
    WHERE d.employe_id = ? 
    ORDER BY d.date_demande DESC
");
$demandes->execute([$user_id]);
$mesDemandes = $demandes->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4">Mes demandes de matériel</h1>
        
        <div class="card">
            <div class="card-body">
                <?php if(count($mesDemandes) == 0): ?>
                    <div class="text-center py-5">
                        <i class='bx bxs-inbox' style="font-size: 4rem; color: #ccc;"></i>
                        <p class="mt-3">Vous n'avez effectué aucune demande pour le moment.</p>
                        <a href="demander_materiel.php" class="btn btn-primary">Faire une demande</a>
                    </div>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr><th>Date</th><th>Matériel demandé</th><th>Justification</th><th>Statut</th><th>Traité par</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($mesDemandes as $demande): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($demande['date_demande'])); ?></td>
                                <td><?php echo str_replace('_', ' ', $demande['materiel_type']); ?></td>
                                <td><?php echo htmlspecialchars(substr($demande['justification'], 0, 60)); ?>...</td>
                                <td>
                                    <span class="badge badge-<?php echo $demande['statut']; ?>">
                                        <?php echo $demande['statut'] == 'en_attente' ? 'En attente' : ($demande['statut'] == 'validee' ? 'Validée' : 'Annulée'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo $demande['traite_par_nom'] ?? '-'; ?>
                                    <?php if($demande['date_traitement']): ?>
                                        <br><small class="text-muted">le <?php echo date('d/m/Y', strtotime($demande['date_traitement'])); ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>