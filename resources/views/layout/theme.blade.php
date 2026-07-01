<!doctype html>
<html lang="en" dir="ltr">

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Zanex – Bootstrap  Admin & Dashboard Template">
    <meta name="author" content="Spruko Technologies Private Limited">
    <meta name="keywords"
        content="admin, dashboard, dashboard ui, admin dashboard template, admin panel dashboard, admin panel html, admin panel html template, admin panel template, admin ui templates, administrative templates, best admin dashboard, best admin templates, bootstrap 4 admin template, bootstrap admin dashboard, bootstrap admin panel, html css') }} admin templates, html5 admin template, premium bootstrap templates, responsive admin template, template admin bootstrap 4, themeforest html">

    <!-- FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('theme/images/brand/favicon.ico') }}" />

    <!-- TITLE -->
    <title>Blogs</title>

    <!-- BOOTSTRAP -->
    <link href="{{ asset('theme/plugins/bootstrap/css') }}" rel="stylesheet" />

    <!-- STYLE css') }} -->
    <link href="{{ asset('theme/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('theme/css/dark-style.css') }}" rel="stylesheet" />
    <link href="{{ asset('theme/css/skin-modes.css') }}" rel="stylesheet" />
    <link href="{{ asset('theme/css/transparent-style.css') }}" rel="stylesheet" />

    <!--- FONT-ICONS css') }} -->
    <link href="{{ asset('theme/css/icons.css') }}" rel="stylesheet" />

    <!-- COLOR SKIN css') }} -->
    <link id="theme" rel="stylesheet" type="text/css" media="all"
        href="{{ asset('theme/colors/color1.css') }}" />

</head>

