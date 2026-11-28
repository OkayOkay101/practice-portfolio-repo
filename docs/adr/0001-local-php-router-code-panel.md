# ADR-0001: Local PHP Router for Non-Intrusive Code & Explanation Panel

- **Status:** Accepted
- **Date:** 2026-11-28

## Context

โปรเจกต์ `practice-portfolio-repo` รวบรวมไฟล์แบบฝึกหัด HTML, CSS, JavaScript และ PHP จำนวนมาก (มากกว่า 270 ไฟล์โค้ด) ผู้ใช้ต้องการเปิดดูแต่ละหน้าในเครื่องพร้อมแผง "Code & Explanation" เพื่อแสดงแท็กเทคนิคที่ใช้และคำอธิบายโค้ด โดยไม่ต้องการแก้ไขไฟล์แบบฝึกหัดต้นฉบับทุกไฟล์บนดิสก์

## Decision

ใช้ `portfolio-router.php` ร่วมกับ PHP Built-in Server (`php -S 127.0.0.1:8765 portfolio-router.php` ผ่าน `start-portfolio.bat`) เพื่อ:
1. ตรวจสอบความปลอดภัยของ path ให้อยู่ภายใน `$docRoot` (`realpath`)
2. ข้ามการแทรกแผงสำหรับ `practice-portfolio.html` และไฟล์ `.js` ที่ถูกโหลดผ่าน `<script>` (`HTTP_SEC_FETCH_DEST !== 'document'`)
3. วิเคราะห์โค้ด (`__pg_analyze_code`) และซ่อนค่าความลับด้วย `__pg_mask_secrets()` ก่อนแทรกแผงคำอธิบายตอนส่ง response

## Alternatives Considered

1. **แก้ไขไฟล์แบบฝึกหัดทุกไฟล์เพื่อฝังแผงคำอธิบายโดยตรง:** ทำซ้ำซ้อน บำรุงรักษายาก และทำให้โค้ดแบบฝึกหัดเดิมปนกับโค้ด UI ของ Portfolio
2. **สร้างไฟล์สำเนาที่ผ่านการ build แยกอีกชุด:** เพิ่มขนาด repo เป็นสองเท่าและต้องคอย sync เมื่อมีการแก้ไฟล์

## Consequences

- **ข้อดี:** ไฟล์แบบฝึกหัดต้นฉบับบนดิสก์ยังคงเดิม 100% และสามารถปิด-เปิดฟีเจอร์คำอธิบายได้จากจุดเดียวใน `portfolio-router.php`
- **ข้อจำกัด:** ฟีเจอร์แทรกแผงทำงานเฉพาะตอนรันผ่าน PHP Built-in Server ในเครื่องเท่านั้น ส่วนบนโฮสต์จริง ([http://practice-portfolio.infinityfreeapp.com/](http://practice-portfolio.infinityfreeapp.com/)) Apache จะเสิร์ฟไฟล์ HTML/PHP โดยตรง และ `.htaccess` จะบล็อกการเข้าถึง `portfolio-router.php` จากภายนอก
