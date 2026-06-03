<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Member</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script> <!-- Thai locale -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js">
    </script>
    <style>
    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
        padding-top: 64px;
        /* ความสูง navbar */
    }

    /* ===== NAVBAR ===== */
    .navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        margin: 0 !important;
        z-index: 2000;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        position: fixed !important;
        top: 64px;
        /* ติดใต้ navbar */
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);

        z-index: 1500;
        overflow-y: auto;
    }

    /* ===== CONTENT ===== */
    .content {
        margin-left: 240px;
        padding-top: 64px;
    }


    .form-container {

        background: #fff;
        padding: 40px;
        width: 100%;
        max-width: 900px;
        margin: 40px auto;
        /* เว้นระยะบน–ล่าง + จัดกลาง */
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
        position: relative;
        /* สำคัญ */
    }

    .form-group.row input {
        width: 100%;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        /* ระยะห่าง label → input */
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



    .logout {
        text-align: center;
        margin-top: 15px;
    }

    .logout a {
        color: #dc3545;
        text-decoration: none;
        font-size: 14px;
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
        }
    }

    .form-group select {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;

    }

    .page-container {
        padding: 0;
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        /* ⭐ จัดกึ่งกลาง */
    }


    .form-section {
        margin-top: 20px;
    }

    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* h2 อยู่ตรงกลาง */
        margin: 20px;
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
        /* ปุ่มไปขวา */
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

    .btn-cancel {
        background: #dc3545;
        /* Bootstrap Red */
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



    .btn-delete {
        color: #dc3545;

    }




    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: #fff;
        padding: 25px;
        width: 100%;
        max-width: 400px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .modal-actions button {
        flex: 1;
        /* ⭐ ทำให้กว้างเท่ากัน */
        padding: 12px;
        font-size: 15px;
        border-radius: 6px;
    }


    .btn-edit {
        background: #0d6efd;
        border: none;
        color: #fff;
        padding: 6px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
        margin-right: 5px;
    }

    .btn-edit:hover {
        background: #0b5ed7;
    }


    .btn-cancel {
        width: 100%;
        padding: 12px;
        background: #cc1306ff;
        border: none;
        color: #fff;
        border-radius: 6px;
        cursor: pointer;
    }

    .giver-card {
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-edit,
    .btn-remove {
        margin-left: auto;
    }

    /* ให้ปุ่มเรียงชิดขวาและติดกัน */
    .btn-remove {
        margin-left: 6px;
    }


    .giver-info {
        font-size: 15px;
        color: #333;
    }

    .giver-info span {
        display: block;
        font-size: 14px;
        color: #555;
    }

    .btn-remove {
        background: #dc3545;
        border: none;
        color: #fff;
        padding: 6px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-remove:hover {
        background: #b02a37;
    }

    .input-error {
        border: 1px solid red !important;
    }

    .dropdown {
        border: 1px solid #ddd;
        max-height: 200px;
        overflow-y: auto;
        background: white;
        position: relative;
        /* เปลี่ยนจาก absolute */
        width: 100%;
        z-index: 999;
    }

    .dropdown div {
        padding: 4px 8px;
        line-height: 1.3;
        cursor: pointer;
    }

    .dropdown div:hover {
        background: #f2f2f2;
    }

    /* ============ RESPONSIVE: DESKTOP / MOBILE ============ */
    @media (max-width: 768px) {

        .form-group.row {
            flex-direction: column;
            gap: 0;
        }

        .form-group.row .field {
            margin-bottom: 15px;
        }

        .form-container {
            padding: 20px;
            margin: 20px auto;
        }

        .page-container {
            padding: 0 12px;
        }

        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .content {
            margin-left: 0;
        }

        .page-title {
            font-size: 22px;
            padding: 8px 12px;
            text-align: center;
        }

        .header-action {
            justify-content: center;
        }

        .form-container>div[style*="display:flex"] {
            flex-direction: column;
        }

        .giver-card {
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn-edit,
        .btn-remove {
            margin-left: 0;
        }

        .flatpickr-calendar {
            max-width: 100%;
        }
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/disable-devtools.js"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
    <br>
    <br>
    <br>

    <div class="page-container">
        <form action="/backend/function/member/create/create.php" method="POST" enctype="multipart/form-data"
            onsubmit="return validateForm()">

            <div class="form-container">

                <h2>สร้างสมาชิก</h2>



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
                </div>
                <!-- hidden input ส่งไป backend -->
                <input type="hidden" name="title" id="titleHidden">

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
                            inputmode="numeric" oninvalid="this.setCustomValidity('กรุณากรอกเลขบัตรประชาชน 13 หลัก')"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')">
                        <small id="idCardError" style="color:red;display:none"></small>
                    </div>
                    <div class="field">
                        <label for="department">สำนัก/กอง/ศูนย์</label>

                        <select id="department" name="department" required>
                            <option value="">-- สำนัก/กอง/ศูนย์ --</option>
                            <?php 
    include __DIR__ . '/../../backend/connection/conndb.php';

    $sql = "SELECT * FROM department WHERE deletedAt IS NULL";
    $stmt = sqlsrv_query($conn, $sql);

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        echo '<option value="'.$row['deptID'].'">'.$row['deptName'].'</option>';
    }
    ?>
                        </select>


                    </div>
                </div>

                <div class="form-group row">

                    <div class="field">

                        <label for="memberCode">รหัสสมาชิก</label>
                        <input type="text" id="memberCode" name="memberCode" placeholder="รหัสสมาชิก"
                            inputmode="numeric" oninvalid="this.setCustomValidity('กรุณากรอกรหัสสมาชิก')"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')" required>
                        <small id="memberIdError" style="color:red; display:none;"></small>

                    </div>
                    <div class="field">

                        <label for="dateOfBirth">วันเกิด</label>
                        <input type="text" id="dateOfBirth" name="dateOfBirth" placeholder="วันเกิด" readonly required>
                        <small id="dobError" style="color:red;display:none"></small>
                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="workingYear">บรรจุเข้ารับราชการกรม</label>
                        <input type="text" id="workingYear" name="workingYear" placeholder="บรรจุเข้ารับราชการกรม"
                            readonly required>
                        <small id="wyError" style="color:red;display:none"></small>

                    </div>
                    <div class="field">

                        <label for="dateofApply">วันที่สมัคร</label>
                        <input type="text" id="dateofApply" name="dateofApply" placeholder="วันที่สมัคร" readonly
                            required>
                        <small id="doaError" style="color:red;display:none"></small>
                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="ageMember">อายุของการเป็นสมาชิก</label>
                        <input type="number" id="ageMember" name="ageMember" placeholder="อายุของการเป็นสมาชิก"
                            readonly>
                    </div>

                    <div class="field">

                        <label for="ageofApply">อายุขณะสมัคร</label>
                        <input type="number" id="ageofApply" name="ageofApply" placeholder="อายุขณะสมัคร" readonly>



                    </div>
                </div>

                <div class="form-group">
                    <label for="address">ที่อยู่</label>
                    <input type="text" name="address" id="address" placeholder="ที่อยู่" required
                        oninvalid="this.setCustomValidity('กรุณากรอกที่อยู่')" oninput="this.setCustomValidity('')">
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="mobilephone">เบอร์โทรศัพท์มือถือ</label>
                        <input type="text" id="mobilephone" name="mobilephone" maxlength="10"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')"
                            oninvalid="this.setCustomValidity('กรุณากรอกเบอร์โทรศัพท์มือถือ 10 หลัก')"
                            pattern="[0-9]{10}" placeholder="เบอร์โทรศัพท์มือถือ">
                        <small id="mobilephoneError" style="color:red;display:none"></small>

                    </div>
                    <div class="field">
                        <label for="telephone">เบอร์โทรศัพท์บ้าน</label>
                        <input type="text" id="telephone" name="telephone" maxlength="9"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('')"
                            oninvalid="this.setCustomValidity('กรุณากรอกเบอร์โทรศัพท์บ้าน 9 หลัก')" pattern="[0-9]{9}"
                            placeholder="เบอร์โทรศัพท์บ้าน">
                        <small id="telephoneError" style="color:red;display:none"></small>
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
                        <option value="สมาชิกนอกราชการ">สมาชิกนอกราชการ </option>
                    </select>
                </div>
                    <div class="field">

                        <label for="depositType">ประเภทการเรียกเก็บ</label>

                        <select name="depositType" id='depositType' required>

                            <option value="">-- ประเภทการเรียกเก็บ --</option>
                            <?php 
                               include __DIR__ . '/../../backend/connection/conndb.php';

                               $sql = "SELECT * FROM depositType WHERE deletedAt IS NULL";

                                 $stmt = sqlsrv_query($conn, $sql);

    if ($stmt) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            ?>
                            <option value="<?= htmlspecialchars($row['id'])?>">
                                <?= htmlspecialchars($row['type']) ?>

                            </option>
                            <?php
        }
    }
                             ?>
                        </select>
                    </div>
                </div>


                <div class="form-group row">
                    <div class="field">


                        <label for="bodyId">ลำดับผู้เสียชีวิต</label>
                        <input type="number" name="bodyId" id="bodyId" placeholder="ลำดับผู้เสียชีวิต">
                        <small id="bodyIdError" style="color:red;display:none"></small>

                    </div>
                    <div class="field">
                        <label for="huswife">สามีภรรยา</label>
                        <input type="text" name="huswife" placeholder="สามีภรรยา">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="sex">เพศ</label>
                        <select name="sex" id='sex' required oninvalid="this.setCustomValidity('กรุณาเลือกเพศ')"
                            onchange="this.setCustomValidity('')">
                            <option value="">-- เพศ --</option>
                            <option value="male">ชาย</option>
                            <option value="female">หญิง</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="mark">หมายเหตุ</label>
                        <input type="text" name="mark" placeholder="หมายเหตุ">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="appFee">เงินค่าสมัคร</label>
                        <input type="number" name="appFee" value='10.00' placeholder="เงินค่าสมัคร" readonly>
                    </div>

                    <div class="field">
                        <label for="advAllowance">เงินสงเคราะห์ล่วงหน้า</label>
                        <input type="number" name="advAllowance" id="advAllowance" value='100.00'
                            placeholder="เงินสงเคราะห์ล่วงหน้า" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>อัปโหลดเอกสาร (PDF, max 2MB)</label>

                    <input type="file" name="file" id="file" accept="application/pdf">
                    <small id="fileError" style="color:red;display:none"></small>
                </div>



            </div>
            <div class="form-container">

                <div class="page-header">
                    <h2 class="page-title" style='text-align:center'>ผู้รับเงินสงเคราะห์
                    </h2>
                    <div class="header-action">
                        <button type="button" id="btnAddGiver" class="btn-add" onclick="openGiverModal()">+
                            เพิ่มผู้รับเงินสงเคราะห์</button>
                    </div>
                </div>

                <div class="form-section" id="giverList">

                </div>

                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button type="reset" class="btn-cancel">ล้างข้อมูล</button>
                    <button type="submit" class="btn-submit">บันทึก</button>
                </div>
            </div>
        </form>

    </div>
    <!-- Giver Modal -->
    <div id="giverModal" class="modal"
        style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div class="modal-content">
            <h3 style="text-align:center;margin-bottom:15px;">เพิ่มหรือแก้ไขผู้รับเงินสงเคราะห์</h3>
            <div class="form-group">
                <label>ระบุคำนำหน้า</label>
                <select id="giverTitleSelect" onchange="toggleOtherTitleGiver(this)">
                    <option value="">-- เลือกคำนำหน้า --</option>
                    <option value="นาย">นาย</option>
                    <option value="นางสาว">นางสาว</option>
                    <option value="นาง">นาง</option>
                    <option value="other">อื่นๆ</option>
                </select>

            </div>

            <div class="form-group">
                <div id="giverOtherTitleBox" style="display:none;">
                    <label>ระบุคำนำหน้า</label>
                    <input type="text" id="giverOtherTitle" placeholder="กรอกคำนำหน้า">
                </div>
            </div>


            <div class="form-group">
                <label>ชื่อ</label>
                <input type="text" name="firstName" id="giverFirstName" placeholder="ชื่อ" required>
            </div>

            <div class="form-group">
                <label>นามสกุล</label>
                <input type="text" name="lastName" id="giverLastName" placeholder="นามสกุล" required>
            </div>

            <div class="form-group">
                <label>ความสัมพันธ์</label>
                <input type="text" name="relation" id="giverRelation" placeholder="เกี่ยวข้อง" required>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-submit" onclick="addGiver()">เพิ่ม หรือแก้ไข</button>
                <button type="button" class="btn-cancel" onclick="closeGiverModal()">ยกเลิก</button>
            </div>
        </div>
    </div>

    <!-- Confirm Delete Modal -->
    <div id="confirmDeleteModal" class="modal">
        <div class="modal-content">
            <h3 style="text-align:center;margin-bottom:15px;">
                ยืนยันการลบ
            </h3>


            <p style="text-align:center;font-size:16px;">
                ต้องการลบผู้รับเงินสงเคราะห์ลำดับที่
                <strong id="deleteIndexText" style="color:red;"></strong>
                ใช่หรือไม่
            </p>

            <div class="modal-actions">
                <button type="button" class="btn-submit" onclick="confirmDelete()">
                    ยืนยัน
                </button>
                <button type="button" class="btn-cancel" onclick="closeConfirmModal()">
                    ยกเลิก
                </button>
            </div>
        </div>
    </div>
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script>
let isMemberIdDuplicate = false;
let isIdCardDuplicate = false;
let isTelephoneDuplicate = false;
let isMobilePhoneDuplicate = false;
let isFileDuplicate = false;
let isFullNameDuplicate = false;
let isBodyIdValid = false; // ❗ global จริง
let isCheckingFile = false;
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {

    const fileInput = document.getElementById('file');
    const fileError = document.getElementById('fileError');

    if (!fileInput) return;

    let debounceFile = null;

    fileInput.addEventListener('change', () => {

        const file = fileInput.files[0];

        fileError.style.display = 'none';
        fileInput.style.borderColor = '#ccc';

        if (!file) return;

        clearTimeout(debounceFile);

        debounceFile = setTimeout(() => {

            const formData = new FormData();
            formData.append("file", file);

            fetch("/backend/function/member/check/check_fileFormat.php", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    isCheckingFile = false;
                    if (!data.success) {

                        isFileDuplicate = true;

                        fileError.innerText = data.message;
                        fileError.style.display = 'block';
                        fileInput.style.borderColor = 'red';

                    } else {

                        isFileDuplicate = false;
                        fileError.style.display = 'none';
                        fileInput.style.borderColor = 'green';

                    }

                });

        }, 400);

    });

});
</script>

