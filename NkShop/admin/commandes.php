<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pdo = nkshop_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'], $_POST['order_id'])) {
    nkshop_require_admin();
    $oid = (int) $_POST['order_id'];
    $status = (string) $_POST['status'];
    $allowed = ['en_attente', 'confirmee', 'expediee', 'livree', 'annulee'];
    if ($oid > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $oid]);
        $_SESSION['flash_success'] = 'Statut mis à jour.';
    }
    redirect(nkshop_base_url('admin/commandes.php' . ($oid ? '?id=' . $oid : '')));
}

$viewId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$pageTitle = 'Commandes';
require_once __DIR__ . '/includes/admin_header.php';

if ($viewId > 0) {
    $stmt = $pdo->prepare(
        'SELECT o.*, u.email, u.name AS user_name
         FROM orders o
         JOIN users u ON u.id = o.user_id
         WHERE o.id = ?'
    );
    $stmt->execute([$viewId]);
    $order = $stmt->fetch();
    if (!$order) {
        $_SESSION['flash_error'] = 'Commande introuvable.';
        redirect(nkshop_base_url('admin/commandes.php'));
    }

    $lines = $pdo->prepare(
        'SELECT oi.*, p.name AS product_name
         FROM order_items oi
         JOIN products p ON p.id = oi.product_id
         WHERE oi.order_id = ?'
    );
    $lines->execute([$viewId]);
    $items = $lines->fetchAll();
    ?>
    <p><a href="<?= e(nkshop_base_url('admin/commandes.php')) ?>">&larr; Toutes les commandes</a></p>
    <h1>Commande n° <?= (int) $order['id'] ?></h1>
    <p>Client : <?= e($order['user_name']) ?> (<?= e($order['email']) ?>)</p>
    <p>Date : <?= e($order['created_at']) ?></p>
    <p>Total : <strong><?= number_format((float) $order['total'], 0, ',', ' ') ?> FC</strong></p>

    <form method="post" class="inline-form">
        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
        <label>
            Statut
            <select name="status">
                <?php
                $st = $order['status'];
                foreach (
                    [
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'expediee' => 'Expédiée',
                        'livree' => 'Livrée',
                        'annulee' => 'Annulée',
                    ] as $k => $label
                ): ?>
                    <option value="<?= e($k) ?>" <?= $st === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>

    <h2>Lignes</h2>
    <table class="table">
        <thead>
            <tr><th>Produit</th><th>Qté</th><th>Prix unit.</th><th>Sous-total</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $li): ?>
                <tr>
                    <td><?= e($li['product_name']) ?></td>
                    <td><?= (int) $li['quantity'] ?></td>
                    <td><?= number_format((float) $li['price_each'], 0, ',', ' ') ?> FC</td>
                    <td><?= number_format((float) $li['price_each'] * (int) $li['quantity'], 0, ',', ' ') ?> FC</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Livraison</h2>
    <div class="prose"><?= nl2br(e((string) $order['shipping_address'])) ?></div>
    <?php
    require_once __DIR__ . '/includes/admin_footer.php';
    return;
}

$stmt = $pdo->query(
    'SELECT o.id, o.total, o.status, o.created_at, u.email, u.name AS user_name
     FROM orders o
     JOIN users u ON u.id = o.user_id
     ORDER BY o.created_at DESC'
);
$orders = $stmt->fetchAll();
?>
<h1>Commandes</h1>
<table class="table">
    <thead>
        <tr>
            <th>N°</th>
            <th>Date</th>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= (int) $o['id'] ?></td>
                <td><?= e($o['created_at']) ?></td>
                <td><?= e($o['user_name']) ?></td>
                <td><?= number_format((float) $o['total'], 0, ',', ' ') ?> FC</td>
                <td><?= e($o['status']) ?></td>
                <td><a href="<?= e(nkshop_base_url('admin/commandes.php?id=' . (int) $o['id'])) ?>">Détail</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
