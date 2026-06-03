<?php
// navbar.php ถูก include กลางหน้า (หลัง <!DOCTYPE html> ออกไปแล้ว)
// จึงห้ามเรียก session_start() หรือ header() ที่นี่ → ใช้ session ที่ check_login.php เริ่มไว้แล้ว
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
/* ===== Navbar layout + สีธีมฌาปนกิจ (น้ำเงินกรมท่าตัดทอง) ===== */
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: nowrap;          /* ไม่ตกบรรทัดสอง */
    gap: 10px;
    padding: 0 14px;
    box-sizing: border-box;

    /* โทนสุภาพ เป็นทางการ */
    background: linear-gradient(135deg, #1f2d4d 0%, #2c3e60 100%);
    color: #f5f6f8;
    border-bottom: 3px solid #c9a24b;   /* เส้นทองด้านล่าง ดูสมเกียรติ */
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
}

.navbar .nav-left {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;               /* ให้ลูกย่อ/ตัดข้อความได้ */
    flex: 1 1 auto;             /* ฝั่งซ้ายยืดได้ ฝั่งขวาคงที่ */
    font-weight: 600;
    letter-spacing: 0.3px;
    color: #ffffff;
}

.navbar .nav-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 0 0 auto;             /* ปุ่มฝั่งขวาไม่ถูกบีบ */
}

/* ชื่อระบบ: ตัดด้วย ellipsis ถ้ายาวเกิน ไม่ดันปุ่มฝั่งขวา */
.navbar .brand-text {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    min-width: 0;
}

.navbar .nav-left img {
    height: 36px;
    width: auto;
    flex-shrink: 0;
}

/* ปุ่ม ☰ เปิด/ปิด sidebar */
.navbar .toggle-btn {
    background: transparent;
    border: none;
    color: #f5f6f8;
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
    padding: 6px 10px;
    border-radius: 6px;
    transition: background 0.2s;
    flex-shrink: 0;
}

.navbar .toggle-btn:hover {
    background: rgba(255, 255, 255, 0.12);
}

.navbar .logout-form {
    margin: 0;                  /* ตัด margin default ของ form */
}

/* ชื่อผู้ใช้: โทนทองอ่อน อ่านง่ายบนพื้นเข้ม */
.navbar .fullname-btn {
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    background: rgba(255, 255, 255, 0.10);
    color: #f0d99b;
    border: 1px solid rgba(201, 162, 75, 0.5);
    border-radius: 6px;
    padding: 6px 12px;
    font-weight: 500;
    cursor: default;
    flex-shrink: 0;             /* ไม่ให้ถูกบีบจนหาย */
}

/* ปุ่มออกจากระบบ: โทนแดงอมน้ำตาลสุภาพ */
.navbar .logout-btn {
    background: #a23b3b;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 8px 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    white-space: nowrap;
}

.navbar .logout-btn:hover {
    background: #8a2f2f;
}

/* ===== TABLET (≤ 900px): ย่อชื่อระบบลง ===== */
@media (max-width: 900px) {
    .navbar .nav-left {
        font-size: 15px;
    }
}

/* ===== Mobile (≤ 768px): ย่อให้ทุกอย่างอยู่บนแถบได้ ===== */
@media (max-width: 768px) {
    .navbar {
        padding: 0 10px;
        gap: 6px;
    }

    .navbar .nav-left {
        font-size: 14px;
    }

    .navbar .nav-left img {
        height: 28px;
    }

    .navbar .toggle-btn {
        font-size: 20px;
        padding: 4px 8px;
    }

    .navbar .fullname-btn {
        max-width: 100px;       /* ยังแสดงชื่อ แค่แคบลง */
        font-size: 12px;
        padding: 4px 6px;
    }

    .navbar .logout-btn {
        font-size: 12px;
        padding: 6px 10px;
    }
}

/* ===== Mobile เล็ก (≤ 480px): ซ่อนเฉพาะโลโก้ คงชื่อผู้ใช้ไว้ ===== */
@media (max-width: 480px) {
    .navbar .nav-left {
        font-size: 13px;
    }

    /* ซ่อนเฉพาะโลโก้ เพื่อเว้นที่ให้ชื่อระบบ + ชื่อผู้ใช้ + ปุ่ม logout */
    .navbar .nav-left img {
        display: none;
    }

    .navbar .fullname-btn {
        max-width: 60px;        /* ยังแสดงอยู่ แค่แคบลง ตัดด้วย ... */
        font-size: 11px;
        padding: 4px 6px;
    }
}
</style>

<nav class="navbar">
    <div class="nav-left">
        <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
        <img src='/public/logo.png'>
        <span class="brand-text">การฌาปนกิจสงเคราะห์กรมพัฒนาที่ดิน</span>
    </div>

    <div class="nav-right">
        <button type="text" class="fullname-btn"><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?></button>

        <form action="/backend/function/logout.php" method="POST" class="logout-form">
            <button type="submit" class="logout-btn">ออกจากระบบ</button>
        </form>
    </div>
</nav>

<!-- Overlay ใช้บนมือถือ แตะเพื่อปิด sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const content = document.querySelector('.content');
    const overlay = document.getElementById('sidebarOverlay');

    if (window.innerWidth <= 768) {
        // มือถือ: slide เข้า/ออก พร้อม overlay มืด
        sidebar.classList.toggle('show');
        if (overlay) overlay.classList.toggle('show');
    } else {
        // เดสก์ท็อป: ยุบ/ขยาย แล้ว reflow เนื้อหา
        sidebar.classList.toggle('collapsed');
        if (content) content.classList.toggle('expanded');
    }
}

// รีเซ็ต state ค้างเมื่อข้าม breakpoint (เช่น หมุนจอมือถือ)
window.addEventListener('resize', () => {
    const sidebar = document.getElementById('sidebar');
    const content = document.querySelector('.content');
    const overlay = document.getElementById('sidebarOverlay');

    if (window.innerWidth > 768) {
        sidebar.classList.remove('show');
        if (overlay) overlay.classList.remove('show');
    } else {
        sidebar.classList.remove('collapsed');
        if (content) content.classList.remove('expanded');
    }
});
</script>