<?php
require_once __DIR__ . '/../app/helpers.php';
$pdo = db();
$token = trim($_GET['t'] ?? '');
$stmt = $pdo->prepare('SELECT os.*, c.nome cliente, c.whatsapp FROM ordens_servico os JOIN clientes c ON c.id=os.cliente_id WHERE os.token=? LIMIT 1');
$stmt->execute([$token]);
$os = $stmt->fetch();
if (!$os) { http_response_code(404); echo 'OS não encontrada.'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'aprovar' && in_array($os['status'], ['aguardando_aprovacao','em_analise','recebido'], true)) {
        $pdo->prepare("UPDATE ordens_servico SET status='aprovado' WHERE id=?")->execute([$os['id']]);
        $pdo->prepare('INSERT INTO os_status_historico (os_id, status_anterior, status_novo, observacao) VALUES (?,?,?,?)')->execute([$os['id'], $os['status'], 'aprovado', 'Aprovado pelo link público']);
        flash('success','Orçamento aprovado com sucesso.');
        redirect('publico_os.php?t=' . $token);
    }
    if ($acao === 'recusar' && !in_array($os['status'], ['entregue','cancelado'], true)) {
        $pdo->prepare("UPDATE ordens_servico SET status='recusado' WHERE id=?")->execute([$os['id']]);
        $pdo->prepare('INSERT INTO os_status_historico (os_id, status_anterior, status_novo, observacao) VALUES (?,?,?,?)')->execute([$os['id'], $os['status'], 'recusado', 'Recusado pelo link público']);
        flash('warning','Orçamento recusado.');
        redirect('publico_os.php?t=' . $token);
    }
}
$stmt = $pdo->prepare('SELECT * FROM os_pecas WHERE os_id=?'); $stmt->execute([$os['id']]); $pecas = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT COALESCE(SUM(valor),0) FROM os_pagamentos WHERE os_id=?'); $stmt->execute([$os['id']]); $pago = (float)$stmt->fetchColumn();
$saldo = (float)$os['total'] - $pago;
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>OS #<?= (int)$os['id'] ?> · <?= e(settings('empresa_nome', APP_NAME)) ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css?v=<?= e(APP_VERSION) ?>"></head>
<body><main class="main-public"><div class="card-soft" style="width:min(860px,100%)"><div class="card-body">
<?php foreach (flashes() as $f): ?><div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endforeach; ?>
<div class="text-center mb-4"><div class="login-logo">📱</div><h1 class="h4 fw-bold mb-1"><?= e(settings('empresa_nome', APP_NAME)) ?></h1><p class="text-muted">Acompanhamento da Ordem de Serviço #<?= (int)$os['id'] ?></p></div>
<div class="row g-3"><div class="col-md-6"><strong>Cliente:</strong> <?= e($os['cliente']) ?></div><div class="col-md-6"><strong>Status:</strong> <span class="badge text-bg-<?= status_badge($os['status']) ?>"><?= e(label_status_os($os['status'])) ?></span></div><div class="col-md-6"><strong>Aparelho:</strong> <?= e($os['aparelho']) ?> <?= e($os['marca']) ?> <?= e($os['modelo']) ?></div><div class="col-md-6"><strong>Prazo:</strong> <?= $os['prazo_entrega'] ? date('d/m/Y', strtotime($os['prazo_entrega'])) : 'A definir' ?></div></div>
<hr><h5>Defeito informado</h5><p><?= nl2br(e($os['defeito_relatado'])) ?></p><?php if ($os['diagnostico']): ?><h5>Diagnóstico</h5><p><?= nl2br(e($os['diagnostico'])) ?></p><?php endif; ?>
<?php if ($pecas): ?><h5>Peças/serviços</h5><div class="table-responsive"><table class="table"><thead><tr><th>Item</th><th>Qtd</th><th>Total</th></tr></thead><tbody><?php foreach ($pecas as $p): ?><tr><td><?= e($p['nome_snapshot']) ?></td><td><?= (int)$p['quantidade'] ?></td><td><?= money((float)$p['total']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<div class="p-3 rounded-4 bg-light"><div class="d-flex justify-content-between"><span>Total</span><strong><?= money((float)$os['total']) ?></strong></div><div class="d-flex justify-content-between"><span>Pago</span><strong><?= money($pago) ?></strong></div><div class="d-flex justify-content-between fs-5"><span>Saldo</span><strong><?= money($saldo) ?></strong></div></div>
<?php if (in_array($os['status'], ['recebido','em_analise','aguardando_aprovacao'], true)): ?><form method="post" class="d-flex gap-2 mt-4"><button name="acao" value="aprovar" class="btn btn-success flex-fill">Aprovar orçamento</button><button name="acao" value="recusar" class="btn btn-outline-danger flex-fill" onclick="return confirm('Deseja recusar este orçamento?')">Recusar</button></form><?php endif; ?>
<a class="btn btn-outline-primary w-100 mt-3" href="https://wa.me/55<?= preg_replace('/\D+/', '', settings('empresa_whatsapp')) ?>" target="_blank">Falar no WhatsApp</a>
<p class="text-center text-muted small mt-4 mb-0">Garantia sujeita às condições informadas pela loja.</p>
</div></div></main></body></html>
