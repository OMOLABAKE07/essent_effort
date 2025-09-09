<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiPER</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="{{ asset('assets/web_assets/css/diper_css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/web_assets/css/diper_css/carousel.css') }}">
    <script defer src="{{ asset('assets/web_assets/js/diper_js/carousel.js') }}"></script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    {{-- <link rel="stylesheet" href="./assets/css/style.css"> --}}
</head>

<body>
    <div id="app">
        <div class="">
            <section class="head-section">
                <div class="container-fluid">
                    <nav class="navbar navbar-expand-sm navbar-expand-md navbar-dark">
                        <div class="d-flex">
                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#collapsibleNavbar">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <a class="navbar-brand ml-4" href="#">
                                <img src="{{ asset('assets/web_assets/img/diaper_img/Logo01.png') }}" alt="Logo"
                                    class="navbar-brand h-100 w-75">
                            </a>
                        </div>
                        <div class="collapse navbar-collapse mb-3" id="collapsibleNavbar">
                            <ul class="navbar-nav mx-auto mt-3">
                                <li class="nav-item">
                                    <a class="nav-link same-text" href="#">Home</a>
                                </li>
                                <li class="nav-item pl-md-5">
                                    <a class="nav-link pl-md-4 same-text" target="_blank"
                                        href="https://ogsera.ogunstate.gov.ng/osf2022rfp">Downloads</a>
                                </li>
                                <li class="nav-item pl-md-5">
                                    <a class="nav-link pl-md-4 same-text" target="_blank"
                                        href="https://ogsera.ogunstate.gov.ng/alumni">Alumni</a>
                                </li>
                                <li class="nav-item pl-md-5">
                                    <a class="nav-link pl-md-4 same-text" target="_blank"
                                        href="/edu-analytics">Education Statistics</a>
                                </li>
                            </ul>
                            <ul class="navbar-nav ml-auto pr-md-5">
                                <li class="nav-item">
                                    <button type="button" class="btn btn-block contact-btn same-text border-0"
                                        data-toggle="modal" data-target="#exampleModal">Contact
                                        Us</button>
                                </li>
                            </ul>
                        </div>
                    </nav>
                    <div class="head-section-text mt-lg-3 mt-5 mb-3">
                        <div class="mx-auto text-center">
                            <h2 class="same-text-two">D<span class="i">i</span>PER</h2>
                            <span class="p-text">Digital Platform for Education Revitalisation
                            </span>

                            <p class="adaptable same-text mt-5 mb-lg-3 mb-0">
                                A secured web and mobile adaptable cloud-based platform for <br>
                                coordinating and digitizing the administration of public schools with mechanism for <br>
                                real-time data analytics to improve teaching and learning outcomes
                            </p>

                            <div class="d-flex justify-content-center mt-lg-4 mt-0 mb-3">
                                <a type="button" class="login border-0 btn btn p-5 mt-5 mb-3"
                                    style="color: #FFFFFF !important;" href="/login">
                                    Login to DiPER
                                    <span class="material-symbols-outlined">
                                        arrow_outward
                                    </span>
                                </a>

                            </div>
                        </div>

                    </div>
                    <div>

                    </div>
                    <div class="mx-auto announcement mt-lg-5 mt-2">
                        <div class="pl-md-3 px-3 pt-lg-0 pt-3">
                            <p class="font-weight-bold announce text-center-sm">Announcement: &nbsp;&nbsp;<span
                                    class="font-weight-light get">Get
                                    updates on the various Online Applications for schools and learners </span></p>
                        </div>
                        <div class="row mt-2 mb-3 pl-md-3 px-3 no-gutters">
                            <div class="col-md-3 mb-3">
                                <div class="announe-box py-4">
                                    <p class="screen px-2">Screening Test </p>
                                    <div class="inner mx-auto text-center mt-1 pt-2 py-1">
                                        <!-- <p class="inner-text">2023/2024 Screening Test Application into flagship schools -->
                                        <p class="inner-text">2025/2026 Screening Test Results is Out
                                        </p>
                                        <!-- <a type="button" class="btn btn-outline-light d text-light mt-3 p-2 w-50 border-0" href="https://ogsera.ogunstate.gov.ng/apply" target="_blank">
                                            Apply Now
                                        </a> -->
                                        <a type="button"
                                            class="btn btn-outline-light d text-light mt-3 p-2 w-70 border-0"
                                            href="/admission-cutt-off-info/38" target="_blank">
                                            View Result
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class=" col-md-3 mb-3">
                                <div class="announe-box">
                                    <p class="screen px-2">Inter-school Transfer </p>
                                    <div class="inner mx-auto text-center mt-2 pt-2 py-1">
                                        <p class="inner-text">Online Application for Inter-School Transfer
                                        </p>
                                        <a type="button"
                                            class="btn btn-outline-light d text-light mt-3 p-2 w-70 border-0"
                                            href="/login">
                                            Login to your Profile
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class=" col-md-3 mb-3">
                                <div class="announe-box">
                                    <p class="screen px-2">BECE </p>
                                    <div class="inner mx-auto text-center mt-2 pt-2 py-1">
                                        <p class="inner-text">2023/2024 BECE RESULT is out
                                        </p>
                                        <a type="button"
                                            class="btn btn-outline-light d text-light mt-3 p-2 w-70 border-0"
                                            href="/login">
                                            Login to your Profile
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="announe-box py-4">
                                    <p class="screen px-2">OgunTEACh</p>
                                    <div class="inner mx-auto text-center mt-1 pt-2 py-1">
                                        <!-- <p class="inner-text">2023/2024 Screening Test Application into flagship schools -->
                                        <p class="inner-text">Online Application for OgunTEACh</p>
                                        <!-- <a type="button" class="btn btn-outline-light d text-light mt-3 p-2 w-50 border-0" href="https://ogsera.ogunstate.gov.ng/apply" target="_blank">
                                            Apply Now
                                        </a> -->
                                        <a type="button"
                                            class="btn btn-outline-light d text-light mt-3 p-2 w-70 border-0"
                                            href="/ogun_teach" target="_blank">
                                            Screening Test Centre
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="revitalization-section">
                <div class="d-flex align-items-center mb-5 justify-content-center text-white">
                    <div class="row head">
                        <div class="col-md-9 impact px-3 " style="padding: 0; text-align: left;">
                            <h5 class="pt-2 g" style="font-size: 16px; line-height: 24px;">The six components
                                informing <br class="d-none d-md-block d-lg-block">
                                the direction of the revitalisation projects</h5>

                        </div>
                        <div class="col-md-3 p-0">

                            <img style="height: 64px; width: 100%;" class="img-fluid d-none d-md-block d-lg-block"
                                src="assets/web_assets/img/diaper_img/img.png" alt="Side img ....">
                        </div>
                    </div>
                </div>
                <div class="box-wrapper">
                    <div class="row">
                        <div class="col-md-4 mb-3 col-sm">
                            <div class="box h mx-auto">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="">
                                        <img src="assets/web_assets/img/diaper_img/CurriculumDesi.png" alt=""
                                            class="img-fluid">
                                    </div>
                                    <div class="pt-md-4 pl-md-3 ml-3">
                                        <p class="same-text-two cd text-white">Curriculum <br> Design </p>
                                    </div>
                                </div>
                                <p class="p-text text-t mt-4 mb-5" style="color: #ffffff !important">
                                    Review the curriculum and standardize the content delivery for subject in the scheme
                                    of
                                    work using integrated technology platform for inclusive teaching and learning
                                    actives
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 col-sm">
                            <div class="box mx-auto">
                                <div class="d-flex align-items-center mb-5 justify-content-center">
                                    <div class="">
                                        <img src="assets/web_assets/img/diaper_img/SchoolManagement.png"
                                            alt="" class="img-fluid">
                                    </div>
                                    <div class="pt-md-4 pl-md-3 ml-3">
                                        <p class="same-text-two cd">School <br> Management</p>
                                    </div>
                                </div>
                                <p class="p-text text-t mt-4 mb-0">
                                    Pursue effective administration of school with the deployment of locally developed
                                    cloud-based EMIS for all schools in the State to plugin as basis for technology
                                    transformaton of the education sector. </p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 col-sm">
                            <div class="box h mx-auto">
                                <div class="d-flex align-items-center mb-5 justify-content-center">
                                    <div class="">
                                        <img src="assets/web_assets/img/diaper_img/RevenueFun.png" alt=""
                                            class="img-fluid">
                                    </div>
                                    <div class="pt-md-4 pl-md-3 ml-3">
                                        <p class="same-text-two cd text-white">Revenue <br> & Funding </p>
                                    </div>
                                </div>
                                <p class="p-text text-t mt-4" style="color: #ffffff !important">
                                    Re-engineer funding mechanism of government to education through deployment of
                                    locally
                                    developed technology solution that will strengthen the revenue collection system.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3 col-sm">
                            <div class="box mx-auto">
                                <div class="d-flex align-items-center mb-5 justify-content-center">
                                    <div class="">
                                        <img src="assets/web_assets/img/diaper_img/TechnologyInnovato.png"
                                            alt="" class="img-fluid">
                                    </div>
                                    <div class="pt-md-4 pl-md-3 ml-3">
                                        <p class="same-text-two cd">Technology <br>
                                            & innovation </p>
                                    </div>
                                </div>
                                <p class="p-text text-t mt-4">
                                    Challenge and encourage competition in schools to promote technology and encourage
                                    innovations that can be scaled with private sector partnership. </p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 col-sm">
                            <div class="box h mx-auto">
                                <div class="d-flex align-items-center mb-5 justify-content-center">
                                    <div class="">
                                        <img src="assets/web_assets/img/diaper_img/infrastructuralDv.png"
                                            alt="" class="img-fluid">
                                    </div>
                                    <div class="pt-md-4 pl-md-3 ml-3">
                                        <p class="same-text-two cd text-white">Infrastructural <br> Development </p>
                                    </div>
                                </div>
                                <p class="p-text text-t mt-4" style="color: #ffffff !important">
                                    Massive rehabilitation of facilities in schools to minimum standard that is
                                    conducive
                                    for effective teaching and learning wih platform to encourage alumni and private
                                    sector
                                    interventions </p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 col-sm">
                            <div class="box mx-auto">
                                <div class="d-flex">
                                    <div class="">
                                        <img src="assets/web_assets/img/diaper_img/TeacherWelfare.png" alt=""
                                            class="img-fluid">
                                    </div>
                                    <div class="pt-md-4 pl-md-3 ml-3">
                                        <p class="same-text-two cd">Teachers <br> & Students Welfare </p>
                                    </div>
                                </div>
                                <p class="p-text text-t mt-4">
                                    Encourage motivations and promote capacity building for teachers and students in
                                    digital
                                    tools for educations to enhance their teaching and leering methodology in
                                    technology-ready physical and virtual classrooms.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div>
                <section class="main">
                    <div class="speech my-4 text-dark">
                        <div class="d-flex align-items-center justify-content-center text-white">
                            <div class="row head mt-5 ">
                                <div class="col-md-9 impact px-3 d-flex align-items-center p-md-0 p-1">
                                    <h5 style="line-height: 20px;" class="d-flex" id="fk">Testimonials</h5>
                                </div>
                                <div class="col-md-3 p-0">
                                    <img style="height: 77px; width: 100%;"
                                        class="img-fluid d-none d-md-block d-lg-block"
                                        src="assets/web_assets/img/diaper_img/img.png" alt="Side img ....">
                                </div>
                            </div>
                        </div>
                        <div class="custom-padding my-5">
                            <div class="row">
                                <div class="col-md-6 py-md-5 mx-auto px-auto text-center" style="padding: 0;">
                                    <iframe width="95%" height="350"
                                        src="https://www.youtube.com/embed/x5-kEy8DFFc"
                                        title="I Can View The Details Of Any Learner in Ogun State Through My Phone || Dapo Abiodun."
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"></iframe>
                                </div>
                                <div class="col-md-6 py-md-5">
                                    <p>
                                        If you give me the name of any learner in any public or private
                                        school in Ogun State today, on my phone, I can put up the details of that
                                        learner and view their previous performances, including their current
                                        performances.
                                    </p> <br>
                                    <p>
                                        PRINCE DAPO ABIODUN <small>(CON)</small> <br>
                                        Executive Governor of Ogun State
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--<div class="d-flex align-items-center justify-content-center">-->
                    <!--    <div class="row head">-->
                    <!--        <div class="col-md-9 impact">-->
                    <!--            <h2 class="pt-2">Impact</h2>-->
                    <!--        </div>-->
                    <!--        <div class="col-md-3 p-0">-->
                    <!--            <img style="height: 64px; width: 100%;" class="img-fluid d-none d-md-block d-lg-block" src="assets/web_assets/img/diaper_img/img.png" alt="Side img ....">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!--<div class="carousel" style="width:100%; height:400px"></div>-->
                    <!--{{-- <object class="my-5" data="carousel.html" width="100%" height="400"></object> --}}-->
                </section>

                <!--<section class="digital my-4">-->
                <!--    <div class="d-flex align-items-center justify-content-center text-white">-->
                <!--        <div class="row head">-->
                <!--            <div class="col-md-9 impact px-3" style="padding: 0;">-->
                <!--                <h5 class="pt-2">Ogun state Release LUACH <br class="d-none d-md-block d-lg-block"> DIGITAL-->
                <!--                    TAB</h5>-->
                <!--            </div>-->
                <!--            <div class="col-md-3 p-0">-->
                <!--                <img style="height: 64px; width: 100%;" class="img-fluid d-none d-md-block d-lg-block" src="assets/web_assets/img/diaper_img/img.png" alt="Side img ....">-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--    <div class="custom-padding my-5 luach">-->
                <!--        <div class="row">-->
                <!--            <div class="col-md-6" style="padding: 0;">-->
                <!--                <img class="luachimg d-none d-md-block d-lg-block" src="assets/web_assets/img/diaper_img/front-view-covid19-concept-school 1.png" alt="">-->
                <!--            </div>-->
                <!--            <div class="col-md-6 luachtext py-5">-->
                <!--                <p>-->
                <!--                    If you give me the name of any learner in any public or private school in Ogun State-->
                <!--                    today, on my phone, I can put up the details of that learner and view their previous-->
                <!--                    performances, including their current performances," he said.-->
                <!--                </p>-->
                <!--                <p>-->
                <!--                    This is a great feat, and we at EduTAMS are super excited to be the key player that is-->
                <!--                    driving this initiative.-->
                <!--                </p>-->
                <!--                <p>-->
                <!--                    If you give me the name of any learner in any public or private school in Ogun State-->
                <!--                    today, on my phone, I can put up the details of that learner and view their previous-->
                <!--                    performances, including their current performances," he said.-->
                <!--                </p>-->
                <!--                <p>-->
                <!--                    This is a great feat, and we at EduTAMS are super excited to be the key player that is-->
                <!--                    driving this initiative.-->
                <!--                </p>-->

                <!--                <button class="btn triggerbtn" data-toggle="modal" data-target="#exampleModal">-->
                <!--                    Read More......-->
                <!--                </button>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</section>-->
            </div>
            <footer>
                <div class="custom-padding">
                    <div class="row py-5">
                        <div class="col-md-6">
                            <img src="https://res.cloudinary.com/crownbirthltd/image/upload/v1685367252/dqmlgli2sh9r1qypqoxs.png"
                                class="img-fluid" alt="">
                            <h6 class="py-1" style="font-size: 14px">
                                Ogun State Education Revitalisation Agenda
                            </h6>
                            <small style="font-size: 12px">
                                Setting the Gold Standard for the Future of <br> Education in Ogun State
                            </small>
                        </div>
                        <div class="col-md-6">
                            <h6 class="py-1 mt-3" style="font-size: 16px">
                                <b>Address</b>
                            </h6>
                            <small style="font-size: 14px">
                                Ministry of Education, Science and Technology, <br>
                                Governor's Office, Oke Mosan, Abeokuta.
                            </small>
                            <p style="font-size: 14px; color: green" class="mt-3">
                                moest@ogunstate.gov.ng
                            </p>
                            <div class="text-right">
                                <span>Powered by</span>
                                <img style="height: 40px;" src="{{ asset('assets/web_assets/img/footerlogo.png') }}"
                                    class="img-fluid" alt="">
                            </div>
                        </div>
                        <!--<div class="col-md-6">-->
                        <!--    <h6 class="pt-4 h4"> Quick Links</h6>-->

                        <!--    <ul class="py-4">-->
                        <!--        <li> Home</li>-->
                        <!--        <li> <a class="text-dark nav-link" href="https://ogsera.ogunstate.gov.ng/osf2022rfp">Downloads </a></li>-->
                        <!--        <li> <a class="text-dark nav-link" href="https://ogsera.ogunstate.gov.ng/alumni">Alumni</a> </li>-->
                        <!--        <li>Impacts</li>-->
                        <!--        <li>Contact Us</li>-->
                        <!--    </ul>-->
                        <!--    <small>-->
                        <!--    </small>-->
                        <!--    <img class="pt-4 float-right" src="assets/web_assets/img/diaper_img/poweredby.png" alt="" style="-->
                        <!--    width: 45%;">-->
                        <!--</div>-->
                    </div>
                </div>
            </footer>
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <form method="post" action="{{ route('websiteForm') }}">
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <img src="assets/web_assets/img/diaper_img/Get_in_Touch.png"
                                            class="img-fluid mb-4" alt="Get In Touch" style="height: 60px;">
                                        <p class="hear_txt">Can't Wait to hear from you.</p>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-lg" id="usr"
                                                name="name" placeholder="Name">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-lg" id="usr"
                                                name="email" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-lg" id="usr"
                                                name="phone" placeholder="Phone Number">
                                        </div>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-lg" id="subject"
                                                name="subject" placeholder="Subject">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <textarea class="form-control form-control-lg" name=" message" rows="5" id="comment"
                                                placeholder="Message : what would you like to like to talk about today "></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <strong>ReCaptcha:</strong>
                                            <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}">
                                            </div>
                                            @if ($errors->has('g-recaptcha-response'))
                                                <span
                                                    class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <input type="submit" class="btn btn-block float-left text-white btn-lg my-4"
                                    style="background-color: rgb(12, 129, 39) !important;" value="Save" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                message: 'Vue.js example with CDN'
            }
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
