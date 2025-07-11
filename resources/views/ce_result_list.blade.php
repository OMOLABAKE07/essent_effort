<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="Bootstrap, Landing page, Template, Business, Service">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="author" content="Grayrids">
    <title>OGSERA CE Result List</title>
    {{-- <script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.js"></script> --}}
    <script src="https://unpkg.com/vue@next"></script>
    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="img/2.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('assets/web_assets/css/bootstrap.min.css')}}">
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/animate.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/LineIcons.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/owl.carousel.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/owl.theme.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/magnific-popup.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/nivo-lightbox.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/main.css')}}">-->
    <!--<link rel="stylesheet" href="{{asset('assets/web_assets/css/responsive.css')}}">-->

</head>

<body>

    <section id="services" class="section">
        <div class="container" id="app">
            <div class="row">
                <div class="col-sm-12 text-center">
                    <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" height="150" width="150"/>
                    <h3>Ogun State Ministry of Education, Science and Technology</h3>
                    <h4>2021/2022 Screening Test Results</h4>
                    <h5>{{$school->school_name}} (Cut-Off Mark:- {{$school->ce_cutoff}})</h5>
                </div>
            </div>
            <hr/>
            <div class="row">
                <div class="col-sm-12">
                    <div class="table-responsive-sm">
                        <table class="table table-bordered table-sm table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Form No.</th>
                                <th>Full Name</th>
                                <th>Sex</th>
                                <th>Score</th>
                                <th>Remark</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ce_applicants as  $applicant)
                            <tr>
                                <td>{{$loop->index +1 }}</td>
                                <td>{{$applicant->form_number}}</td>
                                <td>{{$applicant->lname}} {{$applicant->fname}} {{$applicant->mname}}</td>
                                <td>{{$applicant->gender}}</td>
                                <td>{{$applicant->ce_score}}</td>
                                <td>

                                    @if ($applicant->admitted_school_id == $applicant->sch_choice_one )
                                       <span  class="text-success"> Admitted </span>
                                    @elseif ($applicant->admitted_school_id != $applicant->sch_choice_one && $applicant->admitted_school_id !='')
                                    <span  class="text-primary">  Changed School</span>
                                    @elseif(!$applicant->admitted_school_id  && $applicant->ce_score > 30)
                                    <span  class="text-info">  Require Change</span>
                                    @else
                                    <span  class="text-danger"> Not Admitted</span>
                                    @endif

                                </td>
                                <td>
                                    @if ($applicant->admitted_school_id > 0)
                                    <a class="btn btn-sm btn-success" target="tabs" href="/ce_admission_letter/{{$applicant->form_number}}">Admission Letter</a>
                                    @endif

                                    @if ($applicant->admitted_school_id < 1  && $applicant->ce_score > 30)
                                        <button class="btn btn-sm btn-warning" data-toggle="modal" data-target=".bd-example-modal-lg" @click="getAvailableSchool('{{$applicant->form_number}}', '{{$applicant->id}}')">Change School</button>
                                    @endif

                                    @if ($applicant->ce_score < 30)
                                        <p style="color:red">Not Recommended</p>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Change School</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <p>
                                I write to inform you that your score in the Screening Test into Ogun State Flagship Schools is below the cut-off mark for your school of first choice.
                            </p>
                            <p>
                                However, you may wish to choose anyone of the following Flagship Schools for admission:
                            </p>
                           <div class="alert alert-info">

                               <div class="col-md-12 mb-3">
                                   <div class="input-group">
                                     <div class="input-group-prepend">
                                       <span class="input-group-text">School</span>
                                     </div>
                                     <select class="form-control custom-select" v-model="form.school_id">
                                       <option value="">-- choose --</option>
                                       <option :value="sch.id" v-for="sch in schools" :key="sch.id">@{{sch.school_name}}</option>
                                     </select>
                                   </div>
                                 </div>
                           </div>
                            <p>
                                Your response to the choice of any of the schools listed above is expected within 48hours as available spaces for admission are limited.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button @click="changeSchool()" class="btn btn-sm btn-warning">Change School</button>
                        </div>
                    </div>
                </div>
            </div>

         </div>
    </section>


    <script src="{{asset('assets/web_assets/js/jquery-min.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/popper.min.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/owl.carousel.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/jquery.nav.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/scrolling-nav.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/jquery.easing.min.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/nivo-lightbox.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/form-validator.min.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/contact-form-script.js')}}"></script>
    <script src="{{asset('assets/web_assets/js/main.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.4/axios.min.js"
    integrity="sha512-lTLt+W7MrmDfKam+r3D2LURu0F47a3QaW5nF0c6Hl0JDZ57ruei+ovbg7BrZ+0bjVJ5YgzsAWE+RreERbpPE1g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script>
    const app = Vue.createApp({
        data(){
            return {
                schools : {},
                form : {},
            }
        },
        methods: {
            getAvailableSchool(form_number, id){
              this.form.form_number = form_number
              this.form.id = id
                axios.get('../'+form_number+'/available_schools')
                .then(data=>{
                    this.schools = data.data
                })
                .catch(err=>{
                })
            },

            getCurrentData (applicant_id, id){
                this.form = applicant_id;

            },
            changeSchool(){
                    this.loading = true
                axios
                    .post('../'+this.form.id+'/change_school', this.form)
                    .then((res) => {
                        toastr.success('School Changed Successfully')
                        window.location.reload('/')
                    })
                    .catch((err) => {
                        this.$swal("Error", "Network Issue.Pls try again ", "error");
                    })
                    .finally(() => { this.loading = false })
                },
        },

        mounted() {

        },

    });
    app.mount('#app')
   </script>
</body>

</html>
