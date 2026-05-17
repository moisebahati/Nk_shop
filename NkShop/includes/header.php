<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Nk Shop';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Nk Shop</title>
    <link rel="icon" href="<?= e(nkshop_asset('images/logo.png')) ?>" type="image/png">
    <link rel="stylesheet" href="<?= e(nkshop_asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= e(nkshop_base_url('index.php')) ?>">
            <img src="<?= e(nkshop_asset('images/logo.png')) ?>" alt="NK shop — Électronique &amp; gadgets" width="160" height="80">
        </a>
        <button type="button" class="nav-toggle" aria-label="Menu">☰</button>
        <nav class="main-nav">
            <a href="<?= e(nkshop_base_url('index.php')) ?>">Accueil</a>
            <a href="<?= e(nkshop_base_url('produits.php')) ?>">Produits</a>
            <a href="<?= e(nkshop_base_url('panier.php')) ?>">Panier</a>
            <?php if (nkshop_is_logged_in()): ?>
                <a href="<?= e(nkshop_base_url('mes-commandes.php')) ?>">Mes commandes</a>
                <?php if (nkshop_is_admin()): ?>
                    <a href="<?= e(nkshop_base_url('admin/dashboard.php')) ?>">Admin</a>
                <?php endif; ?>
                <span class="nav-user"><?= e(nkshop_user()['name'] ?? '') ?></span>
                <a href="<?= e(nkshop_base_url('logout.php')) ?>">Déconnexion</a>
            <?php else: ?>
                <a href="<?= e(nkshop_base_url('login.php')) ?>">Connexion</a>
                <a href="<?= e(nkshop_base_url('register.php')) ?>">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="site-main container">
<?php
$err = nkshop_flash('error');
$ok = nkshop_flash('success');
if ($err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endif;
if ($ok): ?>
    <div class="alert alert-success"><?= e($ok) ?></div>
<?php endif; ?>
