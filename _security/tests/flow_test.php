<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Integration test of the full admin flow against a running server.
// Writes a temporary admin.config.php and always removes it.
// Run: php _security/tests/flow_test.php [base-url]
$base = $argv[1] ?? 'http://127.0.0.1:8080';
$cfgPath = dirname(__DIR__) . '/admin.config.php';
if (file_exists($cfgPath)) { fwrite(STDERR, "refusing to overwrite existing admin.config.php\n"); exit(2); }
file_put_contents($cfgPath, "<?php return ['user' => 'tester', 'pass_hash' => " . var_export(password_hash('testpass', PASSWORD_DEFAULT), true) . "];");
register_shutdown_function(fn() => @unlink($cfgPath));

$failures = 0;
function check(string $name, bool $ok, string $detail = ''): void {
    global $failures;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . ($ok || $detail === '' ? '' : "  -> $detail") . PHP_EOL;
    if (!$ok) $failures++;
}
function req(string $method, string $url, array $post = [], string $cookie = ''): array {
    $h = "Content-Type: application/x-www-form-urlencoded\r\n" . ($cookie ? "Cookie: $cookie\r\n" : '');
    $ctx = stream_context_create(['http' => ['method' => $method, 'header' => $h, 'content' => http_build_query($post), 'ignore_errors' => true, 'follow_location' => 0]]);
    $body = (string)@file_get_contents($url, false, $ctx);
    $status = 0; $set = '';
    foreach ($http_response_header ?? [] as $line) {
        if (preg_match('#^HTTP/\S+ (\d{3})#', $line, $m)) $status = (int)$m[1];
        if (stripos($line, 'Set-Cookie:') === 0) $set = trim(explode(';', substr($line, 11))[0]);
    }
    return [$status, $body, $set];
}
function token(string $body): string {
    return preg_match('#name="csrf_token" value="([0-9a-f]{64})"#', $body, $m) ? $m[1] : '';
}

$url = "$base/web101/delete.php";

[$s, $body, $cookie] = req('GET', $url);
check('anonymous sees login form (401)', $s === 401 && str_contains($body, 'Admin sign-in'), "status $s");
$tok = token($body);
check('login form has csrf token', $tok !== '');

[$s] = req('POST', $url, ['guard_login' => 1, 'guard_user' => 'tester', 'guard_pass' => 'wrong', 'csrf_token' => $tok], $cookie);
check('wrong password stays on login (401)', $s === 401, "status $s");

[$s] = req('POST', $url, ['guard_login' => 1, 'guard_user' => 'tester', 'guard_pass' => 'testpass', 'csrf_token' => 'bad'], $cookie);
check('login without valid csrf refused (401)', $s === 401, "status $s");

[$s, , $newCookie] = req('POST', $url, ['guard_login' => 1, 'guard_user' => 'tester', 'guard_pass' => 'testpass', 'csrf_token' => $tok], $cookie);
check('correct login redirects (302)', $s === 302, "status $s");
check('session id regenerated on login', $newCookie !== '' && $newCookie !== $cookie);
$admin = $newCookie ?: $cookie;

[$s] = req('GET', $url, [], $admin);
check('admin GET on delete gets 405', $s === 405, "status $s");

[$s] = req('POST', $url, ['id' => 1], $admin);
check('admin POST without token refused (403)', $s === 403, "status $s");

// Pages that render forms need the DB first, and the test container has none,
// so read the session's token straight from the session file (same container).
$sid = explode('=', $admin, 2)[1] ?? '';
$sessFile = rtrim(session_save_path() ?: sys_get_temp_dir(), '/') . "/sess_$sid";
$raw = is_file($sessFile) ? file_get_contents($sessFile) : '';
$tok = preg_match('#guard_csrf\|s:64:"([0-9a-f]{64})"#', $raw, $m) ? $m[1] : '';
check('session holds a csrf token', $tok !== '', $sessFile);

[$s, $body] = req('POST', $url, ['id' => 1, 'csrf_token' => $tok], $admin);
// No database in the test container, so passing the guard ends in a DB error (500), not 401/403/405.
check('admin POST with token passes the guard', !in_array($s, [401, 403, 405], true), "status $s");

// Mixed page: anonymous GET is not blocked by the guard.
[$s] = req('GET', "$base/htdocs/practicephp/myweb/index.php");
check('mixed page anonymous GET not refused', !in_array($s, [401, 403, 405], true), "status $s");

echo $failures === 0 ? "ALL PASS\n" : "$failures FAILED\n";
exit($failures === 0 ? 0 : 1);
