<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','estoque','atendente']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE produtos SET ativo = 0 WHERE id = ?')->execute([$id]);
        audit_log('produto_inativado', $id);
        flash('success', 'Produto inativado.');
        redirect('produtos.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $data = [
        trim($_POST['nome'] ?? ''),
        $_POST['tipo'] ?? 'produto',
        trim($_POST['categoria'] ?? ''),
        trim($_POST['codigo_barras'] ?? ''),
        trim($_POST['imei_serial'] ?? ''),
        (float)str_replace(',', '.', $_POST['custo'] ?? 0),
        (float)str_replace(',', '.', $_POST['preco'] ?? 0),
        (int)($_POST['estoque'] ?? 0),
        (int)($_POST['estoque_minimo'] ?? 0),
        (int)($_POST['garantia_dias'] ?? 90),
    ];
    if ($data[0] === '') {
        flash('danger', 'Informe o nome do produto/serviço.');
    } elseif ($id > 0) {
        $stmt = $pdo->prepare('UPDATE produtos SET nome=?, tipo=?, categoria=?, codigo_barras=?, imei_serial=?, custo=?, preco=?, estoque=?, estoque_minimo=?, garantia_dias=? WHERE id=?');
        $stmt->execute([...$data, $id]);
        audit_log('produto_atualizado', $id);
        flash('success', 'Produto atualizado.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO produtos (nome,tipo,categoria,codigo_barras,imei_serial,custo,preco,estoque,estoque_minimo,garantia_dias) VALUES (?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute($data);
        audit_log('produto_criado', (int)$pdo->lastInsertId());
        flash('success', 'Produto cadastrado.');
    }
    redirect('produtos.php');
}

$edit = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$tipo = trim($_GET['tipo'] ?? '');
$params = [];
$sql = 'SELECT * FROM produtos WHERE ativo = 1';
if ($q !== '') { $sql .= ' AND (nome LIKE ? OR codigo_barras LIKE ? OR imei_serial LIKE ? OR categoria LIKE ?)'; $params = ["%$q%","%$q%","%$q%","%$q%"]; }
if ($tipo !== '') { $sql .= ' AND tipo = ?'; $params[] = $tipo; }
$sql .= ' ORDER BY id DESC LIMIT 300';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();
render_header('Produtos e Estoque');
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-soft">
            <div class="card-header"><?= $edit ? 'Editar item' : 'Novo item' ?></div>
            <div class="card-body">
                <form method="post">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
                    <div class="mb-3"><label class="form-label">Nome *</label><input class="form-control" name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
                    <div class="row g-2">
                        <div class="col-6 mb-3"><label class="form-label">Tipo</label><select class="form-select" name="tipo">
                            <?php foreach (['produto'=>'Produto','servico'=>'Serviço','peca'=>'Peça','celular'=>'Celular'] as $k=>$v): ?><option value="<?= $k ?>" <?= ($edit['tipo'] ?? '')===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?>
                        </select></div>
                        <div class="col-6 mb-3"><label class="form-label">Categoria</label><input class="form-control" name="categoria" value="<?= e($edit['categoria'] ?? '') ?>"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-3"><label class="form-label">Código</label><input class="form-control" name="codigo_barras" value="<?= e($edit['codigo_barras'] ?? '') ?>"></div>
                        <div class="col-6 mb-3"><label class="form-label">IMEI/Serial</label><input class="form-control" name="imei_serial" value="<?= e($edit['imei_serial'] ?? '') ?>"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-3"><label class="form-label">Custo</label><input class="form-control" name="custo" value="<?= e($edit['custo'] ?? '0.00') ?>"></div>
                        <div class="col-6 mb-3"><label class="form-label">Preço</label><input class="form-control" name="preco" value="<?= e($edit['preco'] ?? '0.00') ?>"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-4 mb-3"><label class="form-label">Estoque</label><input class="form-control" type="number" name="estoque" value="<?= e($edit['estoque'] ?? '0') ?>"></div>
                        <div class="col-4 mb-3"><label class="form-label">Mínimo</label><input class="form-control" type="number" name="estoque_minimo" value="<?= e($edit['estoque_minimo'] ?? '0') ?>"></div>
                        <div class="col-4 mb-3"><label class="form-label">Garantia</label><input class="form-control" type="number" name="garantia_dias" value="<?= e($edit['garantia_dias'] ?? settings('garantia_padrao','90')) ?>"></div>
                    </div>
                    <button class="btn btn-primary w-100">Salvar item</button>
                    <?php if ($edit): ?><a class="btn btn-outline-secondary w-100 mt-2" href="produtos.php">Cancelar edição</a><?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-soft">
            <div class="card-header">
                <form class="row g-2 align-items-center">
                    <div class="col"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar produto, código, IMEI ou categoria"></div>
                    <div class="col-md-3"><select class="form-select" name="tipo"><option value="">Todos</option><?php foreach (['produto'=>'Produto','servico'=>'Serviço','peca'=>'Peça','celular'=>'Celular'] as $k=>$v): ?><option value="<?= $k ?>" <?= $tipo===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></div>
                    <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
                </form>
            </div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Item</th><th>Tipo</th><th>Estoque</th><th>Custo</th><th>Preço</th><th>Garantia</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($produtos as $p): ?>
                <tr class="<?= ((int)$p['estoque'] <= (int)$p['estoque_minimo'] && $p['tipo'] !== 'servico') ? 'table-warning' : '' ?>">
                    <td><strong><?= e($p['nome']) ?></strong><br><small class="text-muted"><?= e($p['categoria']) ?> <?= $p['imei_serial'] ? ' · IMEI: '.e($p['imei_serial']) : '' ?></small></td>
                    <td><?= e($p['tipo']) ?></td>
                    <td><?= $p['tipo']==='servico' ? '-' : (int)$p['estoque'] ?></td>
                    <td><?= money((float)$p['custo']) ?></td>
                    <td><?= money((float)$p['preco']) ?></td>
                    <td><?= (int)$p['garantia_dias'] ?> dias</td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="produtos.php?edit=<?= (int)$p['id'] ?>">Editar</a>
                        <form method="post" class="d-inline" onsubmit="return confirmAction('Inativar este item?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Inativar</button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$produtos): ?><tr><td colspan="7" class="text-center text-muted py-4">Nenhum item encontrado.</td></tr><?php endif; ?>
                </tbody>
            </table></div></div>
        </div>
    </div>
</div>
<?php render_footer(); ?>
