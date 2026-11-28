# Practice Portfolio (HTML, JavaScript & PHP)

คลังรวมแบบฝึกหัดและมินิโปรเจกต์พัฒนาเว็บด้วย HTML, JavaScript และ PHP/MySQL พร้อมหน้าค้นหาและกรองแบบฝึกหัด

[English](README.md) | [ภาษาไทย](README_TH.md) · [เว็บจริง (InfinityFree)](http://practice-portfolio.infinityfreeapp.com/) · [ซอร์สโค้ด (GitHub)](https://github.com/OkayOkay101/practice-portfolio-repo)

![ภาพรวมหน้า Portfolio](docs/images/portfolio-overview.png)
![ตัวกรองโปรเจกต์ใน Portfolio](docs/images/portfolio-projects.png)
![แกลเลอรีแบบฝึกหัดใน Portfolio](docs/images/portfolio-gallery.png)

## สิ่งที่ต้องมี

- **รันในเครื่อง:** PHP CLI ที่เรียกใช้คำสั่ง `php` ได้จาก `PATH`
- **โฮสต์จริง:** Apache ที่รองรับ `.htaccess`, PHP และ MySQL (ทดสอบแล้วบน InfinityFree)

## การใช้งานในเครื่อง

ดับเบิลคลิก `start-portfolio.bat` (Windows) หรือรัน PHP router จากโฟลเดอร์หลักของโปรเจกต์:

```bash
php -S 127.0.0.1:8765 portfolio-router.php
```

เปิด [http://127.0.0.1:8765/index.html](http://127.0.0.1:8765/index.html) เพื่อดูรายการโปรเจกต์พร้อมแผง Code & Explanation

## การ Deploy บน InfinityFree

1. อัปโหลดไฟล์โปรเจกต์ขึ้นโฟลเดอร์ `htdocs/` บนโฮสต์ (ไม่ต้องอัปโหลด `.git` และไฟล์สำรองในเครื่อง)
2. Import ไฟล์สคีมา SQL ผ่าน phpMyAdmin ได้แก่ `web101/catbreeds.sql` และ `htdocs/practicephp/myweb/users_table.sql`
3. สำหรับ Project101 ให้รัน `htdocs/Project101/phpwebsite/migrate_emp_pass.sql` หนึ่งครั้งบนฐานข้อมูลจริง รหัสผ่าน MD5 เดิมยังใช้งานได้ และจะถูกอัปเกรดเมื่อพนักงานแต่ละคนล็อกอินครั้งถัดไป
4. แทนที่ค่า placeholder ที่เป็นความลับ (ดูที่ [การตั้งค่า](#การตั้งค่า))
5. หากต้องการแก้ไขข้อมูลบนเว็บ ให้สร้างไฟล์ตั้งค่าแอดมินบนเซิร์ฟเวอร์ (ดูที่ [การแก้ไขผ่านหน้าแอดมิน](#การแก้ไขผ่านหน้าแอดมิน)) หากไม่สร้าง เว็บจะเป็นแบบอ่านอย่างเดียว

## การตั้งค่า

- **ค่า placeholder ที่เป็นความลับ:** บางไฟล์มีข้อความ `your_secret_here` (รหัสผ่านฐานข้อมูล) หรือ `YOUR_API_TOKEN` (API token) ฝังอยู่ในโค้ดโดยตรง ให้แทนค่าเหล่านี้ในทุกไฟล์ที่นำไปใช้งาน โค้ดในโปรเจกต์ไม่ได้อ่านค่าเหล่านี้จาก environment variable
- **การควบคุมการเข้าถึงผ่านเว็บ:** `.htaccess` ปิดการแสดงรายชื่อโฟลเดอร์ (`Options -Indexes`) ตั้ง Security Headers และไม่อนุญาตให้เข้าถึงไฟล์ที่ขึ้นต้นด้วย `.`, `portfolio-router.php`, `admin.config*.php`, `*_test.php` และไฟล์นามสกุล `.sql`, `.bat`, `.md`, `.log`, `.env`, `.gitignore`, `.bak` หรือ `.swp`

### การแก้ไขผ่านหน้าแอดมิน

หน้าเพิ่ม แก้ไข และลบข้อมูลถูกป้องกันด้วย `_security/guard.php` (ดู [ADR-0003](docs/adr/0003-shared-admin-guard-and-csrf.md))

1. คัดลอก `_security/admin.config.example.php` เป็น `_security/admin.config.php` ไฟล์นี้ Git ไม่เก็บ และ `.htaccess` บล็อกไม่ให้เข้าถึงจากเว็บ
2. สร้างค่า hash ของรหัสผ่านด้วยคำสั่ง `php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"`
3. ตั้งค่า `user` และวาง hash ลงในช่อง `pass_hash` ในไฟล์ `admin.config.php`

หากไม่มี `admin.config.php` หน้าที่เขียนข้อมูลทุกหน้าจะตอบ 403 โปรเจกต์ Project101 มีระบบล็อกอินของพนักงานเอง พนักงานที่มี `emp_level` = `a` แก้ไขข้อมูลได้ทุกรายการ ส่วนพนักงานคนอื่นแก้ไขได้เฉพาะข้อมูลของตัวเอง

## การตรวจสอบ

- **ไวยากรณ์ PHP:** รัน `php -l <file>` กับไฟล์ PHP ที่แก้ไขทุกไฟล์
- **การทดสอบแบบ static (ไม่ต้องเปิดเซิร์ฟเวอร์):** รันจากโฟลเดอร์หลักของโปรเจกต์

  ```bash
  php _security/tests/guard_test.php
  php _security/tests/forms_test.php
  php _security/tests/high_test.php
  php _security/tests/missing_work_test.php
  ```

- **การทดสอบแบบ integration (ต้องเปิดเซิร์ฟเวอร์):** เปิดเซิร์ฟเวอร์จากโฟลเดอร์หลักของโปรเจกต์ แล้วรันสองไฟล์นี้ในเทอร์มินัลอีกหน้าต่าง

  ```bash
  php -S 127.0.0.1:8080 -t .
  php _security/tests/endpoints_test.php
  php _security/tests/flow_test.php
  ```

  `flow_test.php` สร้างไฟล์ `admin.config.php` ชั่วคราวและลบทิ้งเมื่อทำงานจบ ถ้าไฟล์นี้มีอยู่แล้ว สคริปต์จะหยุดทำงาน

- **ตรวจเว็บจริง:** เปิด [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/) หน้าแรกต้องได้ `200 OK` ส่วน `/README.md`, `/STATE.md` และ `/web101/catbreeds.sql` ต้องได้ `403 Forbidden`

## โครงสร้างโปรเจกต์

| เส้นทาง | หน้าที่ |
|---|---|
| `index.html`, `practice-portfolio.html` | หน้า Dashboard สำหรับค้นหาและกรองแบบฝึกหัด |
| `portfolio-router.php`, `start-portfolio.bat` | Router สำหรับเซิร์ฟเวอร์ในเครื่อง และสคริปต์เปิดใช้งานบน Windows (`127.0.0.1:8765`) |
| `.htaccess` | กฎการเข้าถึงของ Apache และ Security Headers |
| `_security/` | ตัวป้องกันหน้าแอดมิน การตรวจ CSRF และสคริปต์ทดสอบ |
| `htdocs/`, `web101/`, `Cat-main/` | แบบฝึกหัด เว็บแอป PHP/MySQL และไฟล์สคีมา SQL |
| `docs/` | Architecture Decision Records (ADRs) และภาพหน้าจอ |
| [docs/adr/README.md](docs/adr/README.md) | ดัชนี ADR |
