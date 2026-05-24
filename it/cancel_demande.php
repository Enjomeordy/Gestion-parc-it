<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireIT();

$demande_id = $_GET['id'] ?? 0;

// Récupérer la demande
$stmt = $pdo->prepare("SELECT * FROM demandes WHERE id = ? AND statut = 'en_attente'");
$stmt->execute([$demande_id]);
$demande = $stmt->fetch();

if ($demande) {
    // Annuler la demande
    $update = $pdo->prepare("UPDATE demandes SET statut = 'annulee', date_traitement = NOW(), traite_par = ? WHERE id = ?");
    $update->execute([$_SESSION['user_id'], $demande_id]);
    
    // Enregistrer dans les logs
    $log = $pdo->prepare("INSERT INTO logs (action, equipement_id, utilisateur) VALUES (?, ?, ?)");
    $log->execute(["Demande annulée", $demande_id, $_SESSION['nom']]);
}

header('Location: demandes.php?msg=canceled');
exit();
?>