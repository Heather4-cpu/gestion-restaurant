<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT nom FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if ($produit) {
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    messageFlash("Le produit « {$produit['nom']} » a été supprimé.");
} else {
    messageFlash("Produit introuvable.", 'erreur');
}

rediriger('liste.php');
