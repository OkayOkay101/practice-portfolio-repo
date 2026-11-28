<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Missing-work fixes from STATE.md:
//  - updatedata.php double-escaped values (mysqli_real_escape_string + bind_param)
//  - product-form.php accepted any file by extension only (no getimagesize check)
// Run: php _security/tests/missing_work_test.php
$root = dirname(__DIR__, 2);
$failures = 0;
function check(string $name, bool $ok, string $detail = ''): void {
    global $failures;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . ($ok || $detail === '' ? '' : "  -> $detail") . PHP_EOL;
    if (!$ok) $failures++;
}

// --- updatedata.php: no manual escaping before a prepared statement ---
$upd = file_get_contents("$root/htdocs/Project101/phpwebsite/updatedata.php");
check('updatedata has no mysqli_real_escape_string (avoids \' double-escape)', !str_contains($upd, 'mysqli_real_escape_string'));
check('updatedata still uses bind_param prepared statement', str_contains($upd, 'bind_param("sssssssi"'));
check('updatedata keeps guard + CSRF', str_contains($upd, 'guard_require_post()'));

// --- product-form.php: image content must be verified, not just the extension ---
$pf = file_get_contents("$root/htdocs/Project102/php.shoppingweb/product-form.php");
check('product-form verifies image with getimagesize()', str_contains($pf, 'getimagesize('));
check('product-form checks uploaded file is a real upload', str_contains($pf, 'is_uploaded_file('));
check('product-form checks upload error code', str_contains($pf, "['error']"));
check('product-form keeps guard + extension whitelist', str_contains($pf, 'guard_require_admin()') && str_contains($pf, "'webp'"));

echo $failures === 0 ? "ALL PASS\n" : "$failures FAILED\n";
exit($failures === 0 ? 0 : 1);
