<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = getConnexion();

// --- Dépenses du jour ---
$stmt = $pdo->prepare("SELECT COALESCE(SUM(montant),0) AS total FROM depenses WHERE date_depense = CURDATE()");
$stmt->execute();
$depensesJour = $stmt->fetch()['total'];

// --- Dépenses du mois ---
$stmt = $pdo->prepare("SELECT COALESCE(SUM(montant),0) AS total FROM depenses WHERE MONTH(date_depense) = MONTH(CURDATE()) AND YEAR(date_depense) = YEAR(CURDATE())");
$stmt->execute();
$depensesMois = $stmt->fetch()['total'];

// --- Valeur totale du stock ---
$stmt = $pdo->query("SELECT COALESCE(SUM(quantite * prix_unitaire),0) AS valeur, COUNT(*) AS nb FROM produits");
$stockInfo = $stmt->fetch();

// --- Produits en alerte ---
$stmt = $pdo->query("SELECT * FROM produits WHERE quantite <= seuil_alerte ORDER BY (quantite - seuil_alerte) ASC");
$produitsAlerte = $stmt->fetchAll();

// --- Dernières dépenses ---
$stmt = $pdo->query("SELECT * FROM depenses ORDER BY date_depense DESC, id DESC LIMIT 6");
$dernieresDepenses = $stmt->fetchAll();

// --- Derniers mouvements de stock ---
$stmt = $pdo->query("SELECT m.*, p.nom, p.unite FROM mouvements_stock m JOIN produits p ON p.id = m.produit_id ORDER BY m.date_mouvement DESC, m.id DESC LIMIT 6");
$derniersMouvements = $stmt->fetchAll();

$base = '';
$pageActive = 'dashboard';
$titrePage = 'Tableau de bord';
require __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow"><?= date('l d F Y') ?></div>
        <h1>Tableau de bord</h1>
    </div>
    <a href="depenses/ajouter.php" class="btn btn-accent">+ Nouvelle dépense</a>
</div>

<div class="grid-kpi">
    <div class="card kpi">
        <div class="kpi-label">Dépenses aujourd'hui</div>
        <div class="kpi-value accent"><?= formatMontant($depensesJour) ?></div>
    </div>
    <div class="card kpi">
        <div class="kpi-label">Dépenses ce mois-ci</div>
        <div class="kpi-value"><?= formatMontant($depensesMois) ?></div>
    </div>
    <div class="card kpi">
        <div class="kpi-label">Valeur du stock</div>
        <div class="kpi-value herb"><?= formatMontant($stockInfo['valeur']) ?></div>
    </div>
    <div class="card kpi">
        <div class="kpi-label">Produits en alerte</div>
        <div class="kpi-value <?= count($produitsAlerte) > 0 ? 'danger' : '' ?>"><?= count($produitsAlerte) ?> / <?= $stockInfo['nb'] ?></div>
    </div>
</div>

<div class="two-col">
    <div class="card panel">
        <h2>Dernières dépenses</h2>
        <?php if (empty($dernieresDepenses)): ?>
            <div class="empty-state">Aucune dépense enregistrée pour le moment.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Date</th><th>Libellé</th><th>Catégorie</th><th class="num">Montant</th></tr>
                </thead>
                <tbody>
                <?php foreach ($dernieresDepenses as $d): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($d['date_depense'])) ?></td>
                        <td><?= e($d['libelle']) ?></td>
                        <td><?= e($d['categorie']) ?></td>
                        <td class="num montant"><?= formatMontant($d['montant']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card panel">
        <h2>Alertes de stock</h2>
        <?php if (empty($produitsAlerte)): ?>
            <div class="empty-state">Tous les stocks sont à un niveau correct.</div>
        <?php else: ?>
            <?php foreach ($produitsAlerte as $p): ?>
                <div class="alerte-stock">
                    <span class="nom"><?= e($p['nom']) ?></span>
                    <span class="detail"><?= formatQuantite($p['quantite'], $p['unite']) ?> / seuil <?= formatQuantite($p['seuil_alerte'], $p['unite']) ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div class="card panel">
    <h2>Derniers mouvements de stock</h2>
    <?php if (empty($derniersMouvements)): ?>
        <div class="empty-state">Aucun mouvement enregistré.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Date</th><th>Produit</th><th>Type</th><th class="num">Quantité</th><th>Motif</th></tr>
            </thead>
            <tbody>
            <?php foreach ($derniersMouvements as $m): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($m['date_mouvement'])) ?></td>
                    <td><?= e($m['nom']) ?></td>
                    <td>
                        <?php if ($m['type'] === 'entree'): ?>
                            <span class="badge ok">Entrée</span>
                        <?php else: ?>
                            <span class="badge epuise">Sortie</span>
                        <?php endif; ?>
                    </td>
                    <td class="num"><?= formatQuantite($m['quantite'], $m['unite']) ?></td>
                    <td><?= e($m['motif']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
