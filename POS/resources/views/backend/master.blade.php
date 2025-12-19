<!doctype html>
<html lang="en" dir="ltr">

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="POS">
    <meta name="author" content="Decode">
    <meta name="keywords"
        content="pos, decode">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="{{url('/')}}/backend_assets/images/brand/favicon.ico" />

    <!-- TITLE -->
    <title> POS </title>

    <!-- BOOTSTRAP CSS -->
    <link id="style" href="{{url('/')}}/backend_assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- STYLE CSS -->
    <link href="{{url('/')}}/backend_assets/css/style.css" rel="stylesheet" />
    <link href="{{url('/')}}/backend_assets/css/dark-style.css" rel="stylesheet" />
    <link href="{{url('/')}}/backend_assets/css/transparent-style.css" rel="stylesheet">
    <link href="{{url('/')}}/backend_assets/css/skin-modes.css" rel="stylesheet" />
    <!-- CUSTOM CSS -->
    <link href="{{url('/')}}/backend_assets/css/custom.css" rel="stylesheet" />
    <link href="{{url('/')}}/backend_assets/css/highcharts.css" rel="stylesheet" />

    <!--- FONT-ICONS CSS -->
    <link href="{{url('/')}}/backend_assets/css/icons.css" rel="stylesheet" />

    <!-- COLOR SKIN CSS -->
    <link id="theme" rel="stylesheet" type="text/css" media="all" href="{{url('/')}}/backend_assets/colors/color1.css" />

    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="{{url('/')}}/backend_assets/vendor/font-awesome/css/font-awesome.min.css">

    <link href="https://cdn.datatables.net/buttons/2.3.2/css/buttons.dataTables.min.css" rel="stylesheet">

</head>

