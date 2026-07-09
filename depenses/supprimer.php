<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT libelle FROM depenses WHERE id = ?");
$stmt->execute([$id]);
$depense = $stmt->fetch();

if ($depense) {
    $stmt = $pdo->prepare("DELETE FROM depenses WHERE id = ?");
    $stmt->execute([$id]);
    messageFlash("La dépense « {$depense['libelle']} » a été supprimée.");
} else {
    messageFlash("Dépense introuvable.", 'erreur');
}

rediriger('liste.php');
