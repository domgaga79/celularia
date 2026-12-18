<?php
require_once __DIR__ . '/../app/layout.php';
require_login();

$pdo = db();
$hoje = date('Y-m-d');

$vendasHoje = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM vendas WHERE DATE(criado_em) = CURDATE() AND status <> 'cancelada'")->fetchColumn();
$osAbertas = (int)$pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status NOT IN ('entregue','cancelado','recusado','sem_conserto')")->fetchColumn();
$osProntas = (int)$pdo->query("SELECT COUNT(*) FROM ordens_servico WHERE status = 'pronto'")->fetchColumn();
$estoqueBaixo = (int)$pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1 AND tipo <> 'servico' AND estoque <= estoque_minimo")->fetchColumn();
$receberPrazo = (float)$pdo->query("SELECT COALESCE(SUM(v.total - COALESCE(p.pago,0)),0) FROM vendas v LEFT JOIN (SELECT venda_id, SUM(valor) pago FROM venda_pagamentos WHERE forma <> 'prazo' GROUP BY venda_id) p ON p.venda_id = v.id WHERE v.status IN ('prazo','parcial')")->fetchColumn();
$garantiasVencendo = (int)$pdo->query("SELECT COUNT(*) FROM garantias WHERE fim BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)")->fetchColumn();

$ultimasOs = $pdo->query("SELECT os.*, c.nome cliente FROM ordens_servico os JOIN clientes c ON c.id = os.cliente_id ORDER BY os.id DESC LIMIT 6")->fetchAll();
$ultimasVendas = $pdo->query("SELECT v.*, c.nome cliente FROM vendas v LEFT JOIN clientes c ON c.id = v.cliente_id ORDER BY v.id DESC LIMIT 6")->fetchAll();

render_header('Dashboard');
?>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-2"><div class="stat-card"><small>Vendas hoje</small><strong><?= money($vendasHoje) ?></strong><span>Faturamento do dia</span></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><small>OS abertas</small><strong><?= $osAbertas ?></strong><span>Em andamento</span></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><small>OS prontas</small><strong><?= $osProntas ?></strong><span>Para retirada</span></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><small>Estoque baixo</small><strong><?= $estoqueBaixo ?></strong><span>Itens críticos</span></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><small>A receber</small><strong><?= money($receberPrazo) ?></strong><span>Vendas a prazo</span></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><small>Garantias</small><strong><?= $garantiasVencendo ?></strong><span>Vencem em 15 dias</span></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-soft h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Últimas ordens de serviço</span>
                <a class="btn btn-sm btn-primary" href="nova_os.php">Nova OS</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>OS</th><th>Cliente</th><th>Aparelho</th><th>Status</th><th>Total</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($ultimasOs as $os): ?>
                            <tr>
                                <td>#<?= (int)$os['id'] ?></td>
                                <td><?= e($os['cliente']) ?></td>
                                <td><?= e($os['aparelho']) ?></td>
                                <td><span class="badge text-bg-<?= status_badge($os['status']) ?>"><?= e(label_status_os($os['status'])) ?></span></td>
                                <td><?= money((float)$os['total']) ?></td>
                                <td><a class="btn btn-sm btn-outline-primary" href="os_ver.php?id=<?= (int)$os['id'] ?>">Abrir</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$ultimasOs): ?><tr><td colspan="6" class="text-center text-muted py-4">Nenhuma OS cadastrada.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-soft h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Últimas vendas</span>
                <a class="btn btn-sm btn-primary" href="pdv.php">Abrir PDV</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Venda</th><th>Cliente</th><th>Status</th><th>Total</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($ultimasVendas as $v): ?>
                            <tr>
                                <td>#<?= (int)$v['id'] ?></td>
                                <td><?= e($v['cliente'] ?: 'Balcão') ?></td>
                                <td><span class="badge text-bg-<?= status_badge($v['status']) ?>"><?= e($v['status']) ?></span></td>
                                <td><?= money((float)$v['total']) ?></td>
                                <td><a class="btn btn-sm btn-outline-primary" href="venda_ver.php?id=<?= (int)$v['id'] ?>">Ver</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$ultimasVendas): ?><tr><td colspan="5" class="text-center text-muted py-4">Nenhuma venda cadastrada.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php render_footer(); ?>
