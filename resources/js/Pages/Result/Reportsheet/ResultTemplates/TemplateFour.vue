<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-sm-12 mt-2">
            <!-- <stats :statistics="stats" :key="componentKey"/> -->
        </div>
        <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
                    Student Result
                </div>

                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                            <font-awesome-icon icon="th" />
                        </span>
                        <div>
                            <div v-if="nomenclature != ''">
                                <button type="button" tabindex="0" class="dropdown-item"
                                    @click="$bvModal.show('teacher-comment')"
                                    v-if="userHasPermission('result.view.commentbank')">
                                    <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                                    <span>{{teacherNomen}} Comment</span>
                                </button>
                                <button type="button" tabindex="0" class="dropdown-item"
                                    @click="$bvModal.show('admin-comment')"
                                    v-if="userHasPermission('result.view.commentbank')">
                                    <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                                    <span>{{adminNomen}} Comment</span>
                                </button>
                            </div>
                            <div v-if="nomenclature == ''">
                                <button type="button" tabindex="0" class="dropdown-item"
                                    @click="$bvModal.show('teacher-comment')"
                                    v-if="userHasPermission('result.view.commentbank')">
                                    <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                                    <span>Class Teacher Comment</span>
                                </button>
                                <button type="button" tabindex="0" class="dropdown-item"
                                    @click="$bvModal.show('admin-comment')"
                                    v-if="userHasPermission('result.view.commentbank')">
                                    <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                                    <span>Head of School Comment</span>
                                </button>
                            </div>
                            <button type="button" tabindex="0" class="dropdown-item" @click="printDemo">
                                <i class="pe-7s-print icon-gradient bg-grow-early mr-2"></i>
                                <span>Print Reportsheet</span>
                            </button>
                        </div>
                    </b-dropdown>
                </div>
            </div>

            <div class="card-body">
                <vue-easy-print tableShow ref="easyPrint">
                    <div>
                        <div class="container-fluid my-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <print-header />
                                    <div class="row my-3">
                                        <div class="col-md-2"></div>
                                        <div class="col-md-8 text-center">
                                            <span class="badge badge-pill bg-light ml-5">
                                                <h4>
                                                    STUDENT'S REPORT SHEET ({{sesterm[0].session.session_name + ' - ' +
                                                    sesterm[0].term.term_name}})
                                                </h4>
                                            </span>
                                        </div>
                                        <div class="col-md-2"></div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>Name: &nbsp; <b style="font-size: 16px;">{{user[0].lname + ' ' +
                                                    user[0].fname + ' ' + user[0].mname}}</b></i>
                                        </div>
                                        <div class="col-5">
                                            <i>Student ID: &nbsp; <b
                                                    style="font-size: 16px;">{{user[0].user_id}}</b></i>
                                        </div>
                                        <div class="col-2">
                                            <i>Class: &nbsp; <b style="font-size: 16px;">{{user[0].class_name + ' '
                                                    +user[0].arm_name}}</b></i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>Marks Obtainable: &nbsp; <b
                                                    style="font-size: 16px;">{{totalMark}}</b></i>
                                        </div>
                                        <div class="col-5" v-if="weightedAverage == ''">
                                            <i>Marks Obtained: &nbsp; <b
                                                    style="font-size: 16px;">{{roundToTwo(studentScore)}}</b></i>
                                        </div>
                                        <div class="col-5" v-else>
                                            <i>Marks Obtained: &nbsp; <b
                                                    style="font-size: 16px;">{{roundToTwo(totalAnnualStudentScore)}}</b></i>
                                        </div>
                                        <div class="col-2" v-if="weightedAverage == ''">
                                            <i>Position: &nbsp; <b style="font-size: 16px;">{{studentPosition}}</b></i>
                                        </div>
                                        <div class="col-2" v-else>
                                            <i>Position: &nbsp; <b
                                                    style="font-size: 16px;">{{cummulativeposition.overallPosition}}</b></i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>No. of Students in Class: &nbsp; <b
                                                    style="font-size: 16px;">{{population}}</b></i>
                                        </div>
                                        <div class="col-5">
                                            <i>No. of Times School Opened:</i>
                                        </div>
                                        <div class="col-2" v-if="weightedAverage == ''">
                                            <i>Percentage: &nbsp; <b
                                                    style="font-size: 16px;">{{roundToTwo((Number(studentScore)/Number(totalMark))*100)}}%</b></i>
                                        </div>
                                        <div class="col-2" v-else>
                                            <i>Percentage: &nbsp; <b
                                                    style="font-size: 16px;">{{roundToTwo((Number(totalAnnualStudentScore)/Number(totalMark))*100)}}%</b></i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-5">
                                            <i>Next Term Begins: {{sets.resumption_date}}</i>
                                        </div>
                                        <div class="col-5">
                                            <i>No. of Times Present:</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- this table shows the perfomance area of the students/pupils -->
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-7">
                                    <div style="border: black solid 1px;">
                                        <h6>PERFORMANCE IN SUBJECTS</h6>
                                    </div>
                                    <div v-if="weightedAverage == ''">
                                        <table>
                                            <tr>
                                                <th class="rot"><span class="wrap"></span></th>
                                                <th class="rot text-center" v-for="r in report" :key="r.id">
                                                    <span class="wrap1">{{r.subject_name}}</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; width: 35%;">Continous Assessment Score
                                                    ({{configuration.ca_max_score}})</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    {{r.ca | CATotal}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Examination Score
                                                    ({{configuration.exam_max_score}})</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    {{(r.exam_score)?r.exam_score:'-'}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Total Score
                                                    ({{configuration.exam_max_score + configuration.ca_max_score}})</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    <span v-if="r.status">{{r.exam_score | overallTotal(r.ca)}}</span>
                                                    <span v-else> - </span>
                                                </td>
                                            </tr>
                                            <!-- <tr>
                                                    <td style="font-size: 13px;width: 35%;">No.of Students Examined</td>
                                                    <td v-for="r in report" :key="r.id">

                                                    </td>
                                                </tr> -->

                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Highest Score/Term</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    <span v-if="r.status">{{(r.highest==0)?'-':r.highest}}</span>
                                                    <span v-else> - </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Lowest Score/Term</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    <span v-if="r.status"> {{(r.lowest==0)?'-':r.lowest}} </span>
                                                    <span v-else> - </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div v-else>
                                        <table>
                                            <tr>
                                                <th class="rot"><span class="wrap"></span></th>
                                                <th class="rot text-center" v-for="r in report" :key="r.id">
                                                    <span class="wrap1">{{r.subject_name}}</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; width: 35%;">Continous Assessment Score
                                                    ({{configuration.ca_max_score}})</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    {{r.ca | CATotal}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Examination Score
                                                    ({{configuration.exam_max_score}})</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    {{(r.exam_score)?r.exam_score:'-'}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Total Score
                                                    ({{configuration.exam_max_score + configuration.ca_max_score}})</td>
                                                <td class="text-center" v-for="r in report" :key="r.id">
                                                    <span v-if="r.status">{{r.exam_score | overallTotal(r.ca)}}</span>
                                                    <span v-else> - </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">
                                                    {{configuration.term_percentage == null ? '1st Term score (100)' :
                                                    '1st Term score (' +termHeaders.first_term + ')'}}
                                                </td>
                                                <td class="text-center" v-for="(r, index) in report" :key="r.id">
                                                    <span v-if="weightedAverage.first_term.length < 1"> - </span>
                                                    <span
                                                        v-if="weightedAverage.first_term.length > 1 && r.subject_id == weightedAverage.first_term[index].subject_id">
                                                        {{
                                                        weightedAverage.first_term[index].use_perc == 'no'
                                                        ? weightedAverage.first_term[index].totalcore
                                                        : weightedAverage.first_term[index].subject_average
                                                        }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">
                                                    {{configuration.term_percentage == null ? '2nd Term score (100)' :
                                                    '2nd Term score (' +termHeaders.second_term + ')'}}
                                                </td>
                                                <td class="text-center" v-for="(r, index) in report" :key="r.id">
                                                    <span v-if="weightedAverage.second_term.length < 1"> - </span>
                                                    <span
                                                        v-if="weightedAverage.second_term.length > 1 && r.subject_id == weightedAverage.second_term[index].subject_id">
                                                        {{
                                                        weightedAverage.second_term[index].use_perc == 'no'
                                                        ? weightedAverage.second_term[index].totalcore
                                                        : weightedAverage.second_term[index].subject_average
                                                        }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">
                                                    {{configuration.term_percentage == null ? '3rd Term score (100)' :
                                                    '3rd Term score (' +termHeaders.third_term + ')'}}
                                                </td>
                                                <td class="text-center" v-for="(r, index) in report" :key="r.id">
                                                    <span v-if="weightedAverage.third_term.length < 1"> - </span>
                                                    <span
                                                        v-if="weightedAverage.third_term.length > 1 && r.subject_id == weightedAverage.third_term[index].subject_id">
                                                        {{
                                                        weightedAverage.third_term[index].use_perc == 'no'
                                                        ? weightedAverage.third_term[index].totalcore
                                                        : weightedAverage.third_term[index].subject_average
                                                        }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">
                                                    Weighted Annual Score(100%)
                                                </td>
                                                <td class="text-center" v-for="(r, index) in report" :key="r.id">
                                                    {{weightedAverage | getAnnualScore(index)}}
                                                </td>
                                            </tr>
                                            <!-- <tr>
                                                <td style="font-size: 13px;width: 35%;">No.of Students Examined</td>
                                                <td v-for="r in report" :key="r.id">

                                                </td>
                                            </tr> -->

                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Highest Score/Term</td>
                                                <td class="text-center" v-for="(r,index) in report" :key="r.id">
                                                    {{cummulativeposition | getHighest(index)}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px;width: 35%;">Lowest Score/Term</td>
                                                <td class="text-center" v-for="(r,index) in report" :key="r.id">
                                                    {{cummulativeposition | getLowest(index)}}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <i>Class Teacher's Comment: {{user[0].teacher_comment}}</i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-md-12"></div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-md-12">
                                            <i>Name & Sign:</i>
                                        </div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-md-12">
                                            <i>Principal's Comment: {{user[0].admin_comment}}</i>
                                        </div>
                                    </div>
                                    <tr>
                                        <td v-if="user[0].promotion_recommendation">
                                            <h6><u> Promotion Status</u></h6>
                                            <p v-if="user[0].promotion_recommendation=='not promoted'">Not promoted, to
                                                repeat {{user[0].class_name}}</p>
                                            <div v-if="user[0].promotion_recommendation=='promoted'">
                                                <p v-if="nextclassname === 'graduated'"> Graduated</p>
                                                <p v-else> Promoted to {{nextclassname}}</p>
                                            </div>
                                            <div v-if="user[0].promotion_recommendation == 'promoted on trial'">
                                                <p v-if="nextclassname === 'graduated'">Graduated</p>
                                                <p v-else>Promoted on trial to {{ nextclassname }}</p>
                                            </div>

                                        </td>
                                    </tr>
                                    <div class="row my-2">
                                        <div class="col-md-12"></div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-md-12">
                                            <i>Signature/Date/School Stamp</i>
                                        </div>
                                    </div>
                                </div>
                                <!-- this table shows the Affective domain rating of the students/pupils -->
                                <div class="col-md-5">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="table-responsive">
                                                <table>
                                                    <tr>
                                                        <th colspan="2" style="font-size: 15px;">AFFECTIVE DOMAIN RATING
                                                        </th>
                                                        <th>1</th>
                                                        <th>2</th>
                                                        <th>3</th>
                                                        <th>4</th>
                                                        <th>5</th>
                                                    </tr>
                                                    <tr class="inner" v-for="(value,key, index) in affective"
                                                        :key="key">
                                                        <td>{{index+1}}</td>
                                                        <td>{{key}}</td>
                                                        <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <!-- this table shows the psycomotive domain and skills rating of the students/pupils -->
                                            <div class="table-responsive my-3">
                                                <table style="text-align:left;">
                                                    <tr>
                                                        <th colspan="2" style="font-size: 15px;">PSYCHOMOTOR/SKILLS</th>
                                                        <th>1</th>
                                                        <th>2</th>
                                                        <th>3</th>
                                                        <th>4</th>
                                                        <th>5</th>
                                                    </tr>
                                                    <tr class="inner" v-for="(value,key,index) in psychomotor"
                                                        :key="key">
                                                        <td>{{index+1}}</td>
                                                        <td>{{key}}</td>
                                                        <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- this table shows the code numbers and meaning for rating the students/pupils -->
                                        <div class="col-md-4">
                                            <div class="rating">
                                                <table style="text-align:center;">
                                                    <tr>
                                                        <th>KEY TO RATING</th>
                                                        <th>code</th>
                                                    </tr>
                                                    <tr>
                                                        <td>Excellent</td>
                                                        <td>=5</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Maintains High Level</td>
                                                        <td>=4</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Acceptance Level</td>
                                                        <td>=3</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Minimal Level</td>
                                                        <td>=2</td>
                                                    </tr>
                                                    <tr>
                                                        <td>No Regard</td>
                                                        <td>=1</td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <!-- this table shows the Club or Youth organization of the students/pupils -->
                                            <div class="organization my-3">
                                                <table>
                                                    <tr>
                                                        <th style="text-align:center;height: 40px;">CLUB, YOUTH
                                                            ORGANIZATION ETC.</th>
                                                    </tr>
                                                    <tr style="text-align:center; height: 40px;">
                                                        <td>Organization</td>
                                                    </tr>
                                                    <tr style="height: 20px;">
                                                        <td></td>
                                                    </tr>

                                                    <tr style="text-align:center; height: 40px;">
                                                        <td>Office Held</td>
                                                    </tr>
                                                    <tr style="height: 20px;">
                                                        <td></td>
                                                    </tr>

                                                    <tr style="text-align:center; height: 40px;">
                                                        <td>Significant Contributions</td>
                                                    </tr>
                                                    <tr style="height: 20px;">
                                                        <td></td>
                                                    </tr>

                                                </table>
                                            </div>
                                        </div>
                                        <!-- this table shows physical development and Health of the students/pupils -->
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <h4>PHYSICAL DEVELOPMENT & HEALTH</h4>
                                                <table>
                                                    <tr>
                                                        <th colspan="2">HEIGHT</th>
                                                        <th colspan="2">WEIGHT</th>
                                                        <th colspan="2">STUDENT'S HOUSE</th>
                                                    </tr>
                                                    <tr style="text-align: center; font-size: 13px;">
                                                        <td>Beginning of Term</td>
                                                        <td>End of Term</td>
                                                        <td>Beginning of Term</td>
                                                        <td>End of Term</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr style="text-align:right;font-size: 13px;">
                                                        <td>M</td>
                                                        <td>M</td>
                                                        <td>Kg</td>
                                                        <td>Kg</td>
                                                        <td></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </vue-easy-print>
            </div>
        </div>
        <!-- class teacher comment modal  -->
        <!-- <b-modal id="teacher-comment" hide-footer title="Class Teacher Comment" >
          <teachComment :my_modal="this.$bvModal" :regID="user[0].st_reg_id" />
        </b-modal> -->
        <!-- admin comment modal  -->
        <!-- <b-modal id="admin-comment" hide-footer title="Head of School Comment" >
          <admincomment :my_modal="this.$bvModal" :regID="user[0].st_reg_id" />
        </b-modal> -->
    </div>
</template>
<script>

import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
// import Statistics from '@/components/App/UsersManager/Partials/Statistics';
import PrintHeaderInfo from './Partials/PrintHeaderInfo'
import HeaderBox from './Partials/HeaderBox';
// import teachComment from "./TeacherComment"
// import admincomment from "./AdminComment"

import vueEasyPrint from "vue-easy-print";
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
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    // "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeaderInfo,
    // admincomment,
    // teachComment,
    'vue-easy-print' : vueEasyPrint
  },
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
    cummulativeposition: {}

  },
  metaInfo() {
    return {
      title: "EDUMOEST - Student Result"
    };
  },
  mounted(){
    this.totalObtainableMarks();
    // this.getNomenclature();
    this.getStudentTotalFromFront();
    this.getStudentAnnualTotalFromFront();
    // this.getnextclass();


    if(this.configuration.term_percentage != null){
      this.termHeaders = JSON.parse(this.configuration.term_percentage);
    }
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
      this.totalMark = this.report.length*100;
      this.report.forEach(element=>{
        if(element.status){
          let caScore = 0;
          if(element.ca.length > 0){
            caScore= Object.values(element.ca).reduce(function(total, currentValue){
                return total + currentValue;
              });
          }
          this.studentMark += (caScore+Number(element.exam_score))
        }
      });
      this.studentAverage = this.roundToTwo(this.studentMark/this.report.length)
    },
    roundToTwo(num) {
        return +(Math.round(num + "e+2")  + "e-2");
    },
    printDemo(){
        this.$refs.easyPrint.print();
    },
  },
filters: {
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
            return (sum == '--' || sum=='-')?'-':+(Math.round((sum+ex)));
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
}
</script>
<style scoped>
  table, th, tr, td{
    border: black solid 1px;
}
.rot{
    position: relative;
    height: 255px;
    white-space: nowrap;
    width: 200px;
}
.wrap1{
   writing-mode: vertical-rl;
     transform: rotateZ(180deg);
     white-space: nowrap;
     text-align: center;
}
.wrap{
    position: absolute;
    transform: rotate(-90deg);
}

</style>
