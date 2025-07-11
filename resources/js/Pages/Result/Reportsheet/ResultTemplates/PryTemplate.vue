<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal mr-3">
                <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
                Student Result
              </div>
              <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <div>
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        v-if="checkClassTeacher()"
                        @click="$bvModal.show('teacher-comment')"
                      >
                        <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                        <span>Class Teacher Comment</span>
                      </button>
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        v-if="$page.props.is_current_school_head"
                        @click="$bvModal.show('admin-comment')"
                      >
                        <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                        <span>{{schoolHead.display_name}}'s Comment</span>
                    </button>
                    </div>

                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="printDemo"
                    >
                      <i class="pe-7s-print icon-gradient bg-grow-early mr-2"></i>
                      <span>Print Reportsheet</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>

              <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <button class="btn btn-primary"  @click="printDemo"><span class="fa fa-print mr-2"></span> Print Reportsheet</button>
                </div>
              </div> -->
            </div>
            <!-- @click="printPage" -->
            <div class="card-body m-4" id="reportCard">
              <vue-easy-print tableShow ref="easyPrint">
                <div class="row">
                    <div class="col-12">
                        <print-header />
                    </div>
                </div>
                <div>
                    <div class="divBody" v-if="weightedAverage == ''">
                      <div class="container">
                        <!-- --header-- -->
                        <div class="row">
                            <div class="col-12 text-center">
                                <h4 style="text-decoration: underline;">
                                    {{user[0].class_name +' (' + sesterm[0].term.term_name + ')'}}
                                </h4>
                            </div>
                        </div>
                        <!-- --header end-- -->
                        <!-- form begin -->
                        <div class="row pt-4 pb-2">
                            <div class="col-8">
                                <span class="font-weight-bolder">SCHOOL:</span>
                                <span class="underline01">
                                    <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{schooldetails.school_name}}</span>
                                </span>
                            </div>
                            <div class="col-4">
                                <span class="font-weight-bolder">LEARNER ID NO:</span>
                                <span class="underline02">
                                    <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{user[0].user_id}}</span>
                                </span>
                            </div>
                        </div>
                        <div class="row pb-2">
                            <div class="col-9 ">
                                <span class="font-weight-bolder">LOCAL GOVERNMENT:</span>
                                <span class="underline03">
                                    <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{schooldetails.lga.lganame}}</span>
                                </span>
                            </div>
                            <div class="col-3">
                                <span class="font-weight-bolder">SEX:</span>
                                <span class="underline04">
                                    <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{user[0].sex}}</span>
                                </span>
                            </div>
                        </div>
                        <div class="row pb-2">
                            <div class="col-12">
                                <span class="font-weight-bolder">LEARNER'S NAME:</span>
                                <span class="underline05" >
                                    <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{user[0].lname + ' ' + user[0].fname + ' ' + user[0].mname}}</span>
                                </span>
                            </div>
                        </div>
                        <div class="row pb-2">
                            <div class="col-4">
                                <span class="font-weight-bolder">DATE OF BIRTH:</span>
                                <span class="underline06" >
                                    <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{user[0].dob}}</span>
                                </span>
                            </div>
                            <div class="col-4 ">
                                <span class="font-weight-bolder ">ADMISSION NO:</span>
                                <span class="underline07" ></span>
                            </div>
                            <div class="col-4 year">
                                <span class="font-weight-bolder ">YEAR:</span>
                            <span class="underline08">
                                <span class="ml-3" style="font-size: 18px; text-transform: uppercase">{{sesterm[0].session.session_name}}</span>
                            </span>
                            </div>
                        </div>
                    <div class="row">
                        <div class="col-12 pt-2">
                            <h5 class="text-center" style="font-weight: 700;">PERFORMANCE IN SUBJECTS</h5>
                        </div>
                    </div>
                    <!-- form end -->

                   <!--first table begin -->
                   <div class="first-tabel">
                    <table class=""  cellspacing="0" cellpadding="0">
                        <tr class="text-center header-text">
                            <th rowspan="2" class="table-header"></th>
                            <th rowspan="2" class="heading"> <span>Marks Obtainable</span></th>
                            <th rowspan="2" class="heading" v-for="r in report.General" :key="r.id">
                                <span>
                                    {{r.subject_name}}
                                </span>
                            </th>
                        </tr>

                        <tr>

                        </tr>
                        <tr>
                            <td>Attendance (%)</td>
                            <td></td>
                            <th v-for="r in report.General" :key="r.id">
                            </th>
                        </tr>
                        <tr>
                            <td>Cont. Assess. Scores</td>
                            <td class="text-center">{{configuration.ca_max_score}}</td>
                            <td class="text-center" v-for="r in report.General" :key="r.id">
                                {{r.ca_total}}
                            </td>
                        </tr>
                        <tr>
                            <td>Exam Scores</td>
                            <td class="text-center">{{configuration.exam_max_score}}</td>
                            <td class="text-center" v-for="r in report.General" :key="r.id">{{(r.exam_score)?r.exam_score:'-'}}</td>
                        </tr>
                        <tr>
                            <td>Weighted Average</td>
                            <td class="text-center"> {{configuration.exam_max_score + configuration.ca_max_score}}</td>
                            <td class="text-center" v-for="r in report.General" :key="r.id">
                                <span>{{r.overall_total}}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>Teacher's Signature</td>
                            <td></td>
                            <th v-for="r in report.General" :key="r.id">
                            </th>
                        </tr>
                    </table>
                    </div>
                    <!-- End of first Table -->
                    <div class="row py-4">
                        <div class="col-12 Class-teacher-comment">
                            <span >Class Teacher's Comment:</span>
                            <span class="underline09 ml-3" style="font-size: 13px">{{user[0].teacher_comment}}</span><br /><br />
                            <span class="pt-1 underline010"></span>
                        </div>
                    </div>
                    <!-- // End of teacher's comment -->
                    <div class="row">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-sm-12 text-center">
                                    <h5 style="text-decoration: underline;">SPECIAL REPORTS ON <br> AFFECTIVE DOMAIN</h5>
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-12">
                                    <div class="specia-section">
                                        <table >
                                            <tr class="text-center">
                                                <!-- <td></td> -->
                                                <td></td>
                                                <td>1</td>
                                                <td>2</td>
                                                <td>3</td>
                                                <td>4</td>
                                                <td>5</td>
                                            </tr>
                                            <tr v-for="(value,key) in affective" :key="key">
                                                <!-- <td>1</td> -->
                                                <td>{{key}}</td>
                                                <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                            </tr>
                                            <tr class="text-center">
                                                <!-- <th></th> -->
                                                <th >Total</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 ">
                            <div class="row">
                                <div class="col-12 text-center">
                                    <h5 style="text-decoration: underline;">REPORT ON <br> PSYCHOMOTOR / SKILLS</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 specia-section">
                                    <table>
                                        <tr class="text-center">
                                            <!-- <td class="number" ></td> -->
                                            <td>Skills</td>
                                            <td>1</td>
                                            <td>2</td>
                                            <td>3</td>
                                            <td>4</td>
                                            <td>5</td>
                                        </tr>
                                        <tr v-for="(value,key) in psychomotor" :key="key">
                                            <!-- <td class="number">1</td> -->
                                            <td>{{key}}</td>
                                            <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                            <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                            <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                            <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                            <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                        </tr>
                                        <tr>
                                            <th class="text-center">Total</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        <div class="summary my-3">
                            <table class="table " style="border: none; padding:0px;">
                                <tr>
                                    <td>Summary:-</td>
                                    <td>Obtainable</td>
                                    <td>=</td>
                                    <td>{{totalMark}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Obtained</td>
                                    <td>=</td>
                                    <td>{{overallScore.total_score}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td class="pt-2"><b><u>Rating</u></b></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Excellent</td>
                                    <td>=</td>
                                    <td>5</td>
                                    <td class="pl">Below Average</td>
                                    <td>=</td>
                                    <td>2</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Good</td>
                                    <td>=</td>
                                    <td>4</td>
                                    <td>Unsatisfactory</td>
                                    <td>=</td>
                                    <td>1</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Average</td>
                                    <td>=</td>
                                    <td>3</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </table>
                            </div>
                        </div>
                    </div>
                    <!-- PHYSICAL DEVELOPMENT & HEALTH -->
                    <!-- ////////////////////////////// -->
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <h5 class="text-center" style="text-decoration: underline;">PHYSICAL DEVELOPMENT & HEALTH</h5>
                        </div>
                    </div>
                    <div class="row table-responsive">
                        <div class="col-12">
                            <table>
                                <tr class="text-center">
                                    <th colspan="2">HEIGHT</th>
                                    <!-- <th></th> -->
                                    <th colspan="2">WEIGHT</th>
                                    <!-- <th></th> -->
                                    <th rowspan="2" id="Days">No. of Days Absent Due to illness</th>
                                    <th rowspan="2" id="Days">Nature of illness</th>
                                </tr>
                                <tr class="text-center">
                                    <td>Beginning <br> of Term</td>
                                    <td>End of <br> Term</td>
                                    <td>Beginning <br> of Term</td>
                                    <td>End of <br> term</td>
                                    <!-- <td></td> -->
                                    <!-- <td></td> -->
                                </tr>
                                <tr class="text-center">
                                    <td>m</td>
                                    <td>m</td>
                                    <td>kg</td>
                                    <td>kg</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="row pt-3">
                        <div class="col-12 text-center">
                            <h5>CLUB, YOUTH ORGANIZATION, ETC.</h5>
                        </div>
                        <div class="col-12">
                                <table>
                                    <tr class="text-center">
                                        <td id="organization">Organization</td>
                                        <td id="organization">Office Held</td>
                                        <td>Significant Contributions</td>
                                    </tr>
                                    <tr>
                                        <td id="pad"></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>

                        </div>
                    </div>
                    <div class="row pt-3">
                        <div class="col-12">
                            <span class="teach-General">Teacher's General Comment:</span>
                            <span class="underline011 ml-3" style="font-size: 13px">{{user[0].teacher_comment}}</span>
                        </div>
                    </div>
                    <div class="row py-3  " >
                        <div class="col-12 signture">
                            <span class="underline012" ></span>
                            <span class="sign">Signature</span>
                            <span class="underline013" >
                                <img v-if="classTeacher.signature" :src="classTeacher.signature" width="150" height="30">
                            </span>
                        </div>

                    </div>
                    <div class="row pb0-3">
                        <div class="col-12">
                            <span style="font-weight: 600;">{{schoolHead.display_name}}'s Remark:</span>
                            <span class="underline014 ml-3" style="font-size: 13px">{{user[0].admin_comment}}</span>
                            <span class="underline015"
                            ><img v-if="schoolHead.signature" :src="schoolHead.signature" width="150" height="50" alt="">
                            <img v-if="schoolStamp" :src="schoolStamp" alt="" width="100">
                            </span>
                        </div>
                    </div>
                    <div class="text-right pb-3">

                        <span style="font-weight: 600;" class="school-stamp">Signature / School Stamp and Date</span>
                    </div>
                    <div class="row pb-2">
                        <div class="col-7">
                            <span style="font-weight: 600;">Parent's Name:</span>
                            <span class="underline016"></span>
                        </div>
                        <div class="col-5">
                                <span style="font-weight: 600;">Signature:</span>
                            <span class="underline017" ></span>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <span>(Next term begins)</span><span  class="underline018 ml-3" style="font-size: 18px">{{sets.resumption_date | moment('DD MMMM YYYY')}}</span>
                        </div>
                    </div>
                <div class="clear-fix"></div>
                    </div>
                </div>
                </div>
                <div class="float-right edutams-wrapper">
                    <p style="display:inline;">Powered by &nbsp; &nbsp; &nbsp;</p>
                    <!-- <img :src="'/images/tams-logo-png.png'"  alt /> -->
                    <a href="https://edutams.net" target="tabs">
                    <img
                        :src="'/images/tams@2x.png'"
                        alt
                        style="height: 30px"
                        class="rounded-circle img-fluid edutams"
                    />
                    </a>
                </div>
              </vue-easy-print>
            </div>
          </div>
       <!-- class teacher comment modal  -->
        <b-modal id="teacher-comment" hide-footer title="Teacher Comment" >
          <teachComment :my_modal="this.$bvModal" :regID="user[0].st_reg_id" />
        </b-modal>
        <!-- admin comment modal  -->
        <b-modal id="admin-comment" hide-footer title="Head of School Comment" >
          <admincomment :my_modal="this.$bvModal" :regID="user[0].st_reg_id" />
        </b-modal>

    </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import HeaderBox from './Partials/HeaderBox';
import vueEasyPrint from "vue-easy-print";
import teachComment from "./Partials/TeacherComment"
import admincomment from "./Partials/AdminComment"
import PrintHeader from '@/Pages/Result/Reportsheet/ResultTemplates/Partials/PrintHeaderInfo'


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
  props: {
    report:{},
    configuration:{},
    user:{},
    sesterm:{},
    grade:{},
    population:Number,
    studentScore : Number,
    studentPosition : String,
    affective:{},
    psychomotor:{},
    sets:[],
    weightedAverage: {},
    cummulativeposition: {},
    schooldetails: {},
    schoolHead: Object,
    classTeacher: {},
    schoolStamp: String,
    overallScore: Object
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "header-box": HeaderBox,
    "print-header" : PrintHeader,
    'vue-easy-print' : vueEasyPrint,
    admincomment,
    teachComment
  },
  metaInfo() {
    return {
      title: "OGSERA - Student Reportsheet"
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      tests:Object.entries(JSON.parse(this.configuration.ca_content)),
      ca_scores: {},
      totalMark : 0,
      studentMark : 0,
      studentAverage : 0,
      studentPos : '',
      totalStudentScore: '',
      nomenclature:[],
      teacherNomen:"",
      adminNomen:"",
      totalAnnualStudentScore:'',
      termHeaders: '',
      annualStudentAverage: 0,
      nextclassname:'',
    }
  },
  methods: {
    checkClassTeacher() {
       return this.$page.props.class_teacher_allocation.find(el => el.class_description_id == this.user[0].class_desc_id);
    },
    getnextclass(){
      this.loading = true;
      axios
      .post(this.$route("result.reportsheet.next_class"), {classname:this.user[0].class_name, div_id:this.user[0].division_id})
      .then(res => {
        this.nextclassname = res.data;
      this.loading = false;

      })
      .catch(err => {

      this.loading = false;
      })
    },
    getNomenclature(){
      this.loading = true;
      axios
      .post(this.$route("result.get.nomenclature"))
      .then(res => {
        this.nomenclature = res.data;
        this.adminNomen = this.nomenclature[0].position_name;
        this.teacherNomen = this.nomenclature[1].position_name;
      this.loading = false;

      })
      .catch(err => {

      this.loading = false;
      })

  },
    printPage(){
      this.$htmlToPaper('reportCard');
    },
    printDemo(){
      this.$refs.easyPrint.print();
    },
    getStudentTotalFromFront(){
      var totalScore = 0
      this.report.forEach(element => {
          let caScore = Object.values(element.ca);
          let reducer = caScore.reduce((accumulator, item) => {
            return accumulator + item;
          });
          if(!isNaN(reducer)){
            totalScore += Number(reducer)
            totalScore += (element.exam_score == null)?0:element.exam_score
          }
      });
      this.totalStudentScore = totalScore;
    },
    getStudentAnnualTotalFromFront(){
      var totalScore = 0
      this.report.forEach((element, index) => {
        let first = 0;
        let second = 0;
        let third = 0;

        if(this.weightedAverage.first_term.length > 0){
          let subject_average = this.weightedAverage.first_term[index].subject_average == '-' ? 0 : this.weightedAverage.first_term[index].subject_average;
          first = subject_average;
        }
        if(this.weightedAverage.second_term.length > 0){
          let subject_average2 = this.weightedAverage.second_term[index].subject_average == '-' ? 0 : this.weightedAverage.second_term[index].subject_average;
          second = subject_average2;
        }
        if(this.weightedAverage.third_term.length > 0){
          let subject_average3 = this.weightedAverage.third_term[index].subject_average == '-' ? 0 : this.weightedAverage.third_term[index].subject_average;
          third = subject_average3;
        }
        let annual_score = first + second + third;
        annual_score = Math.round(annual_score);
        totalScore += annual_score;
      });
      this.totalAnnualStudentScore = totalScore;
      this.annualStudentAverage = this.roundToTwo(totalScore/(this.report.length * 100));
    },
    totalObtainableMarks(){
      this.totalMark = (this.report.General.length*100) +
                        (this.report.Science.length*100) +
                        (this.report.Humanities.length*100) +
                        (this.report.Business.length*100) +
                        (this.report.Elective.length*100) +
                        (this.report.Technology.length*100);
    },
    roundToTwo(num) {
      return +(Math.round(num + "e+2")  + "e-2");
    },

    roundToWhole(num) {
      if(num !== '-'){
        return Math.round(num);
      }else{
        return '-';
      }
    }
  },
  filters: {
  //total CA
  entityTotal(ent){
    let entity = Object.entries(ent);
    let tot = 0;
    entity.forEach(e => {
       tot = tot  + Number(e[1].score);
    });
    return +(Math.round(tot + "e+2")  + "e-2");
  },

  CATotal(ca){
      let sum = null;
      if(ca.length == 0){
          sum ='-';
      }else{
            var caTotal = Object.values(ca);
              sum = caTotal.reduce(function (accumulator, current) {
                  return accumulator + current;
              });
      }

      if(isNaN(sum)){
          sum ='-';
      }
      // return (sum == '--' || sum=='-')?'-':+(Math.round(sum + "e+2")  + "e-2");
      return (sum == '--' || sum=='-')?'-':+(Math.round(sum));
  },

  //overall total
  overallTotal(ex,ca){
      let sum = null;
      if(ca.length == 0){
          sum ='-';
      }else{
          var caTotal = Object.values(ca);
          sum = caTotal.reduce(function (accumulator, current) {
              return accumulator + current;
          });
      }
      if(isNaN(sum)){
          sum ='-';
      }
      // return (sum == '--' || sum=='-')?'-':+(Math.round((sum+ex) + "e+2")  + "e-2");
      return (sum == '--' || sum=='-')?'-':+(Math.round(sum+ex));
  },

  getGrade(ex,ca,grade){
      let sum = null;
      if(ca.length > 0) {
        var caTotal = Object.values(ca);
        sum = caTotal.reduce(function (accumulator, current) {
              return accumulator + current;
          });
      }

      var overall = (sum == '--' || sum=='-')?'-':sum+ex;

        var test =  grade.filter(data=>{
          if(overall >= data.min_score && overall <= data.max_score){
            return data.grade;
          }
        })
        return (test[0])?test[0].grade:'-'
  },

  getRemark(ex,ca,grade){
      let sum = null;
      if(ca.length >0) {
        var caTotal = Object.values(ca);
        sum = caTotal.reduce(function (accumulator, current) {
              return accumulator + current;
          });
      }
      var overall = (sum == '--')?'-':sum+ex;

        var test =  grade.filter(data=>{
          if(overall >= data.min_score && overall <= data.max_score){
            return data.grade;
          }
        })
        return (test[0])?test[0].remark:'-'
  },

  getAnnualScore(terms, index){
    let first = 0;
    let second = 0;
    let third = 0;

    if(terms.first_term.length > 0){
      let subject_average = terms.first_term[index].subject_average == '-' ? 0 : terms.first_term[index].subject_average;
      first = subject_average;
    }
    if(terms.second_term.length > 0){
      let subject_average2 = terms.second_term[index].subject_average == '-' ? 0 : terms.second_term[index].subject_average;
      second = subject_average2;
    }
    if(terms.third_term.length > 0){
      let subject_average3 = terms.third_term[index].subject_average == '-' ? 0 : terms.third_term[index].subject_average;
      third = subject_average3;
    }
    let annual_score = first + second + third;
    return Math.round(annual_score) == 0 ? '-' : Math.round(annual_score);
  },

  getAnnualGrade(terms, index, grade){
    let first = 0;
    let second = 0;
    let third = 0;

    if(terms.first_term.length > 0){
      let subject_average = terms.first_term[index].subject_average == '-' ? 0 : terms.first_term[index].subject_average;
      first = subject_average;
    }
    if(terms.second_term.length > 0){
      let subject_average2 = terms.second_term[index].subject_average == '-' ? 0 : terms.second_term[index].subject_average;
      second = subject_average2;
    }
    if(terms.third_term.length > 0){
      let subject_average3 = terms.third_term[index].subject_average == '-' ? 0 : terms.third_term[index].subject_average;
      third = subject_average3;
    }
    let annual_score = first + second + third;
    var test =  grade.filter(data=>{
      if(annual_score >= data.min_score && annual_score <= data.max_score){
        return data.grade;
      }
    })
    if (annual_score == 0){
      return '-'
    }else{
      return (test[0])?test[0].grade:'-'
    }
  },

  getAnnualGradeRemark(terms, index, grade){
    let first = 0;
    let second = 0;
    let third = 0;

    if(terms.first_term.length > 0){
      let subject_average = terms.first_term[index].subject_average == '-' ? 0 : terms.first_term[index].subject_average;
      first = subject_average;
    }
    if(terms.second_term.length > 0){
      let subject_average2 = terms.second_term[index].subject_average == '-' ? 0 : terms.second_term[index].subject_average;
      second = subject_average2;
    }
    if(terms.third_term.length > 0){
      let subject_average3 = terms.third_term[index].subject_average == '-' ? 0 : terms.third_term[index].subject_average;
      third = subject_average3;
    }
    let annual_score = first + second + third;
    var test =  grade.filter(data=>{
      if(annual_score >= data.min_score && annual_score <= data.max_score){
        return data.grade;
      }
    })
    if (annual_score == 0){
      return '-'
    }else{
      return (test[0])?test[0].remark:'-'
    }
  },
  getHighest(position, index){
    let highest = Object.values(position.highest);
    return highest[index] == 0 ? '-' : +Math.round(highest[index]);
  },

  getLowest(position, index){
    let highest = Object.values(position.lowest);
    return highest[index] == 0 ? '-' : +Math.round(highest[index]);
  },

  getSubjectPosition(positionData, index){
    let position = Object.values(positionData.position);
    let highest = Object.values(positionData.highest);
    return highest[index] == 0 ? '-' : position[index];
  },
},
  mounted(){
    this.totalObtainableMarks();
    // this.getStudentTotalFromFront();
    // this.getNomenclature();
    // this.getStudentAnnualTotalFromFront();
    // this.getnextclass();

    // if(this.configuration.term_percentage != null){
      // this.termHeaders = JSON.parse(this.configuration.term_percentage);
    // }
  },
}
</script>
<style scoped>
  table{
font-size: 15px;
padding: 0;
margin: 0;
width: 100%;
}
table, th,  td{
    border: 2px solid black;
    /* padding: 0px  10px 20px 10px; */

}
.heading{
    position: relative;
    height: 400px !important;

}
.heading span{
    min-height: 400px;
    white-space: nowrap;
    writing-mode:vertical-rl;
    transform: rotate(180deg);
    position: absolute;
    bottom: 10px;
    right: 20px;
}

.header-text th{font-size: 15px; font-weight: 650;}
.table, th, td {border: 1px solid black;}
 td {
  font-size: 13px;
  font-weight: 650;
  }
.head-title{ padding-top: 30px;}
.head-title h4{ font-weight: 800; }
.content-with-logo{margin-left: 40px; }
.Third_term{margin-right: 10px;}
.logo{width: 80px;}
.underline01{
    border:none; border-bottom:2px solid black; display:inline-block; width:90%;
}
.underline02{
    border:none; border-bottom:2px solid black; display:inline-block; width:42%;
}
.underline03{
    border:none; border-bottom:2px solid black; display:inline-block; width:78%;
}
.underline04{border:none; border-bottom:2px solid black; display:inline-block; width:78%;}
.underline05{
    border:none; border-bottom:2px solid black; display:inline-block; width:85%;
}
.underline06{border:none; border-bottom:2px solid black; display:inline-block; width:55%;}
.underline07{border:none; border-bottom:2px solid black; display:inline-block; width:55%;}

.underline08{
    border:none; border-bottom:2px solid black; display:inline-block; width:80%;
}
.underline09{
 border-bottom:2px solid black; display:inline-block; width:83%;
}
.underline010{
margin-left: 170px; border:none; border-bottom:2px solid black; display:inline-block; width:83%;
}
.underline011{
    border:none;
    border-bottom:2px solid black; display:inline-block; width:80%;
}
.teach-General{
font-weight: 600;
}
.underline012{
    border:none; border-bottom:2px solid black; display:inline-block; width:27%;
}
.sign{
font-weight: 600;
}
.underline013{
    border:none;border-bottom:2px solid black; display:inline-block; width:45%;}

.signture{
    margin-left:220px;
}
.underline014{
    border:none;
    border-bottom:2px solid black; display:inline-block; width:87%;
    }
    .underline015{
    border:none; border-bottom:2px solid black; display:inline-block; width:89%;
    padding-top: 20PX; margin-left: 110px;
    }
.underline016{
    border:none; border-bottom:2px solid black; display:inline-block; width:80%;
}
.underline017{
    border:none; border-bottom:2px solid black; display:inline-block; width:80%;
}
    .underline018{
        border:none;
                    border-bottom:2px solid black; display:inline-block; width: 88%;
    }

    tr, td{
        min-height: 10px;
        min-width: 10px;
        padding-top: 10px;
        padding-left: 5px;
        padding-bottom: 10px;
        vertical-align: middle;
    }

.edutams-wrapper {
    display: none;
}

@media screen and (max-width:768px){
body {
  transform: scale(75);
}
.head-title h4{
  font-size: 25px;
  padding-left:0px ;
}
.logo{
  height: 40px;
  width: 40px;
  padding: 1px;
}
.content-with-logo #span1{
  font-size: 7px;
}
.content-with-logo h5{
  margin-right: 15px;
}
.first-tabel{
  overflow: auto;
  white-space: nowrap;
}
.Third_term h5{
  font-size: 14px;
  margin-top: 0px;
  margin-left: 15px;
  }
  .underline01{
    border:none;
    border-bottom:2px solid black;
    display:inline-block;
    width:87%;
  }
  .underline02{
      border:none;
      border-bottom:2px solid black;
      display:inline-block;
      width:77%;
  }

    /* .Local-Gov{ display: block;} */
    .underline03{
        border:none;
        border-bottom:2px solid black;
        display:inline-block;
        width:69%;
    }
    .underline04{
        border:none; border-bottom:2px solid black; display:inline-block; width:93%;
    }
    .underline05{
        border:none; border-bottom:2px solid black; display:inline-block; width:74%;
    }
    .underline06{
        border:none; border-bottom:2px solid black; display:inline-block; width:78%;
    }
    .underline07{
        border:none; border-bottom:2px solid black; display:inline-block; width:77%;
    }
    .year{display: block;}
    .underline08{
        border:none; border-bottom:2px solid black; display:inline-block; width:91%;
    }
    .font-weight-bolder{
        font-size: 15px;
    }
    .underline09{
        border-bottom:2px solid black;
        display:inline-block;
        width:43%;
      }
       .underline010{
          margin-left: 5px;
          border:none;
          border-bottom:2px solid black;
          display:inline-block;
          width:100%;
        }
        .underline011{
          padding-top: 20px;
          border:none;
          border-bottom:2px solid black;
          display:block;
          width:100%;
        }
        .teach-General{
            font-size: 17px;font-weight: 650px;

        }
        .underline012{
            margin-left: 0px;
            border-bottom:2px solid black;
            width: 30%;
        }
        .underline013{
            border-bottom:2px solid black;
            width:45%;
          }
          .signture{
              margin-left: 10px;
          }
          .underline014{
            border:none;
            border-bottom:2px solid black;
            display:inline-block;
            width:87%;

          }
          .underline014{
            border:none;
            border-bottom:2px solid black;
            display:inline-block;
            width:55%;
          }
          .underline015{
            border:none;
            border-bottom:2px solid black;
            display:inline-block;
            width:50%;
            padding-top: 20PX;
            margin-left: 150px;
          }
          .school-stamp{
            font-size: 8px;
            padding-right: 30px;
          }
          .underline016{
            border:none;
            border-bottom:2px solid black;
            display:inline-block;
            width:50%;
        }
        .underline017{
            border:none;
            border-bottom:2px solid black;
            display:inline-block;
            width:60%;
        }
        .underline018{
            border:none;
            border-bottom:2px solid black;
            display:inline-block;
            width: 50%;
        }

}

