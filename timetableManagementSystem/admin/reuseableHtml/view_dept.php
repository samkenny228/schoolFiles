<?php
include __DIR__ . "/../phpCodes/appSession.php";
include __DIR__ . "/../phpCodes/checkSession.php";
?>


        <?php
    $checkSql = "SELECT * FROM department_tb";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) { ?>


        <div id="ad_dis_dept_lv_div">
            <div class="row">

                <?php while ($row = $checkResult->fetch_assoc()) { ?>

                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-4">

                    <div class="card department-card border-0 shadow-sm h-100">

                        <!-- Card Header -->
                        <div class="card-body p-4 text-center">

                            <!-- Department Icon -->
                            <div class="dept-icon mb-3">
                                <i class="fas fa-university"></i>
                            </div>

                            <!-- Department Name -->
                            <h5 class="font-weight-bold text-dark mb-1">
                                <?php echo htmlspecialchars($row['dept_name']); ?>
                            </h5>

                            <small class="text-muted d-block mb-3">
                                Department
                            </small>

                            <!-- Maximum Level -->
                            <div class="mb-4">
                                <span class="badge badge-light px-3 py-2">
                                    <i class="fas fa-layer-group mr-1"></i>
                                    Max Level:
                                    <?php echo htmlspecialchars($row['max_dept_lv']); ?>
                                </span>
                            </div>


                            <!-- View Button -->
                            <button type="button" class="btn btn-success btn-block mb-2 view_department_btn"
                                data-dept-id="<?php echo $row['dept_id']; ?>"
                                data-dept-name="<?php echo htmlspecialchars($row['dept_name']); ?>"
                                data-max-dept-lv="<?php echo htmlspecialchars($row['max_dept_lv']); ?>">

                                <i class="fas fa-calendar-alt mr-1"></i>
                                View Department

                            </button>


                            <!-- Edit / Delete -->
                            <div class="row">

                                <div class="col-6 pr-1">

                                    <button type="button"
                                        class="btn btn-outline-primary btn-sm btn-block edit_department_btn"
                                        data-dept-id="<?php echo $row['dept_id']; ?>"
                                        data-dept-name="<?php echo htmlspecialchars($row['dept_name']); ?>"
                                        data-max-dept-lv="<?php echo htmlspecialchars($row['max_dept_lv']); ?>">

                                        <i class="fas fa-edit mr-1"></i>
                                        Edit

                                    </button>

                                </div>


                                <div class="col-6 pl-1">

                                    <button type="button"
                                        class="btn btn-outline-danger btn-sm btn-block delete_department_btn"
                                        data-dept-id="<?php echo $row['dept_id']; ?>"
                                        data-dept-name="<?php echo htmlspecialchars($row['dept_name']); ?>">

                                        <i class="fas fa-trash-alt mr-1"></i>
                                        Delete
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <?php } ?>

            </div>
        </div>
        <?php
include "delete_dept_modal.php";
include "edit_dept_modal.php";
?>

        <?php } else{
    include "ad_dept_form.php";
    }
?>