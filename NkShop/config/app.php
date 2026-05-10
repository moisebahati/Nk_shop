<?php

declare(strict_types=1);

/**
 * URL de base publique (sans slash final). Ex. /NkShop ou chaîne vide si à la racine du domaine.
 */
define('NKSHOP_BASE_URL', '/NkShop');

function nkshop_base_url(string $path = ''): string
{
    $base = rtrim(NKSHOP_BASE_URL, '/');
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $path;
}

function nkshop_asset(string $path): string
{
    return nkshop_base_url('assets/' . ltrim($path, '/'));
}
