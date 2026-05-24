<?php
require_once 'config/database.php';

echo "<h1>Réinitialisation des mots de passe</h1>";

// Mots de passe en clair
$passwords = [
    'admin' => 'admin123',
    'it' => 'it123', 
    'employe' => 'employe123'
];

// Mettre à jour les mots de passe pour les comptes existants
$stmt = $pdo->prepare("SELECT id, email, role FROM utilisateurs");

try {
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    foreach ($users as $user) {
        // Déterminer le mot de passe selon le rôle
        if ($user['role'] == 'admin') {
            $plain_password = $passwords['admin'];
        } elseif ($user['role'] == 'it') {
            $plain_password = $passwords['it'];
        } else {
            $plain_password = $passwords['employe'];
        }
        
        // Hasher le nouveau mot de passe
        $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
        
        // Mettre à jour dans la base
        $update = $pdo->prepare("UPDATE utilisateurs SET password = ? WHERE id = ?");
        $update->execute([$hashed_password, $user['id']]);
        
        echo "<p style='color: green;'>✓ Mot de passe mis à jour pour : {$user['email']} ({$user['role']}) → mot de passe : <strong>{$plain_password}</strong></p>";
    }
    
    echo "<hr>";
    echo "<p style='color: blue;'>✅ Tous les mots de passe ont été réinitialisés !</p>";
    echo "<p><a href='login.php' class='btn btn-primary'>Aller à la page de connexion</a></p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}
?>