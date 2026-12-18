<?php
require_once __DIR__ . '/../app/layout.php';
require_login();
$pdo = db();

function recalc_os(int $osId): void {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(total),0) FROM os_pecas WHERE os_id=?');
    $stmt->execute([$osId]);
    $totalPecas = (float)$stmt->fetchColumn();
    $stmt = $pdo->prepare('SELECT valor_servico, desconto FROM ordens_servico WHERE id=?');
    $stmt->execute([$osId]);
    $os = $stmt->fetch();
    $total = max(0, (float)$os['valor_servico'] + $totalPecas - (float)$os['desconto']);
    $stmt = $pdo->prepare('UPDATE ordens_servico SET total_pecas=?, total=? WHERE id=?');
    $stmt->execute([$totalPecas, $total, $osId]);
}

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM ordens_servico WHERE id=?'); $stmt->execute([$id]); $old = $stmt->fetch();
    if (!$old) { flash('danger','OS não encontrada.'); redirect('ordens_servico.php'); }

    if ($action === 'atualizar_os') {
        $novoStatus = $_POST['status'] ?? $old['status'];
        $entregueEm = $novoStatus === 'entregue' ? date('Y-m-d H:i:s') : $old['entregue_em'];
        $stmt = $pdo->prepare('UPDATE ordens_servico SET tecnico_id=?, aparelho=?, marca=?, modelo=?, imei_serial=?, senha_aparelho=?, acessorios=?, estado_fisico=?, defeito_relatado=?, diagnostico=?, observacoes_internas=?, valor_servico=?, desconto=?, garantia_dias_servico=?, prazo_entrega=?, status=?, entregue_em=? WHERE id=?');
        $stmt->execute([
            !empty($_POST['tecnico_id']) ? (int)$_POST['tecnico_id'] : null,
            trim($_POST['aparelho'] ?? ''), trim($_POST['marca'] ?? ''), trim($_POST['modelo'] ?? ''), trim($_POST['imei_serial'] ?? ''), trim($_POST['senha_aparelho'] ?? ''), trim($_POST['acessorios'] ?? ''), trim($_POST['estado_fisico'] ?? ''), trim($_POST['defeito_relatado'] ?? ''), trim($_POST['diagnostico'] ?? ''), trim($_POST['observacoes_internas'] ?? ''),
            (float)str_replace(',','.',$_POST['valor_servico'] ?? 0), (float)str_replace(',','.',$_POST['desconto'] ?? 0), (int)($_POST['garantia_dias_servico'] ?? 90), $_POST['prazo_entrega'] ?: null, $novoStatus, $entregueEm, $id
        ]);
        recalc_os($id);
        if ($novoStatus !== $old['status']) {
            $pdo->prepare('INSERT INTO os_status_historico (os_id, usuario_id, status_anterior, status_novo, observacao) VALUES (?,?,?,?,?)')->execute([$id, $_SESSION['user']['id'], $old['status'], $novoStatus, trim($_POST['observacao_status'] ?? '')]);
        }
        if ($novoStatus === 'entregue') {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM garantias WHERE os_id=?'); $stmt->execute([$id]);
            if ((int)$stmt->fetchColumn() === 0) {
                $fim = date('Y-m-d', strtotime('+' . max(1,(int)($_POST['garantia_dias_servico'] ?? 90)) . ' days'));
                $desc = 'Garantia da OS #' . $id . ' - ' . trim($_POST['aparelho'] ?? 'Aparelho');
                $pdo->prepare('INSERT INTO garantias (cliente_id, os_id, tipo, descricao, inicio, fim, condicoes) VALUES (?,?,?,?,?,?,?)')->execute([$old['cliente_id'], $id, 'servico', $desc, date('Y-m-d'), $fim, settings('condicoes_garantia')]);
            }
        }
        audit_log('os_atualizada', $id, $novoStatus);
        flash('success','OS atualizada.');
        redirect('os_ver.php?id=' . $id);
    }

    if ($action === 'add_peca') {
        $produtoId = (int)($_POST['produto_id'] ?? 0);
        $qtd = max(1, (int)($_POST['quantidade'] ?? 1));
        $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id=? AND ativo=1 FOR UPDATE');
        $pdo->beginTransaction();
        $stmt->execute([$produtoId]); $p = $stmt->fetch();
        if (!$p) { $pdo->rollBack(); flash('danger','Peça/produto não encontrado.'); redirect('os_ver.php?id='.$id); }
        if ($p['tipo'] !== 'servico' && (int)$p['estoque'] < $qtd) { $pdo->rollBack(); flash('danger','Estoque insuficiente.'); redirect('os_ver.php?id='.$id); }
        $preco = (float)str_replace(',','.',$_POST['preco'] ?? $p['preco']);
        $total = $preco * $qtd;
        $pdo->prepare('INSERT INTO os_pecas (os_id, produto_id, nome_snapshot, quantidade, custo, preco, total) VALUES (?,?,?,?,?,?,?)')->execute([$id, $p['id'], $p['nome'], $qtd, $p['custo'], $preco, $total]);
        if ($p['tipo'] !== 'servico') $pdo->prepare('UPDATE produtos SET estoque=estoque-? WHERE id=?')->execute([$qtd, $p['id']]);
        $pdo->commit();
        recalc_os($id);
        audit_log('os_peca_adicionada', $id, $p['nome']);
        flash('success','Peça adicionada à OS.');
        redirect('os_ver.php?id=' . $id);
    }

    if ($action === 'add_pagamento') {
        $valor = (float)str_replace(',','.',$_POST['valor'] ?? 0);
        if ($valor <= 0) { flash('danger','Informe um valor válido.'); redirect('os_ver.php?id='.$id); }
        $forma = $_POST['forma'] ?? 'dinheiro';
        $pdo->prepare('INSERT INTO os_pagamentos (os_id, usuario_id, forma, valor, observacoes) VALUES (?,?,?,?,?)')->execute([$id, $_SESSION['user']['id'], $forma, $valor, trim($_POST['observacoes'] ?? '')]);
        if ($forma !== 'prazo') registrar_movimento_caixa('entrada', 'os', $valor, $forma, 'Pagamento OS #' . $id, $id);
        audit_log('os_pagamento', $id, $valor . ' ' . $forma);
        flash('success','Pagamento registrado.');
        redirect('os_ver.php?id=' . $id);
    }
}

