<?php
require_once __DIR__ . '/../app/layout.php';
require_login();
$pdo = db();
$q = trim($_GET['q'] ?? '');
$params = [];
$sql = 'SELECT g.*, c.nome cliente FROM garantias g LEFT JOIN clientes c ON c.id=g.cliente_id WHERE 1=1';
if ($q !== '') { $sql .= ' AND (g.descricao LIKE ? OR c.nome LIKE ?)'; $params = ["%$q%","%$q%"]; }
$sql .= ' ORDER BY g.fim ASC LIMIT 300';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $garantias = $stmt->fetchAll();
render_header('Garantias');
?>
<div class="card-soft"><div class="card-header"><form class="row g-2"><div class="col"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar garantia ou cliente"></div><div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div></form></div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Cliente</th><th>Descrição</th><th>Tipo</th><th>Início</th><th>Fim</th><th>Status</th><th>Vínculo</th></tr></thead><tbody>
<?php foreach ($garantias as $g): $vencida = strtotime($g['fim']) < strtotime(date('Y-m-d')); ?>
<tr><td><?= e($g['cliente']) ?></td><td><?= e($g['descricao']) ?></td><td><?= e($g['tipo']) ?></td><td><?= date('d/m/Y', strtotime($g['inicio'])) ?></td><td><?= date('d/m/Y', strtotime($g['fim'])) ?></td><td><span class="badge text-bg-<?= $vencida?'danger':'success' ?>"><?= $vencida?'Vencida':'Ativa' ?></span></td><td><?= $g['os_id'] ? '<a href="os_ver.php?id='.(int)$g['os_id'].'">OS #'.(int)$g['os_id'].'</a>' : ($g['venda_id'] ? '<a href="venda_ver.php?id='.(int)$g['venda_id'].'">Venda #'.(int)$g['venda_id'].'</a>' : '-') ?></td></tr>
<?php endforeach; ?><?php if (!$garantias): ?><tr><td colspan="7" class="text-center text-muted py-4">Nenhuma garantia encontrada.</td></tr><?php endif; ?>
</tbody></table></div></div></div>
<?php render_footer(); ?>
