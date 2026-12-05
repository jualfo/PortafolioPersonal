<?php
declare(strict_types=1);

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_WINDOW_MIN = 15;

function current_user(): ?array
{
    if (empty($_SESSION['uid'])) {
        return null;
    }
    static $u = false;
    if ($u === false) {
        $u = row('SELECT id, name, email FROM users WHERE id = ?', [$_SESSION['uid']]);
    }
    return $u;
}

function require_login(): void
{
    if (!current_user()) {
        redirect(admin_url('login'));
    }
}

function login_blocked(): bool
{
    $since = date('Y-m-d H:i:s', time() - LOGIN_WINDOW_MIN * 60);
    $n = (int)val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND created_at > ?', [client_ip(), $since]);
    return $n >= LOGIN_MAX_ATTEMPTS;
}

function attempt_login(string $email, string $pass): bool
{
    $u = row('SELECT id, password_hash FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
    if ($u && password_verify($pass, $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        q('DELETE FROM login_attempts WHERE ip = ?', [client_ip()]);
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $u['id']]);
        }
        return true;
    }
    q('INSERT INTO login_attempts (ip, created_at) VALUES (?, ?)', [client_ip(), date('Y-m-d H:i:s')]);
    return false;
}

function logout(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}
