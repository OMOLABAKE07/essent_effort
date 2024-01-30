<template>
  <div>
    
    <div class="card-body">
        <div class="row mb-3">
        <div class="col-md-3">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Session</span>
            </div>
            <select @change="getPaginatedStudents(filters)" class="form-control custom-select" v-model="filters.ses_id">
                <option value="">-- Select -- </option>
                <option v-for="ses_term in session" :key="ses_term.id"
                    :value="ses_term.id">{{ses_term.session_name}}
                </option>
            </select>
            </div>
        </div>
        <!-- <div class="col-md-3 mb-2" >
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">School LGA</span>
                </div>
                <select
                class="form-control custom-select"
                v-model="filters.lga"
                @change="getPaginatedStudents(filters);"
                >
                <option value="">--Choose LGA--</option>
                <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                </select>
            </div>
        </div> -->
        <!-- <div class="col-md-3 mb-2">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">School category</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.school_category"
                @change="getPaginatedStudents(filters);"
            >
                <option value="">--Choose--</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
            </select>
            </div>
        </div> -->
        <div class="col-md-3 mb-2 ">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Search</span>
            </div>
            <input type="text" v-model="filters.search"  class="form-control">
            </div>
        </div>
        <div class="col-md-3 mb-2 ">
        <button @click="getPaginatedStudents(filters);" type="button" class="btn btn-success">Search</button>
        </div>



        </div>
        <div class="">
            <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
            />
            <!-- v-if="all_students.data.length" -->
        <div class="table-responsive-sm" v-if="all_students.data.length" >
           
            <table class="table table-bordered table-sm table-striped table-hover">
                <thead class="text-center">
                    <tr>
                    <th width="2%">#</th>
                    <th width="38%">Student Information</th>
                    <th style="width:100px iport !important;"> Session</th>
                    <th width="38%">Placement Info</th>
                    <th width="5%">Action</th>
                    </tr>
                </thead>
                <tbody  >
                    <tr v-for="(stu, index) in all_students.data" :key="index" >
                        <td style="vertical-align: middle !important;">{{ index + 1 }}</td>
                        <td style="vertical-align: middle !important;">
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img
                                        width="42"
                                        height="50"
                                        :src="stu.image"
                                        alt=""
                                        class="rounded"
                                    />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">
                                        {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                                    </div>
                                    <div class="widget-subheading">
                                        {{ stu.sex }} {{ stu.dob }} <br>
                                        {{stu.applicant_number}}
                                    </div>
                                    </div>
                                    <div class="widget-content-right" v-if="stu.user_id">
                                        <div class="badge badge-danger">{{ stu.user_id }}</div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center" style="vertical-align: middle !important;">
                            
                            <div v-if="stu.admitted_school_id !=null">
                                <strong>
                                    <p>{{sessioname.session_name}}</p>
                                </strong>
                                <div>
                                    <i class="fa fa-arrow-right fa-2x text-primary" aria-hidden="true"></i>
                                </div>
                                <p class="badge badge-primary">Placed</p>
                            </div>
                            <div v-else>
                                <strong>
                                    <p>{{sessioname.session_name}}</p>
                                </strong>
                                <div>
                                    <i class="fa fa-arrow-right fa-2x text-danger" aria-hidden="true"></i>
                                </div>
                                <p class="badge badge-danger">Not Placed</p>
                            </div>
                        </td>
                        <td style="vertical-align: middle !important;">
                            <div class="widget-content p-0" >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                    <img
                                        width="42"
                                        height="50"
                                        :src="stu.school_logo"
                                        alt=""
                                        class="rounded"
                                    />
                                    </div>
                                    <div class="widget-content-left">
                                    <div class="widget-heading">{{ stu.school_name }}</div>
                                    <div class="widget-subheading">
                                        {{ stu.lganame + " LGA" }}
                                    </div>
                                    <div class="widget-subheading">
                                        {{ stu.type }}
                                    </div>
                                    </div>
                                    <div class="widget-content-right">
                                    <div class="badge badge-danger">
                                        {{stu.school_code }}
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="alert alert-danger" v-else>
                                <p>No placement found</p>
                            </div> -->
                        </td>
                        <td style="vertical-align: middle !important;">
                            <div class="btn-actions-pane-right actions-icon-btn">
                                <b-dropdown
                                    toggle-class="btn-icon btn-icon-only"
                                    variant="link"
                                    right
                                >
                                    <span slot="button-content">
                                    <font-awesome-icon icon="th" />
                                    </span>
                                    <div >
                                        <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="
                                                $bvModal.show('set-placemet');
                                                current=stu
                                            "
                                        >
                                            <i class="dropdown-icon lnr-inbox"></i>
                                            <span>Set student placement</span>
                                        </button>
                                    </div>
                                    <!-- <div v-else>
                                    <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        @click="
                                        $bvModal.show('remove-placement');
                                        current=stu
                                        "
                                    >
                                        <i class="dropdown-icon lnr-inbox"></i>
                                        <span>Remove student placement</span>
                                    </button>
                                    </div> -->
                                    
                                </b-dropdown>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <!-- <vue-easy-print
                tableShow
                ref="easyPrint"
                style="display:none;"
            >
                <h4 class="text-uppercase text-center">{{$page.props.auth.school.school_name}} Placement List</h4>
                <table class="table table-bordered table-sm table-striped table-hover">
                    <thead>
                        <tr>
                        <th width="2%">#</th>
                        <th width="38%">Student Information</th>
                        <th width="28%">Placement Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(stu, index) in all_students.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">
                                            {{ stu.user.lname + " " + stu.user.fname + " " + stu.user.mname }} ({{stu.user.userid }})
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            
                            <div class="widget-content p-0" v-if="stu.user.student_placement !=null">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                <img
                                    width="42"
                                    height="50"
                                    :src="stu.user.student_placement.secondary_school.school_logo"
                                    alt=""
                                    class="rounded"
                                />
                                </div>
                                <div class="widget-content-left">
                                <div class="widget-heading">{{ stu.user.student_placement.secondary_school.school_name }}</div>
                                <div class="widget-subheading">
                                    {{ stu.user.student_placement.secondary_school.lga.lganame + " LGA" }}
                                </div>
                              
                                </div>
                               
                            </div>
                            </div>
                            <div class="" v-else>
                            <p>No placement found</p>
                            </div>
                        </td>
                        </tr>
                    </tbody>
                </table>
            </vue-easy-print> -->
        </div>
        <div class="alert alert-info shadow-sm" v-else>
            <h4>No records found</h4>
        </div>
        </div>
    </div>
    <div class="card-footer">
        <pagination :links="all_students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
    </div>
    <!-- Modals -->
    <b-modal size="xl" id="set-placemet" title="Placement" hide-footer>
        <Create :my_modal="$bvModal" @created="getPaginatedStudents(filters,currentLink)" :current="current" :lgas="lgas" :session_id="filters.ses_id" />
    </b-modal>
     <!-- Modals -->
    <b-modal size="xl" id="remove-placement" title="Placement" hide-footer>
        <Remove :my_modal="$bvModal" @created="getPaginatedStudents(filters,currentLink)" :current="current" :lgas="lgas" />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import Pagination from "@/Layout/Components/Pagination";
import Create from './Partials/Create';
import Remove from './Partials/Remove';
import vueEasyPrint from "vue-easy-print";
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

export default {
    props:['admission_session_record'],
    components: {
        Pagination,
        'font-awesome-icon': FontAwesomeIcon,vueEasyPrint,
        VueElementLoading,Create,Remove, 
    },
    data() {
        return {
        all_students: {data:[]},
        current: {},
        filters: {},
        lgas: {},
        analyticsLoading: false,
        loading: false,
        session_term:[],
        currentLink:'',
        lgas:[],
        currentLink:'',
        analytics : "",
        sessioname:'',
        session:{},
        placement_status:false
        }
    },
    methods:{
        getPaginatedStudents(filters = null, url = false) {
            this.loading = true 
            let uri = url?  url : this.route('admission.admin.bece.placement.all_students_paginated')
            axios
            .post(uri, { filters: this.filters, placed: true })
            .then((res) => {
                this.loading = false
                this.all_students = res.data
                this.analytics = false;
                eventBus.$emit("placement_analytics_data", false);
                window.stop()
            })
            .catch((err) => {
                this.loading = false;
                if(err.response.status == 405) {
                    this.all_students.data = [];                    // return this.$swal("NO RECORD FOUND!!!");
                }
                // return this.$swal("Error", "Something went wrong", "info");


            })
            .finally(() => {
                this.loading = false
            })
        },
        getAllSession(){
            this.loading = true;
            axios
            .get(this.route('api.sessions'))
            .then((res) => {
                this.session = res.data;
                this.getSessionName()
            })
            .catch((err) => {
            this.$swal("Error", "Unable to Fetch Session", "error");
            })
            .finally(() => {
            this.loading = false;
            });
        },
       
        getSessionName(){
            this.sessioname = this.session.find((el) => {
                if(el.id == this.filters.ses_id){
                    return true;
                }
            })
        },
        // method to get the next page of items
        getNextPage(k) {
            this.currentLink =k;
            this.getPaginatedStudents(this.filters, k)
        },
    },
    created(){
        let $this = this
        eventBus.$on('printStdInfo', ()=>{
             $this.$refs.easyPrint.print();
        })
    },
    mounted(){
        this.getAllSession()
        this.filters.ses_id = this.$page.props.active_session.session.id   
        this.getPaginatedStudents(this.filters) 
    }
}
</script>

<style>

</style>