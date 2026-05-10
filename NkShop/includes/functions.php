<?php

declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function nkshop_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function nkshop_is_logged_in(): bool
{
    return nkshop_user() !== null;
}

function nkshop_is_admin(): bool
{
    $u = nkshop_user();
    return $u !== null && !empty($u['is_admin']);
}

function nkshop_require_login(): void
{
    if (!nkshop_is_logged_in()) {
        $_SESSION['flash_error'] = 'Veuillez vous connecter pour continuer.';
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        if (is_string($uri) && $uri !== '') {
            $_SESSION['redirect_after_login'] = $uri;
        }
        redirect(nkshop_base_url('login.php'));
    }
}

function nkshop_require_admin(): void
{
    nkshop_require_login();
    if (!nkshop_is_admin()) {
        $_SESSION['flash_error'] = 'Accès réservé aux administrateurs.';
        redirect(nkshop_base_url('index.php'));
    }
}

/** @return array<int, array{product_id:int, qty:int, product:array}> */
function nkshop_cart_items(PDO $pdo): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (!is_array($cart) || $cart === []) {
        return [];
    }

    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    if ($placeholders === '') {
        return [];
    }

    $stmt = $pdo->prepare(
        "SELECT id, name, price, stock, image FROM products WHERE id IN ($placeholders) AND is_active = 1"
    );
    $stmt->execute($ids);
    $byId = [];
    foreach ($stmt->fetchAll() as $row) {
        $byId[(int) $row['id']] = $row;
    }

    $out = [];
    foreach ($cart as $pid => $qty) {
        $pid = (int) $pid;
        $qty = (int) $qty;
        if ($qty < 1 || !isset($byId[$pid])) {
            continue;
        }
        $out[] = [
            'product_id' => $pid,
            'qty' => min($qty, max(0, (int) $byId[$pid]['stock'])),
            'product' => $byId[$pid],
        ];
    }
    return $out;
}

function nkshop_cart_total(array $items): float
{
    $t = 0.0;
    foreach ($items as $row) {
        $t += (float) $row['product']['price'] * (int) $row['qty'];
    }
    return round($t, 2);
}

function nkshop_flash(string $key): ?string
{
    if (!isset($_SESSION['flash_' . $key])) {
        return null;
    }
    $m = (string) $_SESSION['flash_' . $key];
    unset($_SESSION['flash_' . $key]);
    return $m;
}
