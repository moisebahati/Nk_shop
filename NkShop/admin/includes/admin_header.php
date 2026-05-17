<?php

declare(strict_types=1);

nkshop_require_admin();

$pageTitle = $pageTitle ?? 'Administration';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Nk Shop Admin</title>
    <link rel="icon" href="<?= e(nkshop_asset('images/logo.png')) ?>" type="image/png">
    <link rel="stylesheet" href="<?= e(nkshop_asset('css/style.css')) ?>">
</head>
<body class="admin-body">
<header class="admin-header">
    <div class="container admin-header-inner">
        <a class="logo" href="<?= e(nkshop_base_url('admin/dashboard.php')) ?>">
            <img src="<?= e(nkshop_asset('images/logo.png')) ?>" alt="NK shop — Administration" width="160" height="80">
        </a>
        <nav class="admin-nav">
            <a href="<?= e(nkshop_base_url('admin/dashboard.php')) ?>">Tableau de bord</a>
            <a href="<?= e(nkshop_base_url('admin/produits.php')) ?>">Produits</a>
            <a href="<?= e(nkshop_base_url('admin/commandes.php')) ?>">Commandes</a>
            <a href="<?= e(nkshop_base_url('index.php')) ?>">Voir la boutique</a>
            <a href="<?= e(nkshop_base_url('logout.php')) ?>">Déconnexion</a>
        </nav>
    </div>
</header>
<main class="container admin-main">
<?php
$err = nkshop_flash('error');
$ok = nkshop_flash('success');
if ($err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endif;
if ($ok): ?>
    <div class="alert alert-success"><?= e($ok) ?></div>
<?php endif; ?>
