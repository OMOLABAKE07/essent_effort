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
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session</span>
                                    </div>
                                    <select @change="fetchAllocatedSchools(filters)" class="form-control custom-select" v-model="filters.ses_id">
                                        <option value="">-- Select Session -- </option>
                                        <option v-for="ses_term in session" :key="ses_term.id"
                                            :value="ses_term.id">{{ses_term.session_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Allocated School</span>
                                    </div>
                                    <select @change="fetchAllocatedSubjects(filters)" class="form-control custom-select" v-model="filters.Allocated_sch_id">
                                        <option value="">-- Select School -- </option>
                                        <option v-for="School in allocated_schools" :key="School.school_id"
                                            :value="School.school_id">{{School.sch_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Allocated Subjects</span>
                                    </div>
                                    <select @change="getRegisteredStudents(filters)" class="form-control custom-select" v-model="filters.Allocated_sub_id">
                                        <option value="">-- Select Subject -- </option>
                                        <option v-for="attached_subject in allocated_subjects" :key="attached_subject.subject_id"
                                            :value="attached_subject.subject_id">{{attached_subject.sub_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div v-if="studentData.data.length" class="col-md-3 mb-3">
                                <button class="btn btn-sm btn-success mr-2" @click="downloadExcel">Download Template</button>
                                <button class="btn btn-sm btn-primary" @click="$bvModal.show('upload-score')">Upload Scores</button>
                            </div>
                        </div><br>

                    <div  class="mb-3">
                        <table class="table table-hover">
                            <thead>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>BECE ID</th>
                                <th>Score</th>
                                <th>Action</th>
                                <th></th>
                            </thead>
                            <tbody v-for="(student, index) in studentData.data" :key="index">
                                <td>{{ index +1 }}</td>
                                <td>{{student.lname+' '+student.fname +' '+ student.mname }}</td>
                                <td>{{student.applicant_number}}</td>
                                <td>
                                    <p >{{student.Exam2!=null?student.Exam2:'-'}}</p>
                                </td>
                                <td>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                            <span slot="button-content">
                                                <font-awesome-icon icon="th" />
                                            </span>
                                            <div>
                                                <button
                                                v-if="student.Exam2==null"
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="$bvModal.show('add-score');current=student"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Add Score</span>
                                                </button>
                                            </div>
                                            <div>
                                                <button
                                                v-if="student.Exam2!=null"
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    @click="deleteScore(student.bece_id)"
                                                >
                                                    <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                    <span>Remove Score</span>
                                                </button>
                                            </div>
                                        </b-dropdown>
                                    </div>
                                </td>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <pagination :links="studentData.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
                <b-modal id="add-score" hide-footer title="Add Score" >
                    <add-score @scoreAdded="getRegisteredStudents" :current="current" :my_modal="$bvModal" :filters="filters" />
                </b-modal>

                <b-modal id="upload-score" hide-footer title="Upload Multiple Score">
                    <upload-score @resultUploaded="getRegisteredStudents" :current="current" :filters="filters" :my_modal="$bvModal" />
                </b-modal>
            </div>
        </b-col>
    </b-row>
</template>

<script>

import toastr from "toastr";
import Main from '@/Layout/Wrappers/baseLayout'
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import addScore from "./Partials/add-score";
import uploadScore from "./Partials/upload-score";
import Pagination from "@/Layout/Components/Pagination";
import { bus } from "@/app.js"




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
import { conditionalExpression } from "@babel/types";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: ['scoreAdded'],
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    Spinner,
    "add-score": addScore,
    "uploadScore": uploadScore,
  },
  layout: (h, page) => h(Main, [page]),
  mounted: function () {
        this.reloadData();
  },
  data() {
    return {
        spaMappingLoading : false,
        payload : [],
        current : [],
        teachers_for_mapping : {},
        studentData:{data: []},
        for_download:[],
        local_governments: {},
        allocated_schools:[],
        filters:{Allocated_sch_id:'', Allocated_sub_id:''},
        ses_term_id: '',
        allocated_subjects:[],
        session: '',
        sesTermAll:'',
        map_lga:{},
        student_id:'',
        auth_zeo_schs:'',
        st_active: Number,
        studentDetails:[],
        currentDetails:'',
        file:'',
        fileName:'',
        fileExt:'',
        fileType:'',
        currentPg:false,
        subschid: this.$cookies.get("current_sub_school"),
    }
  },
  created (){
      bus.$on('data', (data) => {
        this.studentData = data.id;
        this.getRegisteredStudents(this.filters);
      })
    },
  methods: {
    gettingActiveSubjectScore(data){
        return data.find(el=>el.subject_id == this.filters.Allocated_sub_id).result.Exam2??'-'
    },
    setCurrent(d) {
        this.currentDetails=d;
        // bus.$emit('data', d)

      },
    getNextPage(k) {
      this.getRegisteredStudents(this.filter, k);
      this.currentPg = k
    },
    fetchAllocatedSchools(filters){
        let url = this.route('learners_enrollment.bece.script_distribution.admin.teacher-mapping.get_allocated_schools', {filters:filters});
        axios.post(url)
        .then(res => {
            this.allocated_schools = res.data.data;
        }).catch(err=>{
            // this.spaMappingLoading = false;
        })
    },
    fetchAllocatedSubjects(filters){
        let url = this.route('learners_enrollment.bece.script_distribution.admin.teacher-mapping.get_allocated_subjects', {filters:filters});
        axios.post(url)
        .then(res => {
            this.allocated_subjects = res.data.data;
        }).catch(err=>{
            // this.spaMappingLoading = false;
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
    // Geting data for table
    getRegisteredStudents(filters = null, url = false){
        this.spaMappingLoading = true;
        let uri = url ? url : this.route("learners_enrollment.bece.script_distribution.admin.teacher-mapping.get_reg_sub_std");
        axios
        .post(uri, { filters: this.filters })
        .then(res => {
            this.studentData = res.data.data
            this.for_download = res.data.for_download
            this.spaMappingLoading=false
        }).catch((err) => {
          this.spaMappingLoading = false;
        })
        .finally(() => {
          this.spaMappingLoading = false;
        });
    },
    deleteScore(rec) {
      this.spaMappingLoading=true;
      this.$swal({
        icon: "warning",
        title: "Delete Score",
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
          axios.post(this.route("learners_enrollment.bece.script_distribution.admin.teacher-mapping.delete_score"), {id:rec, filters:this.filters})
            .then(({ data }) => {
                this.spaMappingLoading = false;
                document.querySelectorAll(`.icon_span`).forEach(item => {
                item.classList.add('display')
                this.getRegisteredStudents(this.filters);
              });
                toastr.success('Score has been deleted successfully');
                this.getRegisteredStudents(this.filters);

            })
            .catch((err) => {
                this.spaMappingLoading = false;
                if(err.response.status ==405) {
                  toastr.error('Score was not deleted');
                }
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.spaMappingLoading = false;
          }
      });
    },
    downloadExcel(){
      this.getRegisteredStudents(this.filters);
      axios({
        url: this.route('learners_enrollment.bece.script_distribution.admin.teacher-mapping.download.bece_sample'),
        method: 'post',
        data: {
            filters: this.filters,
            backend_data: this.for_download
        },
        responseType: 'blob',
      })
      .then(res => {
        var fileURL = window.URL.createObjectURL(new Blob([res.data]));
        var fileLink = document.createElement('a');

        fileLink.href = fileURL;
        fileLink.setAttribute('download', 'BECE Exam.xlsx');
        document.body.appendChild(fileLink);

        fileLink.click();
        this.getRegisteredStudents(this.filters)
        this.getRegisteredStudents(this.filters)
      })
    },

  },
    mounted(){
        this.getAllSession();
        this.filters.ses_id = this.$page.props.active_session.session_id
        this.fetchAllocatedSchools(this.filters);
    },
    watch: {

    }
};
</script>
