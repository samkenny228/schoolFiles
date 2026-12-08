$(document)
    .off('submit.addTimetable', '#ad_add_timetable_form')
    .on('submit.addTimetable', '#ad_add_timetable_form', function (e) {

        e.preventDefault();

        var form = $(this);
        var submitBtn = form.find("button[type='submit']");

        $.ajax({

            url: "phpCodes/ad_add_tt.php",

            type: "POST",

            data: form.serialize(),

            beforeSend: function () {

                $("#spin_message").html(
                    '<i class="fas fa-spinner fa-spin"></i>'
                );

                submitBtn.prop("disabled", true);

            },

            success: function (response) {

                response = $.trim(response);

                $("#spin_message").html("");

                if (response === "success") {

                    $("#modal_message").html(
                        '<div class="alert alert-success">' +
                        'Timetable added successfully.' +
                        '</div>'
                    );

                    setTimeout(function () {

                        $("#modal_message").html("");

                        $("#addTimetableModal").modal("hide");

                        form[0].reset();

                        var dept_id =
                            form.find("input[name='dept_id']").val();

                        var dept_name =
                            form.find("input[name='dept_name']").val();

                        var dept_lv =
                            form.find("input[name='dept_lv']").val();

                        $("#timetable_table_div").load(
                            "reuseableHtml/ad_dept_lv_tt.php",
                            {
                                dept_id: dept_id,
                                dept_name: dept_name,
                                dept_lv: dept_lv
                            }
                        );

                    }, 1000);

                } else {

                    $("#modal_message").html(
                        '<div class="alert alert-danger">' +
                        response +
                        '</div>'
                    );

                    setTimeout(function () {

                        $("#modal_message").fadeOut(function () {

                            $(this)
                                .html("")
                                .show();

                        });

                    }, 3000);

                }

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                $("#spin_message").html("");

                $("#modal_message").html(
                    '<div class="alert alert-danger">' +
                    'Something went wrong.' +
                    '</div>'
                );

            },

            complete: function () {

                submitBtn.prop("disabled", false);

            }

        });

    });