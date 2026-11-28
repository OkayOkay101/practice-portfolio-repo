<?php
/**
 * Local Portfolio Router for PHP Built-in Server.
 * Injects a non-intrusive floating "Code & Explanation" tag/panel on practice HTML, PHP, and JS pages
 * without modifying any original files on disk.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$rel = ltrim(rawurldecode($uri), '/');
$docRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?: __DIR__, '\\/');
$fullPath = realpath($docRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel));

// Security: ensure path stays inside docRoot
if ($fullPath === false || strpos($fullPath, realpath($docRoot)) !== 0 || !is_file($fullPath)) {
    return false;
}

$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

// Do not inject into the portfolio dashboard itself or non-practice files
if ($rel === 'practice-portfolio.html' || !in_array($ext, ['html', 'htm', 'php', 'js'], true)) {
    return false;
}

// If .js is loaded as a <script> tag (not navigated directly as a document), serve raw JS
$fetchDest = $_SERVER['HTTP_SEC_FETCH_DEST'] ?? '';
$accept = $_SERVER['HTTP_ACCEPT'] ?? '';
if ($ext === 'js' && $fetchDest !== 'document' && strpos($accept, 'text/html') === false) {
    return false;
}

function __pg_mask_secrets(string $code): string {
    return preg_replace('/((?:password|passwd|pass|secret|api_?key|token|authorization)\s*[=:]\s*[\'"])([^\'"]{3,})([\'"])/i', '$1***$3', $code);
}

function __pg_analyze_code(string $code, string $ext, string $rel): array {
    $tags = [];
    $steps = [];

    $isExternal = (bool)preg_match('/^(JavaScript30|JSOTP)\//i', $rel) ||
                  (bool)preg_match('/(bootstrap-5\.3\.3-dist|\/otp-master\/|^htdocs\/(applications\.html|index\.php)$|flutter_application_1\/web\/index\.html|practicephp\/(public\/index\.html|authgoogle\/|functions\/))/i', $rel);
    $tags[] = $isExternal ? '📦 จากแหล่งอื่น/คอร์ส' : '✍️ เขียนเอง';

    if ($ext === 'php') {
        $tags[] = 'PHP';
        if (preg_match('/mysqli|PDO/i', $code)) { $tags[] = 'MySQL/DB'; $steps[] = 'เชื่อมต่อฐานข้อมูล MySQL เพื่ออ่านหรือบันทึกข้อมูล'; }
        if (preg_match('/prepare\s*\(|bind_param/i', $code)) { $tags[] = 'Prepared Statement'; $steps[] = 'ใช้ Prepared Statement ป้องกัน SQL Injection'; }
        if (preg_match('/\bSELECT\b/i', $code)) { $steps[] = 'ดึงข้อมูลจากตารางฐานข้อมูล (SELECT)'; }
        if (preg_match('/\bINSERT\s+INTO\b/i', $code)) { $steps[] = 'เพิ่มข้อมูลใหม่ลงฐานข้อมูล (INSERT)'; }
        if (preg_match('/\bUPDATE\b.*\bSET\b/is', $code)) { $steps[] = 'อัปเดตข้อมูลในฐานข้อมูล (UPDATE)'; }
        if (preg_match('/\bDELETE\s+FROM\b/i', $code)) { $steps[] = 'ลบข้อมูลออกจากฐานข้อมูล (DELETE)'; }
        if (preg_match('/session_start|\$_SESSION/', $code)) { $tags[] = 'Session'; $steps[] = 'จัดการ Session เพื่อจำสถานะผู้ใช้ข้ามหน้า'; }
        if (preg_match('/setcookie|\$_COOKIE/', $code)) { $tags[] = 'Cookie'; $steps[] = 'อ่าน/เขียน Cookie บนเบราว์เซอร์'; }
        if (preg_match('/curl_init|curl_exec/', $code)) { $tags[] = 'cURL/API'; $steps[] = 'ยิง HTTP Request ด้วย cURL ไปยัง API ภายนอก'; }
        if (preg_match('/json_encode|json_decode/', $code)) { $tags[] = 'JSON'; $steps[] = 'แปลงข้อมูลเป็น JSON เพื่อรับ-ส่งกับ Front-end หรือ API'; }
        if (preg_match('/\$_POST|\$_GET/', $code)) { $tags[] = 'Form Input'; $steps[] = 'รับค่า Input จากฟอร์ม ($_POST) หรือ URL ($_GET)'; }
        if (preg_match('/class\s+\w+/i', $code)) { $tags[] = 'OOP'; $steps[] = 'นิยาม Class/Object (OOP) เพื่อจัดโครงสร้างโค้ด'; }
        if (preg_match_all('/function\s+([a-zA-Z_]\w*)\s*\(/', $code, $m)) {
            $steps[] = 'มีฟังก์ชันที่สร้างไว้: ' . implode(', ', array_slice($m[1], 0, 5));
        }
    } else {
        $tags[] = ($ext === 'js') ? 'JavaScript' : 'HTML/JS';
        if (preg_match('/<form/i', $code)) { $tags[] = 'Form'; $steps[] = 'สร้างแบบฟอร์ม HTML (<form>) รับข้อมูลจากผู้ใช้'; }
        if (preg_match('/<table/i', $code)) { $tags[] = 'Table'; $steps[] = 'จัดแสดงข้อมูลในรูปแบบตาราง (<table>)'; }
        if (preg_match('/<canvas/i', $code)) { $tags[] = 'Canvas'; $steps[] = 'วาดกราฟิก/แอนิเมชันบน HTML5 <canvas>'; }
        if (preg_match('/<audio|<video/i', $code)) { $tags[] = 'Media'; $steps[] = 'ควบคุมการเล่นไฟล์เสียงหรือวิดีโอ'; }
        if (preg_match('/@keyframes|animation\s*:|transition\s*:/i', $code)) { $tags[] = 'CSS Animation'; $steps[] = 'ตกแต่งการเคลื่อนไหวด้วย CSS Animation / Transition'; }
        if (preg_match('/display\s*:\s*(flex|grid)/i', $code)) { $tags[] = 'Flex/Grid'; $steps[] = 'จัดวางเลย์เอาต์หน้าเว็บด้วย CSS Flexbox / Grid'; }
        if (preg_match('/document\.(getElementById|querySelector|createElement)/', $code)) { $tags[] = 'DOM'; $steps[] = 'เข้าถึงและแก้ไขโครงสร้างหน้าเว็บ (DOM Manipulation)'; }
        if (preg_match('/addEventListener|onclick=/i', $code)) { $tags[] = 'Events'; $steps[] = 'ดักจับเหตุการณ์จากผู้ใช้ (คลิก, พิมพ์, โหลดหน้า)'; }
        if (preg_match('/fetch\s*\(/', $code)) { $tags[] = 'Fetch API'; $steps[] = 'ดึงข้อมูลจาก API ภายนอกแบบ Asynchronous ด้วย fetch()'; }
        if (preg_match('/localStorage|sessionStorage/', $code)) { $tags[] = 'Storage'; $steps[] = 'บันทึกข้อมูลฝั่งเบราว์เซอร์ด้วย localStorage / sessionStorage'; }
        if (preg_match('/for\s*\(|while\s*\(|\.forEach\(|\.map\(/', $code)) { $tags[] = 'Loop/Array'; $steps[] = 'วนลูปประมวลผลข้อมูลหรือ Array'; }
        if (preg_match_all('/function\s+([a-zA-Z_]\w*)\s*\(/', $code, $m)) {
            $steps[] = 'มีฟังก์ชัน JS: ' . implode(', ', array_slice($m[1], 0, 5));
        }
    }

    if (empty($steps)) {
        $steps[] = 'โค้ดตัวอย่าง/โครงสร้างพื้นฐานสำหรับการฝึกเขียน ' . strtoupper($ext);
    }

    return ['tags' => array_values(array_unique($tags)), 'steps' => $steps];
}

function __pg_build_widget(string $rel, string $rawCode, string $ext): string {
    $info = __pg_analyze_code($rawCode, $ext, $rel);
    $masked = __pg_mask_secrets($rawCode);
    $lineCount = substr_count($rawCode, "\n") + 1;

    $tagsHtml = '';
    foreach ($info['tags'] as $t) {
        $tagsHtml .= '<span class="__pg_tag">' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</span>';
    }
    $stepsHtml = '';
    foreach ($info['steps'] as $s) {
        $stepsHtml .= '<li>' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . '</li>';
    }
    $safeCode = htmlspecialchars($masked, ENT_QUOTES, 'UTF-8');
    $safeRel = htmlspecialchars($rel, ENT_QUOTES, 'UTF-8');

    return <<<HTML
<!-- __PG_EXTERNAL_INFO_WIDGET__ -->
<style>
  #__pg_pill {
    position: fixed; right: 16px; bottom: 16px; z-index: 2147483647;
    background: #0f172a; color: #38bdf8; border: 1px solid #38bdf8;
    border-radius: 999px; padding: 10px 16px; font: 600 13px/1.2 system-ui, sans-serif;
    cursor: pointer; box-shadow: 0 8px 24px rgba(0,0,0,0.35);
  }
  #__pg_pill:hover { background: #1e293b; }
  #__pg_panel {
    position: fixed; right: 16px; bottom: 64px; z-index: 2147483647;
    width: min(680px, 94vw); max-height: 80vh; overflow-y: auto;
    background: #0f172a; color: #f1f5f9; border: 1px solid #334155;
    border-radius: 12px; padding: 16px; font: 14px/1.55 system-ui, sans-serif;
    box-shadow: 0 20px 50px rgba(0,0,0,0.55); display: none; text-align: left;
  }
  #__pg_panel.open { display: block; }
  #__pg_panel h4 { margin: 12px 0 6px; color: #38bdf8; font-size: 14px; }
  #__pg_panel .__pg_head { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 8px; }
  #__pg_panel .__pg_tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
  #__pg_panel .__pg_tag { background: #1e293b; color: #34d399; border: 1px solid #334155; border-radius: 999px; padding: 2px 10px; font-size: 12px; font-weight: 600; }
  #__pg_panel ul { margin: 4px 0 8px; padding-left: 20px; color: #cbd5e1; font-size: 13px; }
  #__pg_panel pre { background: #020617; color: #e2e8f0; border: 1px solid #334155; border-radius: 8px; padding: 10px; overflow-x: auto; max-height: 280px; font: 12px/1.45 ui-monospace, Consolas, monospace; margin: 4px 0 0; }
  #__pg_close { background: #1e293b; color: #f1f5f9; border: 1px solid #475569; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 12px; }
</style>
<button id="__pg_pill" type="button">📘 สรุปโค้ด &amp; คำอธิบาย</button>
<aside id="__pg_panel" aria-label="สรุปโค้ดและคำอธิบาย">
  <div class="__pg_head">
    <strong style="font-size:13px;word-break:break-all;">$safeRel ($lineCount บรรทัด)</strong>
    <button id="__pg_close" type="button">ปิด</button>
  </div>
  <h4>1. แท็กที่สรุปว่าทำอะไร</h4>
  <div class="__pg_tags">$tagsHtml</div>
  <h4>2. การทำงานของโค้ดข้างใน</h4>
  <ul>$stepsHtml</ul>
  <h4>3. ตัวโค้ด</h4>
  <pre><code>$safeCode</code></pre>
</aside>
<script>
  (function(){
    var p = document.getElementById('__pg_panel');
    document.getElementById('__pg_pill').addEventListener('click', function(){ p.classList.toggle('open'); });
    document.getElementById('__pg_close').addEventListener('click', function(){ p.classList.remove('open'); });
  })();
</script>
HTML;
}

$rawSource = file_get_contents($fullPath);

if ($ext === 'js') {
    header('Content-Type: text/html; charset=utf-8');
    $widget = __pg_build_widget($rel, $rawSource, 'js');
    echo "<!DOCTYPE html><html lang='th'><head><meta charset='utf-8'><title>$rel</title></head><body style='background:#0b1120;color:#e2e8f0;font-family:system-ui;padding:24px;'><h2>ไฟล์ JavaScript: " . htmlspecialchars($rel, ENT_QUOTES, 'UTF-8') . "</h2><p>กดปุ่ม <strong>📘 สรุปโค้ด &amp; คำอธิบาย</strong> มุมขวาล่างเพื่อดูสรุปและโค้ดทั้งหมด</p>" . $widget . "<script>document.getElementById('__pg_panel').classList.add('open');</script></body></html>";
    exit;
}

if ($ext === 'html' || $ext === 'htm') {
    header('Content-Type: text/html; charset=utf-8');
    $widget = __pg_build_widget($rel, $rawSource, 'html');
    if (stripos($rawSource, '</body>') !== false) {
        echo str_ireplace('</body>', $widget . "\n</body>", $rawSource);
    } else {
        echo $rawSource . "\n" . $widget;
    }
    exit;
}

// For .php files: execute via output buffering, inject only if response is HTML and not a redirect
chdir(dirname($fullPath));
ob_start();
include $fullPath;
$output = ob_get_clean();

$isRedirect = false;
$isJsonOrNonHtml = false;
foreach (headers_list() as $h) {
    if (stripos($h, 'Location:') === 0) $isRedirect = true;
    if (stripos($h, 'Content-Type:') === 0 && stripos($h, 'text/html') === false) $isJsonOrNonHtml = true;
}

if ($isRedirect || $isJsonOrNonHtml) {
    echo $output;
    exit;
}

$widget = __pg_build_widget($rel, $rawSource, 'php');
if (stripos($output, '</body>') !== false) {
    echo str_ireplace('</body>', $widget . "\n</body>", $output);
} else {
    echo $output . "\n" . $widget;
}
