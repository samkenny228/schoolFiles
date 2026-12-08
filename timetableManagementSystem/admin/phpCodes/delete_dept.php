<?php

include __DIR__ . "/appSession.php";
include __DIR__ . "/checkSession.php";

header('Content-Type: text/plain');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request.";
    exit;
}


if (!isset($_POST['dept_id']) || empty($_POST['dept_id'])) {
    echo "Department ID is required.";
    exit;
}


$dept_id = intval($_POST['dept_id']);


try {

    // Start transaction
    $conn->begin_transaction();


    /*
    |--------------------------------------------------------------------------
    | 1. Check if department exists
    |--------------------------------------------------------------------------
    */

    $checkSql = "SELECT dept_id FROM department_tb WHERE dept_id = ?";

    $checkStmt = $conn->prepare($checkSql);

    if (!$checkStmt) {
        throw new Exception("Failed to prepare department check.");
    }

    $checkStmt->bind_param("i", $dept_id);

    $checkStmt->execute();

    $checkResult = $checkStmt->get_result();


    if ($checkResult->num_rows === 0) {

        $checkStmt->close();

        throw new Exception("Department not found.");

    }

    $checkStmt->close();


    /*
    |--------------------------------------------------------------------------
    | 2. Delete exam timetable records
    |--------------------------------------------------------------------------
    */

    $examSql = "DELETE FROM exam_timetable WHERE dept_id = ?";

    $examStmt = $conn->prepare($examSql);

    if (!$examStmt) {
        throw new Exception("Failed to prepare exam timetable deletion.");
    }

    $examStmt->bind_param("i", $dept_id);

    if (!$examStmt->execute()) {

        $examStmt->close();

        throw new Exception("Failed to delete examination timetable records.");

    }

    $examStmt->close();


    /*
    |--------------------------------------------------------------------------
    | 3. Delete department
    |--------------------------------------------------------------------------
    */

    $deptSql = "DELETE FROM department_tb WHERE dept_id = ?";

    $deptStmt = $conn->prepare($deptSql);

    if (!$deptStmt) {
        throw new Exception("Failed to prepare department deletion.");
    }

    $deptStmt->bind_param("i", $dept_id);

    if (!$deptStmt->execute()) {

        $deptStmt->close();

        throw new Exception("Failed to delete department.");

    }


    /*
    |--------------------------------------------------------------------------
    | 4. Make sure department was actually deleted
    |--------------------------------------------------------------------------
    */

    if ($deptStmt->affected_rows === 0) {

        $deptStmt->close();

        throw new Exception("Department could not be deleted.");

    }

    $deptStmt->close();


    /*
    |--------------------------------------------------------------------------
    | 5. Everything worked
    |--------------------------------------------------------------------------
    */

    $conn->commit();

    echo "success";


} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | Something failed → undo everything
    |--------------------------------------------------------------------------
    */

    $conn->rollback();

    echo $e->getMessage();

}
?>