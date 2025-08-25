<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <!-- <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active"><inertia-link :href="$route('result')">Result</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">View Student Reportsheet</li>
            </ol>
        </nav>  -->
        <div class="row">
            <div class="col-md-4 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Session-Term</span>
                </div>
                <select class="form-control custom-select" v-model="sessTermId" @change="getStudentResult">
                    <option value="">-- Select Term -- </option>
                    <option v-for="ses_term in sesTermAll" :key="ses_term.id"
                        :value="ses_term.id">{{ses_term.session_name + ' - ' + ses_term.term_name}}
                    </option>
                </select>
            </div>
            </div>
            <!-- || checkClassTeacher() -->
            <div class="col-md-4 mb-3" v-if="$page.props.is_current_school_head">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Students</span>
                    </div>
                    <select class="form-control custom-select" v-model="studentID" @change="getSelectedStudentResult">
                        <option value="">-- Select Student -- </option>
                        <option v-for="stu in students" :key="stu.id"
                            :value="stu.user_id">{{stu.user.lname + ' ' + stu.user.fname + ' ' + stu.user.mname}}
                            <span v-if="stu.teacher_comment">✅</span>
                            <span v-if="stu.admin_comment">✅</span>
                        </option>
                    </select>
                </div>
            </div>
        </div>
        <!-- <div class="alert alert-info text-center mt-5" v-if="paymentMessage != '' && paymentMessage != undefined">
          <span style="font-size: 16px;">{{paymentMessage}}</span>
          <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link>
        </div> -->
        <!-- <div class="alert alert-info text-center mt-5" v-else-if="result != '' && result != undefined">
          <span style="font-size: 22px;">Third term Scores not uploaded or published yet.</span>
           <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link>
        </div> -->
        <div v-if="checkClassTeacher() || $page.props.is_current_school_head || $page.props.auth.roles.includes('school_admin')">
          <div>
            <VueElementLoading :active="loading" :overallScore="overall_score" spinner="line-scale" color="var(--primary)" />
            <js1-template :report="reportsheet" :overallScore="overall_score" :schoolStamp="school_stamp" :schoolHead="head_of_school" :classTeacher="class_teacher" :configuration="configuration" :schooldetails="schoolDetails" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :weightedAverage = weighted_average :cummulativeposition= "cummulativePosition" v-if="template.result_sample == 'Sample 3'"/>
            <ss-template :report="reportsheet" :overallScore="overall_score" :schoolStamp="school_stamp" :schoolHead="head_of_school" :classTeacher="class_teacher" :configuration="configuration" :schooldetails="schoolDetails" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 4'"/>
            <pry-template :report="reportsheet" :overallScore="overall_score" :schoolStamp="school_stamp" :schoolHead="head_of_school" :classTeacher="class_teacher" :configuration="configuration" :schooldetails="schoolDetails" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 2'"/>
          </div>
        </div>
        <div v-else>
            <div v-if="hos_approval == 'yes'">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <js1-template :report="reportsheet" :overallScore="overall_score" :schoolStamp="school_stamp" :schoolHead="head_of_school" :classTeacher="class_teacher" :configuration="configuration" :schooldetails="schoolDetails" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :weightedAverage = weighted_average :cummulativeposition= "cummulativePosition" v-if="template.result_sample == 'Sample 3'"/>
                <ss-template :report="reportsheet" :overallScore="overall_score" :schoolStamp="school_stamp" :schoolHead="head_of_school" :classTeacher="class_teacher" :configuration="configuration" :schooldetails="schoolDetails" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 4'"/>
                <pry-template :report="reportsheet" :overallScore="overall_score" :schoolStamp="school_stamp" :schoolHead="head_of_school" :classTeacher="class_teacher" :configuration="configuration" :schooldetails="schoolDetails" :user="user" :sesterm="sesterm" :grade="grade" :population="class_population" :affective="affectives" :psychomotor="psychomotors" :sets ="set_resumption" :studentScore = studentScore :studentPosition= studentPosition :cummulativeposition= "cummulativePosition" :weightedAverage = weighted_average v-if="template.result_sample == 'Sample 2'"/>
            </div>
            <div class="alert alert-info text-center" v-else>
                <span style="font-size: 22px;">Result awaiting Head of School Approval</span>
            </div>
           <!-- <inertia-link :href="'/position'" class="btn btn-alternate ml-3">Set School head</inertia-link> -->
        </div>
    </div>
  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import TemplateThree from '@/Pages/Result/Reportsheet/ResultTemplates/TemplateThree'
import TemplateFour from '@/Pages/Result/Reportsheet/ResultTemplates/TemplateFour'
import Jss1Template from '@/Pages/Result/Reportsheet/ResultTemplates/Jss1Template'
import SSTemplate from '@/Pages/Result/Reportsheet/ResultTemplates/SSTemplate'
import PryTemplate from '@/Pages/Result/Reportsheet/ResultTemplates/PryTemplate'

