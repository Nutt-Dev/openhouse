# 🚀 OPEN HOUSE 2026 : Space Odyssey
**ระบบลงทะเบียน เช็กอิน และสะสมแต้มฐานกิจกรรมเปิดบ้านวิชาการ (Open House Management System)**

โปรเจกต์เว็บแอปพลิเคชันแบบ Full-Stack สำหรับบริหารจัดการกิจกรรมเปิดบ้านวิชาการของมหาวิทยาลัย พัฒนาด้วย **Laravel Framework** และ **MySQL** ภายใต้สภาพแวดล้อม **Docker** ออกแบบมาเพื่อรองรับการลงทะเบียนผู้เข้าร่วมงาน การออกบัตรเข้างาน **QR Code Boarding Pass** อัตโนมัติ การสแกนเช็กอินและสะสมแต้มตามฐานกิจกรรมแบบ Real-time ของสตาฟหลายจุดพร้อมกัน รวมถึงหน้า Dashboard สรุปสถิติภาพรวมสำหรับผู้ดูแลระบบ ในดีไซน์ธีมอวกาศที่ทันสมัย (Cosmic Glassmorphism UI)

---

## ✨ ฟีเจอร์หลักของระบบ (Key Features)

### 1. ฝั่งผู้เข้าร่วมงาน (Participant Portal)
* **Landing Page & Mission Guide:** หน้าแรกแสดงรายละเอียดงาน กำหนดการ 3 ขั้นตอนร่วมภารกิจ ฐานกิจกรรมทั้งหมดของแต่ละคณะ และเงื่อนไขการแลกของที่ระลึก
* **Online Registration & Auto E-Ticket:** ระบบลงทะเบียนออนไลน์ที่ดึงข้อมูลคณะและระดับชั้นจากฐานข้อมูลจริง พร้อมสร้างรหัสประจำตัว (`REG-2026-XXXX`) และ **QR Code Boarding Pass** อัตโนมัติ
* **My Space Pass (Participant Dashboard):** หน้าบัตรเข้างานส่วนตัวที่มาพร้อมแถบความคืบหน้าภารกิจ (Gamification) แสดงสถานะฐานกิจกรรมที่เช็กอินแล้วแบบ Real-time และระบบกรองฐานตามหมวดหมู่คณะ
* **Ticket Retrieval & Passenger Login:** ระบบค้นหาบัตรเข้างานจากเบอร์โทรศัพท์/อีเมล และระบบเข้าสู่ระบบด้วย Session เพื่อปกป้องข้อมูลส่วนบุคคล

### 2. ฝั่งเจ้าหน้าที่และผู้ดูแลระบบ (Staff & Admin Terminal)
* **Role-Based Session Authentication:** แยกสิทธิ์การเข้าใช้งาน (Custom Middleware) ระหว่างผู้เข้าร่วมงานกับเจ้าหน้าที่อย่างชัดเจน
* **Real-Time QR Code Scanner:** ระบบเปิดกล้องสแกน QR Code ผ่านเว็บเบราว์เซอร์ (รองรับทั้งกล้องสด อัปโหลดไฟล์ภาพ และกรอกรหัสด้วยมือ) พร้อมระบบหยุดกล้องอัตโนมัติ (Pause/Debounce) และ Pop-up แจ้งเตือนป้องกันการสแกนซ้ำ
* **Multi-Point Check-in:** รองรับทั้งการสแกนเช็กอินเข้างานประตูหลัก (`GATE 01`) และการสแกนเก็บตราประทับประจำฐานกิจกรรมแต่ละคณะ
* **Admin Mission Control Dashboard:** หน้าสรุปสถิติภาพรวมแบบ Real-time ทั้งยอดลงทะเบียน ยอดเข้างานจริง สัดส่วนผู้เข้าร่วมแยกตามประเภท และความหนาแน่นของแต่ละฐานกิจกรรม

---

## 📸 ภาพตัวอย่างหน้าจอระบบ (Screenshots)

| 1. หน้าแรก (Landing Page & กติกาแลกของรางวัล) | 2. หน้าลงทะเบียนเข้าร่วมงาน (Online Registration) |
| :---: | :---: |
| ![Landing Page](docs/screenshots/01-landing.png) | ![Registration Page](docs/screenshots/02-register.png) |

| 3. บัตรเข้างานและภารกิจสะสมแต้ม (My Space Pass) | 4. หน้าค้นหาบัตรเข้างาน (Ticket Retrieval) |
| :---: | :---: |
| ![My Space Pass](docs/screenshots/03-space-pass.png) | ![Search Ticket](docs/screenshots/04-search.png) |

| 5. จุดสแกน QR Code สำหรับสตาฟ (Staff Scanner) | 6. หน้าสรุปสถิติผู้เข้าร่วมงาน (Admin Dashboard) |
| :---: | :---: |
| ![Staff Check-in](docs/screenshots/05-staff-checkin.png) | ![Admin Dashboard](docs/screenshots/06-admin-dashboard.png) |

---

## 🛠️ เทคโนโลยีที่ใช้ (Tech Stack)

