<?php
include "appSession.php";
include "checkSession.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$course_code = strtoupper(trim($_POST['course_code']));
$timetable_date = trim($_POST['timetable_date']);
$timetable_time = trim($_POST['timetable_time']);
$pop         = trim($_POST['pop']);
$venue       = strtoupper(trim($_POST['venue']));
$dept_id       = trim($_POST['dept_id']);
$dept_name       = trim($_POST['dept_name']);
$dept_lv       = trim($_POST['dept_lv']);
$staff_code       = trim($_POST['staff_code']);

if (
    empty($course_code) ||
    empty($timetable_date) ||
    empty($timetable_time) ||
    empty($pop) ||
    empty($venue) ||
    empty($dept_id) ||
    empty($dept_name) ||
    empty($dept_lv) ||
    empty($staff_code)

) {
    echo "Please fill in all fields.";
    exit();
}

$today = date("Y-m-d");

if ($timetable_date < $today) {
    echo "You cannot add a timetable for a past date.";
    exit();
}

$check_sql = "SELECT exam_timetable_id
              FROM exam_timetable
              WHERE dept_level = ?
              AND course_code = ?";

$check_stmt = mysqli_prepare($conn, $check_sql);

mysqli_stmt_bind_param(
    $check_stmt,
    "ss",
    $dept_lv,
    $course_code
);

mysqli_stmt_execute($check_stmt);

$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) > 0) {

    echo "This course code already exists for this department and level.";
    exit();

}

mysqli_stmt_close($check_stmt);


$sql = "INSERT INTO exam_timetable
        (dept_id, dept_name, dept_level, course_code,
         exam_date, exam_time, pop, venue, staff_code)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo "Database error.";
    exit();
}

mysqli_stmt_bind_param(
    $stmt,
    "issssssss",
    $dept_id,
    $dept_name,
    $dept_lv,
    $course_code,
    $timetable_date,
    $timetable_time,
    $pop,
    $venue,
    $staff_code
);

if (mysqli_stmt_execute($stmt)) {

    echo "success";

} else {

    echo "Failed to add timetable.";

}

mysqli_stmt_close($stmt);

}
?>