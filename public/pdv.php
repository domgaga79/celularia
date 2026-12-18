<?php
require_once __DIR__ . '/../app/layout.php';
require_role(['admin','atendente','caixa']);
$pdo = db();
$clientes = $pdo->query('SELECT id,nome,whatsapp FROM clientes WHERE ativo=1 ORDER BY nome LIMIT 500')->fetchAll();
$produtos = $pdo->query("SELECT id,nome,tipo,categoria,preco,custo,estoque,imei_serial FROM produtos WHERE ativo=1 ORDER BY nome LIMIT 120")->fetchAll();
render_header('PDV - Venda rápida');
?>
<?php if (!caixa_aberto()): ?>
<div class="alert alert-warning">Abra o caixa antes de registrar vendas. <a href="caixa.php" class="alert-link">Abrir caixa</a></div>
<?php endif; ?>

<div class="pdv-page">
    <div class="card-soft pdv-search-card">
        <div class="card-header">
            <div class="row g-2 align-items-center pdv-search-row">
                <div class="col"><input id="pdvBusca" class="form-control" placeholder="Buscar produto, serviço, peça, código ou IMEI"></div>
                <div class="col-auto"><button class="btn btn-outline-primary" onclick="buscarProdutos()" type="button">Buscar</button></div>
            </div>
        </div>
    </div>

    <div class="card-soft cart-box pdv-cart-card">
        <div class="card-header">Seu carrinho</div>
        <div class="card-body">
            <?= csrf_field() ?>
            <div class="pdv-cart-content">
                <section class="pdv-cart-section">
                    <div class="mb-3">
                        <label class="form-label">Cliente</label>
                        <select id="clienteId" class="form-select">
                            <option value="">Venda balcão</option>
                            <?php foreach ($clientes as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nome']) ?> <?= $c['whatsapp'] ? ' - '.e($c['whatsapp']) : '' ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div id="cartItems" class="text-muted">Nenhum item adicionado.</div>
                </section>

                <section class="pdv-cart-section">
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Desconto</label><input id="desconto" class="form-control" value="0" oninput="renderCart()"></div>
                        <div class="col-6"><label class="form-label">Acréscimo</label><input id="acrescimo" class="form-control" value="0" oninput="renderCart()"></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between gap-2"><span>Subtotal</span><strong id="subtotal">R$ 0,00</strong></div>
                    <div class="d-flex justify-content-between gap-2 fs-5 mt-2"><span>Total</span><strong id="total">R$ 0,00</strong></div>
                </section>

                <section class="pdv-cart-section">
                    <div class="row g-2 align-items-end">
                        <div class="col-sm-6"><label class="form-label">Forma</label><select id="formaPagamento" class="form-select"><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="debito">Débito</option><option value="credito">Crédito</option><option value="prazo">A prazo</option><option value="outro">Outro</option></select></div>
                        <div class="col-sm-6"><label class="form-label">Valor</label><input id="valorPagamento" class="form-control" value="0"></div>
                        <div class="col-12"><button class="btn btn-outline-primary w-100" type="button" onclick="addPagamento()">Adicionar pagamento</button></div>
                    </div>
                    <div id="pagamentosBox" class="mt-3 small text-muted">Nenhum pagamento adicionado.</div>
                    <div class="mt-3"><label class="form-label">Observações</label><textarea id="observacoes" class="form-control" rows="2"></textarea></div>
                    <button class="btn btn-primary w-100 mt-3" onclick="salvarVenda()" <?= caixa_aberto() ? '' : 'disabled' ?>>Finalizar venda</button>
                </section>
            </div>
        </div>
    </div>

    <div class="card-soft pdv-products-card">
        <div class="card-header">Produtos disponíveis</div>
        <div class="card-body">
            <div id="produtosGrid" class="product-grid"></div>
        </div>
    </div>
</div>
<script>
const csrfToken = document.querySelector('input[name="csrf_token"]').value;
let produtos = <?= json_encode($produtos, JSON_UNESCAPED_UNICODE) ?>;
let cart = [];
let pagamentos = [];

function renderProdutos(lista = produtos) {
    const grid = document.getElementById('produtosGrid');
    grid.innerHTML = lista.map(p => `
        <div class="product-card" onclick='addCart(${JSON.stringify(p)})'>
            <h6>${escapeHtml(p.nome)}</h6>
            <small>${escapeHtml(p.categoria || p.tipo)} · Estoque: ${p.tipo === 'servico' ? '-' : p.estoque}</small>
            <div class="fw-bold mt-2">${brMoney(p.preco)}</div>
        </div>`).join('') || '<p class="text-muted">Nenhum produto encontrado.</p>';
}
function escapeHtml(str) { return String(str || '').replace(/[&<>'"]/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[s])); }
async function buscarProdutos() {
    const q = document.getElementById('pdvBusca').value;
    const res = await fetch('api/produtos_buscar.php?q=' + encodeURIComponent(q));
    const data = await res.json();
    if (data.ok) renderProdutos(data.produtos);
}
function addCart(p) {
    const found = cart.find(i => i.produto_id == p.id);
    if (found) found.quantidade++;
    else cart.push({produto_id:p.id, nome:p.nome, quantidade:1, preco:Number(p.preco), estoque:Number(p.estoque), tipo:p.tipo, imei_serial:p.imei_serial || ''});
    renderCart();
}
function changeQtd(id, delta) {
    const item = cart.find(i => i.produto_id == id);
    if (!item) return;
    item.quantidade += delta;
    if (item.quantidade <= 0) cart = cart.filter(i => i.produto_id != id);
    renderCart();
}
function renderCart() {
    const box = document.getElementById('cartItems');
    if (!cart.length) box.innerHTML = '<span class="text-muted">Nenhum item adicionado.</span>';
    else box.innerHTML = cart.map(i => `<div class="cart-item"><div class="d-flex justify-content-between gap-2"><strong>${escapeHtml(i.nome)}</strong><button class="btn btn-sm btn-outline-danger" onclick="changeQtd(${i.produto_id}, -999)">x</button></div><div class="d-flex justify-content-between align-items-center"><span class="qty-control"><button onclick="changeQtd(${i.produto_id}, -1)">-</button>${i.quantidade}<button onclick="changeQtd(${i.produto_id}, 1)">+</button></span><strong>${brMoney(i.preco * i.quantidade)}</strong></div></div>`).join('');
    const subtotal = cart.reduce((s,i)=>s+i.preco*i.quantidade,0);
    const total = Math.max(0, subtotal - onlyNumber(document.getElementById('desconto').value) + onlyNumber(document.getElementById('acrescimo').value));
    document.getElementById('subtotal').textContent = brMoney(subtotal);
    document.getElementById('total').textContent = brMoney(total);
    document.getElementById('valorPagamento').value = total.toFixed(2);
}
function addPagamento() {
    const forma = document.getElementById('formaPagamento').value;
    const valor = onlyNumber(document.getElementById('valorPagamento').value);
    if (valor <= 0) return alert('Informe um valor maior que zero.');
    pagamentos.push({forma, valor});
    renderPagamentos();
}
function renderPagamentos() {
    const box = document.getElementById('pagamentosBox');
    box.innerHTML = pagamentos.length ? pagamentos.map((p,idx)=>`<div class="d-flex justify-content-between border-bottom py-1"><span>${p.forma}</span><strong>${brMoney(p.valor)}</strong><button class="btn btn-sm btn-link text-danger" onclick="pagamentos.splice(${idx},1);renderPagamentos()">remover</button></div>`).join('') : 'Nenhum pagamento adicionado.';
}
async function salvarVenda() {
    if (!cart.length) return alert('Adicione itens ao carrinho.');
    if (!pagamentos.length) addPagamento();
    const payload = {
        cliente_id: document.getElementById('clienteId').value,
        items: cart,
        pagamentos,
        desconto: onlyNumber(document.getElementById('desconto').value),
        acrescimo: onlyNumber(document.getElementById('acrescimo').value),
        observacoes: document.getElementById('observacoes').value
    };
    const res = await fetch('api/salvar_venda.php', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-Token':csrfToken}, body:JSON.stringify(payload)});
    const data = await res.json();
    if (!data.ok) return alert(data.message || 'Erro ao salvar venda.');
    location.href = data.redirect;
}
renderProdutos(); renderCart();
</script>
<?php render_footer(); ?>
