<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include __DIR__ . "/../phpCodes/appSession.php";
include __DIR__ . "/../phpCodes/checkSession.php";
if (isset($_POST['dept_id'])) {
    $dept_id = $_POST['dept_id'];
    $dept_name = $_POST['department'];
    $dept_max_lv = $_POST['dept_max_Lv'];
}
?>
<div id="ad_content_div">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="h4 mb-0 text-gray-800"><i class="fas fa-file-alt" style="font-size: 50px; color: red;"></i> <?= $dept_name ?> department exam timetable</h4>
            <p style="color: red;">Select <?= $dept_name ?> department level to view exam timetable</p>
        </div>
        <div>
            <button type="button" class="btn btn-secondary btn-sm" id="back_to_main_content_btn">

                <i class="fas fa-arrow-left mr-1"></i>
                Back

            </button>
        </div>
    </div>


    <div class="row">
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>100 Level</h5>
                <button class="btn btn-success btn-sm btn-block view_dept_lv_tt" data-dept-id="<?php echo $dept_id; ?>"
                    data-dept-name="<?php echo htmlspecialchars($dept_name); ?>" data-dept-lv="100">
                    View Timetable
                </button>
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>200 Level</h5>
                <button href="#" class="btn btn-success btn-sm btn-block view_dept_lv_tt"
                    data-dept-id="<?php echo $dept_id; ?>" data-dept-name="<?php echo htmlspecialchars($dept_name); ?>"
                    data-dept-lv="200">
                    View Timetable
                </button>
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>300 Level</h5>
                <button class="btn btn-success btn-sm btn-block view_dept_lv_tt" data-dept-id="<?php echo $dept_id; ?>"
                    data-dept-name="<?php echo htmlspecialchars($dept_name); ?>" data-dept-lv="300">
                    View Timetable
                    </a>
            </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>400 Level </h5>
                <button href="#" class="btn btn-success btn-sm btn-block view_dept_lv_tt"
                    data-dept-id="<?php echo $dept_id; ?>" data-dept-name="<?php echo htmlspecialchars($dept_name); ?>"
                    data-dept-lv="400">
                    View Timetable
                </button>
            </div>
        </div>


        <?php if($dept_max_lv == 500){ ?>
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>500 Level </h5>
                <button class="btn btn-success btn-sm btn-block view_dept_lv_tt" data-dept-id="<?php echo $dept_id; ?>"
                    data-dept-name="<?php echo htmlspecialchars($dept_name); ?>" data-dept-lv="500">
                    View Timetable
                </button>
            </div>
        </div>
        <?php } ?>

        <?php if($dept_max_lv == 600){ ?>
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>500 Level </h5>
                <button class="btn btn-success btn-sm btn-block view_dept_lv_tt" data-dept-id="<?php echo $dept_id; ?>"
                    data-dept-name="<?php echo htmlspecialchars($dept_name); ?>" data-dept-lv="500">
                    View Timetable
                </button>
            </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
            <div class="level-card">
                <i class="fas fa-layer-group level-icon"></i>
                <h5>600 Level </h5>
                <button class="btn btn-success btn-sm btn-block view_dept_lv_tt" data-dept-id="<?php echo $dept_id; ?>"
                    data-dept-name="<?php echo htmlspecialchars($dept_name); ?>" data-dept-lv="600">
                    View Timetable
                </button>
            </div>
        </div>
        <?php } ?>

    </div>
</div>
<script src="jsCodes/ad_view_dept_timetable.js"></script>
<script src="jsCodes/back_to_main_content.js"></script>