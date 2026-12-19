<?php
// Credenciais publicas de exemplo: somente no ambiente de demonstracao.
$bacuriDemo = getenv('BACURI_DEMO') === '1';
$demoEmail = $bacuriDemo ? 'admin@celularia.test' : '';
$demoPass = $bacuriDemo ? '123456' : '';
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
                <input class="form-control" type="email" name="email" required autofocus value="<?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input class="form-control" type="password" name="senha" required value="<?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button class="btn btn-primary w-100" type="submit">Entrar</button>
                <?php if ($bacuriDemo): ?>
            <div style="margin-top:16px;font-size:.85rem;line-height:1.5" role="note">
                <strong>Acesso de demonstração</strong><br>
                E-mail: <code><?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?></code><br>
                Senha: <code><?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?></code><br>Outros perfis de exemplo (se cadastrados): tecnico@celularia.test e caixa@celularia.test / 123456
            </div>
        <?php endif; ?>
    </form>
    </div>
</div>
<?php render_footer(); ?>
