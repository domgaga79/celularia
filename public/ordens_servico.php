<?php
require_once __DIR__ . '/../app/layout.php';
require_login();
$pdo = db();
$status = trim($_GET['status'] ?? '');
$q = trim($_GET['q'] ?? '');
$params = [];
$sql = 'SELECT os.*, c.nome cliente, c.whatsapp, t.nome tecnico FROM ordens_servico os JOIN clientes c ON c.id=os.cliente_id LEFT JOIN usuarios t ON t.id=os.tecnico_id WHERE 1=1';
if ($status !== '') { $sql .= ' AND os.status=?'; $params[] = $status; }
if ($q !== '') { $sql .= ' AND (c.nome LIKE ? OR c.whatsapp LIKE ? OR os.aparelho LIKE ? OR os.modelo LIKE ? OR os.imei_serial LIKE ?)'; array_push($params,"%$q%","%$q%","%$q%","%$q%","%$q%"); }
$sql .= ' ORDER BY os.id DESC LIMIT 300';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $ordens = $stmt->fetchAll();
render_header('Ordens de Serviço');
?>
<div class="card-soft">
    <div class="card-header">
        <form class="row g-2 align-items-center">
            <div class="col-md"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar cliente, aparelho, modelo ou IMEI"></div>
            <div class="col-md-3"><select class="form-select" name="status"><option value="">Todos os status</option><?php foreach (['recebido','em_analise','aguardando_aprovacao','aprovado','aguardando_peca','em_conserto','pronto','entregue','recusado','cancelado','sem_conserto'] as $s): ?><option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= e(label_status_os($s)) ?></option><?php endforeach; ?></select></div>
            <div class="col-auto"><button class="btn btn-outline-primary">Filtrar</button></div>
            <div class="col-auto"><a class="btn btn-primary" href="nova_os.php">Nova OS</a></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive"><table class="table mb-0">
            <thead><tr><th>OS</th><th>Cliente</th><th>Aparelho</th><th>Status</th><th>Técnico</th><th>Total</th><th>Prazo</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($ordens as $os): ?>
            <tr>
                <td>#<?= (int)$os['id'] ?><br><small class="text-muted"><?= date('d/m/Y', strtotime($os['criado_em'])) ?></small></td>
                <td><strong><?= e($os['cliente']) ?></strong><br><small><?= e($os['whatsapp']) ?></small></td>
                <td><?= e($os['aparelho']) ?><br><small class="text-muted"><?= e(trim(($os['marca'] ?? '').' '.($os['modelo'] ?? ''))) ?></small></td>
                <td><span class="badge text-bg-<?= status_badge($os['status']) ?>"><?= e(label_status_os($os['status'])) ?></span></td>
                <td><?= e($os['tecnico'] ?: '-') ?></td>
                <td><?= money((float)$os['total']) ?></td>
                <td><?= $os['prazo_entrega'] ? date('d/m/Y', strtotime($os['prazo_entrega'])) : '-' ?></td>
                <td><a class="btn btn-sm btn-outline-primary" href="os_ver.php?id=<?= (int)$os['id'] ?>">Abrir</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$ordens): ?><tr><td colspan="8" class="text-center text-muted py-4">Nenhuma OS encontrada.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php render_footer(); ?>
