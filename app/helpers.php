<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function app_url(string $path = ''): string
{
    $base = rtrim((string)APP_URL, '/');
    if ($base === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
        $base = $scheme . '://' . $host . ($dir === '/' ? '' : $dir);
    }
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Token de segurança inválido. Atualize a página e tente novamente.');
    }
}

function settings(string $key, string $default = ''): string
{
    try {
        $stmt = db()->prepare('SELECT valor FROM configuracoes WHERE chave = ? LIMIT 1');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? (string)$row['valor'] : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

function save_setting(string $key, string $value): void
{
    $stmt = db()->prepare('INSERT INTO configuracoes (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)');
    $stmt->execute([$key, $value]);
}

function audit_log(string $acao, ?int $alvoId = null, string $detalhes = ''): void
{
    try {
        $userId = $_SESSION['user']['id'] ?? null;
        $stmt = db()->prepare('INSERT INTO logs (usuario_id, acao, alvo_id, detalhes, ip, user_agent) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $userId,
            $acao,
            $alvoId,
            $detalhes,
            $_SERVER['REMOTE_ADDR'] ?? '',
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    } catch (Throwable $e) {
        // log não deve derrubar o sistema
    }
}

function caixa_aberto(): ?array
{
    $stmt = db()->query("SELECT * FROM caixas WHERE status = 'aberto' ORDER BY id DESC LIMIT 1");
    $row = $stmt->fetch();
    return $row ?: null;
}

function caixa_aberto_id(): ?int
{
    $cx = caixa_aberto();
    return $cx ? (int)$cx['id'] : null;
}

function registrar_movimento_caixa(string $tipo, string $origem, float $valor, string $forma, string $descricao = '', ?int $referenciaId = null): void
{
    $caixaId = caixa_aberto_id();
    if (!$caixaId) {
        return;
    }
    $stmt = db()->prepare('INSERT INTO caixa_movimentos (caixa_id, usuario_id, tipo, origem, referencia_id, forma_pagamento, descricao, valor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $caixaId,
        $_SESSION['user']['id'] ?? null,
        $tipo,
        $origem,
        $referenciaId,
        $forma,
        $descricao,
        $valor,
    ]);
}

function status_badge(string $status): string
{
    $map = [
        'aberta' => 'warning', 'paga' => 'success', 'parcial' => 'info', 'cancelada' => 'danger',
        'recebido' => 'secondary', 'em_analise' => 'primary', 'aguardando_aprovacao' => 'warning',
        'aprovado' => 'info', 'aguardando_peca' => 'dark', 'em_conserto' => 'primary',
        'pronto' => 'success', 'entregue' => 'success', 'recusado' => 'danger', 'sem_conserto' => 'danger',
    ];
    return $map[$status] ?? 'secondary';
}

function label_status_os(string $status): string
{
    $map = [
        'recebido' => 'Recebido',
        'em_analise' => 'Em análise',
        'aguardando_aprovacao' => 'Aguardando aprovação',
        'aprovado' => 'Aprovado',
        'aguardando_peca' => 'Aguardando peça',
        'em_conserto' => 'Em conserto',
        'pronto' => 'Pronto',
        'entregue' => 'Entregue',
        'recusado' => 'Recusado',
        'cancelado' => 'Cancelado',
        'sem_conserto' => 'Sem conserto',
    ];
    return $map[$status] ?? ucfirst(str_replace('_', ' ', $status));
}
