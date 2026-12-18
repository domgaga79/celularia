<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','caixa','atendente']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'abrir') {
        if (caixa_aberto()) { flash('warning','Já existe um caixa aberto.'); redirect('caixa.php'); }
        $stmt = $pdo->prepare('INSERT INTO caixas (usuario_abertura_id, aberto_em, saldo_inicial, observacoes_abertura) VALUES (?,?,?,?)');
        $stmt->execute([$_SESSION['user']['id'], date('Y-m-d H:i:s'), (float)str_replace(',','.',$_POST['saldo_inicial'] ?? 0), trim($_POST['observacoes'] ?? '')]);
        audit_log('caixa_aberto', (int)$pdo->lastInsertId());
        flash('success','Caixa aberto com sucesso.');
        redirect('caixa.php');
    }
    if ($action === 'movimento') {
        $caixa = caixa_aberto();
        if (!$caixa) { flash('danger','Abra o caixa antes de registrar movimentos.'); redirect('caixa.php'); }
        $tipo = $_POST['tipo'] === 'saida' ? 'saida' : 'entrada';
        $origem = $tipo === 'saida' ? 'sangria' : 'suprimento';
        $valor = (float)str_replace(',','.',$_POST['valor'] ?? 0);
        if ($valor <= 0) { flash('danger','Informe um valor válido.'); redirect('caixa.php'); }
        $stmt = $pdo->prepare('INSERT INTO caixa_movimentos (caixa_id, usuario_id, tipo, origem, forma_pagamento, descricao, valor) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$caixa['id'], $_SESSION['user']['id'], $tipo, $origem, $_POST['forma_pagamento'] ?? 'dinheiro', trim($_POST['descricao'] ?? ''), $valor]);
        audit_log('caixa_movimento', (int)$caixa['id'], $tipo . ' ' . $valor);
        flash('success','Movimento registrado.');
        redirect('caixa.php');
    }
}

$caixa = caixa_aberto();
$movimentos = [];
$resumo = [];
if ($caixa) {
    $stmt = $pdo->prepare('SELECT m.*, u.nome usuario FROM caixa_movimentos m LEFT JOIN usuarios u ON u.id=m.usuario_id WHERE caixa_id=? ORDER BY m.id DESC');
    $stmt->execute([$caixa['id']]);
    $movimentos = $stmt->fetchAll();
    $stmt = $pdo->prepare("SELECT forma_pagamento, SUM(CASE WHEN tipo='entrada' THEN valor ELSE -valor END) total FROM caixa_movimentos WHERE caixa_id=? GROUP BY forma_pagamento");
    $stmt->execute([$caixa['id']]);
    $resumo = $stmt->fetchAll();
}
render_header('Caixa');
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-soft">
            <div class="card-header"><?= $caixa ? 'Caixa aberto' : 'Abrir caixa' ?></div>
            <div class="card-body">
                <?php if (!$caixa): ?>
                <form method="post">
                    <?= csrf_field() ?><input type="hidden" name="action" value="abrir">
                    <div class="mb-3"><label class="form-label">Saldo inicial</label><input class="form-control" name="saldo_inicial" value="0.00"></div>
                    <div class="mb-3"><label class="form-label">Observações</label><textarea class="form-control" name="observacoes"></textarea></div>
                    <button class="btn btn-primary w-100">Abrir caixa</button>
                </form>
                <?php else: ?>
                <p><strong>Aberto em:</strong> <?= date('d/m/Y H:i', strtotime($caixa['aberto_em'])) ?></p>
                <p><strong>Saldo inicial:</strong> <?= money((float)$caixa['saldo_inicial']) ?></p>
                <hr>
                <?php $totalMov = 0; foreach ($resumo as $r) { $totalMov += (float)$r['total']; ?><div class="d-flex justify-content-between"><span><?= e($r['forma_pagamento']) ?></span><strong><?= money((float)$r['total']) ?></strong></div><?php } ?>
                <div class="d-flex justify-content-between fs-5 mt-2"><span>Saldo calculado</span><strong><?= money((float)$caixa['saldo_inicial'] + $totalMov) ?></strong></div>
                <a class="btn btn-danger w-100 mt-3" href="fechar_caixa.php">Fechar caixa</a>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($caixa): ?>
        <div class="card-soft mt-3">
            <div class="card-header">Sangria/Suprimento</div>
            <div class="card-body">
                <form method="post">
                    <?= csrf_field() ?><input type="hidden" name="action" value="movimento">
                    <div class="row g-2"><div class="col-6 mb-3"><label class="form-label">Tipo</label><select class="form-select" name="tipo"><option value="entrada">Suprimento</option><option value="saida">Sangria</option></select></div><div class="col-6 mb-3"><label class="form-label">Forma</label><select class="form-select" name="forma_pagamento"><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="outro">Outro</option></select></div></div>
                    <div class="mb-3"><label class="form-label">Valor</label><input class="form-control" name="valor" required></div>
                    <div class="mb-3"><label class="form-label">Descrição</label><input class="form-control" name="descricao"></div>
                    <button class="btn btn-outline-primary w-100">Registrar</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <div class="col-lg-8">
        <div class="card-soft">
            <div class="card-header">Movimentos do caixa</div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Hora</th><th>Tipo</th><th>Origem</th><th>Forma</th><th>Descrição</th><th>Valor</th></tr></thead>
                <tbody><?php foreach ($movimentos as $m): ?><tr><td><?= date('H:i', strtotime($m['criado_em'])) ?></td><td><?= e($m['tipo']) ?></td><td><?= e($m['origem']) ?></td><td><?= e($m['forma_pagamento']) ?></td><td><?= e($m['descricao']) ?></td><td class="<?= $m['tipo']==='saida'?'text-danger':'text-success' ?> fw-bold"><?= money((float)$m['valor']) ?></td></tr><?php endforeach; ?><?php if (!$movimentos): ?><tr><td colspan="6" class="text-center text-muted py-4">Nenhum movimento.</td></tr><?php endif; ?></tbody>
            </table></div></div>
        </div>
    </div>
</div>
<?php render_footer(); ?>
