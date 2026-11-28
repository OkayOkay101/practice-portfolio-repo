# STATE — practice-portfolio-repo

## Goal
ปรับปรุงเอกสารของโปรเจกต์ `practice-portfolio-repo` ด้วยสกิล `documentation-and-adrs` พร้อมเพิ่มลิงก์ไปยังเว็บจริงบน InfinityFree (`http://practice-portfolio.infinityfreeapp.com/`)

## Open
- รอการยืนยันจากผู้ใช้หากต้องการ `git push` เอกสารชุดใหม่ขึ้น GitHub (`OkayOkay101/practice-portfolio-repo`)

## In progress
- ไม่มีงานค้าง

## Done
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
