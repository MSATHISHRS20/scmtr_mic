<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Scmtr</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.6 -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/bootstrap.min.css');?>">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/font-awesome.min.css');?>">
        <!-- Ionicons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
        <!-- Datetimepicker -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/bootstrap-datetimepicker.min.css');?>">
        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/AdminLTE.min.css');?>">
        <!-- AdminLTE Skins. Choose a skin from the css/skins
             folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/_all-skins.min.css');?>">
         <!-- Select2 -->
          <link rel="stylesheet" href="https://adminlte.io/themes/dev/AdminLTE/plugins/select2/css/select2.min.css">
          <link rel="stylesheet" href="https://adminlte.io/themes/dev/AdminLTE/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
        <!-- jQuery 2.2.3 -->
        <script src="<?php echo site_url('resources/js/jquery-2.2.3.min.js');?>"></script>
        <!-- DataTables -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/dataTables.bootstrap.min.css');?>">
    </head>
    
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <header class="main-header">
                <!-- Logo -->
                <a href="" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini">SCMTR</span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg">SCMTR</span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>

                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                        <!-- User Account: style can be found in dropdown.less -->
                            <li class="dropdown user user-menu">
                                <a href="<?php echo site_url('user/logout/'); ?>" class="dropdown-toggle"  >
                                    <!--<img src="<?php echo site_url('resources/img/user2-160x160.jpg');?>" class="user-image" alt="User Image">-->
                                    <span class="hidden-xs"> Sign out</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- User image -->
                                    <li class="user-header">
                                        <img src="<?php echo site_url('resources/img/user2-160x160.jpg');?>" class="img-circle" alt="User Image">

                                    <p> 
                                         <?php echo $_SESSION['userphone']; ?>
                                         <br>
                                         <?php echo $_SESSION['usermail']; ?>
                                    </p>
                                    </li>
                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <!--<div class="pull-left">
                                            <a href="#" class="btn btn-default btn-flat">Profile</a>
                                        </div>-->
                                        <div class="pull-right">
                                            <a href="<?php echo site_url('user/logout/'); ?>" class="btn btn-default btn-flat">Sign out</a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Left side column. contains the logo and sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- Sidebar user panel -->
                    <div class="user-panel">
                        <div class="pull-left image">
                            <img src="<?php echo site_url('resources/img/user2-160x160.jpg');?>" class="img-circle" alt="User Image">
                        </div>
                        <div class="pull-left info">
                            <p><?php echo $_SESSION['username']; ?></p>
                            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                        </div>
                    </div>
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu">
                        <li class="header">MAIN NAVIGATION</li>
                        <li>
                            <a href="<?php echo site_url('scmtr/');?>">
                                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('scmtr/');?>">
                                <i class="fa fa-file"></i> <span>Stuffing Report</span>
                            </a>
                        </li>
						<?php if($_SESSION['usertype']!=2) { ?>
                         <li>
                            <a href="<?php echo site_url('user/index');?>">
                                <i class="fa fa-users"></i> <span>User</span>
                            </a>
                        </li>
						<?php } ?>
                         <li>
                            <a href="<?php echo site_url('setting/index');?>">
                                <i class="fa fa-gear"></i> <span>Setting</span>
                            </a>
                        </li>
                         <li>
                            <a href="<?php echo site_url('setting/index_cron');?>">
                                <i class="fa fa-file"></i> <span>Files  Handling </span>
                            </a>
                        </li>
                         <li>
                            <a href="<?php echo site_url('manifest_container_details/audit_index');?>">
                                <i class="fa fa-history"></i> <span>Audit Export</span>
                            </a>
                        </li>
					 	<li>
                         <li>
                            <a href="<?php echo site_url('export_07/index');?>">
                                <i class="fa fa-arrow-right"></i> <span>Export-07</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('export_05/index');?>">
                                <i class="fa fa-arrow-right"></i> <span>Export-05</span>
                            </a>
                        </li>
                         <li>
                            <a href="<?php echo site_url('import_09/import_09_index');?>">
                                <i class="fa fa-arrow-right"></i> <span>Import-09</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('import_09/import_10_index');?>">
                                <i class="fa fa-arrow-right"></i> <span>Import-10</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('scmtr/acr_index');?>">
                                <i class="fa fa-file"></i> <span>ASR Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('scmtr/dp_index');?>">
                                <i class="fa fa-file"></i> <span>DP Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo site_url('setting/bulk');?>">
                                <i class="fa fa-file"></i> <span>Bulk Upload </span>
                            </a>
                        </li>
					<!--	<li>
                            <a href="#">
                                <i class="fa fa-desktop"></i> <span>Export 05</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('export_05/add');?>"><i class="fa fa-plus"></i> Add</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('export_05/index');?>"><i class="fa fa-list-ul"></i> Listing</a>
                                </li>
							</ul>
                        </li>
						<li>
                            <a href="#">
                                <i class="fa fa-desktop"></i> <span>Export 07</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('export_07/add');?>"><i class="fa fa-plus"></i> Add</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('export_07/index');?>"><i class="fa fa-list-ul"></i> Listing</a>
                                </li>
							</ul>
                        </li>-->
                    </ul>
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Main content -->
                <section class="content">
                    <?php 
                        if($_SESSION['username']==''){
                            redirect('user/login');
                        }
                    ?>
                    
                    <?php                    
                    if(isset($_view) && $_view)
                        $this->load->view($_view);
                    ?>                    
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->
            <footer class="main-footer">
                <strong>Powered By <a href="https://www.smashwing.com/" target="_blank">Smashwing Technologies Private Limited.</a> All Rights Reserved</strong>
            </footer>

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Create the tabs -->
                <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
                    
                </ul>
                <!-- Tab panes -->
                <div class="tab-content">
                    <!-- Home tab content -->
                    <div class="tab-pane" id="control-sidebar-home-tab">

                    </div>
                    <!-- /.tab-pane -->
                    <!-- Stats tab content -->
                    <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
                    <!-- /.tab-pane -->
                    
                </div>
            </aside>
            <!-- /.control-sidebar -->
            <!-- Add the sidebar's background. This div must be placed
            immediately after the control sidebar -->
            <div class="control-sidebar-bg"></div>
        </div>
        <!-- ./wrapper -->

        <!-- Bootstrap 3.3.6 -->
        <script src="<?php echo site_url('resources/js/bootstrap.min.js');?>"></script>
        <!-- FastClick -->
        <script src="<?php echo site_url('resources/js/fastclick.js');?>"></script>
        <!-- AdminLTE App -->
        <script src="<?php echo site_url('resources/js/app.min.js');?>"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="<?php echo site_url('resources/js/demo.js');?>"></script>
        <!-- DatePicker -->
        <script src="<?php echo site_url('resources/js/moment.js');?>"></script>
        <script src="<?php echo site_url('resources/js/bootstrap-datetimepicker.min.js');?>"></script>
        <script src="<?php echo site_url('resources/js/global.js');?>"></script>
        <!-- Select2 -->
        <script src="https://adminlte.io/themes/dev/AdminLTE/plugins/select2/js/select2.full.min.js"></script>
        <!-- DataTables -->
        <!--<script src="<?php echo site_url('resources/js/jquery.dataTables.min.js');?>"></script>-->
        <script src="<?php echo site_url('resources/js/dataTables.bootstrap.min.js');?>"></script>
    </body>
</html>