$stmt = $pdo->prepare('SELECT os.*, c.nome cliente, c.whatsapp, c.cpf_cnpj, u.nome aberto_por, t.nome tecnico FROM ordens_servico os JOIN clientes c ON c.id=os.cliente_id LEFT JOIN usuarios u ON u.id=os.usuario_id LEFT JOIN usuarios t ON t.id=os.tecnico_id WHERE os.id=?');
$stmt->execute([$id]); $os = $stmt->fetch();
if (!$os) { flash('danger','OS não encontrada.'); redirect('ordens_servico.php'); }
$stmt = $pdo->prepare('SELECT * FROM os_pecas WHERE os_id=? ORDER BY id DESC'); $stmt->execute([$id]); $pecas = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT * FROM os_pagamentos WHERE os_id=? ORDER BY id DESC'); $stmt->execute([$id]); $pagamentos = $stmt->fetchAll();
$stmt = $pdo->prepare('SELECT h.*, u.nome usuario FROM os_status_historico h LEFT JOIN usuarios u ON u.id=h.usuario_id WHERE os_id=? ORDER BY h.id DESC'); $stmt->execute([$id]); $historico = $stmt->fetchAll();
$tecnicos = $pdo->query("SELECT id,nome FROM usuarios WHERE ativo=1 AND nivel IN ('admin','tecnico') ORDER BY nome")->fetchAll();
$produtos = $pdo->query("SELECT id,nome,tipo,preco,estoque FROM produtos WHERE ativo=1 AND tipo IN ('peca','produto','servico') ORDER BY nome LIMIT 500")->fetchAll();
$totalPago = array_sum(array_map(fn($p)=>(float)$p['valor'], $pagamentos));
$saldo = (float)$os['total'] - $totalPago;
$linkPublico = app_url('publico_os.php?t=' . $os['token']);
$zapMsg = rawurlencode('Olá, ' . $os['cliente'] . '! Sua OS #' . $id . ' está como: ' . label_status_os($os['status']) . '. Acompanhe pelo link: ' . $linkPublico);
render_header('OS #' . $id);
?>
<div class="d-flex flex-wrap gap-2 mb-3 no-print">
    <a class="btn btn-outline-secondary" href="ordens_servico.php">Voltar</a>
    <button class="btn btn-primary" onclick="imprimirPagina()">Imprimir OS</button>
    <a class="btn btn-success" target="_blank" href="https://wa.me/55<?= preg_replace('/\D+/', '', $os['whatsapp'] ?? '') ?>?text=<?= $zapMsg ?>">WhatsApp</a>
    <a class="btn btn-outline-primary" target="_blank" href="<?= e($linkPublico) ?>">Link público</a>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card-soft">
            <div class="card-header">Dados da OS</div>
            <div class="card-body">
                <form method="post">
                    <?= csrf_field() ?><input type="hidden" name="action" value="atualizar_os">
                    <div class="row g-2">
                        <div class="col-md-6 mb-3"><label class="form-label">Cliente</label><input class="form-control" value="<?= e($os['cliente']) ?>" disabled></div>
                        <div class="col-md-3 mb-3"><label class="form-label">WhatsApp</label><input class="form-control" value="<?= e($os['whatsapp']) ?>" disabled></div>
                        <div class="col-md-3 mb-3"><label class="form-label">CPF</label><input class="form-control" value="<?= e($os['cpf_cnpj']) ?>" disabled></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4 mb-3"><label class="form-label">Aparelho</label><input class="form-control" name="aparelho" value="<?= e($os['aparelho']) ?>" required></div>
                        <div class="col-md-3 mb-3"><label class="form-label">Marca</label><input class="form-control" name="marca" value="<?= e($os['marca']) ?>"></div>
                        <div class="col-md-3 mb-3"><label class="form-label">Modelo</label><input class="form-control" name="modelo" value="<?= e($os['modelo']) ?>"></div>
                        <div class="col-md-2 mb-3"><label class="form-label">IMEI/Serial</label><input class="form-control" name="imei_serial" value="<?= e($os['imei_serial']) ?>"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4 mb-3"><label class="form-label">Técnico</label><select class="form-select" name="tecnico_id"><option value="">Sem técnico</option><?php foreach ($tecnicos as $t): ?><option value="<?= (int)$t['id'] ?>" <?= (int)$os['tecnico_id']===(int)$t['id']?'selected':'' ?>><?= e($t['nome']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach (['recebido','em_analise','aguardando_aprovacao','aprovado','aguardando_peca','em_conserto','pronto','entregue','recusado','cancelado','sem_conserto'] as $s): ?><option value="<?= $s ?>" <?= $os['status']===$s?'selected':'' ?>><?= e(label_status_os($s)) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Prazo</label><input class="form-control" type="date" name="prazo_entrega" value="<?= e($os['prazo_entrega']) ?>"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4 mb-3"><label class="form-label">Senha</label><input class="form-control" name="senha_aparelho" value="<?= e($os['senha_aparelho']) ?>"></div>
                        <div class="col-md-8 mb-3"><label class="form-label">Acessórios</label><input class="form-control" name="acessorios" value="<?= e($os['acessorios']) ?>"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Defeito relatado</label><textarea class="form-control" name="defeito_relatado" rows="3"><?= e($os['defeito_relatado']) ?></textarea></div>
                    <div class="mb-3"><label class="form-label">Estado físico</label><textarea class="form-control" name="estado_fisico" rows="2"><?= e($os['estado_fisico']) ?></textarea></div>
                    <div class="mb-3"><label class="form-label">Diagnóstico técnico</label><textarea class="form-control" name="diagnostico" rows="3"><?= e($os['diagnostico']) ?></textarea></div>
                    <div class="mb-3"><label class="form-label">Observações internas</label><textarea class="form-control" name="observacoes_internas" rows="2"><?= e($os['observacoes_internas']) ?></textarea></div>
                    <div class="row g-2">
                        <div class="col-md-3 mb-3"><label class="form-label">Mão de obra</label><input class="form-control" name="valor_servico" value="<?= e($os['valor_servico']) ?>"></div>
                        <div class="col-md-3 mb-3"><label class="form-label">Desconto</label><input class="form-control" name="desconto" value="<?= e($os['desconto']) ?>"></div>
                        <div class="col-md-3 mb-3"><label class="form-label">Garantia dias</label><input class="form-control" type="number" name="garantia_dias_servico" value="<?= (int)$os['garantia_dias_servico'] ?>"></div>
                        <div class="col-md-3 mb-3"><label class="form-label">Obs. status</label><input class="form-control" name="observacao_status"></div>
                    </div>
                    <button class="btn btn-primary">Salvar alterações</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-soft mb-3">
            <div class="card-header">Resumo financeiro</div>
            <div class="card-body">
                <div class="d-flex justify-content-between"><span>Mão de obra</span><strong><?= money((float)$os['valor_servico']) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Peças</span><strong><?= money((float)$os['total_pecas']) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Desconto</span><strong><?= money((float)$os['desconto']) ?></strong></div>
                <div class="d-flex justify-content-between fs-5 mt-2"><span>Total</span><strong><?= money((float)$os['total']) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Pago</span><strong><?= money($totalPago) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Saldo</span><strong class="<?= $saldo > 0 ? 'text-danger' : 'text-success' ?>"><?= money($saldo) ?></strong></div>
            </div>
        </div>
        <div class="card-soft mb-3">
            <div class="card-header">Adicionar peça/serviço</div>
            <div class="card-body"><form method="post">
                <?= csrf_field() ?><input type="hidden" name="action" value="add_peca">
                <div class="mb-2"><select class="form-select" name="produto_id" required><?php foreach ($produtos as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['nome']) ?> · <?= money((float)$p['preco']) ?> · Est: <?= $p['tipo']==='servico'?'-':(int)$p['estoque'] ?></option><?php endforeach; ?></select></div>
                <div class="row g-2"><div class="col-4"><input class="form-control" type="number" name="quantidade" value="1" min="1"></div><div class="col-8"><input class="form-control" name="preco" placeholder="Preço opcional"></div></div>
                <button class="btn btn-outline-primary w-100 mt-2">Adicionar</button>
            </form></div>
        </div>
        <div class="card-soft mb-3">
            <div class="card-header">Registrar pagamento</div>
            <div class="card-body"><form method="post">
                <?= csrf_field() ?><input type="hidden" name="action" value="add_pagamento">
                <div class="row g-2"><div class="col-6 mb-2"><select class="form-select" name="forma"><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="debito">Débito</option><option value="credito">Crédito</option><option value="prazo">A prazo</option><option value="outro">Outro</option></select></div><div class="col-6 mb-2"><input class="form-control" name="valor" value="<?= number_format(max(0,$saldo),2,'.','') ?>"></div></div>
                <input class="form-control mb-2" name="observacoes" placeholder="Observação">
                <?php if (!caixa_aberto()): ?><div class="alert alert-warning small py-2">Sem caixa aberto: pagamento não entrará no caixa.</div><?php endif; ?>
                <button class="btn btn-success w-100">Registrar pagamento</button>
            </form></div>
        </div>
    </div>
