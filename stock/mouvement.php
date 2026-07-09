<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();
$id = (int)($_GET['id'] ?? $_POST['produit_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    messageFlash("Produit introuvable.", 'erreur');
    rediriger('liste.php');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] === 'sortie' ? 'sortie' : 'entree';
    $quantite = (float)($_POST['quantite'] ?? 0);
    $motif = trim($_POST['motif'] ?? '');

    if ($quantite <= 0) {
        $erreurs[] = "La quantité doit être supérieure à zéro.";
    }
    if ($type === 'sortie' && $quantite > (float)$produit['quantite']) {
        $erreurs[] = "Quantité insuffisante en stock (disponible : " . formatQuantite($produit['quantite'], $produit['unite']) . ").";
    }

    if (empty($erreurs)) {
        $pdo->beginTransaction();

        $nouvelleQuantite = $type === 'entree'
            ? (float)$produit['quantite'] + $quantite
            : (float)$produit['quantite'] - $quantite;

        $stmt = $pdo->prepare("UPDATE produits SET quantite = :qte WHERE id = :id");
        $stmt->execute(['qte' => $nouvelleQuantite, 'id' => $id]);

        $stmt = $pdo->prepare("INSERT INTO mouvements_stock (produit_id, type, quantite, motif) VALUES (:pid, :type, :qte, :motif)");
        $stmt->execute(['pid' => $id, 'type' => $type, 'qte' => $quantite, 'motif' => $motif ?: null]);

        $pdo->commit();

        $libelleType = $type === 'entree' ? 'Entrée' : 'Sortie';
        messageFlash("$libelleType enregistrée pour « {$produit['nom']} ».");
        rediriger('liste.php');
    }
}

$base = '../';
$pageActive = 'stock-liste';
$titrePage = 'Mouvement de stock';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Stock</div>
        <h1>Mouvement — « <?= e($produit['nom']) ?> »</h1>
    </div>
    <a href="liste.php" class="btn btn-ghost">&larr; Retour à la liste</a>
</div>

<?php if (!empty($erreurs)): ?>
    <div class="flash erreur"><?= implode('<br>', array_map('e', $erreurs)) ?></div>
<?php endif; ?>

<div class="card form-card">
    <p style="margin-top:0;color:var(--ink-soft);font-size:13.5px;">
        Quantité actuelle : <strong><?= formatQuantite($produit['quantite'], $produit['unite']) ?></strong>
        &nbsp;·&nbsp; Seuil d'alerte : <?= formatQuantite($produit['seuil_alerte'], $produit['unite']) ?>
    </p>

    <form method="post">
        <input type="hidden" name="produit_id" value="<?= (int)$produit['id'] ?>">

        <div class="form-row">
            <label>Type de mouvement</label>
            <select name="type">
                <option value="entree">Entrée (réception / achat)</option>
                <option value="sortie">Sortie (consommation / perte)</option>
            </select>
        </div>

        <div class="form-row">
            <label for="quantite">Quantité (<?= e($produit['unite']) ?>)</label>
            <input type="number" step="0.01" min="0.01" id="quantite" name="quantite" required>
        </div>

        <div class="form-row">
            <label for="motif">Motif / commentaire</label>
            <input type="text" id="motif" name="motif" placeholder="Ex. Livraison fournisseur, service du midi...">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Enregistrer le mouvement</button>
            <a href="liste.php" class="btn btn-ghost">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
