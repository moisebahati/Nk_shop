<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (nkshop_is_logged_in()) {
    redirect(nkshop_base_url('index.php'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $address = trim((string) ($_POST['address'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $password2 = (string) ($_POST['password2'] ?? '');

    if ($email === '' || $name === '' || $password === '') {
        $_SESSION['flash_error'] = 'Nom, email et mot de passe sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['flash_error'] = 'Email invalide.';
    } elseif (strlen($password) < 6) {
        $_SESSION['flash_error'] = 'Mot de passe : au moins 6 caractères.';
    } elseif ($password !== $password2) {
        $_SESSION['flash_error'] = 'Les mots de passe ne correspondent pas.';
    } else {
        $pdo = nkshop_pdo();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (email, password_hash, name, phone, address, is_admin) VALUES (?, ?, ?, ?, ?, 0)'
            );
            $stmt->execute([
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $name,
                $phone === '' ? null : $phone,
                $address === '' ? null : $address,
            ]);
            $_SESSION['flash_success'] = 'Compte créé. Connectez-vous.';
            redirect(nkshop_base_url('login.php'));
        } catch (PDOException $e) {
            if ((int) $e->errorInfo[1] === 1062) {
                $_SESSION['flash_error'] = 'Cet email est déjà utilisé.';
            } else {
                $_SESSION['flash_error'] = 'Erreur lors de l\'inscription.';
            }
        }
    }
    redirect(nkshop_base_url('register.php'));
}

$pageTitle = 'Inscription';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section narrow">
    <h1>Créer un compte</h1>
    <form method="post" class="form-stack">
        <label>
            Nom complet
            <input type="text" name="name" required>
        </label>
        <label>
            Email
            <input type="email" name="email" required autocomplete="username">
        </label>
        <label>
            Téléphone (optionnel)
            <input type="text" name="phone">
        </label>
        <label>
            Adresse (optionnel)
            <textarea name="address" rows="2"></textarea>
        </label>
        <label>
            Mot de passe
            <input type="password" name="password" required minlength="6" autocomplete="new-password">
        </label>
        <label>
            Confirmer le mot de passe
            <input type="password" name="password2" required minlength="6" autocomplete="new-password">
        </label>
        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>
    <p>Déjà inscrit ? <a href="<?= e(nkshop_base_url('login.php')) ?>">Connexion</a></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
