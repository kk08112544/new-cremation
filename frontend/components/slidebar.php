<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="/js/disable-devtools.js"></script>
<?php
// แก้ Notice: เช็คก่อน ค่อยเริ่ม session กัน session_start() ซ้ำ
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
// โฟลเดอร์ปัจจุบัน เช่น /frontend/member/create.php -> "member"
$currentSection = basename(dirname($_SERVER['PHP_SELF']));
?>

<style>
/* ===== SIDEBAR (ธีมฌาปนกิจ: น้ำเงินกรมท่าตัดทอง) ===== */
.sidebar {
    position: fixed;
    top: 64px;                 /* ติดใต้ navbar */
    left: 0;
    width: 240px;
    height: calc(100vh - 64px);
    z-index: 1500;
    overflow-y: auto;
    box-sizing: border-box;
    transition: transform 0.3s ease;

    /* พื้นน้ำเงินเข้มกว่า navbar เล็กน้อย ให้เป็นชุดเดียวกัน */
    background: #172238;
    color: #d8dde8;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
}

/* ===== DESKTOP: ปิด sidebar = เลื่อนออกซ้าย ===== */
.sidebar.collapsed {
    transform: translateX(-240px);
}

/* ===== เมนู ===== */
.sidebar .menu {
    list-style: none;
    margin: 0;
    padding: 8px 0;
}

.sidebar .menu li a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    text-decoration: none;
    font-size: 15px;
    white-space: nowrap;
    color: #d8dde8;
    border-left: 3px solid transparent;   /* ที่ว่างไว้สำหรับแถบ active */
    transition: background 0.2s, color 0.2s, border-color 0.2s;
}

.sidebar .menu li a i {
    width: 20px;
    text-align: center;
    font-size: 16px;
    color: #9fb0cc;
    transition: color 0.2s;
}

/* hover */
.sidebar .menu li a:hover {
    background: rgba(255, 255, 255, 0.06);
    color: #ffffff;
}

.sidebar .menu li a:hover i {
    color: #f0d99b;
}

/* ===== เมนูที่ active: ไฮไลต์ทอง ===== */
.sidebar .menu li a.active {
    background: rgba(201, 162, 75, 0.15);
    color: #f0d99b;
    border-left-color: #c9a24b;     /* แถบทองด้านซ้าย */
    font-weight: 600;
}

.sidebar .menu li a.active i {
    color: #f0d99b;
}

/* ผู้ใช้ด้านบน */
/* .sidebar .user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 18px;
    border-bottom: 1px solid rgba(201, 162, 75, 0.25);
} */


.sidebar .user-info img {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid #c9a24b;      /* กรอบรูปสีทอง */
}

/* .sidebar .user-info span {
    font-size: 14px;
    font-weight: 600;
    color: #ffffff !important;   
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
} */

    .sidebar .user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 18px;
    border-bottom: 1px solid rgba(201, 162, 75, 0.25);
    background: #ffffff;   /* พื้นขาวรองรับตัวอักษรสีดำ */
}

.sidebar .user-info span {
    font-size: 14px;
    font-weight: 600;
    color: #000000 !important;   /* ตัวอักษรสีดำ */
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ===== OVERLAY (ใช้บนมือถือ) ===== */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 64px;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 1400;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.sidebar-overlay.show {
    display: block;
    opacity: 1;
}

/* ===== MOBILE (≤ 768px) ===== */
@media (max-width: 768px) {
    .sidebar {
        /* ซ่อนนอกจอเป็นค่าเริ่มต้น แล้วเลื่อนเข้าด้วย .show */
        transform: translateX(-100%);
        width: 260px;
        box-shadow: 2px 0 12px rgba(0, 0, 0, 0.25);
    }

    .sidebar.show {
        transform: translateX(0);
    }

    /* บนมือถือไม่ใช้ collapsed; ป้องกัน state ค้างจาก JS ฝั่ง desktop */
    .sidebar.collapsed {
        transform: translateX(-100%);
    }

    .sidebar .menu li a {
        padding: 16px 18px;     /* แตะง่ายขึ้นบนมือถือ */
        font-size: 16px;
    }
}
</style>

<aside class="sidebar" id="sidebar">
    <ul class="menu">

        <li class="user-info">
            <img src="/public/user.png" alt="user">
            <span><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?></span>
        </li>

        <li>
            <a href="../../frontend/dashboard/dashboard.php"
               class="<?= $currentSection === 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i>
                <span>แดชบอร์ด</span>
            </a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'MainAdmin'): ?>
        <li>
            <a href="../../frontend/user/user.php"
               class="<?= $currentSection === 'user' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-gear"></i>
                <span>ผู้ใช้ระบบ</span>
            </a>
        </li>
        <?php endif; ?>

        <li>
            <a href="../../frontend/member/member.php"
               class="<?= $currentSection === 'member' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i>
                <span>สมาชิก</span>
            </a>
        </li>

         <li>
            <a href="../../frontend/passMember/passMember.php"
               class="<?= $currentSection === 'passMember' ? 'active' : '' ?>">
                 <i class="fa-solid fa-user-xmark"></i>
                <span>สมาชิกผู้เสียชีวิต</span>
            </a>
        </li>
    </ul>
</aside>