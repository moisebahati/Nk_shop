<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (nkshop_is_logged_in()) {
    redirect(nkshop_base_url('index.php'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $_SESSION['flash_error'] = 'Email et mot de passe requis.';
    } else {
        $pdo = nkshop_pdo();
        $stmt = $pdo->prepare(
            'SELECT id, email, password_hash, name, phone, address, is_admin FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            $_SESSION['user'] = [
                'id' => (int) $row['id'],
                'email' => $row['email'],
                'name' => $row['name'],
                'phone' => $row['phone'],
                'address' => $row['address'],
                'is_admin' => (int) $row['is_admin'],
            ];
            $_SESSION['flash_success'] = 'Bienvenue, ' . $row['name'] . ' !';
            $next = $_SESSION['redirect_after_login'] ?? nkshop_base_url('index.php');
            unset($_SESSION['redirect_after_login']);
            if (!is_string($next) || $next === '') {
                $next = nkshop_base_url('index.php');
            }
            redirect($next);
        }
        $_SESSION['flash_error'] = 'Identifiants incorrects.';
    }
    redirect(nkshop_base_url('login.php'));
}

$pageTitle = 'Connexion';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section narrow">
    <h1>Connexion</h1>
    <form method="post" class="form-stack">
        <label>
            Email
            <input type="email" name="email" required autocomplete="username">
        </label>
        <label>
            Mot de passe
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="<?= e(nkshop_base_url('register.php')) ?>">Inscription</a></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
