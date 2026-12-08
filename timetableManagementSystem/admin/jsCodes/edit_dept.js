$(document)
    .off('click.editDepartment', '.edit_department_btn')
    .on('click.editDepartment', '.edit_department_btn', function () {

        // Get current department information
        var deptId = $(this).attr('data-dept-id');
        var deptName = $(this).attr('data-dept-name');
        var maxDeptLv = $(this).attr('data-max-dept-lv');


        // Put the current values inside the form
        $('#edit_dept_id').val(deptId);

        $('#edit_dept_name').val(deptName);

        $('#edit_max_dept_lv').val(maxDeptLv);


        // Open edit modal
        $('#editDepartmentModal').modal('show');

    });



    $(document)
    .off('click.editDepartment', '.edit_department_btn')
    .on('click.editDepartment', '.edit_department_btn', function () {

        var deptId = $(this).attr('data-dept-id');
        var deptName = $(this).attr('data-dept-name');
        var maxDeptLv = $(this).attr('data-max-dept-lv');

        // Put current data into the form
        $('#edit_dept_id').val(deptId);
        $('#edit_dept_name').val(deptName);
        $('#edit_max_dept_lv').val(maxDeptLv);

        // Show modal
        $('#editDepartmentModal').modal('show');

    });



/*
|--------------------------------------------------------------------------
| Submit Edit Department Form
|--------------------------------------------------------------------------
*/

$(document)
    .off('submit.editDepartment', '#edit_department_form')
    .on('submit.editDepartment', '#edit_department_form', function (e) {

        e.preventDefault();

        var form = $(this);

        var updateBtn = $('#update_department_btn');

        updateBtn.prop('disabled', true);

        updateBtn.html(
            '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...'
        );


        $.ajax({

            url: 'phpCodes/edit_dept.php',

            type: 'POST',

            data: form.serialize(),

            success: function (response) {

                response = $.trim(response);

                if (response === 'success') {

                    $('#editDepartmentModal').modal('hide');

                    alert('Department updated successfully.');

                    /*
                    |--------------------------------------------------------------------------
                    | Reload department display
                    |--------------------------------------------------------------------------
                    */

                    $('#ad_content_div').load(
                        'reuseableHtml/main_content.php'
                    );

                } else {

                    alert(response);

                }

            },

            error: function (xhr) {

                console.log(xhr.responseText);

                alert(
                    'Something went wrong while updating the department.'
                );

            },

            complete: function () {

                updateBtn.prop('disabled', false);

                updateBtn.html(
                    '<i class="fas fa-save mr-1"></i> Save Changes'
                );

            }

        });

    });