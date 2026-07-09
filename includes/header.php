<?php
/**
 * Attendu avant l'inclusion :
 *   $base       -> chemin relatif vers la racine ('' ou '../')
 *   $pageActive -> identifiant de la page courante pour le menu
 *   $titrePage  -> titre affiché dans l'onglet du navigateur
 */
$base = $base ?? '';
$pageActive = $pageActive ?? '';
$titrePage = $titrePage ?? 'Gestion Restaurant';
$flash = recupererFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?> — Gestion Restaurant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div>
            <div class="brand">
                <span class="brand-mark">&#127860;</span>
                <span class="brand-title">Chez Nous</span>
            </div>
       </div>

        <nav class="nav-group">
            <a class="nav-link <?= $pageActive === 'dashboard' ? 'active' : '' ?>" href="<?= $base ?>index.php">
                &#128202; Tableau de bord
            </a>

            <div class="nav-eyebrow">Stock</div>
            <a class="nav-link <?= $pageActive === 'stock-liste' ? 'active' : '' ?>" href="<?= $base ?>stock/liste.php">
                &#128230; Produits
            </a>
            <a class="nav-link <?= $pageActive === 'stock-ajouter' ? 'active' : '' ?>" href="<?= $base ?>stock/ajouter.php">
                &#10133; Ajouter un produit
            </a>
            <a class="nav-link <?= $pageActive === 'stock-historique' ? 'active' : '' ?>" href="<?= $base ?>stock/historique.php">
                &#128337; Historique mouvements
            </a>

            <div class="nav-eyebrow">Dépenses</div>
            <a class="nav-link <?= $pageActive === 'depenses-liste' ? 'active' : '' ?>" href="<?= $base ?>depenses/liste.php">
                &#128179; Dépenses
            </a>
            <a class="nav-link <?= $pageActive === 'depenses-ajouter' ? 'active' : '' ?>" href="<?= $base ?>depenses/ajouter.php">
                &#10133; Nouvelle dépense
            </a>
        </nav>
    </aside>

    <main class="main">
        <?php if ($flash): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['texte']) ?></div>
        <?php endif; ?>
