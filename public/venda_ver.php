<?php
require_once __DIR__ . '/../app/layout.php';
require_login();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT v.*, c.nome cliente, c.whatsapp, u.nome usuario FROM vendas v LEFT JOIN clientes c ON c.id=v.cliente_id LEFT JOIN usuarios u ON u.id=v.usuario_id WHERE v.id=?');
$stmt->execute([$id]);
$venda = $stmt->fetch();
if (!$venda) { flash('danger','Venda não encontrada.'); redirect('dashboard.php'); }
$stmt = $pdo->prepare('SELECT * FROM venda_itens WHERE venda_id=?'); $stmt->execute([$id]); $itens = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT * FROM venda_pagamentos WHERE venda_id=?'); $stmt->execute([$id]); $pagamentos = $stmt->fetchAll();
render_header('Venda #' . $id);
?>
<div class="d-flex flex-wrap gap-2 mb-3 no-print">
    <a class="btn btn-outline-secondary" href="pdv.php">Nova venda</a>
    <button class="btn btn-primary" onclick="imprimirPagina()">Imprimir</button>
</div>
<div class="card-soft receipt">
    <div class="card-body">
        <div class="text-center mb-3">
            <h2 class="h5 mb-1"><?= e(settings('empresa_nome', APP_NAME)) ?></h2>
            <small>Comprovante de venda #<?= (int)$venda['id'] ?></small>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-md-6"><strong>Cliente:</strong> <?= e($venda['cliente'] ?: 'Venda balcão') ?></div>
            <div class="col-md-6"><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($venda['criado_em'])) ?></div>
            <div class="col-md-6"><strong>Operador:</strong> <?= e($venda['usuario']) ?></div>
            <div class="col-md-6"><strong>Status:</strong> <span class="badge text-bg-<?= status_badge($venda['status']) ?>"><?= e($venda['status']) ?></span></div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Item</th><th>Qtd</th><th>Unit.</th><th>Total</th></tr></thead>
                <tbody><?php foreach ($itens as $i): ?><tr><td><?= e($i['nome_snapshot']) ?><?= $i['imei_serial'] ? '<br><small>Serial: '.e($i['imei_serial']).'</small>' : '' ?></td><td><?= (int)$i['quantidade'] ?></td><td><?= money((float)$i['preco']) ?></td><td><?= money((float)$i['total']) ?></td></tr><?php endforeach; ?></tbody>
            </table>
        </div>
        <hr>
        <div class="ms-auto" style="max-width:360px">
            <div class="d-flex justify-content-between"><span>Subtotal</span><strong><?= money((float)$venda['subtotal']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Desconto</span><strong><?= money((float)$venda['desconto']) ?></strong></div>
            <div class="d-flex justify-content-between"><span>Acréscimo</span><strong><?= money((float)$venda['acrescimo']) ?></strong></div>
            <div class="d-flex justify-content-between fs-5"><span>Total</span><strong><?= money((float)$venda['total']) ?></strong></div>
        </div>
        <h5 class="mt-3">Pagamentos</h5>
        <?php foreach ($pagamentos as $p): ?><div class="d-flex justify-content-between border-bottom py-1"><span><?= e($p['forma']) ?></span><strong><?= money((float)$p['valor']) ?></strong></div><?php endforeach; ?>
        <?php if ($venda['observacoes']): ?><p class="mt-3"><strong>Obs.:</strong> <?= nl2br(e($venda['observacoes'])) ?></p><?php endif; ?>
    </div>
</div>
<?php render_footer(); ?>
