$(document).ready(() => {
  $("#ad_add_dept_btn").click((e) => {
    e.preventDefault();
    var spinner = '<div class="spinner-border spinner-border-sm text-light" role="status"></div>';
    $("#spin_message").html(spinner);

    var formData = new FormData(document.getElementById("ad_add_dept_form"));

    $.ajax({
      url: "phpCodes/insert_department.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false
    }).done((response) => {
      $("#spin_message").text("");
      console.log(response);


      if (response.trim() === "success") {
                    $.ajax({
                        url: "reuseableHtml/main_content.php",
                        success: function (html) {
                            $("#ad_content_div").html(html);
                        },
                        error: function () {
                            alert("Unable to reload content.");
                        }
                    });
                    alert("Department added successfully.");
      } else {
        $("#ad_add_dept_message").html(response);
      }

      // Remove message after 120 seconds (120000 ms)
      setTimeout(() => {
        $("#ad_add_dept_message").fadeOut(500, function () {
          $(this).html("").show(); // clear and reset display
        });
      }, 3000);
    });

  });

});