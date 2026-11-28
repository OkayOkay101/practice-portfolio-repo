<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Run: php _security/tests/guard_test.php   (exit code 0 = all pass)
require __DIR__ . '/../guard.php';

$failures = 0;
function check(string $name, bool $ok): void {
    global $failures;
    echo ($ok ? "PASS " : "FAIL ") . $name . PHP_EOL;
    if (!$ok) $failures++;
}

$cfg = ['user' => 'admin', 'pass_hash' => password_hash('s3cret!', PASSWORD_DEFAULT)];

// --- credentials ---
check('accepts correct user and password', guard_check_credentials($cfg, 'admin', 's3cret!'));
check('rejects wrong password', !guard_check_credentials($cfg, 'admin', 'nope'));
check('rejects wrong user', !guard_check_credentials($cfg, 'root', 's3cret!'));
check('rejects when config missing', !guard_check_credentials(null, 'admin', 's3cret!'));
check('rejects when config has empty hash', !guard_check_credentials(['user' => 'admin', 'pass_hash' => ''], 'admin', ''));

// --- config loading ---
$tmp = sys_get_temp_dir() . '/guard_cfg_' . uniqid() . '.php';
file_put_contents($tmp, "<?php return ['user' => 'a', 'pass_hash' => 'h'];");
check('loads config array from file', guard_load_config($tmp) === ['user' => 'a', 'pass_hash' => 'h']);
unlink($tmp);
check('returns null for missing config file', guard_load_config($tmp) === null);
file_put_contents($tmp, "<?php return 'not an array';");
check('returns null for non-array config', guard_load_config($tmp) === null);
unlink($tmp);

// --- CSRF ---
$tok = guard_new_token();
check('token is 64 hex chars', (bool)preg_match('/^[0-9a-f]{64}$/', $tok));
check('two tokens differ', $tok !== guard_new_token());
check('csrf accepts matching token', guard_verify_csrf($tok, $tok));
check('csrf rejects different token', !guard_verify_csrf($tok, guard_new_token()));
check('csrf rejects missing submitted token', !guard_verify_csrf($tok, null));
check('csrf rejects when session has no token', !guard_verify_csrf(null, $tok));
check('csrf rejects empty strings', !guard_verify_csrf('', ''));

// --- Project101 role rules ---
check('p101 admin may manage', p101_can_manage(['emp_level' => 'a', 'emp_id' => 1]));
check('p101 user may not manage', !p101_can_manage(['emp_level' => 'u', 'emp_id' => 2]));
check('p101 anonymous may not manage', !p101_can_manage([]));
check('p101 admin may edit anyone', p101_can_edit(['emp_level' => 'a', 'emp_id' => 1], 9));
check('p101 user may edit self', p101_can_edit(['emp_level' => 'u', 'emp_id' => 2], 2));
check('p101 user may not edit others', !p101_can_edit(['emp_level' => 'u', 'emp_id' => 2], 3));
check('p101 anonymous may not edit', !p101_can_edit([], 0));
check('p101 new employee level forced to u for bad input', p101_safe_level('superadmin') === 'u');
check('p101 new employee level keeps a', p101_safe_level('a') === 'a');

echo $failures === 0 ? "ALL PASS\n" : "$failures FAILED\n";
exit($failures === 0 ? 0 : 1);
