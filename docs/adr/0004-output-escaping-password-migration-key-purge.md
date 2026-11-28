# ADR-0004: Output Escaping, Gradual MD5 → password_hash Migration & API Key Purge

- **Status:** Accepted
- **Date:** 2026-11-29
- **Extends:** [ADR-0003](0003-shared-admin-guard-and-csrf.md)

## Context

ปัญหาระดับ High ที่เหลือจากการตรวจเมื่อ 2026-11-29 มี 3 ข้อ

1. **Stored XSS:** ตอนตรวจครั้งแรกนับได้ 54 จุดใน Project101 แต่เมื่อสแกนทั้ง repo พบว่ามีการพิมพ์ค่าจากฐานข้อมูลโดยไม่ escape ประมาณ 140 บรรทัดใน 27 ไฟล์ (Cat-main, web101, shopping, myweb, Project101) และ `myweb/index.php` ยังแสดง password hash บนหน้าสาธารณะ
2. **MD5 ไม่มี salt:** ใช้กับ `employee.emp_pass` ของ Project101 ซึ่งเป็นคอลัมน์ `VARCHAR(32)` ถ้าเขียน `password_hash()` ลงไปตรง ๆ ค่าจะถูกตัด และพนักงานจะ login ไม่ได้
3. **API key ที่ยังใช้ได้อยู่ใน HTML:** มี key ของ Alpha Vantage, key 32-hex ที่ประกาศไว้แต่ไม่ได้ใช้ และ Firebase web key key ทั้งหมดอยู่ในทุก commit ตั้งแต่ commit แรก

ข้อแก้ไขต่อ ADR-0003: ADR-0003 บอกว่า commit `b12c47b` มีเพียง placeholder ข้อนี้จริงเฉพาะ SMTP password และ ipinfo token ส่วน API key 3 ตัวข้างบนอยู่ใน `b12c47b` จริง (ตรวจด้วย gitleaks)

## Decision

1. **Escape ทุกจุดที่พิมพ์ค่าจากฐานข้อมูล** ด้วย `htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8')` เรียก PHP โดยตรงเพื่อให้ไฟล์ที่ไม่ได้ include guard ใช้ได้ด้วย และเปลี่ยนคอลัมน์ password ใน `myweb/index.php` ให้แสดงเป็น `••••••`
2. **ย้ายจาก MD5 แบบค่อยเป็นค่อยไป:**
   - `p101_verify_password()` รับได้ทั้ง MD5 เดิม (32 hex) และ `password_hash`
   - `chk.php` ดึงแถวตาม `emp_user` แล้วตรวจรหัสผ่านใน PHP ถ้าคอลัมน์กว้างตั้งแต่ 255 ขึ้นไป (อ่านจาก `INFORMATION_SCHEMA`) จะอัปเกรด MD5 เป็น `password_hash` ทันทีที่ login สำเร็จ
   - `insertdata.php` ใช้ `p101_hash_for_storage()` ซึ่งเขียน MD5 ต่อไปจนกว่าคอลัมน์จะกว้างพอ จึงไม่มีใครถูกล็อกออกระหว่างรอ ALTER
   - เพิ่ม `migrate_emp_pass.sql` (`ALTER TABLE employee MODIFY emp_pass VARCHAR(255)`) ให้เจ้าของรันเองบน DB จริง และแก้ `mydata.sql` สำหรับติดตั้งใหม่
   - แก้ไปพร้อมกัน: `chk.php` เรียก `session_regenerate_id(true)` และ `exit` หลัง redirect และแก้ key `empp_username` ที่สะกดผิดเป็น `emp_surname`
3. **ลบ key ออกจากโค้ดและประวัติ git:** แทนที่ด้วย placeholder (`YOUR_ALPHA_VANTAGE_KEY`, `YOUR_API_KEY`, `YOUR_FIREBASE_API_KEY`) แล้วเขียนประวัติใหม่ทุก commit ด้วย `git filter-branch` เจ้าของต้อง revoke key ที่ผู้ให้บริการเองด้วย เพราะสำเนาเก่า (clone อื่น หรือ GitHub ก่อน force-push) อาจยังมี key อยู่

## Alternatives Considered

1. **ALTER คอลัมน์แล้วเขียน `password_hash` ทันที:** โค้ดง่ายกว่า แต่ login จะพังทันทีถ้าโค้ดขึ้นเว็บก่อนรัน ALTER
2. **บังคับรีเซ็ตรหัสผ่านทุกคน:** ปลอดภัย แต่ไม่มีระบบส่งอีเมลรีเซ็ต
3. **ใช้ placeholder อย่างเดียวโดยไม่เขียนประวัติใหม่:** ไม่ต้อง force-push แต่ key จะยังอยู่ในประวัติ เจ้าของเลือกให้เขียนประวัติใหม่

## Consequences

- **ข้อดี:**
  - ค่าในฐานข้อมูลรันเป็นสคริปต์ในหน้าเว็บไม่ได้อีก (`high_test.php` ตรวจทุกไฟล์ PHP)
  - รหัสผ่านใหม่ใช้ bcrypt หลังรัน migration ส่วน MD5 เดิมจะหมดไปเองเมื่อแต่ละคน login
  - ไม่มี key อยู่ในโค้ดและประวัติ git (ตรวจด้วย gitleaks)
- **ข้อจำกัด:**
  - ก่อนรัน `migrate_emp_pass.sql` บัญชีใหม่ยังเก็บเป็น MD5 อยู่
  - หน้า `jsfetch2.html` และ Firebase sign-in (`practicephp/index.html`, `index1.php`) จะใช้งานไม่ได้จนกว่าจะใส่ key ใหม่ ควรตั้ง domain restriction ให้ Firebase key ด้วย
  - การเขียนประวัติใหม่ทำให้ hash ของทุก commit เปลี่ยน การ push ต้องใช้ force-push
