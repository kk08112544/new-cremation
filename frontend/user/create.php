<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
} else if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'MainAdmin') {
    header("Location: /frontend/dashboard/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <script src="/js/disable-devtools.js"></script>
    <!-- flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>
    <style>
    /* ================= LAYOUT (responsive) — แพตเทิร์นเดียวกับ user.php ================= */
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
    .form-container {
        box-sizing: border-box;
        background: #fff;
        padding: 40px;
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        /* .content ให้ระยะบนแล้ว */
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
        min-width: 0;
        /* กัน flex item ล้นกรอบบนจอแคบ */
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
        box-sizing: border-box;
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
        box-sizing: border-box;
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .input-error {
        border: 1px solid red !important;
    }

    /* Modal CSS */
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

        /* ช่องที่เคยอยู่คู่กัน (row) ให้เรียงลงเป็นแนวตั้ง */
        .form-group.row {
            flex-direction: column;
            gap: 0;
        }

        .form-group.row .field {
            margin-bottom: 15px;
        }

        .form-group.row .field:last-child {
            margin-bottom: 0;
        }

        .form-container h2 {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 22px 16px;
            border-radius: 8px;
        }

        /* font-size >= 16px กัน iOS Safari ซูมอัตโนมัติตอนกดในช่องกรอก */
        .form-group input,
        .form-group select {
            font-size: 16px;
        }

        .btn-submit {
            font-size: 16px;
        }
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <div class="content">
        <div class="form-container">
            <h2>สร้างผู้ใช้</h2>

            <form action="/backend/function/user/create/createUser.php" method="POST" enctype="multipart/form-data"
                onsubmit="return validateForm();">
                <div class="form-group row">
                    <div class="field">
                        <label for="titleSelect">คำนำหน้า</label>
                        <select id="titleSelect" onchange="this.setCustomValidity(''); toggleOtherTitle(this)" required
                            oninvalid="this.setCustomValidity('กรุณาเลือกคำนำหน้า')">
                            <option value="">-- เลือกคำนำหน้า --</option>
                            <option value="นาย">นาย</option>
                            <option value="นางสาว">นางสาว</option>
                            <option value="นาง">นาง</option>
                            <option value="other">อื่นๆ</option>
                        </select>
                    </div>
                    <div class="field" id="otherTitleBox" style="display:none;">
                        <label for="otherTitle">ระบุคำนำหน้า</label>
                        <input type="text" id="otherTitle" placeholder="กรอกคำนำหน้า"
                            oninvalid="this.setCustomValidity('กรุณากรอกคำนำหน้าอื่นๆ นอกจากที่ระบุ')"
                            oninput="this.setCustomValidity('')">
                        <small id="titleError" style="color:red;display:none"></small>
                    </div>
                    <input type="hidden" name="title" id="titleHidden">
                </div>
                <div class="form-group row">

                    <div class="field">
                        <label for="firstName">ชื่อ</label>
                        <input type="text" id="firstName" name="firstName" placeholder="ชื่อ" required
                            oninvalid="this.setCustomValidity('กรุณากรอกชื่อ')" oninput="this.setCustomValidity('')">
                        <small id="firstNameError" style="color:red;display:none"></small>
                    </div>


                    <div class="field">
                        <label for="lastName">นามสกุล</label>
                        <input type="text" id="lastName" name="lastName" placeholder="นามสกุล" required
                            oninvalid="this.setCustomValidity('กรุณากรอกนามสกุล')" oninput="this.setCustomValidity('')">
                        <small id="lastNameError" style="color:red;display:none"></small>
                    </div>
                </div>
                <small id="fullNameError" style="color:blue;display:none"></small>

                <div class="form-group row">

                    <div class="field">
                        <label for="idCard">เลขบัตรประชาชน</label>
                        <input type="text" id="idCard" name="idCard" placeholder="เลขบัตรประชาชน" maxlength='13'
                            inputmode="numeric" required
                            oninvalid="this.setCustomValidity('กรุณากรอกเลขบัตรประชาชน 13 หลัก')"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')">
                        <small id="idCardError" style="color:red;display:none"></small>
                    </div>

                    <div class="field">
                        <label for="phoneNumber">เบอร์โทรศัพท์มือถือ</label>
                        <input type="text" id="phoneNumber" name="phoneNumber" maxlength="10" inputmode="numeric"
                            pattern="[0-9]{10}"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')"
                            oninvalid="this.setCustomValidity('กรุณากรอกเบอร์โทรศัพท์มือถือ 10 หลัก')"
                            placeholder="เบอร์โทรศัพท์มือถือ" required>
                        <small id="phoneNumberError" style="color:red;display:none"></small>
                    </div>
                </div>
                <div class="form-group row">

                    <div class="field">
                        <label for="dateOfBirth">วันเดือนปีเกิด</label>
                        <input type="text" id="dateOfBirth" name="dateOfBirth" placeholder="วันเกิด" readonly required>
                        <small id="dobError" style="color:red;display:none"></small>
                    </div>
                    <div class="field">

                        <label for="sex">เพศ</label>
                        <select name="sex" id='sex' required oninvalid="this.setCustomValidity('กรุณาเลือกเพศ')"
                            onchange="this.setCustomValidity('')">
                            <option value="">-- เพศ --</option>
                            <option value="male">ชาย</option>
                            <option value="female">หญิง</option>
                        </select>
                    </div>

                </div>
                <div class="form-group row">

                    <div class="field">
                        <label for="govType">ประเภทเจ้าหน้าที่รัฐ</label>
                        <select name="govType" id="govType" required
                            oninvalid="this.setCustomValidity('กรุณาเลือกประเภทเจ้าหน้าที่รัฐ')"
                            onchange="this.setCustomValidity('')">
                            <option value="">-- ประเภทเจ้าหน้าที่รัฐ --</option>
                            <option value="ข้าราชการ">ข้าราชการ</option>
                            <option value="ลูกจ้างประจำ">ลูกจ้างประจำ</option>
                            <option value="พนักงานราชการ">พนักงานราชการ</option>
                            <option value="ลูกจ้างบำเหน็จรายเดือน">ลูกจ้างบำเหน็จรายเดือน</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="phoneOffice">เบอร์โต๊ะทำงาน</label>
                        <input type="text" name="phoneOffice" placeholder="เบอร์โต๊ะทำงาน" maxlength='4'
                            pattern="[0-9]{4}" inputmode="numeric"
                            oninvalid="this.setCustomValidity('กรุณากรอกเบอร์โต๊ะทำงาน 4 หลัก')"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')" required>

                    </div>
                </div>
                <button type="submit" class="btn-submit">เพิ่มผู้ใช้</button>
            </form>
        </div>
    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script>
const dateInput = document.getElementById('dateOfBirth');

dateInput.addEventListener('change', function() {
    if (this.value) {
        const date = new Date(this.value);
        const buddhistYear = date.getFullYear(); // แปลงเป็น พ.ศ.
        yearInput.value = buddhistYear;
    } else {
        yearInput.value = '';
    }
});


const today = new Date();
const minYear = (today.getFullYear() - 49); // อายุ 59
const maxYear = (today.getFullYear() - 18); // อายุ 18

const fp = flatpickr("#dateOfBirth", {
    locale: "th",
    dateFormat: "Y-m-d", // ค่าจริง (ค.ศ.)
    altInput: true,
    altFormat: "d/m/Y", // เราคุมเป็น พ.ศ. เอง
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
        const dob = document.getElementById("dateOfBirth");

        const error = document.getElementById("dobError");

        instance.altInput.classList.remove("input-error");
        error.style.display = "none";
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

const birthInput = document.getElementById('dateOfBirth');

function thaiToCE(dateStr) {
    const [y, m, d] = dateStr.split("-");
    let year = parseInt(y, 10);

    return new Date(`${year}-${m}-${d}T00:00:00`);
}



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

            // ⭐ ถ้ามากกว่า maxDate → บังคับเป็น maxYear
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



function parseBE(str) {
    const [day, month, year] = str.split("/");
    if (!day || !month || !year) return null;

    const yBE = parseInt(year, 10);
    const yCE = yBE - 543; // ⭐ แปลงเป็น ค.ศ.

    return new Date(yCE, month - 1, day);
}
</script>

<script>
function toggleOtherTitle(select) {
    const otherBox = document.getElementById("otherTitleBox");
    const otherInput = document.getElementById("otherTitle");
    const hiddenInput = document.getElementById("titleHidden");

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
        hiddenInput.value = ""; // รอผู้ใช้พิมพ์
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
        hiddenInput.value = select.value; // นาย / นาง / นางสาว
    }
}

// อัปเดต hidden input ตอนพิมพ์ "อื่นๆ"
document.getElementById("otherTitle").addEventListener("input", function() {
    document.getElementById("titleHidden").value = this.value;
});
</script>
<script>
let isIdCardDuplicate = false;

let isPhoneNumberDuplicate = false;
let isFullNameDuplicate = false;
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const idCardInput = document.getElementById('idCard');
    const idCardError = document.getElementById('idCardError');

    if (!idCardInput) return;

    let debounceIdCard = null;

    idCardInput.addEventListener('input', () => {
        const idCard = idCardInput.value.trim();

        idCardError.style.display = 'none';
        idCardInput.style.borderColor = '#ccc';

        clearTimeout(debounceIdCard);

        debounceIdCard = setTimeout(() => {
            fetch(
                    `/backend/function/user/check/check_idCard.php?idCard=${encodeURIComponent(idCard)}`
                )
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        isIdCardDuplicate = true;

                        idCardError.innerText = data.message;
                        idCardError.style.display = 'block';
                        idCardInput.style.borderColor = 'red';
                    } else {
                        isIdCardDuplicate = false;
                        idCardInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const phoneNumberInput = document.getElementById('phoneNumber');
    const phoneNumberError = document.getElementById('phoneNumberError');

    if (!phoneNumberInput) return;

    let debouncePhoneNumber = null;

    phoneNumberInput.addEventListener('input', () => {
        const phoneNumber = phoneNumberInput.value.trim();

        phoneNumberError.style.display = 'none';
        phoneNumberInput.style.borderColor = '#ccc';

        clearTimeout(debouncePhoneNumber);

        debouncePhoneNumber = setTimeout(() => {
            fetch(
                    `/backend/function/user/check/check_phoneNumber.php?phoneNumber=${encodeURIComponent(phoneNumber)}`
                )
                .then(res => res.json())
                .then(data => {
                    if (data.exists) {
                        isPhoneNumberDuplicate = true;

                        phoneNumberError.innerText = data.message;
                        phoneNumberError.style.display = 'block';
                        phoneNumberInput.style.borderColor = 'red';
                    } else {
                        isPhoneNumberDuplicate = false;
                        phoneNumberInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
</script>


<script>
let debounceFullname = null;

const firstNameInput = document.getElementById('firstName');
const lastNameInput = document.getElementById('lastName');
const fullNameError = document.getElementById('fullNameError');

function checkFullNameDuplicate() {
    const firstName = firstNameInput.value.trim();
    const lastName = lastNameInput.value.trim();

    const firstNameError = document.getElementById("firstNameError");
    const lastNameError = document.getElementById("lastNameError");

    // ⭐ ถ้ามี error อยู่แล้ว ไม่ต้องเช็ค fullname
    if (
        firstNameError.style.display === "block" ||
        lastNameError.style.display === "block"
    ) {
        fullNameError.style.display = "none";
        return;
    }

    fullNameError.style.display = 'none';
    firstNameInput.style.borderColor = '#ccc';
    lastNameInput.style.borderColor = '#ccc';

    if (!firstName || !lastName) return;

    clearTimeout(debounceFullname);

    debounceFullname = setTimeout(() => {
        fetch(
                `/backend/function/user/check/check_fullname.php?firstName=${encodeURIComponent(firstName)}&lastName=${encodeURIComponent(lastName)}`
            )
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
document.addEventListener("DOMContentLoaded", function() {

    const dob = document.getElementById("dateOfBirth");
    const error = document.getElementById("dobError");

    if (!dob) return;

    dob.addEventListener("change", function() {
        this.classList.remove("input-error");
        error.style.display = "none";
    });

});
</script>

<script>
function checkAdminName() {

    const titleSelect = document.getElementById("titleSelect").value;
    const otherTitle = document.getElementById("otherTitle");
    const firstName = document.getElementById("firstName");
    const lastName = document.getElementById("lastName");

    const titleError = document.getElementById("titleError");
    const firstNameError = document.getElementById("firstNameError");
    const lastNameError = document.getElementById("lastNameError");

    let isInvalid = false;

    // reset
    [otherTitle, firstName, lastName].forEach(el => {
        el.classList.remove("input-error");
    });

    [titleError, firstNameError, lastNameError].forEach(el => {
        el.style.display = "none";
    });

    // check other title
    if (titleSelect === "other" && otherTitle.value.trim() === "แอดมินหลัก") {

        otherTitle.classList.add("input-error");
        titleError.innerText = "คำนำหน้าไม่สามารถเป็นแอดมินหลักได้";
        titleError.style.display = "block";
        isInvalid = true;

    }

    // check firstname
    if (firstName.value.trim() === "แอดมินหลัก") {

        firstName.classList.add("input-error");
        firstNameError.innerText = "ชื่อไม่สามารถเป็นแอดมินหลักได้";
        firstNameError.style.display = "block";
        isInvalid = true;

    }

    // check lastname
    if (lastName.value.trim() === "แอดมินหลัก") {

        lastName.classList.add("input-error");
        lastNameError.innerText = "นามสกุลไม่สามารถเป็นแอดมินหลักได้";
        lastNameError.style.display = "block";
        isInvalid = true;

    }

    return !isInvalid;

}
document.addEventListener("DOMContentLoaded", function() {

    document.getElementById("otherTitle").addEventListener("input", checkAdminName);
    document.getElementById("firstName").addEventListener("input", checkAdminName);
    document.getElementById("lastName").addEventListener("input", checkAdminName);

});

function validateForm() {


    if (!checkAdminName()) {
        return false;
    }

    const idCard = document.getElementById("idCard").value.trim();
    const phoneNumber = document.getElementById("phoneNumber").value.trim();


    const govType = document.querySelector("[name='govType']").value;
    const phoneOffice = document.querySelector("[name='phoneOffice']").value.trim();


    const dob = document.getElementById("dateOfBirth");
    const error = document.getElementById("dobError");

    if (dob.value.trim() === "") {

        error.innerText = "กรุณาเลือกวันเดือนปีเกิด";
        error.style.display = "block";

        if (dob._flatpickr) {
            dob._flatpickr.altInput.classList.add("input-error");
        }

        return false;

    } else {

        error.style.display = "none";

        if (dob._flatpickr) {
            dob._flatpickr.altInput.classList.remove("input-error");
        }
    }
    if (isIdCardDuplicate) {
        document.getElementById('idCard').focus();
        return false; // ❌ block submit
    }

    if (isPhoneNumberDuplicate) {
        document.getElementById('phoneNumber').focus();
        return false; // ❌ block submit
    }



    return true; // ✅ ผ่านทั้งหมด → submit ได้
}
</script>

</html>