<script>
let deleteTarget = null;
let editTarget = null;

/* ===================== MODAL ===================== */
function openGiverModal() {
    document.getElementById('giverModal').style.display = 'flex';
}

function closeGiverModal() {
    document.getElementById('giverModal').style.display = 'none';
    clearGiverForm();
    editTarget = null;
}

function clearGiverForm() {
    document.getElementById('giverTitleSelect').value = '';
    document.getElementById('giverOtherTitle').value = '';
    document.getElementById('giverOtherTitleBox').style.display = 'none';
    document.getElementById('giverFirstName').value = '';
    document.getElementById('giverLastName').value = '';
    document.getElementById('giverRelation').value = '';
}



/* ===================== ADD / EDIT ===================== */
function addGiver() {
    const titleSelect = document.getElementById('giverTitleSelect');
    const otherTitleInput = document.getElementById('giverOtherTitle');

    let title = '';
    if (titleSelect.value === 'other') {
        title = otherTitleInput.value.trim();
    } else {
        title = titleSelect.value;
    }


    const firstName = document.getElementById('giverFirstName').value.trim();
    const lastName = document.getElementById('giverLastName').value.trim();
    const relation = document.getElementById('giverRelation').value.trim();

    if (!firstName || !lastName || !relation) {
        alert('กรุณากรอกข้อมูลให้ครบ');
        return;
    }

    // ✏️ แก้ไข
    if (editTarget) {
        editTarget.querySelector('.giver-info').innerHTML =
            renderGiverInfo(editTarget.dataset.index, title, firstName, lastName, relation);
        closeGiverModal();
        return;
    }

    // ➕ เพิ่มใหม่
    const container = document.getElementById('giverList');
    const index = container.children.length + 1;

    const card = document.createElement('div');
    card.className = 'giver-card';
    card.dataset.index = index;

    card.innerHTML = `
        <div class="giver-info">
            ${renderGiverInfo(index, title, firstName, lastName, relation)}
        </div>
        <button type="button" class="btn-edit" onclick="editGiver(this)">แก้ไข</button>
        <button type="button" class="btn-remove" onclick="removeGiver(this)">ลบ</button>
    `;

    container.appendChild(card);
    closeGiverModal();
}



