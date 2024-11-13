<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Ogun Flagship Schools</title>

    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/aboutus.css')}}">
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/flagship.css')}}">
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/school.css')}}">

</head>

<body>
    <section>
        <nav class="navbar flag-nav navbar-expand-lg bg-light fixed-top " id="#">
            <a class="navbar-brand mr-auto" href="/flagship">
                <img src="/assets/web_assets/img/flagship_img/OGSERA-LOGO.png" alt="State-Logo" class="navbar-logo" />
            </a>
            <button class="navbar-toggler sss" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse ml-md-2 ml-md-0" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active home mt-md-2" href="/flagship">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link home mt-md-2" href="/flagship/about-us">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link home mt-md-2" data-toggle="modal" data-target="#schoolsModal"
                            style="cursor: pointer;">Schools</a>
                    </li>
                    <li class="nav-item">
                        <a href="/flagship/contact-us" class="nav-link">
                            <button class="btn contact-btn" type="button">
                                Contact <i class="fas fa-arrow-right ml-md-2"></i>
                            </button>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

    </section>
    @if(isset($error))
    <section class="missing-alert">
        <div>
            <h1 class="text-center my-auto text-secondary">SCHOOL WEBPAGE NOT SET <i class="fas fa-solid fa-face-frown"></i></h1>
        </div>
    </section>
    @else
    <section>
        <div class="sch-name-holder mt-md-5">
            <div class="customized-wrapper">
                <div class="row">
                    <div class="col-md-6 mt-md-5 skul-name order-2 order-md-1">
                        <h1>{{$total_students_data[0]['school_name']}} {{$total_students_data[0]['lganame']}} <span class="badge p-2 text-white code-badge"
                                style="background-color: #EE4545;">{{$total_students_data[0]['school_code']}}</span></h1>
                        <h6 class="mt-md-3 sch-add">{{$total_students_data[0]['school_address']}} <i
                                class="fa fa-location-dot text-success fs-1"></i>
                        </h6>
                        <div class="peach-hold peach-holder mt-md-3 pt-lg-0 pt-2">
                            <div class="d-flex flex-wrap align-items-center justify-content-center mx-md-auto">
                                <div class="flex-grow-1 peach-content mr-lg-5">
                                    <h6 class="text-center"> Male Learners</h6>
                                    <h4 class="text-center">{{$total_flag_ship_male_learners}}</h4>
                                </div>
                                <div class="vertical-line mx-2"></div>
                                <div class="flex-grow-1 peach-content mx-lg-5">
                                    <h6 class="text-center">Female Learners</h6>
                                    <h4 class="text-center">{{$total_flag_ship_female_learners}}</h4>
                                </div>
                                <div class="vertical-line mx-2 d-none d-lg-inline"></div>
                                <div class="flex-grow-1 peach-content m-lg-4">
                                    <h6 class="text-center">No of Teachers</h6>
                                    <h4 class="text-center">{{$total_flag_ship_teachers}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-center order-1 order-md-2">
                        <img src="{{$front_view[0]}}" alt="School Front View" class="iganmode-image">
                        <div class="found-date-holder mt-2">
                            <h5 class="found-date text-center pt-2">{{$total_students_data[0]['year_founded']}}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="second-section pb-md-5">
        <div class="customized-wrapper student-section mt-md-3 ">
            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner">
                    @foreach ($banners as $index => $gal)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div style="height: 600px;">
                            <img src="{{$gal}}" class="d-block w-100 img-fluid" alt="..." style="height: 100%;">
                        </div>

                    </div>
                    @endforeach



                </div>
            </div>
            <div class="row">
                <div class="col-md-6 d-flex justify-content-between mt-md-4 mx-md-5">
                    <h5 class="list active" onclick="showContent('overview')">Overview</h5>
                    <h5 class="list" onclick="showContent('admission')">Admission</h5>
                    <h5 class="list" onclick="showContent('gallery')">Gallery</h5>
                    <h5 class="list" onclick="showContent('contact')">Contact</h5>
                </div>
            </div>
            <div id="overview" class="row overview-details">
                <div class="col-md-7 school-history my-md-5 ">
                    <h2 class="school-history-title px-md-3 my-md-4">Brief History of {{$total_students_data[0]['school_name']}} </h2>
                    <p class="school-history-texts px-md-3 my-md-4">
                        The school was founded in {{$total_students_data[0]['year_founded']}}. {{$total_students_data[0]['brief_history']}}
                    </p>
                    <p class="school-history-texts px-md-3 my-md-4">
                        <!-- With the disarticulation Alj B.A alagbe remained the administrating head of the senior school. -->
                        It should be emphasized that {{$total_students_data[0]['school_name']}} is a force to reckon with in the field
                        of academics Vis a vis competitions at the Zonal,
                        state, regional and indeed national level.The school is blessed with knowledgeable, capable, and
                        loyal Vice principal as well as dedicated,
                        committed,ever resourceful and loyal teaching staff.
                    </p>
                    <p class="school-history-texts px-md-3 my-md-4">
                        The current principal of the school is {{$total_students_data[0]['principal_incharge']}} who has been able to
                        sustain the high profile of the school academically and in terms of infrastructural development.
                        The school is equally blessed with vibrant old student
                        association.
                    </p>
                </div>
                <div class="col-md-5 vission-mission">
                    <div class="mx-md-4">
                        <h2 class="vission mt-md-5 pt-md-3">Vision Statement</h2>
                        <p class="vission-texts mt-md-3">
                            {{$total_students_data[0]['school_vision']}}
                        </p>
                    </div>
                    <div class="mx-md-4">
                        <h2 class="mission mt-md-5 pt-md-3">Mission Statement</h2>
                        <p class="mission-texts">
                            {{$total_students_data[0]['school_mission']}}
                        </p>
                    </div>
                </div>
            </div>
            <div id="admission" class="row admission-details" style="display:none;">
                <div class="col-md-7 school-history my-md-5 ">
                    <h2 class="admission-title px-md-3 my-md-4">Admission Process into {{$total_students_data[0]['school_name']}} </h2>
                    <p class="admission-texts px-md-3 my-md-4 py-md-3">
                        Admission into {{$total_students_data[0]['school_name']}} is through Common Entrance Examination.
                    </p>
                    <p class="admission-texts px-md-3 my-md-4">
                        Successful applicants are admitted based on available capacity of the School which is premised
                        on maximum of 60 Learners in a Class.
                    </p>
                </div>
                <div class="col-md-5 vission-mission">
                    <div class="mx-md-4 mx-2">
                        <h4 class="enrol-interest mt-md-5 mt-3 py-md-4 py-2">Interested in Enrolling :</h4>
                        <p class="vission-texts mt-md-5 pt-md-2"> Click the link below to see if the addmission is open
                        </p>
                        <a class="mt-md-5 pt-md-2 text-sm" href="https://ogsera.ogunstate.gov.ng/learners_enrollment/screening_test/client">ogsera.ogunstate.gov.ng/screening_test</a>
                        <p class="contact text-center py-md-4"> or contact </p>
                        <p class="phone text-center"> {{$total_students_data[0]['school_phone']}} </p>
                    </div>
                </div>
            </div>
            <div id="gallery" class="gallery-details" style="display:none;">
                <div class="row ml-md-2 ml-3 mt-3">
                    @foreach ($gallery as $gal)

                    <div class="col-md-3 mb-5">
                        <img src="{{$gal}}" alt=" " style="width: 300px; height: 250px; object-fit: contain;">
                    </div>
                    @endforeach

                </div>

            </div>
        </div>
        </div>
        <div id="contact" class="row contact-details" style="display:none;">
            <div class="col-md-7 school-history my-md-5 ">
                <form>
                    <div class="form-group row">
                        <label for="staticEmail" class="col-sm-2 col-form-label label-color">Email</label>
                        <div class="col-sm-10">
                            <input type="text" readonly class="form-control-plaintext input-design" id="staticEmail"
                                value="{{$total_students_data[0]['school_email']}}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="staticEmail" class="col-sm-2 col-form-label label-color">Contact</label>
                        <div class="col-sm-10">
                            <input type="text" readonly class="form-control-plaintext input-design" id="staticEmail"
                                value="{{$total_students_data[0]['school_phone']}}">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="staticEmail" class="col-sm-2 col-form-label label-color">Address</label>
                        <div class="col-sm-10">
                            <input type="text" readonly class="form-control-plaintext input-design" id="staticEmail"
                                value="{{$total_students_data[0]['school_address']}}">
                        </div>
                    </div>

                </form>
            </div>
            <div class="col-md-5 vission-mission px-4">
                <div class="text-center mt-md-2">
                    <h2 class="more-enquiry text-center mt-md-5 mt-3">For more enquiries</h2>
                    <p class="reach-out text-center "> Reach out via the form below.</p>
                </div>
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                <form action="{{ route('flagship.flagship_school_enquiry') }}" method="POST" class="mx-md-3">
                    @csrf
                    <input type="hidden" name="flagship_school_id" value="{{ $total_students_data[0]['flagship_id'] }}">

                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput">Name</label>
                        <input type="text" name="name" class="form-control" id="formGroupExampleInput" required>
                    </div>
                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput2">Email</label>
                        <input type="email" name="email" class="form-control" id="formGroupExampleInput2" required>
                    </div>
                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput2">Subject</label>
                        <input type="text" name="subject" class="form-control" id="formGroupExampleInput2" required>
                    </div>
                    <div class="form-group reduce-space">
                        <label class="label-size" for="exampleFormControlTextarea1">Message</label>
                        <textarea name="message" class="form-control" id="exampleFormControlTextarea1" rows="3" required></textarea>
                    </div>
                    <button class="btn btn-success button-space" type="submit">Submit</button>
                </form>
            </div>
        </div>
        </div>
        </div>
    </section>
    @endif
    <footer class="footer-holder container-fluid py-md-5">
        <div class="customized-wrapper">
            <div class="row py-md-3 py-2">
                <div class="col-md-3 col-12 footer-logo mb-md-0 mb-4 mb-md-0">
                    <img src="/assets/web_assets/img/flagship_img/OGSERA-LOGO.png" alt="">
                </div>
                <div class="col-md-3 col-6 mb-md-0 mb-4 mb-md-0 text-white footer-links">
                    <h3>Use Links</h3>
                    <a href="#">
                        <li>Home</li>
                    </a>
                    <a href="aboutUs.html">
                        <li>About us</li>
                    </a>
                    <a href="">
                        <li>Mission and vission</li>
                    </a>
                </div>
                <div class="col-md-3 col-6 mb-md-0 mb-4 mb-md-0 text-white footer-links">
                    <h3>Schools</h3>
                    <a href="">
                        <li>Policy</li>
                    </a>
                    <a href="" data-toggle="modal" data-target="#schoolsModal">
                        <li>List of Flagship Schools</li>
                    </a>
                </div>
                <div class="col-md-3 col-12 mb-md-0 mb-4 mb-md-0 text-white footer-links">
                    <h3>Contact us</h3>
                    <li>08147175055</li>
                    <li>07065628562</li>
                    <li>ogunmoest1@gmail.com</li>
                    <li>ogmoest@ogunstate.gov.ng</li>
                </div>
            </div>
            <hr class="thin-white-line">
            <div>
                <h6 class="copy-ryt text-center">
                    Copyright © 2024 All rights reserved | Flagship schools
                </h6>
            </div>
        </div>
    </footer>
    <script src="/assets/web_assets/js/flagship_js/school.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>