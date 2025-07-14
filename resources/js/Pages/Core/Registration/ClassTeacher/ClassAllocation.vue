<template>
    <!-- <div v-if="userHasPermission('setup.allocation.subject_teacher.create')"> -->
        <b-row>
            <b-col lg="12">
                <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                    No active session-term set yet. Please, go back to the appropriate menu and set an active session-term for your school.
                </div>
                <div class="main-card mb-3 mt-3 card" v-else>
                    <VueElementLoading :active="classAllocationLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Class Teacher Allocation for {{session_term}} 
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session-Term</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.ses_term_id"  @change="getAllStaffs(); checkAllocationEnable(filter.ses_term_id);getClassDesc(filter.prog_id);">
                                        <option value="">-- Select Term -- </option>
                                        <option v-for="ses_term in sesTermAll" :key="ses_term.id"
                                            :value="ses_term.id">{{ses_term.session_name + ' - ' + ses_term.term_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Programme</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.prog_id" @change="getClassDesc(filter.prog_id)">
                                        <option value="">-- Select Programme -- </option>
                                        <option v-for="program in programmes" :key="program.id" :value="program.id">
                                            {{program.name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div><br>
                        <div v-if="(filter.prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Select from the list of subjects below and allocate teacher to the subject
                             
                        </div>
                        <div v-if="class_teachers" class="mb-3 card card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <th>#</th>
                                        <th>Class Name</th>
                                        <th>Teachers Name</th>
                                        <th></th>
                                    </thead>
                                    <tbody v-for="(cl_sch, index) in class_school" :key="cl_sch.id">
                                        <td>{{ index +1 }}</td>
                                        <td>{{cl_sch.name}}{{cl_sch.armname}}</td>
                                        <td>
                                            <select class="form-control custom-select" v-model="cl_sch.user_id" :disabled="enability == 'no'"> 
                                                <option value="">--Choose Teacher--</option>
                                                <option v-for="staff in staffs" :key="staff.id" :value="staff.user_id">
                                                    {{ staff.lname + ' - '+staff.fname  + ' - ' +staff.mname  +'-' + '(' + staff.userid + ')'}}
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-center" v-if="cl_sch.user_id != null">
                                            <button class="btn btn-dark" @click="removeAllocation(cl_sch)" :disabled="enability == 'no'">Remove Allocation</button>
                                        </td>
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col  v-if="!userHasPermission('setup.allocation.subject_teacher.create')" lg="12">
                                    <button type="button" tabindex="0" class="btn btn-primary btn-sm float-right" @click="saveSelections">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                        </div>
                    </div>
                    <!-- <div class="d-block text-right card-footer">
                        <pagination :links="class_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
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
    my_modal: Object,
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
        classAllocationLoading : false, 
        staffs : {},
        class_teachers: {},
        enability:'',
        filter:{},
        class_school:{},
        classSchId:null,
        programmes: {},
        filter: {},
        prog_id: '',
        ses_term_id: '',
        class_descriptions:'',
        classDescId: '',
        className: '',
        getClassesLoading: false,
        session_term: '',
        sesTermAll:'',
        st_active: Number,
        subschid: this.$cookies.get("current_sub_school"),
    }
  },

  methods: {
    getActiveSessTerm(){
        let url = this.route('api.get_active_term');
        axios.get(url)
        .then(res => {
          this.st_active = res.data.data.id;
          this.session_term = res.data.data.session.session_name + ' - ' + res.data.data.term.term_name;
          this.filter.ses_term_id = res.data.data.id;
      
        }).catch((err) => {
          this.$this.$swal("Error", "Unable to fetch active session-term", "error");
        })
    },
    checkAllocationEnable(id){
        var allocationEnable = this.sesTermAll.filter(ele=>{
            return ele.id == id
        })   
        this.enability = allocationEnable[0].enable_allocation
    },
    getAllTerm(){
        this.loading = true;
        axios
        .get(this.route('api.get_session_term'))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
   
    getClassDesc(id){
        if(id){
            this.classAllocationLoading = true;
              let url = this.route('core.structure.registration.class_teacher.get_my_school_classes');
              axios.post(url, { programme_id : id, school_id : this.school_id, ses_term_id : this.filter.ses_term_id })
              .then(res => {
                  this.class_school = res.data.data;
                  this.classAllocationLoading = false;
              }).catch(err=>{
                  this.classAllocationLoading = false;
              })

        }
    },
  
    getAllStaffs(filters = null, url = false) {
      this.subAllocationLoading = true;
      let uri = url ? url : this.route("core.users.teachers.school_teacher", {school_id : this.$page.props.auth.school.id,  session_term_id : this.filter.ses_term_id});
      axios
        .get(uri, { filters: filters })
        .then((res) => {
          this.staffs = res.data.data;
           
        })
        .catch((err) => {
          this.$swal("Error", "error", "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },
   
    saveSelections(){
        this.subAllocationLoading = true;
        axios({
              method: 'post',
              url: this.route("core.structure.registration.class_teacher.save_class_teacher"),
              data: {
                  school_id: this.school_id,
                  filter : this.filter,
                  data:this.class_school
                }        
            })            
            .then(({ data }) => {
                this.subAllocationLoading = false; 
                toastr.success("success", "Success");
                
            })
            .catch((err) => {
                this.swal("Error", "error", "error");
                this.subAllocationLoading = false
            });
    },

    getAllProgrammes(){
        this.subAllocationLoading = true;
        axios
            .get(this.route("api.school_programme", {school_id : this.$page.props.auth.school.id}))
            .then((res) => {
                this.programmes = res.data.data;         
            })
            .catch((err) => {
                this.$swal("Error", "error", "error");
            })
            .finally(() => {
                this.subAllocationLoading = false;
            });
    },

    removeAllocation(rec){

        this.subAllocationLoading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Allocated Teacher for " + rec.name+rec.armname,
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios.post(this.route("core.structure.registration.class_teacher.remove_class_teacher"),  
                {session_term_id : this.filter.ses_term_id,
                data : rec
                }).then(({ data }) => {
                this.subAllocationLoading = false;
                toastr.success("operation Successful", "success"); 
               this.getClassDesc(this.filter.prog_id)
            })
            .catch((err) => {
                this.subAllocationLoading = false;
                this.$this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.subAllocationLoading = false;
          }
      });
    },

    reloadData(){
        this.school_id = this.$page.props.auth.school.id 
        this.getAllProgrammes();
        this.getActiveSessTerm();
        this.getAllTerm();
        this.getAllStaffs();
    },
   
     closeMe() {
      this.my_modal.hide("Create-Institution");
    }
  },
    watch: {
        'ses_term_id':function(){
            this.getSubjectTeacher(this.filter.prog_id);
        }
    }
};
</script>
