<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Panel</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/vendor/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/vendor/font-awesome/css/font-awesome.min.css">
    <!-- Fontastic Custom icon font-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/css/fontastic.css">
    <!-- Google fonts - Roboto -->
    <link rel="stylesheet" href="//fonts.googleapis.com/css?family=Roboto:300,400,500,700">
    <!-- jQuery Circle-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/css/grasp_mobile_progress_circle-1.0.0.min.css">
    <!-- Custom Scrollbar-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/css/style.default.css" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/css/custom.css">
    <!-- Favicon-->
    <link rel="shortcut icon" href="{{url('/')}}/backend_assets/img/icon1.png">



    @yield('header_css')



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>

</head>
  <body>


    <!-- Side Navbar -->
    <nav class="side-navbar">
      <div class="side-navbar-wrapper">
        <!-- Sidebar Header    -->
        <div class="sidenav-header d-flex align-items-center justify-content-center">
          <!-- User Info-->
          <div class="sidenav-header-inner text-center"><img src="" alt="{{Auth::user()->user_role}}" class="img-fluid rounded-circle">
            <h2 class="h6 mb-3">
                @if(Auth::user()->name != null)
                    {{Auth::user()->name}}
                @endif
            </h2>
          </div>
          <!-- Small Brand information, appears on minimized sidebar-->
          <div class="sidenav-header-logo"><a href="index.html" class="brand-small text-center"><strong class="text-primary">POS</strong></a></div>
        </div>
        <!-- Sidebar Navigation Menus-->
        <div class="main-menu">
          <h5 class="sidenav-heading">Control Panel</h5>
          <ul id="side-main-menu" class="side-menu list-unstyled">
              @if(Auth::user()->user_role == "admin")
                <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i class="side-menu__icon fe fe-users"></i>User Lists</a>
                    <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                        <li><a href="{{url('customers/list/view')}}">Customers [ <span class="text-success">{{App\User::where('user_role','customer')->count()}}</span> ] [ <span class="text-warning">{{App\User::where('user_role','customer')->where('is_active',0)->count()}}</span> ]</a></li>
                        <li><a href="{{url('supplier/list/view')}}">Suppliers [ <span class="text-success">{{App\User::where('user_role','supplier')->count()}}</span> ] [ <span class="text-warning">{{App\User::where('user_role','supplier')->where('is_active',0)->count()}}</span> ]</a></li>
                        <li><a href="{{url('employee/list/view')}}">Employees [ <span class="text-success">{{App\User::where('user_role','employee')->count()}}</span> ] [ <span class="text-warning">{{App\User::where('user_role','employee')->where('is_active',0)->count()}}</span> ]</a></li>
                    </ul>
                </li>
                <li><a href="{{url('category/subcategory/view')}}"> <i class="fab fa-mendeley"></i>Category-Subcategory</a></li>
                <li><a href="#exampledropdownDropdown1" aria-expanded="false" data-toggle="collapse"> <i class="fas fa-box-open"></i>Products [ <span class="text-warning">{{App\Product::count()}}</span> ]</a>
                    <ul id="exampledropdownDropdown1" class="collapse list-unstyled ">
                        <li><a href="{{url('add/product/page')}}"> Add New Product</a></li>
                        <li><a href="{{url('view/product')}}"> View Products</a></li>
                        <li><a href="{{url('category/wise/stock/page')}}"> Category-Wise Stock</a></li>
                    </ul>
                </li>
                <li><a href="#exampledropdownDropdown2" aria-expanded="false" data-toggle="collapse"> <i class="fas fa-cart-plus"></i> Buying Details</a>
                    <ul id="exampledropdownDropdown2" class="collapse list-unstyled ">
                        <li><a href="{{url('buy/new/product')}}"> Buy New Product</a></li>
                        <li><a href="{{url('buying/history/page')}}"> Buying History</a></li>
                        <li><a href="{{url('buying/due/page')}}"> Buying Due List</a></li>
                        <li><a href="{{url('register/supplier/page')}}"> Vendor Registartion</a></li>
                        <li><a href="{{url('generate/buy/report/page')}}"> Generate Report</a></li>
                    </ul>
                </li>
                <li><a href="#exampledropdownDropdown3" aria-expanded="false" data-toggle="collapse"> <i class="fas fa-coins"></i> Sales Details</a>
                    <ul id="exampledropdownDropdown3" class="collapse list-unstyled ">
                        <li><a href="{{url('sale/new/product')}}"> Sale Products</a></li>
                        <li><a href="{{url('salling/history/page')}}"> Sales History</a></li>
                        <li><a href="{{url('salling/due/page')}}"> Sales Due List</a></li>
                        <li><a href="{{url('register/customer/page')}}"> Customer Registartion</a></li>
                        <li><a href="{{url('generate/sale/report/page')}}"> Generate Report</a></li>
                    </ul>
                </li>
                {{-- <li><a href="#exampledropdownDropdown4" aria-expanded="false" data-toggle="collapse"> <i class="fas fa-user-tag"></i> Customers Detail</a>
                    <ul id="exampledropdownDropdown4" class="collapse list-unstyled ">
                        <li><a href="#"> Sales History</a></li>
                    </ul>
                </li>
                <li><a href="#exampledropdownDropdown5" aria-expanded="false" data-toggle="collapse"> <i class="fas fa-people-carry"></i> Suppliers Detail</a>
                    <ul id="exampledropdownDropdown5" class="collapse list-unstyled ">
                        <li><a href="{{url('supplier/track/records')}}"> Buy History</a></li>
                    </ul>
                </li>
                <li><a href="#exampledropdownDropdown6" aria-expanded="false" data-toggle="collapse"> <i class="fas fa-user-clock"></i> Employees Detail</a>
                    <ul id="exampledropdownDropdown6" class="collapse list-unstyled ">
                        <li><a href="#"> Sales History</a></li>
                        <li><a href="#"> Calculate Comission</a></li>
                    </ul>
                </li> --}}
                <li><a href="{{url('company/profile/page')}}"> <i class="fas fa-cog"></i> Settings</a></li>
              @endif
          </ul>
        </div>
      </div>
    </nav>
    <div class="page">
      <!-- navbar-->
      <header class="header">
        <nav class="navbar">
          <div class="container-fluid">
            <div class="navbar-holder d-flex align-items-center justify-content-between">
              <div class="navbar-header"><a id="toggle-btn" href="#" class="menu-btn"><i class="icon-bars"> </i></a><a href="{{url('/home')}}" class="navbar-brand">
                  <div class="brand-text d-none d-md-inline-block"><strong class="text-primary">Dashboard</strong></div></a></div>
                <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center">
                <!-- Notifications dropdown-->

                <!-- Log out-->
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name }} <span class="caret"></span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
          </div>
        </nav>
      </header>





      @yield('content')




      <footer class="main-footer">
            <div class="container-fluid">
              <div class="row">
                <div class="col-sm-6">
                  <p>Your company &copy; 2019</p>
                </div>
              </div>
            </div>
          </footer>
        </div>


        <!-- JavaScript files-->
        <script src="{{url('/')}}/backend_assets/vendor/jquery/jquery.min.js"></script>
        <script src="{{url('/')}}/backend_assets/vendor/popper.js/umd/popper.min.js"> </script>
        <script src="{{url('/')}}/backend_assets/vendor/bootstrap/js/bootstrap.min.js"></script>
        <script src="{{url('/')}}/backend_assets/js/grasp_mobile_progress_circle-1.0.0.min.js"></script>
        <script src="{{url('/')}}/backend_assets/vendor/jquery.cookie/jquery.cookie.js"> </script>
        <script src="{{url('/')}}/backend_assets/vendor/chart.js/Chart.min.js"></script>
        <script src="{{url('/')}}/backend_assets/vendor/jquery-validation/jquery.validate.min.js"></script>
        <script src="{{url('/')}}/backend_assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="{{url('/')}}/backend_assets/js/charts-home.js"></script>
        <!-- Main File-->
        <script src="{{url('/')}}/backend_assets/js/front.js"></script>
        <script src="//kit.fontawesome.com/c218529370.js"></script>


        @yield('footer_js')


      </body>
    </html>
