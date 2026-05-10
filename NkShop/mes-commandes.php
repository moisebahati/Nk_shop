<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

nkshop_require_login();

$pdo = nkshop_pdo();
$uid = (int) nkshop_user()['id'];

$stmt = $pdo->prepare(
    'SELECT id, total, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC'
);
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();

$pageTitle = 'Mes commandes';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <h1>Mes commandes</h1>
    <?php if ($orders === []): ?>
        <p>Vous n’avez pas encore passé de commande.</p>
        <a class="btn btn-primary" href="<?= e(nkshop_base_url('produits.php')) ?>">Découvrir les produits</a>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int) $o['id'] ?></td>
                        <td><?= e($o['created_at']) ?></td>
                        <td><?= number_format((float) $o['total'], 0, ',', ' ') ?> FC</td>
                        <td><?= e($o['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
