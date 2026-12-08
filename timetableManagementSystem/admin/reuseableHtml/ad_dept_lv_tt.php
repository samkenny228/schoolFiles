<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . "/../phpCodes/appSession.php";
include __DIR__ . "/../phpCodes/checkSession.php";

// If this file is loaded directly via AJAX, get the values from POST.
if (!isset($dept_id)) {
    $dept_id   = $_POST['dept_id'] ?? '';
    $dept_name = $_POST['dept_name'] ?? '';
    $dept_lv   = $_POST['dept_lv'] ?? '';
};

$sql = "SELECT *
        FROM exam_timetable
        WHERE dept_id = ?
        AND dept_level = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "is", $dept_id, $dept_lv);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    ?>
<div class="alert alert-info bg-warning">
    No exam timetable has been added for
    <strong><?= htmlspecialchars($dept_name) ?></strong>
    (<?= htmlspecialchars($dept_lv) ?> Level).
</div>
<?php
    exit();
}
?>

<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Course Code</th>
            <th>Exam Date</th>
            <th>Exam Time</th>
            <th>POP</th>
            <th>Staff Code</th>
            <th>Venue</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <?php
$count = 1;

$currentDateTime = strtotime(date("Y-m-d H:i:s"));
$nextExamId = null;
$closestTime = null;

mysqli_data_seek($result, 0);

// First pass: Find the nearest upcoming exam
$nextExamId = null;
$closestTime = null;

while ($row = mysqli_fetch_assoc($result)) {

    $examDateTime = strtotime(
        $row['exam_date'] . ' ' . $row['exam_time']
    );

    if ($examDateTime >= $currentDateTime) {

        if ($closestTime === null || $examDateTime < $closestTime) {

            $closestTime = $examDateTime;
            $nextExamId = $row['exam_timetable_id'];
        }
    }
}
// Reset result pointer
mysqli_data_seek($result, 0);

// Second pass: Display table
while($row = mysqli_fetch_assoc($result)){

    $highlight = ($row['exam_timetable_id'] == $nextExamId) ? "table-success" : "";
?>
        <tr class="<?= $highlight ?>">

            <td><?= $count++ ?></td>

            <td><?= htmlspecialchars($row['course_code']) ?></td>

            <td><?= date("d M Y", strtotime($row['exam_date'])) ?></td>

            <td><?= date("h:i A", strtotime($row['exam_time'])) ?></td>

            <td><?= htmlspecialchars($row['pop']) ?></td>

            <td><?= htmlspecialchars($row['staff_code']) ?></td>

            <td><?= htmlspecialchars($row['venue']) ?></td>

            <td>
                <button type="button" class="btn btn-outline-danger btn-sm delete_timetable_btn"
                    data-timetable-id="<?= htmlspecialchars($row['exam_timetable_id']) ?>"
                    data-dept-id="<?= htmlspecialchars($row['dept_id']) ?>"
                    data-dept-name="<?= htmlspecialchars($row['dept_name']) ?>"
                    data-dept-level="<?= htmlspecialchars($row['dept_level']) ?>">

                    <i class="fas fa-trash-alt mr-1"></i>
                    Delete
                </button>

                <button type="button" class="btn btn-outline-primary btn-sm edit_timetable_btn"
                    data-timetable-id="<?= htmlspecialchars($row['exam_timetable_id']) ?>"
                    data-dept-id="<?= htmlspecialchars($row['dept_id']) ?>"
                    data-dept-name="<?= htmlspecialchars($row['dept_name']) ?>"
                    data-dept-level="<?= htmlspecialchars($row['dept_level']) ?>"
                    data-course-code="<?= htmlspecialchars($row['course_code']) ?>"
                    data-exam-date="<?= htmlspecialchars($row['exam_date']) ?>"
                    data-exam-time="<?= htmlspecialchars($row['exam_time']) ?>"
                    data-pop="<?= htmlspecialchars($row['pop']) ?>" data-venue="<?= htmlspecialchars($row['venue']) ?>">
                    <i class="fas fa-edit mr-1"></i>
                    Edit
                </button>
            </td>

        </tr>

        <?php } ?>

    </tbody>
</table>

<?php include "delete_timetable_modal.php"; ?>
<?php include "edit_timetable_modal.php"; ?>