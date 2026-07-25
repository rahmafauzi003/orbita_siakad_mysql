<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user()) { redirect(role_home(current_user()['role'])); }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (attempt_login($username, $password)) {
        flash('success', 'Login berhasil. Selamat datang di ORBITA Academic!');
        redirect(role_home(current_user()['role']));
    } else {
        $error = 'Username atau password tidak sesuai.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body class="auth-page">
<div class="orbit orb-a"></div><div class="orbit orb-b"></div><div class="orbit orb-c"></div>
<main class="auth-frame">
    <section class="auth-visual-panel">
        <a class="auth-logo" href="#"><span>O</span><div><strong>ORBITA</strong><small>Academic Workspace</small></div></a>
        <div class="visual-content">
            <span class="visual-badge">PHP Native + MySQL</span>
            <h1>Satu orbit untuk seluruh aktivitas akademik.</h1>
            <p>Kelola mata kuliah, rencana studi, nilai, dan IPK melalui portal multi-role yang ringkas.</p>
            <div class="visual-stats"><div><strong>03</strong><small>Role</small></div><div><strong>24</strong><small>Maks. SKS</small></div><div><strong>4.00</strong><small>Skala IPK</small></div></div>
        </div>
    </section>
    <section class="auth-form-panel">
        <div class="auth-copy"><span class="auth-kicker">PORTAL AKADEMIK</span><h2>Masuk ke akun</h2><p>Gunakan username dan password sesuai role Anda.</p></div>
        <?php if ($error): ?><div class="alert alert-danger auth-alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" autocomplete="off" class="auth-form">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <div class="input-shell"><span>@</span><input id="username" type="text" name="username" placeholder="contoh: mhs001" required autofocus></div>
            <label for="password">Password</label>
            <div class="input-shell"><span>◆</span><input id="password" type="password" name="password" placeholder="Masukkan password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Masuk ke Workspace <b>↗</b></button>
        </form>
        <div class="auth-demo"><span>Akun demo</span><code>admin</code><code>dosen001</code><code>mhs001</code><small>Password: <b>Password123!</b></small></div>
    </section>
</main>
</body>
</html>