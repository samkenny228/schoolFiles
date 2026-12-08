$(document)
    .off('click.deleteTimetable', '.delete_timetable_btn')
    .on('click.deleteTimetable', '.delete_timetable_btn', function () {

        var timetableId = $(this).attr('data-timetable-id');
        var deptId = $(this).attr('data-dept-id');
        var deptName = $(this).attr('data-dept-name');
        var deptLevel = $(this).attr('data-dept-level');

        // Store timetable information inside modal
        $('#deleteTimetableModal').data('timetable-id', timetableId);
        $('#deleteTimetableModal').data('dept-id', deptId);
        $('#deleteTimetableModal').data('dept-name', deptName);
        $('#deleteTimetableModal').data('dept-level', deptLevel);

        // Show modal
        $('#deleteTimetableModal').modal('show');

    });


$(document)
    .off('click.confirmDeleteTimetable', '#confirm_delete_timetable_btn')
    .on('click.confirmDeleteTimetable', '#confirm_delete_timetable_btn', function () {

        var timetableId = $('#deleteTimetableModal').data('timetable-id');

        if (!timetableId) {

            alert('Timetable ID not found.');
            return;

        }


        $.ajax({

            url: 'phpCodes/delete_timetable.php',

            type: 'POST',

            data: {
                exam_timetable_id: timetableId
            },


            success: function (response) {

                response = $.trim(response);

                console.log('Delete response:', response);


                if (response === 'success') {

                    // Get department information
                    var deptId =
                        $('#deleteTimetableModal').data('dept-id');

                    var deptName =
                        $('#deleteTimetableModal').data('dept-name');

                    var deptLevel =
                        $('#deleteTimetableModal').data('dept-level');


                    // Hide modal
                    $('#deleteTimetableModal').modal('hide');


                    // Success message
                    alert(
                        'Examination timetable deleted successfully.'
                    );


                    // Reload timetable
                    $('#timetable_table_div').load(
                        'reuseableHtml/ad_dept_lv_tt.php',
                        {
                            dept_id: deptId,
                            dept_name: deptName,
                            dept_lv: deptLevel
                        }
                    );


                } else {

                    alert(response);

                }

            },


            error: function (xhr) {

                console.log(xhr.responseText);

                alert(
                    'Something went wrong while deleting the timetable.'
                );

            }

        });

    });