@media print {
    .table-header{
      width: 30%;
    }

    .heading{
        position: relative;
    }
    .edutams-wrapper {
        display: block !important;
    }
    .edutams {
        width: 200px !important;
        height: 70px !important;
    }
    .edutams-wrapper p {
        font-size: 20px;
    }
    .heading{
      min-height: 400px;
      position: relative !important;
    }
    .heading span{
        white-space: nowrap;
        writing-mode:vertical-rl;
        transform: rotate(180deg);
        position: absolute;
        bottom: 10px;
        right: 10px;
    }

    .underline01{
        border:none;
        border-bottom:2px solid black;
        display:inline-block;
        width:87%;
    }
    .underline02{
        border:none;
        border-bottom:2px solid black;
        display:inline-block;
        width:40%;
    }
    .underline03{
        border:none;
        border-bottom:2px solid black;
        display:inline-block;
        width:73%;
    }
    .underline04{
      border:none;
      border-bottom:2px solid black;
      display:inline-block;
      width:68%;
    }
    .underline05{
      border:none;
      border-bottom:2px solid black;
      display:inline-block;
      width:84%;
    }
    .underline06{
      border:none;
      border-bottom:2px solid black;
      display:inline-block;
      width:55%;
    }
    .underline07{
      border:none;
      border-bottom:2px solid black;
      display:inline-block;
      width:55%;
    }

    .underline08{
      border:none;
      border-bottom:2px solid black;
      display:inline-block;
      width:80%;
    }

  }
</style>
