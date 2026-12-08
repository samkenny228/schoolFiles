<?php
include "appSession.php";
include "checkSession.php"; // Change to your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $dept_name = ucwords(strtolower(trim($_POST['dept_name'])));
    $max_dept_lv = trim($_POST['max_dept_lv']);

    // Validate inputs
    if (empty($dept_name) || empty($max_dept_lv)) {
        echo "<span class='text-danger'>Please fill in all fields.</span>";
        exit();
    }

    // Check if department already exists
    $checkSql = "SELECT dept_id FROM department_tb WHERE dept_name = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $dept_name);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        echo "<span class='text-danger'>Department already exists.</span>";
        $checkStmt->close();
        exit();
    }
    $checkStmt->close();

    // Generate unique department ID
    $dept_unique_id = time() . rand(100, 999);

    // Insert department
    $insertSql = "INSERT INTO department_tb
                    (dept_name, dept_unique_id, max_dept_lv)
                  VALUES (?, ?, ?)";

    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param(
        "sss",
        $dept_name,
        $dept_unique_id,
        $max_dept_lv
    );

    if ($insertStmt->execute()) {
        echo "success";
    } else {
        echo "<span class='text-danger'>Error: " . htmlspecialchars($insertStmt->error) . "</span>";
    }

    $insertStmt->close();
    $conn->close();
}
?>