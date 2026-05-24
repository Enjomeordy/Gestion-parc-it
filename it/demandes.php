<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$page_title = 'Gestion des Demandes';

$demandes = $pdo->query("
    SELECT d.*, u.nom as employe_nom, u.service 
    FROM demandes d 
    JOIN utilisateurs u ON d.employe_id = u.id 
    ORDER BY 
        CASE d.statut 
            WHEN 'en_attente' THEN 1 
            ELSE 2 
        END,
        d.date_demande DESC
")->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="container-fluid">
        <h1 class="h3 mb-4"><i class='bx bxs-file-plus'></i> Gestion des Demandes de Matériel</h1>
        
        <?php if($msg == 'validated'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class='bx bx-check-circle'></i> Demande validée avec succès
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif($msg == 'canceled'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class='bx bx-x-circle'></i> Demande annulée
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Liste des demandes</h5>
            </div>
            <div class="card-body">
                <?php if(count($demandes) == 0): ?>
                    <div class="text-center py-5">
                        <i class='bx bxs-inbox' style="font-size: 4rem; color: #ccc;"></i>
                        <p class="mt-3">Aucune demande pour le moment</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Employé</th>
                                    <th>Service</th>
                                    <th>Matériel demandé</th>
                                    <th>Justification</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($demandes as $demande): ?>
                                <tr class="<?php echo $demande['statut'] == 'en_attente' ? 'table-warning' : ''; ?>">
                                    <td><?php echo date('d/m/Y H:i', strtotime($demande['date_demande'])); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($demande['employe_nom']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($demande['service'] ?? '-'); ?></td>
                                    <td>
                                        <?php 
                                        $type_labels = [
                                            'pc_fixe' => '💻 PC Fixe',
                                            'portable' => '📱 Ordinateur portable',
                                            'ecran' => '🖥️ Écran',
                                            'clavier' => '⌨️ Clavier',
                                            'souris' => '🖱️ Souris',
                                            'serveur' => '🗄️ Serveur',
                                            'autre' => '🔧 Autre'
                                        ];
                                        echo $type_labels[$demande['materiel_type']] ?? $demande['materiel_type'];
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars(substr($demande['justification'], 0, 60)); ?>...</td>
                                    <td>
                                        <?php if($demande['statut'] == 'en_attente'): ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class='bx bx-time'></i> En attente
                                            </span>
                                        <?php elseif($demande['statut'] == 'validee'): ?>
                                            <span class="badge bg-success">
                                                <i class='bx bx-check'></i> Validée
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                <i class='bx bx-x'></i> Annulée
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($demande['statut'] == 'en_attente'): ?>
                                            <a href="validate_demande.php?id=<?php echo $demande['id']; ?>" 
                                               class="btn btn-sm btn-success btn-icon" 
                                               onclick="return confirm('Valider cette demande ? Le matériel sera réservé pour cet employé.')"
                                               title="Valider la demande">
                                                <i class='bx bx-check'></i> Valider
                                            </a>
                                            <a href="cancel_demande.php?id=<?php echo $demande['id']; ?>" 
                                               class="btn btn-sm btn-danger btn-icon" 
                                               onclick="return confirm('Annuler cette demande ? Cette action est irréversible.')"
                                               title="Annuler la demande">
                                                <i class='bx bx-x'></i> Annuler
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">
                                                <i class='bx bx-calendar-check'></i> 
                                                Traité le <?php echo date('d/m/Y', strtotime($demande['date_traitement'])); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>