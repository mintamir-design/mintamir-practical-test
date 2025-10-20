<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = $_POST['student_name'];
    $y = $_POST['academic_year'];
    $d = $_POST['department'];
    $p = $_POST['phone_number'];
    $a = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO students(student_name, academic_year, department, phone_number, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $n, $y, $d, $p, $a);

    if($stmt->execute()){
        echo "<script>alert('Student Saved'); window.location='display.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>


