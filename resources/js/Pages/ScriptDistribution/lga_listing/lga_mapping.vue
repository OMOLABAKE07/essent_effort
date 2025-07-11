<template>
    <!-- <div v-if="userHasPermission('setup.allocation.subject_teacher.create')"> -->
        <b-row>
            <b-col lg="12">
                <!-- <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                    No active session-term set yet. Please, go back to the appropriate menu and set an active session-term for your school.
                </div> -->
                <div class="main-card mb-3 mt-3 card" >
                    <VueElementLoading :active="lgaMappingLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal" v-if="session.length">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Local Government Mapping for {{session.find(el=>el.id==filters.ses_id).session_name}}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session</span>
                                    </div>
                                    <select @change="fechLgs(filters)" class="form-control custom-select" v-model="filters.ses_id">
                                        <option value="">-- Select Session -- </option>
                                        <option v-for="ses_term in session" :key="ses_term.id"
                                            :value="ses_term.id">{{ses_term.session_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div><br>
                        <!-- <div v-if="(filter.prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Select from the list of Local Governments below and allocate LGAs of your choice

                        </div> -->
                        <div v-if="local_governments" class="mb-3 card card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <th>#</th>
                                        <th>Local Governtment Name</th>
                                        <th>Map Local Governtment</th>
                                        <th></th>
                                    </thead>
                                    <tbody v-for="(lga, index) in builtData" :key="index">
                                        <td>{{ index +1 }}</td>
                                        <td>{{lga.state_lga.lganame}}</td>
                                        <td>
                                            <select v-if="builtData.length" class="form-control custom-select" v-model="lga.mapped_lga_id" :disabled="enability == 'no'">
                                                <option :value="null">--Choose LGA--</option>
                                                <option v-for="new_lg in substract_lga(lga.state_lga.lganame)" :key="new_lg.id" :value="new_lg.id">
                                                    {{ new_lg.lganame}}
                                                </option>
                                            </select>
                                        </td>
                                        <!-- <td class="text-center" v-if="map_lga.user_id != null">
                                            <button class="btn btn-dark" @click="removeAllocation(map_lga)">Remove Allocation</button>
                                        </td> -->
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col lg="12">
                                    <button type="button" tabindex="0" class="btn btn-primary btn-sm float-right" @click="submitLgaMapping(filters)">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                        </div>
                    </div>
                    <!-- <div class="d-block text-right card-footer">
                        <pagination :links="local_governments.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div> -->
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
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {
        this.reloadData();
  },
  data() {
    return {
        classDescId : '',
        lgaMappingLoading : false,
        lgas : [],
        builtData:[],
        map_lga:{mapped_lga_id:''},
        local_governments: {},
        enability:'',
        filters:{},
        class_school:{},
        classSchId:null,
        ses_term_id: '',
        class_descriptions:'',
        session: '',
        subschid: this.$cookies.get("current_sub_school"),
    }
  },

  methods: {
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
     closeMe() {
      this.my_modal.hide("Create-Institution");
    },

    fechLgs(){
        this.lgaMappingLoading = true;
        axios.post(this.route('learners_enrollment.bece.script_distribution.admin.lga-mapping.get_lgas'), {filters:this.filters})
        .then(res => {
            this.builtData = res.data.data;
            // console.log(res.data.data);
            this.lgaMappingLoading = false;
        })
        .catch(err => {
            this.lgaMappingLoading = false;
        })
        .finally(() => {
            this.lgaMappingLoading = false;
        })
    },
    fechLgsForMapping(){
        // this.lgaMappingLoading = true;
        axios.get(this.route('learners_enrollment.bece.script_distribution.admin.lga-mapping.get_lgas_for_mapping'))
        .then(res => {
            this.lgas= res.data.data;
            // this.lgaMappingLoading = false;
        })
        .finally(() => {
            // this.lgaMappingLoading = false;
        })
    },
    substract_lga(lganame){
       let data = this.lgas.filter(el=>el.lganame != lganame)
       return data.length > 0 ? data:[];
    },
    submitLgaMapping(filters = null){
        axios.post(this.route("learners_enrollment.bece.script_distribution.admin.lga-mapping.submit_lga_mapping"), {filters:filters,mapped_lgas:this.builtData})
        .then(res => {
                toastr.success('Local Government Mapped Successfully');
        }).catch( err => {
            toastr.error('Unable to  Map Local Government');
        })
    }
  },
    mounted(){
        this.getAllSession();
        this.fechLgsForMapping();
        this.filters.ses_id = this.$page.props.active_session.session_id
        this.fechLgs();

    },
    watch: {
        'ses_term_id':function(){
            this.getSubjectTeacher(this.filter.prog_id);
        }
    }
};
</script>