/* ===================== RENDER ===================== */
function renderGiverInfo(index, title, firstName, lastName, relation) {
    return `
        <strong>${index}. ${title} ${firstName} ${lastName}</strong>
        <span>ความสัมพันธ์: ${relation}</span>

        <input type="hidden" name="giverIndex[]" value="${index}">
        <input type="hidden" name="giverTitle[]" value="${title}">
        <input type="hidden" name="giverFirstName[]" value="${firstName}">
        <input type="hidden" name="giverLastName[]" value="${lastName}">
        <input type="hidden" name="giverRelation[]" value="${relation}">
    `;
}

/* ===================== EDIT ===================== */
function editGiver(btn) {
    editTarget = btn.closest('.giver-card');
    const info = editTarget.querySelector('.giver-info');

    const title = info.querySelector('input[name="giverTitle[]"]').value;
    const firstName = info.querySelector('input[name="giverFirstName[]"]').value;
    const lastName = info.querySelector('input[name="giverLastName[]"]').value;
    const relation = info.querySelector('input[name="giverRelation[]"]').value;

    const titleSelect = document.getElementById('giverTitleSelect');
    const otherTitleBox = document.getElementById('giverOtherTitleBox');
    const otherTitleInput = document.getElementById('giverOtherTitle');

    // ค่า default
    titleSelect.value = '';
    otherTitleInput.value = '';
    otherTitleBox.style.display = 'none';

    // 🔑 เช็คว่าคำนำหน้าอยู่ใน select หรือไม่
    const hasOption = [...titleSelect.options].some(opt => opt.value === title);

    if (hasOption) {
        titleSelect.value = title;
    } else {
        titleSelect.value = 'other';
        otherTitleBox.style.display = 'block';
        otherTitleInput.value = title;
    }

    document.getElementById('giverFirstName').value = firstName;
    document.getElementById('giverLastName').value = lastName;
    document.getElementById('giverRelation').value = relation;

    openGiverModal();
}



