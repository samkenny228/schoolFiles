<?php
session_start();
include 'connectDb.php';
if (isset($_POST['ad_username'])) {
      $ad_username = $_POST['ad_username'];
      $ad_password = $_POST['ad_password'];

      if (empty($ad_username) || empty($ad_password)) {
            echo "<span style='color:red;'>Please fill in all fields</span>";
            exit();
      }

      $select_ad = mysqli_prepare($conn, "SELECT ad_username, ad_password, ad_unique_id FROM ad_login WHERE ad_username = ?");
      mysqli_stmt_bind_param($select_ad, "s", $ad_username);
      mysqli_stmt_execute($select_ad);
      $select_ad_result = mysqli_stmt_get_result($select_ad);

      if (mysqli_num_rows($select_ad_result) > 0) {
            $row = mysqli_fetch_assoc($select_ad_result);
            
            if ($ad_password === $row['ad_password']) {
                  $_SESSION['ad_unique_id'] = $row['ad_unique_id'];
                  echo "success";
            } else {
                  echo "<span style='color:red;'>Invalid password</span>";
            }
      } else {
            echo "<span style='color:red;'>No user found with that username</span>";
      }
};
?>