<?php
require_once __DIR__ . '/auth.php';

function render_header(string $title = ''): void
{
    $user = current_user();
    $pageTitle = $title ? $title . ' · ' . APP_NAME : APP_NAME;
    $empresa = settings('empresa_nome', APP_NAME);
    ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="Sistema de venda, conserto, estoque, caixa e garantia para lojas de celulares.">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="Venda, conserto, estoque e caixa em um só sistema.">
    <meta name="theme-color" content="#0f172a">
    <meta property="og:image" content="<?= e(app_url('assets/img/logo-celularia.png')) ?>">
    <link rel="icon" href="assets/img/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= e(APP_VERSION) ?>">
</head>
<body>
<div class="app-shell">
    <?php if ($user): ?>
    <aside class="sidebar">
        <a class="brand" href="dashboard.php">
            <span class="brand-icon">📱</span>
            <span>
                <strong><?= e($empresa) ?></strong>
                <small>Celularia Express</small>
            </span>
        </a>
        <nav class="nav-menu">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="clientes.php">👥 Clientes</a>
            <a href="produtos.php">📦 Produtos/Estoque</a>
            <a href="pdv.php">🛒 PDV</a>
            <a href="caixa.php">💰 Caixa</a>
            <a href="ordens_servico.php">🛠️ Ordens de Serviço</a>
            <a href="tecnico.php">🔧 Painel Técnico</a>
            <a href="garantias.php">🛡️ Garantias</a>
            <a href="relatorios.php">📊 Relatórios</a>
            <?php if (can(['admin'])): ?>
                <a href="usuarios.php">🔐 Usuários</a>
                <a href="configuracoes.php">⚙️ Configurações</a>
            <?php endif; ?>
        </nav>
    </aside>
    <?php endif; ?>

    <main class="main-content <?= $user ? '' : 'main-public' ?>">
        <?php if ($user): ?>
        <header class="topbar">
            <button class="mobile-menu-btn" type="button" onclick="document.body.classList.toggle('menu-open')">☰</button>
            <div>
                <h1><?= e($title ?: APP_NAME) ?></h1>
                <p><?= e(date('d/m/Y H:i')) ?> · <?= caixa_aberto() ? '<span class="text-success fw-bold">Caixa aberto</span>' : '<span class="text-danger fw-bold">Caixa fechado</span>' ?></p>
            </div>
            <div class="user-box">
                <span><?= e($user['nome']) ?></span>
                <small><?= e($user['nivel']) ?></small>
                <a class="btn btn-sm btn-outline-danger" href="logout.php">Sair</a>
            </div>
        </header>
        <?php endif; ?>

        <?php foreach (flashes() as $f): ?>
            <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($f['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endforeach; ?>
    <?php
}

function render_footer(): void
{
    ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js?v=<?= e(APP_VERSION) ?>"></script>
</body>
</html>
<?php
}
