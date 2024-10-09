<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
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
    <title>Contact</title>
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/flagship.css')}}">
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/school.css')}}">

</head>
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
                        <a class="nav-link home mt-md-2" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link home mt-md-2" data-toggle="modal" data-target="#schoolsModal" style="cursor: pointer;">Schools</a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <button class="btn contact-btn" type="button">
                                Contact <i class="fas fa-arrow-right ml-md-2"></i>
                            </button>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

    </section>
    <section>
        <div class="home-flagship mt-md-5">
            <div class="customized-wrapper">
                <div class="row">
                    <div class="col-md-6 order-sm-2 order-md-1">
                        <h1>Ogun State Flagship Schools</h1>
                        <h6 class="mt-md-3">Elevating Education Standard, Nuturings Talented Learners</h6>
                        <div class="peach-hold mt-md-3 pt-lg-0 pt-2">
                            <div class="d-flex flex-wrap align-items-center justify-content-center mx-md-auto">
                                <div class="flex-grow-1 peach-content mr-lg-5">
                                    <h6 class="text-center"> Flagship Schools</h6>
                                    <h4 class="text-center">45</h4>
                                </div>
                                <div class="vertical-line mx-2"></div>
                                <div class="flex-grow-1 peach-content mx-lg-5">
                                    <h6 class="text-center"> No of Male Learners</h6>
                                    <h4 class="text-center">4000</h4>
                                </div>
                                <div class="vertical-line mx-2 d-none d-lg-inline"></div>
                                <div class="flex-grow-1 peach-content m-lg-4">
                                    <h6 class="text-center">No of Female Learners</h6>
                                    <h4 class="text-center">5000</h4>
                                </div>
                            </div>
                        </div>
                        <div class="mt-lg-5 mt-md-3 mt-2">
                            <a class="btn view-sch-btn" data-toggle="modal" data-target="#schoolsModal">View Schools</a>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade card" id="schoolsModal" tabindex="-1" role="dialog"
                            aria-labelledby="schoolsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document" style="background-color: #f8fffb;">
                                <div class="modal-content modal-card">
                                    <div class="modal-header text-center">
                                        <h5 class="modal-title school-modal-title" id="schoolsModalLabel">We have <span
                                                style="color: #169655;">42 FLAGSHIP SCHOOLS</span> Across Ogun State
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-striped table-responsive-sm">
                                            <tbody>
                                                <tr>
                                                    <td style="width: 5%;">1</td>
                                                    <td style="width: 10%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 55%;" class="text-left">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">
                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">2</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">3</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">ST' PETER'S COLLEGE(JUNIOR), OLOMORE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">4</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">5</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">6</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">7</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">8</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">9</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO
                                                    </td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">10</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">11</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">12</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">13</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">14</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">15</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">16</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">17</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">18</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">19</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td style="width: 5%;">20</td>
                                                    <td style="width: 15%;"><img class="img-fluid h-25 w-50" src="/assets/web_assets/img/flagship_img/school-image.png" class="img-fluid h-25 w-50" alt=""></td>
                                                    <td style="width: 50%;">AFRICAN CHURCH GRAMMAR SCHOOL , JUNIOR ITA
                                                        IYALOODE</td>
                                                    <td style="width: 20%;">
                                                        <div class="lga-button">
                                                            <div class="lga">ABEOKUTA SOUTH</div>
                                                        </div>
                                                    </td>
                                                    <td style="width: 10%;">

                                                        <a href="/flagship/school" class="view-table-btn view-table-btn-text">View</a>

                                                    </td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 order-sm-1 order-md-2 mt-md-0 mt-3">
                        <img src="/assets/web_assets/img/flagship_img/home-page-image.png" alt="" class="student-image">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="mb-2">
        <div class="row contact-details">
            <div class="col-md-7 school-history my-md-5 ">
                <form>
                    <div class="form-group row">
                        <label for="staticEmail" class="col-sm-2 col-form-label label-color">Email</label>
                        <div class="col-sm-10">
                            <input type="text" readonly class="form-control-plaintext input-design" id="staticEmail"
                                value="ogunmoest1@gmail.com">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="staticEmail" class="col-sm-2 col-form-label label-color">Contact</label>
                        <div class="col-sm-10">
                            <input type="text" readonly class="form-control-plaintext input-design" id="staticEmail"
                                value="08147175055 , 07065628562">
                        </div>
                    </div>

                    <!-- <div class="form-group row">
                        <label for="staticEmail" class="col-sm-2 col-form-label label-color">Address</label>
                        <div class="col-sm-10">
                            <input type="text" readonly class="form-control-plaintext input-design" id="staticEmail"
                                value="1, Idi-iroko road,Oju-ore. Ota">
                        </div>
                    </div> -->

                </form>
            </div>
            <div class="col-md-5 vission-mission px-4">
                <div class="text-center mt-md-2">
                    <h2 class="more-enquiry text-center mt-md-5 mt-3">For more enquiries</h2>
                    <p class="reach-out text-center "> Reach out via the form below.</p>
                </div>
                <form class="mx-md-3">
                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput">Name</label>
                        <input type="text" class="form-control" id="formGroupExampleInput">
                    </div>
                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput2">Email</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2">
                    </div>
                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput2">Subject</label>
                        <input type="text" class="form-control" id="formGroupExampleInput2">
                    </div>
                    <div class="form-group reduce-space">
                        <label class="label-size" for="formGroupExampleInput2">Message</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>
                    <button class="btn btn-success button-space" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </section>
    <footer class="footer-holder container-fluid py-md-5">
        <div class="customized-wrapper">
            <div class="row py-md-3 py-2">
                <div class="col-md-3 col-12 footer-logo mb-md-0 mb-4 mb-md-0">
                    <img src="OGSERA-LOGO.png" alt="/">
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
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>