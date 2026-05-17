<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pdo = nkshop_pdo();

if ($id < 1) {
    $_SESSION['flash_error'] = 'Produit introuvable.';
    redirect(nkshop_base_url('produits.php'));
}

$stmt = $pdo->prepare(
    'SELECT p.*, c.name AS category_name, c.slug AS category_slug
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.id = ? AND p.is_active = 1'
);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['flash_error'] = 'Produit introuvable.';
    redirect(nkshop_base_url('produits.php'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cart'])) {
    $qty = max(1, (int) ($_POST['qty'] ?? 1));
    $stock = (int) $product['stock'];
    if ($stock < 1) {
        $_SESSION['flash_error'] = 'Ce produit est en rupture de stock.';
    } else {
        $qty = min($qty, $stock);
        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        $prev = (int) ($_SESSION['cart'][$id] ?? 0);
        $_SESSION['cart'][$id] = min($stock, $prev + $qty);
        $_SESSION['flash_success'] = 'Produit ajouté au panier.';
        redirect(nkshop_base_url('produit.php?id=' . $id));
    }
}

$pageTitle = $product['name'];
require_once __DIR__ . '/includes/header.php';
?>
<section class="section product-detail">
    <div class="product-detail-grid">
        <div class="product-detail-image">
            <img src="<?= e(nkshop_asset('images/' . ($product['image'] ?: 'placeholder.svg'))) ?>" alt="">
        </div>
        <div>
            <p class="breadcrumb">
                <a href="<?= e(nkshop_base_url('produits.php?categorie=' . (int) $product['category_id'])) ?>"><?= e($product['category_name']) ?></a>
            </p>
            <h1><?= e($product['name']) ?></h1>
            <p class="price big"><?= number_format((float) $product['price'], 0, ',', ' ') ?> FC</p>
            <p class="stock">Stock : <?= (int) $product['stock'] ?></p>
            <div class="prose">
                <?= nl2br(e((string) $product['description'])) ?>
            </div>

            <?php if ((int) $product['stock'] > 0): ?>
                <form method="post" class="add-cart-form">
                    <input type="hidden" name="add_cart" value="1">
                    <label>
                        Quantité
                        <input type="number" name="qty" value="1" min="1" max="<?= (int) $product['stock'] ?>">
                    </label>
                    <button type="submit" class="btn btn-primary">Ajouter au panier</button>
                </form>
            <?php else: ?>
                <p class="alert alert-error">Rupture de stock</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
