<div class="modal fade"
     id="deleteDepartmentModal"
     data-dept-id=""
     tabindex="-1"
     role="dialog"
     aria-labelledby="deleteDepartmentModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content border-0 shadow">

            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold text-danger"
                    id="deleteDepartmentModalLabel">

                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Delete Department

                </h5>

                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>


            <div class="modal-body px-4 pb-4">

                <div class="text-center mb-3">

                    <div class="delete-warning-icon">
                        <i class="fas fa-trash-alt"></i>
                    </div>

                </div>


                <h5 class="text-center font-weight-bold mb-3">
                    Are you sure you want to delete this department?
                </h5>


                <!-- Department name -->
                <div class="department-delete-name text-center mb-3">
                    <span id="delete_department_name"></span>
                </div>


                <div class="alert alert-warning">

                    <div class="d-flex">

                        <i class="fas fa-exclamation-triangle mr-2 mt-1"></i>

                        <div>
                            This department may have existing examination
                            timetables and other records associated with it.
                            Deleting the department could affect access to
                            these records.
                        </div>

                    </div>

                </div>

                <p class="text-danger small font-weight-bold mb-0">

                    <i class="fas fa-ban mr-1"></i>
                    This action cannot be undone.

                </p>

            </div>


            <div class="modal-footer border-0 px-4 pb-4">

                <button type="button"
                        class="btn btn-light border"
                        data-dismiss="modal">

                    <i class="fas fa-times mr-1"></i>
                    Cancel

                </button>


                <button type="button"
                        class="btn btn-danger"
                        id="confirm_delete_department_btn">

                    <i class="fas fa-trash-alt mr-1"></i>
                    Delete Department

                </button>

            </div>

        </div>

    </div>

</div>
