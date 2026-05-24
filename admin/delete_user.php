<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

$user_id = $_GET['id'] ?? 0;

// Vérifier que ce n'est pas un admin et pas soi-même
$stmt = $pdo->prepare("SELECT role FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($user && $user['role'] != 'admin' && $user_id != $_SESSION['user_id']) {
    // Vérifier si l'utilisateur a du matériel assigné
    $check = $pdo->prepare("SELECT COUNT(*) FROM materiel WHERE utilisateur_id = ?");
    $check->execute([$user_id]);
    $hasMateriel = $check->fetchColumn();
    
    if ($hasMateriel > 0) {
        // Libérer le matériel avant de supprimer
        $update = $pdo->prepare("UPDATE materiel SET utilisateur_id = NULL, statut = 'disponible' WHERE utilisateur_id = ?");
        $update->execute([$user_id]);
    }
    
    // Supprimer les demandes de l'utilisateur
    $deleteDemandes = $pdo->prepare("DELETE FROM demandes WHERE employe_id = ?");
    $deleteDemandes->execute([$user_id]);
    
    // Supprimer les pannes déclarées par l'utilisateur
    $deletePannes = $pdo->prepare("DELETE FROM pannes WHERE employe_id = ?");
    $deletePannes->execute([$user_id]);
    
    // Supprimer l'utilisateur
    $deleteUser = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $deleteUser->execute([$user_id]);
}

header('Location: users.php?msg=deleted');
exit();
?>