import Trend from "vuetrend";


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
  props: ['id', 'sessTermId', 'schoolId'],
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    "template-three":TemplateThree,
    "template-four": TemplateFour,
    "js1-template": Jss1Template,
    'ss-template': SSTemplate,
    'pry-template': PryTemplate,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Result",
    subheading:
      "Score Sheet",
    icon: "vsm-icon pe-7s-map",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    template:{},
    sesTermAll: '',
    students: {},
    studentID: '',
    reportsheet:{},
    configuration:{},
    user:{},
    sesterm:{},
    grade:{},
    class_population:Number,
    studentScore : Number,
    studentPosition : String,
    affectives:{},
    psychomotors:{},
    set_resumption:[],
    class_populationInDivision:Number,
    studentScoreInDivision:Number,
    studentPositionInDivision:String,
    paymentMessage: String,
    weighted_average: {},
    cummulativePosition: {},
    cummulativeDivPosition: {},
    result: String,
    student_result:Object,
    schoolDetails: {},
    head_of_school: {},
    class_teacher: {},
    school_stamp: String,
    hos_approval: null,
    overall_score: {}
  }},
  metaInfo() {
    return {
      title: "Result - OGSERA"
    };
  },

  methods: {
    checkClassTeacher() {
       return this.$page.props.class_teacher_allocation.find(el => el.class_description_id == this.user[0].class_desc_id);
    },
    getActiveTemplate(){
        axios
        .post("/result/admin/uploads/scoresheet/template/fetch",{
            userID: this.id,
            sessTermID: this.sessTermId,
            schoolID: this.schoolId
        })
        .then((res) => {
          this.template = res.data;
          if (this.template == '' ) {
            this.template = {result_sample:'Sample 3'}
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
        });
    },
    async getResultData() {
        this.loading = true;
        axios
            .post('/result/admin/uploads/scoresheet/reportcard', {
                userID: this.id,
                sessTermID: this.sessTermId,
                schoolID: this.schoolId
            })
            .then((res) => {
                this.reportsheet = res.data.reportsheet,
                this.configuration = res.data.configuration,
                this.user = res.data.user,
                this.sesterm = res.data.sesterm,
                this.grade = res.data.grade,
                this.class_population = res.data.class_population,
                this.studentScore = res.data.studentScore,
                this.studentPosition = res.data.studentPosition,
                this.affectives =  res.data.affectives,
                this.psychomotors = res.data.psychomotors,
                this.set_resumption = res.data.set_resumption,
                this.class_populationInDivision = res.data.class_populationInDivision,
                this.studentScoreInDivision = res.data.studentScoreInDivision,
                this.studentPositionInDivision = res.data.studentPositionInDivision,
                this.weighted_average = res.data.weighted_average,
                this.cummulativePosition = res.data.cummulativePosition,
                this.cummulativeDivPosition = res.data.cummulativeDivPosition,
                this.result = res.data.result,
                this.student_result = res.data.student_result,
                this.schoolDetails = res.data.schoolDetails,
                this.head_of_school = res.data.head_of_school,
                this.class_teacher = res.data.class_teacher,
                this.school_stamp = res.data.school_stamp,
                this.overall_score = res.data.overall_score
            })
            .catch((err) => {
                // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                this.loading = false;
            });
    },
    async checkHOSApproval() {
        await axios
            .post('/result/admin/uploads/scoresheet/hos/publish', {
                userID: this.id,
                sessTermID: this.sessTermId,
                schoolID: this.schoolId
            })
            .then((res) => {
                this.hos_approval = res.data.head_of_school_publish;
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            });
    },
    getAllTerm(){
        axios
        .get(`/result/admin/uploads/scoresheet/registered_sessterm/${this.id}`)
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
        });
    },
    fetchStudentsForComment() {
        axios
            .post(route('result.admin.uploads.students_for_comment'))
            .then((res) => {
                this.students = res.data;
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            });
    },
    getStudentResult(){
      //this.loading = true;
        this.$inertia.visit("/result/reportsheet/" + this.user[0].id + '/' + this.sessTermId, {
            method: 'get',
            data: {},
            replace: false,
            preserveState: false,
            preserveScroll: false,
            only: [],
            headers: {},
        })
    },
    getSelectedStudentResult() {
       this.$inertia.visit("/result/reportsheet/" + this.studentID + '/' + this.sessTermId, {
            method: 'get',
            data: {},
            replace: false,
            preserveState: false,
            preserveScroll: false,
            only: [],
            headers: {},
        })
    },
  },
 mounted(){
    this.checkHOSApproval();
    this.getResultData();
    this.getActiveTemplate();
    this.getAllTerm();
    this.fetchStudentsForComment();
  },
};
</script>
<style scoped>
  .box-div > div{
      width: 33.3%;
      min-height: 70px;
      float: left;
      /* border:1px solid black; */
  }
  .box1{
      border:1px solid black;
      border-radius: 15px 0px 0px 15px !important;
  }
  .midbox{
      border:1px solid black;
  }
  .box2{
        border:1px solid black;
        border-radius: 0px 15px 15px 0px  !important;
  }
  .align-right {
      text-align: right;
  }
  option {
    min-height: 1.0rem !important;
  }
</style>

