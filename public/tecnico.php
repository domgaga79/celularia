<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','tecnico']);
$pdo = db();
$statusTecnico = ['recebido','em_analise','aguardando_aprovacao','aprovado','aguardando_peca','em_conserto','pronto'];
$placeholders = implode(',', array_fill(0, count($statusTecnico), '?'));
$stmt = $pdo->prepare("SELECT os.*, c.nome cliente, c.whatsapp FROM ordens_servico os JOIN clientes c ON c.id=os.cliente_id WHERE os.status IN ($placeholders) ORDER BY FIELD(os.status,'recebido','em_analise','aguardando_aprovacao','aprovado','aguardando_peca','em_conserto','pronto'), os.id DESC");
$stmt->execute($statusTecnico);
$ordens = $stmt->fetchAll();
render_header('Painel Técnico');
?>
<div class="row g-3">
<?php foreach ($ordens as $os): ?>
    <div class="col-md-6 col-xl-4">
        <div class="card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div><h5 class="mb-1">OS #<?= (int)$os['id'] ?> · <?= e($os['aparelho']) ?></h5><small class="text-muted"><?= e($os['cliente']) ?> · <?= e($os['whatsapp']) ?></small></div>
                    <span class="badge text-bg-<?= status_badge($os['status']) ?>"><?= e(label_status_os($os['status'])) ?></span>
                </div>
                <hr>
                <p><strong>Defeito:</strong><br><?= nl2br(e($os['defeito_relatado'])) ?></p>
                <?php if ($os['diagnostico']): ?><p><strong>Diagnóstico:</strong><br><?= nl2br(e($os['diagnostico'])) ?></p><?php endif; ?>
                <div class="d-flex justify-content-between"><span>Total</span><strong><?= money((float)$os['total']) ?></strong></div>
                <a class="btn btn-primary w-100 mt-3" href="os_ver.php?id=<?= (int)$os['id'] ?>">Atualizar OS</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (!$ordens): ?><div class="col-12"><div class="card-soft"><div class="card-body text-center text-muted py-5">Nenhuma OS técnica pendente.</div></div></div><?php endif; ?>
</div>
<?php render_footer(); ?>
