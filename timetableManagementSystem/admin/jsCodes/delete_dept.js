$(document).on('click', '.delete_department_btn', function () {

    var deptId = $(this).attr('data-dept-id');
    var deptName = $(this).attr('data-dept-name');

    // Store the department ID directly on the modal
    $('#deleteDepartmentModal').attr('data-dept-id', deptId);

    // Display department name
    $('#delete_department_name').text(deptName);

    // Show modal
    $('#deleteDepartmentModal').modal('show');

});


$(document).on('click', '#confirm_delete_department_btn', function () {

    // Get the current department ID directly from the modal
    var deptId = $('#deleteDepartmentModal').attr('data-dept-id');

    console.log("Deleting department ID:", deptId);

    if (!deptId) {
        alert('Department ID not found.');
        return;
    }

    $.ajax({

        url: 'phpCodes/delete_dept.php',

        type: 'POST',

        data: {
            dept_id: deptId
        },

        success: function (response) {

            response = $.trim(response);

            console.log("Delete response:", response);

            if (response === 'success') {

                $('#deleteDepartmentModal').modal('hide');

                alert('Department deleted successfully.');

                $('#view_dept_div').load(
                    'reuseableHtml/view_dept.php'
                );

            } else {

                alert(response);

            }

        },

        error: function (xhr) {

            console.log(xhr.responseText);

            alert('Something went wrong while deleting the department.');

        }

    });

});