<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    messageFlash("Produit introuvable.", 'erreur');
    rediriger('liste.php');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '') ?: 'Divers';
    $unite = trim($_POST['unite'] ?? '') ?: 'unité';
    $quantite = (float)($_POST['quantite'] ?? 0);
    $seuil = (float)($_POST['seuil_alerte'] ?? 0);
    $prix = (float)($_POST['prix_unitaire'] ?? 0);

    if ($nom === '') $erreurs[] = "Le nom du produit est obligatoire.";
    if ($quantite < 0) $erreurs[] = "La quantité ne peut pas être négative.";
    if ($seuil < 0) $erreurs[] = "Le seuil d'alerte ne peut pas être négatif.";
    if ($prix < 0) $erreurs[] = "Le prix unitaire ne peut pas être négatif.";

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("UPDATE produits SET nom=:nom, categorie=:cat, unite=:unite, quantite=:qte, seuil_alerte=:seuil, prix_unitaire=:prix WHERE id=:id");
        $stmt->execute([
            'nom' => $nom, 'cat' => $categorie, 'unite' => $unite,
            'qte' => $quantite, 'seuil' => $seuil, 'prix' => $prix, 'id' => $id,
        ]);
        messageFlash("Le produit « $nom » a été mis à jour.");
        rediriger('liste.php');
    }
    $produit = array_merge($produit, $_POST);
}

$base = '../';
$pageActive = 'stock-liste';
$titrePage = 'Modifier ' . $produit['nom'];
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Stock</div>
        <h1>Modifier « <?= e($produit['nom']) ?> »</h1>
    </div>
    <a href="liste.php" class="btn btn-ghost">&larr; Retour à la liste</a>
</div>

<?php if (!empty($erreurs)): ?>
    <div class="flash erreur"><?= implode('<br>', array_map('e', $erreurs)) ?></div>
<?php endif; ?>

<div class="card form-card">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$produit['id'] ?>">

        <div class="form-row">
            <label for="nom">Nom du produit</label>
            <input type="text" id="nom" name="nom" value="<?= e($produit['nom']) ?>" required>
        </div>

        <div class="form-grid-2">
            <div class="form-row">
                <label for="categorie">Catégorie</label>
                <input type="text" id="categorie" name="categorie" value="<?= e($produit['categorie']) ?>">
            </div>
            <div class="form-row">
                <label for="unite">Unité de mesure</label>
                <input type="text" id="unite" name="unite" value="<?= e($produit['unite']) ?>">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-row">
                <label for="quantite">Quantité actuelle</label>
                <input type="number" step="0.01" min="0" id="quantite" name="quantite" value="<?= e((string)$produit['quantite']) ?>">
            </div>
            <div class="form-row">
                <label for="seuil_alerte">Seuil d'alerte</label>
                <input type="number" step="0.01" min="0" id="seuil_alerte" name="seuil_alerte" value="<?= e((string)$produit['seuil_alerte']) ?>">
            </div>
        </div>

        <div class="form-row">
            <label for="prix_unitaire">Prix unitaire (Ar)</label>
            <input type="number" step="0.01" min="0" id="prix_unitaire" name="prix_unitaire" value="<?= e((string)$produit['prix_unitaire']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Enregistrer les modifications</button>
            <a href="liste.php" class="btn btn-ghost">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
