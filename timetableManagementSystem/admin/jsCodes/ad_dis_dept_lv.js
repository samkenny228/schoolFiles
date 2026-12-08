$(document).on("click", ".view_department_btn", function () {

    var deptId = $(this).data("dept-id");
    var deptName = $(this).data("dept-name");
    var deptMaxLv = $(this).data("max-dept-lv");
    var spinner = '<div class="spinner-border spinner-border-sm text-light" role="status"></div>';
        $("#spin_message").html(spinner);

    $.ajax({
        url: "reuseableHtml/ad_dept_lv.php",
        type: "POST",
        data: {
            dept_id: deptId,
            department: deptName,
            dept_max_Lv: deptMaxLv
        },

        success: function (response) {
            $("#spin_message").html("");
            $("#ad_content_div").html(response);
        },

        error: function () {
            alert("Unable to load department.");
        }
    });

});