/* ===================== DELETE ===================== */
function removeGiver(btn) {
    deleteTarget = btn.closest('.giver-card');

    const index = deleteTarget.dataset.index;
    document.getElementById('deleteIndexText').innerText = index;

    document.getElementById('confirmDeleteModal').style.display = 'flex';
}

function confirmDelete() {
    if (deleteTarget) {
        deleteTarget.remove();
        deleteTarget = null;
        reorderGivers();
        toggleAddButton();
    }
    closeConfirmModal();
}

function closeConfirmModal() {
    document.getElementById('confirmDeleteModal').style.display = 'none';
}

/* ===================== UTIL ===================== */
function reorderGivers() {
    const cards = document.querySelectorAll('.giver-card');
    cards.forEach((card, index) => {
        const info = card.querySelector('.giver-info');
        const title = info.querySelector('input[name="giverTitle[]"]').value;
        const firstName = info.querySelector('input[name="giverFirstName[]"]').value;
        const lastName = info.querySelector('input[name="giverLastName[]"]').value;
        const relation = info.querySelector('input[name="giverRelation[]"]').value;

        card.dataset.index = index + 1;
        info.innerHTML = renderGiverInfo(index + 1, title, firstName, lastName, relation);
    });
}

function toggleAddButton() {
    const btn = document.getElementById('btnAddGiver');
    const count = document.querySelectorAll('.giver-card').length;
    btn.style.display = count >= 4 ? 'none' : 'inline-block';
}


function toggleOtherTitleGiver(select) {
    const otherBox = document.getElementById('giverOtherTitleBox');
    const otherInput = document.getElementById('giverOtherTitle');

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
    }
}
</script>
<script>
const dateInput = document.getElementById('dateOfBirth');

let dateApplyInput;
let ageMemberInput;

window.addEventListener('DOMContentLoaded', () => {
    dateApplyInput = document.getElementById('dateofApply');
    ageMemberInput = document.getElementById('ageMember');

    if (!dateApplyInput || !ageMemberInput) return;

    updateAgeMember();

    dateApplyInput.addEventListener('change', updateAgeMember);
});

function updateAgeMember() {

    if (!birthInput.value || !dateApplyInput.value) {
        ageMemberInput.value = 0;
        return;
    }

    const applyDate = new Date(dateApplyInput.value + 'T00:00:00');
    const today = new Date();

    let years = today.getFullYear() - applyDate.getFullYear();

    const anniversaryThisYear = new Date(
        today.getFullYear(),
        applyDate.getMonth(),
        applyDate.getDate()
    );

    if (today < anniversaryThisYear) {
        years--;
    }

    ageMemberInput.value = years >= 0 ? years : 0;
}


const today = new Date();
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
        updateCalendarYearToBE(fp);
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



