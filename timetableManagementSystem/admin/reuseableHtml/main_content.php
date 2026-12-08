<?php
include __DIR__ . "/../phpCodes/appSession.php";
include __DIR__ . "/../phpCodes/checkSession.php";
?>

<!-- Page Heading -->
<div id="ad_content_div">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-file-alt" style="font-size: 50px; color: red;"></i> Exam Timetable <br> <small style="font-size: 18px; color: red;">Select department to view
                exam timetable</small></h1>
        <form method="POST" action="" id="dis_add_dept_form">
            <button type="submit" id="dis_add_dept_btn" href="#"
                class="d-none d-sm-inline-block btn btn-sm btn-success shadow-sm"><i
                    class="fas fa-upload fa-sm text-white-50"></i> Add Department</button>
        </form>
    </div>

    <div id="view_dept_div">
        <?php include "view_dept.php"; ?>
    </div>

</div>
<script src="jsCodes/dis_ad_dept_form.js"></script>
<script src="jsCodes/ad_dis_dept_lv.js"></script>