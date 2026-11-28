# Practice Portfolio (HTML, JavaScript & PHP)

คลังรวบรวมโปรเจกต์และแบบฝึกหัดพัฒนาเว็บที่เขียนขึ้นเอง (**274 ไฟล์** ทั้ง HTML, JavaScript และ PHP/MySQL) พร้อมหน้าเว็บ Portfolio (`index.html` / `practice-portfolio.html`) สำหรับค้นหา กรองทักษะ และดูโค้ดตัวอย่าง

## การใช้งานในเครื่อง (Local PHP Server)
- ดับเบิลคลิก `start-portfolio.bat` (ต้องมี `php.exe` ในเครื่อง หรืออยู่ใน `e:\Files\htdocs\php\php.exe`)
- หรือรันคำสั่ง:
  ```bash
  php -S 127.0.0.1:8765 portfolio-router.php
  ```

## การ Deploy บนโฮสต์ PHP + MySQL (เช่น InfinityFree)
1. อัปโหลดไฟล์ทั้งหมดขึ้นโฟลเดอร์ `htdocs/` บนโฮสต์
2. Import ไฟล์ `.sql` (เช่น `web101/catbreeds.sql`, `htdocs/practicephp/myweb/users_table.sql`) ผ่าน phpMyAdmin
3. แก้ไขค่าเชื่อมต่อฐานข้อมูล (`$password` / `DB_PASS`) ในไฟล์ `config.php` / `db.php` ที่ถูกแทนที่ด้วย `your_secret_here` ให้ตรงกับฐานข้อมูลบนโฮสต์
