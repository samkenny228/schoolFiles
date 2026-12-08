<?php

include "appSession.php";
include "checkSession.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}


// Get form values
$exam_timetable_id = trim($_POST['exam_timetable_id'] ?? '');
$course_code       = strtoupper(trim($_POST['course_code'] ?? ''));
$exam_date         = trim($_POST['exam_date'] ?? '');
$exam_time         = trim($_POST['exam_time'] ?? '');
$pop               = trim($_POST['pop'] ?? '');
$venue             = strtoupper(trim($_POST['venue'] ?? ''));
$staff_code             = strtoupper(trim($_POST['staff_code'] ?? ''));


if (
    empty($exam_timetable_id) ||
    empty($course_code) ||
    empty($exam_date) ||
    empty($exam_time) ||
    empty($pop) ||
    empty($staff_code) ||
    empty($venue)
) {

    exit("Please fill in all fields.");

}


// Make sure the date is not in the past
$today = date("Y-m-d");

if ($exam_date < $today) {

    exit("You cannot set an examination for a past date.");

}


// Check if another timetable already has this course
$checkSql = "SELECT exam_timetable_id
             FROM exam_timetable
             WHERE course_code = ?
             AND exam_timetable_id != ?";

$checkStmt = mysqli_prepare($conn, $checkSql);

if (!$checkStmt) {
    exit("Database error.");
}

mysqli_stmt_bind_param(
    $checkStmt,
    "si",
    $course_code,
    $exam_timetable_id
);

mysqli_stmt_execute($checkStmt);

$result = mysqli_stmt_get_result($checkStmt);

if (mysqli_num_rows($result) > 0) {

    mysqli_stmt_close($checkStmt);

    exit("This course code already exists.");

}

mysqli_stmt_close($checkStmt);


// Update timetable
$sql = "UPDATE exam_timetable
        SET course_code = ?,
            exam_date = ?,
            exam_time = ?,
            pop = ?,
            staff_code = ?,
            venue = ?
        WHERE exam_timetable_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    exit("Database error.");
}


mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $course_code,
    $exam_date,
    $exam_time,
    $pop,
    $staff_code,
    $venue,
    $exam_timetable_id
);


if (mysqli_stmt_execute($stmt)) {

    echo "success";

} else {

    echo "Failed to update timetable.";

}


mysqli_stmt_close($stmt);

?>