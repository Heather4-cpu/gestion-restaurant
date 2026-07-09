<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();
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
        $stmt = $pdo->prepare("INSERT INTO produits (nom, categorie, unite, quantite, seuil_alerte, prix_unitaire) VALUES (:nom, :cat, :unite, :qte, :seuil, :prix)");
        $stmt->execute([
            'nom' => $nom, 'cat' => $categorie, 'unite' => $unite,
            'qte' => $quantite, 'seuil' => $seuil, 'prix' => $prix,
        ]);
        messageFlash("Le produit « $nom » a été ajouté au stock.");
        rediriger('liste.php');
    }
}

$base = '../';
$pageActive = 'stock-ajouter';
$titrePage = 'Ajouter un produit';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Stock</div>
        <h1>Ajouter un produit</h1>
    </div>
    <a href="liste.php" class="btn btn-ghost">&larr; Retour à la liste</a>
</div>

<?php if (!empty($erreurs)): ?>
    <div class="flash erreur"><?= implode('<br>', array_map('e', $erreurs)) ?></div>
<?php endif; ?>

<div class="card form-card">
    <form method="post">
        <div class="form-row">
            <label for="nom">Nom du produit</label>
            <input type="text" id="nom" name="nom" placeholder="Ex. Riz blanc" value="<?= e($_POST['nom'] ?? '') ?>" required>
        </div>

        <div class="form-grid-2">
            <div class="form-row">
                <label for="categorie">Catégorie</label>
                <input type="text" id="categorie" name="categorie" placeholder="Ex. Céréales, Légumes..." value="<?= e($_POST['categorie'] ?? '') ?>">
            </div>
            <div class="form-row">
                <label for="unite">Unité de mesure</label>
                <input type="text" id="unite" name="unite" placeholder="kg, litre, unité..." value="<?= e($_POST['unite'] ?? '') ?>">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-row">
                <label for="quantite">Quantité initiale</label>
                <input type="number" step="0.01" min="0" id="quantite" name="quantite" value="<?= e($_POST['quantite'] ?? '0') ?>">
            </div>
            <div class="form-row">
                <label for="seuil_alerte">Seuil d'alerte</label>
                <input type="number" step="0.01" min="0" id="seuil_alerte" name="seuil_alerte" value="<?= e($_POST['seuil_alerte'] ?? '0') ?>">
            </div>
        </div>

        <div class="form-row">
            <label for="prix_unitaire">Prix unitaire (Ar)</label>
            <input type="number" step="0.01" min="0" id="prix_unitaire" name="prix_unitaire" value="<?= e($_POST['prix_unitaire'] ?? '0') ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Enregistrer le produit</button>
            <a href="liste.php" class="btn btn-ghost">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
