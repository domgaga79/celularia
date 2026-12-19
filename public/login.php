<?php
require_once __DIR__ . '/../app/layout.php';
if (is_logged()) redirect('dashboard.php');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if (login($email, $senha)) {
        redirect('dashboard.php');
    }
    flash('danger', 'E-mail ou senha inválidos.');
}
render_header('Login');
?>
<div class="card-soft login-card">
    <div class="card-body text-center">
        <div class="login-logo">📱</div>
        <h1 class="h4 fw-bold mb-1">Celularia Express</h1>
        <p class="text-muted mb-4">Venda, conserto, estoque e caixa em um só sistema.</p>
        <form method="post" class="text-start">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input class="form-control" type="email" name="email" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input class="form-control" type="password" name="senha" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Entrar</button>
        </form>
    </div>
</div>
<?php render_footer(); ?>