</div>
<div class="row g-3 mt-1">
    <div class="col-lg-6"><div class="card-soft"><div class="card-header">Peças e serviços da OS</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Item</th><th>Qtd</th><th>Preço</th><th>Total</th></tr></thead><tbody><?php foreach ($pecas as $p): ?><tr><td><?= e($p['nome_snapshot']) ?></td><td><?= (int)$p['quantidade'] ?></td><td><?= money((float)$p['preco']) ?></td><td><?= money((float)$p['total']) ?></td></tr><?php endforeach; ?><?php if (!$pecas): ?><tr><td colspan="4" class="text-center text-muted py-4">Nenhuma peça adicionada.</td></tr><?php endif; ?></tbody></table></div></div></div></div>
    <div class="col-lg-6"><div class="card-soft"><div class="card-header">Pagamentos</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Data</th><th>Forma</th><th>Obs.</th><th>Valor</th></tr></thead><tbody><?php foreach ($pagamentos as $p): ?><tr><td><?= date('d/m H:i', strtotime($p['criado_em'])) ?></td><td><?= e($p['forma']) ?></td><td><?= e($p['observacoes']) ?></td><td><?= money((float)$p['valor']) ?></td></tr><?php endforeach; ?><?php if (!$pagamentos): ?><tr><td colspan="4" class="text-center text-muted py-4">Nenhum pagamento.</td></tr><?php endif; ?></tbody></table></div></div></div></div>
    <div class="col-12"><div class="card-soft"><div class="card-header">Histórico de status</div><div class="card-body"><div class="os-timeline"><?php foreach ($historico as $h): ?><div class="os-timeline-item"><strong><?= e(label_status_os($h['status_novo'])) ?></strong><br><small class="text-muted"><?= date('d/m/Y H:i', strtotime($h['criado_em'])) ?> · <?= e($h['usuario']) ?></small><?php if ($h['observacao']): ?><div><?= nl2br(e($h['observacao'])) ?></div><?php endif; ?></div><?php endforeach; ?></div></div></div></div>
</div>
<?php render_footer(); ?>
