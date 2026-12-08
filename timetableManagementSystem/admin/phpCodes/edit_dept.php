<?php

include "appSession.php";
include "checkSession.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request.";
    exit();
}

$dept_id = trim($_POST['dept_id'] ?? '');
$dept_name = ucwords(strtolower(trim($_POST['dept_name'] ?? '')));
$max_dept_lv = trim($_POST['max_dept_lv'] ?? '');

if (
    empty($dept_id) ||
    empty($dept_name) ||
    empty($max_dept_lv)
) {
    echo "Please fill in all fields.";
    exit();
}


/*
| Check if department exists
*/

$check_sql = "SELECT dept_id
              FROM department_tb
              WHERE dept_id = ?";

$check_stmt = mysqli_prepare($conn, $check_sql);

if (!$check_stmt) {
    echo "Database error.";
    exit();
}

mysqli_stmt_bind_param(
    $check_stmt,
    "i",
    $dept_id
);

mysqli_stmt_execute($check_stmt);

$check_result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check_result) === 0) {

    mysqli_stmt_close($check_stmt);

    echo "Department not found.";
    exit();
}

mysqli_stmt_close($check_stmt);


/*
|--------------------------------------------------------------------------
| Update department
|--------------------------------------------------------------------------
*/

$sql = "UPDATE department_tb
        SET dept_name = ?,
            max_dept_lv = ?
        WHERE dept_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo "Database error.";
    exit();
}

mysqli_stmt_bind_param(
    $stmt,
    "ssi",
    $dept_name,
    $max_dept_lv,
    $dept_id
);


if (mysqli_stmt_execute($stmt)) {

    echo "success";

} else {

    echo "Failed to update department.";

}

mysqli_stmt_close($stmt);

?>