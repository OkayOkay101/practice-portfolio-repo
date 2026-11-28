# Practice Portfolio (HTML, JavaScript & PHP)

คลังรวมแบบฝึกหัดและมินิโปรเจกต์พัฒนาเว็บด้วย HTML, JavaScript และ PHP/MySQL จำนวน 314 ไฟล์ใน Git พร้อมหน้าค้นหาและกรองทักษะ

[English](README.md) · [เว็บจริง (InfinityFree)](http://practice-portfolio.infinityfreeapp.com/) · [ซอร์สโค้ด (GitHub)](https://github.com/OkayOkay101/practice-portfolio-repo)

![ภาพรวมหน้า Portfolio](docs/images/portfolio-overview.png)
![ตัวกรองโปรเจกต์ใน Portfolio](docs/images/portfolio-projects.png)
![แกลเลอรีแบบฝึกหัดใน Portfolio](docs/images/portfolio-gallery.png)

## สิ่งที่ต้องมี

- **รันในเครื่อง:** PHP CLI (`php` ใน `PATH` หรือ `e:\Files\htdocs\php\php.exe`)
- **โฮสต์จริง:** Apache ที่รองรับ `.htaccess`, PHP และ MySQL (ทดสอบแล้วบน InfinityFree)

## การใช้งานในเครื่อง

ดับเบิลคลิก `start-portfolio.bat` หรือรัน PHP Built-in Server จากโฟลเดอร์หลักของโปรเจกต์:

```bash
php -S 127.0.0.1:8765 portfolio-router.php
```

เปิดเบราว์เซอร์ไปที่ [http://127.0.0.1:8765/index.html](http://127.0.0.1:8765/index.html) เพื่อดูรายการโปรเจกต์พร้อมแผง Code & Explanation

## การ Deploy บน InfinityFree

1. อัปโหลดไฟล์ทั้งหมดขึ้นโฟลเดอร์ `htdocs/` บนโฮสต์ (ไม่ต้องอัปโหลด `.git` และไฟล์สำรองในเครื่อง)
2. Import ไฟล์สคีมา SQL (`web101/catbreeds.sql`, `htdocs/practicephp/myweb/users_table.sql`) ผ่าน phpMyAdmin
3. กำหนดค่า `getenv(...)` หรือแทนที่ค่าเริ่มต้น `'your_secret_here'` และ `'YOUR_API_TOKEN'` ให้ตรงกับโฮสต์จริง

## การตั้งค่า

- **รหัสผ่านและโทเคน:** ค่าเชื่อมต่อฐานข้อมูลและ API token ใช้ค่าเริ่มต้น `'your_secret_here'` หรือ `'YOUR_API_TOKEN'` เมื่อไม่ได้ตั้งค่าผ่าน `getenv(...)`
- **การป้องกันไฟล์ผ่านเว็บ:** `.htaccess` ปิดการแสดงรายชื่อโฟลเดอร์ด้วย `Options -Indexes` ตั้ง Security Headers และบล็อกการเข้าถึงไฟล์ที่ขึ้นต้นด้วย `.`, `portfolio-router.php` รวมถึง `.sql`, `.bat`, `.md`, `.log`, `.env`, `.gitignore`, `.bak`, `.swp`

## การตรวจสอบ

- **ไวยากรณ์ PHP:** ตรวจด้วยคำสั่ง `php -l <file>` สำหรับไฟล์ PHP ที่แก้ไข (โปรเจกต์นี้ยังไม่มีชุดทดสอบอัตโนมัติ)
- **ตรวจเว็บจริง:** หน้าหลัก `/` ต้องคืนสถานะ `200 OK` ส่วน `/README.md`, `/STATE.md` และ `/web101/catbreeds.sql` ต้องคืน `403 Forbidden` บน [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/)

## โครงสร้างโปรเจกต์

| เส้นทาง | หน้าที่ |
|---|---|
| `index.html`, `practice-portfolio.html` | หน้าเว็บ Portfolio สำหรับค้นหาและกรองแบบฝึกหัด |
| `portfolio-router.php`, `start-portfolio.bat` | Router สำหรับเซิร์ฟเวอร์ในเครื่องและสคริปต์เปิดพอร์ต `127.0.0.1:8765` |
| `.htaccess` | กฎ Apache สำหรับบล็อกไฟล์อ่อนไหวและเพิ่ม Security Headers |
| `htdocs/`, `web101/`, `Cat-main/` | โฟลเดอร์รวมแบบฝึกหัด เว็บแอป PHP/MySQL และไฟล์ `.sql` |
| [docs/adr/README.md](docs/adr/README.md) | บันทึกการตัดสินใจเชิงสถาปัตยกรรม (ADRs) |
