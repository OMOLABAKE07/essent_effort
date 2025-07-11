<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="Ogmoest, Ogun, Edutams, Education, Exams">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="author" content="Sule-Odu Adedayo ">
    <title>OGSERA</title>
    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="img/2.png" type="image/png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/web_assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/web_assets/css/animate.css">
    <link rel="stylesheet" href="assets/web_assets/css/LineIcons.css">
    <link rel="stylesheet" href="assets/web_assets/css/owl.carousel.css">
    <link rel="stylesheet" href="assets/web_assets/css/owl.theme.css">
    <link rel="stylesheet" href="assets/web_assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/web_assets/css/nivo-lightbox.css">
    <link rel="stylesheet" href="assets/web_assets/css/main.css">
    <link rel="stylesheet" href="assets/web_assets/css/responsive.css">
    <style>
        .image-div {
            position: absolute;
            right: 2%;
            bottom: 5%;
        }

        .image-div img {
            height: 70px;
            width: 200px;
            transition: .5s ease;
        }

        .image-div img:hover {
            transform: scale(1.1);
        }

        .top-logo {
            border-radius: 50% !important;
            height: 70px !important;
        }

        #secondText {
            display: none;
        }

        #firstText {
            display: inline-block;
        }

        .hero-area .contents {
            padding: 156px 0;
        }

        .hero-area .intro-img {
            padding: 92px 0 0px;
        }

        @media print {
            .print-remove {
                display: none;
            }
        }

        @media only screen and (max-width: 767px) {
            .image-div img {
                height: 30px;
                width: 103px;
            }

            .top-logo {
                height: 45px !important;
                width: 45px !important;
            }

            #secondText {
                display: inline-block;
            }

            #firstText {
                display: none;
            }

            h4 {
                font-size: 24px !important;
                line-height: 58px !important;
            }

            .image-div {
                position: absolute;
                right: 0%;
                bottom: 5%;
                font-size: 12px !important;
            }
        }
    </style>
</head>

