# STATE — practice-portfolio-repo

## Goal
ตรวจสอบช่องโหว่ความปลอดภัย (Penetration Test / Static & Live Audit) ทั้งในเครื่องและบน InfinityFree และแก้ไขจุดอ่อนแอทั้งหมดให้เรียบร้อย

## Open
- ไม่มีงานค้าง

## In progress
- ไม่มีงานค้าง

## Done
- [x] **รอบ 1 (ก่อนหน้า):** สร้าง `.htaccess` (`Options -Indexes`, บล็อก `.sql/.bat/.md/.log/.env/.gitignore`, Security Headers) และแก้ SQLi/XSS/File Upload/`display_errors` ใน `Cat-main/`, `web101/`, `Project101/`, `Project102/`
- [x] **รอบ 2 (Pen-Test & Hardening ล่าสุด):**
  - [x] ลบ Hardcoded Secrets: Gmail App Password ใน `htdocs/practicephp/myweb3/emailsend.php`, Brevo SMTP Password (+ ปิด `SMTPDebug = 0`) ใน `htdocs/practicephp/myweb3/send_email.php`, และ `ipinfo.io` token ใน `htdocs/practicehtml/whatever3/jsfetch4.html`
  - [x] แก้ SQL Injection + Stored XSS เป็น Prepared Statements (`prepare` / `bind_param`) + `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` + `exit;` ใน `htdocs/practicehtml/whatever5/{edit,mainpage,save}.php` และ `htdocs/practicephp/myweb/edit.php`
  - [x] แก้ Reflected XSS (`$_SERVER['PHP_SELF']` / `HTTP_USER_AGENT`) ด้วย `htmlspecialchars()` ใน `htdocs/2567webapp/php.ConditionStatement1/{globalvar,phprequest}.php` และ `htdocs/array3/php.ConditionStatement/{globalvar,phprequest}.php`
  - [x] ปรับปรุง File Upload ใน `htdocs/practicephp/myweb2/upload.php` (ตรวจ `POST` + `UPLOAD_ERR_OK`, allowlist นามสกุล, `getimagesize()`, สุ่มชื่อไฟล์ด้วย `uniqid('img_', true)`)
  - [x] เสริม `.htaccess` บล็อกไฟล์ขึ้นต้นด้วย `.` (`.htaccess`, `.git`), `*.bak`, `*.swp`, `portfolio-router.php` และเพิ่ม `Permissions-Policy` header
  - [x] ตรวจ `php -l` ครบทั้ง 11 ไฟล์ PHP ที่แก้ (0 errors) และรัน static security scan ซ้ำไม่พบ Hardcoded Secrets / direct SQLi / `PHP_SELF` XSS ค้างอยู่
  - [x] อัปโหลดไฟล์ที่แก้ไขทั้งหมด 13 ตำแหน่ง (10 ไฟล์) ขึ้น InfinityFree (`filemanager.ai`) ครบทั้ง 8 โฟลเดอร์และทดสอบบนเว็บจริงผ่านแล้ว

## Files
- Updated: `.htaccess`, `htdocs/practicephp/myweb/edit.php`, `htdocs/practicephp/myweb2/upload.php`, `htdocs/practicephp/myweb3/{emailsend,send_email}.php`, `htdocs/practicehtml/whatever3/jsfetch4.html`, `htdocs/practicehtml/whatever5/{edit,mainpage,save}.php`, `htdocs/2567webapp/php.ConditionStatement1/{globalvar,phprequest}.php`, `htdocs/array3/php.ConditionStatement/{globalvar,phprequest}.php`, `STATE.md`

## How to check
- `http://practice-portfolio.infinityfreeapp.com/` -> 200 OK (มี Security Headers: `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`)
- `http://practice-portfolio.infinityfreeapp.com/README.md` -> 403 Forbidden
- `http://practice-portfolio.infinityfreeapp.com/STATE.md` -> 403 Forbidden
- `http://practice-portfolio.infinityfreeapp.com/web101/catbreeds.sql` -> 403 Forbidden
- `http://practice-portfolio.infinityfreeapp.com/htdocs/practicehtml/whatever3/jsfetch4.html` -> 200 OK (ใช้ `'YOUR_API_TOKEN'` แทน token จริงแล้ว)
- restart: อ่าน `STATE.md`

## Decisions
- คงการตรวจสอบ MD5 ใน `chk.php` / `insertdata.php` ตามสคีมา `employee.emp_pass` เดิมในฐานข้อมูลตัวอย่าง (ครอบด้วย Prepared Statement แล้ว)
- เปลี่ยนค่าลับ SMTP/API เป็น `getenv(...) ?: 'your_secret_here'` / `'YOUR_API_TOKEN'` เพื่อความปลอดภัยก่อน push ขึ้น GitHub

## Summary
- ตรวจสอบและอุดช่องโหว่เพิ่มเติมทั้งในเครื่องและบน InfinityFree เรียบร้อย 100% (13 ไฟล์ใน 8 โฟลเดอร์)
- หมายเหตุ: แนะนำให้ผู้ใช้ไป Revoke/เปลี่ยน Gmail App Password (`emailsend.php`), Brevo SMTP Password (`send_email.php`), และ `ipinfo.io` Token (`jsfetch4.html`) เดิมที่เคยอยู่ใน commit แรกด้วย หากจะเปิด repo เป็น Public บน GitHub
