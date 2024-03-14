<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Result Broadsheet</h4>
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
            <button
              class="btn btn-primary"
              v-if="
                filters.classId != '' &&
                filters.programme_id != '' &&
                filters.session_term_id != ''
              "
              @click="downloadBroadsheet"
            >
              <span class="fa fa-print mr-2"></span> Export Broadsheet
            </button>
          </div>
        </div>
        <div class="card-body">
          <!-- Filter section -->
          <div class="row">
            <div
              class="col-md-3 mb-3"
              v-if="this.$page.props.auth.user.user_type_id == 1"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">LGA</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.lga"
                  @change="getSchools"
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
            <div
              class="col-md-3 mb-3"
              v-if="this.$page.props.auth.user.user_type_id == 1"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Category</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_category"
                  @change="getSchools"
                >
                  <option value="">-- choose one --</option>
                  <option value="public">Public</option>
                  <option value="private">Private</option>
                </select>
              </div>
            </div>
            <div
              class="col-md-3 mb-3"
              v-if="this.$page.props.auth.user.user_type_id == 1"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Type</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_type"
                  @change="getSchools"
                >
                  <option value="">-- choose type --</option>
                  <option
                    v-for="(typ, index) in schoolType"
                    :key="index"
                    :value="typ.id"
                  >
                    {{ typ.type }}
                  </option>
                </select>
              </div>
            </div>
            <div
              class="col-md-3 mb-3"
              v-if="this.$page.props.auth.user.user_type_id == 1"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getSchoolLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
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
                  <option
                    v-for="item in session_term"
                    :key="item.id"
                    :value="item.id"
                    @click="term = item"
                  >
                    {{ item.session_name }} {{ item.term_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Programme</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.programme_id"
                  @change="
                    getClasses(filters.programme_id);
                    getClassArm();
                  "
                >
                  <option value="">--Select Programme--</option>
                  <option
                    v-for="program in school_programmes"
                    :key="program.id"
                    :value="program.id"
                  >
                    {{ program.name }}
                  </option>
                </select>
              </div>
            </div>

            <div
              class="col-md-3 mb-3"
              v-if="
                this.$page.props.auth.user.user_type_id == 1 ||
                $page.props.is_current_school_head ||
                $page.props.auth.user.teacher
              "
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getClassesLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Class</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.classId"
                  @change="
                    page = 1;
                    noMore = false;
                    clearArmfilter();
                    getBroadsheetData();
                    getClassArm();
                  "
                >
                  <option value="">-- Select Class --</option>
                  <option
                    v-for="(cls, index) in classes"
                    :key="index"
                    :value="cls.id"
                  >
                    {{ cls.name }}
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-3 mb-3" v-if="class_arms.length">
              <div class="alert alert-info">
                To add class teachers Comment, Select Class Arm<br />
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span
                      class="input-group-text"
                      v-if="getClassArmLoading == true"
                    >
                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                    </span>
                    <span class="input-group-text" v-else>Class Arm</span>
                  </div>
                  <!-- clearClassfilter(); -->
                  <select
                    class="form-control custom-select"
                    v-model="filters.class_desc_id"
                    @change="
                      page = 1;
                      getBroadsheetData();
                    "
                  >
                    <option value="">-- Select Arm --</option>
                    <option
                      v-for="cls in class_arms"
                      :key="cls.id"
                      :value="cls.id"
                    >
                      {{ cls.class_name }} {{ cls.name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>

            <div
              class="col-md-3 mb-3"
              v-if="
                filters.classId != null &&
                filters.programme_id != '' &&
                filters.session_term_id != '' &&
                broadsheet_data.result_publish &&
                broadsheet_data.result_publish.spa_publish == 'yes'
              "
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Performance</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.perf_range"
                  @change="getBroadsheetData()"
                >
                  <option value="">-- Select Range --</option>
                  <option value="3">Best 3</option>
                  <option value="5">Best 5</option>
                  <option value="10">Best 10</option>
                  <option value="15">Best 15</option>
                  <option value="20">Best 20</option>
                  <option value="25">Best 25</option>
                  <option value="30">Best 30</option>
                  <option value="50">Best 50</option>
                  <option value="100">Best 100</option>
                </select>
              </div>
            </div>
          </div>
          <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="row" v-if="broadsheet_data" :key="render_key">
            <div class="col-md-12">
              <div class="card card-body">
                <div
                  class="row"
                  v-if="broadsheet_data.unsubmited_results.length > 0"
                >
                  <div class="col-md-12">
                    <div class="alert alert-danger">
                      Error! This Broadsheet is not ready for approval and
                      publising. The following result are yet to be submitted by
                      the subject teachers;
                      <ul>
                        <li
                          v-for="(
                            unsub_res, i
                          ) in broadsheet_data.unsubmited_results"
                          :key="i"
                        >
                          {{ unsub_res.subject_name }} for
                          {{ unsub_res.class_name }}-{{ unsub_res.arm_name }}
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div
                  class="row"
                  v-if="
                    broadsheet_data.unsubmited_results.length < 1 &&
                    filters.class_desc_id < 1
                  "
                >
                  <div
                    class="col-md-6"
                    v-if="
                      ($page.props.auth.user.teacher &&
                        $page.props.auth.user.teacher.is_school_admin ==
                          'yes') ||
                      $page.props.is_current_school_head
                    "
                  >
                    <VueElementLoading
                      :active="spa_action_loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div
                      class="alert alert-info"
                      v-if="broadsheet_data.result_publish.spa_publish != 'yes'"
                    >
                      <h6>SPA Approval Status</h6>
                      <p>This Broadsheet is Now Ready for Approval</p>
                      <button
                        class="btn btn-sm btn-primary"
                        @click="spaApprove"
                      >
                        Approve this Broadsheet
                      </button>
                    </div>
                    <div
                      class="alert alert-success"
                      v-if="
                        broadsheet_data.result_publish.spa_publish == 'yes' &&
                        broadsheet_data.result_publish.head_of_school_publish !=
                          'yes'
                      "
                    >
                      <h6>SPA Approval Status</h6>
                      <p>
                        This Broadsheet has been APPROVED and awaiting School
                        Head's Final Approval
                      </p>
                      <div class="alert alert-danger">
                        Do you want to Reverse the Approval to make Changes to
                        the RESULT? <br />
                        <button
                          class="btn btn-sm btn-danger"
                          @click="spaDisapproveEntire"
                        >
                          Disapprove Entire Result
                        </button>
                        <button
                          class="btn btn-sm btn-info"
                          @click="toggleSelectedSubject"
                        >
                          {{
                            enable_checker
                              ? "cancel"
                              : "Disapprove Selected Result"
                          }}
                        </button>
                        <br />
                        <p v-if="enable_checker">
                          Select the subject you wish to disaprove and click the
                          submit button below <br />
                          <button
                            class="btn btn-sm btn-primary"
                            :disabled="filters.checkedSubjects.length < 1"
                            @click="spaDisapproveSelective"
                          >
                            Submit
                          </button>
                        </p>
                      </div>
                      <div
                        class="alert alert-primary"
                        v-if="
                          broadsheet_data &&
                          broadsheet_data.session_term.term.id == 3
                        "
                      >
                        Recommend learners for promotion based on promotion
                        criteria setting<br />
                        <button
                          class="btn btn-focus mr-3"
                          @click="getPromotionList"
                        >
                          Recommend Promotion
                        </button>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-md-6"
                    v-if="
                      $page.props.is_current_school_head ||
                      $page.props.auth.user.user_type_id == 1
                    "
                  >
                    <VueElementLoading
                      :active="hos_action_loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div
                      class="alert alert-primary"
                      v-if="
                        broadsheet_data &&
                        broadsheet_data.session_term.term.id == 3 &&
                        !terminalClasses.includes(filters.classId)
                      "
                    >
                      Approve promotion list and move promoted learners to next
                      class <br />
                      <button
                        v-if="
                          $page.props.is_current_school_head &&
                          selnextclass.length > 0
                        "
                        class="btn btn-alternate"
                        @click="usePromotionList"
                      >
                        Post Recommendation
                      </button>
                    </div>
                    <div
                      class="alert alert-info"
                      v-if="
                        broadsheet_data.result_publish.spa_publish == 'yes' &&
                        broadsheet_data.result_publish.head_of_school_publish !=
                          'yes'
                      "
                    >
                      <h6>HoS Approval Status</h6>
                      <p>This Broadsheet is Now Ready for Final Approval</p>
                      <button
                        class="btn btn-sm btn-primary"
                        @click="hosApprove"
                      >
                        Publish this Broadsheet
                      </button>
                    </div>
                    <div
                      class="alert alert-success"
                      v-if="
                        broadsheet_data.result_publish.spa_publish == 'yes' &&
                        broadsheet_data.result_publish.head_of_school_publish ==
                          'yes'
                      "
                    >
                      <h6>HoS Approval Status</h6>
                      This Broadsheet has been APPROVED/PUBLISHED

                      <div
                        class="alert alert-danger"
                        v-if="$page.props.auth.user.user_type_id == 1"
                      >
                        <button
                          class="btn btn-sm btn-danger"
                          @click="hosDisapprove"
                        >
                          Unpublish this Broadsheet
                        </button>
                      </div>

                      <div class="alert alert-danger" v-else>
                        Do you wish to Reverse this Broadsheet? Kindly meet your
                        ZEO/Ministry
                        <br />
                        <button
                          class="btn btn-sm btn-danger"
                          @click="
                            hosDisapprove &&
                              has_permission(
                                'core.structure.school.result.unpublish'
                              )
                          "
                        >
                          Unpublish this Broadsheet
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <button
                      class="btn btn-primary float-right mb-3"
                      @click="update()"
                    >
                      Update Promoted Student
                    </button>
                  </div>
                </div>
                <div>
                  <div
                    class="text-right mb-3"
                    v-if="broadsheet_data.result_publish.spa_publish == 'yes'"
                  >
                    <button
                      v-if="filters.class_desc_id > 0"
                      class="btn btn-success mr-3"
                      @click="generateComment('class_teacher')"
                    >
                      Generate comment
                    </button>
                    <button
                      v-if="$page.props.is_current_school_head"
                      class="btn btn-success mr-3"
                      @click="generateComment('head_of_school')"
                    >
                      Generate comment
                    </button>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <table class="table table-bordered">
                      <tr>
                        <td colspan="2">Name of School</td>
                        <td class="font-weight-bold" colspan="2">
                          {{ broadsheet_data.school.school_name }}
                        </td>
                      </tr>
                      <tr>
                        <td>Session</td>
                        <td class="font-weight-bold">
                          {{
                            broadsheet_data.session_term.session.session_name
                          }}
                        </td>
                        <td>Term</td>
                        <td class="font-weight-bold">
                          {{ broadsheet_data.session_term.term.term_name }}
                        </td>
                      </tr>
                    </table>
                    <div>
                      <VuePerfectScrollbar>
                        <table class="table table-bordered table-hover">
                          <tr>
                            <td
                              rowspan="2"
                              style="
                                background-color: #fc9d49;
                                color: #ffffff;
                                text-align: center;
                                vertical-align: middle;
                                min-width: 400px;
                              "
                              class="fixed-column"
                            >
                              Student Info
                            </td>
                            <td
                              v-for="subject in broadsheet_data.subjects"
                              :key="subject.id"
                              colspan="4"
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                            >
                              {{ subject.subject_name }}
                              <input
                                type="checkbox"
                                id="jack"
                                v-if="enable_checker && subject.id"
                                :value="subject.id"
                                v-model="filters.checkedSubjects"
                              />
                              <input
                                type="checkbox"
                                id="jack"
                                v-if="enable_checker && subject.group_id"
                                :value="subject.group_id"
                                v-model="filters.checkedGroupSubjects"
                              />
                            </td>
                            <td
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                              v-if="broadsheet_data.session_term.term.id == 3"
                              colspan="7"
                            >
                              SUMMARY
                            </td>
                            <td
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                              v-else
                              colspan="4"
                            >
                              SUMMARY
                            </td>
                            <td
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                              colspan="8"
                              v-if="broadsheet_data.session_term.term.id == 3"
                            >
                              Comment, BMI AND promotion settings
                            </td>
                            <td
                              v-else
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                              colspan="4"
                            >
                              Comment AND BMI settings
                            </td>
                          </tr>
                          <tr>
                            <template
                              v-for="(subject2, ind) in broadsheet_data.subjects
                                .length"
                            >
                              <td
                                style="
                                  background-color: #c3dfe3;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                                :key="'l_ca' + ind"
                              >
                                <span class="slant"
                                  >C.A ({{
                                    broadsheet_data.subjects[ind].obtainable_ca
                                  }})</span
                                >
                              </td>
                              <td
                                style="
                                  background-color: #c3dfe3;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                                :key="'l_ex' + ind"
                              >
                                <span class="slant"
                                  >EXAM ({{
                                    broadsheet_data.subjects[ind]
                                      .obtainable_exam
                                  }})</span
                                >
                              </td>
                              <td
                                style="
                                  background-color: #0ca6e8;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                                :key="'l_tot' + ind"
                              >
                                <span class="slant"
                                  >TOTAL ({{
                                    broadsheet_data.subjects[ind]
                                      .obtainable_total
                                  }})</span
                                >
                              </td>
                              <td
                                style="
                                  background-color: #0ca6e8;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                                :key="'l_gr' + ind"
                              >
                                <span class="slant">GRADE </span>
                              </td>
                            </template>
                            <template
                              v-if="broadsheet_data.session_term.term.id == 3"
                            >
                              <td
                                style="
                                  background-color: #ffcb15;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                              >
                                <span class="slant"
                                  >First Term Average score</span
                                >
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                              >
                                <span class="slant"
                                  >Second Term Average score</span
                                >
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                              >
                                <span class="slant"
                                  >Third Term Average Score</span
                                >
                              </td>
                            </template>
                            <td
                              style="
                                background-color: #ffcb15;
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              <span class="slant">Cumm. weighted average</span>
                            </td>
                            <td
                              style="
                                background-color: #ffcb15;
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              <span class="slant">Position</span>
                            </td>
                            <td
                              style="
                                background-color: #ffcb15;
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              <span class="slant">Number of Subject Taken</span>
                            </td>
                            <td
                              style="
                                background-color: #ffcb15;
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              <span class="slant">Remarks</span>
                            </td>
                            <template
                              v-if="broadsheet_data.session_term.term.id == 3"
                            >
                              <td
                                style="
                                  background-color: #ffcb15;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                              >
                                <span class="slant">Recommendation</span>
                              </td>
                              <td
                                style="
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                              >
                                <span
                                  class="slant"
                                  v-if="
                                    ($page.props.auth.user.teacher &&
                                      $page.props.auth.user.teacher
                                        .is_school_admin == 'yes') ||
                                    $page.props.is_current_school_head
                                  "
                                  >Promotion Action</span
                                >
                              </td>
                              <td
                                style="
                                  background-color: #0ca6e8;
                                  vertical-align: middle;
                                  font-weight: 700;
                                  color: #111111;
                                "
                                class="text-center"
                                v-if="
                                  ($page.props.auth.user.teacher &&
                                    $page.props.auth.user.teacher
                                      .is_school_admin == 'yes') ||
                                  $page.props.is_current_school_head
                                "
                              >
                                <span class="text-center">Next Class</span>
                              </td>
                            </template>
                            <td
                              style="
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              Class Teacher Comment
                            </td>
                            <td
                              style="
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              Head of School Comment
                            </td>
                            <td
                              style="
                                vertical-align: middle;
                                font-weight: 700;
                                color: #111111;
                              "
                            >
                              Comment Action
                            </td>
                          </tr>

                          <tr
                            v-for="(
                              reg_result, index
                            ) in broadsheet_data.registrations"
                            :key="index"
                          >
                            <td class="fixed-column">
                              <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                    <div class="badge badge-secondary">
                                      {{ index + 1 }}
                                    </div>
                                  </div>
                                  <div class="widget-content-left mr-3">
                                    <img
                                      width="42"
                                      height="50"
                                      :src="
                                        reg_result.user
                                          ? reg_result.user.image
                                          : 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
                                      "
                                      alt=""
                                      class="rounded"
                                    />
                                  </div>
                                  <div class="widget-content-left">
                                    <div class="widget-heading">
                                      {{ reg_result.user.lname }}
                                      {{ reg_result.user.fname }}
                                      {{ reg_result.user.mname }}
                                    </div>
                                    <div class="widget-subheading">
                                      <span class="text-capitalize">{{
                                        reg_result.user?.sex
                                      }}</span>
                                    </div>
                                  </div>
                                  <div class="widget-content-right">
                                    <div
                                      class="badge badge-danger"
                                      v-if="reg_result.user.userid"
                                    >
                                      {{
                                        reg_result.user
                                          ? reg_result.user.userid
                                          : "_"
                                      }}
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>

                            <template
                              v-for="(result, idx) in reg_result.results"
                            >
                              <td
                                style="
                                  background-color: #b0cbcf;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'ca_score' + idx"
                              >
                                {{ result.score.ca_total }}
                              </td>
                              <td
                                style="
                                  background-color: #b0cbcf;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'ex_score' + idx"
                              >
                                {{ result.score.exam_score }}
                              </td>
                              <td
                                style="
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'to_score' + idx"
                              >
                                {{ result.score.overall_total }}
                              </td>
                              <td
                                style="
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'grd' + idx"
                              >
                                {{ result.score.grade }}
                              </td>
                            </template>
                            <template
                              v-if="broadsheet_data.session_term.term.id == 3"
                            >
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.first_term_average }}
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.second_term_average }}
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.third_term_average }}
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.all_term_average }}
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.all_term_overall_class_position }}
                              </td>
                            </template>
                            <template v-else>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.student_average }}
                              </td>
                              <td
                                style="
                                  background-color: #ffcb15;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.overall_class_position }}
                              </td>
                            </template>
                            <td
                              style="
                                background-color: #ffcb15;
                                font-weight: 600;
                                color: #333333;
                                vertical-align: middle;
                              "
                            >
                              {{ reg_result.subjects_taken }}
                            </td>
                            <td
                              style="
                                font-weight: 600;
                                color: #333333;
                                vertical-align: middle;
                              "
                            >
                              {{ "-" }}
                            </td>
                            <template
                              v-if="broadsheet_data.session_term.term.id == 3"
                            >
                              <td
                                :key="promotionRefreshKey"
                                class="text-capitalize"
                                style="
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                {{ reg_result.promotion_recommendation }}
                              </td>
                              <td
                                v-if="
                                  ($page.props.auth.user.teacher &&
                                    $page.props.auth.user.teacher
                                      .is_school_admin == 'yes') ||
                                  $page.props.is_current_school_head
                                "
                                :key="promotionRefreshKey2"
                                style="
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                  cursor: pointer;
                                "
                              >
                                <div :id="'spin' + index" class="mySpin">
                                  <span
                                    class="fa fa-spinner fa-spin fa-2x"
                                  ></span>
                                </div>
                                <div :id="'mark' + index">
                                  <span
                                    v-if="
                                      reg_result.promotion_recommendation ===
                                      'promoted'
                                    "
                                  >
                                    ✔️
                                  </span>
                                  <span
                                    v-else-if="
                                      reg_result.promotion_recommendation ===
                                      'graduated'
                                    "
                                  >
                                    📛
                                  </span>
                                  <span
                                    @click="
                                      changePromotionStatus(
                                        index,
                                        'not promoted'
                                      )
                                    "
                                    v-else-if="
                                      reg_result.promotion_recommendation ===
                                      'promoted on trial'
                                    "
                                    >🟤</span
                                  >
                                  <span
                                    @click="
                                      changePromotionStatus(
                                        index,
                                        'not promoted'
                                      )
                                    "
                                    v-else-if="
                                      reg_result.promotion_recommendation ===
                                      'advised to repeat'
                                    "
                                    >⭕</span
                                  >
                                  <span v-else :id="`promotion${index}`">
                                    ❌
                                  </span>
                                  <b-popover
                                    :target="`promotion${index}`"
                                    :placement="'bottom'"
                                    triggers="click focus"
                                    custom-class="my-popover-class"
                                  >
                                    <b-button
                                      variant="success"
                                      class="mr-3"
                                      @click="
                                        changePromotionStatus(
                                          index,
                                          'promoted on trial'
                                        )
                                      "
                                    >
                                      Promote on Trial
                                    </b-button>
                                    <b-button
                                      variant="danger"
                                      @click="
                                        changePromotionStatus(
                                          index,
                                          'advised to repeat'
                                        )
                                      "
                                    >
                                      Advise to Repeat
                                    </b-button>
                                  </b-popover>
                                </div>
                              </td>
                              <td
                                v-if="
                                  ($page.props.auth.user.teacher &&
                                    $page.props.auth.user.teacher
                                      .is_school_admin == 'yes') ||
                                  $page.props.is_current_school_head
                                "
                                style="
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                              >
                                <select
                                  v-model="selnextclass[index]"
                                  class="form-control custom-select"
                                  v-if="
                                    reg_result.promotion_recommendation ===
                                      'promoted' ||
                                    reg_result.promotion_recommendation ===
                                      'promoted on trial'
                                  "
                                  style="width: 90px"
                                >
                                  <option
                                    v-for="c in nextClass"
                                    :key="c.id"
                                    :value="c.id"
                                  >
                                    {{ c.class_name }} {{ c.arm_name }}
                                  </option>
                                </select>
                                <span v-else> - </span>
                              </td>
                            </template>
                            <td
                              style="
                                font-weight: 600;
                                color: #333333;
                                vertical-align: middle;
                              "
                            >
                              {{ reg_result.class_teachers_comment }}
                            </td>
                            <td
                              style="
                                font-weight: 600;
                                color: #333333;
                                vertical-align: middle;
                              "
                            >
                              {{ reg_result.hos_comment }}
                            </td>
                            <td>
                              <b-dropdown
                                v-if="
                                  filters.class_desc_id > 0 ||
                                  $page.props.is_current_school_head
                                "
                                no-flip
                                text="Add/Edit"
                                class="dropdown-menu-rounded"
                                variant="primary"
                              >
                                <button
                                  v-if="filters.class_desc_id > 0"
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    setSelectedRegDate(
                                      index,
                                      reg_result.class_teachers_comment,
                                      reg_result.id
                                    ),
                                      $bvModal.show('teachers-comment')
                                  "
                                >
                                  Class Teacher
                                </button>
                                <button
                                  v-if="$page.props.is_current_school_head"
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    setSelectedRegDate(
                                      index,
                                      reg_result.hos_comment,
                                      reg_result.id
                                    ),
                                      $bvModal.show('hos-comment')
                                  "
                                >
                                  HoS Comment
                                </button>
                              </b-dropdown>
                            </td>
                          </tr>
                        </table>
                        <!-- <div v-if="noMore">No more data</div> -->
                        <infinite-loading
                          :identifier="infiniteId"
                          spinner="spiral"
                          @distance="2"
                          @infinite="getBroadsheetData"
                          v-if="!noMore && !isLoading"
                        ></infinite-loading>
                      </VuePerfectScrollbar>
                    </div>
                  </div>
                </div>
                <div v-if="noMore" class="my-4">
                  <div
                    class="row"
                    v-if="broadsheet_data.unsubmited_results.length > 0"
                  >
                    <div class="col-md-12">
                      <div class="alert alert-danger">
                        Error! This Broadsheet is not ready for approval and
                        publising. The following result are yet to be submitted
                        by the subject teachers;
                        <ul>
                          <li
                            v-for="(
                              unsub_res, i
                            ) in broadsheet_data.unsubmited_results"
                            :key="i"
                          >
                            {{ unsub_res.subject_name }} for
                            {{ unsub_res.class_name }}-{{ unsub_res.arm_name }}
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>

                  <div
                    class="row"
                    v-if="
                      broadsheet_data.unsubmited_results.length < 1 &&
                      filters.class_desc_id < 1
                    "
                  >
                    <div
                      class="col-md-6"
                      v-if="
                        ($page.props.auth.user.teacher &&
                          $page.props.auth.user.teacher.is_school_admin ==
                            'yes') ||
                        $page.props.is_current_school_head
                      "
                    >
                      <VueElementLoading
                        :active="spa_action_loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div
                        class="alert alert-info"
                        v-if="
                          broadsheet_data.result_publish.spa_publish != 'yes'
                        "
                      >
                        <h6>SPA Approval Status</h6>
                        <p>This Broadsheet is Now Ready for Approval</p>
                        <button
                          class="btn btn-sm btn-primary"
                          @click="spaApprove"
                        >
                          Approve this Broadsheet
                        </button>
                      </div>
                      <div
                        class="alert alert-success"
                        v-if="
                          broadsheet_data.result_publish.spa_publish == 'yes' &&
                          broadsheet_data.result_publish
                            .head_of_school_publish != 'yes'
                        "
                      >
                        <h6>SPA Approval Status</h6>
                        <p>
                          This Broadsheet has been APPROVED and awaiting School
                          Head's Final Approval
                        </p>
                        <div class="alert alert-danger">
                          Do you want to Reverse the Approval to make Changes to
                          the RESULT? <br />
                          <button
                            class="btn btn-sm btn-danger"
                            @click="spaDisapproveEntire"
                          >
                            Disapprove Entire Result
                          </button>
                          <button
                            class="btn btn-sm btn-info"
                            @click="toggleSelectedSubject"
                          >
                            {{
                              enable_checker
                                ? "cancel"
                                : "Disapprove Selected Result"
                            }}
                          </button>
                          <br />
                          <p v-if="enable_checker">
                            Select the subject you wish to disaprove and click
                            the submit button below <br />
                            <button
                              class="btn btn-sm btn-primary"
                              :disabled="filters.checkedSubjects.length < 1"
                              @click="spaDisapproveSelective"
                            >
                              Submit
                            </button>
                          </p>
                        </div>
                        <div
                          class="alert alert-primary"
                          v-if="
                            broadsheet_data &&
                            broadsheet_data.session_term.term.id == 3
                          "
                        >
                          Recommend learners for promotion based on promotion
                          criteria setting<br />
                          <button
                            class="btn btn-focus mr-3"
                            @click="getPromotionList"
                          >
                            Recommend Promotion
                          </button>
                        </div>
                      </div>
                    </div>
                    <div
                      class="col-md-6"
                      v-if="
                        $page.props.is_current_school_head ||
                        $page.props.auth.user.user_type_id == 1
                      "
                    >
                      <VueElementLoading
                        :active="hos_action_loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div
                        class="alert alert-primary"
                        v-if="
                          broadsheet_data &&
                          broadsheet_data.session_term.term.id == 3 &&
                          !terminalClasses.includes(filters.classId)
                        "
                      >
                        Approve promotion list and move promoted learners to
                        next class <br />
                        <button
                          v-if="
                            $page.props.is_current_school_head &&
                            selnextclass.length > 0
                          "
                          class="btn btn-alternate"
                          @click="usePromotionList"
                        >
                          Post Recommendation
                        </button>
                      </div>
                      <div
                        class="alert alert-info"
                        v-if="
                          broadsheet_data.result_publish.spa_publish == 'yes' &&
                          broadsheet_data.result_publish
                            .head_of_school_publish != 'yes'
                        "
                      >
                        <h6>HoS Approval Status</h6>
                        <p>This Broadsheet is Now Ready for Final Approval</p>
                        <button
                          class="btn btn-sm btn-primary"
                          @click="hosApprove"
                        >
                          Publish this Broadsheet
                        </button>
                      </div>
                      <div
                        class="alert alert-success"
                        v-if="
                          broadsheet_data.result_publish.spa_publish == 'yes' &&
                          broadsheet_data.result_publish
                            .head_of_school_publish == 'yes'
                        "
                      >
                        <h6>HoS Approval Status</h6>
                        This Broadsheet has been APPROVED/PUBLISHED

                        <div
                          class="alert alert-danger"
                          v-if="$page.props.auth.user.user_type_id == 1"
                        >
                          <button
                            class="btn btn-sm btn-danger"
                            @click="hosDisapprove"
                          >
                            Unpublish this Broadsheet
                          </button>
                        </div>

                        <div class="alert alert-danger" v-else>
                          Do you wish to Reverse this Broadsheet? Kindly meet
                          your ZEO/Ministry
                          <br />
                          <button
                            class="btn btn-sm btn-danger"
                            @click="
                              hosDisapprove &&
                                has_permission(
                                  'core.structure.school.result.unpublish'
                                )
                            "
                          >
                            Unpublish this Broadsheet
                          </button>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <button
                        class="btn btn-primary float-right mb-3"
                        @click="update()"
                      >
                        Update Promoted Student
                      </button>
                    </div>
                  </div>
                  <div>
                    <div
                      class="text-right mb-3"
                      v-if="broadsheet_data.result_publish.spa_publish == 'yes'"
                    >
                      <button
                        v-if="filters.class_desc_id > 0"
                        class="btn btn-success mr-3"
                        @click="generateComment('class_teacher')"
                      >
                        Generate comment
                      </button>
                      <button
                        v-if="$page.props.is_current_school_head"
                        class="btn btn-success mr-3"
                        @click="generateComment('head_of_school')"
                      >
                        Generate comment
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- class teacher comment modal  -->
        <b-modal id="teachers-comment" hide-footer title="Teacher Comment">
          <ClassTeacherComment
            @teacher_comment_added="showClassTeacherAdded"
            :my_modal="this.$bvModal"
            :registration="selected_reg_data"
          />
        </b-modal>
        <b-modal id="warning" hide-footer>
          <div class="alert alert-warning" role="alert">
            Please ensure you scroll through the entire list and verify the
            presence of all students before proceeding with the approval process
          </div>
          <div class="d-block text-right card-footer">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm float-right"
              @click="closeMe"
            >
              Cancel
            </button>
          </div>
        </b-modal>
        <!-- School Head comment modal  -->
        <b-modal id="hos-comment" hide-footer title="School Head Comment">
          <HosComment
            @hos_comment_added="showHosAdded"
            :my_modal="this.$bvModal"
            :registration="selected_reg_data"
          />
        </b-modal>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import ClassTeacherComment from "../CommentBank/ClientArea/ClassTeacherComment";
