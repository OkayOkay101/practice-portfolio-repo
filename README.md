# Practice Portfolio (HTML, JavaScript & PHP)

คลังรวบรวมโปรเจกต์และแบบฝึกหัดพัฒนาเว็บที่เขียนขึ้นเอง (**314 ไฟล์ใน Git** — ประกอบด้วย PHP 183 ไฟล์, HTML 90 ไฟล์, JS 2 ไฟล์, CSS 1 ไฟล์, SQL 7 ไฟล์ และไฟล์ประกอบอื่น ๆ) พร้อมหน้าเว็บ Portfolio (`index.html` / `practice-portfolio.html`) สำหรับค้นหา กรองทักษะ และดูโค้ดตัวอย่าง

- **Live Demo (InfinityFree):** [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/)
- **Repository (GitHub):** [https://github.com/OkayOkay101/practice-portfolio-repo](https://github.com/OkayOkay101/practice-portfolio-repo)

## โครงสร้างโปรเจกต์

| เส้นทาง / ไฟล์ | หน้าที่ |
|---|---|
| `index.html`, `practice-portfolio.html` | หน้าเว็บ Portfolio Dashboard สำหรับค้นหาและกรองโปรเจกต์/แบบฝึกหัด |
| `portfolio-router.php` | Router สำหรับ PHP Built-in Server เพื่อแทรกแผง "Code & Explanation" แบบไม่แก้ไฟล์ต้นฉบับ |
| `start-portfolio.bat` | สคริปต์เปิดเซิร์ฟเวอร์ในเครื่อง (`127.0.0.1:8765`) และเปิดเบราว์เซอร์อัตโนมัติ |
| `.htaccess` | กฎ Apache บนโฮสต์จริง: ปิด directory listing (`Options -Indexes`), บล็อกไฟล์อ่อนไหว, และตั้ง Security Headers |
| `htdocs/` | โฟลเดอร์รวมแบบฝึกหัดและโปรเจกต์ย่อย (`practicehtml`, `practicephp`, `2567webapp`, `array3`, `Project101`, `Project102`, ฯลฯ) |
| `web101/`, `Cat-main/` | โปรเจกต์เว็บและฐานข้อมูลตัวอย่าง (เช่น `web101/catbreeds.sql`) |
| `docs/adr/` | [Architecture Decision Records (ADRs)](docs/adr/README.md) บันทึกเหตุผลและข้อแลกเปลี่ยนของการตัดสินใจเชิงสถาปัตยกรรม |

## การใช้งานในเครื่อง (Local PHP Server)

- ดับเบิลคลิก `start-portfolio.bat` (รองรับ `php.exe` ใน `PATH` หรือ `e:\Files\htdocs\php\php.exe`)
- หรือรันคำสั่ง:
  ```bash
  php -S 127.0.0.1:8765 portfolio-router.php
  ```
  แล้วเปิด [http://127.0.0.1:8765/index.html](http://127.0.0.1:8765/index.html)

## การ Deploy บนโฮสต์ PHP + MySQL (InfinityFree)

เว็บจริงถูก Deploy อยู่ที่ [http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/)

1. อัปโหลดไฟล์ทั้งหมดขึ้นโฟลเดอร์ `htdocs/` บนโฮสต์ (ไม่ต้องอัปโหลดไฟล์สำหรับ dev อย่าง `.git` หรือไฟล์สำรอง)
2. Import ไฟล์ `.sql` (เช่น `web101/catbreeds.sql`, `htdocs/practicephp/myweb/users_table.sql`) ผ่าน phpMyAdmin
3. ตั้งค่าเชื่อมต่อฐานข้อมูลและ API token ที่ถูกแทนที่ด้วย `getenv(...)` / `'your_secret_here'` / `'YOUR_API_TOKEN'` ให้ตรงกับสภาพแวดล้อมบนโฮสต์
4. ตรวจสอบว่า `.htaccess` ทำงานบนโฮสต์จริง (เช่น `/README.md`, `/STATE.md`, `/web101/catbreeds.sql` ต้องคืน `403 Forbidden`)

## เอกสารการตัดสินใจเชิงสถาปัตยกรรม (ADRs)

ดูรายละเอียดเพิ่มเติมได้ที่ [docs/adr/README.md](docs/adr/README.md):
- [ADR-0001: Local PHP Router for Non-Intrusive Code & Explanation Panel](docs/adr/0001-local-php-router-code-panel.md)
- [ADR-0002: Security Hardening & `.htaccess` Access Control for InfinityFree](docs/adr/0002-security-hardening-and-infinityfree-htaccess.md)
