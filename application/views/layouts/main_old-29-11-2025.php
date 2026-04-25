<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Scmtr</title>

    <meta content="width=device-width, initial-scale=1" name="viewport">

    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="<?php echo site_url('resources/css/bootstrap.min.css'); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo site_url('resources/css/font-awesome.min.css'); ?>">

    <!-- Ionicons -->
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">-->
	<link rel="stylesheet" href="<?php echo site_url('resources/css/ionicons.min.css'); ?>">

    <!-- AdminLTE Theme -->
    <link rel="stylesheet" href="<?php echo site_url('resources/css/AdminLTE.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('resources/css/_all-skins.min.css'); ?>">

    <!-- Select2 CSS (Correct version for AdminLTE 2) -->
   <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css">-->
   <link rel="stylesheet" href="<?php echo site_url('resources/css/select2.min.css'); ?>">

    <!-- DateTime Picker -->
    <link rel="stylesheet" href="<?php echo site_url('resources/css/bootstrap-datetimepicker.min.css'); ?>">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="<?php echo site_url('resources/css/dataTables.bootstrap.min.css'); ?>">

    <!-- jQuery 2.2.3 (ONLY version AdminLTE 2 supports) -->
    <script src="<?php echo site_url('resources/js/jquery-2.2.3.min.js'); ?>"></script>

    <!-- Bootstrap JS -->
    <script src="<?php echo site_url('resources/js/bootstrap.min.js'); ?>"></script>
</head>


<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <!-- Header -->
        <header class="main-header">
            <a href="" class="logo">
                <span class="logo-mini">SCMTR</span>
                <span class="logo-lg">SCMTR</span>
            </a>

            <nav class="navbar navbar-static-top">
                <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>

                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <li class="dropdown user user-menu">
                            <a href="<?php echo site_url('user/logout/'); ?>" class="dropdown-toggle">
                                <span class="hidden-xs">Sign out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        <!-- Sidebar -->
        <aside class="main-sidebar">
            <section class="sidebar">

                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="<?php echo site_url('resources/img/user2-160x160.jpg'); ?>" class="img-circle" alt="User">
                    </div>
                    <div class="pull-left info">
                        <p><?php echo $_SESSION['username']; ?></p>
                        <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                    </div>
                </div>

                <ul class="sidebar-menu">
                    <li class="header">MAIN NAVIGATION</li>

                    <li><a href="<?php echo site_url('scmtr/'); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-file"></i> <span>Stuffing Module</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>

                        <ul class="treeview-menu">

                            <!-- SF / ST Page -->
                            <li>
                                <a href="<?php echo site_url('scmtr/'); ?>">
                                    <i class="fa fa-circle-o"></i> Stuffing (SF / ST)
                                </a>
                            </li>

                            <!-- SFCN Page -->
                            <li>
                                <a href="<?php echo site_url('scmtr/sfc'); ?>">
                                    <i class="fa fa-circle-o"></i> Stuffing Cancellation (SFCN)
                                </a>
                            </li>

                        </ul>
                    </li>


                    <?php if ($_SESSION['usertype'] != 2): ?>
                        <li><a href="<?php echo site_url('user/index'); ?>"><i class="fa fa-users"></i> User</a></li>
                    <?php endif; ?>

                    <li><a href="<?php echo site_url('setting/index'); ?>"><i class="fa fa-gear"></i> Setting</a></li>
                    <li><a href="<?php echo site_url('setting/index_cron'); ?>"><i class="fa fa-file"></i> Files Handling</a></li>
                    <li><a href="<?php echo site_url('manifest_container_details/audit_index'); ?>"><i class="fa fa-history"></i> Audit Export</a></li>

                    <li><a href="<?php echo site_url('export_07/index'); ?>"><i class="fa fa-arrow-right"></i> Export-07</a></li>
                    <li><a href="<?php echo site_url('export_05/index'); ?>"><i class="fa fa-arrow-right"></i> Export-05</a></li>
                    <li><a href="<?php echo site_url('import_09/import_09_index'); ?>"><i class="fa fa-arrow-right"></i> Import-09</a></li>
                    <li><a href="<?php echo site_url('import_09/import_10_index'); ?>"><i class="fa fa-arrow-right"></i> Import-10</a></li>

                    <li><a href="<?php echo site_url('scmtr/acr_index'); ?>"><i class="fa fa-file"></i> ASR Report</a></li>
                    <li><a href="<?php echo site_url('scmtr/dp_index'); ?>"><i class="fa fa-file"></i> DP Report</a></li>
                    <li><a href="<?php echo site_url('setting/bulk'); ?>"><i class="fa fa-file"></i> Bulk Upload</a></li>

                </ul>

            </section>
        </aside>

        <!-- Content -->
        <div class="content-wrapper">
            <section class="content">
                <?php
                if ($_SESSION['username'] == '') redirect('user/login');
                if (isset($_view) && $_view) $this->load->view($_view);
                ?>
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Powered By <a href="https://www.smashwing.com/" target="_blank">Smashwing Technologies</a>.</strong>
        </footer>

    </div>

    <!-- AdminLTE App -->
    <script src="<?php echo site_url('resources/js/app.min.js'); ?>"></script>

    <!-- Select2 JS (matching version 4.0.3) -->
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.full.min.js"></script>-->
	<script src="<?php echo site_url('resources/js/select2.full.min.js'); ?>"></script>

    <!-- DateTime Picker -->
    <script src="<?php echo site_url('resources/js/moment.js'); ?>"></script>
    <script src="<?php echo site_url('resources/js/bootstrap-datetimepicker.min.js'); ?>"></script>

    <!-- DataTables -->
    <script src="<?php echo site_url('resources/js/jquery.dataTables.min.js'); ?>"></script>
    <script src="<?php echo site_url('resources/js/dataTables.bootstrap.min.js'); ?>"></script>

</body>

</html>