<body class="app sidebar-mini ltr light-mode">

    <!-- GLOBAL-LOADER -->
    <div id="global-loader">
        <img src="{{ asset('theme/images/loader.svg') }}" class="loader-img" alt="Loader">
    </div>
    <!-- /GLOBAL-LOADER -->

    <!-- PAGE -->
    <div class="page">
        <div class="page-main">

            <!-- app-Header -->
            <div class="app-header header sticky" style="padding-left: 0px !important;">
                <div class="container-fluid main-container">
                    <div class="d-flex align-items-center">
                        <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-bs-toggle="sidebar"
                            href="javascript:void(0);"></a>
                        <div class="responsive-logo">
                            <a href="index.html" class="header-logo">
                                <img src="{{ asset('theme/images/brand/logo-3.png') }}" class="mobile-logo logo-1"
                                    alt="logo">
                                <img src="{{ asset('theme/images/brand/logo.png') }}" class="mobile-logo dark-logo-1"
                                    alt="logo">
                            </a>
                        </div>
                        <!-- sidebar-toggle-->
                        <a class="logo-horizontal " href="index.html">
                            <img src="{{ asset('theme/images/brand/logo.png') }}" class="header-brand-img desktop-logo"
                                alt="logo">
                            <img src="{{ asset('theme/images/brand/logo-3.png') }}"
                                class="header-brand-img light-logo1" alt="logo">
                        </a>
                        <!-- LOGO -->
                        <div class="main-header-center ms-3 d-none d-lg-block">
                            <input class="form-control" placeholder="Search for anything..." type="search"> <button
                                class="btn"><i class="fa fa-search" aria-hidden="true"></i></button>
                        </div>
                        <!-- Center Navigation -->
                        <div class="mx-auto d-none d-lg-block">
                            <ul class="navbar-nav flex-row">
                                <li class="nav-item mx-3">
                                    <a class="nav-link text-dark" href="/">Home</a>
                                </li>
                                <li class="nav-item mx-3">
                                    <a class="nav-link text-dark" href="{{ route('about') }}">About</a>
                                </li>
                                <li class="nav-item mx-3">
                                    <a class="nav-link text-dark" href="contact.html">Contact</a>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex order-lg-2 ms-auto header-right-icons">
                            <!-- SEARCH -->
                            <button class="navbar-toggler navresponsive-toggler d-lg-none ms-auto" type="button"
                                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent-4"
                                aria-controls="navbarSupportedContent-4" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon fe fe-more-vertical text-dark"></span>
                            </button>
                            <div class="navbar navbar-collapse responsive-navbar p-0">
                                <div class="collapse navbar-collapse" id="navbarSupportedContent-4">
                                    <div class="d-flex order-lg-2">
                                        <div class="dropdown d-block d-lg-none">
                                            <a href="javascript:void(0);" class="nav-link icon"
                                                data-bs-toggle="dropdown">
                                                <i class="fe fe-search"></i>
                                            </a>
                                            <div class="dropdown-menu header-search dropdown-menu-start">
                                                <div class="input-group w-100 p-2">
                                                    <input type="text" class="form-control"
                                                        placeholder="Search....">
                                                    <div class="input-group-text btn btn-primary">
                                                        <i class="fa fa-search" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown d-md-flex">
                                            <a class="nav-link icon theme-layout nav-link-bg layout-setting">
                                                <span class="dark-layout"><i class="fe fe-moon"></i></span>
                                                <span class="light-layout"><i class="fe fe-sun"></i></span>
                                            </a>
                                        </div>
                                        <!-- Theme-Layout -->
                                        <div class="dropdown d-md-flex">
                                            <a class="nav-link icon full-screen-link nav-link-bg">
                                                <i class="fe fe-minimize fullscreen-button"></i>
                                            </a>
                                        </div>
                                        <!-- FULL-SCREEN -->
                                        <div class="dropdown d-md-flex notifications">
                                            <a class="nav-link icon" data-bs-toggle="dropdown"><i
                                                    class="fe fe-bell"></i><span class=" pulse"></span>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow ">
                                                <div class="drop-heading border-bottom">
                                                    <div class="d-flex">
                                                        <h6 class="mt-1 mb-0 fs-16 fw-semibold">You have Notification
                                                        </h6>
                                                        <div class="ms-auto">
                                                            <span class="badge bg-success rounded-pill">3</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="notifications-menu">
                                                    <a class="dropdown-item d-flex" href="chat.html">
                                                        <div
                                                            class="me-3 notifyimg  bg-primary-gradient brround box-shadow-primary">
                                                            <i class="fe fe-message-square"></i>
                                                        </div>
                                                        <div class="mt-1">
                                                            <h5 class="notification-label mb-1">New review received
                                                            </h5>
                                                            <span class="notification-subtext">2 hours ago</span>
                                                        </div>
                                                    </a>
                                                    <a class="dropdown-item d-flex" href="chat.html">
                                                        <div
                                                            class="me-3 notifyimg  bg-secondary-gradient brround box-shadow-primary">
                                                            <i class="fe fe-mail"></i>
                                                        </div>
                                                        <div class="mt-1">
                                                            <h5 class="notification-label mb-1">New Mails Received</h5>
                                                            <span class="notification-subtext">1 week ago</span>
                                                        </div>
                                                    </a>
                                                    <a class="dropdown-item d-flex" href="cart.html">
                                                        <div
                                                            class="me-3 notifyimg  bg-success-gradient brround box-shadow-primary">
                                                            <i class="fe fe-shopping-cart"></i>
                                                        </div>
                                                        <div class="mt-1">
                                                            <h5 class="notification-label mb-1">New Order Received</h5>
                                                            <span class="notification-subtext">1 day ago</span>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="dropdown-divider m-0"></div>
                                                <a href="javascript:void(0);"
                                                    class="dropdown-item text-center p-3 text-muted">View all
                                                    Notification</a>
                                            </div>
                                        </div>
                                        <!-- NOTIFICATIONS -->
                                        <div class="dropdown d-md-flex message">
                                            <a class="nav-link icon text-center" data-bs-toggle="dropdown">
                                                <i class="fe fe-message-square"></i><span
                                                    class=" pulse-danger"></span>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                                <div class="drop-heading border-bottom">
                                                    <div class="d-flex">
                                                        <h6 class="mt-1 mb-0 fs-16 fw-semibold">You have Messages</h6>
                                                        <div class="ms-auto">
                                                            <span class="badge bg-danger rounded-pill">4</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="message-menu">
                                                    <a class="dropdown-item d-flex" href="chat.html">
                                                        <span
                                                            class="avatar avatar-md brround me-3 align-self-center cover-image"
                                                            data-bs-image-src="{{ asset('theme/images/users/1.jpg') }}"></span>
                                                        <div class="wd-90p">
                                                            <div class="d-flex">
                                                                <h5 class="mb-1">Madeleine</h5>
                                                                <small class="text-muted ms-auto text-end">
                                                                    3 hours ago
                                                                </small>
                                                            </div>
                                                            <span>Hey! there I' am available....</span>
                                                        </div>
                                                    </a>
                                                    <a class="dropdown-item d-flex" href="chat.html">
                                                        <span
                                                            class="avatar avatar-md brround me-3 align-self-center cover-image"
                                                            data-bs-image-src="{{ asset('theme/images/users/12.jpg') }}"></span>
                                                        <div class="wd-90p">
                                                            <div class="d-flex">
                                                                <h5 class="mb-1">Anthony</h5>
                                                                <small class="text-muted ms-auto text-end">
                                                                    5 hour ago
                                                                </small>
                                                            </div>
                                                            <span>New product Launching...</span>
                                                        </div>
                                                    </a>
                                                    <a class="dropdown-item d-flex" href="chat.html">
                                                        <span
                                                            class="avatar avatar-md brround me-3 align-self-center cover-image"
                                                            data-bs-image-src="{{ asset('theme/images/users/4.jpg') }}"></span>
                                                        <div class="wd-90p">
                                                            <div class="d-flex">
                                                                <h5 class="mb-1">Olivia</h5>
                                                                <small class="text-muted ms-auto text-end">
                                                                    45 mintues ago
                                                                </small>
                                                            </div>
                                                            <span>New Schedule Realease......</span>
                                                        </div>
                                                    </a>
                                                    <a class="dropdown-item d-flex" href="chat.html">
                                                        <span
                                                            class="avatar avatar-md brround me-3 align-self-center cover-image"
                                                            data-bs-image-src="{{ asset('theme/images/users/15.jpg') }}"></span>
                                                        <div class="wd-90p">
                                                            <div class="d-flex">
                                                                <h5 class="mb-1">Sanderson</h5>
                                                                <small class="text-muted ms-auto text-end">
                                                                    2 days ago
                                                                </small>
                                                            </div>
                                                            <span>New Schedule Realease......</span>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div class="dropdown-divider m-0"></div>
                                                <a href="javascript:void(0);"
                                                    class="dropdown-item text-center p-3 text-muted">See all
                                                    Messages</a>
                                            </div>
                                        </div>
                                        <!-- MESSAGE-BOX -->
                                        <div class="dropdown d-md-flex profile-1">
                                            <a href="javascript:void(0);" data-bs-toggle="dropdown"
                                                class="nav-link leading-none d-flex px-1">
                                                <span>
                                                    <img src="{{ asset('theme/images/users/8.jpg') }}"
                                                        alt="profile-user"
                                                        class="avatar  profile-user brround cover-image">
                                                </span>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                                <div class="drop-heading">
                                                    <div class="text-center">
                                                        <h5 class="text-dark mb-0">Elizabeth Dyer</h5>
                                                        <small class="text-muted">Administrator</small>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider m-0"></div>
                                                <a class="dropdown-item" href="profile.html">
                                                    <i class="dropdown-icon fe fe-user"></i> Profile
                                                </a>
                                                <a class="dropdown-item" href="email.html">
                                                    <i class="dropdown-icon fe fe-mail"></i> Inbox
                                                    <span class="badge bg-secondary float-end">3</span>
                                                </a>
                                                <a class="dropdown-item" href="emailservices.html">
                                                    <i class="dropdown-icon fe fe-settings"></i> Settings
                                                </a>
                                                <a class="dropdown-item" href="faq.html">
                                                    <i class="dropdown-icon fe fe-alert-triangle"></i> Need help?p??
                                                </a>
                                                <a class="dropdown-item" href="login.html">
                                                    <i class="dropdown-icon fe fe-alert-circle"></i> Sign out
                                                </a>
                                            </div>
                                        </div>
                                        <div class="dropdown d-md-flex header-settings">
                                            <a href="javascript:void(0);" class="nav-link icon "
                                                data-bs-toggle="sidebar-right" data-target=".sidebar-right">
                                                <i class="fe fe-menu"></i>
                                            </a>
                                        </div>
                                        <!-- SIDE-MENU -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /app-Header -->



            <!--app-content open-->
            <div class="main-content mt-0">
                @yield('content')
            </div>
            <!-- CONTAINER CLOSED -->
        </div>

        <!-- Sidebar-right -->
        <div class="sidebar sidebar-right sidebar-animate">
            <div class="panel panel-primary card mb-0 shadow-none border-0">
                <div class="tab-menu-heading border-0 d-flex p-3">
                    <div class="card-title mb-0">Notifications</div>
                    <div class="card-options ms-auto">
                        <a href="javascript:void(0);" class="sidebar-icon text-end float-end me-1"
                            data-bs-toggle="sidebar-right" data-target=".sidebar-right"><i
                                class="fe fe-x text-white"></i></a>
                    </div>
                </div>
                <div class="panel-body tabs-menu-body latest-tasks p-0 border-0">
                    <div class="tabs-menu border-bottom">
                        <!-- Tabs -->
                        <ul class="nav panel-tabs">
                            <li class=""><a href="#side1" class="active" data-bs-toggle="tab"><i
                                        class="fe fe-user me-1"></i> Profile</a></li>
                            <li><a href="#side2" data-bs-toggle="tab"><i class="fe fe-users me-1"></i> Contacts</a>
                            </li>
                            <li><a href="#side3" data-bs-toggle="tab"><i class="fe fe-settings me-1"></i>
                                    Settings</a></li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane active" id="side1">
                            <div class="card-body text-center">
                                <div class="dropdown user-pro-body">
                                    <div class="">
                                        <img alt="user-img" class="avatar avatar-xl brround mx-auto text-center"
                                            src="{{ asset('theme/images/faces/6.jpg') }}"><span
                                            class="avatar-status profile-status bg-green"></span>
                                    </div>
                                    <div class="user-info mg-t-20">
                                        <h6 class="fw-semibold  mt-2 mb-0">Mintrona Pechon</h6>
                                        <span class="mb-0 text-muted fs-12">Premium Member</span>
                                    </div>
                                </div>
                            </div>
                            <a class="dropdown-item d-flex border-bottom border-top" href="profile.html">
                                <div class="d-flex"><i class="fe fe-user me-3 tx-20 text-muted"></i>
                                    <div class="pt-1">
                                        <h6 class="mb-0">My Profile</h6>
                                        <p class="tx-12 mb-0 text-muted">Profile Personal information</p>
                                    </div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex border-bottom" href="chat.html">
                                <div class="d-flex"><i class="fe fe-message-square me-3 tx-20 text-muted"></i>
                                    <div class="pt-1">
                                        <h6 class="mb-0">My Messages</h6>
                                        <p class="tx-12 mb-0 text-muted">Person message information</p>
                                    </div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex border-bottom" href="emailservices.html">
                                <div class="d-flex"><i class="fe fe-mail me-3 tx-20 text-muted"></i>
                                    <div class="pt-1">
                                        <h6 class="mb-0">My Mails</h6>
                                        <p class="tx-12 mb-0 text-muted">Persons mail information</p>
                                    </div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex border-bottom" href="editprofile.html">
                                <div class="d-flex"><i class="fe fe-settings me-3 tx-20 text-muted"></i>
                                    <div class="pt-1">
                                        <h6 class="mb-0">Account Settings</h6>
                                        <p class="tx-12 mb-0 text-muted">Settings Information</p>
                                    </div>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex border-bottom" href="login.html">
                                <div class="d-flex"><i class="fe fe-power me-3 tx-20 text-muted"></i>
                                    <div class="pt-1">
                                        <h6 class="mb-0">Sign Out</h6>
                                        <p class="tx-12 mb-0 text-muted">Account Signout</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="tab-pane" id="side2">
                            <div class="list-group list-group-flush ">
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/9.jpg') }}"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Mozelle Belt</div>
                                        <p class="mb-0 tx-12 text-muted">mozellebelt@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/11.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Florinda Carasco</div>
                                        <p class="mb-0 tx-12 text-muted">florindacarasco@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/10.jpg') }}"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Alina Bernier</div>
                                        <p class="mb-0 tx-12 text-muted">alinaaernier@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/2.jpg') }}"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">Zula
                                            Mclaughin</div>
                                        <p class="mb-0 tx-12 text-muted">zulamclaughin@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/13.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Isidro Heide</div>
                                        <p class="mb-0 tx-12 text-muted">isidroheide@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/12.jpg') }}"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Mozelle Belt</div>
                                        <p class="mb-0 tx-12 text-muted">mozellebelt@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/4.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Florinda Carasco</div>
                                        <p class="mb-0 tx-12 text-muted">florindacarasco@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/7.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Alina Bernier</div>
                                        <p class="mb-0 tx-12 text-muted">alinabernier@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/2.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Zula Mclaughin</div>
                                        <p class="mb-0 tx-12 text-muted">zulamclaughin@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/14.jpg') }}"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Isidro Heide</div>
                                        <p class="mb-0 tx-12 text-muted">isidroheide@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/11.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Florinda Carasco</div>
                                        <p class="mb-0 tx-12 text-muted">florindacarasco@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/9.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Alina Bernier</div>
                                        <p class="mb-0 tx-12 text-muted">alinabernier@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/15.jpg') }}"><span
                                                class="avatar-status bg-success"></span></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Zula Mclaughin</div>
                                        <p class="mb-0 tx-12 text-muted">zulamclaughin@gmail.com</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex  align-items-center">
                                    <div class="me-2">
                                        <span class="avatar avatar-md brround cover-image"
                                            data-bs-image-src="{{ asset('theme/images/faces/4.jpg') }}"></span>
                                    </div>
                                    <div class="">
                                        <div class="fw-semibold" data-bs-toggle="modal" data-target="#chatmodel">
                                            Isidro Heide</div>
                                        <p class="mb-0 tx-12 text-muted">isidroheide@gmail.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="side3">
                            <a class="dropdown-item bg-gray-100 pd-y-10" href="javascript:void(0);">
                                Account Settings
                            </a>
                            <div class="card-body">
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input" checked>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Updates Automatically</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Allow Location Map</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input" checked>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Show Contacts</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input" checked>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Show Notication</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Show Tasks Statistics</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input" checked>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Show Email Notification</span>
                                    </label>
                                </div>
                            </div>
                            <a class="dropdown-item bg-gray-100 pd-y-10" href="javascript:void(0);">
                                General Settings
                            </a>
                            <div class="card-body">
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input" checked>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Show User Online</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Website Notication</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Show Recent activity</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Logout Automatically</span>
                                    </label>
                                </div>
                                <div class="form-group mg-b-10">
                                    <label class="custom-switch ps-0">
                                        <input type="checkbox" name="custom-switch-checkbox"
                                            class="custom-switch-input" checked>
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description mg-l-10">Aloow All Notifications</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/Sidebar-right-->

        <!-- FOOTER -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="top-footer">
                            <div class="row">
                                <div class="col-lg-4 col-md-12">
                                    <h6>About</h6>
                                    <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium
                                        doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore
                                        veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
                                    <p class="mb-5 mb-lg-2">Duis aute irure dolor in reprehenderit in voluptate
                                        velit esse cillum dolore eu fugiat nulla pariatur Excepteur sint occaecat .
                                    </p>
                                </div>
                                <div class="col-lg-2 col-md-12">
                                    <h6>Pages</h6>
                                    <ul class="list-unstyled mb-5 mb-lg-0">
                                        <li><a href="javascript:;">Dashboard</a></li>
                                        <li><a href="javascript:;">Elements</a></li>
                                        <li><a href="javascript:;">Forms</a></li>
                                        <li><a href="javascript:;">Charts</a></li>
                                        <li><a href="javascript:;">Tables</a></li>
                                        <li><a href="javascript:;">Other Pages</a></li>
                                    </ul>
                                </div>
                                <div class="col-lg-2 col-md-12">
                                    <h6>Information</h6>
                                    <ul class="list-unstyled mb-5 mb-lg-0">
                                        <li><a href="javascript:;">Our Team</a></li>
                                        <li><a href="javascript:;">Contact US</a></li>
                                        <li><a href="javascript:;">About</a></li>
                                        <li><a href="javascript:;">Services</a></li>
                                        <li><a href="javascript:;">Blog</a></li>
                                        <li><a href="javascript:;">Terms and Services</a></li>
                                    </ul>
                                </div>
                                <div class="col-lg-4 col-md-12">
                                    <h6>Posts</h6>
                                    <img alt="" src="../assets/images/media/media1.jpg">
                                    <img alt="" src="../assets/images/media/media2.jpg">
                                    <img alt="" src="../assets/images/media/media3.jpg">
                                    <img alt="" src="../assets/images/media/media4.jpg">
                                    <hr>
                                    <h6 class="mb-0 m-t-30">Payments</h6>
                                    <ul class="footer-payments">
                                        <li><a href="javascript:;"><i class="fa fa-cc-amex text-muted"
                                                    aria-hidden="true"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-cc-visa text-muted"
                                                    aria-hidden="true"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-credit-card-alt text-muted"
                                                    aria-hidden="true"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-cc-mastercard text-muted"
                                                    aria-hidden="true"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-cc-paypal text-muted"
                                                    aria-hidden="true"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <footer class="main-footer ps-0 pe-0">
                            <div class="row ">
                                <div class="col-xl-8 col-lg-12 col-md-12 footer1">
                                    Copyright ©Zanex 2022. Design By<a href="https://spruko.com/"> Spruko</a>
                                </div>
                                <div class="col-xl-4 col-lg-12 col-md-12 ms-auto text-end">
                                    <ul class="footer-social-list ">
                                        <li><a href="javascript:;"><i class="fa fa-facebook"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-google"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-twitter"></i></a></li>
                                        <li><a href="javascript:;"><i class="fa fa-linkedin"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </footer>
                    </div>
                </div>
            </div><!-- COL-END -->
        </div>
        <!-- FOOTER CLOSED -->
    </div>

    <!-- BACK-TO-TOP -->
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- JQUERY JS -->
    <script src="{{ asset('theme/js/jquery.min.js') }}"></script>

    <!-- BOOTSTRAP JS -->
    <script src="{{ asset('theme/plugins/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('theme/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

    <!-- SPARKLINE JS -->
    <script src="{{ asset('theme/js/jquery.sparkline.min.js') }}"></script>

    <!-- CHART-CIRCLE JS -->
    <script src="{{ asset('theme/js/circle-progress.min.js') }}"></script>

    <!-- INPUT MASK JS -->
    <script src="{{ asset('theme/plugins/input-mask/jquery.mask.min.js') }}"></script>

    <!-- SIDE-MENU JS -->
    <script src="{{ asset('theme/plugins/sidemenu/sidemenu.js') }}"></script>

    <!-- Sticky js -->
    <script src="{{ asset('theme/js/sticky.js') }}"></script>

    <!-- SIDEBAR JS -->
    <script src="{{ asset('theme/plugins/sidebar/sidebar.js') }}"></script>

    <!-- Perfect SCROLLBAR JS-->
    <script src="{{ asset('theme/plugins/p-scroll/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('theme/plugins/p-scroll/pscroll.js') }}"></script>
    <script src="{{ asset('theme/plugins/p-scroll/pscroll-1.js') }}"></script>

    <!-- Color Theme js -->
    <script src="{{ asset('theme/js/themeColors.js') }}"></script>

    <!-- CUSTOM JS-->
    <script src="{{ asset('theme/js/custom.js') }}"></script>

</body>

</html>
