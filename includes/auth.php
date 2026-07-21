<?php
/** Oturum & yetki yardımcıları */

function current_user(): ?array {
    global $pdo;
    if (empty($_SESSION['user_id'])) return null;
    static $cache = null;
    if ($cache !== null) return $cache;
    $stmt = $pdo->prepare('SELECT id, fullname, username, email, role, created_at, last_login FROM users WHERE id = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $cache = $stmt->fetch() ?: null;
    return $cache;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function is_admin(): bool {
    $u = current_user();
    return $u && $u['role'] === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        flash_set('warning', 'Bu sayfa için giriş yapmanız gerekiyor.');
        redirect('login.php');
    }
}

function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        flash_set('danger', 'Bu alana erişim yetkiniz yok.');
        redirect('index.php');
    }
}

function login_user(int $userId): void {
    global $pdo;
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$userId]);
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
