<template>
    <div :key="componentKey">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-sm-12 mt-2">
          <!-- <stats :statistics="stats" :key="componentKey"/> -->
        </div>
        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-header-tab card-header">
            <div v-if="classes.length < 3" class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                 Broadsheet
            </div>

            <div v-else class="card-header-title font-size-lg text-capitalize font-weight-normal">
              <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
              Result Broadsheet
            </div>

            <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="filters.classId != '' && filters.programme_id != '' && filters.session_term_id != ''">
                <button class="btn btn-primary" @click="downloadBroadsheet"><span class="fa fa-print mr-2"></span> Export Broadsheet</button>
                <button v-if="$page.props.auth.roles.includes('school_admin') && teacher_submit == 'yes' && spa_publish == false" class="btn btn-info" @click="generateClassPosition"><span class="fa fa-cog mr-2"></span> SPA Approval</button>
                <button v-if="$page.props.is_current_school_head && hos_approval=='no'" class="btn btn-alternate" @click="hosPublish"><span class="fa fa-check mr-2"></span> Publish Result</button>
                <button v-if="$page.props.is_current_school_head && hos_approval=='yes'" class="btn btn-danger" @click="removehosApproval"><span class="fa fa-link mr-2"></span> Withdraw Publish</button>
                <button v-if="$page.props.auth.roles.includes('school_admin') && teacher_submit == 'yes' && spa_publish == true && has_permission('core.structure.school.result.unpublish')" class="btn btn-danger" @click="removeSpaApproval"><span class="fa fa-link mr-2"></span> SPA Dissapproval</button>
            </div>
          </div>

          <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-12 mb-3" v-if="filters.classId != '' && filters.programme_id != '' && filters.session_term_id != ''
                    && $page.props.is_current_school_head && spa_publish == false">
                    <div class="alert alert-warning" style="font-size: 16px; font-weight: 600">
                        <i class="fa fa-info-circle mr-2"></i>
                        Broadsheet not published by SPA yet and cannot be approved by School Head!
                    </div>
                </div>
                <div class="col-md-12 mb-3" v-if="filters.classId != '' && filters.programme_id != '' && filters.session_term_id != ''
                    && $page.props.auth.roles.includes('school_admin') && teacher_submit == 'no'">
                    <div class="alert alert-warning" style="font-size: 16px; font-weight: 600">
                        <i class="fa fa-info-circle mr-2"></i>
                        The following subjects have scores not submitted by Subject Teachers of selected class
                        <ul>
                            <li v-for="(subj, i) in unsubmittedSubjects" :key="i">{{subj}}</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">LGA</span>
                        </div>
                        <select
                        class="form-control custom-select"
                        v-model="filters.lga"
                        @change="
                            getSchools
                        "
                        >
                        <option value="">-- choose one --</option>
                        <option
                            v-for="(lg, index) in localGovt"
                            :key="index"
                            :value="lg.id"
                        >
                            {{ lg.lganame }}
                        </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Category</span>
                        </div>
                        <select
                        class="form-control custom-select"
                        v-model="filters.school_category"
                        @change="
                            getSchools
                        "
                        >
                        <option value="">-- choose one --</option>
                        <option value="public">Public</option>
                        <option value="private">Private</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">School Type</span>
                        </div>
                        <select
                        class="form-control custom-select"
                        v-model="filters.school_type"
                        @change="
                            getSchools
                        "
                        >
                        <option value="">-- choose type --</option>
                        <option
                            v-for="(typ, index) in school_type"
                            :key="index"
                            :value="typ.id"
                        >
                            {{ typ.type }}
                        </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mb-3" v-if="this.$page.props.auth.user.user_type_id == 1">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" v-if="getSchoolLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                            <span class="input-group-text" v-else>School</span>
                        </div>
                        <select
                        class="form-control custom-select"
                        v-model="filters.school_id"
                        @change="getSchoolProgrammes"
                        >
                        <option value="">-- choose School --</option>
                        <option
                            v-for="(sch, index) in schools"
                            :key="index"
                            :value="sch.id"
                        >
                            {{ sch.school_name }}
                        </option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session_term_id"
                    >
                      <option value="">--select--</option>
                      <option v-for="item in session_term" :key="item.id" :value="item.id">{{ item.session_name }} {{ item.term_name }}</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                    </div>
                    <select class="form-control custom-select" v-model="filters.programme_id" @change="getClasses(filters.programme_id);">
                        <option value="">--Select Programme--</option>
                        <option v-for="program in school_programmes" :key="program.id" :value="program.id">
                         {{program.name}}
                        </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                             <span class="input-group-text" v-if="getClassesLoading == true">
                              <i class="fa fa-spinner fa-pulse fa-1x"></i>
                            </span>
                            <span class="input-group-text" v-else>Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="filters.classId" @change="getBroadsheetData">
                            <option value="">-- Select Class --</option>
                            <option v-for="(cls, index) in classes" :key="index"
                            :value="cls.id">{{cls.name}}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 mb-3" v-if="filters.classId != null && filters.programme_id != '' && filters.session_term_id != '' && spa_publish == true">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Performance</span>
                        </div>
                        <select class="form-control custom-select" v-model="filters.Performance" @change="getPerformance(filters.Performance)">
                            <option value="">-- Select Range -- </option>
                            <option value="5"> Best 5 </option>
                            <option value="10"> Best 10 </option>
                            <option value="15"> Best 15 </option>
                            <option value="20"> Best 20 </option>
                            <option value="25"> Best 25 </option>
                            <option value="30"> Best 30 </option>
                            <option value="50"> Best 50 </option>
                            <option value="100"> Best 100 </option>
                        </select>
                    </div>
                </div>
                <div v-if="filters.classId != null && filters.programme_id != '' && filters.session_term_id != '' && show" class="col-md-4 mb-3 ">
                    <button class="btn btn-focus" @click="getPromotionList">Recommend Promotion</button>
                </div>
                <div v-if="filters.classId != null && filters.programme_id != '' && filters.session_term_id != '' && show" class="col-md-4 mb-3">
                    <button class="btn btn-alternate" @click="usePromotionList">Post Recommendation </button>
                </div>
              </div>
              <div class="container-fluid" v-if="subjects.length > 0">
                    <!-- <h3 class="text-center mt-5 pt-5 mb-5">
                        TERMLY  UNIFIED EXAMINATIONS PERFORMANCE PROGRESS REPORT BROADSHEETS FOR JUNIOR SECONDARY SCHOOLS 3
                    </h3> -->
                    <div class="row border bordered-dark">
                        <div class="col-md-2 border bordered-dark">Name Of School</div>
                        <div class="col-md-10 border bordered-dark"><b>{{allData.school.school_name}}</b></div>
                    </div>
                    <div class="row border bordered-dark">
                        <div class="col-md-1 border bordered-dark">Session</div>
                        <div class="col-md-5 border bordered-dark"><b>{{activeTerm.session_name}}</b></div>
                        <div class="col-md-1 border bordered-dark">Term</div>
                        <div class="col-md-5 border bordered-dark"><b>{{activeTerm.term_name}}</b></div>
                    </div>
                </div>
              <div class="CustomOverflow">
                    <div id="table-container" v-if="subjects.length > 0">
                        <div id="big">
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; padding: 0px;">
                                    <thead style="background:#ffb400cf;" >
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody style="background-color: #fc9d49; color: #ffffff; text-align: center;">
                                    <tr>
                                        <td width="40px">S/N</td>
                                        <td width="300px">Name Of Student </td>
                                        <td width="57px" style="transform: rotate(270deg);"><span >Gender</span></td>
                                    </tr>
                                    </tbody>
                            </table>
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; max-width: 167px; padding: 0px;" v-for="(s, index) in subjects" :key="index">
                                <thead style="background-color: #ffcb15;" >
                                    <tr>
                                        <th colspan="4" class="text-center">
                                            <span>{{s.subject_name}}</span>
                                            <button v-if="($page.props.is_current_school_head && hos_approval=='yes') || ($page.props.auth.roles.includes('school_admin') && spa_publish == true)"
                                                class="btn btn-sm btn-danger ml-2" style="padding: 0px 3px !important; font-weight: 500 !important"
                                                title="Dissaprove Scores" @click="dissapproveSubject(s.id)"><i class="fa fa-times"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody style="font-weight:bold; text-align: center; color: #000000">
                                <tr>
                                    <td width="42px" v-for="(m, index) in s.marksConfig" :key="index" :style="{backgroundColor: color_array[index] }">
                                      <span class="slant"> {{m}} </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; min-width:297px; max-width: 307px; padding: 0px;">
                                <thead style="background-color: #ffcb15;" >
                                    <tr>
                                        <th colspan="4" class="text-center"> SUMMARY </th>
                                    </tr>
                                </thead>
                                <tbody class="total" style="font-weight:bold; text-align: center; color: #000000">
                                <tr>
                                    <td width="51px"><span class="slant"> CUMM. WEIGHTED <br> AVERAGE </span></td>
                                    <td width="40px"><span class="slant"> POSITION </span></td>
                                    <td width="51px"><span class="slant"> NUMBER  <br> OF SUBJECT TAKEN </span></td>
                                    <td width="40px"><span class="slant"> REMARKS</span></td>
                                    <td width="40px"><span class="slant"> Recommendation</span></td>
                                    <td width="60px"><span class=""> Next Class</span></td>
                                </tr>
                                </tbody>
                            </table>
                            <table class="table1 table-bordered  align-top" style="font-weight:bold; height:200px; min-width:100px; max-width: 100px; padding: 0px;">
                                <thead style="background-color: #ffcb15;" v-if="$page.props.is_current_school_head">
                                    <tr>
                                        <th class="text-center"> COMMENTS</th>
                                    </tr>
                                </thead>
                                <tbody class="total" style="font-weight:bold; text-align: center; color: #000000">
                                    <tr>
                                        <!-- <td width="30px"><span class=""> Class Teacher</span></td> -->
                                        <td v-if="$page.props.is_current_school_head" width="30px"><span class=""> School Head</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="contain" v-for="(r, index) in allData.registration" :key="index">
                            <div id="big">
                                <table class="table1 pt-2 table-bordered  align-top" style="font-weight:bold; height:50px; padding: 0px;">
                                    <thead style="background:#ffb400cf;" >
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td width="45px" class="text-center">{{index+1}}</td>
                                        <!-- class="pl-3" -->
                                        <td width="298px" class="pl-1" ><span v-if="r.user.userid">({{r.user.userid}}) - </span>{{r.user.lname + ' ' + r.user.fname + ' ' + r.user.mname}}</td>
                                        <!-- class="pl-4" -->
                                        <td width="57px" class="text-center"><span >{{r.user.sex == 'female' ? 'F' : 'M'}}</span></td>
                                    </tr>
                                    </tbody>
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; max-width:167px; min-width:167px; padding: 0px;"
                                         v-for="(res, index) in r.result" :key="index">
                                         <tbody style="text-align: center;" v-if="res.score == null">
                                          <tr>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                            <td width="40px" style="padding-top: 15px; padding-bottom: 15px;">- </td>
                                          </tr>
                                        </tbody>
                                        <tbody style="text-align: center;" v-else>
                                            <tr>
                                                <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf"> {{roundToTwo(res.score.ca_total)}} </td>
                                                <td width="40px" style="padding-top: 15px; padding-bottom: 15px; background-color: #b0cbcf"> {{res.score.exam_score == null ? '-' : roundToTwo(res.score.exam_score)}} </td>
                                                <td width="40px" style="padding-top: 15px; padding-bottom: 15px;"> {{roundToTwo(res.score.overall_total)}} </td>
                                                <td width="40px" style="padding-top: 15px; padding-bottom: 15px;"> {{res.score.grade}} </td>
                                            </tr>
                                        </tbody>
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; max-width:297px; min-width:298px; padding: 0px;">
                                  <tbody style="text-align: center; background-color: #ffcb15;">
                                    <tr>
                                        <td width="43px" style="padding-top: 15px; padding-bottom: 15px;">
                                          {{r.student_average}}
                                        </td>
                                        <td width="31px" style="padding-top: 15px; padding-bottom: 15px;">{{r.overall_class_position}} </td>
                                        <td width="43px" style="padding-top: 15px; padding-bottom: 15px;">{{r.total_subjects}}</td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;">- </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important; cursor:pointer;"
                                            v-if="r.promotion_recommendation === 'not promoted'" @click="changePromotionStatus(index, 'promoted')">
                                            <span class="input-group-text" v-if="editListLoading == true">
                                              <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                            </span>
                                            <span v-else> ❌ </span>
                                        </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important; cursor:pointer;"
                                            v-else-if="r.promotion_recommendation === 'promoted'" @click="changePromotionStatus(index, 'not promoted')">
                                            <span class="input-group-text" v-if="editListLoading == true">
                                              <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                            </span>
                                            <span v-else> ✔️ </span>
                                        </td>
                                        <td width="29px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important; cursor:pointer;"
                                            @click="changePromotionStatus(index, 'promoted')" v-else>-
                                        </td>
                                        <td width="50px" style="padding-top: 15px; padding-bottom: 15px; background-color: #fff !important;">
                                          <select v-model="selnextclass[index]" class="form-control custom-select" v-if="r.promotion_recommendation === 'promoted'">
                                            <option v-for="c in nextClass" :key="c.id" :value="c.id">{{c.class_name}} {{c.arm_name}} </option>
                                          </select>
                                            <span v-else> - </span>
                                        </td>
                                    </tr>
                                  </tbody>
                                </table>
                                <table class="table1 table-bordered  align-top" style="font-weight:bold; height:50px; min-width:100px; max-width: 000px; padding: 0px;">
                                  <tbody style="text-align: center; background-color: #ffcb15;">
                                    <tr>
                                        <!-- <td width="50px" style="padding-top: 10px; padding-bottom: 15px; background-color: #fff !important;">
                                            <span style="cursor: pointer" @click="setCurrent(r); $bvModal.show('teacher-comment')" v-if="r.teacher_comment">✔️</span>
                                          <button v-else class="btn btn-dark btn-sm text-small" @click="setCurrent(r); $bvModal.show('teacher-comment')">Add</button>
                                        </td> -->
                                        <td width="50px" style="padding-top: 10px; padding-bottom: 15px; background-color: #fff !important;" v-if="$page.props.is_current_school_head">
                                            <span style="cursor: pointer" @click="setCurrent(r); $bvModal.show('admin-comment')" v-if="r.principal_comment">✔️</span>
                                          <button v-else class="btn btn-dark btn-sm text-small"  @click="setCurrent(r); $bvModal.show('admin-comment')">Add</button>
                                        </td>
                                    </tr>
                                  </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
              </div>
          </div>
        </div>
        <div class="container" v-if="filters.ca != ''">
            <div class="row float-right">
              <button class="btn btn-primary" @click="printPage"><span class="fa fa-print mr-2"></span> Print C.A Result</button>
            </div>
        </div>


        <!-- class teacher comment modal  -->
        <b-modal id="teacher-comment" hide-footer title="Teacher Comment" >
          <teachComment @teacher_comment_added="getBroadsheetData" :my_modal="this.$bvModal" :regID="currentReg" />
        </b-modal>
        <!-- admin comment modal  -->
        <b-modal id="admin-comment" hide-footer title="Head of School Comment" >
          <admincomment @admin_comment_added="getBroadsheetData" :my_modal="this.$bvModal" :regID="currentReg" />
        </b-modal>
    </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import TeacherComment from '@/Pages/Result/Reportsheet/ResultTemplates/Partials/TeacherComment'
