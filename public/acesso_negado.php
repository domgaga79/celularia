<?php
if (!function_exists('render_header')) require_once __DIR__ . '/../app/layout.php';
render_header('Acesso negado');
?>
<div class="card-soft">
    <div class="card-body text-center py-5">
        <h2>🚫 Acesso negado</h2>
        <p class="text-muted">Seu perfil não possui permissão para acessar esta área.</p>
        <a class="btn btn-primary" href="dashboard.php">Voltar ao painel</a>
    </div>
</div>
<?php render_footer(); ?>
