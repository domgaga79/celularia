<?php
require_once __DIR__ . '/../app/layout.php';
require_login();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT c.*, ua.nome aberto_por, uf.nome fechado_por FROM caixas c LEFT JOIN usuarios ua ON ua.id=c.usuario_abertura_id LEFT JOIN usuarios uf ON uf.id=c.usuario_fechamento_id WHERE c.id=?');
$stmt->execute([$id]);
$caixa = $stmt->fetch();
if (!$caixa) { flash('danger','Caixa não encontrado.'); redirect('caixa.php'); }
$stmt = $pdo->prepare('SELECT * FROM caixa_movimentos WHERE caixa_id=? ORDER BY id'); $stmt->execute([$id]); $movs = $stmt->fetchAll();
$stmt = $pdo->prepare("SELECT forma_pagamento, SUM(CASE WHEN tipo='entrada' THEN valor ELSE -valor END) total FROM caixa_movimentos WHERE caixa_id=? GROUP BY forma_pagamento"); $stmt->execute([$id]); $resumo = $stmt->fetchAll();
$totalMov = 0; foreach ($resumo as $r) $totalMov += (float)$r['total'];
render_header('Impressão do caixa #' . $id);
?>
<div class="mb-3 no-print"><button class="btn btn-primary" onclick="imprimirPagina()">Imprimir</button> <a class="btn btn-outline-secondary" href="caixa.php">Voltar</a></div>
<div class="card-soft receipt"><div class="card-body">
    <div class="text-center"><h2 class="h5 mb-1"><?= e(settings('empresa_nome', APP_NAME)) ?></h2><small>Fechamento de caixa #<?= (int)$id ?></small></div><hr>
    <p><strong>Aberto:</strong> <?= date('d/m/Y H:i', strtotime($caixa['aberto_em'])) ?> por <?= e($caixa['aberto_por']) ?></p>
    <p><strong>Fechado:</strong> <?= $caixa['fechado_em'] ? date('d/m/Y H:i', strtotime($caixa['fechado_em'])) : '-' ?> por <?= e($caixa['fechado_por']) ?></p>
    <p><strong>Saldo inicial:</strong> <?= money((float)$caixa['saldo_inicial']) ?></p>
    <?php foreach ($resumo as $r): ?><div class="d-flex justify-content-between"><span><?= e($r['forma_pagamento']) ?></span><strong><?= money((float)$r['total']) ?></strong></div><?php endforeach; ?>
    <hr><div class="d-flex justify-content-between"><span>Saldo calculado</span><strong><?= money((float)$caixa['saldo_inicial'] + $totalMov) ?></strong></div>
    <div class="d-flex justify-content-between"><span>Saldo informado</span><strong><?= money((float)$caixa['saldo_informado']) ?></strong></div>
    <hr><h6>Movimentos</h6>
    <?php foreach ($movs as $m): ?><div class="d-flex justify-content-between small border-bottom py-1"><span><?= date('H:i', strtotime($m['criado_em'])) ?> <?= e($m['origem']) ?> <?= e($m['forma_pagamento']) ?></span><strong><?= $m['tipo']==='saida'?'-':'' ?><?= money((float)$m['valor']) ?></strong></div><?php endforeach; ?>
</div></div>
<?php render_footer(); ?>
