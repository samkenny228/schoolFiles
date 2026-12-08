$(document).ready(() => {
  $("#btn_login_ad").click((e) => {
    e.preventDefault();
    var spinner = '<div class="spinner-border text-dark" role="status" style="height: 20px; width:20px;"><span class="sr-only">Loading...</span></div>'
    $("#spin_message").html(spinner);

    var formData = new FormData(document.getElementById("ad_login_form"));

    $.ajax({
      url: "phpCodes/loginProcess.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false
    }).done((response) => {
      $("#spin_message").text("");
      console.log(response);


      if (response.trim() === "success") {
        window.location.href = "index.php";
      } else {
        $("#login_message").html(response);
      }

      // Remove message after 120 seconds (120000 ms)
      setTimeout(() => {
        $("#login_message").fadeOut(500, function () {
          $(this).html("").show(); // clear and reset display
        });
      }, 3000);
    });

  });

});