# ADR-0003: Shared Admin Guard, CSRF Tokens & Project101 Role Checks

- **Status:** Accepted
- **Date:** 2026-11-29
- **Extends:** [ADR-0002](0002-security-hardening-and-infinityfree-htaccess.md) (ไม่ได้แทนที่ ADR-0002 เพิ่มส่วนที่ยังขาด)

## Context

การตรวจความปลอดภัยเมื่อ 2026-11-29 (ใช้สกิล `sql-code-review`) พบว่า query ทุกจุดใช้ prepared statement แล้วตาม ADR-0002 แต่ยังมีปัญหาระดับ Critical อีก 3 ข้อบนเว็บสาธารณะ InfinityFree

1. หน้าที่เขียนข้อมูล (add / edit / delete / toggle / save) **ไม่มีการตรวจ login เลย** ใครเปิด URL ก็แก้หรือลบข้อมูลได้
2. `htdocs/Project101/phpwebsite/insertdata.php` รับ `emp_level` จากฟอร์มตรง ๆ ใครก็สร้างบัญชี admin (`a`) ได้
3. การลบข้อมูลใช้ลิงก์ GET และไม่มี CSRF token แค่วาง `<img src=...delete.php?id=1>` ไว้ที่ไหนก็ลบข้อมูลได้

แอปส่วนใหญ่ (Cat-main, web101, shopping, whatever5, myweb3) ไม่มีระบบ login ของตัวเอง ส่วน Project101 มีระบบ login พนักงาน (`emp_level` = `a` / `u`) อยู่แล้ว

ข้อแก้ไขต่อ ADR-0002: ADR-0002 ระบุว่ามี secret อยู่ใน commit `b12c47b` แต่เมื่อตรวจ commit นั้นจริงพบเพียงค่า placeholder (`your…`) secret เดิมน่าจะอยู่ในสำเนาก่อนสร้าง repo นี้ ไม่ได้อยู่ในประวัติ git ของ repo นี้

## Decision

1. **Guard กลางไฟล์เดียว `_security/guard.php`** ทุกหน้าที่เขียนข้อมูลจะ `require_once` ไฟล์นี้ในบรรทัดแรก ก่อนเชื่อมต่อฐานข้อมูล
   - `guard_require_admin()`: แสดงฟอร์ม login ของ admin (HTTP 401) จนกว่าจะเข้าสู่ระบบ รหัสผ่านเก็บเป็น `password_hash()` ใน `_security/admin.config.php` ไฟล์นี้อยู่ใน `.gitignore` และถูกบล็อกด้วย `.htaccess`
   - **Fail closed:** ถ้าไม่มี `admin.config.php` ทุกหน้าที่เขียนข้อมูลจะตอบ 403 เว็บจึงกลายเป็นอ่านอย่างเดียว
   - เมื่อ login สำเร็จจะเรียก `session_regenerate_id(true)` แล้ว redirect กลับเป็น GET
2. **CSRF:** `guard_require_post()` บังคับให้คำขอเป็น POST และมี token ที่ตรงกับ session (ตรวจด้วย `hash_equals`) ทุกฟอร์ม POST ในแอปที่มี guard ต้องใส่ `<?= guard_csrf_field() ?>` ส่วน AJAX toggle ใน Cat-main และ web101 ส่ง `csrf_token` ไปด้วย
3. **ลบผ่าน POST เท่านั้น:** ลิงก์ลบทุกจุดเปลี่ยนเป็นฟอร์ม POST ขนาดเล็ก และ handler อ่านค่า `$_POST['id']`
4. **Project101 ใช้ role เดิมของตัวเอง:** เพิ่ม `p101_require_manage()` (admin เท่านั้น) สำหรับ insert และ delete และ `p101_require_edit()` (admin หรือเจ้าของ record) สำหรับ edit และ update ค่า `emp_level` ต้องผ่าน `p101_safe_level()` ซึ่งรับแค่ `a` กับ `u`
5. **ระดับการป้องกันตามชนิดหน้า**
   - หน้าที่ทำ action อย่างเดียว: admin + POST + token
   - หน้าฟอร์ม: admin และตรวจ token เมื่อเป็น POST
   - สคริปต์สาธิตที่เขียนข้อมูลคงที่ (`myweb3/*`, `whatever5/change*.php`): admin เท่านั้น
   - หน้าที่แสดงรายการและเขียนข้อมูลในหน้าเดียวกัน (`whatever5/mainpage.php`, `myweb/index.php`, `practicephp/index1.php`): ตรวจเฉพาะตอน POST ส่วนการแสดงรายการยังเปิดให้ทุกคนดูได้
6. **Tests ใน `_security/tests/`** มี unit, static forms, endpoint และ flow ทุกไฟล์ปฏิเสธการเรียกผ่านเว็บ (`PHP_SAPI !== 'cli'`) และ `.htaccess` บล็อกไฟล์ `*_test.php`

## Alternatives Considered

1. **บล็อกการเขียนทั้งหมดถาวร:** ปลอดภัยที่สุด แต่เจ้าของจะใช้งาน add / edit / delete ไม่ได้อีก ทางเลือกที่เลือกยังได้ผลนี้อยู่แล้วเมื่อไม่มีไฟล์ config
2. **แก้เฉพาะ Project101:** แอปอื่นอีก 10 ชุดจะยังเปิดให้ทุกคนลบข้อมูลได้
3. **HTTP Basic Auth ผ่าน PHP:** บนโฮสต์แบบ CGI/FastCGI (เช่น InfinityFree) ค่า `PHP_AUTH_*` มักส่งมาไม่ถึง จึงเลือกใช้ฟอร์ม login กับ session แทน

## Consequences

- **ข้อดี:** ผู้ใช้ที่ไม่ได้ login แก้หรือลบข้อมูลไม่ได้ (endpoint test ยืนยันครบ 43 หน้า) ปิดช่องทางสร้าง admin เอง และกัน CSRF ได้
- **ข้อจำกัด:**
  - `htdocs/flutter_application_1/lib/save_location.php` ต้องมี session ของ admin จึงใช้จากแอป Flutter ไม่ได้อีก
  - สคริปต์ใน `myweb3` ต้อง login ก่อนจึงจะรันได้
  - ปุ่ม Delete ใน `whatever5/mainpage.php` ชี้ไป `delete.php` ซึ่งไม่มีอยู่จริงตั้งแต่ก่อนแก้
  - ยังไม่ได้แก้: Stored XSS ใน Project101, MD5 ใน `emp_pass` และ API key ที่ยังใช้ได้อยู่ใน `htdocs/practicehtml/whatever3/*.html` (ระดับ High ในรายงาน)
  - ต้องอัปโหลด `_security/` ขึ้น InfinityFree ด้วย และถ้าต้องการแก้ข้อมูลบนเว็บต้องสร้าง `admin.config.php` บนเซิร์ฟเวอร์
