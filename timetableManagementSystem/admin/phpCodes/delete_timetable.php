<?php

include "appSession.php";
include "checkSession.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo "Invalid request.";
    exit();

}


$exam_timetable_id = trim(
    $_POST['exam_timetable_id'] ?? ''
);


if ($exam_timetable_id === '') {

    echo "Timetable ID is missing.";
    exit();

}


/*
|--------------------------------------------------------------------------
| Check if timetable exists
|--------------------------------------------------------------------------
*/

$check_sql = "SELECT exam_timetable_id
              FROM exam_timetable
              WHERE exam_timetable_id = ?";

$check_stmt = mysqli_prepare($conn, $check_sql);

if (!$check_stmt) {

    echo "Database error.";
    exit();

}


mysqli_stmt_bind_param(
    $check_stmt,
    "i",
    $exam_timetable_id
);


mysqli_stmt_execute($check_stmt);

$check_result = mysqli_stmt_get_result($check_stmt);


if (mysqli_num_rows($check_result) === 0) {

    mysqli_stmt_close($check_stmt);

    echo "Examination timetable not found.";
    exit();

}


mysqli_stmt_close($check_stmt);


/*
|--------------------------------------------------------------------------
| Delete timetable
|--------------------------------------------------------------------------
*/

$delete_sql = "DELETE FROM exam_timetable
               WHERE exam_timetable_id = ?";

$delete_stmt = mysqli_prepare($conn, $delete_sql);

if (!$delete_stmt) {

    echo "Database error.";
    exit();

}


mysqli_stmt_bind_param(
    $delete_stmt,
    "i",
    $exam_timetable_id
);


if (mysqli_stmt_execute($delete_stmt)) {

    echo "success";

} else {

    echo "Failed to delete examination timetable.";

}


mysqli_stmt_close($delete_stmt);

?>