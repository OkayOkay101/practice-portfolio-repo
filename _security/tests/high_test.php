<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// High-severity fixes: stored XSS, hard-coded API keys, MD5 passwords.
// Run: php _security/tests/high_test.php
require __DIR__ . '/../guard.php';
$root = dirname(__DIR__, 2);
$failures = 0;
function check(string $name, bool $ok, string $detail = ''): void {
    global $failures;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . ($ok || $detail === '' ? '' : "  -> $detail") . PHP_EOL;
    if (!$ok) $failures++;
}

$php = []; $html = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $p = $f->getPathname();
    if (str_contains($p, DIRECTORY_SEPARATOR . '.git' . DIRECTORY_SEPARATOR) || str_contains($p, '_security')) continue;
    $rel = substr($p, strlen($root) + 1);
    if ($f->getExtension() === 'php') $php[$rel] = file_get_contents($p);
    if (in_array($f->getExtension(), ['php', 'html', 'js'], true)) $html[$rel] = file_get_contents($p);
}

// --- Stored XSS: DB row values must be escaped when printed ---
$rowVar = '\$(?:row|product|item|user|cat|data)\w*\[';
foreach ($php as $rel => $src) {
    $bad = [];
    foreach (explode("\n", $src) as $n => $line) {
        // echo $row[...] / <?= $row[...] printed directly
        if (preg_match('#(?:echo|<\?=)\s*' . $rowVar . '#', $line)) $bad[] = $n + 1;
        // "... {$row['x']} ..." interpolated into an echo string
        elseif (preg_match('#\{' . $rowVar . '#', $line)) $bad[] = $n + 1;
        // echo ... . $row[...] concatenated without escaping
        elseif (preg_match('#^\s*(?:echo|<\?=).*\.\s*' . $rowVar . '#', $line) && !preg_match('#\.\s*htmlspecialchars\(#', $line)) $bad[] = $n + 1;
    }
    if ($bad) check("escaped DB output: $rel", false, 'lines ' . implode(',', array_slice($bad, 0, 8)));
}
check('XSS scan ran over PHP files', count($php) > 100, (string)count($php));

// --- API keys: no real-looking keys in client code ---
$keyPatterns = [
    'Alpha Vantage style key' => '#apiKey\s*=\s*["\'][A-Z0-9]{16}["\']#',
    '32-hex API key' => '#apiKey\s*=\s*["\'][0-9a-f]{32}["\']#',
    'Google/Firebase API key' => '#AIza[0-9A-Za-z_-]{35}#',
];
foreach ($html as $rel => $src) {
    foreach ($keyPatterns as $label => $rx) {
        if (preg_match($rx, $src)) check("no $label: $rel", false);
    }
}
check('key scan ran over html/js/php', count($html) > 100, (string)count($html));

// --- Project101 password helpers ---
$md5 = md5('pw123');
$modern = password_hash('pw123', PASSWORD_DEFAULT);
check('verify accepts legacy md5', p101_verify_password('pw123', $md5));
check('verify accepts legacy md5 uppercase', p101_verify_password('pw123', strtoupper($md5)));
check('verify rejects wrong pw on md5', !p101_verify_password('nope', $md5));
check('verify accepts modern hash', p101_verify_password('pw123', $modern));
check('verify rejects wrong pw on modern', !p101_verify_password('nope', $modern));
check('verify rejects empty stored value', !p101_verify_password('', ''));
check('verify rejects plaintext stored value', !p101_verify_password('pw123', 'pw123'));
check('narrow column keeps md5 for storage', p101_hash_for_storage('pw123', 32) === $md5);
check('wide column stores modern hash', password_verify('pw123', p101_hash_for_storage('pw123', 255)) && p101_is_legacy(p101_hash_for_storage('pw123', 255)) === false);
check('is_legacy true for md5', p101_is_legacy($md5));
check('upgrade needed for md5 on wide column', p101_should_upgrade($md5, 255));
check('no upgrade on narrow column', !p101_should_upgrade($md5, 32));
check('no upgrade for modern hash', !p101_should_upgrade($modern, 255));

// --- Project101 code uses the helpers, not raw md5() ---
foreach (['chk.php', 'insertdata.php'] as $f) {
    $src = $php["htdocs/Project101/phpwebsite/$f"] ?? $php["htdocs\\Project101\\phpwebsite\\$f"] ?? '';
    check("$f has no raw md5()", $src !== '' && !preg_match('#\bmd5\s*\(#', $src));
}
$schema = file_get_contents("$root/htdocs/Project101/phpwebsite/mydata.sql");
check('mydata.sql emp_pass is varchar(255)', (bool)preg_match('#`emp_pass`\s+varchar\(255\)#i', $schema));
check('migration file exists', is_file("$root/htdocs/Project101/phpwebsite/migrate_emp_pass.sql"));

echo $failures === 0 ? "ALL PASS\n" : "$failures FAILED\n";
exit($failures === 0 ? 0 : 1);
