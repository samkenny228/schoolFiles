<?php
include "phpCodes/appSession.php";
include "phpCodes/checkSession.php";
include "reuseableHtml/overallLInk.php";
?>

<body id="page-top">

    <!-- Page Wrapper /opt/lampp/htdocs/startbootstrap-sb-admin-2-gh-pages/css /opt/lampp/htdocs/startbootstrap-sb-admin-2-gh-pages/img /opt/lampp/htdocs/startbootstrap-sb-admin-2-gh-pages/js /opt/lampp/htdocs/startbootstrap-sb-admin-2-gh-pages/scss /opt/lampp/htdocs/startbootstrap-sb-admin-2-gh-pages/vendor /opt/lampp/htdocs/startbootstrap-sb-admin-2-gh-pages/index.html
    -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
        include "reuseableHtml/sidebar.php";
        ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->

        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php
                    include "reuseableHtml/navbar.php";
                    ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div id="ad_content_div">
                        <?php
                    include "reuseableHtml/main_content.php";
                    ?>
                    </div>
                </div>
                <!-- End of Content Wrapper -->

            </div>
            <!-- End of Page Wrapper -->

            <!-- Scroll to Top Button-->
            <a class="scroll-to-top rounded" href="#page-top">
                <i class="fas fa-angle-up"></i>
            </a>
        </div>

        <!-- Bootstrap core JavaScript-->

        
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="js/sb-admin-2.min.js"></script>

        <!-- Page level plugins -->
        <script src="vendor/chart.js/Chart.min.js"></script>

        <!-- Page level custom scripts -->
        <script src="js/demo/chart-area-demo.js"></script>
        <script src="js/demo/chart-pie-demo.js"></script>
        <script src="jsCodes/insert_department.js"></script>
        <script src="jsCodes/ad_sidebar_dis_dept.js"></script>
        <script src="jsCodes/delete_dept.js"></script>
        <script src="jsCodes/edit_dept.js"></script>
        <script src="jsCodes/delete_timetable.js"></script>
        <script src="jsCodes/edit_timetable.js"></script>
</body>

</html>