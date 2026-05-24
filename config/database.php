<?php
$host = 'localhost';
$dbname = 'gestion_parc_it';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

session_start();

// Calculer automatiquement l'URL de base du projet depuis le document root
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$currentDir = str_replace('\\', '/', realpath(__DIR__));
$projectPath = substr($currentDir, strlen($docRoot));
$projectPath = '/' . trim($projectPath, '/');
$baseUrl = dirname($projectPath);
if ($baseUrl === '/' || $baseUrl === '\\') {
    $baseUrl = '';
}
define('BASE_URL', $baseUrl);
?>