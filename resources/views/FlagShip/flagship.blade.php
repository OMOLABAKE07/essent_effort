<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/vue@3.2.45"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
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
    <title>Ogun Flagship Schools</title>

    <link rel="stylesheet" href="{{asset('assets/web_assets/css/flagship_css/flagship.css')}}">

</head>

<body>
    <div id="app">
        <!-- @{{schools}} -->


        <nav class="navbar  navbar-expand-lg bg-light fixed-top" id="#">
            <a class="navbar-brand mr-auto" href="/flagship">
                <img src="/assets/web_assets/img/flagship_img/OGSERA-LOGO.png" alt="State-Logo" class="navbar-logo" />
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse ml-md-2 ml-md-0" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active home mt-md-2" href="#">Home</a>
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


        <!-- end of navbar section -->

        <!-- the body -->
        <section>
            <div class="home-flagship mt-md-5">
                <div class="customized-wrapper">
                    <div class="row">
                        <div class="col-md-6 order-sm-2 order-md-1">
                            <h1>Ogun State Flagship Schools</h1>
                            <h6 class="mt-md-3">Elevating Education Standard, Nuturing Talented Learners</h6>
                            <div class="peach-hold mt-md-3 pt-lg-0 pt-2">
                                <div class="d-flex flex-wrap align-items-center justify-content-center mx-md-auto">
                                    <div class="flex-grow-1 peach-content mr-lg-5">
                                        <h6 class="text-center"> Flagship Schools</h6>
                                        <h4 class="text-center">@{{
                                           analytics?.total_flagship_schools?.toLocaleString() || 0}}</h4>
                                    </div>
                                    <div class="vertical-line mx-2"></div>
                                    <div class="flex-grow-1 peach-content mx-lg-5">
                                        <h6 class="text-center"> No of Male Learners</h6>
                                        <h4 class="text-center">@{{
                                             analytics?.total_flag_ship_male_learners?.toLocaleString() || 0}}</h4>
                                    </div>
                                    <div class="vertical-line mx-2 d-none d-lg-inline"></div>
                                    <div class="flex-grow-1 peach-content m-lg-4">
                                        <h6 class="text-center">No of Female Learners</h6>
                                        <h4 class="text-center">@{{ analytics?.total_flag_ship_female_learners?.toLocaleString() || 0 }}
                                        </h4>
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
                                                    style="color: #169655;"> @{{ analytics && analytics.total_flagship_schools || 0}} FLAGSHIP SCHOOLS</span> Across Ogun State
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-striped table-border-none table-responsive-sm">
                                                <tbody>
                                                    <tr v-for="(school, index) in schools" :key="school.school_id">
                                                        <td style="width: 5%;" class="text-center align-middle">@{{index + 1}}</td>
                                                        <td style="width: 10%;" class="text-center align-middle"><img class="img-fluid h-25 w-50" :src="school.school_logo" alt=""></td>
                                                        <td style="width: 55%;" class="text-left align-middle"> @{{ school.school_name }}</td>
                                                        <td style="width: 20%;" class="text-center align-middle">
                                                            <div class="lga-button">
                                                                <div class="lga">@{{school.lganame}}</div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 10%;" class="text-center align-middle">
                                                            <a :href="'/flagship/school/' + school.school_id" class="view-table-btn view-table-btn-text">View</a>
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
        <section class="all-schools">
            <div class="customized-wrapper">
                <div class="card schools-card-holder mb-md-5 ">
                    <div class="search-text px-4 py-2 text-secondary" style="background-color: #f7f8f9; border-bottom: 2px solid #b4b4b4">
                        <i> Use the option below to narrow down your search</i>
                    </div>
                    <div class="px-4 row py-2">
                        <div class="col-sm-6 input-group">
                            <input type="text" class="form-control" v-model="filters.search" placeholder="Search..." aria-label="Search">
                            <div class="input-group-append">
                                <button class="btn btn-outline-success" @click="getFlagShipSchool(filters)" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                    <div id="schools-carousel" class="carousel slide px-3 py-3 d-md-block d-none" data-ride="carousel" data-interval="false">
                        <div class="carousel-inner">
                            <p v-if="schools.length === 0">No schools available.</p>
                            <template v-else>
                                <div v-for="(schoolGroup, groupIndex) in chunkSchools(schools, 15)" :key="groupIndex" class="carousel-item" :class="{ active: groupIndex === 0,'mb-1': true }">
                                    <div class="row mb-md-5">
                                        <div v-for="(school, index) in schoolGroup" :key="school.school_id" class="col-md-2 card ml-md-5 mb-3 mr-md-2 mr-lg-0 each-sch-card">
                                            <img :src="JSON.parse(school.front_view_images)" class="card-img-top" alt="School Image">
                                            <div class="card-body">
                                                <a :href="'/flagship/school/' + school.school_id" class="card-text sch-name">
                                                    @{{ school.school_name }} (@{{ school.school_code }})
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>



                    <div class="carousel-controls position-absolute d-none d-md-block">
                        <a class="carousel-control-prev custom-carousel-control" href="#schools-carousel" role="button"
                            data-slide="prev">
                            <i class="fas fa-chevron-left"></i>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next custom-carousel-control" href="#schools-carousel" role="button"
                            data-slide="next">
                            <i class="fas fa-chevron-right"></i>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                    <div id="school-carousel" class="carousel slide px-3 py-3 d-block d-md-none" data-ride="carousel"
                        data-interval="false">
                        <div class="carousel-inner">
                            <p v-if="schools.length === 0">No schools available.</p>
                            <div class="carousel-item mb-4" v-for="(school, index) in schools" :key="school.school_id" :class="{ active: index === 0,'mb-1': true }">
                                <div class="card each-sch-card">
                                    <img :src="school.school_logo" class="card-img-top" alt="lazy fellow upload your school logo">
                                    <div class="card-body">
                                        <a :href="'/flagship/school/' + school.school_id" class="card-text sch-name">
                                            @{{ school.school_name }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="carousel-controls position-absolute d-block d-md-none">
                        <a class="carousel-control-prev custom-carousel-control" href="#school-carousel" role="button"
                            data-slide="prev">
                            <i class="fas fa-chevron-left"></i>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next custom-carousel-control" href="#school-carousel" role="button"
                            data-slide="next">
                            <i class="fas fa-chevron-right"></i>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="customized-wrapper mt-3 mt-md-0">
                <div class="row">
                    <div class="col-md-4 col-12">
                        <div class="card border-0 admission-card px-md-3 mb-2">
                            <img src="/assets/web_assets/img/flagship_img/admission-img.png" alt="">
                            <div class="text-position">
                                <h3 class="mt-md-3 bold-heading font-weight-bolder">
                                    Flagshipschool Admission
                                </h3>
                                <h6 class="mt-md-3">
                                    Entry into Flagship schools in Ogun state is based on academic performance, assessed
                                    through an entrance examination and a screening test. This is part of the new Flagship
                                    school initiative.
                                </h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="card border-0 admission-card px-md-3 mb-2">
                            <img src="/assets/web_assets/img/flagship_img/st-teach.png" alt="">
                            <div class="text-position">
                                <h3 class="mt-md-3 bold-heading font-weight-bolder">
                                    Teachers & Student Relationship
                                </h3>
                                <h6 class="mt-md-3">
                                    Expatriate Principal and Vice-Principal manage affairs at the school. Flagship Schools
                                    receive expatriate teachers to mentor learners. Individual guidance for every learner is
                                    central to the curriculum.
                                </h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="card border-0 admission-card px-md-3 mb-2">
                            <img src="/assets/web_assets/img/flagship_img/safe.png" alt="">
                            <div class="text-position">
                                <h3 class="mt-md-3 bold-heading font-weight-bolder">
                                    Safeguarding
                                </h3>
                                <h6 class="mt-md-3">
                                    At our flagship schools, we provide a safe, nurturing environment for learning and
                                    development. All staff are responsible for safeguarding, following policies to protect
                                    each child's well-being.
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <footer class="footer-holder container-fluid py-md-5">
            <div class="customized-wrapper">
                <div class="row py-md-3 py-2">
                    <div class="col-md-3 col-12 footer-logo mb-md-0 mb-4 mb-md-0">
                        <img src="/assets/web_assets/img/flagship_img/OGSERA-LOGO.png" alt="/">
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
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.4/axios.min.js"
        integrity="sha512-lTLt+W7MrmDfKam+r3D2LURu0F47a3QaW5nF0c6Hl0JDZ57ruei+ovbg7BrZ+0bjVJ5YgzsAWE+RreERbpPE1g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        const app = Vue.createApp({
            data() {
                return {
                    schools: {},
                    form: {},
                    analytics: {},
                    filters: {}
                }
            },
            methods: {
                getFlagShipSchool(filters = null, url = false) {
                    let uri = '/flagship/get_flagship_schools';

                    axios
                        .post(uri, {
                            filters: filters
                        })
                        .then((res) => {
                            this.schools = res.data.data;
                            console.log(this.schools[0], 33)
                        })
                        .catch((err) => {})
                        .finally(() => {
                            this.loading = false;
                        });
                },
                chunkSchools(array, chunkSize) {
                    const result = [];
                    for (let i = 0; i < array.length; i += chunkSize) {
                        result.push(array.slice(i, i + chunkSize));
                    }
                    return result;
                },
                getFlagShipSchoolAnalytics(filters = null, url = false) {
                    let uri = '/flagship/flagship_analytic';

                    axios
                        .get(uri, {
                            filters: filters
                        })
                        .then((res) => {
                            this.analytics = res.data.data;
                        })
                        .catch((err) => {})
                        .finally(() => {
                            this.loading = false;
                        });
                },
            },

            mounted() {
                this.getFlagShipSchool()
                this.getFlagShipSchoolAnalytics()
            },

        });
        app.mount('#app')
    </script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
