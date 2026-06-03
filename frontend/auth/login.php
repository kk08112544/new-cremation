<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>
<?php
session_start();

if (isset($_SESSION['user_id']) && isset($_SESSION['fullname'])) {
    header("Location: /frontend/dashboard/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ระบบฌาปนกิจสงเคราะห์</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        margin: 0;
        min-height: 100vh;
        /* พื้นหลังโทนน้ำเงินกรมท่า สื่อความสุภาพ เป็นทางการ */
        background: linear-gradient(135deg, #1f2d4d 0%, #2c3e60 60%, #3a4f78 100%);
    }

    /* Layout: two columns on desktop, stacked on mobile */
    .page-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 60px;
        padding: 40px;
        flex-wrap: wrap;
    }

    .illustration {
        flex: 1 1 480px;
        max-width: 720px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #fff;
        text-align: center;
    }

    .illustration .brand-logo {
        width: 90px;
        height: 90px;
        object-fit: contain;
        margin-bottom: 18px;
        filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.3));
    }

    .illustration .brand-title {
        font-size: 30px;
        font-weight: 700;
        margin: 0 0 8px;
        letter-spacing: 0.3px;
    }

    .illustration .brand-sub {
        font-size: 16px;
        color: #f0d99b;       /* ทองอ่อน */
        margin: 0 0 24px;
    }

    .bg-image {
        width: 100%;
        max-width: 560px;
        height: auto;
        object-fit: contain;
    }

    .login-container {
        flex: 0 1 400px;
        width: 100%;
        max-width: 400px;
        background: #ffffff;
        padding: 34px 28px;
        border-radius: 14px;
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.3);
        border-top: 4px solid #c9a24b;   /* เส้นทองด้านบน */
    }

    .login-container .login-head {
        text-align: center;
        margin-bottom: 24px;
    }

    .login-container .login-head i {
        font-size: 34px;
        color: #1f2d4d;
        margin-bottom: 10px;
    }

    .login-container h2 {
        text-align: center;
        margin: 0;
        color: #1f2d4d;
        font-size: 24px;
    }

    .login-container .login-head small {
        display: block;
        margin-top: 6px;
        color: #888;
        font-size: 13px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
    }

    .form-group input:focus {
        outline: none;
        border-color: #2c3e60;
        box-shadow: 0 0 0 3px rgba(44, 62, 96, 0.12);
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        background: #1f2d4d;      /* น้ำเงินกรมท่า */
        border: none;
        border-radius: 8px;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: #2c3e60;
    }

    .footer-text {
        text-align: center;
        margin-top: 18px;
        font-size: 13px;
        color: #777;
    }

    .password-group {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #777;
        user-select: none;
    }

    .toggle-password:hover {
        color: #1f2d4d;
    }

    /* 🖥 Large desktop */
    @media (min-width: 1400px) {
        .illustration {
            max-width: 820px;
        }

        .bg-image {
            max-width: 640px;
        }
    }

    /* 💻 Tablet */
    @media (max-width: 1024px) {
        .page-container {
            gap: 40px;
            padding: 30px;
        }

        .illustration {
            flex: 1 1 380px;
        }

        .illustration .brand-title {
            font-size: 26px;
        }

        .bg-image {
            max-width: 440px;
        }
    }

    /* 📱 Mobile — stack vertically, branding on top */
    @media (max-width: 768px) {
        .page-container {
            flex-direction: column;
            gap: 24px;
            padding: 28px 16px;
            justify-content: center;
        }

        .illustration {
            flex: none;
            width: 100%;
            max-width: 100%;
            order: -1;
        }

        .illustration .brand-logo {
            width: 64px;
            height: 64px;
            margin-bottom: 12px;
        }

        .illustration .brand-title {
            font-size: 20px;
        }

        .illustration .brand-sub {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .bg-image {
            max-width: 300px;
        }

        .login-container {
            flex: none;
            padding: 26px 20px;
        }

        .login-container h2 {
            font-size: 20px;
        }
    }

    /* 📱 Small phones */
    @media (max-width: 420px) {
        .page-container {
            padding: 16px;
        }

        .illustration .brand-title {
            font-size: 18px;
        }

        .bg-image {
            max-width: 70%;
        }
    }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="page-container">

        <?php if (isset($_SESSION['error'])): ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "<?= htmlspecialchars($_SESSION['error'], ENT_QUOTES) ?>",
                showConfirmButton: false,
                timer: 3000
            });
        });
        </script>
        <?php unset($_SESSION['error']);?>
        <?php endif; ?>

        <?php if (isset($_SESSION['logout'])): ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "<?= htmlspecialchars($_SESSION['logout'], ENT_QUOTES) ?>",
                showConfirmButton: false,
                timer: 3000
            });
        });
        </script>
        <?php unset($_SESSION['logout']);?>
        <?php
            session_unset();
            session_destroy();
        ?>
        <?php endif; ?>

        <!-- ฝั่งซ้าย: โลโก้ + ชื่อระบบ + รูปประกอบ -->
        <div class="illustration">
            <img src="/public/logo.png" class="brand-logo" alt="โลโก้กรมพัฒนาที่ดิน">
            <h1 class="brand-title">การฌาปนกิจสงเคราะห์กรมพัฒนาที่ดิน</h1>
            <p class="brand-sub">กรมพัฒนาที่ดิน</p>
            <img src="/public/login_officer.png" class="bg-image" alt="ภาพประกอบ">
        </div>

        <!-- ฝั่งขวา: กล่อง login -->
        <div class="login-container">
            <div class="login-head">
                <i class="fa-solid fa-hands-holding-circle"></i>
                <h2>เข้าสู่ระบบ</h2>
                <small>สำหรับเจ้าหน้าที่ผู้ดูแลระบบ</small>
            </div>

            <form action="/backend/function/auth/logindb.php" method="POST">
                <div class="form-group">
                    <input type="text" name="cardPhone" placeholder="บัตรประชาชนหรือหมายเลขโทรศัพท์" required>
                </div>

                <div class="form-group password-group">
                    <input type="password" name="password" id="password" placeholder="รหัสผ่าน" required>
                    <span class="toggle-password" onclick="togglePassword()">👁</span>
                </div>

                <input type="submit" value="เข้าสู่ระบบ" class="btn-login">
            </form>

            <div class="footer-text">© 2025 ระบบฌาปนกิจสงเคราะห์ กรมพัฒนาที่ดิน</div>
        </div>

    </div>

    <script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const type = passwordInput.getAttribute("type");
        passwordInput.setAttribute("type", type === "password" ? "text" : "password");
    }
    </script>
</body>

</html>