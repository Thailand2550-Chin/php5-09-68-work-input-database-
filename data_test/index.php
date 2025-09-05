<?php
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $firstname = $_POST['firstname'] ?? '';
    $lastname  = $_POST['lastname'] ?? '';
    $class     = $_POST['class'] ?? '';
    $number    = $_POST['number'] ?? '';

    $sql = "INSERT INTO `table_test` (`first_name`, `last_name`, `class`, `number`)
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $firstname, $lastname, $class, $number);

    if ($stmt->execute()) {
        $new_id = $conn->insert_id;
        header("Location: table_data.php?id=" . $new_id);
        exit();
    } else {
        echo "<script>alert('Error Creating!'); window.location='index.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>หน้าหลัก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">📋 ฟอร์มสร้างข้อมูล</h4>
                </div>
                <div class="card-body">
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label for="firstname" class="form-label">ชื่อจริง:</label>
                            <input type="text" id="firstname" name="firstname" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="lastname" class="form-label">นามสกุล:</label>
                            <input type="text" id="lastname" name="lastname" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="class" class="form-label">ห้อง:</label>
                            <input type="text" id="class" name="class" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="number" class="form-label">เลขที่:</label>
                            <input type="text" id="number" name="number" class="form-control" required>
                        </div>

                        <button type="submit" name="submit" class="btn btn-primary w-100">✅ สร้างข้อมูล</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <a href="table_data.php" class="btn btn-outline-secondary w-100">📑 ดูรายการทั้งหมด</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>