<body class="app sidebar-mini ltr light-mode">

    <!-- GLOBAL-LOADER -->
    <div id="global-loader">
        <!-- <img src="{{url('/')}}/backend_assets/images/loader.svg" class="loader-img" alt="Loader"> -->
    </div>
    <!-- /GLOBAL-LOADER -->

    <!-- PAGE -->
    <div class="page">
        <div class="page-main">

            <!-- app-Header -->
            <div class="app-header header sticky">
                <div class="container-fluid main-container">
                    <div class="d-flex">
                        <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-bs-toggle="sidebar" href="javascript:void(0)"></a>
                        <!-- sidebar-toggle-->
                        <?php 
                        $company_data2 = DB::table('company_profiles')->where('id',1)->first();
                        ?>
                        <a class="logo-horizontal " href="{{url('/')}}">
                            <img src="{{url('POS/public/'.$company_data2->image)}}" alt="Company Logo" class="img-fluid" style="border-radius: 50%">
                            
                        </a>
                        <!-- LOGO -->
                        
                        <div class="d-flex order-lg-2 ms-auto header-right-icons">
                            <!-- SEARCH -->
                            <button class="navbar-toggler navresponsive-toggler d-lg-none ms-auto" type="button"
                                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent-4"
                                aria-controls="navbarSupportedContent-4" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon fe fe-more-vertical"></span>
                            </button>
                            <div class="navbar navbar-collapse responsive-navbar p-0">
                                <div class="collapse navbar-collapse" id="navbarSupportedContent-4">
                                    <div class="d-flex order-lg-2">
                                        <div class="dropdown d-lg-none d-flex">
                                            <a href="javascript:void(0)" class="nav-link icon" data-bs-toggle="dropdown">
                                                <i class="fe fe-search"></i>
                                            </a>
                                            <div class="dropdown-menu header-search dropdown-menu-start">
                                                <div class="input-group w-100 p-2">
                                                    <input type="text" class="form-control" placeholder="Search....">
                                                    <div class="input-group-text btn btn-primary">
                                                        <i class="fa fa-search" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex country">
                                            <a class="nav-link icon theme-layout nav-link-bg layout-setting">
                                                <span class="dark-layout"><i class="fe fe-moon"></i></span>
                                                <span class="light-layout"><i class="fe fe-sun"></i></span>
                                            </a>
                                        </div>
                                        
                                        <!-- CART -->
                                        <div class="dropdown d-flex">
                                            <a class="nav-link icon full-screen-link nav-link-bg">
                                                <i class="fe fe-minimize fullscreen-button"></i>
                                            </a>
                                        </div>
                                        
                                        <!-- SIDE-MENU -->
                                        <div class="dropdown d-flex profile-1">
                                            <a href="javascript:void(0)" data-bs-toggle="dropdown" class="nav-link leading-none d-flex">
                                            @php
                                                $company_data = App\CompanyProfile::first();
                                            @endphp
                                            @if ($company_data->image != null)
                                                <img src="{{url('POS/public/'.$company_data->image)}}" alt="Company Logo" class="avatar profile-user brround cover-image">
                                            @else
                                                Image Here
                                            @endif
                                                
                                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                                <div class="drop-heading">
                                                    <div class="text-center">
                                                        <h5 class="text-dark mb-0 fs-14 fw-semibold">{{ Auth::user()->name }}</h5>
                                                        <small class="text-muted"></small>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider m-0 d-none"></div>
                                                <a class="dropdown-item d-none" href="profile.html">
                                                    <i class="dropdown-icon fe fe-user"></i> Profile
                                                </a>
                                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                    <i class="dropdown-icon fe fe-alert-circle"></i> Sign out
                                                </a>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /app-Header -->
            <!-- {{Auth::user()}} -->
            <!--APP-SIDEBAR-->
            <div class="sticky">
                <div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
                <div class="app-sidebar" style="overflow: scroll">
                    <div class="side-header">
                        <a class="header-brand1" href="{{url('/')}}">
                            @php
                                $company_data = App\CompanyProfile::first();
                            @endphp
                            @if ($company_data->image != null)
                                <img src="{{url('POS/public/'.$company_data->image)}}" alt="Company Logo" class="img-fluid" style="border-radius: 50%">
                            @else
                                Image Here
                            @endif
                        </a>
                        <!-- LOGO -->
                    </div> 
                    <div class="main-sidemenu">
                        <div class="slide-left disabled" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg"
                                fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z" />
                            </svg></div>
                        <ul class="side-menu">
                            
                            <li class="slide">
                                <a class="side-menu__item has-link" data-bs-toggle="slide" href="{{ url('/') }}"><i
                                        class="side-menu__icon fe fe-home"></i><span
                                        class="side-menu__label">Dashboard</span></a>
                            </li>

                    
                            @if(Auth::user()->customer == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-users"></i><span
                                        class="side-menu__label">  Customer </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    <li>
                                        <a href="{{url('customers/list/view')}}" class="slide-item"> 
                                            Manage Customer
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('register/customer/page')}}" class="slide-item"> 
                                            Add New Customer
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('customers/advance/payment')}}" class="slide-item"> 
                                            Advance Payment
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->customer == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-users"></i><span
                                        class="side-menu__label"> Supplier </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    <li>
                                        <a href="{{url('supplier/list/view')}}" class="slide-item"> 
                                            Manage Supplier
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('register/supplier/page')}}" class="slide-item"> 
                                            Add New Supplier
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('suppliers/advance/payment')}}" class="slide-item"> 
                                            Advance Payment
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->account == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href=""><i
                                class="side-menu__icon fe fe-shopping-bag"></i><span
                                class="side-menu__label">Banking</span><i
                                class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    <li>
                                        <a href="{{url('/getBankAccounts')}}" class="slide-item"> 
                                        Account List 
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('/getTransaction')}}" class="slide-item"> 
                                            Transaction List 
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-layers"></i><span
                                        class="side-menu__label">  Income-Expense </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    
                                    <li>
                                        <a href="{{url('income/list')}}" class="slide-item"> 
                                        Income
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('expense/list')}}" class="slide-item"> 
                                        Expense
                                        </a>
                                    </li>
                                    
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->category == 1)
                            <li>
                                <a class="side-menu__item has-link" href="{{url('category/subcategory/view')}}"><i
                                        class="side-menu__icon fe fe-layers"></i><span
                                        class="side-menu__label">Category-Subcategory</span></a>
                            </li>
                            @endif
                            @if(Auth::user()->product == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-package"></i><span
                                        class="side-menu__label"> Product Manage</span><i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    
                                    <li>
                                        <a href="{{url('add/product/page')}}" class="slide-item"> 
                                            Add New Product 
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('view/product')}}" class="slide-item"> 
                                            View Products
                                        </a>
                                    </li>
                                    
                                    <li>
                                        <a href="{{url('import/product')}}" class="slide-item"> 
                                            Import Products
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('print/barcode/0/0')}}" class="slide-item"> 
                                            Print Barcode
                                        </a> 
                                    </li>
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->product == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-layers"></i><span
                                        class="side-menu__label">  Stock </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    <li>
                                        <a href="{{url('/product/stock/')}}" class="slide-item"> 
                                            Product Stock
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('category/wise/stock/page')}}" class="slide-item"> 
                                            Category-Wise Stock
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->buy == 1)
                            <li class="slide">
                                
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                class="side-menu__icon fe fe-shopping-bag"></i><span
                                class="side-menu__label"> Buy Product </span><i
                                class="angle fe fe-chevron-right"></i></a>        
                                <ul class="slide-menu">
                                    
                                    <li>
                                        <a href="{{url('buy/new/product')}}" class="slide-item"> 
                                            Buy New Product
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('buying/history/page')}}" class="slide-item"> 
                                            Buying History
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('buying/due/page')}}" class="slide-item"> 
                                            Buying Due List
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('generate/buy/report/page')}}" class="slide-item"> 
                                            Generate Report
                                        </a> 
                                    </li>
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->sale == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fa fa-balance-scale"></i><span
                                        class="side-menu__label">  Sales </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    
                                    <li>
                                        <a href="{{url('sale/new/product')}}" class="slide-item"> 
                                            Sale Products
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('/salling/history/page')}}" class="slide-item"> 
                                            Sales Invoices
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('salling/due/page')}}" class="slide-item"> 
                                            Sales Due List
                                        </a> 
                                    </li>
                                    <li>
                                        <a href="{{url('return/sale')}}" class="slide-item"> 
                                            Sales Return
                                        </a> 
                                    </li>
                                    
                                    <li>
                                        <a href="{{url('generate/sale/report/page')}}" class="slide-item"> 
                                            Generate Report
                                        </a> 
                                    </li> 
                                </ul>
                            </li>
                            @endif
                            @if(Auth::user()->user == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-users"></i><span
                                        class="side-menu__label">Users</span><i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    <li>
                                        <a href="{{url('user/role/list')}}" class="slide-item"> 
                                            User Role
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('user/list/view')}}" class="slide-item"> 
                                             User List [ <span class="text-success">{{App\User::count()}}</span> ] [ <span class="text-warning">{{App\User::where('is_active',0)->count()}}</span> ]
                                        </a>
                                    </li>
                                    
                                    <li class="d-none">
                                        <a href="{{url('employee/list/view')}}" class="slide-item"> 
                                            Employees [ <span class="text-success">{{App\User::where('user_role','employee')->count()}}</span> ] [ <span class="text-warning">{{App\User::where('user_role','employee')->where('is_active',0)->count()}}</span> ]
                                        </a>
                                    </li>
                                    
                                </ul>
                            </li> 
                            @endif
                            <li class="slide d-none">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-users"></i><span
                                        class="side-menu__label">  User Role </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    <li>
                                        <a href="{{url('user/role/list')}}" class="slide-item"> 
                                            User Role
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('add/user/role')}}" class="slide-item"> 
                                            Add User Role
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            @if(Auth::user()->sale == 1)

                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fe fe-layers"></i><span
                                        class="side-menu__label">  Reports </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    
                                    <li>
                                        <a href="{{url('customer/sales/report')}}" class="slide-item"> 
                                            Customer Wise Sales 
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('employee/sales/report')}}" class="slide-item"> 
                                            Employee Wise Sales 
                                        </a>
                                    </li>
                                    
                                </ul>
                            @endif
                            @if(Auth::user()->settings == 1)
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" style="cursor: pointer"><i
                                        class="side-menu__icon fa fa-gear"></i><span
                                        class="side-menu__label">  Settings </span> <i
                                        class="angle fe fe-chevron-right"></i></a>
                                <ul class="slide-menu">
                                    
                                    <li>
                                        <a href="{{url('company/profile/page')}}" class="slide-item"> 
                                            Company Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{url('settings')}}" class="slide-item"> 
                                            Settings
                                        </a>
                                    </li>
                                    
                                </ul>
                            </li>

                            <li class="d-none">
                                <a class="side-menu__item has-link" href="{{url('company/profile/page')}}"><i
                                class="side-menu__icon fa fa-gear"></i><span
                                class="side-menu__label">Company Profile</span></a>
                            </li> 

                            <li class="d-none">
                                <a class="side-menu__item has-link" href="{{url('settings')}}"><i
                                class="side-menu__icon fa fa-gear"></i><span
                                class="side-menu__label">Settings</span></a>
                            </li> 
                           
                        </ul>
                        @endif
                        <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                                width="24" height="24" viewBox="0 0 24 24">
                                <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z" />
                            </svg></div>
                    </div>
                </div>
                <!--/APP-SIDEBAR-->
            </div>

            <!--app-content open-->
            <div class="main-content app-content mt-0">
                @yield('content')
            </div>
            <!--app-content close-->

        </div>

        <!-- Sidebar-right -->
        <div class="sidebar sidebar-right sidebar-animate">
            <div class="panel panel-primary card mb-0 shadow-none border-0">
                <div class="tab-menu-heading border-0 d-flex p-3">
                    <div class="card-title mb-0"><i class="fe fe-bell me-2"></i><span
                            class=" pulse"></span>Notifications</div>
                    <div class="card-options ms-auto">
                        <a href="javascript:void(0);" class="sidebar-icon text-end float-end me-3 mb-1"
                            data-bs-toggle="sidebar-right" data-target=".sidebar-right"><i
                                class="fe fe-x text-white"></i></a>
                    </div>
                </div>
                <div class="panel-body tabs-menu-body latest-tasks p-0 border-0">
                    <div class="tabs-menu border-bottom">
                        <!-- Tabs -->
                        <ul class="nav panel-tabs">
                            <li class=""><a href="#side1" class="active" data-bs-toggle="tab"><i
                                        class="fe fe-settings me-1"></i>Feeds</a></li>
                            <li><a href="#side2" data-bs-toggle="tab"><i class="fe fe-message-circle"></i> Chat</a></li>
                            <li><a href="#side3" data-bs-toggle="tab"><i class="fe fe-anchor me-1"></i>Timeline</a></li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="side1">
                            <div class="p-3 fw-semibold ps-5">Feeds</div>
                            <div class="card-body pt-2">
                                <div class="browser-stats">
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span class="feeds avatar-circle brround bg-primary-transparent"><i
                                                    class="fe fe-user text-primary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">New user registered</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-secondary brround bg-secondary-transparent"><i
                                                    class="fe fe-shopping-cart text-secondary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">New order delivered</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-danger brround bg-danger-transparent"><i
                                                    class="fe fe-bell text-danger"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">You have pending tasks</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-warning brround bg-warning-transparent"><i
                                                    class="fe fe-gitlab text-warning"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">New version arrived</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-pink brround bg-pink-transparent"><i
                                                    class="fe fe-database text-pink"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Server #1 overloaded</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-info brround bg-info-transparent"><i
                                                    class="fe fe-check-circle text-info"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">New project launched</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                    <a href="javascript:void(0)"><i class="fe fe-x"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 fw-semibold ps-5">Settings</div>
                            <div class="card-body pt-2">
                                <div class="browser-stats">
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span class="feeds avatar-circle brround bg-primary-transparent"><i
                                                    class="fe fe-settings text-primary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">General Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-secondary brround bg-secondary-transparent"><i
                                                    class="fe fe-map-pin text-secondary"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Map Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-danger brround bg-danger-transparent"><i
                                                    class="fe fe-headphones text-danger"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Support Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-warning brround bg-warning-transparent"><i
                                                    class="fe fe-credit-card text-warning"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Payment Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-sm-2 mb-sm-0 mb-3">
                                            <span
                                                class="feeds avatar-circle avatar-circle-pink brround bg-pink-transparent"><i
                                                    class="fe fe-bell text-pink"></i></span>
                                        </div>
                                        <div class="col-sm-10 ps-sm-0">
                                            <div class="d-flex align-items-end justify-content-between ms-2">
                                                <h6 class="">Notification Settings</h6>
                                                <div>
                                                    <a href="javascript:void(0)"><i class="fe fe-settings me-1"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="side2">
                            <div class="list-group list-group-flush">
                                <div class="pt-3 fw-semibold ps-5">Today</div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/2.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Addie Minstra</div>
                                            <p class="mb-0 fs-12 text-muted"> Hey! there I' am available.... </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/11.jpg"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Rose Bush</div>
                                            <p class="mb-0 fs-12 text-muted"> Okay...I will be waiting for you </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/10.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Claude Strophobia</div>
                                            <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                            </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/13.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Eileen Dover</div>
                                            <p class="mb-0 fs-12 text-muted"> New product Launching... </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/12.jpg"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Willie Findit</div>
                                            <p class="mb-0 fs-12 text-muted"> Okay...I will be waiting for you </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/15.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Manny Jah</div>
                                            <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                            </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/4.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Cherry Blossom</div>
                                            <p class="mb-0 fs-12 text-muted"> Hey! there I' am available....</p>
                                        </a>
                                    </div>
                                </div>
                                <div class="pt-3 fw-semibold ps-5">Yesterday</div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/7.jpg"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Simon Sais</div>
                                            <p class="mb-0 fs-12 text-muted">Schedule Realease...... </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/9.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Laura Biding</div>
                                            <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                            </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/2.jpg"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Addie Minstra</div>
                                            <p class="mb-0 fs-12 text-muted">Contact me for details....</p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/9.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Ivan Notheridiya</div>
                                            <p class="mb-0 fs-12 text-muted"> Hi we can explain our new project......
                                            </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/14.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Dulcie Veeta</div>
                                            <p class="mb-0 fs-12 text-muted"> Okay...I will be waiting for you </p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/11.jpg"></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Florinda Carasco</div>
                                            <p class="mb-0 fs-12 text-muted">New product Launching...</p>
                                        </a>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="../assets/images/users/4.jpg"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <a href="chat.html">
                                            <div class="fw-semibold text-dark" data-bs-toggle="modal"
                                                data-target="#chatmodel">Cherry Blossom</div>
                                            <p class="mb-0 fs-12 text-muted">cherryblossom@gmail.com</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="side3">
                            <ul class="task-list timeline-task">
                                <li class="d-sm-flex mt-4">
                                    <div>
                                        <i class="task-icon1"></i>
                                        <h6 class="fw-semibold">Task Finished<span
                                                class="text-muted fs-11 mx-2 fw-normal">09 July 2021</span></h6>
                                        <p class="text-muted fs-12">Adam Berry finished task on<a href="javascript:void(0)"
                                                class="fw-semibold"> Project Management</a></p>
                                    </div>
                                    <div class="ms-auto d-md-flex me-3">
                                        <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                        <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                    </div>
                                </li>
                                <li class="d-sm-flex">
                                    <div>
                                        <i class="task-icon1"></i>
                                        <h6 class="fw-semibold">New Comment<span
                                                class="text-muted fs-11 mx-2 fw-normal">05 July 2021</span></h6>
                                        <p class="text-muted fs-12">Victoria commented on Project <a href="javascript:void(0)"
                                                class="fw-semibold"> AngularJS Template</a></p>
                                    </div>
                                    <div class="ms-auto d-md-flex me-3">
                                        <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                        <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                    </div>
                                </li>
                                <li class="d-sm-flex">
                                    <div>
                                        <i class="task-icon1"></i>
                                        <h6 class="fw-semibold">New Comment<span
                                                class="text-muted fs-11 mx-2 fw-normal">25 June 2021</span></h6>
                                        <p class="text-muted fs-12">Victoria commented on Project <a href="javascript:void(0)"
                                                class="fw-semibold"> AngularJS Template</a></p>
                                    </div>
                                    <div class="ms-auto d-md-flex me-3">
                                        <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                        <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                    </div>
                                </li>
                                <li class="d-sm-flex">
                                    <div>
                                        <i class="task-icon1"></i>
                                        <h6 class="fw-semibold">Task Overdue<span
                                                class="text-muted fs-11 mx-2 fw-normal">14 June 2021</span></h6>
                                        <p class="text-muted mb-0 fs-12">Petey Cruiser finished task <a href="javascript:void(0)"
                                                class="fw-semibold"> Integrated management</a></p>
                                    </div>
                                    <div class="ms-auto d-md-flex me-3">
                                        <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                        <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                    </div>
                                </li>
                                <li class="d-sm-flex">
                                    <div>
                                        <i class="task-icon1"></i>
                                        <h6 class="fw-semibold">Task Overdue<span
                                                class="text-muted fs-11 mx-2 fw-normal">29 June 2021</span></h6>
                                        <p class="text-muted mb-0 fs-12">Petey Cruiser finished task <a href="#"
                                                class="fw-semibold"> Integrated management</a></p>
                                    </div>
                                    <div class="ms-auto d-md-flex me-3">
                                        <a href="#" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                        <a href="#" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                    </div>
                                </li>
                                <li class="d-sm-flex">
                                    <div>
                                        <i class="task-icon1"></i>
                                        <h6 class="fw-semibold">Task Finished<span
                                                class="text-muted fs-11 mx-2 fw-normal">09 July 2021</span></h6>
                                        <p class="text-muted fs-12">Adam Berry finished task on<a href="javascript:void(0)"
                                                class="fw-semibold"> Project Management</a></p>
                                    </div>
                                    <div class="ms-auto d-md-flex me-3">
                                        <a href="javascript:void(0)" class="text-muted me-2"><span class="fe fe-edit"></span></a>
                                        <a href="javascript:void(0)" class="text-muted"><span class="fe fe-trash-2"></span></a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/Sidebar-right-->

        

        <!-- FOOTER -->
        <footer class="footer">
            <div class="container">
                <div class="row align-items-center flex-row-reverse">
                    <div class="col-md-12 col-sm-12 text-center">
                        Copyright © <span id="year"></span> <a href="#">POS</a>. Designed with <span
                            class="fa fa-heart text-danger"></span> by <a href="https://decode-lab.com/" target="_blank"> Decode Lab </a> All rights reserved.
                    </div>
                </div>
            </div>
        </footer>
        <!-- FOOTER END -->

    </div>

    <!-- BACK-TO-TOP -->
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- JQUERY JS -->
    <script src="{{url('/')}}/backend_assets/js/jquery.min.js"></script>

    <!-- BOOTSTRAP JS -->
    <script src="{{url('/')}}/backend_assets/plugins/bootstrap/js/popper.min.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!-- SPARKLINE JS-->
    <script src="{{url('/')}}/backend_assets/js/jquery.sparkline.min.js"></script>

    <!-- Sticky js -->
    <script src="{{url('/')}}/backend_assets/js/sticky.js"></script>

    <!-- CHART-CIRCLE JS-->
    <script src="{{url('/')}}/backend_assets/js/circle-progress.min.js"></script>

    <!-- PIETY CHART JS-->
    <script src="{{url('/')}}/backend_assets/plugins/peitychart/jquery.peity.min.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/peitychart/peitychart.init.js"></script>

    <!-- SIDEBAR JS -->
    <script src="{{url('/')}}/backend_assets/plugins/sidebar/sidebar.js"></script>

    <!-- Perfect SCROLLBAR JS-->
    <!-- <script src="{{url('/')}}/backend_assets/plugins/p-scroll/perfect-scrollbar.js"></script> --> -->
    <!-- <script src="{{url('/')}}/backend_assets/plugins/p-scroll/pscroll.js"></script> -->
    <!-- <script src="{{url('/')}}/backend_assets/plugins/p-scroll/pscroll-1.js"></script> -->

    <!-- INTERNAL CHARTJS CHART JS-->
    <script src="{{url('/')}}/backend_assets/plugins/chart/Chart.bundle.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/chart/rounded-barchart.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/chart/utils.js"></script>

    <!-- INTERNAL SELECT2 JS -->
    <script src="{{url('/')}}/backend_assets/plugins/select2/select2.full.min.js"></script>

    <!-- INTERNAL Data tables js-->
    <script src="{{url('/')}}/backend_assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/datatable/js/dataTables.bootstrap5.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/datatable/dataTables.responsive.min.js"></script>

    <!-- INTERNAL APEXCHART JS -->
    <script src="{{url('/')}}/backend_assets/js/apexcharts.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/apexchart/irregular-data-series.js"></script>

    <!-- INTERNAL Flot JS -->
    <script src="{{url('/')}}/backend_assets/plugins/flot/jquery.flot.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/flot/jquery.flot.fillbetween.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/flot/chart.flot.sampledata.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/flot/dashboard.sampledata.js"></script>

    <!-- INTERNAL Vector js -->
    <script src="{{url('/')}}/backend_assets/plugins/jvectormap/jquery-jvectormap-2.0.2.min.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>

    <!-- SIDE-MENU JS-->
    <script src="{{url('/')}}/backend_assets/plugins/sidemenu/sidemenu.js"></script>

	<!-- TypeHead js -->
	<!-- <script src="{{url('/')}}/backend_assets/plugins/bootstrap5-typehead/autocomplete.js"></script> -->
    <!-- <script src="{{url('/')}}/backend_assets/js/typehead.js"></script> -->

    <!-- INTERNAL INDEX JS -->
    <script src="{{url('/')}}/backend_assets/js/index1.js"></script>

    <!-- Color Theme js -->
    <script src="{{url('/')}}/backend_assets/js/themeColors.js"></script>

    <!-- CUSTOM JS -->
    <script src="{{url('/')}}/backend_assets/js/custom.js"></script>

    <!-- INTERNAL Bootstrap-Datepicker js-->
    <script src="{{url('/')}}/backend_assets/plugins/bootstrap-datepicker/bootstrap-datepicker.js"></script>

    <!-- BOOTSTRAP-DATERANGEPICKER JS -->
    <script src="{{url('/')}}/backend_assets/plugins/bootstrap-daterangepicker/moment.min.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- INTERNAL Bootstrap-Datepicker js-->
    <script src="{{url('/')}}/backend_assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

    <!-- DATEPICKER JS -->
    <script src="{{url('/')}}/backend_assets/plugins/date-picker/date-picker.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/date-picker/jquery-ui.js"></script>
    <script src="{{url('/')}}/backend_assets/plugins/input-mask/jquery.maskedinput.js"></script>

    <!-- jquery ui  -->
    <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css"
         rel = "stylesheet">
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.min.js" integrity="sha256-eGE6blurk5sHj+rmkfsGYeKyZx3M4bG+ZlFyA7Kns7E=" crossorigin="anonymous"></script>

    <script src="//kit.fontawesome.com/c218529370.js"></script>


    <script src="https://cdn.datatables.net/buttons/2.3.2/js/dataTables.buttons.min.js"> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"> </script>
    <script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.html5.min.js"> </script>

    <!-- High chart -->
    <script src="{{url('/')}}/backend_assets/js/highcharts.js"></script>
    <script src="{{url('/')}}/backend_assets/js/highcharts-3d.js"></script>
    <script src="{{url('/')}}/backend_assets/js/export-data.js"></script>
    <script src="{{url('/')}}/backend_assets/js/accessibility.js"></script>

    @yield('footer_js')

</body>

</html>