$(document).ready(function () {

    $("#dis_add_dept_form").submit(function (e) {
        e.preventDefault();
        var spinner = '<div class="spinner-border spinner-border-sm text-light" role="status"></div>';
        $("#spin_message").html(spinner);

        $.ajax({
            url: "reuseableHtml/ad_dept_form.php",
            type: "POST",
            success: function (html) {
                $("#spin_message").html("");
                $("#view_dept_div").html(html);
            },
            error: function () {
                $("#spin_message").html("");
                alert("Unable to load department form.");
            }
        });

    });

});