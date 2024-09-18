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
                        <div class="container">
                            <print-header />
                            <!-- =============== TITLE AND LOGO ENDS ================= -->

                            <!-- =============== SCHOOL DETAILS ================= -->
                            <h3 class="text-center underline mt-3">
                                {{user[0].class_name + ' ' +user[0].arm_name+' ( ' +sesterm[0].session.session_name + '
                                - ' + sesterm[0].term.term_name + ' )'}}
                            </h3>
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-9 col-8">
                                        <p>STUDENT ID: &nbsp; <b style="font-size: 18px;">{{user[0].user_id}}</b></p>
                                    </div>
                                    <div class="col-sm-3 col-4">
                                        <p>CLASS POPULATION: &nbsp; <b style="font-size: 18px;">{{population}}</b></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-9 col-8">
                                        <p>STUDENT NAME: &nbsp; <b style="font-size: 18px;">{{user[0].lname + ' ' +
                                                user[0].fname + ' ' + user[0].mname}}</b></p>
                                    </div>
                                    <div class="col-sm-3 col-4">
                                        <p>SEX: &nbsp; <b class="text-capitalize"
                                                style="font-size: 18px;">{{user[0].sex}}</b></p>
                                    </div>
                                </div>
                            </div>
                            <!-- =============== SCHOOL DETAILS ENDS ================= -->

                            <h3 class="text-center underline performance">PERFORMANCE IN SUBJECTS</h3>

                            <!-- =============== RESULT TABLE PER SUBJECT ================= -->
                            <div class="container" v-if="weightedAverage == ''">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th></th>
                                            <th class="th text-center">
                                                <span class="rotate ">Marks Obtainable</span>
                                            </th>
                                            <th height="50%" class="th text-center" v-for="r in report" :key="r.id">
                                                <span class="rotate mv">
                                                    {{r.subject_name}}
                                                </span>
                                            </th>
                                        </tr>
                                        <!-- <tr>
                                            <th>Attendance (%)</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr> -->

                                        <tr>
                                            <th>Cont. Assess. Scores</th>
                                            <th class="text-center">{{configuration.ca_max_score}}</th>
                                            <th class="text-center" v-for="r in report" :key="r.id">
                                                {{r.ca | CATotal}}
                                            </th>
                                        </tr>

                                        <tr>
                                            <th>Exam Scores</th>
                                            <th class="text-center">{{configuration.exam_max_score}}</th>
                                            <th class="text-center" v-for="r in report" :key="r.id">
                                                {{(r.exam_score)?r.exam_score:'-'}}</th>
                                        </tr>
                                        <tr>
                                            <th>Weighted Average</th>
                                            <th class="text-center"> {{configuration.exam_max_score +
                                                configuration.ca_max_score}}</th>
                                            <th class="text-center" v-for="r in report" :key="r.id">
                                                <span v-if="r.status">{{r.exam_score | overallTotal(r.ca)}}</span>
                                                <span v-else> - </span>
                                            </th>
                                        </tr>
                                        <!-- <tr>
                                            <th>Teachers Signature</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr> -->
                                    </table>
                                </div>

                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-10 mt-3" v-if="nomenclature == ''">
                                            <p>Class Teachers's Comment: {{user[0].teacher_comment}}</p>
                                            <p>Head of School Comment: {{user[0].admin_comment}}</p>
                                        </div>
                                        <div class="col-md-10 mt-3" v-if="nomenclature != ''">
                                            <p>{{teacherNomen}} Comment: {{user[0].teacher_comment}}</p>
                                            <p>{{adminNomen}} Comment: {{user[0].admin_comment}}</p>
                                        </div>

                                        <div class="col-md-2">

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="container" v-else>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th></th>
                                            <th class="th text-center">
                                                <span class="rotate ">Marks Obtainable</span>
                                            </th>
                                            <th height="50%" class="th text-center" v-for="r in report" :key="r.id">
                                                <span class="rotate mv">
                                                    {{r.subject_name}}
                                                </span>
                                            </th>
                                        </tr>
                                        <!-- <tr>
                                            <th>Attendance (%)</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr> -->

                                        <tr>
                                            <th>Cont. Assess. Scores</th>
                                            <th class="text-center">{{configuration.ca_max_score}}</th>
                                            <th class="text-center" v-for="r in report" :key="r.id">
                                                {{r.ca | CATotal}}
                                            </th>
                                        </tr>

                                        <tr>
                                            <th>Exam Scores</th>
                                            <th class="text-center">{{configuration.exam_max_score}}</th>
                                            <th class="text-center" v-for="r in report" :key="r.id">
                                                {{(r.exam_score)?r.exam_score:'-'}}</th>
                                        </tr>
                                        <tr>
                                            <th>Weighted Average</th>
                                            <th class="text-center"> {{configuration.exam_max_score +
                                                configuration.ca_max_score}}</th>
                                            <th class="text-center" v-for="r in report" :key="r.id">
                                                <span v-if="r.status">{{r.exam_score | overallTotal(r.ca)}}</span>
                                                <span v-else> - </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>1st Term Score</th>
                                            <th class="text-center">
                                                {{configuration.term_percentage == null ? '100' :
                                                termHeaders.first_term}}
                                            </th>
                                            <th class="text-center" v-for="(r, index) in report" :key="r.id">
                                                <span v-if="weightedAverage.first_term.length < 1"> - </span>
                                                <span
                                                    v-if="weightedAverage.first_term.length > 1 && r.subject_id == weightedAverage.first_term[index].subject_id">
                                                    {{
                                                    weightedAverage.first_term[index].use_perc == 'no'
                                                    ? weightedAverage.first_term[index].totalcore
                                                    : weightedAverage.first_term[index].subject_average
                                                    }}
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>2nd Term Score</th>
                                            <th class="text-center">
                                                {{configuration.term_percentage == null ? '100' :
                                                termHeaders.second_term}}
                                            </th>
                                            <th class="text-center" v-for="(r, index) in report" :key="r.id">
                                                <span v-if="weightedAverage.second_term.length < 1"> - </span>
                                                <span
                                                    v-if="weightedAverage.second_term.length > 1 && r.subject_id == weightedAverage.second_term[index].subject_id">
                                                    {{
                                                    weightedAverage.second_term[index].use_perc == 'no'
                                                    ? weightedAverage.second_term[index].totalcore
                                                    : weightedAverage.second_term[index].subject_average
                                                    }}
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>3rd Term Score</th>
                                            <th class="text-center">
                                                {{configuration.term_percentage == null ? '100' :
                                                termHeaders.third_term}}
                                            </th>
                                            <th class="text-center" v-for="(r, index) in report" :key="r.id">
                                                <span v-if="weightedAverage.third_term.length < 1"> - </span>
                                                <span
                                                    v-if="weightedAverage.third_term.length > 1 && r.subject_id == weightedAverage.third_term[index].subject_id">
                                                    {{
                                                    weightedAverage.third_term[index].use_perc == 'no'
                                                    ? weightedAverage.third_term[index].totalcore
                                                    : weightedAverage.third_term[index].subject_average
                                                    }}
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Weighted Annual Score</th>
                                            <th class="text-center">100</th>
                                            <th class="text-center" v-for="(r, index) in report" :key="r.id">
                                                {{weightedAverage | getAnnualScore(index)}}
                                            </th>
                                        </tr>
                                        <!-- <tr>
                                            <th>Teachers Signature</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                        </tr> -->
                                    </table>
                                </div>

                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-10 mt-3" v-if="nomenclature == ''">
                                            <p>Class Teachers's Comment: {{user[0].teacher_comment}}</p>
                                            <p>Head of School Comment: {{user[0].admin_comment}}</p>
                                        </div>
                                        <div class="col-md-10 mt-3" v-if="nomenclature != ''">
                                            <p>{{teacherNomen}} Comment: {{user[0].teacher_comment}}</p>
                                            <p>{{adminNomen}} Comment: {{user[0].admin_comment}}</p>
                                        </div>
                                        <div class="col-md-2">
                                            <tr>
                                                <td v-if="user[0].promotion_recommendation">
                                                    <h6><u> Promotion Status</u></h6>
                                                    <p v-if="user[0].promotion_recommendation=='not promoted'">Not
                                                        promoted, to repeat {{user[0].class_name}}</p>
                                                    <div v-if="user[0].promotion_recommendation=='promoted'">
                                                        <p v-if="nextclassname === 'graduated'"> Graduated</p>
                                                        <p v-else> Promoted to {{nextclassname}}</p>
                                                    </div>
                                                    <div
                                                        v-if="user[0].promotion_recommendation == 'promoted on trial'">
                                                        <p v-if="nextclassname === 'graduated'">Graduated</p>
                                                        <p v-else>Promoted on trial to {{ nextclassname }}</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- =============== RESULT TABLE PER SUBJECT ENDS ================= -->
                            <!-- =============== SPECIAL REPORT ON AFFECTIVE DOMAIN ================= -->

                            <div class="container mt-3">
                                <div class="row">
                                    <div class="col-6 affective">
                                        <h3 class="underline text-center">SPECIAL REPORTS ON AFFECTIVE DOMAIN</h3>
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-center">1</th>
                                                    <th class="text-center">2</th>
                                                    <th class="text-center">3</th>
                                                    <th class="text-center">4</th>
                                                    <th class="text-center">5</th>
                                                </tr>
                                                <tr v-for="(value,key,index) in psychomotor" :key="key">
                                                    <td class="text-center"> {{index+1}} </td>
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

                                    <!-- =============== SPECIAL REPORT ON AFFECTIVE DOMAIN ================= -->

                                    <!-- =============== REPORT ON PSYCHOMOTOR/SKILLS ================= -->

                                    <div class="col-6 psychomotor">
                                        <h3 class="underline text-center">REPORTS ON PSYCHOMOTOR/SKILLS</h3>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th></th>
                                                <th> Skills</th>
                                                <th>1</th>
                                                <th>2</th>
                                                <th>3</th>
                                                <th>4</th>
                                                <th>5</th>
                                            </tr>
                                            <tr v-for="(value,key,index) in affective" :key="key">
                                                <td class="text-center"> {{index+1}} </td>
                                                <td>{{key}}</td>
                                                <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                            </tr>
                                        </table>
                                        <!-- ============== SUMMARY AND RATINGS ================ -->
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-md-2"> Summary:-</div>
                                                <div class="col-md-3">Obtainable = </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-md-3">Obtained =</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-md-3 mt-3 underline">Rating</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-4 col-md-3">Excellent</div>
                                                <div class="col-4 col-md-2">=</div>
                                                <div class="col-4 col-md-2">5</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-4 col-md-3">Good</div>
                                                <div class="col-4 col-md-2">=</div>
                                                <div class="col-4 col-md-2">4</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-4 col-md-3">Average</div>
                                                <div class="col-4 col-md-2">=</div>
                                                <div class="col-4 col-md-2">3</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-4 col-md-3">Below Avg.</div>
                                                <div class="col-4 col-md-2">=</div>
                                                <div class="col-4 col-md-2">2</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-2"> </div>
                                                <div class="col-4 col-md-3">Unsatisfactory</div>
                                                <div class="col-4 col-md-2">=</div>
                                                <div class="col-4 col-md-2">1</div>
                                            </div>
                                        </div>
                                        <!-- ============== SUMMARY AND RATINGS ENDS ================ -->
                                    </div>
                                </div>
                            </div>

                            <!-- =============== REPORT ON PSYCHOMOTOR/SKILLS ================= -->

                            <!-- =============== PHYSICAL DEVELOPMENT & HEALTH ================= -->

                            <div class="container">
                                <h3 class="underline mt-3 text-center">PHYSICAL DEVELOPMENT & HEALTH</h3>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <tr>
                                            <td colspan=2 class="text-center">HEIGHT</td>
                                            <td colspan=2 class="text-center">WEIGHT</td>
                                            <td class="text-center" rowspan="2">No. of Days Absent Due to illness</td>
                                            <td class="text-center" rowspan="2">Nature of illness</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">Beginning of Term</td>
                                            <td class="text-center">End of Term</td>
                                            <td class="text-center">Beginning of Term</td>
                                            <td class="text-center">End of Term</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">m</td>
                                            <td class="text-center">m</td>
                                            <td class="text-center">Kg</td>
                                            <td class="text-center">Kg</td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <!-- =============== PHYSICAL DEVELOPMENT & HEALTH ENDS ================= -->

                            <!-- =============== CLUBS, YOUTH ORGANIZATIONS, ETC ================= -->
                            <div class="container">
                                <h3 class="underline mt-3 text-center">CLUBS, YOUTH ORGANIZATIONS, ETC</h3>
                                <table class="table table-bordered">
                                    <tr>
                                        <td class="text-center">Organization</td>
                                        <td class="text-center">Office Head</td>
                                        <td class="text-center p-3">Significant Contributions</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>
                            </div>
                            <!-- =============== CLUBS, YOUTH ORGANIZATIONS, ETC ================= -->

                            <!-- =============== TEACHER'S, PRINCIPAL AND PARENT'S COMMENT ================= -->
                            <div class="container mt-5">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p>Teacher's General Comments: {{user[0].teacher_comment}}</p>
                                            </div>
                                            <div class="col-md-7">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p>Signature:</p>
                                            </div>
                                            <div class="col-md-7">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <p>Principal's Remarks: {{user[0].admin_comment}}</p>
                                            </div>
                                            <div class="col-md-9"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p>Signature/Stamp:</p>
                                            </div>
                                            <div class="col-md-7"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <p>Parent Name:</p>
                                            </div>
                                            <div class="col-md-9">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p>Signature:</p>
                                            </div>
                                            <div class="col-md-7">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <p>( Please return this card to the school on: {{sets.closing_date}} )
                                                </p>
                                            </div>
                                            <div class="col-md-7">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <!-- <p></p> -->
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
          <admincomment :my_modal="this.$bvModal" :regID="user[0].st_reg_id"/>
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
import vueEasyPrint from "vue-easy-print";
// import teachComment from "./TeacherComment"
// import admincomment from "./AdminComment"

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
        population:'',
        affective:{},
        psychomotor:{},
        sets:[],
        weightedAverage: {},
        cummulativeposition: {},

    },
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    // "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeaderInfo,
    'vue-easy-print' : vueEasyPrint,
    // admincomment,
    // teachComment,
  },
  metaInfo() {
    return {
      title: "EDUMOEST - Student Result"
    };
  },
  mounted(){
    // this.getnextclass();
    // this.getNomenclature();
    if(this.configuration.term_percentage != null){
      this.termHeaders = JSON.parse(this.configuration.term_percentage);
    }
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
        loading: false,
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
    printDemo(){
      this.$refs.easyPrint.print();
    },
    roundToTwo(num) {
        return +(Math.round(num + "e+2")  + "e-2");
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
 body{
        font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    }
    .mv, .mv1, .mv2{
        left:-35px;
        transform: rotate(-90deg);
        bottom: 42px;
    }
    .size{
        font-size: 14px;
    }
    .mv1{
        bottom: 60px;
    }
    .mv-down, .mv-down-1{
        top: 70px;
        position: absolute;
        left: 30px;
    }
    .mv-down-1{
        left: 6px;
    }
    .ti{
        left:7px;
    }

    .th{
        position: relative;
        white-space: nowrap;
    }
    .td{
        position: relative;
    }
    .underline{
        text-decoration: underline;
    }
    .rotate{
        writing-mode: vertical-rl;
        transform: rotateZ(180deg);
        white-space: nowrap;
        text-align: center;
    }
    @media only screen and (max-width: 526px) {

        .la {
            position: absolute;
            right: -30px;
        }
        .ro{
            left:-15px;
            transform: rotate(-90deg);
            bottom: 40px;
        }
        .do{
            text-align: center;
        }
    }

    @media only screen and (max-width: 726px) {

        .la {
            position: absolute;
            right: -30px;
        }
        .ro{
            left:-15px;
            transform: rotate(-90deg);
            bottom: 40px;
        }
        .do{
            text-align: center;
        }
    }
    @media only screen and (max-width: 790px) {
        .la {
            position: absolute;
            right: -30px;
        }
        .ro{
            left:-15px;
            transform: rotate(-90deg);
            bottom: 40px;
        }
        .do{
            text-align: center;
        }

    }

</style>
