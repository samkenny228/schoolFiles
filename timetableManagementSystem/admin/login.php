<?php
include "reuseableHtml/overallLInk.php";
?>

<body style="background-color: #ff9500;">

    <div class="container" style="padding-top: 60px;">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image p-5">
                                <img src="../images/bouestilogo.png">
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center mb-4">

    <div style="
        width: 65px;
        height: 65px;
        background: #ff9500;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 25px;
    ">
        <i class="fas fa-file-alt"></i>
    </div>

<h1 class="h4 text-gray-900 mb-2">
    Timetable Management System
</h1>

<p class="text-muted small mb-3">
    Sign in to your administrator account
</p>
    <p id="login_message"></p>

</div>


<form method="POST" action="" class="login_form" id="ad_login_form">

    <div class="form-group">

        <label for="ad_username" class="small font-weight-bold text-gray-700">
            Username
        </label>

        <input
            type="text"
            name="ad_username"
            class="form-control form-control-user ad_username"
            id="ad_username"
            placeholder="Enter username..."
            autocomplete="username"
        >

    </div>


    <div class="form-group">

        <label for="ad_password" class="small font-weight-bold text-gray-700">
            Password
        </label>

        <input
            type="password"
            name="ad_password"
            class="form-control form-control-user ad_password"
            id="ad_password"
            placeholder="Enter password..."
            autocomplete="current-password"
        >

    </div>


    <button
        type="submit"
        name="btn_login_ad"
        id="btn_login_ad"
        class="btn btn-success btn-user btn-block mt-4"
    >
        <i class="fas fa-sign-in-alt mr-2"></i>
        Login
        <span id="spin_message"></span>
    </button>

</form>

<hr>

<div class="text-center">
    <small class="text-muted">
        Timetable Administration Portal
    </small>
</div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <script src="jsCodes/loginProcess.js"></script>

</body>

</html>