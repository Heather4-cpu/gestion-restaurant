<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$modesPaiement = ['Espèces', 'Mobile Money', 'Carte', 'Virement', 'Autre'];

$stmt = $pdo->prepare("SELECT * FROM depenses WHERE id = ?");
$stmt->execute([$id]);
$depense = $stmt->fetch();

if (!$depense) {
    messageFlash("Dépense introuvable.", 'erreur');
    rediriger('liste.php');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '') ?: 'Divers';
    $montant = (float)($_POST['montant'] ?? 0);
    $mode = in_array($_POST['mode_paiement'] ?? '', $modesPaiement, true) ? $_POST['mode_paiement'] : 'Espèces';
    $date = trim($_POST['date_depense'] ?? '') ?: date('Y-m-d');
    $note = trim($_POST['note'] ?? '');

    if ($libelle === '') $erreurs[] = "Le libellé est obligatoire.";
    if ($montant <= 0) $erreurs[] = "Le montant doit être supérieur à zéro.";

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("UPDATE depenses SET libelle=:lib, categorie=:cat, montant=:montant, mode_paiement=:mode, date_depense=:date, note=:note WHERE id=:id");
        $stmt->execute([
            'lib' => $libelle, 'cat' => $categorie, 'montant' => $montant,
            'mode' => $mode, 'date' => $date, 'note' => $note ?: null, 'id' => $id,
        ]);
        messageFlash("La dépense « $libelle » a été mise à jour.");
        rediriger('liste.php');
    }
    $depense = array_merge($depense, $_POST);
}

$base = '../';
$pageActive = 'depenses-liste';
$titrePage = 'Modifier la dépense';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Dépenses</div>
        <h1>Modifier la dépense</h1>
    </div>
    <a href="liste.php" class="btn btn-ghost">&larr; Retour à la liste</a>
</div>

<?php if (!empty($erreurs)): ?>
    <div class="flash erreur"><?= implode('<br>', array_map('e', $erreurs)) ?></div>
<?php endif; ?>

<div class="card form-card">
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$depense['id'] ?>">

        <div class="form-row">
            <label for="libelle">Libellé</label>
            <input type="text" id="libelle" name="libelle" value="<?= e($depense['libelle']) ?>" required>
        </div>

        <div class="form-grid-2">
            <div class="form-row">
                <label for="categorie">Catégorie</label>
                <input type="text" id="categorie" name="categorie" value="<?= e($depense['categorie']) ?>">
            </div>
            <div class="form-row">
                <label for="montant">Montant (Ar)</label>
                <input type="number" step="0.01" min="0.01" id="montant" name="montant" value="<?= e((string)$depense['montant']) ?>" required>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-row">
                <label for="mode_paiement">Mode de paiement</label>
                <select id="mode_paiement" name="mode_paiement">
                    <?php foreach ($modesPaiement as $mode): ?>
                        <option value="<?= e($mode) ?>" <?= $depense['mode_paiement'] === $mode ? 'selected' : '' ?>><?= e($mode) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <label for="date_depense">Date</label>
                <input type="date" id="date_depense" name="date_depense" value="<?= e($depense['date_depense']) ?>">
            </div>
        </div>

        <div class="form-row">
            <label for="note">Note (facultatif)</label>
            <textarea id="note" name="note" rows="3"><?= e($depense['note']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-accent">Enregistrer les modifications</button>
            <a href="liste.php" class="btn btn-ghost">Annuler</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
