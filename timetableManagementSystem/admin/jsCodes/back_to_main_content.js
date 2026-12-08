
$(document).on("click", "#back_to_main_content_btn", function () {

    $("#ad_content_div").load(
        "reuseableHtml/main_content.php"
    );

});
