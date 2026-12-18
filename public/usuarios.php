<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin']);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'toggle') {
        $id = (int)$_POST['id'];
        $pdo->prepare('UPDATE usuarios SET ativo = IF(ativo=1,0,1) WHERE id=?')->execute([$id]);
        flash('success','Status do usuário alterado.'); redirect('usuarios.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? ''); $email = trim($_POST['email'] ?? ''); $nivel = $_POST['nivel'] ?? 'atendente'; $senha = $_POST['senha'] ?? '';
    if ($nome === '' || $email === '') { flash('danger','Nome e e-mail são obrigatórios.'); redirect('usuarios.php'); }
    if ($id > 0) {
        if ($senha !== '') {
            $pdo->prepare('UPDATE usuarios SET nome=?, email=?, nivel=?, senha_hash=? WHERE id=?')->execute([$nome,$email,$nivel,password_hash($senha,PASSWORD_DEFAULT),$id]);
        } else {
            $pdo->prepare('UPDATE usuarios SET nome=?, email=?, nivel=? WHERE id=?')->execute([$nome,$email,$nivel,$id]);
        }
        flash('success','Usuário atualizado.');
    } else {
        if ($senha === '') $senha = '123456';
        $pdo->prepare('INSERT INTO usuarios (nome,email,nivel,senha_hash) VALUES (?,?,?,?)')->execute([$nome,$email,$nivel,password_hash($senha,PASSWORD_DEFAULT)]);
        flash('success','Usuário criado.');
    }
    redirect('usuarios.php');
}
$edit = null; if (!empty($_GET['edit'])) { $stmt=$pdo->prepare('SELECT * FROM usuarios WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$usuarios = $pdo->query('SELECT * FROM usuarios ORDER BY id DESC')->fetchAll();
render_header('Usuários');
?>
<div class="row g-3"><div class="col-lg-4"><div class="card-soft"><div class="card-header"><?= $edit?'Editar usuário':'Novo usuário' ?></div><div class="card-body"><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><div class="mb-3"><label class="form-label">Nome</label><input class="form-control" name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div><div class="mb-3"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></div><div class="mb-3"><label class="form-label">Perfil</label><select class="form-select" name="nivel"><?php foreach(['admin','atendente','tecnico','caixa','estoque'] as $n): ?><option value="<?= $n ?>" <?= ($edit['nivel'] ?? '')===$n?'selected':'' ?>><?= e($n) ?></option><?php endforeach; ?></select></div><div class="mb-3"><label class="form-label">Senha <?= $edit?'(deixe vazio para manter)':'' ?></label><input class="form-control" type="password" name="senha"></div><button class="btn btn-primary w-100">Salvar usuário</button><?php if($edit): ?><a class="btn btn-outline-secondary w-100 mt-2" href="usuarios.php">Cancelar</a><?php endif; ?></form></div></div></div><div class="col-lg-8"><div class="card-soft"><div class="card-header">Equipe</div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th></th></tr></thead><tbody><?php foreach($usuarios as $u): ?><tr><td><?= e($u['nome']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['nivel']) ?></td><td><span class="badge text-bg-<?= $u['ativo']?'success':'danger' ?>"><?= $u['ativo']?'Ativo':'Inativo' ?></span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="usuarios.php?edit=<?= (int)$u['id'] ?>">Editar</a><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn btn-sm btn-outline-warning">Ativar/Inativar</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div></div></div>
<?php render_footer(); ?>
