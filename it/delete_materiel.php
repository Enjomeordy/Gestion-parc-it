<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$materiel_id = $_GET['id'] ?? 0;

// Vérifier que le matériel n'est pas attribué
$stmt = $pdo->prepare("SELECT statut, utilisateur_id FROM materiel WHERE id = ?");
$stmt->execute([$materiel_id]);
$materiel = $stmt->fetch();

if ($materiel && $materiel['statut'] != 'attribue') {
    // Supprimer les pannes liées à ce matériel
    $deletePannes = $pdo->prepare("DELETE FROM pannes WHERE materiel_id = ?");
    $deletePannes->execute([$materiel_id]);
    
    // Supprimer le matériel
    $deleteMateriel = $pdo->prepare("DELETE FROM materiel WHERE id = ?");
    $deleteMateriel->execute([$materiel_id]);
}

header('Location: materiel.php?msg=deleted');
exit();
?>