const birthInput = document.getElementById('dateOfBirth');
const applyInput = document.getElementById('dateofApply');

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

    const maxYearBE = fp.config.maxDate ?
        fp.config.maxDate.getFullYear() + 543 :
        null;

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

            if (maxYearBE && beYear > maxYearBE) {
                beYear = maxYearBE;
            }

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
    const yCE = yBE - 543;

    return new Date(yCE, month - 1, day);
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    const dateApplyInput = document.getElementById('dateofApply');
    const birthDateInput = document.getElementById('dateOfBirth');
    const ageofApplyInput = document.getElementById('ageofApply');

    function updateAgeApply() {

        if (!birthDateInput.value || !dateApplyInput.value) {
            ageofApplyInput.value = "";
            return;
        }

        const birthDate = new Date(birthDateInput.value + "T00:00:00");
        const applyDate = new Date(dateApplyInput.value + "T00:00:00");

        let age = applyDate.getFullYear() - birthDate.getFullYear();

        const m = applyDate.getMonth() - birthDate.getMonth();

        if (m < 0 || (m === 0 && applyDate.getDate() < birthDate.getDate())) {
            age--;
        }

        ageofApplyInput.value = age;
    }
    birthDateInput.addEventListener('change', updateAgeApply);
    dateApplyInput.addEventListener('change', updateAgeApply);

});
</script>




<script>
document.addEventListener("DOMContentLoaded", function() {

    let workingYearPicker = null;

    const birthInput = document.getElementById("dateOfBirth");
    const workingInput = document.getElementById("workingYear");

    if (!birthInput || !workingInput) return;

    birthInput.addEventListener("change", function() {

        if (!this.value) {

            if (workingYearPicker) {
                workingYearPicker.clear();
                workingYearPicker.destroy();
                workingYearPicker = null;
            }
            workingInput.value = "";
            workingInput.disabled = true;

            if (applyPicker) {
                applyPicker.clear();
                applyPicker.destroy();
                applyPicker = null;
            }
            applyInput.value = "";
            applyInput.disabled = true;

            ageMemberInput.value = "";
            ageApplyInput.value = "";

            return;
        }
        workingInput.disabled = false;
        applyInput.disabled = false;

        const birthDate = new Date(this.value + "T00:00:00");
        const birthYear = birthDate.getFullYear();

        const minDate = new Date(birthYear + 18, 0, 1);
        let maxDate = new Date(birthYear + 49, 11, 31);

        const today = new Date();

        const finalMaxDate = today < maxDate ? today : maxDate;

        if (workingYearPicker) {
            workingYearPicker.destroy();
        }

        workingYearPicker = flatpickr("#workingYear", {
            locale: "th",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            clickOpens: true,
            allowInput: false,
            disableMobile: true,

            minDate: minDate,
            maxDate: finalMaxDate,

            yearSelectorType: "static",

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
                updateCalendarYearToBE(fp);
            },

            onChange(selectedDates, dateStr, fp) {
                const wy = document.getElementById("workingYear");
                const error = document.getElementById("wyError");

                fp.altInput.classList.remove("input-error");
                error.style.display = "none";
                if (!selectedDates.length) return;

                const d = selectedDates[0];

                const day = String(d.getDate()).padStart(2, '0');
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const yearBE = d.getFullYear() + 543;

                fp.altInput.value = `${day}/${month}/${yearBE}`;

                updateCalendarYearToBE(fp);

            }

        });

        function updateCalendarYearToBE(fp) {

            const monthNav = fp.calendarContainer.querySelector(".flatpickr-current-month");
            if (!monthNav) return;

            const yearInput = monthNav.querySelector(".cur-year");
            if (!yearInput) return;

            const minYearBE = minDate.getFullYear() + 543;
            const maxYearBE = finalMaxDate.getFullYear() + 543;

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

                    if (beYear < minYearBE) {
                        beYear = minYearBE;
                    }

                    if (beYear > maxYearBE) {
                        beYear = maxYearBE;
                    }

                    let ceYear = beYear - 543;

                    fp.changeYear(ceYear);

                    this.value = beYear;

                }, 300);

            });

        }

        function formatBE(date) {

            return String(date.getDate()).padStart(2, "0") + "/" +
                String(date.getMonth() + 1).padStart(2, "0") + "/" +
                (date.getFullYear() + 543);

        }

    });

});
</script>
<script>
const birthInputClear = document.getElementById("dateOfBirth");
const applyInputClear = document.getElementById("dateofApply");

birthInputClear.addEventListener("change", function() {
    applyInputClear.value = "";

    if (applyPicker) {
        applyPicker.destroy();
        applyPicker = null;
    }
});

document.addEventListener("DOMContentLoaded", () => {
    const applyInput = document.getElementById('dateofApply');
    if (!applyInput.value) {
        applyInput.value = ``;
    }
});
</script>
<script>
/* รวมการจัดการ "ประเภทเจ้าหน้าที่รัฐ" ไว้ที่เดียว:
   - สมาชิกนอกราชการ : กรอกลำดับผู้เสียชีวิต + เงินสงเคราะห์ล่วงหน้าได้
   - ประเภทอื่น      : ล็อกลำดับผู้เสียชีวิต และบังคับเงินสงเคราะห์ = 100.00 */