import HosComment from "../CommentBank/ClientArea/HosComment";
import InfiniteLoading from "vue-infinite-loading";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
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
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    ClassTeacherComment,
    HosComment,
    InfiniteLoading,
  },
  data() {
    return {
      render_key: 0,
      heading: "Result Broadsheet",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      term: {},
      loading: false,
      spa_action_loading: false,
      hos_action_loading: false,
      enable_checker: false,
      selected_reg_data: {},
      class_arms: [],
      infiniteId: +new Date(),
      sesTermAll: [],
      classes: {},
      classDescName: "",
      caType: {},
      allData: {},
      subjects: {},
      school_details: {},
      session_term: {},
      registration: [],
      programmes: {},
      testCount: 0,
      total: 0,
      Avg: 0,
      CAs: {},
      getClassesLoading: false,
      getClassArmLoading: false,
      getSubjectLoading: false,
      editListLoading: false,
      totalArray: [],
      tableRecord: [],
      resultData: [],
      regStudents: { data: [] },
      score: [],
      we_avg: [],
      we_tot_subj: [],
      stud_position: [],
      terminalClasses: [10, 13, 16],
      filters: {
        search: "",
        subjectId: "",
        progId: "",
        ca: "",
        perf_range: "",
        classId: "",
        class_desc_id: "",
        school_id: this.$page.props.auth.school.id,
        lga: "",
        search: "",
        session_term_id: this.$page.props.active_session.id,
        class_school_id: "",
        programme_id: "",
        school_type: "",
        school_category: "",

        checkedSubjects: [],
      },
      schoolType: {},
      schoolId: this.$page.props.auth.school.id,
      duplicates: {},
      session_term: {},
      currentStudent: {},
      sesTerm: {},
      color_array: ["#c3dfe3", "#c3dfe3", "#0ca6e8", "#0ca6e8"],
      schools: {},
      localGovt: {},
      getSchoolLoading: false,
      school_programmes: {},
      class_school: {},
      //data for performance
      PerformanceRegister: {},
      we_tot_subj_for_per: [],
      we_avg_for_per: [],
      stud_position_for_per: [],
      show: false,
      nextClass: "",
      selnextclass: [],
      testArray: [],
      spa_publish: false,
      hos_approval: null,
      teacher_submit: null,
      activeTerm: {},
      unsubmittedSubjects: [],
      componentKey: 0,
      currentReg: "",
      broadsheet_data: false,
      loading: false,
      promotionRefreshKey: 2,
      promotionRefreshKey2: 3,
      items: [],
      page: 1,
      isLoading: false,
      noMore: false,
      infiniteId: +new Date(),
    };
  },
  methods: {
    update() {
      // return console.log(this.$page.auth);
      axios
        .get(
          route("reverseStudentToInitialClass", {
            school_code: this.$page.props.auth.school.school_code,
          })
        )
        .then((res) => {
          toastr["success"]("Operation successful", "Success");
        })
        .catch((err) => {});
    },

    generateComment(type) {
      this.loading = true;
      axios
        .post(route("result.admin.comments.generate"), {
          filter: this.filters,
          reg: this.broadsheet_data.registrations,
          type: type,
        })
        .then((res) => {
          toastr["success"]("Operation successful", "Success");
          this.getBroadsheetData();
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSchoolProgrammes() {
      this.filters.classId = "";
      this.filters.programme_id = "";
      axios
        .get(
          this.route("api.school_programme", {
            school_id: this.filters.school_id,
          })
        )
        .then((res) => {
          this.school_programmes = res.data.data;
        });
    },

    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.schoolType = res.data.data;
        })
        .catch((err) => {});
    },

    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        let sessTerm = res.data.data.find((el) => el.status == "active");
        this.activeTerm = sessTerm;
      });
    },

    fetchMoestLgas() {
      if (this.$page.props.auth.user.user_type_id == 1) {
        let url = this.route("api.get_moest_lga");
        axios.get(url).then((res) => {
          this.localGovt = res.data;
        });
      }
    },

    getSchools() {
      this.getSchoolLoading = true;
      var url = this.route("core.structure.school.get");
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    getClasses(id) {
      this.filters.classId = "";
      this.getClassesLoading = true;
      axios
        .get(
          "/api/classes/" +
            id +
            "?session_term_id=" +
            this.filters.session_term_id
        )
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

    getClassArm() {
      if (this.filters.programme_id && this.filters.classId) {
        this.getClassArmLoading = true;
        this.filters.classDescId = "";
        axios
          .post(route("result.admin.broadsheet2.class.arm.fetch"), this.filters)
          .then((res) => {
            this.class_arms = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.getClassArmLoading = false;
          });
      }
    },

    getClassTeacherArms() {},

    toggleSelectedSubject() {
      this.enable_checker = !this.enable_checker;
      // console.log("hee", this.enable_checker);
    },

    hosApprove() {
      this.hos_action_loading = true;
      this.render_key += 1;
      axios
        .post(
          route("result.admin.broadsheet2.hos.approve"),
          this.broadsheet_data.result_publish
        )
        .then((res) => {
          // console.log(res);
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.hos_action_loading = false;
          this.page = 1;
          this.getBroadsheetData();
        });
    },
    hosDisapprove() {
      this.hos_action_loading = true;
      this.render_key += 1;
      axios
        .post(
          route("result.admin.broadsheet2.hos.disapprove"),
          this.broadsheet_data.result_publish
        )
        .then((res) => {
          // console.log(res);
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.hos_action_loading = false;
          this.page = 1;
          this.getBroadsheetData();
        });
    },
    closeMe() {
      this.$bvModal.hide("warning");
    },
    spaApprove() {
      if (!this.noMore) {
        this.$bvModal.show("warning");
      } else {
        this.spa_action_loading = true;
        this.render_key += 1;
        this.filters.result_publish = this.broadsheet_data.result_publish;
        axios
          .post(route("result.admin.broadsheet2.spa.approve"), {
            data: this.filters,
          })
          .then((res) => {
            // console.log(res);
          })
          .catch((err) => {
            // console.log(err);
          })
          .finally(() => {
            // let newpage =  this.page - 1
            this.page = 1;
            this.spa_action_loading = false;
            // console.log(12345);
            // this.$inertia.visit(this.$page.url);
            this.getBroadsheetData();
          });
      }
    },
    spaDisapproveEntire() {
      if (!this.noMore) {
        this.$bvModal.show("warning");
      } else {
        this.spa_action_loading = true;
        this.render_key += 1;
        axios
          .post(
            route("result.admin.broadsheet2.spa.disapprove_all"),
            this.broadsheet_data.result_publish
          )
          .then((res) => {
            // console.log(res);
          })
          .catch((err) => {
            // console.log(err);
          })
          .finally(() => {
            // let newpage =  this.page - 1
            this.page = 1;
            this.spa_action_loading = false;
            this.getBroadsheetData();
          });
      }
    },
    spaDisapproveSelective() {
      this.spa_action_loading = true;
      this.render_key += 1;
      let postData = {
        result_publish: this.broadsheet_data.result_publish,
        filters: this.filters.checkedSubjects,
      };
      axios
        .post(
          route("result.admin.broadsheet2.spa.disapprove_selected"),
          postData
        )
        .then((res) => {
          // console.log(res);
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.spa_action_loading = false;
          this.enable_checker = false;
          this.getBroadsheetData();
        });
    },
    getBroadsheetData() {
      this.render_key += 1;
      this.loading = true;
      this.isLoading = true;
      axios
        .post(
          route("result.admin.broadsheet2.fetch", { page: this.page }),
          this.filters
        )
        .then((res) => {
          if (this.page > 1) {
            if (!res.data.registrations.length) this.noMore = true;
            this.broadsheet_data.registrations = [
              ...this.broadsheet_data.registrations,
              ...res.data.registrations,
            ];
          } else {
            this.broadsheet_data = res.data;
          }

          this.broadsheet_data.registrations;
          if (res.data.session_term.term.id == 3) {
            this.getNextClass(res.data.registrations);
          }
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.page++;
          this.isLoading = false;
          this.loading = false;
        });
    },

    clearArmfilter() {
      this.filters.class_desc_id = "";
    },
    clearClassfilter() {
      this.filters.classId = "";
    },

    setSelectedRegDate(index, prev_comment, regid) {
      this.selected_reg_data = { index, prev_comment, regid };
      // console.log('reg_data', {index, prev_comment, regid});
    },

    showClassTeacherAdded(data) {
      this.broadsheet_data.registrations[data.index].class_teachers_comment =
        data.prev_comment;
      this.render_key += 1;
    },

    showHosAdded(data) {
      this.broadsheet_data.registrations[data.index].hos_comment =
        data.prev_comment;
      this.render_key += 1;
    },

    downloadBroadsheet() {
      this.loading = true;
      this.broadsheet_data.classId = this.filters.classId;
      axios({
        url: route("result.admin.broadsheet.download"),
        method: "post",
        data: this.filters,
        // data: { reg: this.broadsheet_data, sessTerm: this.activeTerm },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.activeTerm.session_name +
              "_" +
              this.activeTerm.term_name +
              "_" +
              this.broadsheet_data.school.school_name +
              "_broadsheet.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .finally(() => (this.loading = false));
    },

    calculateCummulative() {
      this.$swal({
        icon: "warning",
        title: "Calculate all term cummulative scores",
        text: "Are you sure you want perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.spa_action_loading = true;
          this.render_key += 1;
          axios
            .post(
              this.$route("result.admin.broadsheet.spa.calculate_cummulative"),
              { data: [this.broadsheet_data, this.filters] }
            )
            .then((res) => {})
            .catch((err) => {})
            .finally(() => {
              this.spa_action_loading = false;
              this.getBroadsheetData();
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    //change promotion status
    changePromotionStatus(index, status) {
      let reg = this.broadsheet_data.registrations[index];
      //   this.editListLoading = true;
      document.getElementById("spin" + index).style.display = "block";
      document.getElementById("mark" + index).style.display = "none";
      axios
        .post(route("result.promotion.spa.change_status"), { reg, status })
        .then((res) => {
          toastr["success"]("Operation successful", "Success");
          this.broadsheet_data.registrations[index].promotion_recommendation =
            res.data;
          this.promotionRefreshKey += 2;
          this.promotionRefreshKey2 += 3;
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          document.getElementById("mark" + index).style.display = "block";
          document.getElementById("spin" + index).style.display = "none";
        });
    },
    //get next class
    getNextClass(regs) {
      this.loading = true;
      axios
        .post(route("result.promotion.spa.next_class"), this.filters)
        .then((res) => {
          this.nextClass = res.data;
          this.broadsheet_data.registrations.map((data, i) => {
            this.selnextclass[i] = data.next_class_school_id
              ? data.next_class_school_id
              : this.nextClass[0].id;
          });
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getPromotionList() {
      this.loading = true;
      axios
        .post(route("result.promotion.admin.recommend"), this.filters)
        .then((res) => {
          toastr["success"]("Operation successful", "Success");
          this.getBroadsheetData();
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    //use promotion list
    usePromotionList() {
      if (!this.noMore) {
        this.$bvModal.show("warning");
      } else {
        this.loading = true;
        axios
          .post(route("result.promotion.spa.use_recommendation"), {
            filter: this.filters,
            nextclass: this.selnextclass,
            // reg: this.broadsheet_data.registrations,
          })
          .then((res) => {
            toastr["success"]("Operation successful", "Success");
            this.getBroadsheetData();
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },
  },
  computed: {},
  mounted() {
    this.getSessionTerm();
    this.getSchoolType();
    this.fetchMoestLgas();
    if (this.$page.props.auth.user.user_type_id != 1) {
      this.getSchoolProgrammes();
    }
  },
  watch: {
    "filters.session_term_id": function () {
      this.getSchoolProgrammes(this.filters);
    },
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
.table1 {
  float: left !important;
  height: 200px;
  border-collapse: collapse;
}

#table-container {
  height: 800px;
  width: 200%;
  display: inline-block;
}

#big {
  display: inline-block;
  width: 10000px;
}

td,
tr,
th {
  padding: 0px;
}

.table {
  padding: 0px;
  margin: 0px;
}

.slant {
  writing-mode: vertical-rl;
  transform: rotate(180deg);
  text-transform: uppercase;
}

.contain {
  width: 100%;
  height: 50px;
  margin: -5px;
}

.table-bordered {
  border: 1px solid #000000 !important;
}

.CustomOverflow {
  overflow-x: scroll;
}

.total td {
  background-color: #ffcb15 !important;
}

.total td:last-child {
  background-color: #0ca6e8 !important;
}

.headcol {
  position: absolute;
  width: 5em;
  left: 0;
  top: auto;
  border-top-width: 2px;
  margin-top: -1px;
}

.mySpin {
  display: none;
}

.fixed-column {
  position: sticky;
  left: 0;
  z-index: 1;
  background-color: #ffffff;
}

.my-popover-class {
  background-color: #000000;
  color: #ffffff;
  border-radius: 10px !important;
  padding: 5px 2px !important;
}

@media only screen and (max-width: 767px) {
  .fixed-column {
    position: relative;
    left: auto;
    z-index: auto;
    background-color: inherit;
  }
}
</style>
