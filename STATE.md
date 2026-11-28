# STATE — practice-portfolio-repo

## Goal
ปิดช่องโหว่ความปลอดภัยของแบบฝึกหัด PHP ที่เผยแพร่บน InfinityFree (`http://practice-portfolio.infinityfreeapp.com/`) และดูแลเอกสารให้ตรงกับโค้ด

## Open
- [x] force-push ประวัติใหม่ขึ้น GitHub แล้ว (2026-11-29, `a454e0d` → `2bacfb4`) clone ใหม่ตรวจแล้วไม่มี key แต่ commit เก่ายังเปิดผ่าน SHA ได้จาก cache ของ GitHub ถ้าต้องการลบให้หมด ให้ติดต่อ GitHub Support ให้ purge cached views
- ผู้ใช้ต้อง revoke key เดิมที่ผู้ให้บริการเอง (Alpha Vantage, key 32-hex ที่ไม่ได้ใช้, Firebase web key ของโปรเจกต์ `practicephp`) และตั้ง domain restriction ให้ Firebase key ตัวใหม่
- ผู้ใช้ต้องรัน `htdocs/Project101/phpwebsite/migrate_emp_pass.sql` บน DB ของ InfinityFree เอง ก่อนรัน ระบบยังเก็บรหัสผ่านเป็น MD5 อยู่ แต่ไม่มีใครถูกล็อกออก
- อัปโหลดขึ้น InfinityFree แล้ว (2026-11-29, ยกเว้น 5 ไฟล์ที่มี placeholder ดูด้านล่าง) ถ้าต้องการแก้ข้อมูลบนเว็บ ให้สร้าง `_security/admin.config.php` จาก `admin.config.example.php` บนเซิร์ฟเวอร์ ถ้าไม่สร้าง เว็บจะเป็นแบบอ่านอย่างเดียว
- งาน Medium/Low ที่ยังค้าง: schema ไม่มี FK และ charset ไม่ตรงกัน (ต้องขออนุมัติก่อน เพราะเป็นการเปลี่ยนโครงสร้างฐานข้อมูล)
- ค้างหลัง sync (2026-11-29): `web101/db.php` บนเซิร์ฟเวอร์ยังเป็นเวอร์ชันเก่า และยังแสดงแถวข้อมูลเมื่อเปิดตรง ๆ (`/web101/db.php`) ต้องแก้ด้วยมือบน File Manager หรืออัปโหลดแยกหลังใส่รหัสฐานข้อมูลจริง
- ค้างหลัง sync: ไฟล์ 4 ตัวที่มี placeholder (`htdocs/practicephp/myweb3/prepared.php`, `htdocs/practicehtml/whatever5/save.php`, `htdocs/practicehtml/whatever5/changeall.php`, `htdocs/flutter_application_1/lib/save_location.php`) ยังไม่ได้อัปโหลด ตัวเวอร์ชันบนเซิร์ฟเวอร์ยังเป็นเวอร์ชันเก่า
- ค้างหลัง sync: ไฟล์ HTML ที่ถูกเปลี่ยน key เป็น placeholder (เช่น `jsfetch4.html`) ไม่ได้อยู่ในชุดนี้ key เดิมบนเซิร์ฟเวอร์ยังไม่ถูกลบ

## In progress
- ไม่มีงานค้าง

## Done
- [x] **รอบ 7 (งาน Medium ที่ค้าง, 2026-11-29):**
  - [x] `htdocs/Project101/phpwebsite/updatedata.php`: เลิก escape ซ้ำก่อน prepared statement (ค่าที่มี `'` ไม่ถูกบันทึกเป็น `\'` อีกต่อไป)
  - [x] `htdocs/Project102/php.shoppingweb/product-form.php`: ตรวจ `UPLOAD_ERR_OK`, `is_uploaded_file()`, `getimagesize()` + MIME; ย้ายไฟล์ก่อน INSERT และลบไฟล์ถ้า INSERT ไม่สำเร็จ
  - [x] เพิ่ม `_security/tests/missing_work_test.php` (เห็น FAIL ก่อนแก้ แล้ว PASS หลังแก้)
  - [x] ผ่าน: `missing_work_test`, `forms_test`, `high_test`, `guard_test` (รันด้วย `php:8.3-cli` ใน Docker) และ `php -l` ไฟล์ที่แก้
  - [ ] ยังไม่ได้รัน `endpoints_test.php` และ `flow_test.php` (ต้องเปิด server ก่อน)
  - [x] อัปโหลดขึ้น InfinityFree (`/htdocs/`, 62 ไฟล์, ผ่าน Upload and extract archive, zip ถูกลบอัตโนมัติ) และตรวจแล้ว: `/` 200, `README.md` และ `STATE.md` 403, `web101/sql_statement.sql` 403, `_security/tests/missing_work_test.php` 404, `htdocs/Project101/phpwebsite/updatedata.php` GET 403 (guard), `htdocs/Project102/php.shoppingweb/product-form.php` GET 403 (guard)
  - [ ] `.htaccess` บนเซิร์ฟเวอร์ตรวจด้วย fetch ไม่ได้ (Failed to fetch) ยังไม่ยืนยันว่าบล็อก dotfile
