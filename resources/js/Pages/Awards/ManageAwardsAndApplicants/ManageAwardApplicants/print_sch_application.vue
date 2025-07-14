<template>
  <transition name="fade" mode="out-in">
    <div>
      <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
      <div class="row">
            <div class="col-12" >
                <h3 class="text-center mb-4 mt-3">{{form.award_type_id == 1? "Best Teacher Award Applicant": form.award_type_id == 2?"Best Administrator Award Applicant":"Best School Award Applicant"}}</h3>
                <h5 class="text-center mb-3 mt-2"></h5>
            </div>
      </div>
        <div class="container-fluid" v-if="form.award_type_id == 1 || form.award_type_id ==2">
            <div class="row">
                <div class="">
                    <div class="" >
                        <form action="">
                            <div class="row">
                                <div class="col-4">
                                    <div class="input-group mb-1">
                                        <strong class="pr-2">Fullname: </strong>
                                        {{form.full_name}}
                                    </div>
                                    <div class="input-group mb-1">
                                        <strong class="pr-2">Mobile No: </strong>
                                        {{form.phone_no}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">State of Origin:  </strong>
                                        {{form.stname}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Current Employment LGA: </strong>
                                        {{form.lga_of_employment}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">TRCN No.: </strong>
                                        {{form.trcn}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Division: </strong>
                                        {{form.division}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">{{(form.award_type_id == 1)?"Years of Teaching Experience":"Year of Admin Experience"}} </strong>
                                        {{form.years_of_exp}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Have Criminal Record? </strong>
                                        {{form.criminal_rec}}
                                    </div>
                                    
                                </div>
                                <div class="col-4">
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Gender: </strong>
                                        {{form.gender}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Email: </strong>
                                        {{form.email}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">LGA of Origin: </strong>
                                        {{form.lga_of_origin}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">School LGA: </strong>
                                        {{form.lga_of_sch}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">School Name: </strong>
                                        {{form.sch_name}}
                                    </div>
                                    
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Date Posted to Sch.: </strong>
                                        {{form.date_posted_to_sch}}
                                    </div>
                                    <div class="input-group mb-3" v-if="form.award_type_id ==1">
                                            <strong class="pr-2">Class Taught: </strong>
                                            {{form.name}}
                                    </div>                                    
                                </div>
                                <div class="col-4">
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">DOB: </strong>
                                        {{form.dob}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Home Address: </strong>
                                        {{form.home_address}}
                                    </div>
                                    
                                    <div class="input-group mb-4">
                                        <strong class="pr-2">Latest Edu. Qualification: </strong>
                                        {{form.edu_qualification}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Sch. Address: </strong>
                                        {{form.school_address}}
                                    </div>
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Date of 1st Appointment: </strong>
                                        {{form.date_of_first_appointment}}
                                    </div>
                                    <div class="input-group mb-3" v-if="form.award_type_id ==1" >
                                        <strong class="pr-2">Subject Taught: </strong>
                                        {{form.subject_name}}
                                    </div>
                                    
                                    <div class="mt-3" v-if="form.award_recognition !=null">
                                        <strong> Awards:</strong> 
                                        &nbsp; 
                                        <span v-for="(p,i) in form.award_recognition" :key="i">
                                            {{p}},
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- Award_type_id 2 stands for best admin -->
                            <div v-if="form.award_type_id ==2">
                                <h6><strong class="pr-2">Positions Held With Date:</strong></h6>
                                <hr>
                                <div class="container mt-3" v-if="form.position_held_with_date != null">
                                    <div class="row">
                                        <div v-for="(p,i) in form.position_held_with_date" :key="i">
                                            <strong> Position Held: </strong>{{ p.posittionHeld}} 
                                            &nbsp; &nbsp;
                                            <strong> Date: </strong>{{ p.posittionHeldDate}} 
                                            &nbsp; &nbsp;
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="input-group">
                                        <strong class="pr-2">
                                            In not more than 150 words describe your teaching philosophy:
                                        </strong>
                                        {{form.teaching_philosophy}}
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-group mb-3">
                                        <strong class="pr-2">Decribe your contribution to community and learner's performance</strong>
                                        {{form.contribution_to_community}}
                                    </div>
                                </div>
                                <div class="col-12">
                                    <strong class="pr-2">
                                        <p> How has this philosophy influenced your teaching? (Give Specific examples)</p>
                                    </strong>
                                    <div class="form-group">
                                        {{form.philosophy_effect}}
                                        <!-- <textarea v-model="form.philosophy_effect" class="form-control" rows="5" id="comment"></textarea> -->
                                    </div>
                                </div>
                                <div class="col-12">
                                    <strong class="pr-2">
                                        <p> Briefly explain why you should be considered as the Best Teacher: </p>
                                    </strong>
                                    <div class="form-group">
                                        {{form.why_you}}
                                    </div>
                                </div>
                            </div>
                           
                        </form>
                    </div>
                </div>
            </div>
        </div>  
        <div class="col-md-12" v-if="form2.award_type_id == 3">
            <div class="">
                
                <div class="">
                    <form action="" >
                        <div class="row">
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Sch. Name: </strong>
                                    {{ form2.sch_name}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Mobile No: </strong>
                                    {{ form2.phone_no}}
                                </div>
                                
                                <div class="input-group mb-3">
                                    <strong class="pr-2">LGA: </strong>
                                    {{ form2.lganame}}
                                </div>
                                
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Division: </strong>
                                    {{ form2.state_division}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Number of teachers that were exposed to Continous Professional Development programme in last 2 years:</strong>
                                    {{form2.exposed_teacher}}
                                </div>
                                
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Type:</strong>
                                    {{form2.sch_type}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Email:</strong>
                                    {{form2.email}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Total Student (Male):</strong>
                                    {{form2.total_male_student}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Total Student (Male):</strong>
                                    {{form2.total_female_student}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Total Teaching (Male):</strong>
                                    {{form2.total_male_teaching}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Total Teaching (Female):</strong>
                                    {{form2.total_female_teaching}}
                                </div>
                                


                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Total Non teaching (Male):</strong>
                                    {{form2.total_male_non_teaching}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Total Non teaching (Female):</strong>
                                    {{form2.total_female_non_teaching}}
                                </div>
                    
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Year of Establishment:</strong>
                                    {{form2.yoe}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">School Address:</strong>
                                    {{form2.sch_address}}
                                </div>
                                
                                <div class="input-group mb-4">
                                    <strong  class="pr-2">Latest Edu. Qualification:</strong>
                                    {{form2.edu_qualification}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Sch. Address:</strong>
                                    {{form2.sch_address}}
                                </div>
                                
                                <!-- <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="alert alert-success p-1 mt-1" role="alert">
                                            <strong>
                                            👇🏿 List of  all Awards/Recognitions applicants has recieved between 2016 - 2021 <br>
                                            </strong>
                                            
                                        </div>
                                    </div>
                                </div> -->
                            
                                <div class="mt-3 " v-if="form2.award_recognition!=null">
                                    <strong class="pr-2" > Awards:</strong> 
                                    &nbsp; 
                                    <span v-for="(p,i) in form2.award_recognition" :key="i">
                                        {{p}},
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong  class="pr-2">Score:</strong>
                                    {{form2.scores}}
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <div class="row">
                            <div class="col-12">
                                <strong  class="pr-2">Decribe your contribution to community and learner's performance:</strong>
                                {{ form2.contribution_to_community}}
                            </div>
                            <div class="col-12">
                                <strong  class="pr-2 mt-2">
                                    In not more than 150 words describe your administrative philosophy:
                                </strong >
                                {{form2.sch_philosophy}}
                            </div>
                            <div class="col-12">
                                <strong class="pr-2">
                                    <p> How has this philosophy influenced your leadership? (Give Specific examples):</p>
                                </strong>
                                <div class="form-group">
                                    {{form2.philosophy_influence}}
                                </div>
                            </div>
                            <div class="col-12">
                                <strong class="pr-2">
                                    <p> Briefly explain why you should be considered as the Best Administrator: </p>
                                </strong>
                                <div class="form-group">
                                    {{form2.why_consider_you}}
                                </div>
                            </div>
                        </div>
                       
                    </form>
                </div>
            </div>
        </div>

        
    </div>
  </transition>
</template>

<script>
    import Main from '@/Layout/Wrappers/baseLayout'
    import PageTitle from '@/Layout/Components/PageTitle'
    import VuePerfectScrollbar from "vue-perfect-scrollbar";
    import VueElementLoading from "vue-element-loading";
    import Slick from "vue-slick";
    import Spinner from "vue-spinkit";
    
    import Trend from "vuetrend";
    import Tabs from 'vue-tabs-with-active-line';

    import { library } from "@fortawesome/fontawesome-svg-core";
    import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    } from "@fortawesome/free-solid-svg-icons";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

    library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);


    export default {
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
    },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "View Award Applicant",
    subheading:'',
    current:{},
    icon: "pe-7s-lock icon-gradient bg-tempting-azure",
    // tabs: TABS,
    currentTab: 'tab1',
    loading: false,
    wordCount:0,
    awardLists:[],
    countLetter:0,
    awVal:'',
    form:{},
    form2:{},
    lgas:{},
    states:{},
    lga_schools:{},
    originStateLga:{},
    sch_id: '',
    latitude:'',
    longitude:'',
    applicant_data:{},
    sch_data:{},
  }),
    created(){
        eventBus.$on('data',(data=>{
            this.applicant_data = data;
            this.form = this.applicant_data 
            this.form.philosophy_effect= this.applicant_data.philosophy_influence;
            this.form.home_address = this.applicant_data.res_address;
            this.form.state_of_origin =this.applicant_data.stname;
            this.form.lga_of_origin = this.applicant_data.lganame;
            this.form.edu_qualification = this.applicant_data.qualifications;
            this.form.lga_of_employment= this.applicant_data.lganame;
            this.form.lga_of_sch= this.applicant_data.lganame;
            this.form.trcn = this.applicant_data.trcn_no;
            this.form.sch_name = this.applicant_data.school_name;
            this.form.division = this.applicant_data.state_division;
            this.form.date_of_first_appointment = this.applicant_data.date_first_appointment;
            this.form.years_of_exp = this.applicant_data.years_of_experience;
            this.form.criminal_rec = this.applicant_data.criminal_record;
            this.form.awards= this.applicant_data.award_recognition;
            this.form.philosophy_effect= this.applicant_data.philosophy_influence;
            this.form.why_you= this.applicant_data.why_consider_you;
            this.checkApplicants();
        }))

        eventBus.$on('data_sch',(data=>{
            this.form2 = data
        }))
        
    },
  methods: {
        checkApplicants(){
            if (this.form.award_type_id == 2) {
                this.subheading = 'View Best Admin Applicant'
            }else if(this.form.award_type_id == 1){
                this.subheading = 'View Best Teacher Applicant'
            }else{
                this.subheading = 'View Best School Applicant'
            }
        },
       
  },
  mounted(){
  }
};
</script>

<style scoped>
    .right-border{
        border-right: 2px solid lightgrey;
    }   
</style>