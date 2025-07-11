<template>
    <div class="row" >
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center">BEST ADMINISTRATORS AWARD</h3>
                    <div class="mt-3 ml-2 mb-0 row" >
                        <div class="col-9 h5">
                            <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>
                        <strong> Personal Details & Eligibility Questionnaire</strong>
                        </div>
                        <div class="col-3">
                            <strong>Session:</strong>
                            <span v-if="session.length">
                                <strong> {{session.find(element => element.id == filters.ses_id).session_name}}</strong>
                            </span>
                            
                        </div>
                    </div>
                    <form action="" @submit.prevent="submitSectionA" >
                        <div class="row">
                            <div class="col-4">
                                <div class="input-group mb-3"> 
                                    <strong class="pr-2">Fullname: </strong>
                                    {{ form.full_name}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Mobile No: </strong>
                                     {{ form.phone_no}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">State of Origin:  </strong>
                                    <span v-if="states.length">
                                        {{states.find(element => element.id == form.state_of_origin).stname}}
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Current Employment LGA:  </strong>
                                    <span v-if="lgas.length">
                                        {{lgas.find(element => element.id == form.lga_of_employment).lganame}}
                                    </span>
                                </div>
                                <div class="input-group mb-3"> 
                                    <strong class="pr-2">TRCN No: </strong>
                                     {{ form.trcn}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Division:</strong>
                                     {{ form.division}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2"> Years of Admin Experience:</strong> {{ form.years_of_exp}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2"> Do you have criminal record?</strong> {{ form.criminal_rec}}
                                </div>
                                
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Gender:</strong>  {{ form.gender}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Email:</strong> {{ form.email}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">LGA of Origin:  </strong>
                                    <span v-if="originStateLga.length">
                                        {{originStateLga.find(element => element.id == form.lga_of_origin).lganame}}
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">School LGA:  </strong>
                                    <span v-if="lgas.length">
                                        {{lgas.find(element => element.id == form.lga_of_sch).lganame}}
                                    </span>
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">School Name:  </strong>
                                    <span v-if="lga_schools.length">
                                        {{lga_schools.find(element => element.id == form.sch_name).school_name}}
                                    </span>
                                </div>
                                
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Date Posted to School:</strong> {{ form.date_posted_to_sch}} 
                                </div>
                                <div class="input-group mb-4"> 
                                    <strong class="pr-2">If have Criminal Record:</strong>{{ form.criminal_rec}}
                                </div>                                
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="pr-2">DOB:</strong> {{ form.dob}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Home Address:</strong>{{ form.home_address}}
                                </div>
                                
                                <div class="input-group mb-4">
                                    <strong class="pr-2">Latest Edu. Qualification:</strong>{{ form.edu_qualification}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Sch. Address:</strong>{{ form.school_address}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="pr-2">Date of 1st Appointment:</strong> {{ form.date_of_first_appointment}}
                                </div>
                            
                                <div class="mt-3 " v-if="awardLists!=null">
                                    <strong class="pr-2"> Awards:</strong> 
                                    &nbsp; 
                                    <span v-for="(p,i) in awardLists" :key="i">
                                        {{p}},
                                    </span>
                                </div>
                            </div>
                        </div>
                        <h6 class="mt-3"><strong class="pr-2">Positions Held With Date</strong></h6>
                            <div class="row">
                                <div  id="addPositionAndDatse" v-if="position_held_with_dates.length||position_held_with_date.length" >
                                    <div class="container mt-1"  >
                                        <div class="">
                                            <div v-for="(p,i) in position_held_with_date" :key="i">
                                                <strong class="pr-2"> Position Held: </strong>{{ p.posittionHeld}} 
                                                &nbsp; &nbsp;
                                                <strong class="pr-2"> Date: </strong>{{ p.posittionHeldDate}} 
                                                &nbsp; &nbsp;
                                            </div>
                                            <div v-for="(p,i) in position_held_with_dates" :key="i">
                                                <strong class="pr-2"> Position Held: </strong>{{ p.posittionHeld}} 
                                                &nbsp; &nbsp;
                                                <strong class="pr-2"> Date: </strong>{{ p.posittionHeldDate}} 
                                                &nbsp; &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="row">
                            <div class="col-12">
                                <strong class="pr-2">
                                    In not more than 150 words describe your administrative philosophy:
                                </strong> {{ form.teaching_philosophy}}
                            </div>
                            <div class="col-12">
                                <strong class="pr-2">Decribe your contribution to community and learner's performance</strong> : {{form.contribution_to_community}}
                            </div>
                            <div class="col-md-6">
                                <strong class="pr-2">
                                    <p> How has this philosophy influenced your leadership? (Give Specific examples)</p>
                                </strong>
                                {{ form.philosophy_effect}}
                            </div>
                            <div class="col-md-6">
                                <strong class="pr-2">
                                    <p> Briefly explain why you should be considered as the Best Administrator: </p>
                                </strong>
                                {{ form.why_you}}
                               
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import CreateRole from "./Partials/Create";
import EditRole from "./Partials/Edit";
import AttachPermission from "./Partials/AttachPermission";
import ViewPermission from "./Partials/ViewPermissions"
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
import vueEasyPrint from "vue-easy-print";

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
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        CreateRole,
        EditRole,
        ViewPermission,
        AttachPermission,
        vueEasyPrint,
    },

    data() {
        return {
            loading: false,
            active_session: this.$page.props.active_session.session_id,
            wordCount:0,
            awardLists:[],
            filters: {},
            session:{},
            countLetter:0,
            awVal:'',
            form:{lga_of_origin:'', division:'', lga_of_sch:'', lga_of_employment:'', state_of_origin:'', sch_name:'', class_taught:'', gender:''},
            lgas:{},
            states:{},
            courses:{},
            classes:{},
            lga_schools:{},
            originStateLga:{},
            position_held_with_date:[],
            position_held_with_dates:[]
        }
    },

    methods: {
        getWordCount(){
           let word = document.getElementById("countValue").value;
            this.wordCount = word.split(' ').filter(function(n) { return n != '' }).length;
            
        },
        getBadgeWords(e){
            let word = e.target.value

            if(word.length && word != ','){
                this.countLetter++
                

                if(word.charAt(this.countLetter -1) == ','){
                    
                    document.getElementById('awardBadges').innerHTML +=`<span class="badge badge-secondary badge-pill">${word.split(',').join('')}</span>`
                    this.awardLists.push(word.split(',').join(''))
                    this.awVal=''
                     this.countLetter=0
                }
            }
        },
        fetchMoestLgas() {
            let url = this.route('api.get_moest_lga');
            axios.get(url)
            .then(res => {
                this.lgas = res.data;
            })
        },
       
        fetchStates() {
            let url = this.route('api.states');
            axios.get(url)
            .then(res => {
                this.states = res.data;
            })
        },
      fetchOriginStateLgas(id){
            axios.post(this.route("awards.admin.best_admin.get_origin_state_lgas"),{state_of_origin:id})
            .then(res => {
                this.originStateLga = res.data.data;
            })
        },
        
        fetchCourses() {
            let url = this.route('api.get_all_subjects');
            axios.get(url)
            .then(res => {
                this.courses = res.data.all_subjects;
            })
        },
        fetchClasses() {
            let url = this.route('api.get_all_classes');
            axios.get(url)
            .then(res => {
                this.classes = res.data.all_classes;
            })
        },
        fechLgSch(id){
            axios.post(this.route("awards.admin.best_admin.get_paginated_schools"),{lga:id})
            .then(res => {
                this.lga_schools = res.data.data;
            })
        },
        getUserData(filters = null, url = false){
            let uri = url ? url : this.route("awards.admin.best_admin.get_user_details");
            axios
            .post(uri, { filters:filters, awardTypeId:2})
            .then(res => {
                if (res.data.data != null) {
                    this.form = res.data.data;
                    this.form.home_address = res.data.data.res_address;
                    this.form.state_of_origin = res.data.data.state_id;
                    this.form.lga_of_origin = res.data.data.lga_origin_id;
                    this.form.edu_qualification = res.data.data.qualifications;
                    this.form.lga_of_employment= res.data.data.lga_employment_id;
                    this.form.lga_of_sch= res.data.data.lga_school_id;
                    this.form.trcn = res.data.data.trcn_no;
                    this.form.sch_name = res.data.data.school_id;
                    this.form.division = res.data.data.state_division;
                    this.form.date_of_first_appointment = res.data.data.date_first_appointment;
                    this.form.years_of_exp = res.data.data.years_of_experience;
                    this.form.criminal_rec = res.data.data.criminal_record;
                    this.awardLists= res.data.data.award_recognition;
                    this.form.philosophy_effect= res.data.data.philosophy_influence;
                    this.form.why_you= res.data.data.why_consider_you;
                    this.fetchOriginStateLgas(this.form.state_of_origin);
                    this.fechLgSch( this.form.lga_of_sch);
                    this.position_held_with_dates = res.data.data.position_held_with_date ?? [];
                    this.getWordCount();
                    this.setEnable(Object.keys(this.form).length > 0 ? true : false)

                }else{
                    this.form = {}
                }
                    
            })
            .catch(err => {
                toastr.error("Unable to fetch filled form");
            })
        },
        submitSectionA(){
            this.form.awards = this.awardLists;
            this.form.position_held_with_date = this.position_held_with_date;
            if (Object.keys(this.form).length <= 20) {
                toastr.error('Please Fill the form completely');
            }else{
                axios.post(this.route('awards.admin.best_admin.submit_section_a'), this.form)
                .then(res => {
                        toastr.success('Submited Successfully, Please proceed to Section B');
                }).catch( err => {
                    toastr.error('Unable to  Submit');
                })
            }
        },
        addPositionAndDate(){
            this.position_held_with_date.push({
            'posittionHeld':  this.form.position_held,
            'posittionHeldDate':  this.form.position_held_date
            })
            // document.getElementById('addPositionAndDate').style.display="block"
            this.form.position_held ='';
            this.form.position_held_date='';
        },
        getAllSession(){
            this.loading = true;
            axios
            .get(this.route('api.sessions'))
            .then((res) => {
            this.session = res.data;
            })
            .catch((err) => {
            this.$swal("Error", "Error", "error");
            })
            .finally(() => {
            this.loading = false;
            });
        },
        setEnable(status){
            let allfields= document.querySelectorAll('.form-diasble');

            if(status){
                allfields.forEach(item =>{
                    item.setAttribute("disabled", true)
                })
            } else {
                allfields.forEach(item =>{
                    item.removeAttribute("disabled", true)
                })
            }
            if(status == false){
                    document.getElementById('hideSubmit').style.display = 'block';
            }else{
                    document.getElementById('hideSubmit').style.display = 'none';
            }
        },
        print(){
            this.$refs.easyPrint.print()
        }
    },
    mounted(){
        this.fetchMoestLgas(),
        this.fetchStates(),
        this.fetchCourses(),
        this.fetchClasses(),
        this.getUserData(),
        this.getAllSession(),
        this.filters.ses_id = this.$page.props.active_session.session_id
    }


}
</script>

<style scoped>

</style>