document.addEventListener("DOMContentLoaded", () => {
    const govTypeSelect    = document.getElementById("govType");
    const bodyIdInput      = document.getElementById("bodyId");
    const bodyIdError      = document.getElementById("bodyIdError");
    const advAllowanceInput = document.getElementById("advAllowance");

    function onGovTypeChange() {
        const isNonGov = govTypeSelect.value === "สมาชิกนอกราชการ";

        // ลำดับผู้เสียชีวิต (bodyId)
        bodyIdInput.value = ""; // รีเซ็ตทุกครั้งที่เปลี่ยนประเภท
        bodyIdInput.readOnly = !isNonGov;
        bodyIdInput.required = isNonGov;
        if (!isNonGov) {
            isBodyIdValid = false;
            bodyIdInput.style.borderColor = "";
            bodyIdInput.classList.remove("input-error");
            if (bodyIdError) bodyIdError.style.display = "none";
        }

        // เงินสงเคราะห์ล่วงหน้า (advAllowance)
        if (isNonGov) {
            advAllowanceInput.readOnly = false;
        } else {
            advAllowanceInput.value = 100.00;
            advAllowanceInput.readOnly = true;
        }
    }

    onGovTypeChange();
    govTypeSelect.addEventListener("change", onGovTypeChange);
});
</script>

<script>
function toggleOtherTitle(select) {
    const otherBox = document.getElementById("otherTitleBox");
    const otherInput = document.getElementById("otherTitle");
    const hiddenInput = document.getElementById("titleHidden");

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
        hiddenInput.value = otherInput.value;
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
        hiddenInput.value = select.value;
    }
}

