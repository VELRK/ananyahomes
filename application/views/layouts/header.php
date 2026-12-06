<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sheltos - enterprise home page">
    <meta name="keywords" content="sheltos">
    <meta name="author" content="sheltos">
    <meta name="google-site-verification" content="Z1ijGTej4bS_p9mObCZprTA1inIoGcc8BhS38kSUbNU" />
    <link rel="icon" href="<?php echo base_url('assets/images/favicon.png'); ?>" type="image/x-icon" />
    <title><?php echo isset($title) ? $title : 'Sheltos - Real Estate'; ?></title>

    <!--Google font-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,500,500i,600,600i,700,700i,800,800i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i" rel="stylesheet">

    <!-- range slider css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/jquery-ui.css'); ?>">

    <!-- animate css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/animate.css'); ?>">

    <!-- Template css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/bootstrap.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/color1.css?v=3'); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>
    <!-- Loader start -->
    <div class="loader-wrapper">
        <div class="row loader-text">
            <div class="col-12">
                <img src="<?php echo base_url('assets/images/loader/loader-4.gif'); ?>" class="img-fluid" alt="">
            </div>
            <div class="col-12">
                <div>
                    <h3 class="mb-0"></h3>
                </div>
            </div>
        </div>
    </div>
    <!-- Loader end -->

    <!-- header start -->
    <header class="header-1 fixed-header">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="menu">
                        <div class="brand-logo">
                            <a href="<?php echo base_url(); ?>">
                                <img src="<?php echo base_url('assets/images/logo/1.png'); ?>" alt="" class="img-fluid">
                            </a>
                        </div>
                        <nav>
                            <div class="main-navbar">
                                <div id="mainnav">
                                    <div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
                                    <ul class="nav-menu">
                                        <li class="back-btn">
                                            <div class="mobile-back text-end">
                                                <span>Back</span>
                                                <i aria-hidden="true" class="fa fa-angle-right ps-2"></i>
                                            </div>
                                        </li>
                                        <li class="<?php echo (uri_string() == '' || uri_string() == 'welcome') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url(); ?>" class="nav-link menu-title">Home</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'about') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('about'); ?>" class="nav-link menu-title">About</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'Projects') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('listing'); ?>" class="nav-link menu-title">Projects</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'blog') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('blog'); ?>" class="nav-link menu-title">Blog</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'contact') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('contact'); ?>" class="nav-link menu-title">Contact</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->
