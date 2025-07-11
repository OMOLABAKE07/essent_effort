<template>
    <b-row>
        <b-col lg="12">
            <div class="main-card mb-3 mt-3 card" >
                <VueElementLoading :active="spaMappingLoading" spinner="line-scale" color="var(--primary)" />
                <div class="card-header">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal" v-if="session.length">
                        <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    </div>
                </div>
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session</span>
                                    </div>
                                    <select @change="getMappedSchs(filters)" class="form-control custom-select" v-model="filters.ses_id">
                                        <option value="">-- Select Session -- </option>
                                        <option v-for="ses_term in session" :key="ses_term.id"
                                            :value="ses_term.id">{{ses_term.session_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Allocated Schools</span>
                                    </div>
                                    <select @change="insertSpaSubjects(filters)" class="form-control custom-select" v-model="filters.sch_id">
                                        <option value="">-- Select Schools -- </option>
                                        <option v-for="attached_sch in attached_schools" :key="attached_sch.lga_id"
                                            :value="attached_sch.school_id">{{attached_sch.sch_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div><br>

                    <div  class="mb-3 card card-body">
                            <table class="table table-hover">
                                <thead>
                                    <th>#</th>
                                    <th>Subject</th>
                                    <th>Map Teachers to Subjects</th>
                                    <th></th>
                                </thead>
                                <tbody v-for="(sub, index) in builtData.data" :key="index">
                                    <td>{{ index +1 }}</td>
                                    <td>{{sub.spa_subjects.subject_name}}</td>
                                    <td>
                                        <select class="form-control custom-select" v-model="sub.mapped_teacher_id">
                                            <option :value="null">--Choose Teacher--</option>
                                            <option v-for="(teacher, index) in teachers_for_mapping" :key="index" :value="teacher.id">
                                                {{ teacher.fname+' '+teacher.mname+' '+teacher.lname}}
                                            </option>
                                        </select>
                                    </td>
                                </tbody>
                            </table>
                            <b-row>
                                <b-col  v-if="!userHasPermission('setup.allocation.subject_teacher.create')" lg="12">
                                    <button @click="submitSpaMapping(filters)" type="button" tabindex="0" class="btn btn-primary btn-sm float-right">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                    </div>
                </div>
                <div class="text-right card-footer">
                    <pagination :links="builtData.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
            </div>
        </b-col>
    </b-row>
</template>

<script>

import toastr from "toastr";
import Main from '@/Layout/Wrappers/baseLayout'
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";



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
  props: {
    // my_modal: Object,
  },
  components: {
    VueElementLoading,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {
        this.reloadData();
  },
  data() {
    return {
        spaMappingLoading : false,
        lgas : {},
        subjects_for_mapping:{},
        teachers_for_mapping : {},
        builtData:[],
        local_governments: {},
        attached_schools:{},
        filters:{local_govt_id:'', sch_id:''},
        ses_term_id: '',
        session: '',
        sesTermAll:'',
        map_lga:{},
        auth_zeo_schs:'',
        st_active: Number,
        subschid: this.$cookies.get("current_sub_school"),
    }
  },

  methods: {
    insertSpaSubjects(filters){
        this.spaMappingLoading = true;
        axios.post(this.route('learners_enrollment.bece.script_distribution.admin.spa-mapping.insert_subjects'), {filters:filters})
        .then(res => {
            this.subjects_for_mapping = res.data.data;
            this.getSpaSubjects(this.filters);
            this.spaMappingLoading = false;

        }).catch(err => {
            this.spaMappingLoading = false;
        })
        .finally(() => {
            this.spaMappingLoading = false;
        })
    },
    getNextPage(k) {
      this.getSpaSubjects(this.filter, k);
      this.currentPg = k
    },
    // getname(sub){
    //     let v= this.teachers_for_mapping.find(el => el.id == sub.mapped_teacher)
    //     return v.fname+" "+v.mname+" "+v.lname;
    // },
    getMappedSchs(filters){
        let url = this.route('learners_enrollment.bece.script_distribution.admin.spa-mapping.get_mapped_schs', {filters:filters});
        axios.post(url)
        .then(res => {
            this.attached_schools = res.data.data;
            // console.log(this.attached_schools);
        }).catch(err=>{
            // this.spaMappingLoading = false;
        })
    },
    // getMappedSchs(filters){
    //     let url = this.route('learners_enrollment.bece.script_distribution.admin.spa-mapping.get_mapped_schs', {filters:filters});
    //     axios.post(url)
    //     .then(res => {
    //         this.attached_schools = res.data.data;
    //     }).catch(err=>{
    //         // this.spaMappingLoading = false;
    //     })
    // },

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
    // Geting data for table
    getSpaSubjects(url = false){
        this.spaMappingLoading = true;
        // let uri = url ? url : this.route('learners_enrollment.bece.script_distribution.admin.spa-mapping.get_auth_spa_sub');
        // axios
        // .post(uri, {filters:this.filters})
        axios.post(this.route('learners_enrollment.bece.script_distribution.admin.spa-mapping.get_auth_spa_sub'), {filters:this.filters})
        .then(res => {
            this.builtData = res.data.data;
            // console.log(this.builtData);
            this.spaMappingLoading = false;
            this.fetchTeacherForMapping(this.filters);
        }).catch(err => {
            this.spaMappingLoading = false;
        })
        .finally(() => {
            this.spaMappingLoading = false;
        })
    },
    //Getting teachers for table
    fetchTeacherForMapping(filters){
        this.spaMappingLoading = true;
        axios.post(this.route('learners_enrollment.bece.script_distribution.admin.spa-mapping.get_teachers'), {filters:filters})
        .then(res => {
            this.teachers_for_mapping = res.data.data;
            // console.log(this.teachers_for_mapping);
            this.spaMappingLoading = false;

        }).catch(err => {
            this.spaMappingLoading = false;
        })
        .finally(() => {
            this.spaMappingLoading = false;
        })
    },
    submitSpaMapping(filters = null){
        // console.log(this.builtData);
        axios.post(this.route("learners_enrollment.bece.script_distribution.admin.spa-mapping.submit_spa_mapping"), {filters:filters,mapped_teachers:this.builtData})
        .then(res => {
                toastr.success('Teacher Mapped to Subject Successfully');
        }).catch( err => {
            toastr.error('Unable to  Teacher Mapped to Subject');
        })
    }
  },
    mounted(){
        this.getAllSession();
        this.filters.ses_id = this.$page.props.active_session.session_id,
        this.getMappedSchs(this.filters)
        // this.fetchTeacherForMapping(this.filters)
        // this.getMappedSchs(this.filters);
        // this.getSpaSubjects(this.filters);
    },
    watch: {

    }
};
</script>
