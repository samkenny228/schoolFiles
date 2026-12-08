<div class="modal fade" id="editDepartmentModal" tabindex="-1"
    role="dialog" aria-labelledby="editDepartmentModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content border-0 shadow">

            <!-- Modal Header -->
            <div class="modal-header">

                <h5 class="modal-title font-weight-bold text-success"
                    id="editDepartmentModalLabel">

                    <i class="fas fa-edit mr-2"></i>
                    Edit Department

                </h5>

                <button type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <!-- Form -->
            <form id="edit_department_form">

                <div class="modal-body">

                    <!-- Department ID -->
                    <input type="hidden"
                        name="dept_id"
                        id="edit_dept_id">


                    <!-- Department Name -->
                    <div class="form-group">

                        <label for="edit_dept_name">
                            Department Name
                        </label>

                        <input type="text"
                            class="form-control"
                            name="dept_name"
                            id="edit_dept_name"
                            placeholder="Enter department name"
                            required>

                    </div>


                    <!-- Maximum Level -->
                    <div class="form-group">

                        <label for="edit_max_dept_lv">
                            Maximum Department Level
                        </label>

                        <input type="text"
                            class="form-control"
                            name="max_dept_lv"
                            id="edit_max_dept_lv"
                            placeholder="e.g. 400"
                            required>

                    </div>

                </div>


                <!-- Modal Footer -->
                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-light border"
                        data-dismiss="modal">

                        <i class="fas fa-times mr-1"></i>
                        Cancel

                    </button>


                    <button type="submit"
                        class="btn btn-success"
                        id="update_department_btn">

                        <i class="fas fa-save mr-1"></i>
                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>