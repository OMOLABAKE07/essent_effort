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
                    <div v-if="nomenclature != ''">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('teacher-comment')"
                        v-if="userHasPermission('result.view.commentbank')"
                      >
                        <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                        <span>{{teacherNomen}} Comment</span>
                      </button>
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('admin-comment')"
                        v-if="userHasPermission('result.view.commentbank')"
                      >
                        <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                        <span>{{adminNomen}} Comment</span>
                    </button>
                    </div>
                    <div v-if="nomenclature == ''">
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('teacher-comment')"
                        v-if="userHasPermission('result.view.commentbank')"
                      >
                        <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                        <span>Class Teacher Comment</span>
                      </button>
                      <button
                        type="button"
                        tabindex="0"
                        class="dropdown-item"
                        @click="$bvModal.show('admin-comment')"
                        v-if="userHasPermission('result.view.commentbank')"
                      >
                        <i class="pe-7s-comment icon-gradient bg-grow-early mr-2"></i>
                        <span>Head of School Comment</span>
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
                <div v-if="weightedAverage == ''">
                  <header-box :user="user" :sesterm="sesterm" :population="population" :studentAverage="studentAverage"/>
                </div>
                <div v-else>
                  <header-box :user="user" :sesterm="sesterm" :population="population" :studentAverage="annualStudentAverage"/>
                </div>
                <div style="clear:both;"></div>
                <strong>Student ID: </strong> ({{user[0].user_id}})
                <div>
                    <div class="divBody" v-if="weightedAverage == ''">
                      <div class="cog-domain ">
                          <p>Cognitive Domain</p>
                          <table style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr class="inner">
                                  <td style="width:30%; vertical-align:bottom;">Subject</td>
                                  <td v-for="(t,index) in tests" :key="t.index">
                                    <center><p class="rotate">Test {{index+1}} ({{t[1].max_score}}%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Average ({{configuration.ca_max_score}}%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Exam ({{configuration.exam_max_score}}%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Total(100%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center" style="right:-30px;">Highest Class Score</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center" style="right:-30px;">Lowest Class Score</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Subject Position</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center" style="right:-3px;">Grade</p></center>
                                  </td>
                                  <td style="vertical-align: bottom;">
                                    <center><p>Grade Remark</p></center>
                                  </td>
                              </tr>
                              <tr class="inner" v-for="r in report" :key="r.id">
                                  <td>{{r.subject_name}}</td>
                                  <td class="text-center" v-for="(ca,i) in r.ca" :key="i">{{(ca != '-')?roundToTwo(ca):ca}}</td>
                                  <td class="text-center">{{r.ca | CATotal}}</td>
                                  <td class="text-center">{{(r.exam_score)?r.exam_score:'-'}}</td>
                                  <td class="text-center">
                                    <span v-if="r.status">{{r.exam_score | overallTotal(r.ca)}}</span>
                                    <span v-else> - </span>
                                  </td>
                                  <td class="text-center">
                                    <span v-if="r.status">{{(r.highest==0)?'-':r.highest}}</span>
                                    <span v-else> - </span>
                                  </td>
                                  <td class="text-center">
                                    <span v-if="r.status"> {{r.lowest}} </span>
                                    <span v-else> - </span>
                                  </td>
                                  <td class="text-center">
                                    <span v-if="r.status"> {{(r.position)?r.position:'-'}}</span>
                                    <span v-else> - </span>
                                  </td>
                                  <td class="text-center">{{r.exam_score | getGrade(r.ca,grade)}}</td>
                                  <td class="text-center">{{r.exam_score | getRemark(r.ca,grade)}}</td>
                              </tr>
                          </table>
                          <p>Comment / Observation</p>
                          <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr>
                                  <td v-if="nomenclature == ''">
                                    <h6><u> Head of School Comment</u></h6>
                                      <p>{{user[0].admin_comment}}</p>

                                      <h6><u> Class teacher Comment</u></h6>
                                      <p>{{user[0].teacher_comment}}</p>
                                  </td>

                                  <td v-if="nomenclature != ''">
                                    <h6><u> {{adminNomen}} Comment</u></h6>
                                      <p>{{user[0].admin_comment}}</p>

                                      <h6><u> {{teacherNomen}} Comment</u></h6>
                                      <p>{{user[0].teacher_comment}}</p>
                                  </td>
                              </tr>
                          </table>
                          <div class="keys-promotion" >
                              <div class="cog-domain keys promo">
                                  <p>Cognitive Keys</p>
                                  <div class="box1">
                                    <table class="table table-sm"  style="width:100%;">
                                        <thead>
                                          <tr>
                                            <th>Score Range</th>
                                            <th>Remark</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                          <tr v-for="gd in grade" :key="gd.id">
                                              <td>{{gd.min_score}} - {{gd.max_score}}</td>
                                              <td>{{gd.remark}}</td>
                                          </tr>
                                        </tbody>
                                      </table>
                                  </div>
                              </div>
                              <div class="promotion">
                                  <div class="box1">
                                      <table class="table table-sm">
                                          <tr>
                                              <td>This Term Ends</td>
                                              <th class="align-right">{{sets.closing_date}}</th>
                                          </tr>
                                          <tr>
                                              <td>Next Term Begins</td>
                                              <th class="align-right">{{sets.resumption_date}}</th>
                                          </tr>
                                      </table>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <div class="affect-domain ">
                          <p>Affective Domain</p>
                          <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr>
                                  <td rowspan="2">
                                      Behaviours
                                  </td>
                                  <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
                              </tr>
                              <tr class="inner">
                                  <td>5</td>
                                  <td>4</td>
                                  <td>3</td>
                                  <td>2</td>
                                  <td>1</td>
                              </tr>
                              <tr class="inner" v-for="(value,key) in affective" :key="key">
                                  <td>{{key}}</td>
                                  <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 1"></span></td>
                              </tr>
                          </table>

                          <p>Psychomotor Domain</p>
                          <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr>
                                  <td rowspan="2">
                                      Skills
                                  </td>
                                  <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
                              </tr>
                              <tr class="inner">
                                  <!-- <td>6</td> -->
                                  <td>5</td>
                                  <td>4</td>
                                  <td>3</td>
                                  <td>2</td>
                                  <td>1</td>
                              </tr>
                              <tr class="inner" v-for="(value,key) in psychomotor" :key="key">
                                  <td>{{key}}</td>
                                  <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 1"></span></td>
                              </tr>
                          </table>

                          <div class="box1">
                              <table class="table table-sm">
                                  <tr>
                                      <td style="text-align:center; border-bottom:2px solid;">
                                          <strong>Total Score</strong> <br>
                                          {{roundToTwo(totalStudentScore)}}/{{totalMark}}
                                      </td>
                                  </tr>
                                  <tr style="text-align:center; border-bottom:2px solid;">
                                      <td style="text-align:center;">
                                        <strong>Class Position</strong> <br>
                                          {{studentPosition}}
                                      </td>
                                  </tr>
                                  <tr>
                                      <td style="text-align:center;">
                                          <strong>Percentage</strong> <br>
                                          {{roundToTwo((Number(totalStudentScore)/Number(totalMark))*100)}}%
                                      </td>
                                  </tr>
                              </table>
                          </div>
                      </div>
                      <div class="clear-fix"></div>
                    </div>
                    <div class="divBody" v-else>
                      <div class="cog-domain ">
                          <p>Cognitive Domain</p>
                          <table style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr class="inner">
                                  <td style="width:30%; vertical-align:bottom;">Subject</td>
                                  <td v-for="(t,index) in tests" :key="index">
                                    <center><p class="rotate">Test {{index+1}} ({{t[1].max_score}}%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Average ({{configuration.ca_max_score}}%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Exam ({{configuration.exam_max_score}}%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Total(100%)</p></center>
                                  </td>
                                  <td>
                                    <center>
                                      <p class="rotate text-center">
                                        {{configuration.term_percentage == null ? '1st Term score (100%)' : '1st Term score (' +termHeaders.first_term + '%)'}}
                                      </p>
                                    </center>
                                  </td>
                                  <td>
                                    <center>
                                      <p class="rotate text-center">
                                        {{configuration.term_percentage == null ? '2nd Term score (100%)' : '2nd Term score (' +termHeaders.second_term + '%)'}}
                                      </p>
                                    </center>
                                  </td>
                                  <td>
                                    <center>
                                      <p class="rotate text-center">
                                        {{configuration.term_percentage == null ? '3rd Term score (100%)' : '3rd Term score (' +termHeaders.third_term + '%)'}}
                                      </p>
                                    </center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Weighted Annual Score(100%)</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center" style="right:-30px;">Highest Class Score</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center" style="right:-30px;">Lowest Class Score</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center">Subject Position</p></center>
                                  </td>
                                  <td>
                                    <center><p class="rotate text-center" style="right:-3px;">Grade</p></center>
                                  </td>
                                  <td style="vertical-align: bottom;">
                                    <center><p>Grade Remark</p></center>
                                  </td>
                              </tr>
                              <tr class="inner" v-for="(r, index) in report" :key="index">
                                  <td>{{r.subject_name}}</td>
                                  <td class="text-center" v-for="(ca,i) in r.ca" :key="i">{{(ca != '-')?roundToWhole(ca):ca}}</td>
                                  <td class="text-center">{{r.ca | CATotal}}</td>
                                  <td class="text-center">{{roundToWhole(r.exam_score)?r.exam_score:'-'}}</td>
                                  <td class="text-center">
                                    <span v-if="r.status">{{r.exam_score | overallTotal(r.ca)}}</span>
                                    <span v-else> - </span>
                                  </td>
                                  <td class="text-center">
                                    <span v-if="weightedAverage.first_term.length < 1"> - </span>
                                    <span v-if="weightedAverage.first_term.length > 1 && r.subject_id == weightedAverage.first_term[index].subject_id">
                                      {{
                                        weightedAverage.first_term[index].use_perc == 'no'
                                        ? roundToWhole(weightedAverage.first_term[index].totalcore)
                                        : roundToWhole(weightedAverage.first_term[index].subject_average)
                                      }}
                                    </span>
                                  </td>
                                  <td class="text-center">
                                    <span v-if="weightedAverage.second_term.length < 1"> - </span>
                                    <span v-if="weightedAverage.second_term.length > 1 && r.subject_id == weightedAverage.second_term[index].subject_id">
                                      {{
                                        weightedAverage.second_term[index].use_perc == 'no'
                                        ? roundToWhole(weightedAverage.second_term[index].totalcore)
                                        : roundToWhole(weightedAverage.second_term[index].subject_average)
                                      }}
                                    </span>
                                  </td>
                                  <td class="text-center">
                                    <span v-if="weightedAverage.third_term.length < 1"> - </span>
                                    <span v-if="weightedAverage.third_term.length > 1 && r.subject_id == weightedAverage.third_term[index].subject_id">
                                      {{
                                        weightedAverage.third_term[index].use_perc == 'no'
                                        ? roundToWhole(weightedAverage.third_term[index].totalcore)
                                        : roundToWhole(weightedAverage.third_term[index].subject_average)
                                      }}
                                    </span>
                                  </td>
                                  <td class="text-center">
                                    {{weightedAverage | getAnnualScore(index)}}
                                  </td>
                                  <td class="text-center">
                                    <span>{{cummulativeposition | getHighest(index)}}</span>
                                  </td>
                                  <td class="text-center">
                                    <span>{{cummulativeposition | getLowest(index)}}</span>
                                  </td>
                                  <td class="text-center">
                                    <span>{{cummulativeposition | getSubjectPosition(index)}}</span>
                                  </td>
                                  <td class="text-center">{{weightedAverage | getAnnualGrade(index,grade)}}</td>
                                  <td class="text-center">{{weightedAverage | getAnnualGradeRemark(index,grade)}}</td>
                              </tr>
                          </table>
                          <p>Comment / Observation</p>
                          <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr>
                                  <td v-if="nomenclature == ''">
                                    <h6><u> Head of School Comment</u></h6>
                                      <p>{{user[0].admin_comment}}</p>

                                      <h6><u> Class teacher Comment</u></h6>
                                      <p>{{user[0].teacher_comment}}</p>
                                  </td>

                                  <td v-if="nomenclature != ''">
                                    <h6><u> {{adminNomen}} Comment</u></h6>
                                      <p>{{user[0].admin_comment}}</p>

                                      <h6><u> {{teacherNomen}} Comment</u></h6>
                                      <p>{{user[0].teacher_comment}}</p>
                                  </td>
                              </tr>
                              <tr>
                                <td v-if="user[0].promotion_recommendation">
                                  <h6><u> Promotion Status</u></h6>
                                  <p v-if="user[0].promotion_recommendation=='not promoted'">Not promoted, to repeat {{user[0].class_name}}</p>
                                  <div v-if="user[0].promotion_recommendation=='promoted'">
                                    <p v-if="nextclassname === 'graduated'"> Graduated</p>
                                    <p v-else> Promoted to {{nextclassname}}</p>
                                  </div>
                                  <div
                        v-if="user[0].promotion_recommendation == 'promoted on trial'"
                      >
                        <p v-if="nextclassname === 'graduated'">Graduated</p>
                        <p v-else>Promoted on trial to {{ nextclassname }}</p>
                      </div>
                                </td>
                              </tr>
                          </table>
                          <div class="keys-promotion" >
                              <div class="cog-domain keys promo">
                                  <p>Cognitive Keys</p>
                                  <div class="box1">
                                    <table class="table table-sm"  style="width:100%;">
                                        <thead>
                                          <tr>
                                            <th>Score Range</th>
                                            <th>Remark</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                          <tr v-for="gd in grade" :key="gd.id">
                                              <td>{{gd.min_score}} - {{gd.max_score}}</td>
                                              <td>{{gd.remark}}</td>
                                          </tr>
                                        </tbody>
                                      </table>
                                  </div>
                              </div>
                              <div class="promotion">
                                  <div class="box1">
                                      <table class="table table-sm">
                                          <tr>
                                              <td>This Term Ends</td>
                                              <th class="align-right">{{sets.closing_date}}</th>
                                          </tr>
                                          <tr>
                                              <td>Next Term Begins</td>
                                              <th class="align-right">{{sets.resumption_date}}</th>
                                          </tr>
                                      </table>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <div class="affect-domain ">
                          <p>Affective Domain</p>
                          <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr>
                                  <td rowspan="2">
                                      Behaviours
                                  </td>
                                  <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
                              </tr>
                              <tr class="inner">
                                  <td>5</td>
                                  <td>4</td>
                                  <td>3</td>
                                  <td>2</td>
                                  <td>1</td>
                              </tr>
                              <tr class="inner" v-for="(value,key) in affective" :key="key">
                                  <td>{{key}}</td>
                                  <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 1"></span></td>
                              </tr>
                          </table>

                          <p>Psychomotor Domain</p>
                          <table  style="width:100%; border:2px solid; margin-bottom:10px;">
                              <tr>
                                  <td rowspan="2">
                                      Skills
                                  </td>
                                  <td colspan="6" style="border:2px solid;"><center>Rating</center></td>
                              </tr>
                              <tr class="inner">
                                  <!-- <td>6</td> -->
                                  <td>5</td>
                                  <td>4</td>
                                  <td>3</td>
                                  <td>2</td>
                                  <td>1</td>
                              </tr>
                              <tr class="inner" v-for="(value,key) in psychomotor" :key="key">
                                  <td>{{key}}</td>
                                  <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                  <td><span class="fa fa-check" v-if="value == 1"></span></td>
                              </tr>
                          </table>

                          <div class="box1">
                              <table class="table table-sm">
                                  <tr>
                                      <td style="text-align:center; border-bottom:2px solid;">
                                          <strong>Total Score</strong> <br>
                                          {{roundToTwo(totalAnnualStudentScore)}}/{{totalMark}}
                                      </td>
                                  </tr>
                                  <tr style="text-align:center; border-bottom:2px solid;">
                                      <td style="text-align:center;">
                                        <strong>Class Position</strong> <br>
                                          {{cummulativeposition.overallPosition}}
                                      </td>
                                  </tr>
                                  <tr>
                                      <td style="text-align:center;">
                                          <strong>Percentage</strong> <br>
                                          {{roundToTwo((Number(totalAnnualStudentScore)/Number(totalMark))*100)}}%
                                      </td>
                                  </tr>
                              </table>
                          </div>
                      </div>
                      <div class="clear-fix"></div>
                    </div>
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
    cummulativeposition: {}
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeader,
    'vue-easy-print' : vueEasyPrint,
    admincomment,
    teachComment
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Student Reportsheet"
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
      return (sum == '--' || sum=='-')?'-':+(Math.round(sum));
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
    // this.totalObtainableMarks();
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
  .profile{
    color: #16181b !important;
  }
  .profile:hover{
    text-decoration: none !important;
  }
  .img{
    width: 40px;
    height: 40px;
  }

  .align-right {
      text-align: right;
  }
  .divBody {
    display: flex;
    justify-content: space-between;
  }
  .cog-domain{
     flex:3;
     margin: 3px;
  }
  .cog-domain > p{
    border-radius: 6px 6px 0px 0px;
    border:2px solid;
    padding: 10px;
    margin:0px;
  }
  .affect-domain{
      flex:1;
      margin: 3px;
  }
  .affect-domain > p{
        border-radius: 6px 6px 0px 0px;
        border:2px solid;
        padding: 10px;
        margin:0px;
  }
  .rotate{
     writing-mode: vertical-rl;
     transform: rotateZ(180deg);
     white-space: nowrap;
     text-align: center;
  }
  .inner >td{
      border: 2px solid;
  }
  .keys-promotion{
    display: flex;
    justify-content: space-between;
  }
  .keys{
      flex:1;
      margin: 3px;
  }
  .promotion{
      flex:1;
       margin: 3px;
  }
  .box1{
      border:2px solid black;
      margin-bottom:10px;
      border-radius: 8px  !important;
  }
  .table, tr, th,td {
      border: none;
  }
  td{
    padding-left: 8px;
  }
  @media print{
    .promo{
      display: none;
    }
  }

</style>
