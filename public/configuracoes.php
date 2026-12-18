<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['empresa_nome','empresa_whatsapp','garantia_padrao','condicoes_garantia'] as $k) save_setting($k, trim($_POST[$k] ?? ''));
    flash('success','Configurações salvas.');
    redirect('configuracoes.php');
}
render_header('Configurações');
?>
<div class="card-soft" style="max-width:820px"><div class="card-header">Dados da empresa e garantia</div><div class="card-body"><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Nome da empresa</label><input class="form-control" name="empresa_nome" value="<?= e(settings('empresa_nome', APP_NAME)) ?>"></div><div class="mb-3"><label class="form-label">WhatsApp da empresa</label><input class="form-control" name="empresa_whatsapp" value="<?= e(settings('empresa_whatsapp')) ?>"></div><div class="mb-3"><label class="form-label">Garantia padrão em dias</label><input class="form-control" type="number" name="garantia_padrao" value="<?= e(settings('garantia_padrao','90')) ?>"></div><div class="mb-3"><label class="form-label">Condições de garantia</label><textarea class="form-control" name="condicoes_garantia" rows="5"><?= e(settings('condicoes_garantia')) ?></textarea></div><button class="btn btn-primary">Salvar configurações</button></form></div></div>
<?php render_footer(); ?>
