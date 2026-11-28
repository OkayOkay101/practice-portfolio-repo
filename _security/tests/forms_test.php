<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Static test: in every guarded app, each POST form carries the CSRF field,
// no link deletes data over GET, and AJAX toggles send the token.
// Run: php _security/tests/forms_test.php
$root = dirname(__DIR__, 2);
$failures = 0;
function check(string $name, bool $ok, string $detail = ''): void {
    global $failures;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . ($ok || $detail === '' ? '' : "  -> $detail") . PHP_EOL;
    if (!$ok) $failures++;
}

$files = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if ($f->getExtension() !== 'php' || str_contains($f->getPathname(), '_security')) continue;
    $src = file_get_contents($f->getPathname());
    if (str_contains($src, '_security/guard.php')) $files[substr($f->getPathname(), strlen($root) + 1)] = $src;
}
check('found guarded files', count($files) >= 40, (string)count($files));

foreach ($files as $rel => $src) {
    // Each POST <form ...> must be followed by the CSRF field before </form>.
    // Split on "<form" so a PHP close tag inside the action attribute can't hide a form.
    $n = 0;
    foreach (array_slice(preg_split('#<form\b#i', $src), 1) as $chunk) {
        $openTag = strtok($chunk, "\n");
        if (!preg_match('#method\s*=\s*[\'"\\\\]*post#i', $openTag)) continue;
        $n++;
        $inner = explode('</form>', $chunk)[0];
        check("csrf field in POST form #$n: $rel", str_contains($inner, 'guard_csrf_field()'));
    }
    // No GET links to delete endpoints.
    $bad = preg_match('#href\s*=\s*[\'"\\\\]*[^\'"]*(delete\.php|deletedata\.php|action=delete)#i', $src);
    check("no GET delete link: $rel", !$bad);
    // AJAX toggle must send the token.
    if (str_contains($src, 'toggle_visibility.php')) {
        check("toggle sends csrf_token: $rel", str_contains($src, 'csrf_token'));
    }
}

// Project101 admin escalation: emp_level must go through p101_safe_level().
$ins = file_get_contents("$root/htdocs/Project101/phpwebsite/insertdata.php");
check('insertdata sanitizes emp_level', str_contains($ins, 'p101_safe_level('));

// Delete handlers must read the id from POST, not GET.
foreach (['Cat-main/Cat-main', 'htdocs/Cat-main - old', 'htdocs/Cat-main/php.catweb', 'web101'] as $c) {
    check("delete reads POST id: $c", str_contains(file_get_contents("$root/$c/delete.php"), "\$_POST['id']"));
}
check('deletedata reads POST id', str_contains(file_get_contents("$root/htdocs/Project101/phpwebsite/deletedata.php"), "\$_POST['id']"));
check('myweb delete reads POST id', str_contains(file_get_contents("$root/htdocs/practicephp/myweb/delete.php"), "\$_POST['id']"));

echo $failures === 0 ? "ALL PASS\n" : "$failures FAILED\n";
exit($failures === 0 ? 0 : 1);
