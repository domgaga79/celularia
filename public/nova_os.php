<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','atendente','tecnico']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $clienteId = (int)($_POST['cliente_id'] ?? 0);
    if (!$clienteId && trim($_POST['cliente_nome'] ?? '') !== '') {
        $stmt = $pdo->prepare('INSERT INTO clientes (nome, whatsapp, cpf_cnpj) VALUES (?,?,?)');
        $stmt->execute([trim($_POST['cliente_nome']), trim($_POST['cliente_whatsapp'] ?? ''), trim($_POST['cliente_cpf'] ?? '')]);
        $clienteId = (int)$pdo->lastInsertId();
    }
    if (!$clienteId) { flash('danger','Selecione ou cadastre um cliente.'); redirect('nova_os.php'); }
    $token = bin2hex(random_bytes(24));
    $stmt = $pdo->prepare('INSERT INTO ordens_servico (token, cliente_id, usuario_id, aparelho, marca, modelo, imei_serial, senha_aparelho, acessorios, estado_fisico, defeito_relatado, prazo_entrega, entrada, total, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $entrada = (float)str_replace(',','.',$_POST['entrada'] ?? 0);
    $stmt->execute([
        $token, $clienteId, $_SESSION['user']['id'], trim($_POST['aparelho']), trim($_POST['marca'] ?? ''), trim($_POST['modelo'] ?? ''), trim($_POST['imei_serial'] ?? ''), trim($_POST['senha_aparelho'] ?? ''), trim($_POST['acessorios'] ?? ''), trim($_POST['estado_fisico'] ?? ''), trim($_POST['defeito_relatado'] ?? ''), $_POST['prazo_entrega'] ?: null, $entrada, 0, 'recebido'
    ]);
    $osId = (int)$pdo->lastInsertId();
    $pdo->prepare('INSERT INTO os_status_historico (os_id, usuario_id, status_novo, observacao) VALUES (?,?,?,?)')->execute([$osId, $_SESSION['user']['id'], 'recebido', 'OS aberta']);
    if ($entrada > 0) {
        $pdo->prepare('INSERT INTO os_pagamentos (os_id, usuario_id, forma, valor, observacoes) VALUES (?,?,?,?,?)')->execute([$osId, $_SESSION['user']['id'], $_POST['forma_entrada'] ?? 'dinheiro', $entrada, 'Entrada na abertura da OS']);
        registrar_movimento_caixa('entrada', 'os', $entrada, $_POST['forma_entrada'] ?? 'dinheiro', 'Entrada OS #' . $osId, $osId);
    }
    audit_log('os_criada', $osId);
    flash('success','OS aberta com sucesso.');
    redirect('os_ver.php?id=' . $osId);
}
$clientes = $pdo->query('SELECT id,nome,whatsapp FROM clientes WHERE ativo=1 ORDER BY nome LIMIT 500')->fetchAll();
render_header('Nova Ordem de Serviço');
?>
<div class="card-soft">
    <div class="card-header">Entrada do aparelho</div>
    <div class="card-body">
        <form method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-lg-6">
                    <h5>Cliente</h5>
                    <div class="mb-3"><label class="form-label">Selecionar cliente existente</label><select class="form-select" name="cliente_id"><option value="">Cadastrar novo cliente abaixo</option><?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?> <?= $c['whatsapp'] ? ' - '.e($c['whatsapp']) : '' ?></option><?php endforeach; ?></select></div>
                    <div class="row g-2"><div class="col-md-6 mb-3"><label class="form-label">Novo cliente</label><input class="form-control" name="cliente_nome"></div><div class="col-md-3 mb-3"><label class="form-label">WhatsApp</label><input class="form-control" name="cliente_whatsapp"></div><div class="col-md-3 mb-3"><label class="form-label">CPF</label><input class="form-control" name="cliente_cpf"></div></div>
                    <h5>Aparelho</h5>
                    <div class="mb-3"><label class="form-label">Aparelho *</label><input class="form-control" name="aparelho" placeholder="Ex.: Smartphone" required></div>
                    <div class="row g-2"><div class="col-md-4 mb-3"><label class="form-label">Marca</label><input class="form-control" name="marca"></div><div class="col-md-4 mb-3"><label class="form-label">Modelo</label><input class="form-control" name="modelo"></div><div class="col-md-4 mb-3"><label class="form-label">IMEI/Serial</label><input class="form-control" name="imei_serial"></div></div>
                    <div class="row g-2"><div class="col-md-6 mb-3"><label class="form-label">Senha do aparelho</label><input class="form-control" name="senha_aparelho"></div><div class="col-md-6 mb-3"><label class="form-label">Acessórios deixados</label><input class="form-control" name="acessorios" placeholder="Capa, chip, carregador..."></div></div>
                </div>
                <div class="col-lg-6">
                    <h5>Defeito e condições</h5>
                    <div class="mb-3"><label class="form-label">Defeito relatado *</label><textarea class="form-control" name="defeito_relatado" rows="4" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Estado físico do aparelho</label><textarea class="form-control" name="estado_fisico" rows="3" placeholder="Tela trincada, marcas de uso, tampa riscada..."></textarea></div>
                    <div class="row g-2"><div class="col-md-6 mb-3"><label class="form-label">Prazo previsto</label><input class="form-control" type="date" name="prazo_entrega"></div><div class="col-md-3 mb-3"><label class="form-label">Entrada</label><input class="form-control" name="entrada" value="0.00"></div><div class="col-md-3 mb-3"><label class="form-label">Forma</label><select class="form-select" name="forma_entrada"><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="debito">Débito</option><option value="credito">Crédito</option></select></div></div>
                    <?php if (!caixa_aberto()): ?><div class="alert alert-warning small">Sem caixa aberto: a entrada será salva como pagamento da OS, mas não entrará no caixa.</div><?php endif; ?>
                    <button class="btn btn-primary btn-lg w-100">Abrir ordem de serviço</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php render_footer(); ?>
