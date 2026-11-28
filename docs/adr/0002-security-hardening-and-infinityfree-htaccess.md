# ADR-0002: Security Hardening & `.htaccess` Access Control for InfinityFree

- **Status:** Accepted
- **Date:** 2026-11-28

## Context

โปรเจกต์นี้ถูกเผยแพร่ทั้งบน GitHub (`OkayOkay101/practice-portfolio-repo`) และโฮสต์สาธารณะบน InfinityFree ([http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/)) แบบฝึกหัดดั้งเดิมบางส่วนมีค่า secret แบบ hardcode, query ที่ต่อสตริงตรง, Reflected XSS และฟอร์มอัปโหลดที่ยังไม่จำกัดนามสกุล รวมถึงมีไฟล์ที่ไม่ควรเปิดให้เข้าถึงผ่านเว็บ (`.sql`, `.md`, `.bat`, dotfiles, `portfolio-router.php`)

## Decision

1. **Web Access Control (`.htaccess`):**
   - ปิด directory listing ด้วย `Options -Indexes`
   - บล็อกการเข้าถึงไฟล์ขึ้นต้นด้วย `.` (`.htaccess`, `.git`), ไฟล์นามสกุล `.sql`, `.bat`, `.md`, `.log`, `.env`, `.gitignore`, `.bak`, `.swp` และ `portfolio-router.php` ด้วย `Require all denied`
   - ตั้งค่า Security Headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `X-XSS-Protection`, `Permissions-Policy`)
2. **Application Hardening:**
   - แทนที่ hardcoded secrets (SMTP password, API token) ด้วย `getenv(...) ?: 'your_secret_here'` หรือ `'YOUR_API_TOKEN'`
   - เปลี่ยน SQL query เป็น Prepared Statements (`prepare` / `bind_param`) และ escape output ด้วย `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
   - ป้องกัน File Upload ด้วยการตรวจ `POST` + `UPLOAD_ERR_OK`, allowlist นามสกุล, `getimagesize()` และสุ่มชื่อไฟล์ด้วย `uniqid('img_', true)`
   - คงการตรวจสอบ MD5 ใน `chk.php` / `insertdata.php` เพื่อความเข้ากันได้กับสคีมาฐานข้อมูลตัวอย่าง `employee.emp_pass` (ครอบด้วย Prepared Statement แล้ว)

## Alternatives Considered

1. **ลบไฟล์แบบฝึกหัดที่มีปัญหาออกทั้งหมด:** ทำให้ผลงานใน Portfolio หายไปและไม่สะท้อนแบบฝึกหัดที่เขียนจริง
2. **เปลี่ยนสคีมาฐานข้อมูลตัวอย่างเป็น `password_hash()` ทันที:** ต้องแก้ไฟล์ `.sql` และแบบฝึกหัดเดิมหลายจุดที่อ้างอิงสคีมา `employee.emp_pass`

## Consequences

- **ข้อดี:** ลดความเสี่ยงจากการเปิดเผยไฟล์โครงสร้าง/ฐานข้อมูลและช่องโหว่พื้นฐานบนเว็บสาธารณะได้โดยไม่กระทบการแสดงผลของหน้า Portfolio
- **ข้อจำกัด:** หากเปิด repository เป็น Public บน GitHub ผู้ดูแลต้อง revoke/rotate secret เดิมที่เคยอยู่ใน commit แรก (`b12c47b`) ด้วยตนเอง และไฟล์ `.htaccess` มีผลเฉพาะบน Apache (เช่น InfinityFree) ไม่รวม PHP Built-in Server ในเครื่อง
