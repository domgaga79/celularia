<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','caixa']);
$pdo = db();
$caixa = caixa_aberto();
if (!$caixa) { flash('warning','Nenhum caixa aberto para fechar.'); redirect('caixa.php'); }

$stmt = $pdo->prepare("SELECT forma_pagamento, SUM(CASE WHEN tipo='entrada' THEN valor ELSE -valor END) total FROM caixa_movimentos WHERE caixa_id=? GROUP BY forma_pagamento");
$stmt->execute([$caixa['id']]);
$resumo = $stmt->fetchAll();
$totalMov = 0; foreach ($resumo as $r) $totalMov += (float)$r['total'];
$saldoCalculado = (float)$caixa['saldo_inicial'] + $totalMov;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $saldoInformado = (float)str_replace(',','.',$_POST['saldo_informado'] ?? 0);
    $stmt = $pdo->prepare("UPDATE caixas SET usuario_fechamento_id=?, fechado_em=?, saldo_informado=?, observacoes_fechamento=?, status='fechado' WHERE id=?");
    $stmt->execute([$_SESSION['user']['id'], date('Y-m-d H:i:s'), $saldoInformado, trim($_POST['observacoes'] ?? ''), $caixa['id']]);
    audit_log('caixa_fechado', (int)$caixa['id']);
    flash('success','Caixa fechado com sucesso.');
    redirect('imprimir_caixa.php?id=' . (int)$caixa['id']);
}
render_header('Fechar caixa');
?>
<div class="card-soft" style="max-width:720px">
    <div class="card-header">Conferência de fechamento</div>
    <div class="card-body">
        <p><strong>Aberto em:</strong> <?= date('d/m/Y H:i', strtotime($caixa['aberto_em'])) ?></p>
        <p><strong>Saldo inicial:</strong> <?= money((float)$caixa['saldo_inicial']) ?></p>
        <?php foreach ($resumo as $r): ?><div class="d-flex justify-content-between border-bottom py-1"><span><?= e($r['forma_pagamento']) ?></span><strong><?= money((float)$r['total']) ?></strong></div><?php endforeach; ?>
        <div class="d-flex justify-content-between fs-4 mt-3"><span>Saldo calculado</span><strong><?= money($saldoCalculado) ?></strong></div>
        <hr>
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Saldo informado no caixa</label><input class="form-control" name="saldo_informado" value="<?= number_format($saldoCalculado,2,'.','') ?>" required></div>
            <div class="mb-3"><label class="form-label">Observações</label><textarea class="form-control" name="observacoes"></textarea></div>
            <button class="btn btn-danger" onclick="return confirmAction('Confirmar fechamento do caixa?')">Confirmar fechamento</button>
            <a class="btn btn-outline-secondary" href="caixa.php">Voltar</a>
        </form>
    </div>
</div>
<?php render_footer(); ?>