import AdminComment from '@/Pages/Result/Reportsheet/ResultTemplates/Partials/AdminComment'

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props:{
    user:Object,
    grades:Array,
    schoolDetails:Object,
    resultConfig:Object,
  },
  components: {
    Main,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "teachComment": TeacherComment,
    "admincomment": AdminComment
  },
  metaInfo() {
    return {
      title: "OGSERA - Result Broadsheet"
    };
  },

  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      sesTermAll:[],
      classes:{},
      classDescName: '',
      caType:{},
      allData: {},
      subjects:[],
      registration: [],
      programmes: {},
      testCount : 0,
      total : 0,
      Avg : 0,
      CAs:{},
      getClassesLoading : false,
      getSubjectLoading : false,
      editListLoading : false,
      totalArray:[],
      tableRecord:[],
      resultData:[],
      regStudents:{data:[]},
      score : [],
      we_avg:[],
      we_tot_subj:[],
      stud_position:[],
      filters: {
        search: '',
        subjectId: '',
        progId: '',
        ca : '',
        Performance:'',
        classId: '',
        school_id: '',
        lga: '',
        search: "",
        session_term_id: "",
        class_school_id: "",
        programme_id: "",
        school_type: '',
        school_category: '',
      },
      schoolId: this.$page.props.auth.school.id,
      duplicates: {},
      session_term: {},
      currentStudent: {},
      sesTerm: {},
      color_array: ['#c3dfe3', '#c3dfe3', '#0ca6e8', '#0ca6e8'],
      schools: {},
      localGovt: {},
      getSchoolLoading: false,
      school_programmes: {},
      class_school: {},
      //data for performance
      PerformanceRegister:{},
      we_tot_subj_for_per:[],
      we_avg_for_per:[],
      stud_position_for_per:[],
      show:false,
      nextClass:'',
      selnextclass:[],
      testArray: [],
      spa_publish: false,
      hos_approval: null,
      teacher_submit: null,
      activeTerm: {},
      unsubmittedSubjects: [],
      componentKey: 0,
      currentReg: ''
    }
  },

  filters: {
    upperCase(up){
      return up.toUpperCase();
    },
    // weightedAverage(data, reg){
    //   //reg.user_id;
    //   let avrg =  data.length * data[0].obtainableScore;
    //   data.forEach((res) => {
    //     res['subject_registrations'].forEach((subj) => {
    //     })
    //   })
    // }
  },

  methods: {
    getSchoolProgrammes(){
        if  (this.$page.props.auth.user.user_type_id == 3) {
            this.filters.school_id = this.schoolId
        }

       let url = this.route('api.school_programme', {school_id: this.filters.school_id});
        axios.get(url)
        .then(res => {
            this.school_programmes = res.data.data;
            // this.filters.programme_id = res.data.data[1].id;
        })
    },
    setCurrent(r) {
        this.currentStudent = r;
        this.currentReg = r.id
    },
    getSchoolType() {
      var url = this.route('core.structure.school.type')
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data
        })
        .catch((err) => {})
    },
    getSessionTerm(){
      let url = this.route('api.get_session_term');
        axios.get(url)
        .then(res => {
            this.session_term = res.data.data;
            let sessTerm = res.data.data.find(el => el.status == 'active');
            this.activeTerm = sessTerm;
            this.filters.session_term_id = sessTerm.id;
        })
    },
    fetchMoestLgas() {
        if  (this.$page.props.auth.user.user_type_id == 1) {
            let url = this.route('api.get_moest_lga')
            axios.get(url).then((res) => {
                this.localGovt = res.data
            })
        }
    },
    getSchools() {
        this.getSchoolLoading = true;
      var url = this.route('core.structure.school.get')
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.data
        })
        .catch((err) => {})
        .finally(() => { this.getSchoolLoading = false })
    },
    getBroadsheetData(){
      //show promotion button in third term only
    //  let val = this.sesTermAll.find(x => x.id === this.filters.session_term_id);
    //  val.term_id === 3 ? this.show = true : this.show = false;

        this.filters.subjectId = "";
        this.loading = true;
        axios
            .post(route('result.admin.broadsheet.fetch'),this.filters)
            .then((res) => {
                this.allData = res.data;
                this.allData.classId = this.filters.classId;
                this.subjects = this.allData.subject;
                this.score = this.allData.marks;

                localStorage.setItem('broadData', JSON.stringify(this.allData));
                this.checkTeacherSubmit();
                this.checkSPAPublish();
            })
            .catch((err) => {
            //   swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.loading = false;
              this.componentKey += 1;
            })
    },
    downloadBroadsheet() {
      this.loading = true;
      axios({
          url: route('result.admin.broadsheet.download'),
          method: 'post',
          data: {reg: this.allData, sessTerm: this.activeTerm},
          responseType: 'blob',
      }).then((response) => {
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', this.activeTerm.session_name + '_' + this.activeTerm.term_name + '_' + this.allData.school.school_name + '_broadsheet.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
      })
      .finally(() => this.loading = false);
    },
    //  generate class position for students
    generateClassPosition() {
        this.$swal({
            icon: "warning",
            title: "SPA approval",
            text: "This operation generates students class position, class arm position and publish scores for the selected class. Are you sure all scores have been upoaded for this class?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.filters.registrations = this.allData.registration;
                this.loading = true;
                axios
                    .post(route('result.admin.broadsheet.positioning'),this.filters)
                    .then((res) => {
                        // toastr["success"]("Operation successful", "Success");
                        // this.spaPublish();
                        this.getBroadsheetData();
                    })
                    .catch((err) => {
                    })
                    .finally(() => {
                        this.loading = false;
                    })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },

    //  spa dissaproval
    removeSpaApproval() {
        this.$swal({
            icon: "warning",
            title: "SPA dissapproval",
            text: "This operation removes generated students class position, class arm position and unpublish scores for the selected class. Are you sure you want to continue?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.filters.registrations = this.allData.registration;
                this.loading = true;
                axios
                    .post(route('result.admin.broadsheet.spa.unpublish'),this.filters)
                    .then((res) => {
                        toastr["success"]("Operation successful", "Success");
                        this.getBroadsheetData();
                    })
                    .catch((err) => {
                    })
                    .finally(() => {
                        this.loading = false;
                    })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },

    //  dissaproval per subject
    dissapproveSubject(subject_id) {
        this.$swal({
            icon: "warning",
            title: "Withdraw publish",
            text: "This operation reverses all result publishes associated with the selected class and subject. Are you sure you want to continue?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.filters.registrations = this.allData.registration;
                this.filters.subjectId = subject_id;
                this.loading = true;
                axios
                    .post(route('result.admin.broadsheet.subject_scores.unpublish'),this.filters)
                    .then((res) => {
                        toastr["success"]("Operation successful", "Success");
                        this.getBroadsheetData();
                    })
                    .catch((err) => {
                    })
                    .finally(() => {
                        this.loading = false;
                    })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },
    //  check subject Teacher publish
    checkTeacherSubmit() {
        this.loading = true
        axios
            .post(route('result.admin.broadsheet.teacher.submit.check'),this.filters)
            .then((res) => {
                if(res.data) {
                    this.teacher_submit = res.data.status;
                    this.unsubmittedSubjects = res.data.subjects;
                }
            })
            .catch((err) => {
            })
            .finally(() => {
              this.loading = false;
            })
    },
    //  check SPA publish
    checkSPAPublish() {
        this.loading = true
        this.spa_publish = false
        axios
            .post(route('result.admin.broadsheet.spa.publish.check'),this.filters)
            .then((res) => {
                if(res.data) {
                    this.spa_publish = true;
                    this.hos_approval = res.data.head_of_school_publish;
                }
            })
            .catch((err) => {
            })
            .finally(() => {
              this.loading = false;
            })
    },
    // SPA publishes result
    async spaPublish() {
        this.loading = true;
        axios
            .post(route('result.admin.broadsheet.spa.publish'),this.filters)
            .then((res) => {
                toastr["success"]("Operation successful", "Success");
                this.getBroadsheetData();
            })
            .catch((err) => {
            })
            .finally(() => {
                this.loading = false;
            })
    },
    //  Head of school publish
    hosPublish() {
        this.$swal({
            icon: "warning",
            title: "Publish Result",
            text: "This publishes the broadsheet for approval and scores to be shown on report card. Are you sure all scores have been upoaded for this class and published by the SPA?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.loading = true;
                axios
                    .post(route('result.admin.broadsheet.hos.publish'),this.filters)
                    .then((res) => {
                        toastr["success"]("Operation successful", "Success");
                        this.getBroadsheetData();
                    })
                    .catch((err) => {
                    })
                    .finally(() => {
                        this.loading = false;
                    })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },
    //recommend promotion based on scores
    getPromotionList(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/recommend', this.filters)
          .then((res) => {
            this.getBroadsheetData(this.filters.classId);
            toastr["success"](this.getMessage('SuccessMessage'), "Success");

            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    //change promotion status
    changePromotionStatus(index, status){
      let reg =this.registration[index];
      this.editListLoading = true;
      axios
          .post('/result/admin/broadsheet/promotion/edit', {reg, status})
          .then((res) => {
            this.getBroadsheetData(this.filters.classId);
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.editListLoading = false;
          })
    },
    //get next class
    getNextClass(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/next-class', this.filters)
          .then((res) => {
            this.nextClass = res.data;
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    //use promotion list
    usePromotionList(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/use-recommendation', {'filter':this.filters, 'nextclass':this.selnextclass, 'reg':this.registration })
          .then((res) => {
            this.getBroadsheetData(this.filters.classId);
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    //get the result based on performance selected
    getPerformance(per){
        this.allData = JSON.parse(localStorage.getItem('broadData'));
      let temp_reg = this.allData.registration.filter(reg => {
         return Number(reg.overall_class_position) <= Number(per)
      });
      temp_reg.sort((a,b) => a.overall_class_position - b.overall_class_position);

      this.allData.registration = temp_reg;
    },
    //get broadsheet summary for performance filter
    weightAverageForPerformance(){
      //sort the perforam
      let reg_id = '';
      let tot_score = 0;
      let tot_subj = 0;
      this.PerformanceRegister.forEach(reg => {
        tot_score = 0;
        tot_subj = 0;

        reg_id = reg.id;
        this.subjects.forEach(subj => {
          subj.subject_registrations.forEach(el => {
            if (el.registration_id == reg_id) {
              if (el.result != null) {
                tot_score += el.result.totalScore;
                tot_subj += 1;

              }
            }

        });
      });
      this.we_tot_subj_for_per.push(tot_subj);
      if (tot_subj == 0) {
        tot_subj = 1;
      }
      tot_score = (tot_score/tot_subj).toFixed(2);
        this.we_avg_for_per.push(tot_score);

      });
        //get student position
        let numbers = this.we_avg_for_per;

        let positions = Object.fromEntries(
          [...numbers]
            .sort((a, b) => b - a)
            .map((num, index) => [num, index + 1])
        );

        this.stud_position_for_per  = numbers.map(num => positions[num]);

    },
    getClasses(id){
        this.filters.classId = "";
        this.getClassesLoading = true;
        axios
        .get('/api/classes/' + id)
        .then((res) => {
            this.classes = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    roundToTwo(num) {
      return +(Math.round(num + "e+2")  + "e-2");
    },

    getSubSchool(){
        if (this.$cookies.get("current_sub_school")) {
            this.SSLoading = true;
            axios
                .get(this.$route("app.sub-school", this.subschid))
                .then((res) => {
                    this.subschool = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.SSLoading = false;
                });
        } else {
            this.getSchool()
        }
    },
    getSchool(){
        this.SSLoading = true;
        axios
            .get(this.$route("app.school"))
            .then((res) => {
                this.subschool = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SSLoading = false;
            });
    },
    getArray() {
        this.testArray[0] = 1
    },
  },
  watch: {
    'filters.session_term_id':function(){
      this.getSchoolProgrammes(this.filters);
    },
    'filters.programme_id':function(){
      this.getArray();
    }
  },
  mounted(){
    this.getSchoolType()
    this.fetchMoestLgas()
    this.getSessionTerm();
  },

}
</script>
<style scoped>
 .table1 {
    float: left!important;
    height:200px;
    border-collapse: collapse;
  }
  #table-container {
    height: 800px;
    width: 200%;
    display: inline-block;
  }
  #big {
    display: inline-block;
    width:10000px;
  }

  td,tr,th{
      padding:0px;

  }
  .table{
      padding:0px;
      margin:0px;
  }

  .slant{
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    text-transform: uppercase;
  }

  .contain{
      width:100%;
      height:50px;
      margin:-5px;
  }

    .table-bordered {
        border: 1px solid #000000 !important;
    }
    .CustomOverflow{
        overflow-x: scroll;
    }
    .total td{
      background-color: #ffcb15 !important;
    }
    .total td:last-child {
      background-color: #0ca6e8 !important;
    }
</style>
