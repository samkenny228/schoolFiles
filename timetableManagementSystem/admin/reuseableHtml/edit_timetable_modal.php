<div class="modal fade" id="editTimetableModal" tabindex="-1" role="dialog" aria-labelledby="editTimetableModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

        <div class="modal-content border-0 shadow">

            <div class="modal-header border-0">

                <h5 class="modal-title font-weight-bold text-primary" id="editTimetableModalLabel">

                    <i class="fas fa-edit mr-2"></i>
                    Edit Examination Timetable

                </h5>

                <button type="button" class="close" data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>


            <form id="edit_timetable_form">

                <div class="modal-body px-4">

                    <!-- Timetable ID -->
                    <input type="hidden" name="exam_timetable_id" id="edit_exam_timetable_id">


                    <!-- Department ID -->
                    <input type="hidden" name="dept_id" id="edit_timetable_dept_id">


                    <div class="row">

                        <!-- Department -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Department
                                </label>

                                <input type="text" class="form-control" id="edit_timetable_dept_name" readonly>

                            </div>

                        </div>


                        <!-- Level -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Department Level
                                </label>

                                <input type="text" class="form-control" name="dept_level" id="edit_timetable_dept_level"
                                    readonly>

                            </div>

                        </div>


                        <!-- Course Code -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Course Code
                                </label>

                                <input type="text" class="form-control" name="course_code" id="edit_course_code"
                                    required>

                            </div>

                        </div>


                        <!-- Date -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Examination Date
                                </label>

                                <input type="date" class="form-control" name="exam_date" id="edit_exam_date" required>

                            </div>

                        </div>


                        <!-- Time -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Examination Time
                                </label>

                                <input type="time" class="form-control" name="exam_time" id="edit_exam_time" required>

                            </div>

                        </div>


                        <!-- Population -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    POP
                                </label>

                                <input type="text" class="form-control" name="pop" id="edit_pop" required>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Staff Code
                                </label>

                                <input type="text" class="form-control" name="staff_code" id="staff_code" required>

                            </div>

                        </div>


                        <!-- Venue -->
                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Venue
                                </label>

                                <input type="text" class="form-control" name="venue" id="edit_venue" required>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-light border" data-dismiss="modal">

                        <i class="fas fa-times mr-1"></i>
                        Cancel

                    </button>


                    <button type="submit" class="btn btn-primary" id="update_timetable_btn">

                        <i class="fas fa-save mr-1"></i>
                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>