<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
} else if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'MainAdmin') {
    header("Location: /frontend/dashboard/dashboard.php");
    exit;
}

include __DIR__ . '/../../backend/connection/conndb.php';

if (!isset($_GET['id'])) {
    die("Id Not Found");
}

$id = (int)$_GET['id'];

// ==================== Fetch User ====================
$sql = "
SELECT *
FROM users
WHERE id = ?
";

$stmt = sqlsrv_query($conn, $sql, [$id]);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$user = null;
$givers = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    if (!$user) {
        $user = $row;
    }
}
?>
<?php
$defaultTitles = ['นาย', 'นางสาว', 'นาง'];
$isOtherTitle = !in_array($user['title'], $defaultTitles);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Updated Member</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

    <style>
    /* ================= LAYOUT (responsive) ================= */
    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
    }

    .navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        margin: 0 !important;
        z-index: 2000;
    }

    .sidebar {
        position: fixed !important;
        top: 64px;
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);
        z-index: 1500;
        overflow-y: auto;
        transition: transform 0.3s ease;
    }

    .content {
        margin-left: 240px;
        padding: 80px 24px 24px;
        transition: margin-left 0.3s ease;
    }

    .sidebar.collapsed {
        transform: translateX(-240px);
    }

    .content.expanded {
        margin-left: 0;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 64px;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1400;
    }

    /* ================= FORM ================= */
    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 20px;
    }

    .form-container {
        background: #fff;
        padding: 40px;
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-group.row {
        display: flex;
        gap: 15px;
    }

    .form-group.row .field {
        flex: 1;
    }

    .form-group.row input {
        width: 100%;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .form-group input:focus {
        outline: none;
        border-color: #007bff;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #28a745;
        border: none;
        color: #fff;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    .form-group select {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .input-error {
        border: 1px solid red !important;
    }

    .page-container {
        padding: 0px;
        width: 100%;
        max-width: 900px;
    }

    .form-section {
        margin-top: 20px;
    }

    .page-title {
        font-size: 28px;
        color: #34495e;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .header-action {
        width: 100%;
        display: flex;
        justify-content: flex-end;
    }

    .btn-add {
        background: #28a745;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-add:hover {
        background: #218838;
    }

    .btn-edit {
        background: #007bff;
    }

    .btn-del {
        background: #fd7e14;
        color: #fff;
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-cancel {
        background: #dc3545;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-delete {
        color: #dc3545;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 15% auto;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        max-width: 90%;
        text-align: center;
    }

    .modal-actions {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .close {
        float: right;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
    }

    /* ================= MOBILE ================= */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .content {
            margin-left: 0;
            padding: 80px 14px 14px;
        }

        .sidebar-overlay.show {
            display: block;
        }

        .form-container {
            padding: 24px 18px;
        }

        .form-group.row {
            flex-direction: column;
            gap: 0;
        }

        .page-title {
            font-size: 22px;
        }
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <div class="content">
        <div class="form-container">
            <h2>แก้ไขผู้ใช้</h2>
            <form action="/backend/function/user/update/update.php" method="POST" enctype="multipart/form-data"
                onsubmit="return validateForm()">
                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="form-group row">
                    <div class="field">
                        <label for="title_select">คำนำหน้า</label>
                        <select name="title_select" id="title_select" onchange="toggleOtherTitle(this)">
                            <option value="">-- เลือกคำนำหน้า --</option>
                            <option value="นาย" <?= $user['title']=='นาย'?'selected':'' ?>>นาย</option>
                            <option value="นางสาว" <?= $user['title']=='นางสาว'?'selected':'' ?>>นางสาว</option>
                            <option value="นาง" <?= $user['title']=='นาง'?'selected':'' ?>>นาง</option>
                            <option value="other" <?= $isOtherTitle ? 'selected' : '' ?>>อื่นๆ</option>
                        </select>
                    </div>
                    <input type="hidden" name="title" id="title">
                    <div class="field" id="otherTitleBox"
                        style="<?= $isOtherTitle ? 'display:block;' : 'display:none;' ?>">
                        <label for="title_other">ระบุคำนำหน้า</label>
                        <input type="text" name="title_other" id="title_other"
                            value="<?= $isOtherTitle ? htmlspecialchars($user['title']) : '' ?>"
                            placeholder="กรอกคำนำหน้า">
                    </div>
                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="firstName">ชื่อ</label>
                        <input type="text" id="firstName" name="firstName"
                            value="<?= htmlspecialchars($user['firstName']) ?>" placeholder="ชื่อ" required>
                    </div>
                    <div class="field">
                        <label for="lastName">นามสกุล</label>
                        <input type="text" id="lastName" name="lastName"
                            value="<?= htmlspecialchars($user['lastName']) ?>" placeholder="นามสกุล" required>
                    </div>
                </div>
                <small id="fullNameError" style="color:blue;display:none"></small>

                <div class="form-group row">
                    <div class="field">
                        <label for="idCard">เลขบัตรประชาชน</label>
                        <input type="text" id="idCard" name="idCard" value="<?= htmlspecialchars($user['idCard']) ?>"
                            placeholder="เลขบัตรประชาชน" maxlength='13' readonly>
                    </div>
                    <div class="field">
                        <label for="phoneNumber">เบอร์โทรศัพท์มือถือ</label>
                        <input type="text" id="phoneNumber" name="phoneNumber"
                            value="<?= htmlspecialchars($user['phoneNumber']) ?>" placeholder="เบอร์โทรศัพท์มือถือ"
                            readonly>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="dateOfBirth">วันเดือนปีเกิด</label>
                        <input type="text" id="dateOfBirth" name="dateOfBirth" value="<?=
                            !empty($user['dateOfBirth'])
                                ? ($user['dateOfBirth'] instanceof DateTime
                                    ? $user['dateOfBirth']->format('Y-m-d')
                                    : date('Y-m-d', strtotime($user['dateOfBirth'])))
                                : ''
                        ?>" placeholder="วันเกิด" readonly required>
                        <small id="dobError" style="color:red;display:none"></small>
                    </div>
                    <div class="field">
                        <label for="sex">เพศ</label>
                        <select name="sex" id='sex' required>
                            <option value="">-- เพศ --</option>
                            <option value="male" <?= $user['sex']=='male'?'selected':'' ?>>ชาย</option>
                            <option value="female" <?= $user['sex']=='female'?'selected':'' ?>>หญิง</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="govType">ประเภทสมาชิก</label>
                        <select name="govType" required>
                            <option value="">-- ประเภทสมาชิก --</option>
                            <option value="ข้าราชการ" <?= $user['govType']=='ข้าราชการ'?'selected':'' ?>>ข้าราชการ
                            </option>
                            <option value="ลูกจ้างประจำ" <?= $user['govType']=='ลูกจ้างประจำ'?'selected':'' ?>>
                                ลูกจ้างประจำ</option>
                            <option value="พนักงานราชการ" <?= $user['govType']=='พนักงานราชการ'?'selected':'' ?>>
                                พนักงานราชการ</option>
                            <option value="ลูกจ้างบำเหน็จรายเดือน"
                                <?= $user['govType']=='ลูกจ้างบำเหน็จรายเดือน'?'selected':'' ?>>ลูกจ้างบำเหน็จรายเดือน
                            </option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="phoneOffice">เบอร์โต๊ะทำงาน</label>
                        <input type="text" name="phoneOffice" placeholder="เบอร์โต๊ะทำงาน"
                            value="<?= htmlspecialchars($user['phoneOffice']) ?>" maxlength='20' required>
                    </div>
                </div>
                <button type="submit" class="btn-submit">แก้ไขผู้ใช้</button>
            </form>
        </div>
    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script>
const today = new Date();
const maxYear = (today.getFullYear() - 18); // อายุขั้นต่ำ 18

const fp = flatpickr("#dateOfBirth", {
    locale: "th",
    dateFormat: "Y-m-d",   // ค่าจริงที่ส่งไป backend = ค.ศ.
    altInput: true,
    altFormat: "d/m/Y",    // คุมการแสดงผลเป็น พ.ศ. เอง
    maxDate: new Date(maxYear, 11, 31),
    clickOpens: true,
    allowInput: false,
    disableMobile: true,

    onReady(_, __, fp) {
        updateCalendarYearToBE(fp);
        if (fp.selectedDates.length) {
            fp.altInput.value = formatBE(fp.selectedDates[0]);
        }
    },

    onOpen(_, __, fp) {
        updateCalendarYearToBE(fp);
    },

    onMonthChange(_, __, fp) {
        setTimeout(() => updateCalendarYearToBE(fp), 0);
    },

    onYearChange(_, __, fp) {
        setTimeout(() => updateCalendarYearToBE(fp), 0);
    },

    onChange(selectedDates, dateStr, instance) {
        const error = document.getElementById("dobError");
        instance.altInput.classList.remove("input-error");
        if (error) error.style.display = "none";
        if (!selectedDates.length) return;

        const d = selectedDates[0];
        const day = String(d.getDate()).padStart(2, '0');
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const yearBE = d.getFullYear() + 543;
        instance.altInput.value = `${day}/${month}/${yearBE}`;
        updateCalendarYearToBE(fp);
    }
});

let lastValidDate = null;

// เก็บค่าล่าสุดที่ถูกต้อง
fp.config.onChange.push(function(selectedDates) {
    if (selectedDates.length) {
        lastValidDate = formatBE(selectedDates[0]);
    }
});

// ถ้ามีการลบค่า ให้คืนค่าเดิมทันที
fp.altInput.addEventListener("input", function() {
    if (this.value === "" && lastValidDate) {
        this.value = lastValidDate;
    }
});

// กันปุ่มลบ
fp.altInput.addEventListener("keydown", function(e) {
    if (e.key === "Backspace" || e.key === "Delete") {
        e.preventDefault();
    }
});

function updateCalendarYearToBE(fp) {
    const monthNav = fp.calendarContainer.querySelector(".flatpickr-current-month");
    if (!monthNav) return;

    const yearInput = monthNav.querySelector(".cur-year");
    if (!yearInput) return;

    // ปีสูงสุดจาก flatpickr
    const maxYearBE = fp.config.maxDate ?
        fp.config.maxDate.getFullYear() + 543 :
        null;

    // แสดงปี พ.ศ.
    yearInput.value = fp.currentYear + 543;

    if (yearInput.dataset.bound) return;
    yearInput.dataset.bound = "true";

    let typingTimer = null;

    yearInput.addEventListener("input", function() {
        clearTimeout(typingTimer);

        typingTimer = setTimeout(() => {
            let beYear = parseInt(this.value, 10);
            if (isNaN(beYear)) return;
            if (this.value.length !== 4) return;

            // ถ้ามากกว่า maxDate → บังคับเป็น maxYear
            if (maxYearBE && beYear > maxYearBE) {
                beYear = maxYearBE;
            }

            // แปลง พ.ศ. → ค.ศ.
            let ceYear = beYear > 2400 ? beYear - 543 : beYear;

            fp.changeYear(ceYear);
            this.value = beYear;
        }, 300);
    });
}

function formatBE(date) {
    return `${String(date.getDate()).padStart(2,"0")}/` +
        `${String(date.getMonth()+1).padStart(2,"0")}/` +
        `${date.getFullYear()+543}`;
}
</script>

<script>
function toggleOtherTitle(select) {
    const otherBox = document.getElementById('otherTitleBox');
    const titleHidden = document.getElementById('title');
    const otherInput = document.getElementById('title_other');

    if (select.value === 'other') {
        otherBox.style.display = 'block';
        titleHidden.value = otherInput.value;
    } else {
        otherBox.style.display = 'none';
        titleHidden.value = select.value;
    }
}

document.getElementById('title_other')?.addEventListener('input', function() {
    document.getElementById('title').value = this.value;
});

document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('title_select');
    toggleOtherTitle(select);
});
</script>

<script>
let isFullNameDuplicate = false;
let debounceFullname = null;

const firstNameInput = document.getElementById('firstName');
const lastNameInput = document.getElementById('lastName');
const fullNameError = document.getElementById('fullNameError');

function checkFullNameDuplicate() {
    const firstName = firstNameInput.value.trim();
    const lastName = lastNameInput.value.trim();

    fullNameError.style.display = 'none';
    firstNameInput.style.borderColor = '#ccc';
    lastNameInput.style.borderColor = '#ccc';

    if (!firstName || !lastName) return;

    clearTimeout(debounceFullname);
    debounceFullname = setTimeout(() => {
        fetch(`/backend/function/member/check/check_fullname.php?firstName=${encodeURIComponent(firstName)}&lastName=${encodeURIComponent(lastName)}`)
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    isFullNameDuplicate = true;
                    fullNameError.innerText = data.message;
                    fullNameError.style.display = 'block';
                    firstNameInput.style.borderColor = 'blue';
                    lastNameInput.style.borderColor = 'blue';
                } else {
                    isFullNameDuplicate = false;
                    fullNameError.style.display = 'none';
                    firstNameInput.style.borderColor = 'green';
                    lastNameInput.style.borderColor = 'green';
                }
            })
            .catch(() => console.error('เช็คชื่อ-นามสกุลไม่สำเร็จ'));
    }, 400);
}

firstNameInput.addEventListener('input', checkFullNameDuplicate);
lastNameInput.addEventListener('input', checkFullNameDuplicate);
</script>

<script>
function validateForm() {
    const dob = document.getElementById("dateOfBirth");
    const error = document.getElementById("dobError");

    if (dob.value.trim() === "") {
        if (error) {
            error.innerText = "กรุณาเลือกวันเดือนปีเกิด";
            error.style.display = "block";
        }
        if (dob._flatpickr) {
            dob._flatpickr.altInput.classList.add("input-error");
        }
        return false;
    } else {
        if (error) error.style.display = "none";
        if (dob._flatpickr) {
            dob._flatpickr.altInput.classList.remove("input-error");
        }
    }

    return true;
}
</script>

</html>