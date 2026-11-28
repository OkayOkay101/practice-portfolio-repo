<?php
/**
 * Shared security guard for the practice apps.
 *
 * - guard_require_admin(): write pages call this first. Shows a small login
 *   form until the admin signs in. With no admin.config.php, all writes are
 *   blocked (fail closed).
 * - guard_require_post(): the request must be POST with a valid CSRF token.
 * - guard_csrf_field(): hidden <input> to put inside every POST form.
 * - p101_*: role rules for Project101, which has its own employee login.
 *
 * Config: copy admin.config.example.php to admin.config.php (kept out of git
 * and blocked by .htaccess) and put a password_hash() in it.
 */

const GUARD_CONFIG_FILE = __DIR__ . '/admin.config.php';

// ---------- pure helpers (unit tested) ----------

function guard_load_config(string $path): ?array
{
    if (!is_file($path)) {
        return null;
    }
    $cfg = include $path;
    return is_array($cfg) ? $cfg : null;
}

function guard_check_credentials(?array $cfg, string $user, string $pass): bool
{
    if ($cfg === null || empty($cfg['user']) || empty($cfg['pass_hash'])) {
        return false;
    }
    $userOk = hash_equals((string)$cfg['user'], $user);
    $passOk = password_verify($pass, (string)$cfg['pass_hash']);
    return $userOk && $passOk;
}

function guard_new_token(): string
{
    return bin2hex(random_bytes(32));
}

function guard_verify_csrf(?string $sessionToken, ?string $submitted): bool
{
    if ($sessionToken === null || $sessionToken === '' || $submitted === null || $submitted === '') {
        return false;
    }
    return hash_equals($sessionToken, $submitted);
}

function p101_can_manage(array $session): bool
{
    return ($session['emp_level'] ?? '') === 'a';
}

function p101_can_edit(array $session, int $empId): bool
{
    if (p101_can_manage($session)) {
        return true;
    }
    return isset($session['emp_id']) && (int)$session['emp_id'] === $empId && $empId > 0;
}

function p101_safe_level(string $level): string
{
    return $level === 'a' ? 'a' : 'u';
}

// Project101 passwords: old rows hold unsalted MD5 (32 hex). New hashes need
// emp_pass VARCHAR(255) (see migrate_emp_pass.sql). Until that ALTER runs,
// keep writing MD5 so a cut-off hash never locks anyone out.
const P101_MODERN_MIN_LEN = 255;

function p101_is_legacy(string $stored): bool
{
    return (bool)preg_match('/^[0-9a-f]{32}$/i', $stored);
}

function p101_verify_password(string $plain, string $stored): bool
{
    if (p101_is_legacy($stored)) {
        return hash_equals(strtolower($stored), md5($plain));
    }
    if (str_starts_with($stored, '$')) {
        return password_verify($plain, $stored);
    }
    return false;
}

function p101_hash_for_storage(string $plain, int $columnLen): string
{
    return $columnLen >= P101_MODERN_MIN_LEN ? password_hash($plain, PASSWORD_DEFAULT) : md5($plain);
}

function p101_should_upgrade(string $stored, int $columnLen): bool
{
    return $columnLen >= P101_MODERN_MIN_LEN
        && (p101_is_legacy($stored) || password_needs_rehash($stored, PASSWORD_DEFAULT));
}

/** Length of employee.emp_pass in the current database (0 if unknown). */
function p101_pass_column_len(mysqli $con): int
{
    $sql = "SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'employee' AND COLUMN_NAME = 'emp_pass'";
    $res = mysqli_query($con, $sql);
    $row = $res ? mysqli_fetch_row($res) : null;
    return $row ? (int)$row[0] : 0;
}

// ---------- request handling ----------

function guard_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['guard_csrf'])) {
        $_SESSION['guard_csrf'] = guard_new_token();
    }
}

function guard_h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function guard_csrf_field(): string
{
    guard_session();
    return '<input type="hidden" name="csrf_token" value="' . guard_h($_SESSION['guard_csrf']) . '">';
}

function guard_deny(int $code, string $message): void
{
    http_response_code($code);
    echo '<!doctype html><meta charset="utf-8"><p>' . guard_h($message) . '</p>';
    exit;
}

function guard_require_post(): void
{
    guard_session();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        guard_deny(405, 'This action needs a POST request.');
    }
    if (!guard_verify_csrf($_SESSION['guard_csrf'] ?? null, $_POST['csrf_token'] ?? null)) {
        guard_deny(403, 'Invalid or missing CSRF token. Reload the page and try again.');
    }
}

function guard_require_admin(): void
{
    guard_session();
    if (!empty($_SESSION['guard_admin'])) {
        return;
    }
    $cfg = guard_load_config(GUARD_CONFIG_FILE);
    if ($cfg === null) {
        guard_deny(403, 'Editing is disabled on this site.');
    }

    $error = '';
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['guard_login'])) {
        $csrfOk = guard_verify_csrf($_SESSION['guard_csrf'], $_POST['csrf_token'] ?? null);
        if ($csrfOk && guard_check_credentials($cfg, (string)($_POST['guard_user'] ?? ''), (string)($_POST['guard_pass'] ?? ''))) {
            session_regenerate_id(true);
            $_SESSION['guard_admin'] = true;
            // Reload as GET so the login POST is not handled as a write.
            header('Location: ' . ($_SERVER['REQUEST_URI'] ?? './'));
            exit;
        }
        $error = 'Wrong username or password.';
    }

    http_response_code(401);
    echo '<!doctype html><meta charset="utf-8"><title>Admin sign-in</title>'
        . '<form method="post" style="max-width:320px;margin:3em auto;font-family:sans-serif">'
        . '<h2>Admin sign-in</h2>'
        . ($error !== '' ? '<p style="color:#b00">' . guard_h($error) . '</p>' : '')
        . guard_csrf_field()
        . '<input type="hidden" name="guard_login" value="1">'
        . '<p><label>User<br><input name="guard_user" autocomplete="username" required></label></p>'
        . '<p><label>Password<br><input type="password" name="guard_pass" autocomplete="current-password" required></label></p>'
        . '<button type="submit">Sign in</button></form>';
    exit;
}

/** Project101: stop unless the signed-in employee is an admin. */
function p101_require_manage(): void
{
    guard_session();
    if (!p101_can_manage($_SESSION)) {
        guard_deny(403, 'Admins only. Please sign in first.');
    }
}

/** Project101: stop unless the signed-in employee may edit this record. */
function p101_require_edit(int $empId): void
{
    guard_session();
    if (!p101_can_edit($_SESSION, $empId)) {
        guard_deny(403, 'You may only edit your own record.');
    }
}
