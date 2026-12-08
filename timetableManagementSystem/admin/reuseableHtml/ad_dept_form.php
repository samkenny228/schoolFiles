<div class="row">
<div class="col-lg-5 col-md-6 mb-4">
    <div class="department-card">
        <div class="card-header-custom">
            <i class="fas fa-building"></i>
            <span>Add Department</span>
        </div>
        <div class="card-body-custom">
        <div style="text-align: center;" id="ad_add_dept_message"></div>
            <form method="POST" action="" id="ad_add_dept_form">
            <label class="form-label">Department Name</label>
            <input type="text" name="dept_name" class="form-control custom-input"
                placeholder="e.g. Computer Science">
            <label class="form-label mt-3">Highest Department Level</label>
            <select class="form-control custom-input" name="max_dept_lv">
                <option selected disabled>Select Highest Level</option>
                <option value="400">400 Level</option>
                <option value="500">500 Level</option>
                <option value="600">600 Level</option>
            </select>

            <button class="btn-add mt-4" type="submit" name="ad_add_dept_btn" id="ad_add_dept_btn">
                <i class="fas fa-plus-circle me-2"></i> Add Department <span id="spin_message"></span>
            </button>
            </form>
        </div>
    </div>
</div>
    <!-- Content Row -->
</div>
<script src="jsCodes/insert_department.js"></script>