document.getElementById("otherTitle").addEventListener("input", function() {
    document.getElementById("titleHidden").value = this.value;
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const memberIdInput = document.getElementById('memberCode');
    const memberIdError = document.getElementById('memberIdError');

    if (!memberIdInput) return;

    let debounceMemberId = null;

    memberIdInput.addEventListener('input', () => {
        const memberId = memberIdInput.value.trim();

        memberIdError.style.display = 'none';
        memberIdInput.style.borderColor = '#ccc';

        clearTimeout(debounceMemberId);

        // ✅ หยุดทันที ถ้าว่าง
        if (!memberId) {
            memberIdError.style.display = 'block';
            memberIdError.innerText = 'กรุณากรอกรหัสสมาชิก';
            memberIdInput.style.border = "1px solid red";
            return; // 🔥 ไม่ต้องยิง fetch
        }

        debounceMemberId = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_member_id.php?memberCode=${encodeURIComponent(memberId)}`
                    )
                .then(res => res.json())
                .then(data => {

                    if (data.message) {
                        isMemberIdDuplicate = true;
                        memberIdError.style.display = 'block';
                        memberIdError.innerText = data.message;
                        memberIdInput.style.border = "1px solid red";
                        return;
                    }

                    if (data.exists) {
                        isMemberIdDuplicate = true;
                        memberIdError.style.display = 'block';
                        memberIdError.innerText =
                            `รหัสซ้ำ ระบบเสนอรหัสใหม่: ${data.nextMemberId}`;
                        memberIdInput.style.border = "1px solid red";
                    } else {
                        isMemberIdDuplicate = false;
                        memberIdError.style.display = 'none';
                        memberIdInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
</script>
<script>
let isCheckingBodyId = false;
let debounceBodyId = null;

document.addEventListener('DOMContentLoaded', function() {
    const bodyIdInput = document.getElementById('bodyId');
    const bodyIdError = document.getElementById('bodyIdError');

    if (!bodyIdInput || !bodyIdError) {
        console.log('❌ ไม่พบ bodyIdInput หรือ bodyIdError');
        return;
    }

    bodyIdInput.addEventListener('input', function() {
        const bodyId = this.value.trim();

        isBodyIdValid = false;
        isCheckingBodyId = true;

        bodyIdError.style.display = 'none';
        this.style.borderColor = '#ccc';

        clearTimeout(debounceBodyId);

        debounceBodyId = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_bodyId.php?bodyId=${encodeURIComponent(bodyId)}`
                )
                .then(res => res.json())
                .then(data => {
                    isCheckingBodyId = false;

                    if (data.exists === false) {
                        isBodyIdValid = false;
                        bodyIdError.innerText = data.message;
                        bodyIdError.style.display = 'block';
                        bodyIdInput.style.borderColor = 'red';
                    } else {
                        isBodyIdValid = true;
                        bodyIdError.style.display = 'none';
                        bodyIdInput.style.borderColor = 'green';
                    }
                })
                .catch(err => console.error(err));
        }, 400);
    });
});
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
                    `/backend/function/member/check/check_idCard.php?idCard=${encodeURIComponent(idCard)}`
                )
                .then(res => res.json())
                .then(data => {

                    if (data.exists) {
                        if (idCard.length == 0) {
                            idCardError.style.display = 'none';
                            idCardInput.style.borderColor = '#ccc';

                        } else {
                            isIdCardDuplicate = true;
                            idCardError.innerText = data.message;
                            idCardError.style.display = 'block';
                            idCardInput.style.borderColor = 'red';
                        }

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
    const telephoneInput = document.getElementById('telephone');
    const telephoneError = document.getElementById('telephoneError');

    if (!telephoneInput) return;

    let debounceTelephone = null;

    telephoneInput.addEventListener('input', () => {
        const telephone = telephoneInput.value.trim();

        telephoneError.style.display = 'none';
        telephoneInput.style.borderColor = '#ccc';

        clearTimeout(debounceTelephone);

        debounceTelephone = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_phoneNumber.php?telephone=${encodeURIComponent(telephone)}`
                )
                .then(res => res.json())
                .then(data => {

                    if (data.exists) {

                        if (telephone.length == 0) {
                            telephoneError.style.display = 'none';
                            telephoneInput.style.borderColor = '#ccc';

                        } else {
                            isTelephoneDuplicate = true;

                            telephoneError.innerText = data.message;
                            telephoneError.style.display = 'block';
                            telephoneInput.style.borderColor = 'red';
                        }
                    } else {
                        isTelephoneDuplicate = false;
                        telephoneInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const mobilephoneInput = document.getElementById('mobilephone');
    const mobilephoneError = document.getElementById('mobilephoneError');

    if (!mobilephoneInput) return;

    let debounceMobilePhone = null;

    mobilephoneInput.addEventListener('input', () => {
        const mobilephone = mobilephoneInput.value.trim();

        mobilephoneError.style.display = 'none';
        mobilephoneInput.style.borderColor = '#ccc';

        clearTimeout(debounceMobilePhone);

        debounceMobilePhone = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_mobilePhone.php?mobilephone=${encodeURIComponent(mobilephone)}`
                )
                .then(res => res.json())
                .then(data => {

                    if (data.exists) {
                        isMobilePhoneDuplicate = true;

                        mobilephoneError.innerText = data.message;
                        mobilephoneError.style.display = 'block';
                        mobilephoneInput.style.borderColor = 'red';
                    } else {
                        isMobilePhoneDuplicate = false;
                        mobilephoneInput.style.borderColor = 'green';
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
                `/backend/function/member/check/check_fullname.php?firstName=${encodeURIComponent(firstName)}&lastName=${encodeURIComponent(lastName)}`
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
let applyPicker = null;

document.addEventListener("DOMContentLoaded", function() {

    const birthInput = document.getElementById("dateOfBirth");
    const workingInput = document.getElementById("workingYear");
    const applyInput = document.getElementById("dateofApply");

    const ageMemberInput = document.getElementById("ageMember");
    const ageApplyInput = document.getElementById("ageofApply");

    if (!birthInput || !workingInput || !applyInput) return;


    function thaiToCE(dateStr) {
        const [y, m, d] = dateStr.split("-");
        return new Date(`${y}-${m}-${d}T00:00:00`);
    }


    birthInput.addEventListener("change", function() {

        if (!this.value) return;

        const birthDate = thaiToCE(this.value);
        const birthYear = birthDate.getFullYear();

        const minWork = new Date(birthYear + 18, 0, 1);
        const maxWork = new Date(birthYear + 49, 11, 31);

        if (workingInput.value) {
            const workDate = thaiToCE(workingInput.value);

            if (workDate < minWork || workDate > maxWork) {

                workingInput.value = "";

                if (applyPicker) {
                    applyPicker.destroy();
                    applyPicker = null;
                }

                applyInput.value = "";
                applyInput.readOnly = true;
                ageMemberInput.value = "";
                ageApplyInput.value = "";
            }
        }

    });


    workingInput.addEventListener("change", function() {
        const oldApplyDate = applyInput.value;

        if (!this.value) {

            if (applyPicker) {
                applyPicker.destroy();
                applyPicker = null;
            }

            applyInput.value = "";
            applyInput.readOnly = true;
            ageApplyInput.value = "";
            return;
        }

        applyInput.readOnly = false;

        if (!birthInput.value) return;

        const workDate = thaiToCE(this.value);
        const birthDate = thaiToCE(birthInput.value);

        const birthYear = birthDate.getFullYear();
        const maxAge49 = new Date(birthYear + 49, 11, 31);

        const today = new Date();
        const finalMaxDate = today < maxAge49 ? today : maxAge49;


        if (applyPicker) {
            applyPicker.destroy();
            applyPicker = null;
        }

        applyInput.value = "";


        applyPicker = flatpickr("#dateofApply", {

            locale: "th",

            dateFormat: "Y-m-d",

            altInput: true,
            altFormat: "d/m/Y",

            minDate: workDate,
            maxDate: finalMaxDate,

            clickOpens: true,
            allowInput: false,
            disableMobile: true,

            onReady(_, __, applyPicker) {
                updateCalendarYearToBE(applyPicker);
                if (applyPicker.altInput) {
                    applyPicker.altInput.readOnly = true;
                }

                if (applyPicker.selectedDates.length) {
                    applyPicker.altInput.value = formatBE(applyPicker.selectedDates[0]);
                }


            },
            onOpen(_, __, fp) {
                updateCalendarYearToBE(fp);
            },


            onMonthChange(_, __, applyPicker) {
                setTimeout(() => updateCalendarYearToBE(applyPicker), 0);
            },

            onYearChange(_, __, applyPicker) {
                updateCalendarYearToBE(applyPicker);
            },


            onChange(selectedDates, dateStr, instance) {
                const doa = document.getElementById("dateofApply");

                const error = document.getElementById("doaError");

                instance.altInput.classList.remove("input-error");
                error.style.display = "none";
                if (!selectedDates.length) return;
                const d = selectedDates[0];

                const day = String(d.getDate()).padStart(2, '0');
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const yearBE = d.getFullYear() + 543;

                instance.altInput.value = `${day}/${month}/${yearBE}`;
                updateCalendarYearToBE(applyPicker);
            }

        });
        applyPicker.set("minDate", workDate);
        applyPicker.set("maxDate", finalMaxDate);
        applyPicker.clear();
        if (oldApplyDate) {
            const applyDate = thaiToCE(oldApplyDate);

            if (applyDate >= workDate) {
                applyPicker.setDate(oldApplyDate, true);
            } else {
                applyInput.value = "";
            }
        }

    });


    function updateCalendarYearToBE(fp) {

        const monthNav = fp.calendarContainer.querySelector(".flatpickr-current-month");
        if (!monthNav) return;

        const yearInput = monthNav.querySelector(".cur-year");
        if (!yearInput) return;

        yearInput.value = fp.currentYear + 543;

        let typingTimer = null;

        yearInput.addEventListener("input", function() {

            clearTimeout(typingTimer);

            typingTimer = setTimeout(() => {

                let beYear = parseInt(this.value, 10);
                if (isNaN(beYear)) return;

                if (this.value.length !== 4) return;

                let ceYear = beYear > 2400 ? beYear - 543 : beYear;

                const workingInput = document.getElementById("workingYear");

                if (workingInput && workingInput.value) {

                    const workDate = thaiToCE(workingInput.value);
                    const workYear = workDate.getFullYear();

                    if (ceYear < workYear) {
                        ceYear = workYear;
                    }

                }

                const currentYear = new Date().getFullYear();

                if (ceYear > currentYear) {
                    ceYear = currentYear;
                }

                if (fp.config.maxDate) {

                    const maxYear = new Date(fp.config.maxDate).getFullYear();

                    if (ceYear > maxYear) {
                        ceYear = maxYear;
                    }

                }

                fp.changeYear(ceYear);

                yearInput.value = ceYear + 543;

            }, 300);

        });

    }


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

    [otherTitle, firstName, lastName].forEach(el => {
        if (el) el.classList.remove("input-error");
    });

    [titleError, firstNameError, lastNameError].forEach(el => {
        if (el) el.style.display = "none";
    });

    if (titleSelect === "other" && otherTitle.value.trim() === "แอดมินหลัก") {

        otherTitle.classList.add("input-error");
        titleError.innerText = "คำนำหน้าไม่สามารถเป็นแอดมินหลักได้";
        titleError.style.display = "block";
        isInvalid = true;

    }

    if (firstName.value.trim() === "แอดมินหลัก") {

        firstName.classList.add("input-error");
        firstNameError.innerText = "ชื่อไม่สามารถเป็นแอดมินหลักได้";
        firstNameError.style.display = "block";
        isInvalid = true;

    }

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

function scrollToError(el) {

    if (!el) return;

    el.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });

    setTimeout(() => {
        el.focus();
    }, 300);

}

function validateForm() {


    const form = document.querySelector("form");
    const firstInvalid = form.querySelector(":invalid");

    if (firstInvalid) {
        scrollToError(firstInvalid);
        return false;
    }
    if (!checkAdminName()) {
        const err = document.querySelector(".input-error");
        scrollToError(err);
        return false;
    }

    const govType = document.getElementById('govType').value;
    const bodyIdInput = document.querySelector('input[name="bodyId"]');
    const bodyId = bodyIdInput.value.trim();
    const idCard = document.getElementById("idCard").value.trim();
    const telephone = document.getElementById("telephone").value.trim();
    const mobilephone = document.getElementById("mobilephone").value.trim();
    const dob = document.getElementById("dateOfBirth");
    const error = document.getElementById("dobError");

    if (dob.value.trim() === "") {

        error.innerText = "กรุณาเลือกวันเดือนปีเกิด";
        error.style.display = "block";

        if (dob._flatpickr) {
            dob._flatpickr.altInput.classList.add("input-error");
            scrollToError(dob._flatpickr.altInput);
        }

        return false;

    } else {

        error.style.display = "none";

        if (dob._flatpickr) {
            dob._flatpickr.altInput.classList.remove("input-error");
        }
    }
    const wy = document.getElementById("workingYear");
    const wyError = document.getElementById("wyError");

    if (!wy._flatpickr || wy._flatpickr.selectedDates.length === 0) {

        wyError.innerText = "กรุณาเลือกวันที่เริ่มทำงาน";
        wyError.style.display = "block";

        if (wy._flatpickr) {
            wy._flatpickr.altInput.classList.add("input-error");
            scrollToError(wy._flatpickr.altInput);
        }

        return false;

    } else {

        wyError.style.display = "none";

        if (wy._flatpickr) {
            wy._flatpickr.altInput.classList.remove("input-error");
        }
    }
    const doa = document.getElementById("dateofApply");
    const doaError = document.getElementById("doaError");

    if (!doa._flatpickr || doa._flatpickr.selectedDates.length === 0) {

        doaError.innerText = "กรุณาเลือกวันที่สมัคร";
        doaError.style.display = "block";

        if (doa._flatpickr) {
            doa._flatpickr.altInput.classList.add("input-error");
            scrollToError(doa._flatpickr.altInput);
        }

        return false;

    } else {

        doaError.style.display = "none";

        if (doa._flatpickr) {
            doa._flatpickr.altInput.classList.remove("input-error");
        }
    }


    if (govType === 'สมาชิกนอกราชการ') {

        if (bodyId === '') {
            bodyIdInput.focus();
            return false;
        }
        if (isCheckingBodyId) {
            return false;
        }

        if (!isBodyIdValid) {
            document.getElementById('bodyId').focus();
            return false;
        }



    }

    if (isMemberIdDuplicate) {
        document.getElementById('memberCode').focus();
        return false;
    }


    if (mobilephone !== "" && isMobilePhoneDuplicate) {
        document.getElementById('mobilephone').focus();
        return false;
    }


    if (isIdCardDuplicate) {
        document.getElementById('idCard').focus();
        return false;
    }



    if (isTelephoneDuplicate) {
        document.getElementById('telephone').focus();
        return false;
    }





    const fileInput = document.getElementById("file");
    const file = fileInput.files[0];
    if (isCheckingFile) {
        return false;
    }
    if (file && isFileDuplicate) {
        scrollToError(fileInput);
        return false;
    }


    return true;
}
</script>

</html>