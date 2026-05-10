<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

nkshop_require_login();

$pdo = nkshop_pdo();
$items = nkshop_cart_items($pdo);
$total = nkshop_cart_total($items);

if ($items === []) {
    $_SESSION['flash_error'] = 'Votre panier est vide.';
    redirect(nkshop_base_url('panier.php'));
}

$user = nkshop_user();
$defaultAddress = (string) ($user['address'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim((string) ($_POST['shipping_address'] ?? ''));
    if ($address === '') {
        $_SESSION['flash_error'] = 'Indiquez une adresse de livraison.';
        redirect(nkshop_base_url('checkout.php'));
    }

    // Revérifier stock
    $items = nkshop_cart_items($pdo);
    if ($items === []) {
        redirect(nkshop_base_url('panier.php'));
    }
    foreach ($items as $row) {
        if ((int) $row['qty'] > (int) $row['product']['stock']) {
            $_SESSION['flash_error'] = 'Stock insuffisant pour : ' . $row['product']['name'];
            redirect(nkshop_base_url('panier.php'));
        }
    }
    $total = nkshop_cart_total($items);

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'INSERT INTO orders (user_id, total, status, shipping_address) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([(int) $user['id'], $total, 'en_attente', $address]);
        $orderId = (int) $pdo->lastInsertId();

        $insLine = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, quantity, price_each) VALUES (?, ?, ?, ?)'
        );
        $updStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

        foreach ($items as $row) {
            $pid = (int) $row['product_id'];
            $qty = (int) $row['qty'];
            $price = (float) $row['product']['price'];
            $insLine->execute([$orderId, $pid, $qty, $price]);
            $updStock->execute([$qty, $pid]);
        }

        $pdo->commit();
        $_SESSION['cart'] = [];
        $_SESSION['flash_success'] = 'Commande enregistrée (n° ' . $orderId . ').';
        redirect(nkshop_base_url('index.php'));
    } catch (Throwable $e) {
        $pdo->rollBack();
        $_SESSION['flash_error'] = 'Erreur lors de la commande. Réessayez.';
        redirect(nkshop_base_url('checkout.php'));
    }
}

$pageTitle = 'Commande';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <h1>Finaliser la commande</h1>
    <p>Total : <strong><?= number_format($total, 0, ',', ' ') ?> FC</strong></p>

    <form method="post" class="form-stack">
        <label>
            Adresse de livraison
            <textarea name="shipping_address" rows="4" required><?= e($defaultAddress) ?></textarea>
        </label>
        <button type="submit" class="btn btn-primary">Valider et payer (enregistrement)</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
