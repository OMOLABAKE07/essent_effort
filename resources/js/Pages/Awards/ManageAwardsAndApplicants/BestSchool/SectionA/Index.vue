<template>
    <div class="row" >
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <div class="mt-3 ml-2 mb-0 row" >
                    <div class="col-md-5 h4">
                        <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>
                        Personal Details & Eligibility Questionnaire
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Session</span>
                        </div>
                        <select
                            @change="getUserData(filters)"
                            class="form-control custom-select mr-3"
                            v-model="filters.ses_id"
                        >
                            <option value="">-- Select -- </option>
                            <option v-for="ses_term in session" :key="ses_term.id"
                                :value="ses_term.id">{{ses_term.session_name}}
                            </option>
                        </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="button" @click="print" class="btn btn-success float-right mr-3">Print</button>
                        <button v-if="active_session==filters.ses_id" @click="setEnable(false)" type="button" class="btn btn-info float-right mr-2">Edit</button>
                    </div>
                </div>
                <hr>
                <div class="card-body">
                    <div class="alert alert-danger" role="alert">
                        <h3>GENERAL INFORMATION</h3>
                        <ul>
                            <li>
                                Any intending Applicant that has once benefitted or
                                recieved any award in the State, National and International is not eligible to apply.
                            </li>

                            <li>
                                All information in this section must be completed.
                            </li>
                            <li>
                                All information supplied by you will be verified, thus any false claim automatically
                                will disqualify the Applicant.
                            </li>
                            <li>
                                This form should be submitted once, double submission will automatically disqualify the applicant
                            </li>

                        </ul>
                    </div>
                    <form action="" @submit.prevent="submitSectionA" >
                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Sch. Name</span>
                                    </div>
                                    <input required type="text" v-model="form.sch_name" class="form-control form-diasble" placeholder="Enter Your School Name" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Mobile No</span>
                                    </div>
                                    <input required type="number" v-model="form.phone_no" class="form-control form-diasble" placeholder="08011223344" aria-label="Username" aria-describedby="basic-addon1">
                                </div>

                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">LGA</label>
                                    </div>
                                    <select
                                        required
                                        class="form-control form-diasble custom-select"
                                        v-model="form.sch_lga_id"
                                        >
                                        <option  value="">--Choose LGA--</option>
                                        <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>

                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text" for="inputGroupSelect01">Division</label>
                                    </div>
                                    <select required class="custom-select form-diasble" id="inputGroupSelect01" v-model="form.state_division">
                                        <option selected >-Select Division-</option>
                                        <option value="Egba"> Egba </option>
                                        <option value="Ijebu"> Ijebu </option>
                                        <option value="Remo" > Remo </option>
                                        <option value="Yewa" > Yewa </option>
                                    </select>
                                </div>
                               <div class="input-group mb-4">
                                    <strong>
                                        In not more than 150 words describe your administrative philosophy
                                        <span class="badge badge-warning"> {{(wordCount ? wordCount : 0)+' word(s)'}} </span>
                                    </strong>
                                    <textarea required @input="getWordCount" rows="4" v-model="form.sch_philosophy" class="form-control form-diasble" aria-label="With textarea" id="countValue"></textarea>
                                </div>
                                
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="input-group-text " for="inputGroupSelect01">Type</label>
                                    </div>
                                    <select required class="custom-select form-diasble" id="inputGroupSelect01" v-model="form.sch_type">
                                        <option selected >-Select School Type-</option>
                                        <option value="Single (Male)">Single (Male)</option>
                                        <option value="Single (Female)">Single (Female)</option>
                                        <option value="Mixed">Mixed</option>
                                    </select>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Email</span>
                                    </div>
                                    <input required type="email" v-model="form.email" class="form-control form-diasble" placeholder="apply@edumoest.com" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                
                                <!-- <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Student (Male)</span>
                                    </div>
                                    <input type="number" v-model="form.total_male_student" class="form-control form-diasble" placeholder="Enter total number of male students" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Student (Female)</span>
                                    </div>
                                    <input type="number" v-model="form.total_female_student" class="form-control form-diasble" placeholder="Enter total number of male students" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Teaching (Male)</span>
                                    </div>
                                    <input type="number" v-model="form.total_male_teaching" class="form-control form-diasble" placeholder="Enter total number of male teachers" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Teaching (Female)</span>
                                    </div>
                                    <input type="number" v-model="form.total_female_teaching" class="form-control form-diasble" placeholder="Enter total number of female teachers" aria-label="Username" aria-describedby="basic-addon1">
                                </div> -->



                                <!-- <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Non teaching (Male)</span>
                                    </div>
                                    <input type="number" v-model="form.total_male_non_teaching" class="form-control form-diasble" placeholder="Enter total number of male non teaching staff" aria-label="Username" aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Total Non teaching (Female)</span>
                                    </div>
                                    <input type="number" v-model="form.total_female_non_teaching" class="form-control form-diasble" placeholder="Enter total number of female non teaching staff" aria-label="Username" aria-describedby="basic-addon1">
                                </div> -->
                                <div class="input-group mb-3 mt-1">
                                    <strong>Decribe your contribution to community and learner's performance</strong>
                                    <textarea required v-model="form.contribution_to_community" class="form-control form-diasble" rows="3" aria-label="With textarea"></textarea>
                                </div>
                                <div class="input-group mb-3">
                                   <strong> <label >Number of teachers that were exposed to Continous Professional Development programme in last 2 years</label></strong>
                                    <input required type="number" v-model="form.exposed_teacher" class="form-control form-diasble" placeholder="Enter Numbers " aria-label="" aria-describedby="basic-addon1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">Year of Establishment</span>
                                    </div>
                                    <input required type="date" v-model="form.yoe" class="form-control form-diasble" placeholder=""  aria-describedby="basic-addon1">
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend ">
                                        <span class="input-group-text">School Address</span>
                                    </div>
                                    <textarea required v-model="form.sch_address" class="form-control form-diasble" aria-label="With textarea"></textarea>
                                </div>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="alert alert-success p-1 mt-1" role="alert">
                                          <strong>
                                                List all Awards/Recognitions you have recieved between 2017 till date <br>
                                          </strong>
                                                👇🏿 Please separate with a comma ( , ) if more than one
                                        </div>
                                    </div>
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon1">List</span>
                                    </div>
                                    <textarea  @input="getBadgeWords" @change="getBadgeWords" v-model="awVal"  type="text" class="form-control form-diasble" Placeholder="List if available"></textarea>
                                </div>
                                <div id="awardBadges">
                                    <div class="mt-3 alert alert-info" v-if="form.award_recognition!=null">
                                        <strong> Awards:</strong>
                                        &nbsp;
                                        <span v-for="(p,i) in form.award_recognition" :key="i">
                                            {{p}},
                                        </span>
                                    </div>
                                    <!-- <div v-for="(p,i) in awardLists" :key="i">
                                        <p class="badge badge-pill">{{ p.posittionHeld}}</p>,
                                    </div> -->
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <strong>
                                    <p> How has this philosophy influenced your leadership? (Give Specific examples)</p>
                                </strong>
                                <div class="form-group">
                                    <textarea required v-model="form.philosophy_influence" class="form-control form-diasble" rows="5" id="comment"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <strong>
                                    <p> Briefly explain why you should be considered as the Best Administrator: </p>
                                </strong>
                                <div class="form-group">
                                    <textarea required v-model="form.why_consider_you" class="form-control form-diasble" rows="5" id="comment"></textarea>
                                </div>
                            </div>
                        </div>
                        <div>
                            <button id="hideSubmit"  class="btn btn-outline-success float-right" type="submit" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <vue-easy-print style="display:none;"
            tableShow
            ref="easyPrint"
        >
            <print_application />
        </vue-easy-print>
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
    import print_application from './print_application';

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
            "print_application": print_application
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
            fetchMoestLgas(){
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
                    eventBus.$emit("userData", res.data.data)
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
                if (Object.keys(this.form).length <= 13) {
                    toastr.error('Please Fill the form completely');
                }else{
                    this.loading = true
                    axios.post(this.route('awards.admin.best_school.submit_section_a'), this.form)
                    .then(res => {
                            toastr.success('Submited Successfully, Please proceed to Section B');
                    }).catch( err => {
                        if(err.response.status ==519) {
                        return this.$swal("Error", "Failed to save data, Award not active for this session", "error");
                    }
                        toastr.error('Unable to  Submit');
                    })
                    .finally(() => this.loading = false)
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
            },
            print(){
                this.$refs.easyPrint.print()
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
