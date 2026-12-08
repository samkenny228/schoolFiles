$(document)
    .off('click.editTimetable', '.edit_timetable_btn')
    .on('click.editTimetable', '.edit_timetable_btn', function () {

        var timetableId = $(this).attr('data-timetable-id');
        var deptId = $(this).attr('data-dept-id');
        var deptName = $(this).attr('data-dept-name');
        var deptLevel = $(this).attr('data-dept-level');
        var courseCode = $(this).attr('data-course-code');
        var examDate = $(this).attr('data-exam-date');
        var examTime = $(this).attr('data-exam-time');
        var pop = $(this).attr('data-pop');
        var venue = $(this).attr('data-venue');


        // Put current data into form

        $('#edit_exam_timetable_id').val(timetableId);

        $('#edit_timetable_dept_id').val(deptId);

        $('#edit_timetable_dept_name').val(deptName);

        $('#edit_timetable_dept_level').val(deptLevel);

        $('#edit_course_code').val(courseCode);

        $('#edit_exam_date').val(examDate);

        $('#edit_exam_time').val(examTime);

        $('#edit_pop').val(pop);

        $('#edit_venue').val(venue);


        // Open modal

        $('#editTimetableModal').modal('show');

    });


$(document)
    .off('submit.editTimetable', '#edit_timetable_form')
    .on('submit.editTimetable', '#edit_timetable_form', function (e) {

        e.preventDefault();

        $.ajax({

            url: 'phpCodes/edit_timetable.php',

            type: 'POST',

            data: $(this).serialize(),

            beforeSend: function () {

                $('#update_timetable_btn')
                    .prop('disabled', true)
                    .html(
                        '<i class="fas fa-spinner fa-spin mr-1"></i> Updating...'
                    );

            },

            success: function (response) {

                response = $.trim(response);

                console.log('Edit response:', response);


                if (response === 'success') {

                    // Get department information
                    var deptId =
                        $('#edit_timetable_dept_id').val();

                    var deptName =
                        $('#edit_timetable_dept_name').val();

                    var deptLevel =
                        $('#edit_timetable_dept_level').val();


                    // Close modal
                    $('#editTimetableModal').modal('hide');


                    alert(
                        'Examination timetable updated successfully.'
                    );


                    // Reload timetable table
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
                    'Something went wrong while updating the timetable.'
                );

            },

            complete: function () {

                $('#update_timetable_btn')
                    .prop('disabled', false)
                    .html(
                        '<i class="fas fa-save mr-1"></i> Save Changes'
                    );

            }

        });

    });