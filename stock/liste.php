<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();

$recherche = trim($_GET['q'] ?? '');
$categorieFiltre = trim($_GET['categorie'] ?? '');

$sql = "SELECT * FROM produits WHERE 1=1";
$params = [];

if ($recherche !== '') {
    $sql .= " AND nom LIKE :q";
    $params['q'] = '%' . $recherche . '%';
}
if ($categorieFiltre !== '') {
    $sql .= " AND categorie = :cat";
    $params['cat'] = $categorieFiltre;
}
$sql .= " ORDER BY nom ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll();

$categories = $pdo->query("SELECT DISTINCT categorie FROM produits ORDER BY categorie")->fetchAll(PDO::FETCH_COLUMN);

$base = '../';
$pageActive = 'stock-liste';
$titrePage = 'Produits en stock';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Stock</div>
        <h1>Produits en stock</h1>
    </div>
    <a href="ajouter.php" class="btn btn-accent">+ Ajouter un produit</a>
</div>

<form method="get" class="filtres">
    <div class="form-row">
        <label for="q">Rechercher</label>
        <input type="text" id="q" name="q" placeholder="Nom du produit" value="<?= e($recherche) ?>">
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
    <?php if ($recherche !== '' || $categorieFiltre !== ''): ?>
        <a href="liste.php" class="btn btn-ghost">Réinitialiser</a>
    <?php endif; ?>
</form>

<div class="card panel">
    <?php if (empty($produits)): ?>
        <div class="empty-state">Aucun produit ne correspond à votre recherche.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Niveau de stock</th>
                    <th>Statut</th>
                    <th class="num">Prix unitaire</th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produits as $p):
                $statut = statutStock((float)$p['quantite'], (float)$p['seuil_alerte']);
                $plafond = max((float)$p['quantite'], (float)$p['seuil_alerte'] * 1.5, 1);
                $pourcentage = min(100, round(((float)$p['quantite'] / $plafond) * 100));
                $libelleStatut = ['ok' => 'Suffisant', 'bas' => 'Stock bas', 'epuise' => 'Épuisé'][$statut];
            ?>
                <tr>
                    <td><strong><?= e($p['nom']) ?></strong></td>
                    <td><?= e($p['categorie']) ?></td>
                    <td>
                        <div class="jauge">
                            <div class="jauge-piste">
                                <div class="jauge-remplissage <?= $statut ?>" style="width: <?= $pourcentage ?>%;"></div>
                            </div>
                            <span class="jauge-texte"><?= formatQuantite($p['quantite'], $p['unite']) ?></span>
                        </div>
                    </td>
                    <td><span class="badge <?= $statut ?>"><?= $libelleStatut ?></span></td>
                    <td class="num montant"><?= formatMontant($p['prix_unitaire']) ?></td>
                    <td class="actions">
                        <a href="mouvement.php?id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Mouvement</a>
                        <a href="modifier.php?id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Modifier</a>
                        <a href="supprimer.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Supprimer définitivement « <?= e($p['nom']) ?> » ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
