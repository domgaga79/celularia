<?php
require_once __DIR__ . '/../../app/auth.php';
require_role(['admin','atendente','caixa']);
header('Content-Type: application/json; charset=utf-8');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) throw new RuntimeException('JSON inválido.');
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) throw new RuntimeException('Token de segurança inválido.');

    $items = $input['items'] ?? [];
    $pagamentos = $input['pagamentos'] ?? [];
    $clienteId = !empty($input['cliente_id']) ? (int)$input['cliente_id'] : null;
    $desconto = (float)($input['desconto'] ?? 0);
    $acrescimo = (float)($input['acrescimo'] ?? 0);
    $observacoes = trim($input['observacoes'] ?? '');

    if (!$items) throw new RuntimeException('Adicione pelo menos um item.');
    if (!$pagamentos) throw new RuntimeException('Informe pelo menos uma forma de pagamento.');
    $caixaId = caixa_aberto_id();
    if (!$caixaId) throw new RuntimeException('Abra o caixa antes de registrar vendas.');

    $pdo = db();
    $pdo->beginTransaction();

    $subtotal = 0;
    $normalizedItems = [];
    foreach ($items as $item) {
        $produtoId = (int)($item['produto_id'] ?? 0);
        $qtd = max(1, (int)($item['quantidade'] ?? 1));
        $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id=? AND ativo=1 FOR UPDATE');
        $stmt->execute([$produtoId]);
        $p = $stmt->fetch();
        if (!$p) throw new RuntimeException('Produto não encontrado.');
        if ($p['tipo'] !== 'servico' && (int)$p['estoque'] < $qtd) {
            throw new RuntimeException('Estoque insuficiente para: ' . $p['nome']);
        }
        $preco = (float)($item['preco'] ?? $p['preco']);
        $total = $preco * $qtd;
        $subtotal += $total;
        $normalizedItems[] = [$p, $qtd, $preco, $total, trim($item['imei_serial'] ?? '')];
    }

    $total = max(0, $subtotal - $desconto + $acrescimo);
    $pagoSemPrazo = 0;
    $temPrazo = false;
    foreach ($pagamentos as $pag) {
        $forma = $pag['forma'] ?? 'dinheiro';
        $valor = (float)($pag['valor'] ?? 0);
        if ($valor <= 0) continue;
        if ($forma === 'prazo') $temPrazo = true; else $pagoSemPrazo += $valor;
    }
    $status = $temPrazo ? 'prazo' : (($pagoSemPrazo + 0.001) >= $total ? 'paga' : 'parcial');

    $stmt = $pdo->prepare('INSERT INTO vendas (cliente_id, usuario_id, caixa_id, subtotal, desconto, acrescimo, total, status, observacoes) VALUES (?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$clienteId, $_SESSION['user']['id'], $caixaId, $subtotal, $desconto, $acrescimo, $total, $status, $observacoes]);
    $vendaId = (int)$pdo->lastInsertId();

    foreach ($normalizedItems as [$p, $qtd, $preco, $itemTotal, $imei]) {
        $stmt = $pdo->prepare('INSERT INTO venda_itens (venda_id, produto_id, nome_snapshot, quantidade, custo_snapshot, preco, total, imei_serial) VALUES (?,?,?,?,?,?,?,?)');
        $stmt->execute([$vendaId, $p['id'], $p['nome'], $qtd, $p['custo'], $preco, $itemTotal, $imei ?: $p['imei_serial']]);
        if ($p['tipo'] !== 'servico') {
            $pdo->prepare('UPDATE produtos SET estoque = estoque - ? WHERE id = ?')->execute([$qtd, $p['id']]);
        }
    }

    foreach ($pagamentos as $pag) {
        $forma = $pag['forma'] ?? 'dinheiro';
        $valor = (float)($pag['valor'] ?? 0);
        if ($valor <= 0) continue;
        $stmt = $pdo->prepare('INSERT INTO venda_pagamentos (venda_id, forma, valor, observacoes) VALUES (?,?,?,?)');
        $stmt->execute([$vendaId, $forma, $valor, trim($pag['observacoes'] ?? '')]);
        if ($forma !== 'prazo') {
            $stmt = $pdo->prepare('INSERT INTO caixa_movimentos (caixa_id, usuario_id, tipo, origem, referencia_id, forma_pagamento, descricao, valor) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$caixaId, $_SESSION['user']['id'], 'entrada', 'venda', $vendaId, $forma, 'Venda #' . $vendaId, $valor]);
        }
    }

    audit_log('venda_criada', $vendaId, 'Total: ' . $total);
    $pdo->commit();
    echo json_encode(['ok'=>true,'id'=>$vendaId,'redirect'=>'venda_ver.php?id='.$vendaId], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    http_response_code(400);
    echo json_encode(['ok'=>false,'message'=>$e->getMessage()], JSON_UNESCAPED_UNICODE);
}
