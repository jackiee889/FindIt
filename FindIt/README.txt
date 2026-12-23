FINDIT - ระบบแจ้งของหายและแจ้งพบสิ่งของ
=====================================

สิ่งที่ต้องมี:
- XAMPP (Apache และ MySQL)
- PHP 8 ขึ้นไป แนะนำ
- phpMyAdmin

วิธีติดตั้ง:
1. แตกไฟล์ FindIt.zip
2. นำโฟลเดอร์ FindIt ไปไว้ที่ C:\xampp\htdocs\
3. เปิด XAMPP แล้ว Start Apache และ MySQL
4. เข้า http://localhost/phpmyadmin
5. เลือก Import แล้วนำเข้า schema.sql ก่อน
6. นำเข้า data.sql เป็นลำดับที่สอง
7. ตรวจสอบ includes/db.php ให้ username/password ตรงกับ MySQL
   ค่าเริ่มต้นคือ username=root และ password ว่าง
8. เปิด http://localhost/FindIt/

หน้าที่มี:
- index.php: หน้าแรกและค้นหารายการ
- report.php: แจ้งของหายหรือแจ้งพบ
- claim.php: ส่งข้อมูลเพิ่มเติมเกี่ยวกับรายการ
- admin.php: ผู้ดูแลค้นหา กรอง เปลี่ยนสถานะ และลบรายการ
- edit.php: แก้ไขข้อมูลรายการ
- includes/db.php: เชื่อมต่อฐานข้อมูลด้วย PDO
- includes/data.php: ฟังก์ชันจัดการข้อมูล

ตารางฐานข้อมูล 4 ตาราง:
- users
- items
- claims
- categories

ความปลอดภัย:
- คำสั่ง SQL ที่รับค่าจากผู้ใช้ใช้ Prepared Statement
- แสดงผลข้อความผ่าน htmlspecialchars()
- ตรวจสอบชนิดรายการและสถานะด้วย allowlist

ข้อควรทราบ:
- admin.php เป็นหน้าสาธิตสำหรับงานเรียน ยังไม่มีระบบล็อกอิน/กำหนดสิทธิ์
  ห้ามนำขึ้นใช้งานจริงบนอินเทอร์เน็ตจนกว่าจะเพิ่มระบบยืนยันตัวตนและสิทธิ์ผู้ดูแล
- ตัวอย่างนี้ใช้ข้อมูลจำลองสำหรับทดสอบ
