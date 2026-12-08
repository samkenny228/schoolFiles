        <ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <img src="../images/bouestilogo.png" style="height: 50px;">
                </div>
                <div class="sidebar-brand-text mx-3">Admin<sub>Timetable management</sub></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Admin Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link timetable_nav_link text-white 
        <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : '' ?>"
                    href="../admin/index.php">

                    <i class="fas fa-file-alt mr-2"></i>

                    <span>
                        View Exam Timetable
                        <span id="spin_message"></span>
                    </span>

                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link timetable_nav_link text-white 
        <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['PHP_SELF'], '/ltt_admin/') !== false ? 'active' : '' ?>"
                    href="../ltt_admin/index.php">

                    <i class="fas fa-chalkboard-teacher mr-2"></i>

                    <span>
                        View Lecture Timetable
                        <span id="spin_message_ltt"></span>
                    </span>

                </a>
            </li>


            <li class="nav-item">
                <a class="nav-link timetable_nav_link text-white 
        <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['PHP_SELF'], '/ex_notification/') !== false ? 'active' : '' ?>"
                    href="../ex_notification/index.php">

                    <i class="fas fa-bell mr-2"></i>

                    <span>
                        Exam Notification
                        <span id="spin_message_ltt"></span>
                    </span>

                </a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">


        </ul>