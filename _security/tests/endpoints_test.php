<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Integration test: every write endpoint must refuse anonymous requests
// before it touches the database.
// Needs a server: php -S 127.0.0.1:8080 -t <repo root>
// Run: php _security/tests/endpoints_test.php [base-url]

$base = $argv[1] ?? 'http://127.0.0.1:8080';
$failures = 0;

function req(string $method, string $url, array $post = [], string $cookie = ''): array
{
    $headers = "Content-Type: application/x-www-form-urlencoded\r\n";
    if ($cookie !== '') {
        $headers .= "Cookie: $cookie\r\n";
    }
    $ctx = stream_context_create(['http' => [
        'method' => $method,
        'header' => $headers,
        'content' => http_build_query($post),
        'ignore_errors' => true,
        'follow_location' => 0,
    ]]);
    $body = @file_get_contents($url, false, $ctx);
    $status = 0;
    $setCookie = '';
    foreach ($http_response_header ?? [] as $h) {
        if (preg_match('#^HTTP/\S+ (\d{3})#', $h, $m)) $status = (int)$m[1];
        if (stripos($h, 'Set-Cookie:') === 0) $setCookie = trim(explode(';', substr($h, 11))[0]);
    }
    return [$status, (string)$body, $setCookie];
}

function check(string $name, bool $ok, string $detail = ''): void
{
    global $failures;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . ($ok || $detail === '' ? '' : "  -> $detail") . PHP_EOL;
    if (!$ok) $failures++;
}

function path(string $p): string
{
    return implode('/', array_map('rawurlencode', explode('/', $p)));
}

// Pages that only write: anonymous GET and POST must both be refused.
$writeOnly = [
    'Cat-main/Cat-main/add.php', 'Cat-main/Cat-main/delete.php', 'Cat-main/Cat-main/edit.php', 'Cat-main/Cat-main/toggle_visibility.php',
    'htdocs/Cat-main - old/add.php', 'htdocs/Cat-main - old/delete.php', 'htdocs/Cat-main - old/edit.php', 'htdocs/Cat-main - old/toggle_visibility.php',
    'htdocs/Cat-main/php.catweb/add.php', 'htdocs/Cat-main/php.catweb/delete.php', 'htdocs/Cat-main/php.catweb/edit.php', 'htdocs/Cat-main/php.catweb/toggle_visibility.php',
    'web101/add.php', 'web101/delete.php', 'web101/edit.php', 'web101/toggle_visibility.php',
    'htdocs/php.shoppingweb/admin.php', 'htdocs/php.shoppingweb/edit_product.php',
    'htdocs/php.shoppingwebnew/admin.php', 'htdocs/php.shoppingwebnew/edit_product.php',
    'htdocs/shopping_cart/admin.php', 'htdocs/shopping_cart/edit_product.php',
    'htdocs/Project102/php.shoppingweb/product-form.php',
    'htdocs/cat/cat_management.php',
    'htdocs/flutter_application_1/lib/save_location.php',
    'htdocs/practicehtml/whatever5/change.php', 'htdocs/practicehtml/whatever5/changeall.php',
    'htdocs/practicehtml/whatever5/edit.php', 'htdocs/practicehtml/whatever5/save.php',
    'htdocs/practicephp/myweb/delete.php', 'htdocs/practicephp/myweb/edit.php',
    'htdocs/practicephp/myweb3/chaininsert.php', 'htdocs/practicephp/myweb3/insert.php',
    'htdocs/practicephp/myweb3/prepared.php', 'htdocs/practicephp/myweb3/index.php',
    'htdocs/Project101/phpwebsite/deletedata.php', 'htdocs/Project101/phpwebsite/insertdata.php',
    'htdocs/Project101/phpwebsite/updatedata.php', 'htdocs/Project101/phpwebsite/editformdata.php',
    'htdocs/Project101/phpwebsite/insertform.php',
];
// Pages that list data and also write on POST: anonymous POST must be refused.
$mixed = [
    'htdocs/practicehtml/whatever5/mainpage.php',
    'htdocs/practicephp/myweb/index.php',
    'htdocs/practicephp/index1.php',
];

$refused = [401, 403, 405];
$post = ['id' => '1', 'emp_id' => '1', 'action' => 'delete', 'name' => 'x', 'emp_level' => 'a', 'submit' => '1', 'add' => '1'];

foreach ($writeOnly as $p) {
    [$s] = req('GET', "$base/" . path($p));
    check("anon GET refused: $p", in_array($s, $refused, true), "status $s");
    [$s] = req('POST', "$base/" . path($p), $post);
    check("anon POST refused: $p", in_array($s, $refused, true), "status $s");
}
foreach ($mixed as $p) {
    [$s] = req('POST', "$base/" . path($p), $post);
    check("anon POST refused: $p", in_array($s, $refused, true), "status $s");
}

echo $failures === 0 ? "ALL PASS\n" : "$failures FAILED\n";
exit($failures === 0 ? 0 : 1);
