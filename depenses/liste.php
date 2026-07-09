<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();

$dateDebut = trim($_GET['debut'] ?? '');
$dateFin = trim($_GET['fin'] ?? '');
$categorieFiltre = trim($_GET['categorie'] ?? '');

$sql = "SELECT * FROM depenses WHERE 1=1";
$params = [];

if ($dateDebut !== '') {
    $sql .= " AND date_depense >= :debut";
    $params['debut'] = $dateDebut;
}
if ($dateFin !== '') {
    $sql .= " AND date_depense <= :fin";
    $params['fin'] = $dateFin;
}
if ($categorieFiltre !== '') {
    $sql .= " AND categorie = :cat";
    $params['cat'] = $categorieFiltre;
}
$sql .= " ORDER BY date_depense DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$depenses = $stmt->fetchAll();

$total = array_sum(array_column($depenses, 'montant'));

$categories = $pdo->query("SELECT DISTINCT categorie FROM depenses ORDER BY categorie")->fetchAll(PDO::FETCH_COLUMN);

$base = '../';
$pageActive = 'depenses-liste';
$titrePage = 'Dépenses';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Dépenses</div>
        <h1>Journal des dépenses</h1>
    </div>
    <a href="ajouter.php" class="btn btn-accent">+ Nouvelle dépense</a>
</div>

<form method="get" class="filtres">
    <div class="form-row">
        <label for="debut">Du</label>
        <input type="date" id="debut" name="debut" value="<?= e($dateDebut) ?>">
    </div>
    <div class="form-row">
        <label for="fin">Au</label>
        <input type="date" id="fin" name="fin" value="<?= e($dateFin) ?>">
    </div>
    <div class="form-row">
        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie">
            <option value="">Toutes</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>" <?= $categorieFiltre === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-ghost">Filtrer</button>
    <?php if ($dateDebut || $dateFin || $categorieFiltre): ?>
        <a href="liste.php" class="btn btn-ghost">Réinitialiser</a>
    <?php endif; ?>
</form>

<div class="grid-kpi">
    <div class="card kpi">
        <div class="kpi-label">Total pour cette sélection</div>
        <div class="kpi-value accent"><?= formatMontant($total) ?></div>
    </div>
    <div class="card kpi">
        <div class="kpi-label">Nombre de dépenses</div>
        <div class="kpi-value"><?= count($depenses) ?></div>
    </div>
</div>

<div class="card panel">
    <?php if (empty($depenses)): ?>
        <div class="empty-state">Aucune dépense ne correspond à votre recherche.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Libellé</th>
                    <th>Catégorie</th>
                    <th>Mode de paiement</th>
                    <th class="num">Montant</th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($depenses as $d): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($d['date_depense'])) ?></td>
                    <td>
                        <strong><?= e($d['libelle']) ?></strong>
                        <?php if (!empty($d['note'])): ?>
                            <div style="font-size:12px;color:var(--ink-soft);"><?= e($d['note']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><?= e($d['categorie']) ?></td>
                    <td><?= e($d['mode_paiement']) ?></td>
                    <td class="num montant"><?= formatMontant($d['montant']) ?></td>
                    <td class="actions">
                        <a href="modifier.php?id=<?= $d['id'] ?>" class="btn btn-ghost btn-sm">Modifier</a>
                        <a href="supprimer.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer cette dépense ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
