<div id="ad_content_div">

<?php 
if (isset($_POST['dept_id'])) {
    $dept_id = $_POST['dept_id'];
    $dept_name = $_POST['department'];
    $dept_lv = $_POST['dept_Lv'];
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="h4 mb-0 text-gray-800"><i class="fas fa-file-alt" style="font-size: 50px; color: red;"></i> <?= $dept_lv ?> Level <?= $dept_name ?> department exam timetable</h4>
        <p style="color: red;">View <?= $dept_lv ?> Level <?= $dept_name ?> department exam timetable here</p>
    </div>
    <div>
        <button type="button" class="btn btn-secondary btn-sm back_to_dept_lv_btn"
            data-dept-id="<?php echo $dept_id; ?>"
            data-dept-name="<?php echo $dept_name; ?>"
            data-max-dept-lv="<?php echo $dept_lv; ?>">
            <i class="fas fa-arrow-left mr-1"></i>
            Back
        </button>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addTimetableModal">
            <i class="fas fa-plus"></i> Add Timetable
        </button>
    </div>

</div>

<div class="modal fade" id="addTimetableModal" tabindex="-1" role="dialog" aria-labelledby="addTimetableModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="background-color: transparent;">

            <div class="modal-body">

                <div id="timetable_form">
                    <div class="department-card">
                        <div class="card-header-custom">
                            <i class="fas fa-building"></i>
                            <span>Add Timetable for <?= $dept_name ?> <?= $dept_lv ?> level department</span>
                        </div>
                        <div class="card-body-custom">
                            <div id="modal_message"></div>
                            <form method="POST" id="ad_add_timetable_form">
                                <input type="hidden" name="dept_id" value="<?= $dept_id ?>">
                                <input type="hidden" name="dept_name" value="<?= $dept_name ?>">
                                <input type="hidden" name="dept_lv" value="<?= $dept_lv ?>">
                                <label class="form-label">Course code</label>
                                <input type="text" name="course_code" class="form-control custom-input"
                                    placeholder="Course code">
                                <label class="form-label">Timetable date</label>
                                <input type="date" name="timetable_date" class="form-control custom-input"
                                    placeholder="e.g. 20 Aug 2026" min="<?= date('Y-m-d'); ?>">
                                <label class="form-label">Timetable Time</label>
                                <input type="time" name="timetable_time" class="form-control custom-input"
                                    placeholder="Time">
                                <label class="form-label">POP</label>
                                <input type="text" name="pop" class="form-control custom-input" placeholder="POP">
                                <label class="form-label">Saff Code</label>
                                <input type="text" name="staff_code" class="form-control custom-input" placeholder="Staff code">
                                <label class="form-label">Venue</label>
                                <input type="text" name="venue" class="form-control custom-input" placeholder="Venue">

                                <button class="btn-add mt-4" type="submit" name="ad_add_timetable_btn"
                                    id="ad_add_timetable_btn">
                                    <i class="fas fa-plus-circle me-2"></i> Add Timetable <span
                                        id="spin_message"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="jsCodes/ad_add_tt.js"></script>
<script src="jsCodes/back_to_dept_lv.js"></script>


<div id="timetable_table_div">
    <?php include "ad_dept_lv_tt.php"; ?>
</div>

</div>