<body>

    <!-- Header Section Start -->
    <header id="home" class="hero-area">
        <div class="overlay">
            <span></span>
            <span></span>
        </div>
        <nav class="navbar navbar-expand-md bg-inverse fixed-top scrolling-navbar">
            <div class="container">
                <a href="/" class="navbar-brand">
                    <img src="assets/web_assets/img/OgunLogo1.jpg" alt="" class="top-logo">
                    <b style="font-size: 1.4rem;" id="firstText">
                        OGUN STATE MINISTRY OF EDUCATION SCIENCE AND TECHNOLOGY
                    </b>
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="lni-menu"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav mr-auto w-100 justify-content-end">
                        <!-- <li class="nav-item">
                            <a class="nav-link page-scroll" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link page-scroll" href="#about">About Us</a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link page-scroll" href="#features">Services</a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link page-scroll" href="#showcase">Showcase</a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link page-scroll" href="#pricing">Pricing</a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link page-scroll" href="#team">Team</a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a class="nav-link page-scroll" href="#blog">Blog</a>
                        </li> -->
                        <!-- <li class="nav-item">-->
                        <!--     <button class="btn btn-singin" data-toggle="modal" data-target=".bd-example-modal-lg">BECE 2021 Exam Time Table</button>-->
                        <!--</li> -->
                        <li class="nav-item">
                            <button class="btn btn-singin" data-toggle="modal" data-target=".bd-example-modal-lg">Read Instruction</button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container">
            <div class="row space-100">
                <div class="col-lg-6 col-md-12 col-xs-12">
                    <div class="contents">
                        @if($session)
                        <!--<h4 class="head-title">-->
                        <!--    Application for Screening Test into any of Ogun State-->
                        <!--    Flagship Schools for {{$session->session_name}} Academic Session Closed-->
                        <!--</h4>-->

                        <h4>
                            Result for Screening Test into Ogun State Flagship Schools for 2021/2022 Academic Session
                            <a href="#services" class="btn btn-common first_button btn-primary">View Here</a>
                        </h4>
                        @else

                        <h4 class="head-title" style="color: red;">
                            All Application close check back later
                        </h4>
                        @endif
                        <div class="header-button">
                            @if($ce_adm)
                            <a class="btn btn-common first_button" href="{{ route('register') }}" style="background-color: rgb(243, 190, 57);color: green">Create parent account</a>
                            <span class="btn btn-common second_button" style="color: #fff;;width: 10%;cursor: default">OR</span>
                            @endif
                            <!-- <span style="color:white;">OR</span> -->
                            <a class="btn btn-common first_button" href="{{ route('register') }}" style="background-color: rgb(243, 190, 57);color: green">Create parent account</a>
                            <span class="btn btn-common second_button" style="color: #fff;;width: 10%;cursor: default">OR</span>
                            <a class="btn btn-common self pr-md-3 shadow-sm text-dark" href="{{ route('login') }}" style="background-color: #fff;border: 1px solid gray">login</a>
                            <br />
                            <!--<button class="btn btn-common first_button" style="background-color: rgb(243, 10, 57);color: white" data-toggle="modal" data-target=".bd-time-table-modal-lg">BECE 2021 Exam Time Table</button>-->
                            <!--<a class="btn btn-common first_button btn-primary" href="" >2021 COMMON ENTRANCE EXAM RESULT LIST</button>-->
                        </div>

                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-xs-12 p-0 position-relative">
                    <div class="intro-img d-none d-md-block">
                        <img src="assets/web_assets/img/intro.png" alt="">
                    </div>
                    <div class="image-div">
                        Powered By: <a target="_blank" href="https://edutams.net"><img src="assets/web_assets/img/tams.png" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Header Section End
    <!-- Services Section Start -->
    <section id="services" class="section">
        <div class="container">
            <div class="row" style="">
                <div class="col-lg-12">
                    <table class="table table-borderd">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>School Name</th>
                                <th>School Code</th>
                                <th>Cut-Off Mark</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ce_schools as $school)
                            <tr>
                                <td>{{$loop->index +1 }}</td>
                                <td>{{$school->school_name}}</td>
                                <td>{{$school->school_code}}</td>
                                <td>{{$school->ce_cutoff}}</td>
                                <td><a href="/list_result/{{$school->id}}" target="tabs">View Result List</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section End -->

    <footer class="myFooter">
        <div class="container text-center">
            &copy; Ogun MOEST | 2020

        </div>
    </footer> -->


    <!-- Go To Top Link -->
    <a href="#" class="back-to-top">
        <i class="lni-chevron-up"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader">
        <div class="loader" id="loader-1"></div>
    </div>
    <!-- End Preloader -->

    <div class="modal fade bd-time-table-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">2021 BECE Exam Time Table</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive-sm">
                        <table style="float: left; width: 97%; border-collapse: collapse; border: none; margin-left: 6.75pt; margin-right: calc(2%);">
                            <tbody>
                                <tr>
                                    <td style="width:69.2pt;border:solid black 1.0pt;padding:  0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">&nbsp;</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">DATE</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">&nbsp;</span></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: 1pt solid black; border-right: 1pt solid black; border-bottom: 1pt solid black; border-image: initial; border-left: none; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">TIME</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border:solid black 1.0pt;border-left:none;padding:  0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">PAPER CODE</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: 1pt solid black; border-right: 1pt solid black; border-bottom: 1pt solid black; border-image: initial; border-left: none; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">PAPER TITLE AND SUBJECT</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: 1pt solid black; border-right: 1pt solid black; border-bottom: 1pt solid black; border-image: initial; border-left: none; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:12px;">DURATION</span></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="2" style="width:69.2pt;border:solid black 1.0pt;border-top:none;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">MONDAY</span></em></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">12<sup>TH</sup> JULY, 2021</span></em></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">8:45AM-10:45AM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/003</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">YORUBA LANGUAGE</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:0AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/006</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">NATIONAL AND VALUE EDUCATION</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="2" style="width:69.2pt;border:solid black 1.0pt;border-top:none;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">TUESDAY</span></em></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">13<sup>TH</sup> JULY, 2021</span></em></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">8:45AM-10:45AM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/001</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">ENGLISH STUDIES</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">&nbsp;</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:00AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/012</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">ARABIC LANGUAGE</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">&nbsp;</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="3" style="width:69.2pt;border:solid black 1.0pt;border-top:none;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">WEDNESDAY</span></em></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">14<sup>TH</sup>JULY, 2021</span></em></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">8:45AM-10:45AM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/004</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">BASIC SCIENCE AND TECHNOLOGY</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:00AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/007</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">CHRISTIAN RELIGIOUS &nbsp;STUDIES</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:00AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/008</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">ISLAMIC RELIGIOUS STUDIES</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="2" style="width:69.2pt;border:solid black 1.0pt;border-top:none;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">THURSDAY</span></em></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">15<sup>TH</sup> JULY, 2021</span></em></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">8:45AM-10:45AM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/002</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">MATHEMATCS</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:00AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/009</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">CULTURAL &amp; CREATIVE ARTS</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="2" style="width:69.2pt;border:solid black 1.0pt;border-top:none;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">FRIDAY</span></em></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">16<sup>TH</sup> JULY, 2021</span></em></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">8:45AM-10:45AM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/005</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">PRE-VOCATIONAL STUDIES</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:00AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/010</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">FRENCH</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">&nbsp;</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td rowspan="2" style="width:69.2pt;border:solid black 1.0pt;border-top:none;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">MONDAY</span></em></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><em><span style="font-size:12px;">19<sup>TH</sup> JULY, 2021</span></em></strong></p>
                                    </td>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">8:45AM-10:45AM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/011</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">BUSINESS STUDIES</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">&nbsp;</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 9.901%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">11:00AM-1:00PM</span></strong></p>
                                    </td>
                                    <td style="width:134.65pt;border-top:none;border-left:none;border-bottom:solid black 1.0pt;border-right:solid black 1.0pt;padding:0in 5.4pt 0in 5.4pt;height:22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">OGSG/EDU/BECE/2021/013</span></strong></p>
                                    </td>
                                    <td style="width: 31.0719%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">HISTORY</span></strong></p>
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><span style="font-size:13px;">&nbsp;</span></strong></p>
                                    </td>
                                    <td style="width: 9.3775%; border-top: none; border-left: none; border-bottom: 1pt solid black; border-right: 1pt solid black; padding: 0in 5.4pt; height: 22.7pt;">
                                        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><strong><em><span style="font-size:12px;">2HRS</span></em></strong></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Online Application Procedure </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="ce-tab" data-toggle="tab" href="#ce" role="tab" aria-controls="home" aria-selected="true">Screening Test</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="bece-tab" data-toggle="tab" href="#bece" role="tab" aria-controls="profile" aria-selected="false">BECE – School Administrator</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="ce" role="tabpanel" aria-labelledby="ce-tab">
                            <p>
                            <ol>
                                <li>Go to the nearest Zonal Education Office to pay for the Screening Test and collect the PIN details to complete the Online Application Form</li>
                                <li>Visit the Online Application portal on https://ogmoest.ogunstate.gov.ng to Create and subsequently Login to a Parent Account.</li>
                                <li>Click on the Create Application button to register an application profile for your Ward using the PIN details. You can register more than one (1) Ward for the Common Entrance Application.</li>
                                <li>Click on the Complete Application button under the name of your Ward to fill other application information details including uploading the passport photograph.</li>
                                <li>Submit and take a copy of the Online Application Form to the Principal of your Ward’s school for signature and stamp.</li>
                                <li>Submit the stamped copy to the Flagship School of First Choice and keep a copy for clearance on the date of the Screening Test exercise.</li>

                            </ol>
                            </p>
                        </div>
                        <div class="tab-pane fade" id="bece" role="tabpanel" aria-labelledby="bece-tab">
                            <p>
                            <ol>
                                <li>Visit the Online Application portal on https://ogmoest.ogunstate.gov.ng </li>
                                <li>Click on the Login button</li>
                                <li>On the login page, enter your login credential and click on the Login to Dashboard button. Note that you have been profiled as a School Administrator by the OGMoEST based on the data that your School had submitted with the Ministry. Your USERNAME is your email address, and your PASSWORD is your surname, by default. Kindly click on your profile image on the top right corner of the page and click on the Change Password to secure your password. </li>
                                <li>If you forgot your password, click on the Forgot Password link, enter your email address and a reset password link will be sent to your registered email address.</li>
                                <li>On successful login, you will be redirected to the School Administrator dashboard. </li>
                                <li>Click on Create BECE Application to create profile account for students in your schools. </li>
                                <li>On the pop-up modal, click on the Download Template. A formatted Excel file for adding the basic data of your students is downloaded.</li>
                                <li>Open the excel file and enter the basic data of your eligible students
                                    Note that the available space for adding the list of eligible students is limited to the allocation that is set by the OGMoEST. You can request for more space after fulfilling necessary requirements. </li>
                                <li>Save the excel file once you are done entering the bio data of the students in your school </li>
                                <li>Click on the Create BECE Application on your dashboard again. </li>
                                <li>Click on the Upload button and use the browse file menu to select the Saved Excel file. Then click on the Save button. </li>
                                <li>On successful upload, student account profile will be automatically created for the list of students in the uploaded saved file. </li>
                                <li>Click on the action button against each student and click on the Complete Application link. You will be redirected to the online BECE Application Form page. </li>
                                <li>Fill all the blank fields with the correct student information including uploading the scanned copy of the student passport photo. </li>
                                <li>Click on the Submit my Form once you have reviewed the filled information. You will be redirected to your dashboard </li>
                                <li>Select another registered student and repeat Step 13 -15 until application is completed for all registered students. </li>
                                <li>On your School Administrator dashboard, click on the Download Result Template button. A formatted excel file will be downloaded. </li>
                                <li>Open the downloaded excel file and enter the scores of each student on the result file. Save the file when you have completed the filling of scores for all the registered students. </li>
                                <li>Return to the School Administrator dashboard, click on the Upload Bulk Result button to upload the prepared result in the saved downloaded result template. </li>
                                <li>Use the file browsing menu to select the Saved Result file from your computer and click on the Upload button. The results will be stored and displayed against individual student. </li>
                            </ol>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade bd-announcement-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Important Announcement </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;text-align:center;'><strong><span style="font-size:19px;line-height:107%;">PRESS RELEASE</span></strong></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;line-height:107%;">The Ministry of Education, Science and Technology wishes to inform the general public that the subjects scheduled for Monday, 19th and Tuesday, 20th July 2021 on the timetable for year 2021 Basic Education Certificate Examination and Promotion Examinations are subject to change based on the pronouncement of the Federal Government on the public holidays for Eid-el Kabir festival.</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;line-height:107%;">Once the pronouncement is made, the timetable will be amended as appropriate.&nbsp;</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;line-height:107%;">We wish our Learners best of luck in the examinations.&nbsp;</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;line-height:107%;">&nbsp;</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:8.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:"Calibri",sans-serif;'><span style="width:185px;height:52px;"><img width="185" src="data:image/png;base64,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" alt="image"></span><span style="font-size:19px;line-height:107%;">&nbsp;</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;">Prof. Abayomi A Arigbabu&nbsp;</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;">Hon. Commissioner for Education, Science and Technology.&nbsp;</span></p>
                    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:"Calibri",sans-serif;'><span style="font-size:19px;">9<sup>th</sup> July, 2021.</span></p>
                </div>
            </div>
        </div>
    </div>


    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="assets/web_assets/js/jquery-min.js"></script>
    <script src="assets/web_assets/js/popper.min.js"></script>
    <script src="assets/web_assets/js/bootstrap.min.js"></script>
    <script src="assets/web_assets/js/owl.carousel.js"></script>
    <script src="assets/web_assets/js/jquery.nav.js"></script>
    <script src="assets/web_assets/js/scrolling-nav.js"></script>
    <script src="assets/web_assets/js/jquery.easing.min.js"></script>
    <script src="assets/web_assets/js/nivo-lightbox.js"></script>
    <script src="assets/web_assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/web_assets/js/form-validator.min.js"></script>
    <script src="assets/web_assets/js/contact-form-script.js"></script>
    <script src="assets/web_assets/js/main.js"></script>

    <script>
        $(document).ready(function() {
            // alert('test');
            // $('.bd-announcement-modal-lg').modal('show');
        });
    </script>
</body>

</html>