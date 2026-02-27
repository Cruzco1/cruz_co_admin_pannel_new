<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('images/logo3.png') . '/' }}">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset(env('ASSET_URL') . 'plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset(env('ASSET_URL') . 'plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset(env('ASSET_URL') . 'plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset(env('ASSET_URL') . 'plugins/jqvmap/jqvmap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset(env('ASSET_URL') . 'dist/css/adminlte.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet"
        href="{{ asset(env('ASSET_URL') . 'plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset(env('ASSET_URL') . 'plugins/daterangepicker/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset(env('ASSET_URL') . 'plugins/summernote/summernote-bs4.css') }}">
    <link rel="stylesheet"
        href="{{ asset(env('ASSET_URL') . 'plugins/datatables-bs4/css/datatables.bootstrap4.css') }}">
    <link rel="stylesheet"
        href="{{ asset(env('ASSET_URL') . '/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
    <!-- Google Font: Source Sans Pro -->
    @yield('style')
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .brand1-image {
            float: left;
            line-height: .8;
            max-height: 34px;
            width: auto;
            margin-left: .8rem;
            margin-right: .5rem;
            margin-top: -3px;
            border-radius: 50%;
        }

        .elevation-2 {
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
        }

        .modal.right .modal-dialog {
            position: fixed;
            margin-top: 56px;
            width: 320px;
            height: 100%;
            -webkit-transform: translate3d(0%, 0, 0);
            -ms-transform: translate3d(0%, 0, 0);
            -o-transform: translate3d(0%, 0, 0);
            transform: translate3d(0%, 0, 0);
        }


        .modal.right .modal-content {
            height: 100%;
            overflow-y: auto;
        }


        .modal.right .modal-body {
            padding: 0px;
        }

        /*Right*/
        .modal.right.fade .modal-dialog {
            right: 0px;
            -webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
            -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
            -o-transition: opacity 0.3s linear, right 0.3s ease-out;
            transition: opacity 0.3s linear, right 0.3s ease-out;
        }

        .modal.right.fade.in .modal-dialog {
            right: 0;
        }

        /* ----- MODAL STYLE ----- */
        .modal-content {
            border-radius: 0;
            border: none;
        }

        .modal-header {
            border-bottom-color: #EEEEEE;
            background-color: #FAFAFA;
        }

        /* ----- v CAN BE DELETED v ----- */
        body {
            background-color: #78909C;
        }

        .demo {
            padding-top: 60px;
            padding-bottom: 110px;
        }

        .btn-demo {
            margin: 15px;
            padding: 10px 15px;
            border-radius: 0;
            font-size: 16px;
            background-color: #FFFFFF;
        }

        .btn-demo:focus {
            outline: 0;
        }

        .nav-sidebar>.nav-item {
            margin-bottom: 0;
            width: 230px !important;
            font-size: 14px;
            text-wrap: wrap
        }

        .custom-scroll::-webkit-scrollbar {
            width: 5px !important;
            margin-right: 4px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            @apply bg-gray-secondary rounded-md
        }

        .custom-scroll ::-webkit-scrollbar-track {
            background: transparent;
        }

        .card-header {
            background-color: #40B6EE !important;
            color: white;
        }

        .btn-gold {
            background-color: #40B6EE;
            border-color: #40B6EE;
            color: #fff;
        }

        .btn-gold:hover {
            background-color: #40B6EE;
            border-color: #40B6EE;
            color: #fff;
        }

        .nav-link:hover {
            color: #40B6EE !important;
        }

        .sidebar-heading {
            font-size: 15px;
            /* font-weight: bold; */
        }

        .swal2-confirm {
            background-color: #40B6EE !important;
            border-color: #40B6EE !important;
        }

        .swal2-confirm:hover {
            background-color: #A6760C !important;
            /* darker on hover */
        }

        .breadcrumb-yellow a {
            color: #40B6EE !important;
            text-decoration: underline;
        }

        /* Override Bootstrap & DataTables pagination active button */
        div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-item.active .page-link {
            background-color: #40B6EE !important;
            /* Your yellow color */
            border-color: #40B6EE !important;
            color: #fff !important;
        }

        /* Optional: hover effect */
        div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-link:hover {
            background-color: #40B6EE !important;
            color: #fff !important;
        }

        /* Target all pagination links including Next/Previous */
        .dataTables_wrapper .dataTables_paginate .paginate_button a,
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: black !important;
            background-color: white !important;
            border: 1px solid #ccc !important;
        }

        /* Fix hover color (removes blue) */
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: black !important;
            background-color: #f0f0f0 !important;
            border: 1px solid #ccc !important;
        }

        /* Optional: Keep active page styled */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #40B6EE !important;
            color: white !important;
            border: 1px solid #40B6EE !important;
        }
    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-light" style="background: #40B6EE;">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars text-white"></i></a>
                </li>

                <li class="p-2 text-white">@yield('title')</li>

            </ul>



            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">


                <!-- Messages Dropdown Menu -->

                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="modal" data-target="#myModal2" href="#">
                        <i class="fas fa-bell text-white"></i>
                        <span class="badge badge-warning navbar-badge" id="notiBell"></span>
                    </a>
                </li>
                <li>
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <span class="text-white">{{ auth()->user()->name }}</span>
                        <!--<img src="{{ asset('images/user3-128x128.jpg') }}"class="brand1-image mx-2  elevation-2" alt="foodage">-->
                    </a>
                    <div class="dropdown-menu dropdown-menu-right mr-3">


                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i>Profile

                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('logout') }}" class="dropdown-item">
                            <i class="fas fa-envelope mr-2"></i> Logout

                        </a>

                    </div>
                </li>

            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-light-primary elevation-4">
            <!-- Brand Logo -->
            <a href="javascript:void(0)" class="brand-link"
                style="background-color:#fff; display: flex; flex-direction: column; align-items: center;">
                
                <img src="{{ asset('images/small_logo.png') }}" alt="Logo"
                    style="width: 120px; height: 80px; margin-bottom: 5px;">
                
                <span class="brand-text font-weight-bold" style="color:#40B6EE; text-align: center;">
                    {{ \App\Models\Setting::first()->name ?? 'LB' }}
                </span>

            </a>


            <!-- Sidebar -->
            <div class="sidebar custom-scroll">
                <!-- Sidebar user panel (optional) -->

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                            <!-- Add icons to the links using the .nav-icon class
                         with font-awesome or any other icon font library -->
                         <li class="nav-item">
                             <a class="nav-link @yield('dashboard_nav')" href="{{ route('admin.dashboard') }}">
                                 <i class="nav-icon fas fa-tachometer-alt"></i>
                                 <p class="sidebar-heading">Dashboard</p>
                                </a>
                            </li>
                            
                            <li class="nav-header" style=" margin-top: -19px; margin-bottom: 1px;">Users</li>
                            <li class="nav-item has-treeview @yield('driver_nav_open')">
                                <a href="#" class="nav-link @yield('driver_nav')">
                                    <i class="nav-icon fas fa-taxi"></i>
                                    <p class="sidebar-heading">Drivers Management <i
                                            class="right fas fa-angle-left"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.driver.index') }}"
                                            class="nav-link @yield('driver_index')">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">All Drivers</p>
                                        </a>
                                    </li>
                              
                                    <li class="nav-item">
                                        <a href="{{ route('admin.driver.create') }}"
                                            class="nav-link @yield('driver_create')">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">Add Drivers</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link @yield('user_nav')" href="{{ route('admin.user.index') }}">
                                    <i class="nav-icon fas fa-user-alt"></i>
                                    <p class="sidebar-heading">Users Management</p>
                                </a>
                            </li>


                            <li class="nav-header" style=" margin-top: -19px; margin-bottom: 1px;">Orders</li>

                            <li class="nav-item has-treeview @yield('add_order_nav_open')">
                                <a href="#" class="nav-link @yield('add_order_nav')">
                                    <i class="nav-icon fas fa-shopping-cart"></i>
                                    <p class="sidebar-heading">Orders Management <i
                                            class="right fas fa-angle-left"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.all_orders') }}"
                                            class="nav-link @yield('add_order_nav_index')">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">All Orders</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.complete_orders') }}"
                                            class="nav-link @yield('add_order_nav_create')">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">Completed Orders</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>



                            <li class="nav-header" style=" margin-top: -19px; margin-bottom: 1px;">Service Type</li>

                            <li class="nav-item has-treeview @yield('category_nav_open')">
                                <a href="#" class="nav-link @yield('category_nav')">
                                    <i class="fas fa-car nav-icon"></i> <!-- Changed icon -->
                                    <p class="sidebar-heading">
                                        Service Management
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.category.index') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">Add Service</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>


                            <li class="nav-header" style=" margin-top: -19px; margin-bottom: 1px;">Vehicle</li>

                            <li class="nav-item has-treeview @yield('vehicle_nav_open')">
                                <a href="#" class="nav-link @yield('vehicle_nav')">
                                    <i class="fas fa-car nav-icon"></i> <!-- Changed icon -->
                                    <p class="sidebar-heading">
                                        Vehicle Management
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.vehicle.index') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">Add Vehicles</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.vehicle_category.index') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">Vehicles Category</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>


                            <li class="nav-header" style=" margin-top: -19px; margin-bottom: 1px;">Finance Management
                            </li>

                            <li class="nav-item has-treeview @yield('earning_nav_open')">
                                <a href="#" class="nav-link @yield('earning_nav')">
                                    <i class="nav-icon fas fa-dollar-sign"></i>
                                    <p class="sidebar-heading">Earnings Management <i
                                            class="right fas fa-angle-left"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.driver_earning') }}"
                                            class="nav-link @yield('earning_nav_driver')">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p class="sidebar-heading">Driver Earnings</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                           
                            <li class="nav-header" style=" margin-top: -19px; margin-bottom: 1px;">General</li>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-address-book"></i>
                                    <p>
                                        Content Management
                                        <i class="right fas fa-angle-left"></i> {{-- dropdown arrow --}}
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.privacy.show') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Privacy Policy</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.terms.show') }}" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Terms & Conditions</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>


                            <li class="nav-item">
                                <a href="{{ route('admin.profile') }}" class="nav-link @yield('profile_nav')">
                                    <i class="nav-icon fas fa-user nav-icon"></i>
                                    <p class="sidebar-heading">Profile</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('logout') }}" class="nav-link">
                                    <i class="nav-icon fas fa-power-off nav-icon"></i>
                                    <p class="sidebar-heading">Logout</p>
                                </a>
                            </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <div id="app" class="content-wrapper">
            <!-- Content Header (Page header) -->
            @yield('content')
        </div>
    </div>
    <footer class="main-footer">
        <strong>Copyright &copy; {{ date('Y') }}
            <a href="https://digixvalley.com/" style="color: #40B6EE;">
                {{ \App\Models\Setting::first()->name ?? 'Hello' }}
            </a>.
        </strong>
        All rights reserved.
    </footer>

    <!-- Modal -->
    <!-- Notification panel -->

    <div class="modal right fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
        <div class="modal-dialog" role="document">
            <div class="modal-content pb-5">

                <div class="modal-header p-3">
                    <h4 class="modal-title" id="notiTitle"></h4>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"
                            style="float:left"><i class="fas fa-arrow-right"
                                style="margin-top:5px;"></i></span></button>
                </div>
                <div class="modal-body p-0 mb-5" id="notiBody">
                </div>

            </div><!-- modal-content -->
        </div><!-- modal-dialog -->
    </div><!-- modal -->
    <audio id="myAudio">
        <source src="{{ asset('notification.mp3') }}" type="audio/mpeg">
    </audio>
    <!-- </div>container -->


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('toast'))
            const toast = @json(session('toast'));

            const swalInstance = Swal.fire({
                icon: toast.type,
                title: toast.title,
                text: toast.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                width: '400px',
                padding: '1em',
                background: '#f8f9fa',
                backdrop: false,
                showClass: {
                    popup: 'animate__animated animate__fadeInRight'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutRight'
                }
            });

            // Add redirect handling if specified
            @if (isset(session('toast')['redirect']))
                swalInstance.then(() => {
                    window.location.href =
                        '{{ session('
                                                        toast ')[
                            '
                                                        redirect '
                        ] }}';
                });
            @endif
        @endif

        @if (session('alert'))
            const alert = @json(session('alert'));
            Swal.fire({
                icon: alert.type,
                title: alert.title,
                text: alert.message,
            });
        @endif
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6.11"></script>


    <!-- jQuery -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/jquery/jquery.min.js') }}"></script>
    <!-- Summernote -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script>
        $(function() {
            // Summernote
            $('.textarea').summernote()
        })
    </script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- ChartJS -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/chart.js/Chart.min.js') }}"></script>
    <!-- Sparkline -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/sparklines/sparkline.js') }}"></script>
    <!-- JQVMap -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset(env('ASSET_URL') . 'plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/jquery-knob/jquery.knob.min.js') }}"></script>
    <!-- daterangepicker -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset(env('ASSET_URL') . 'plugins/daterangepicker/daterangepicker.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}">
    </script>
    <!-- overlayScrollbars -->
    <script src="{{ asset(env('ASSET_URL') . 'plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset(env('ASSET_URL') . 'dist/js/adminlte.js') }}"></script>
    <script src="{{ asset(env('ASSET_URL') . 'plugins/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset(env('ASSET_URL') . 'plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset(env('ASSET_URL') . 'dist/js/pages/dashboard.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset(env('ASSET_URL') . 'dist/js/demo.js') }}"></script>

    @yield('script')
</body>

</html>
