<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$pdo = getConnexion();

$stmt = $pdo->query("SELECT m.*, p.nom, p.unite FROM mouvements_stock m JOIN produits p ON p.id = m.produit_id ORDER BY m.date_mouvement DESC, m.id DESC LIMIT 200");
$mouvements = $stmt->fetchAll();

$base = '../';
$pageActive = 'stock-historique';
$titrePage = 'Historique des mouvements';
require __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="page-eyebrow">Stock</div>
        <h1>Historique des mouvements</h1>
    </div>
    <a href="liste.php" class="btn btn-ghost">&larr; Retour à la liste</a>
</div>

<div class="card panel">
    <?php if (empty($mouvements)): ?>
        <div class="empty-state">Aucun mouvement enregistré pour le moment.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Date</th><th>Produit</th><th>Type</th><th class="num">Quantité</th><th>Motif</th></tr>
            </thead>
            <tbody>
            <?php foreach ($mouvements as $m): ?>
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

<?php require __DIR__ . '/../includes/footer.php'; ?>
