<template>
    <!-- <div v-if="userHasPermission('setup.allocation.subject_teacher.create')"> -->
        <b-row>
            <b-col lg="12">
                <div v-if="session_term == ''" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-danger">
                    No active session-term set yet. Please, go back to the appropriate menu and set an active session-term for your school.
                </div>
                <div class="main-card mb-3 mt-3 card" v-else>
                    <VueElementLoading :active="subAllocationLoading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Subject Teacher Allocation for {{session_term}}
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session-Term</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.ses_term_id" @change="getAllStaffs(); checkAllocationEnable(filter.ses_term_id);getSubjectTeacher(filter.classSchId);">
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
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                        <span class="input-group-text" v-else>Available Classes</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filter.classSchId"
                                        @change="getSubjectTeacher(filter.classSchId);setClassName(classSchId)">
                                        <option value="">-- Select Class --</option>
                                        <option v-for="cl_sch in class_school" :key="cl_sch.id" :value="cl_sch.id">{{cl_sch.name}}{{cl_sch.armname}}</option>
                                    </select>
                                </div>
                            </div>
                        </div><br>
                        <div v-if="(prog_id !== '')&&(classDescId !== '')" role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
                            Select from the list of subjects below and allocate teacher to the subject

                        </div>
                        <div v-if="subject_teachers" class="mb-3 card card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <th>#</th>
                                        <th>Subject Name</th>
                                        <th>Teachers Name</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody v-for="(subject, index) in subject_teachers" :key="index">
                                        <td>{{ index +1 }}</td>
                                        <td>{{ subject.subject_name}}</td>
                                        <td>
                                            <select class="form-control custom-select"  v-model="subject.user_id" :disabled="enability=='no'">
                                                <option value="">--Choose Teacher--</option>
                                                <option v-for="(staff) in staffs" :key="staff.user_id" :value="staff.user_id">
                                                     {{ staff.lname + ' - '+staff.fname  + ' - ' +staff.mname  +'-' + '(' + staff.userid + ')'}}
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-center" v-if="subject.user_id != null">
                                            <button class="btn btn-dark" @click="removeAllocation(subject)" :disabled="enability == 'no'">Remove Allocation</button>
                                        </td>
                                    </tbody>
                                </table>
                            <b-row>
                                <b-col  v-if="!userHasPermission('setup.allocation.subject_teacher.create')" lg="12">
                                    <button type="button" tabindex="0" :disabled="enability=='no'" class="btn btn-primary btn-sm float-right" @click="saveSelections">
                                        <span> Save All</span>
                                    </button>
                                </b-col>
                            </b-row>
                        </div>
                    </div>
                    <!-- <div class="d-block text-right card-footer">
                        <pagination :links="subject_teachers.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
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
        subAllocationLoading : false,
        staffs : {},
        subject_teachers: {},
        filter:{},
        class_school:{},
        classSchId:null,
        programmes: {},
        subj_teachers: {},
        filter: {},
        enability: false,
        subject: {},
        prog_id: '',
        ses_term_id: '',
        class_descriptions:'',
        classDescId: '',
        className: '',
        getClassesLoading: false,
        session_term: '',
        sesTermAll:'',
        st_active: Number,
        form: {
             teacher: []
        },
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
          this.enability = res.data.data.enable_allocation

        }).catch((err) => {
          this.$this.$swal("Error", "Unable to fetch active session-term", "error");
        })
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
    getSubjectTeacher(filters = null, url = false) {
        if (this.filter.classSchId){
            this.subAllocationLoading = true;
            axios({
                method: 'post',
                data : this.filter,
                url: this.route("core.structure.registration.subject_teacher.get_subject_teacher", { class_school : this.filter.classSchId, school_id : this.$page.props.auth.school.id}),
            })
                .then((res) => {
                    this.subject_teachers = res.data;
                })
                .catch((err) => {
                this.$swal("Error", 'error', "error");
                })
                .finally(() => {
                this.subAllocationLoading = false;
                });
        }
    },
    getClassDesc(id){
        this.getClassesLoading = true;
          let url = this.route('api.school_classes', { programme_id : id });
          axios.get(url)
          .then(res => {
              this.class_school = res.data.data;
              this.getClassesLoading = false;
          }).catch(err=>{
              this.getClassesLoading = false;
          })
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
    setClassName(id){
        // this.class_descriptions.forEach(classDesc =>{
        //     if(id == ''){
        //         this.className = ''
        //     }
        //     if(classDesc.id == id){
        //         this.className = classDesc.className;
        //     }
        // });
    },
    saveSelections(){
        // this.subAllocationLoading = true;
        axios({
              method: 'post',
              url: this.route("core.structure.registration.subject_teacher.save_subject_teacher"),
              data: {
                  filter: this.filter,
                  data:this.subject_teachers
                }
            })
            .then(({ data }) => {
                this.subAllocationLoading = false;
                toastr["success"]("success", "Success");
                this.getSubjectTeacher();
            })
            .catch((err) => {
                this.$swal("Error", "error", "error");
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
    checkAllocationEnable(id){
        var allocationEnable = this.sesTermAll.filter(ele=>{
            return ele.id == id
        })
        this.enability = allocationEnable[0].enable_allocation
    },
    removeAllocation(rec){
        this.subAllocationLoading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Allocated Teacher for " + rec.subject_name,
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
          axios.post(this.route("core.structure.registration.subject_teacher.remove_subject_teacher"), {
                class_school_id : this.filter.classSchId,
                programme_id : this.filter.prog_id,
                session_term_id : this.filter.ses_term_id,
                data : rec
              })
            .then(({ data }) => {
                this.subAllocationLoading = false;
                toastr["success"]("operation Successful", "success");
                this.getSubjectTeacher();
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
        this.getAllStaffs();
        this.getAllProgrammes();
        this.getActiveSessTerm();
        this.getAllTerm();
    },

     closeMe() {
    //   this.$page.errors = {};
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
