<?php
session_start();
include 'connectDb.php';
$success = "notFound";

if (!isset($_SESSION["ad_unique_id"])) {
    $success = "notFound";
}

if(isset($_SESSION["ad_unique_id"])){
    $ad_unique_id = $_SESSION["ad_unique_id"];
    // prepare statement
      $select_admin_db = mysqli_prepare($conn, "SELECT ad_unique_id FROM ad_login WHERE ad_unique_id = ?");
      mysqli_stmt_bind_param($select_admin_db, "s", $ad_unique_id);
      mysqli_stmt_execute($select_admin_db);
      $select_select_admin_db_result = mysqli_stmt_get_result($select_admin_db);

    // check if record exists
    if (mysqli_num_rows($select_select_admin_db_result) != 0) {
        $success = "success";
    } else {
        $success = "notFound";
    }
}


if(isset($_GET['logout'])){
    unset($_SESSION['admin_login_id']);
    header("Location: login.php");
    exit();
}
?>
