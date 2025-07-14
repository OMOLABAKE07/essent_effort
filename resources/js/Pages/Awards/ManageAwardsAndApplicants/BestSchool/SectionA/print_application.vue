<template>
    <div class="row" >
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <h3 class="text-center">BEST SCHOOL AWARD</h3>

                <div class="mt-3 ml-2 mb-0 row" >
                    <div class="col-9 h5">
                        <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>
                       <strong class="mr-2"> Personal Details & Eligibility Questionnaire</strong>
                    </div>
                    <div class="col-3">
                        <strong class="mr-2">Session:</strong>
                        <span v-if="session.length">
                            <strong class="mr-2"> {{session.find(element => element.id == filters.ses_id).session_name}}</strong>
                        </span>
                        
                    </div>
                </div>
                <div class="card-body">
                    <form action="" @submit.prevent="submitSectionA" >
                        <div class="row">
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Sch. Name:</strong>{{form.sch_name}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Mobile No:</strong>{{form.phone_no}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">LGA:</strong>
                                    <span v-if="lgas.length">
                                        <strong class="mr-2"> {{lgas.find(element => element.id == form.sch_lga_id).lganame}}</strong>
                                    </span>
                                </div>
                                
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Division:</strong>{{form.state_division}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Number of teachers that were exposed to Continous Professional Development programme in last 2 years:</strong>
                                    {{form.exposed_teacher+" Teachers"}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">School Type:</strong>{{form.sch_type}}
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Email:</strong>
                                    {{form.email}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Total Student (Male):</strong>
                                    {{form.total_male_student+" Students"}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Total Student (Female):</strong>
                                    {{form.total_female_student+" Students"}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Total Teaching (Male):</strong>
                                    {{form.total_male_teaching+" Teachers"}}
                                </div>
                                <div class="input-group mb-3">
                                     <strong class="mr-2">Total Teaching (Female):</strong>
                                    {{form.total_female_teaching+" Teachers"}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Total Non teaching (Male):</strong>
                                    {{form.total_male_non_teaching+" Non Teaching Staff"}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Total Non teaching (Female):</strong>
                                    {{form.total_female_non_teaching+" Non Teaching Staff"}}
                                </div>
                                
                                
                            </div>
                            <div class="col-4">
                                <div class="input-group mb-3">
                                    <strong class="mr-2">Year of Establishment:</strong>
                                    {{form.yoe}}
                                </div>
                                <div class="input-group mb-3">
                                    <strong class="mr-2">School Address:</strong>
                                    {{form.sch_address}}
                                </div>
                               
                                <div id="awardBadges">
                                    <div class="mt-3" v-if="form.award_recognition!=null">
                                        <strong class="mr-2"> Awards:</strong> 
                                        &nbsp; 
                                        <span v-for="(p,i) in form.award_recognition" :key="i">
                                            {{p}},
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <div class="row">
                            <div class="col-12 mb-4">
                                <strong class="mr-2">
                                    In not more than 150 words describe your administrative philosophy:
                                </strong>
                                {{form.sch_philosophy}}
                            </div>
                             <div class="col-12">
                                <strong class="mr-2">Decribe your contribution to community and learner's performance:</strong>
                                {{form.contribution_to_community}}
                            </div>
                            <div class="col-12">
                                <strong class="mr-2">
                                    How has this philosophy influenced your leadership? (Give Specific examples):
                                </strong>
                                {{form.philosophy_influence}}
                            </div>
                            <div class="col-12">
                                <strong class="mr-2">
                                    Briefly explain why you should be considered as the Best Administrator:
                                </strong>
                                {{form.why_consider_you}}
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
        },

        data() {
            return {
                loading: false,
                wordCount:0,
                awardLists:[],
                countLetter:0,
                awVal:'',
                active_session: this.$page.props.active_session.session_id,
                form:{sch_type:'', division:'', sch_type:'', lga_of_sch:'', lga_of_employment:'', division:'', sch_name:''},
                lgas:{},
                states:{},
                courses:{},
                classes:{},
                lga_schools:{},
                originStateLga:{},
                position_held_with_date:[],
                sch_id: '',
                latitude:'',
                longitude:'',
                filters: {},
                session:{},
                editCondition:[]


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
            fetchOriginStateLgas(id){
                axios.post(this.route("awards.admin.best_admin.get_origin_state_lgas"),{state_of_origin:id})
                .then(res => {
                    this.originStateLga = res.data.data;
                })
            },
            getUserData(filters = null, url = false){
                let uri = url ? url : this.route("awards.admin.best_school.get_user_data");
                axios
                .post(uri, { filters:filters, awardTypeId:3})
                .then(res => {
                    this.editCondition =res.data.data
                    if (this.editCondition) {
                        this.form = res.data.data;
                    }else{
                        this.form = {}
                    }
                    this.setEnable(Object.keys(this.form).length > 0 ? true : false)
                })
                .catch(err => {
                    toastr.error("Unable to fetch filled form");
                })
            },
            submitSectionA(){
                this.form.sch_id = this.sch_id;
                this.form.latitude = this.latitude;
                this.form.longitude = this.longitude;
                this.form.award_recognition =this.awardLists
                if (Object.keys(this.form).length <= 21) {
                    toastr.error('Please Fill the form completely');
                }else{
                    axios.post(this.route('awards.admin.best_school.submit_section_a'), this.form)
                    .then(res => {
                            toastr.success('Submited Successfully, Please proceed to Section B');
                    }).catch( err => {
                        toastr.error('Unable to  Submit');
                    })
                }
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
            }
        },
        mounted(){
            this.fetchMoestLgas(),
            this.getUserData(),
            this.getAllSession(),
            this.sch_id = this.$page.props.auth.school.id
            this.latitude = this.$page.props.auth.school.latitude
            this.longitude = this.$page.props.auth.school.longitude
            this.filters.ses_id = this.$page.props.active_session.session_id;
           
        }


    }
</script>

<style scoped>

</style>
