<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

function nkshop_slugify(string $name): string
{
    $s = strtolower(trim($name));
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    $s = trim((string) $s, '-');
    return $s !== '' ? $s : 'produit';
}

function nkshop_next_slug(PDO $pdo, string $slug, ?int $exceptId = null): string
{
    $base = $slug;
    $i = 0;
    do {
        $try = $i === 0 ? $base : $base . '-' . $i;
        $sql = 'SELECT COUNT(*) FROM products WHERE slug = ?';
        $params = [$try];
        if ($exceptId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $exceptId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $exists = (int) $stmt->fetchColumn() > 0;
        if (!$exists) {
            return $try;
        }
        $i++;
    } while ($i < 200);

    return $base . '-' . bin2hex(random_bytes(2));
}

$pdo = nkshop_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    nkshop_require_admin();

    if (isset($_POST['delete_id'])) {
        $did = (int) $_POST['delete_id'];
        $c = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
        $c->execute([$did]);
        if ((int) $c->fetchColumn() > 0) {
            $_SESSION['flash_error'] = 'Impossible de supprimer : ce produit figure dans des commandes. Désactivez-le plutôt.';
        } else {
            $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$did]);
            $_SESSION['flash_success'] = 'Produit supprimé.';
        }
        redirect(nkshop_base_url('admin/produits.php'));
    }

    if (isset($_POST['toggle_active'])) {
        $tid = (int) $_POST['product_id'];
        $pdo->prepare('UPDATE products SET is_active = 1 - is_active WHERE id = ?')->execute([$tid]);
        $_SESSION['flash_success'] = 'Visibilité mise à jour.';
        redirect(nkshop_base_url('admin/produits.php'));
    }

    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $name = trim((string) ($_POST['name'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $price = (float) str_replace(',', '.', (string) ($_POST['price'] ?? '0'));
    $costPrice = (float) str_replace(',', '.', (string) ($_POST['cost_price'] ?? '0'));
    $stock = (int) ($_POST['stock'] ?? 0);
    $image = trim((string) ($_POST['image'] ?? ''));
    if ($image === '') {
        $image = 'placeholder.svg';
    }

    if ($categoryId < 1 || $name === '') {
        $_SESSION['flash_error'] = 'Nom et catégorie obligatoires.';
        redirect(nkshop_base_url('admin/produits.php'));
    }

    if (isset($_POST['create'])) {
        $slug = nkshop_next_slug($pdo, nkshop_slugify($name));
        $stmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, slug, description, price, cost_price, stock, image, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)'
        );
        $stmt->execute([$categoryId, $name, $slug, $description, $price, $costPrice, $stock, $image]);
        $_SESSION['flash_success'] = 'Produit ajouté.';
        redirect(nkshop_base_url('admin/produits.php'));
    }

    if (isset($_POST['update'])) {
        $pid = (int) ($_POST['product_id'] ?? 0);
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $slug = $slugInput !== '' ? nkshop_next_slug($pdo, nkshop_slugify($slugInput), $pid) : nkshop_next_slug($pdo, nkshop_slugify($name), $pid);
        if ($pid < 1) {
            redirect(nkshop_base_url('admin/produits.php'));
        }
        $stmt = $pdo->prepare(
            'UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, cost_price = ?, stock = ?, image = ?
             WHERE id = ?'
        );
        $stmt->execute([$categoryId, $name, $slug, $description, $price, $costPrice, $stock, $image, $pid]);
        $_SESSION['flash_success'] = 'Produit enregistré.';
        redirect(nkshop_base_url('admin/produits.php'));
    }
}

$pageTitle = 'Produits';
require_once __DIR__ . '/includes/admin_header.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$products = $pdo->query(
    'SELECT p.*, c.name AS category_name
     FROM products p
     JOIN categories c ON c.id = p.category_id
     ORDER BY p.id DESC'
)->fetchAll();

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$edit = null;
if ($editId > 0) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $st->execute([$editId]);
    $edit = $st->fetch() ?: null;
}
?>
<h1>Gestion des produits</h1>

<section class="section admin-form-section">
    <h2><?= $edit ? 'Modifier le produit' : 'Nouveau produit' ?></h2>
    <form method="post" class="form-grid">
        <?php if ($edit): ?>
            <input type="hidden" name="update" value="1">
            <input type="hidden" name="product_id" value="<?= (int) $edit['id'] ?>">
        <?php else: ?>
            <input type="hidden" name="create" value="1">
        <?php endif; ?>

        <label>
            Catégorie
            <select name="category_id" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"
                        <?= ($edit && (int) $edit['category_id'] === (int) $c['id']) ? 'selected' : '' ?>>
                        <?= e($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Nom
            <input type="text" name="name" required value="<?= e($edit['name'] ?? '') ?>">
        </label>
        <?php if ($edit): ?>
            <label>
                Slug (URL)
                <input type="text" name="slug" value="<?= e($edit['slug'] ?? '') ?>">
            </label>
        <?php endif; ?>
        <label class="full">
            Description
            <textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea>
        </label>
        <label>
            Prix vente (FC)
            <input type="text" name="price" required value="<?= e((string) ($edit['price'] ?? '0')) ?>">
        </label>
        <label>
            Coût / achat (FC)
            <input type="text" name="cost_price" value="<?= e((string) ($edit['cost_price'] ?? '0')) ?>">
        </label>
        <label>
            Stock
            <input type="number" name="stock" min="0" value="<?= (int) ($edit['stock'] ?? 0) ?>">
        </label>
        <label>
            Fichier image (dans assets/images/)
            <input type="text" name="image" value="<?= e($edit['image'] ?? 'placeholder.svg') ?>">
        </label>
        <div class="full actions">
            <button type="submit" class="btn btn-primary"><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
            <?php if ($edit): ?>
                <a class="btn btn-secondary" href="<?= e(nkshop_base_url('admin/produits.php')) ?>">Annuler</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="section">
    <h2>Liste</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actif</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= (int) $p['id'] ?></td>
                        <td><?= e($p['name']) ?></td>
                        <td><?= e($p['category_name']) ?></td>
                        <td><?= number_format((float) $p['price'], 0, ',', ' ') ?> FC</td>
                        <td><?= (int) $p['stock'] ?></td>
                        <td><?= (int) $p['is_active'] ? 'Oui' : 'Non' ?></td>
                        <td class="cell-actions">
                            <a href="<?= e(nkshop_base_url('admin/produits.php?edit=' . (int) $p['id'])) ?>">Modifier</a>
                            <form method="post" class="inline-form" onsubmit="return confirm('Changer la visibilité ?');">
                                <input type="hidden" name="toggle_active" value="1">
                                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="link-btn"><?= (int) $p['is_active'] ? 'Désactiver' : 'Activer' ?></button>
                            </form>
                            <form method="post" class="inline-form" onsubmit="return confirm('Supprimer définitivement ?');">
                                <input type="hidden" name="delete_id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="link-btn danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
