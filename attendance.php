<?php
include 'db_setup.php';
// Add employee
if (isset($_POST['add_employee'])) {
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO employees (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->close();
}
// Check-in
if (isset($_POST['check_in'])) {
    $employee_id = $_POST['employee_id'];
    $stmt = $conn->prepare("INSERT INTO attendance (employee_id, check_in) VALUES (?, NOW())");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->close();
}
// Check-out
if (isset($_POST['check_out'])) {
    $attendance_id = $_POST['attendance_id'];
    $stmt = $conn->prepare("UPDATE attendance SET check_out = NOW() WHERE id = ?");
    $stmt->bind_param("i", $attendance_id);
    $stmt->execute();
    $stmt->close();
}
?>
