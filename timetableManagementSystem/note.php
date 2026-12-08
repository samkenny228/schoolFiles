  <!-- Department Card -->
  <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
      <div class="card department-card border-0 shadow-sm h-100">
          <div class="card-body text-center p-3">

              <div class="dept-icon mb-2">
                  <i class="fas fa-university"></i>
              </div>

              <h6 class="font-weight-bold text-dark mb-3">
                  Computer Science
              </h6>

              <a href="#" class="btn btn-success btn-sm btn-block">
                  <i class="fas fa-calendar-alt"></i> View
              </a>

          </div>
      </div>
  </div>



  <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
      <div class="level-card">
          <i class="fas fa-layer-group level-icon"></i>
          <h5>100L</h5>
          <a href="#" class="btn btn-success btn-sm btn-block">
              View Timetable
          </a>
      </div>
  </div>

  <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
      <div class="level-card">
          <i class="fas fa-layer-group level-icon"></i>
          <h5>200L</h5>
          <a href="#" class="btn btn-success btn-sm btn-block">
              View Timetable
          </a>
      </div>
  </div>

  <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
      <div class="level-card">
          <i class="fas fa-layer-group level-icon"></i>
          <h5>300L</h5>
          <a href="#" class="btn btn-success btn-sm btn-block">
              View Timetable
          </a>
      </div>
  </div>

  <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 mb-3">
      <div class="level-card">
          <i class="fas fa-layer-group level-icon"></i>
          <h5>400L </h5>
          <a href="#" class="btn btn-success btn-sm btn-block">
              View Timetable
          </a>
      </div>

  </div>




  <li class="nav-item">

      <a class="nav-link" href="index.html">

          <i class="fas fa-fw fa-chart-area"></i>

          <span>Department<span id="spin_message"></span></span></a>

  </li>


  you see this like can you help write javascript code to load the content inside reuseableHtml/main_content.php inside
  this div<div id="ad_content_div"> $(document).ready(function () {



      $("#dis_add_dept_form").submit(function (e) {

      e.preventDefault();

      var spinner = '<div class="spinner-border text-dark" role="status" style="height: 20px; width:20px;"><span
              class="sr-only">Loading...</span></div>'
      $("#spin_message").html(spinner);

      $.ajax({

      url: "reuseableHtml/main_content.php",

      type: "GET",

      success: function (html) {
      $("#spin_message").text("");
      console.log(response);

      $("#ad_content_div").html(html);

      },

      error: function () {

      alert("Unable to load department form.");

      }

      });



      });



      });