* **Backend:** PHP 8.x, Laravel Framework (MVC, Eloquent ORM, Custom Middleware, DB Transactions)
* **Frontend:** HTML5, CSS3 (Custom Cosmic Glassmorphism Theme), Bootstrap 5.3, Vanilla JavaScript (Fetch API)
* **Libraries:** `QRCode.js` (Client-side QR Generation), `html5-qrcode` (Camera QR Scanner), `SweetAlert2` (Interactive Alerts)
* **Database:** MySQL / MariaDB
* **Infrastructure:** Docker & Docker Compose (Shared Database Network Architecture)

---

## 🗄️ โครงสร้างฐานข้อมูล (Database Schema)

ระบบออกแบบโครงสร้างฐานข้อมูลเชิงสัมพันธ์ (Relational Database) จำนวน 6 ตารางหลัก เชื่อมความสัมพันธ์ด้วย Foreign Keys:

1. `faculties` — ข้อมูล Master รายชื่อคณะและหน่วยงาน (`fac_id` เป็น Primary Key 2 หลัก)
2. `educations` — ข้อมูล Master ระดับการศึกษา (`edu_id` เป็น Primary Key 2 หลัก)
3. `stations` — ข้อมูลฐานกิจกรรมแต่ละคณะ (`fac_id` เชื่อมกับ `faculties`)
4. `participants` — ข้อมูลผู้ลงทะเบียนและเวลาเช็กอินเข้างาน (`edu_id`, `interested_fac_id`)
5. `checkin_logs` — ตารางบันทึกประวัติการสแกนเข้าแต่ละฐาน (`unique` ป้องกันการสแกนฐานเดิมซ้ำ)
6. `staff` — ข้อมูลบัญชีผู้ใช้งานและสิทธิ์การปฏิบัติงานของเจ้าหน้าที่ (`admin` / `staff`)

---

## 🎯 จุดเด่นทางเทคนิคและการออกแบบระบบ (Technical Highlights)

* **Race Condition Prevention:** ใช้ `DB::transaction()` ร่วมกับ `lockForUpdate()` ในการสร้างรหัส `ticket_code` (`REG-2026-XXXX`) เพื่อป้องกันรหัสบัตรซ้ำกันกรณีมีผู้ลงทะเบียนพร้อมกันจำนวนมาก
* **N+1 Query Optimization:** ใช้ Eager Loading (`with()`, `withCount()`, `has()`) ในหน้า Dashboard และหน้าฐานกิจกรรม เพื่อลดจำนวนการ Query ฐานข้อมูล
* **Duplicate Scan Protection:** ป้องกันการสแกนเก็บแต้มซ้ำทั้งฝั่ง Frontend (หยุดกล้องชั่วคราวด้วย `pause()` หลังอ่านค่าได้) และฝั่ง Backend (ใช้ `firstOrCreate()` ร่วมกับ Unique Composite Index)
* **Custom String Primary Keys:** ปรับแต่ง Eloquent Model (`$incrementing = false`, `$keyType = 'string'`) เพื่อรองรับรหัส Master แบบ 2 หลัก (`01`, `02`) ได้อย่างแม่นยำ

---

## 🚀 วิธีการติดตั้งและรันโปรเจกต์ (Installation via Docker)

1. **โคลนโปรเจกต์ลงเครื่อง**
   ```bash
   git clone https://github.com/nuttarin-projects/openhouse.git
   cd openhouse
   ```

2. **ตั้งค่าไฟล์ Environment**
   ```bash
   cp .env.example .env
   ```
   *(แก้ไขค่า `DB_HOST`, `DB_DATABASE=openhouse`, `DB_USERNAME` และ `DB_PASSWORD` ในไฟล์ `.env` ให้ตรงกับ Docker ของคุณ)*

3. **รัน Docker Container และติดตั้ง Dependencies**
   ```bash
   docker compose up -d
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   ```

4. **สร้างตารางฐานข้อมูลและเติมข้อมูลเริ่มต้น (Migration & Seeding)**
   ```bash
   docker compose exec app php artisan migrate
   docker compose exec app php artisan db:seed --class=FacultySeeder
   docker compose exec app php artisan db:seed --class=EducationSeeder
   docker compose exec app php artisan db:seed --class=StationSeeder
   docker compose exec app php artisan db:seed --class=StaffSeeder
   ```

5. **เข้าใช้งานผ่านเบราว์เซอร์**
   * หน้าแรก (Landing Page): `http://localhost:8003/`
   * หน้าลงทะเบียน: `http://localhost:8003/register-event`
   * หน้าเข้าสู่ระบบเจ้าหน้าที่: `http://localhost:8003/staff-login`

---

## 🔑 บัญชีทดสอบระบบ (Demo Credentials) 

| บทบาท (Role) | ชื่อผู้ใช้งาน (Username) | รหัสผ่าน (Password) | สิทธิ์การเข้าถึง |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `123456` | จุดสแกน QR Code + Admin Dashboard |
| **Staff** | `staff01` | `123456` | จุดสแกน QR Code ประจำจุดตรวจ |

*(สำหรับฝั่งผู้เข้าร่วมงาน สามารถกดลงทะเบียนใหม่หน้าเว็บเพื่อรับรหัสบัตรและเข้าสู่ระบบได้ทันที)*
