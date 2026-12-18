<?php
require_once __DIR__ . '/helpers.php';

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged(): bool
{
    return current_user() !== null;
}

function login(string $email, string $senha): bool
{
    $stmt = db()->prepare('SELECT * FROM usuarios WHERE email = ? AND ativo = 1 LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($senha, $user['senha_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'nome' => $user['nome'],
        'email' => $user['email'],
        'nivel' => $user['nivel'],
    ];
    audit_log('login', (int)$user['id']);
    return true;
}

function logout(): void
{
    audit_log('logout', $_SESSION['user']['id'] ?? null);
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function require_login(): void
{
    if (!is_logged()) {
        redirect('login.php');
    }
}

function can(array $roles): bool
{
    $user = current_user();
    if (!$user) return false;
    return in_array($user['nivel'], $roles, true) || $user['nivel'] === 'admin';
}

function require_role(array $roles): void
{
    require_login();
    if (!can($roles)) {
        http_response_code(403);
        include __DIR__ . '/../public/acesso_negado.php';
        exit;
    }
}
