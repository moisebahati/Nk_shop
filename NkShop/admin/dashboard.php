<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Tableau de bord';
require_once __DIR__ . '/includes/admin_header.php';

$pdo = nkshop_pdo();

$revenue = (float) $pdo->query('SELECT COALESCE(SUM(total), 0) FROM orders')->fetchColumn();

$profitRow = $pdo->query(
    'SELECT COALESCE(SUM(oi.quantity * (oi.price_each - p.cost_price)), 0) AS marge
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id'
)->fetch();
$profit = (float) ($profitRow['marge'] ?? 0);

$orderCount = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();

$top = $pdo->query(
    'SELECT p.name, SUM(oi.quantity) AS qty_sold
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     GROUP BY p.id, p.name
     ORDER BY qty_sold DESC
     LIMIT 5'
)->fetchAll();
?>
<h1>Tableau de bord</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Chiffre d’affaires</h3>
        <p class="stat-value"><?= number_format($revenue, 0, ',', ' ') ?> FC</p>
        <p class="stat-hint">Total des commandes</p>
    </div>
    <div class="stat-card">
        <h3>Marge estimée</h3>
        <p class="stat-value"><?= number_format($profit, 0, ',', ' ') ?> FC</p>
        <p class="stat-hint">Basée sur le coût actuel des produits</p>
    </div>
    <div class="stat-card">
        <h3>Commandes</h3>
        <p class="stat-value"><?= $orderCount ?></p>
    </div>
</div>

<section class="section">
    <h2>Produits les plus vendus</h2>
    <?php if ($top === []): ?>
        <p>Aucune vente enregistrée pour le moment.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>Produit</th><th>Unités vendues</th></tr>
            </thead>
            <tbody>
                <?php foreach ($top as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?></td>
                        <td><?= (int) $row['qty_sold'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
