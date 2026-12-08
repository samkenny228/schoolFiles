$(document).ready(function () {

    $("#department_menu").click(function (e) {
        e.preventDefault();

        var spinner = '<div class="spinner-border spinner-border-sm text-light" role="status"></div>';
        $("#spin_message").html(spinner);

        $.ajax({
            url: "reuseableHtml/main_content.php",
            type: "POST",

            success: function (html) {
                $("#spin_message").html("");
                $("#ad_content_div").html(html);
            },

            error: function () {
                $("#spin_message").html("");
                alert("Unable to load departments.");
            }
        });

    });

});
