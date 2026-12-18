<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','atendente','caixa']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE clientes SET ativo = 0 WHERE id = ?')->execute([$id]);
        audit_log('cliente_inativado', $id);
        flash('success', 'Cliente inativado com sucesso.');
        redirect('clientes.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $data = [
        trim($_POST['nome'] ?? ''),
        trim($_POST['whatsapp'] ?? ''),
        trim($_POST['cpf_cnpj'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['endereco'] ?? ''),
        trim($_POST['observacoes'] ?? ''),
    ];
    if ($data[0] === '') {
        flash('danger', 'Informe o nome do cliente.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE clientes SET nome=?, whatsapp=?, cpf_cnpj=?, email=?, endereco=?, observacoes=? WHERE id=?');
        $stmt->execute([...$data, $id]);
        audit_log('cliente_atualizado', $id);
        flash('success', 'Cliente atualizado.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO clientes (nome, whatsapp, cpf_cnpj, email, endereco, observacoes) VALUES (?,?,?,?,?,?)');
        $stmt->execute($data);
        audit_log('cliente_criado', (int)$pdo->lastInsertId());
        flash('success', 'Cliente cadastrado.');
    }
    redirect('clientes.php');
}

$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$params = [];
$sql = 'SELECT * FROM clientes WHERE ativo = 1';
if ($q !== '') {
    $sql .= ' AND (nome LIKE ? OR whatsapp LIKE ? OR cpf_cnpj LIKE ?)';
    $params = ["%$q%", "%$q%", "%$q%"];
}
$sql .= ' ORDER BY id DESC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clientes = $stmt->fetchAll();
render_header('Clientes');
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-soft">
            <div class="card-header"><?= $edit ? 'Editar cliente' : 'Novo cliente' ?></div>
            <div class="card-body">
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
                    <div class="mb-3"><label class="form-label">Nome *</label><input class="form-control" name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
                    <div class="mb-3"><label class="form-label">WhatsApp</label><input class="form-control" name="whatsapp" value="<?= e($edit['whatsapp'] ?? '') ?>" placeholder="71999999999"></div>
                    <div class="mb-3"><label class="form-label">CPF/CNPJ</label><input class="form-control" name="cpf_cnpj" value="<?= e($edit['cpf_cnpj'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">E-mail</label><input class="form-control" name="email" value="<?= e($edit['email'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Endereço</label><input class="form-control" name="endereco" value="<?= e($edit['endereco'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Observações</label><textarea class="form-control" name="observacoes" rows="3"><?= e($edit['observacoes'] ?? '') ?></textarea></div>
                    <button class="btn btn-primary w-100">Salvar cliente</button>
                    <?php if ($edit): ?><a class="btn btn-outline-secondary w-100 mt-2" href="clientes.php">Cancelar edição</a><?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-soft">
            <div class="card-header">
                <form class="row g-2 align-items-center">
                    <div class="col"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome, WhatsApp ou CPF"></div>
                    <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Cliente</th><th>WhatsApp</th><th>CPF/CNPJ</th><th>Cadastrado</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><strong><?= e($c['nome']) ?></strong><br><small class="text-muted"><?= e($c['email']) ?></small></td>
                            <td><?= e($c['whatsapp']) ?></td>
                            <td><?= e($c['cpf_cnpj']) ?></td>
                            <td><?= date('d/m/Y', strtotime($c['criado_em'])) ?></td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="clientes.php?edit=<?= (int)$c['id'] ?>">Editar</a>
                                <form method="post" class="d-inline" onsubmit="return confirmAction('Inativar este cliente?')">
                                    <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger">Inativar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (!$clientes): ?><tr><td colspan="5" class="text-center text-muted py-4">Nenhum cliente encontrado.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php render_footer(); ?>
