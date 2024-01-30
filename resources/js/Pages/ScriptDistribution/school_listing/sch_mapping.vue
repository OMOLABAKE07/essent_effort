<template>
    <!-- <div v-if="userHasPermission('setup.allocation.subject_teacher.create')"> -->
        <b-row>
            <b-col lg="12">
                <!-- <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                    No active session-term set yet. Please, go back to the appropriate menu and set an active session-term for your school.
                </div> -->
                <div class="main-card mb-3 mt-3 card" >
                    <VueElementLoading :active="schMappingLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Session</span>
                                        </div>
                                        <select @change="fetchMappedLgas(filters);fechSchForMapping()" class="form-control custom-select" v-model="filters.ses_id">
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
                                            <span class="input-group-text">Allocated LGA</span>
                                        </div>
                                        <select @change="insertZeoSchools(filters);" class="form-control custom-select" v-model="filters.local_govt_id">
                                            <option value="">-- Select Local Government -- </option>
                                            <option v-for="attached_lga in attached_lgas" :key="attached_lga.lga_id"
                                                :value="attached_lga.lga_id">{{attached_lga.lga_name}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div><br>
                        <!-- <div v-if="(filter.prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Select from the list of Local Governments below and allocate LGAs of your choice

                        </div> -->
                        <div v-if="local_governments" class="mb-3 card card-body">
                                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="sch_for_mapping.length">
                                    <thead>
                                        <th>#</th>
                                        <th>Allocated Local Governtment Schools</th>
                                        <!-- <th>{{lga_name }} Local Governtment Schools</th> -->
                                        <th>My Local Governtment Schools</th>
                                        <th></th>
                                    </thead>
                                    <!-- <tbody v-for="(sch, index) in sch_for_mapping" :key="index"> -->
                                    <tbody v-for="(new_lg, index) in sch_for_mapping" :key="index">
                                        <td>{{ index +1 }}</td>
                                        <td><strong>{{new_lg.allocated_schools && new_lg.allocated_schools.school_name}}</strong> <strong class="text-danger">({{new_lg.allocated_schools && new_lg.allocated_schools.school_code }})</strong><br>
                                            <strong>School Category:</strong><span class="text-success" style="text-transform: capitalize;"> {{new_lg.allocated_schools && new_lg.allocated_schools.school_category}} </span>
                                        </td>
                                        <td>
                                            <select class="form-control custom-select" v-model="prefillData[index].mapped_sch_id">
                                                <option value="">--Choose School--</option>
                                                <option v-for="(sch, index) in builtData" :key="index" :value="sch.id">
                                                    {{sch.school_name}}  <strong> ({{ sch.school_code }})</strong>
                                                </option>
                                            </select>
                                        </td>
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col  v-if="!userHasPermission('setup.allocation.subject_teacher.create')" lg="12">
                                    <button @click="submitSchMapping(filters)" type="button" tabindex="0" class="btn btn-primary btn-sm float-right">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                        </div>
                    </div>
                </div>

            </b-col>
        </b-row>
    <!-- </div> -->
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
  components: {
    VueElementLoading,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),

  data() {
    return {
        schMappingLoading : false,
        sch_for_mapping : {},
        builtData:{},
        local_governments: {},
        attached_lgas:{local_govt:''},
        filters:{local_govt_id:''},
        ses_term_id: '',
        session: {},
        sesTermAll:'',
        map_lga:{},
        auth_zeo_schs:'',
        st_active: Number,
        lga_name:'',
        prefillData:[]
    }
  },

  methods: {
    getNextPage(k) {
      this.getLoggedInZeoSchools(this.filter, k);
      this.currentPg = k
    },
    fetchMappedLgas(filters){
        let url = this.route('learners_enrollment.bece.script_distribution.admin.sch-mapping.get_mapped_lgas');
        axios.post(url, {filters:filters})
        .then(res => {
            this.attached_lgas = res.data.data;
        }).catch(err=>{
            // this.schMappingLoading = false;
        })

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
    //School selected should be Junior  Secondary Schools or Combined Public Schools
    insertZeoSchools(filters){
        this.schMappingLoading = true;
        axios.post(this.route('learners_enrollment.bece.script_distribution.admin.sch-mapping.insert_schs'), {filters:filters})
        .then(res => {
            this.getLoggedInZeoSchools()
            this.fechSchForMapping();

            this.schMappingLoading = false;

        }).catch(err => {
            this.schMappingLoading = false;
        })
        .finally(() => {
            this.schMappingLoading = false;
        })
    },
    getLoggedInZeoSchools(url = false){
        this.schMappingLoading = true;
        let uri = url ? url : this.route('learners_enrollment.bece.script_distribution.admin.sch-mapping.get_auth_zeo_schs');
        axios
        .post(uri, {filters:this.filters})
        .then(res => {
            this.builtData = res.data.data;
            this.schMappingLoading = false;
        }).catch(err => {
            this.schMappingLoading = false;
        })
        .finally(() => {
            this.schMappingLoading = false;
        })
    },

    fechSchForMapping(){
        this.schMappingLoading = true;
        this.prefillData=[]
        axios.post(this.route('learners_enrollment.bece.script_distribution.admin.sch-mapping.get_schs'), {filters:this.filters})
        .then(res => {
            this.sch_for_mapping = res.data.data;
            this.sch_for_mapping.forEach(item => {
                let obj={}
                if(item.zeo_schools != null) {
                    obj.mapped_sch_id=item.zeo_schools.id
                } else {
                    obj.mapped_sch_id=''

                }
                obj.id=item.mapped_sch_id
                this.prefillData.push(obj)
            })
            this.schMappingLoading = false;
            this.getLoggedInZeoSchools()
        }).catch(err => {
            this.schMappingLoading = false;
        })
        .finally(() => {
            this.schMappingLoading = false;
        })
    },
    submitSchMapping(filters = null){
        this.schMappingLoading = true;

        axios.post(this.route("learners_enrollment.bece.script_distribution.admin.sch-mapping.submit_sch_mapping"), {filters:filters,mapped_schs:this.prefillData})
        .then(res => {
        toastr.success('School Government Mapped Successfully');
        this.schMappingLoading = false;

        }).catch( err => {
            this.schMappingLoading = false;
            toastr.error('Unable to  Map Schools Government');
        })
    },
  },
    mounted(){
        this.getAllSession();
        this.filters.ses_id = this.$page.props.active_session.session_id
        this.lga_name=this.$page.props.auth.user.ministry_staff.lga.lganame
        this.fetchMappedLgas(this.filters);
    },
    watch: {

    }
};
</script>
