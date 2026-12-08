$(document).on("click", ".view_dept_lv_tt", function () {

    var deptId = $(this).data("dept-id");
    var deptName = $(this).data("dept-name");
    var deptLv = $(this).data("dept-lv");
    var spinner = '<div class="spinner-border spinner-border-sm text-light" role="status"></div>';
        $("#spin_message").html(spinner);

    $.ajax({
        url: "reuseableHtml/view_dept_lv_tt.php",
        type: "POST",
        data: {
            dept_id: deptId,
            department: deptName,
            dept_Lv: deptLv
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