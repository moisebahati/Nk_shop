<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pdo = nkshop_pdo();
$_SESSION['cart'] = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $rid = (int) $_POST['remove_id'];
        unset($_SESSION['cart'][$rid]);
        $_SESSION['flash_success'] = 'Article retiré.';
        redirect(nkshop_base_url('panier.php'));
    }
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] ?? [] as $pid => $qty) {
            $pid = (int) $pid;
            $qty = (int) $qty;
            if ($qty < 1) {
                unset($_SESSION['cart'][$pid]);
            } else {
                $_SESSION['cart'][$pid] = $qty;
            }
        }
        $_SESSION['flash_success'] = 'Panier mis à jour.';
        redirect(nkshop_base_url('panier.php'));
    }
}

$items = nkshop_cart_items($pdo);
$total = nkshop_cart_total($items);

$pageTitle = 'Panier';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <h1>Panier</h1>

    <?php if ($items === []): ?>
        <p>Votre panier est vide.</p>
        <a class="btn btn-primary" href="<?= e(nkshop_base_url('produits.php')) ?>">Continuer les achats</a>
    <?php else: ?>
        <form method="post">
            <input type="hidden" name="update" value="1">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Qté</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <?php
                        $p = $row['product'];
                        $line = (float) $p['price'] * (int) $row['qty'];
                        ?>
                        <tr>
                            <td><?= e($p['name']) ?></td>
                            <td><?= number_format((float) $p['price'], 0, ',', ' ') ?> FC</td>
                            <td>
                                <input type="number" name="qty[<?= (int) $row['product_id'] ?>]"
                                       value="<?= (int) $row['qty'] ?>" min="1" max="<?= (int) $p['stock'] ?>">
                            </td>
                            <td><?= number_format($line, 0, ',', ' ') ?> FC</td>
                            <td>
                                <button type="submit" formnovalidate name="remove_id" value="<?= (int) $row['product_id'] ?>" class="btn btn-ghost">Retirer</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="cart-total"><strong>Total : <?= number_format($total, 0, ',', ' ') ?> FC</strong></p>
            <div class="actions">
                <button type="submit" class="btn btn-secondary">Mettre à jour</button>
                <a class="btn btn-primary" href="<?= e(nkshop_base_url('checkout.php')) ?>">Commander</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
