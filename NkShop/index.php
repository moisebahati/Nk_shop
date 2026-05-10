<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Accueil';
$pdo = nkshop_pdo();

$stmt = $pdo->query(
    'SELECT p.id, p.name, p.slug, p.price, p.image, c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     WHERE p.is_active = 1
     ORDER BY p.created_at DESC
     LIMIT 8'
);
$featured = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Nk Shop</h1>
    <p class="lead">Téléphones, ordinateurs et accessoires — livraison et suivi simples.</p>
    <a class="btn btn-primary" href="<?= e(nkshop_base_url('produits.php')) ?>">Voir le catalogue</a>
</section>

<section class="section">
    <h2>Nouveautés</h2>
    <div class="product-grid">
        <?php foreach ($featured as $p): ?>
            <article class="product-card">
                <a href="<?= e(nkshop_base_url('produit.php?id=' . (int) $p['id'])) ?>">
                    <img src="<?= e(nkshop_asset('images/' . ($p['image'] ?: 'placeholder.svg'))) ?>" alt="">
                    <h3><?= e($p['name']) ?></h3>
                    <span class="badge"><?= e($p['category_name']) ?></span>
                    <p class="price"><?= number_format((float) $p['price'], 0, ',', ' ') ?> FC</p>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
