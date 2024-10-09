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
    <title>About</title>
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/aboutus.css')}}">
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/flagship.css')}}">


</head>

<body>
    <!-- navbar section -->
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
                        <a href="/flagship/contact-us" class="nav-link">
                            <button class="btn contact-btn" type="button">
                                Contact <i class="fas fa-arrow-right ml-md-2"></i>
                            </button>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="modal fade card" id="schoolsModal" tabindex="-1" role="dialog"
            aria-labelledby="schoolsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document" style="background-color: #f8fffb;">
                <div class="modal-content modal-card">
                    <div class="modal-header text-center">
                        <h5 class="modal-title school-modal-title" id="schoolsModalLabel">We have <span
                                style="color: #169655;">42 FLAGSHIP SCHOOLS</span> Across Ogun State </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-striped table-bordered">
                            <tbody>
                                <tr>
                                    <td style="width: 5%;">1</td>
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 5%;">2</td>
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
                                    <td style="width: 50%;">EBENEZER GRAMMAR SCHOOL (JUNIOR), IBEREKODO</td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
                                    <td style="width: 15%;"><img src="" alt=""></td>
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
    </section>
    <!-- end of navbar section -->
    <section class="first-about-section">
        <div class="customized-wrapper">
            <h2 class="about-text">About us</h2>
            <div class="abt-para pb-md-5">
                <p>
                    The Flagship school initiative begun with 42 flagship schools as model colleges, serving as the first phase with a view to raising the standard of education and encouraging talented learners in public schools in the state.
                </p>
                <p>The intention was to improve the standard of candidates that will be admitted by the schools and also to decongest the population of the schools by ensuring no classroom contain more than 60 learners.</p>
                <p>
                    To achieve this, we have given ourselves a six years goal and except we establish more schools and build more classrooms.
                </p>
            </div>
            <div>
                <div class="row ml-md-4 pb-md-5">
                    <div class="col-md-5 ml-lg-4 mr-lg-5">
                        <div class="card vision-card px-3 py-5">
                            <div class="d-flex">
                                <div class="mr-4">
                                    <img src="/assets/web_assets/img/flagship_img/vision-icon.png" alt="">
                                </div>
                                <div>
                                    <h3 class="vision-text pt-md-3">VISION</h3>
                                    <h6 class="mt-md-3 vision-second-text">
                                        To upgrade and recategorize our schools, to solve the problem in our education sector.
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 ml-md-5 mt-md-0 mt-3">
                        <div class="card vision-card px-3 py-5">
                            <div class="d-flex">
                                <div class="mr-4">
                                    <img src="/assets/web_assets/img/flagship_img/vision-icon.png" alt="">
                                </div>
                                <div>
                                    <h3 class="vision-text pt-md-3">MISSION</h3>
                                    <h6 class="mt-md-3 vision-second-text">
                                        To turn our flagship schools into model colleges.
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="policy py-md-5 py-2">
        <div class="customized-wrapper">
            <h1 class="text-center mb-md-4 mt-md-0 mt-4">
                <span>FLAGSHIP SCHOOL</span> POLICY
            </h1>
            <p>
                One major policy of our flagship schools is to ensure decongestion of population in our classroom. Learners will be taught in small classes which enable individual attention to each student.
            </p>
            <p>
                Flagship Schools policy tends toward improving academic and moral standards of learners. We also has an effective policy on countering bullying and will ensure firm and fair policy on behaviour and discipline.

            </p>
            <p>
                Policies are available on the school website. If you would like a paper version of any of the documents, please request them at the School Office
            </p>
            <p>
                Policy on Confidentiality: The school is committed to working in partnership with parents in the best interests of their children. From time to time, adults working within the school community may receive information about individual children, or family circumstances, which needs to be treated as confidential. It is the policy of the school that anyone receiving such information must share it with the school Principal . The Principal will decide whether it is necessary to inform other staff, so that the learner needs may be dealt with in a consistent and appropriate way.
            </p>
            <p>
                The wishes of parents will be taken into consideration when making this decision and information sharing will be on a ‘need to know’ basis. Confidentiality will be preserved between the staff and the information will not be disclosed to other parents.
            </p>
            <p>
                Information will remain confidential within the school, with the exception of when there is a duty to share it with other agencies for the protection of the learner.
            </p>
        </div>
    </section>
    <footer class="footer-holder container-fluid py-md-5">
        <div class="customized-wrapper">
            <div class="row py-md-3 py-2">
                <div class="col-md-3 col-12 footer-logo mb-md-0 mb-4 mb-md-0">
                    <img src="/assets/web_assets/img/flagship_img/OGSERA-LOGO.png" alt="">
                </div>
                <div class="col-md-3 col-6 mb-md-0 mb-4 mb-md-0 text-white footer-links">
                    <h3>Use Links</h3>
                    <a href="flagshipHome.html">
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