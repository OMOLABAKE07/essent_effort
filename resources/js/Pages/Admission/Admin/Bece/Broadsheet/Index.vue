<template>
  <div class="broadsheet">
    <transition name="fade" mode="out-in">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title" v-if="broadsheet_data">
            Year {{ broadsheet_data.session.session_name }} Basic Education
            Certification Broadsheet
          </h4>
          <div
            class="btn-actions-pane-right text-capitalize actions-icon-btn"
            v-if="broadsheet_data"
          >
            <div
              v-if="
                !(
                  $page.props.auth.user.user_type_id == 1 &&
                  $page.props.auth.user.ministry_staff.staff_type == 'zonal'
                ) &&
                $page.props.auth.user.teacher &&
                $page.props.auth.user.teacher.is_school_admin == 'yes'
              "
            >
              <button
                class="btn btn-primary"
                v-if="filters.classId != '' && filters.session_id != ''"
                @click="downloadBroadsheet"
              >
                <span class="fa fa-download mr-2"></span> Export Broadsheet
              </button>
            </div>

            <!-- (broadsheet_data &&
                $page.props.auth.user.user_type_id == 1 &&
                $page.props.auth.user.ministry_staff.staff_type != 'zonal') ||
              ($page.props.auth.user.teacher &&
                $page.props.auth.user.teacher.is_school_admin == 'yes')
            " -->

            <!-- <a class="btn btn-success" :href="'/admission/admin/bece/view_dossier/'"
                  v-if="filters.classId != ''  && filters.session_id != '' &&
                  filters.school_id" target="_blank">
                  <span class="fa fa-print mr-2"></span> View Result
                </a> -->
            <!-- <a class="btn btn-success" :href="'/script_distribution/admin/dossier/dossier_fillter/'+filters.school_id+'/'+filters.session_id"
                  v-if="filters.classId != ''  && filters.session_id != '' &&
                  filters.school_id" target="_blank">
                  <span class="fa fa-print mr-2"></span> View Result
                </a> -->
            <!-- <a class="btn btn-dark" :href="'/script_distribution/admin/bece/certificate/'+filters.school_id+'/'+filters.session_id"
                  v-if="filters.classId != ''  && filters.session_id != '' &&
                  filters.school_id && this.$page.props.auth.user.user_type_id == 1" target="_blank">
                  <span class="fa fa-print mr-2"></span> Print Certificate
                </a> -->
          </div>
        </div>
        <div class="card-body">
          <!-- Filter section -->
          <div class="row">
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.session_id"
                >
                  <option value="">--select--</option>
                  <option
                    v-for="item in session"
                    :key="item.id"
                    :value="item.id"
                  >
                    {{ item.session_name }}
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
                  <option value="aprivate">A.Private</option>
                  <option value="uprivate">U.Private</option>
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

            <div
              class="col-md-3 mb-3"
              v-if="
                (filters.session_id &&
                  filters.lga &&
                  filters.school_category &&
                  filters.school_type) ||
                (filters.session_id && filters.school_id)
              "
            >
              <div class="d-flex justify-content-between">
                <div>
                  <button
                    class="btn btn-success px-5"
                    @click="getBroadsheetData()"
                  >
                    FETCH
                  </button>
                </div>
                <div class="ml-2">
                  <button
                    class="btn btn-success px-5"
                    @click="update_student_bece_remark()"
                  >
                    GENERATE REMARK
                  </button>
                </div>
              </div>
            </div>
            <div
              class="col-md-6"
              v-if="
                $page.props.auth.school.school_category == 'aprivate' ||
                $page.props.auth.school.school_category == 'uprivate'
              "
            >
              <div class="alert alert-info text-center mb-0 pb-2">
                <h5 class="font-weight-bolder">
                  Note: This service requires payment for the platform and
                  technology
                </h5>
              </div>
            </div>

            <div
              class="col-md-3 mb-3"
              v-if="
                filters.classId != null &&
                filters.programme_id != '' &&
                filters.session_id != ''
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
                <div class="row">
                  <div class="col-md-12">
                    <table class="table table-bordered">
                      <tr v-if="broadsheet_data.school">
                        <td colspan="2">Name of School</td>
                        <td class="font-weight-bold" colspan="2">
                          {{ broadsheet_data.school.school_name }}
                        </td>
                      </tr>
                      <tr>
                        <td>Session</td>
                        <td class="font-weight-bold">
                          {{ broadsheet_data.session.session_name }}
                        </td>
                        <!-- <td>Term</td>
                                        <td class="font-weight-bold">{{broadsheet_data.session_term.term.term_name}}</td> -->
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
                              Applicant Info
                            </td>
                            <!-- <td
                              rowspan="2"
                              style="
                                background-color: rgba(12, 166, 232, 0.27);
                                text-align: center;
                                vertical-align: middle;
                              "
                              class="fixed-column"
                            >
                              S/N
                            </td>
                            <td
                              rowspan="2"
                              style="
                                background-color: rgba(12, 166, 232, 0.27);
                                text-align: center;
                                vertical-align: middle;
                              "

                            >
                              Applicant Number
                            </td>
                            <td
                              rowspan="2"
                              style="
                                background-color: rgba(12, 166, 232, 0.27);
                                text-align: center;
                                vertical-align: middle;
                              "
                            >
                              <span style="width: 500px !important"
                                >Applicant Name</span
                              >
                            </td>
                            <td
                              rowspan="2"
                              style="
                                background-color: rgba(12, 166, 232, 0.27);
                                text-align: center;
                                vertical-align: middle;
                              "
                            >
                              <span class="slant">Gender</span>
                            </td> -->
                            <td
                              v-for="subject in broadsheet_data.subjects"
                              :key="subject.id"
                              :colspan="
                                $page.props.auth.user.user_type_id == 1 ? 4 : 1
                              "
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                            >
                              {{
                                subject.subject_code == "YOR"
                                  ? "YORUBA"
                                  : subject.subject_name
                              }}
                              <input
                                type="checkbox"
                                id="jack"
                                v-if="enable_checker"
                                :value="subject.id"
                                v-model="filters.checkedSubjects"
                              />
                            </td>

                            <td
                              style="
                                background-color: #ffcb15;
                                text-align: center;
                                font-weight: 750;
                              "
                              colspan="1"
                            >
                              SUMMARY
                            </td>
                            <td>REMARKS</td>
                            <td
                              v-if="
                                $page.props.auth.school.school_category ==
                                  'aprivate' ||
                                $page.props.auth.school.school_category ==
                                  'uprivate'
                              "
                            >
                              Action
                            </td>
                          </tr>
                          <tr>
                            <template
                              v-for="(subject2, ind) in broadsheet_data.subjects
                                .length"
                            >
                              <td
                                v-if="$page.props.auth.user.user_type_id == 1"
                                style="
                                  background-color: #c4c4c4;
                                  vertical-align: middle;
                                  font-weight: 900;
                                  color: #111111;
                                "
                                :key="'l_ca' + ind"
                              >
                                <span class="slant">C.A (30)</span>
                              </td>
                              <td
                                v-if="$page.props.auth.user.user_type_id == 1"
                                style="
                                  background-color: #c4c4c4;
                                  vertical-align: middle;
                                  font-weight: 900;
                                  color: #111111;
                                "
                                :key="'l_ex' + ind"
                              >
                                <span class="slant">EXAM (70)</span>
                              </td>
                              <td
                                v-if="$page.props.auth.user.user_type_id == 1"
                                style="
                                  background-color: #0ca6e8;
                                  vertical-align: middle;
                                  font-weight: 900;
                                  color: #111111;
                                "
                                :key="'l_tot' + ind"
                              >
                                <span class="slant">TOTAL (100)</span>
                              </td>
                              <td
                                :class="
                                  $page.props.auth.user.user_type_id == 1
                                    ? ''
                                    : 'text-center'
                                "
                                style="
                                  background-color: #6cf34a;
                                  vertical-align: middle;
                                  font-weight: 900;
                                  color: #111111;
                                "
                                :key="'l_gr' + ind"
                              >
                                <span class="slant">GRADE </span>
                              </td>
                            </template>

                            <td
                              style="
                                background-color: #ffcb15;
                                vertical-align: middle;
                                font-weight: 900;
                                color: #111111;
                              "
                            >
                              <span class="slant">Number of Subject Taken</span>
                            </td>
                            <td>Remarks</td>
                            <td
                              v-if="
                                $page.props.auth.school.school_category ==
                                  'aprivate' ||
                                $page.props.auth.school.school_category ==
                                  'uprivate'
                              "
                            >
                              Action
                            </td>
                            <!-- <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 900; color: #111111"><span class="slant">Remarks</span></td> -->
                          </tr>

                          <tr
                            v-for="(
                              reg_result, index
                            ) in broadsheet_data.registrations"
                            :key="index"
                          >
                            <!-- <td>{{ index + 1 }}</td> -->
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
                                      {{ reg_result.lname }}
                                      {{ reg_result.fname }}
                                      {{ reg_result.mname }}
                                    </div>
                                    <div class="widget-subheading">
                                      <span class="text-capitalize">
                                        {{
                                          reg_result.gender == "male"
                                            ? "M"
                                            : "F"
                                        }}
                                      </span>
                                    </div>
                                  </div>
                                  <div class="widget-content-right">
                                    <p
                                      class="text-info"
                                      v-if="reg_result.learner_id"
                                    >
                                      <b class="badge badge-primary">{{
                                        reg_result.learner_id
                                      }}</b>
                                    </p>
                                    <!-- LIN:class="badge badge-danger" -->
                                    <div
                                      v-if="reg_result.applicant_no"
                                      class="text-info"
                                    >
                                      <!-- Applicant Num. -->
                                      <strong class="badge badge-success">
                                        {{
                                          reg_result.applicant_no
                                            ? reg_result.applicant_no
                                            : "_"
                                        }}
                                      </strong>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                            <!-- <td>
                              <p style="margin-bottom: 2px !important">
                                {{ reg_result.applicant_no }}
                              </p>
                              <p class="text-info">
                                (LIN: <b>{{ reg_result.learner_id }}</b
                                >)
                              </p>
                            </td>
                            <td>
                              <span style="width: 500px !important"
                                >{{ reg_result.lname }} {{ reg_result.fname }}
                                {{ reg_result.mname }}</span
                              >
                            </td>
                            <td>
                              {{ reg_result.gender == "Male" ? "M" : "F" }}
                            </td> -->

                            <template
                              v-for="(result, idx) in reg_result.results"
                            >
                              <td
                                v-if="$page.props.auth.user.user_type_id == 1"
                                style="
                                  background-color: #c4c4c4;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'ca_score' + idx"
                              >
                                {{ result.score.ca_computed }}
                              </td>
                              <td
                                v-if="$page.props.auth.user.user_type_id == 1"
                                style="
                                  background-color: #c4c4c4;
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'ex_score' + idx"
                              >
                                {{ result.score.exam_computed }}
                              </td>
                              <td
                                v-if="$page.props.auth.user.user_type_id == 1"
                                style="
                                  font-weight: 600;
                                  color: #333333;
                                  vertical-align: middle;
                                "
                                :key="'to_score' + idx"
                              >
                                {{ result.score.total_score }}
                              </td>
                              <td
                                class="text-info"
                                :class="
                                  $page.props.auth.user.user_type_id == 1
                                    ? ''
                                    : 'text-center'
                                "
                                style="font-weight: 600; vertical-align: middle"
                                :key="'grd' + idx"
                              >
                                {{ result.score.grade }}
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
                              {{
                                reg_result.subjects_taken > 0
                                  ? reg_result.subjects_taken
                                  : "-"
                              }}
                            </td>
                            <td
                              style="font-weight: 600; vertical-align: middle"
                            >
                              {{ reg_result.bece_remarks }}
                            </td>
                            <td
                              v-if="
                                ($page.props.auth.school.school_category ==
                                  'aprivate' ||
                                  $page.props.auth.school.school_category ==
                                    'uprivate') &&
                                reg_result.bece_remarks == 'pass'
                              "
                              style="font-weight: 600; vertical-align: middle"
                            >
                              <a
                                :href="
                                  route(
                                    'admission.admin.bece.view_dossier.my_bece_result',
                                    {
                                      applicant_number: reg_result.applicant_no,
                                    }
                                  )
                                "
                                class="btn btn-primary"
                              >
                                Print Result
                              </a>
                            </td>
                          </tr>
                        </table>
                      </VuePerfectScrollbar>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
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
  },
  data() {
    return {
      render_key: 0,
      heading: "BECE Result Broadsheet",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",

      loading: false,
      enable_checker: false,
      school_details: {},
      CAs: {},
      getClassesLoading: false,
      getClassArmLoading: false,
      getSubjectLoading: false,
      editListLoading: false,
      selectedSession: {},
      filters: {
        perf_range: "",
        school_id: this.$page.props.auth.school.id,
        lga: "",
        search: "",
        session_id: "",
        school_type: "",
        school_category: "",
      },
      schoolType: {},
      schoolId: this.$page.props.auth.school.id,
      session: {},
      schools: {},
      localGovt: {},
      getSchoolLoading: false,
      dossier_data: {},
      //data for performance
      PerformanceRegister: {},
      show: false,
      componentKey: 0,
      currentReg: "",
      broadsheet_data: false,
    };
  },
  methods: {
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.schoolType = res.data.data;
          this.schoolType = this.schoolType.filter((el) => {
            return el.id == 2 || el.id == 4;
          });
        })
        .catch((err) => {});
    },

    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
          this.filters.session_id = this.$page.props.active_session.session.id;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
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

    getBroadsheetData() {
      this.render_key += 1;
      this.loading = true;
      axios
        .post(route("admission.admin.bece.broadsheet.fetch"), this.filters)
        .then((res) => {
          if (res.data == "incomplete_lin") {
            this.$inertia.visit("/admission/admin/bece/lin/update", {
              method: "get",
              data: {
                schoolId: this.filters.school_id,
                session_id: this.filters.session_id,
              },
            });
          } else if (res.data == "incomplete_payment") {
            this.$inertia.visit("/admission/admin/bece/result/payment", {
              method: "get",
              data: {
                schoolId: this.filters.school_id,
                session_id: this.filters.session_id,
              },
            });
          } else {
            this.broadsheet_data = res.data;
          }
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getActiveSession() {
      this.selectedSession = this.session.filter(
        (el) => el.id == this.filters.session_id
      );
    },

    downloadBroadsheet() {
      this.loading = true;
      let schoolname = this.broadsheet_data.school
        ? this.broadsheet_data.school.school_name
        : "";
      axios({
        url: route("admission.admin.bece.broadsheet.export"),
        method: "post",
        data: { reg: this.broadsheet_data, session: this.selectedSession },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.selectedSession[0].session_name +
              "_" +
              schoolname +
              "_BECE_result_broadsheet.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {
          console.log(err.response.data);
          toastr.error("You can only export for the current session", "error");
        })
        .finally(() => (this.loading = false));
    },

    getRemark(result) {
      // for pass condition
      // you must pass math and eng and any other 4 subjects
      // for resit fail math and eng and pass any other four
      // fail.

      // first get the maths and english result of the student in an array
      var compulsory = [];
      var otherSubjects = [];
      var passStatus = "fail";
      result.forEach((element) => {
        if (element.subject_code === "ENG" || element.subject_code == "MTH") {
          compulsory.push(element);
        } else {
          otherSubjects.push(element);
        }
      });
      var comp = this.checkPassSubject(compulsory);
      var others = this.checkPassSubject(otherSubjects);

      if (comp >= 0 && others > 3) {
        passStatus = "Resit";
      }

      if (comp == 2 && others > 3) {
        passStatus = "Pass";
      }

      return passStatus;
    },

    checkPassSubject(compulsory) {
      var countPass = 0;

      compulsory.forEach((ele) => {
        if (ele.score.grade !== "-") {
          if (ele.score.grade !== "F") {
            countPass++;
          }
        }
      });

      return countPass;
    },
    update_student_bece_remark() {
      this.loading = true;
      var url = this.route(
        "learners_enrollment.bece.admin.broadsheet.update_student_bece_remark"
      );
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          toastr["success"](res.data.message, "Success");
        })
        .catch((err) => {
          toastr.error(err.response.data.message, "error");
        })
        .finally(() => {
          this.getBroadsheetData();
          this.loading = false;
        });
    },
  },
  computed: {},
  mounted() {
    this.getAllSession();
    this.getSchoolType();
    this.fetchMoestLgas();
    console.log(this.applicant_number);
  },
  watch: {
    "filters.session_id": function () {
      this.getActiveSession();
    },
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
@import url("https://fonts.googleapis.com/css2?family=Nunito:wght@200&family=Rubik:wght@400&display=swap");
.broadsheet {
  font-family: "Rubik", sans-serif !important;
}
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
</style>