- [x] **รอบ 6 (แก้ High, 2026-11-29):**
  - [x] Escape ค่าจากฐานข้อมูลทุกจุดที่พิมพ์ออกหน้าเว็บ (143 บรรทัด ใน 30 ไฟล์) และ `myweb/index.php` เลิกแสดง password hash
  - [x] เปลี่ยน MD5 เป็น `password_hash` แบบค่อยเป็นค่อยไป: login รับได้ทั้งสองแบบ และอัปเกรดให้เมื่อคอลัมน์กว้างพอ เพิ่ม `migrate_emp_pass.sql`, แก้ `mydata.sql` เป็น `VARCHAR(255)`, `chk.php` เรียก `session_regenerate_id` และ `exit`
  - [x] แทนที่ API key 3 ตัวด้วย placeholder และเขียนประวัติ git ใหม่ทุก commit ด้วย `git filter-branch` สำรองไว้ใน `C:\Users\Smart\.claude\backups\` (ไฟล์ bundle)
  - [x] เพิ่ม `_security/tests/high_test.php` และ ADR-0004
- [x] **รอบ 5 (Security audit + แก้ Critical, 2026-11-29, สกิล `sql-code-review` / `adr-ops`):**
  - [x] ตรวจแล้วพบว่า query ทุกจุดใช้ prepared statement แต่หน้าที่เขียนข้อมูลไม่ตรวจ login, Project101 สร้าง admin เองได้ และลบข้อมูลผ่าน GET ได้โดยไม่มี CSRF
  - [x] เพิ่ม `_security/guard.php`: ให้ admin login ด้วย `password_hash` และ session, ไม่มี config = บล็อกการเขียนทั้งหมด, ตรวจ CSRF token, เพิ่ม role ของ Project101
  - [x] เพิ่ม guard ใน 50 ไฟล์, ใส่ CSRF field ในทุกฟอร์ม POST, เปลี่ยนลิงก์ลบเป็นฟอร์ม POST, AJAX toggle ส่ง token, `insertdata.php` ใช้ `p101_safe_level()`
  - [x] `.htaccess` บล็อก `admin.config*.php` และ `*_test.php`, `.gitignore` ไม่เก็บ `admin.config.php`
  - [x] สร้าง ADR-0003 และเพิ่มในดัชนี ADR-0003 ยังแก้ข้อความใน ADR-0002 ที่บอกว่ามี secret ใน `b12c47b` (ตรวจแล้วพบแค่ placeholder)
- [x] **รอบ 4 และก่อนหน้า:** ดูรายละเอียดด้านล่าง
- [x] **รอบ 4 (`github-docs` Bilingual README + Screenshots):**
  - [x] ถ่ายสกรีนช็อตหน้าเว็บจริงผ่าน Playwright (`file:///.../index.html`, 0 console errors) จำนวน 3 รูปใน `docs/images/` (`portfolio-overview.png`, `portfolio-projects.png`, `portfolio-gallery.png`)
  - [x] เขียน `README.md` (EN, 50 บรรทัด) และ `README_TH.md` (TH, 50 บรรทัด) ให้มีลำดับหัวข้อ 6 หัวข้อและลิงก์ตรงกันทั้งสองภาษา พร้อมลิงก์สลับภาษาและลิงก์เว็บ InfinityFree
  - [x] ตรวจสอบความยาว (50/50 บรรทัด), ลิงก์ไฟล์/รูปภาพ, รูปแบบลิงก์หัวข้อ และคำแปลไทย (`CALQUES=0`) ผ่านทั้งหมด
- [x] **รอบ 3 (Documentation & ADRs):**
  - [x] แก้ไข documentation drift ใน `README.md` (อัปเดตจำนวนไฟล์ที่ติดตามใน Git เป็น 314 ไฟล์ พร้อมสรุปโครงสร้างโปรเจกต์, การรันในเครื่อง, การ deploy บน InfinityFree และลิงก์ไปยัง [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/) กับ GitHub)
  - [x] สร้าง `docs/adr/README.md` (ดัชนี ADR)
  - [x] สร้าง `docs/adr/0001-local-php-router-code-panel.md` (บันทึกเหตุผลการใช้ `portfolio-router.php` แทรกแผงคำอธิบายแบบไม่แก้ไฟล์ต้นฉบับ)
  - [x] สร้าง `docs/adr/0002-security-hardening-and-infinityfree-htaccess.md` (บันทึกการตั้งค่า `.htaccess` และมาตรการความปลอดภัยบน InfinityFree)
  - [x] ตรวจสอบลิงก์ภายในไฟล์ Markdown ทั้งหมดด้วยสคริปต์แล้ว (ผ่านทุกไฟล์)
- [x] **รอบ 1–2 (ก่อนหน้า):** สร้าง `.htaccess`, แก้ SQLi/XSS/File Upload/Hardcoded Secrets และอัปโหลดขึ้น InfinityFree (`http://practice-portfolio.infinityfreeapp.com/`) ผ่านแล้ว

## Files
- Updated: `README.md`, `STATE.md`
- Created: `README_TH.md`, `docs/images/portfolio-overview.png`, `docs/images/portfolio-projects.png`, `docs/images/portfolio-gallery.png`, `docs/adr/README.md`, `docs/adr/0001-local-php-router-code-panel.md`, `docs/adr/0002-security-hardening-and-infinityfree-htaccess.md`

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

## How to test (security guard)
- ใช้ Docker ไม่ต้องติดตั้ง PHP ในเครื่อง: `docker run --rm -v "<repo>:/app" -w /app php:8.3-cli php _security/tests/guard_test.php`
- endpoint/flow test ต้องเปิด server ก่อน: `php -S 127.0.0.1:8080 -t /app &` แล้วรัน `php _security/tests/endpoints_test.php` และ `php _security/tests/flow_test.php`
- static test: `php _security/tests/forms_test.php`
