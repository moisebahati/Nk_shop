<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Produits';
$pdo = nkshop_pdo();

$catStmt = $pdo->query('SELECT id, name, slug FROM categories ORDER BY name');
$categories = $catStmt->fetchAll();

$categoryId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;
$q = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT p.id, p.name, p.slug, p.price, p.image, c.name AS category_name
        FROM products p
        JOIN categories c ON c.id = p.category_id
        WHERE p.is_active = 1';
$params = [];

if ($categoryId > 0) {
    $sql .= ' AND p.category_id = ?';
    $params[] = $categoryId;
}
if ($q !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
$sql .= ' ORDER BY p.name';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <h1>Catalogue</h1>

    <form class="filters" method="get" action="">
        <label>
            Recherche
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Nom ou description…">
        </label>
        <label>
            Catégorie
            <select name="categorie">
                <option value="0">Toutes</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $categoryId === (int) $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit" class="btn btn-secondary">Filtrer</button>
    </form>

    <?php if ($products === []): ?>
        <p>Aucun produit ne correspond à votre recherche.</p>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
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
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
