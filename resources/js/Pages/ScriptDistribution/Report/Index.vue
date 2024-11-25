<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <div class="row">
        <VueElementLoading
          :active="analyticsLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <VueElementLoading
          :active="uploadedDataLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col-md-6">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark">Junior Secondary</strong>
                  </div>
                </div>
                <span class="text-dark"
                  >Total student completely uploaded: (
                  <strong>{{
                    totalUploadedResultJunior
                      ? totalUploadedResultJunior.toLocaleString("en-US")
                      : 0
                  }}</strong>
                  )</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{
                        calculatePercentage(
                          totalApplicants_junior,
                          totalUploadedResultJunior
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          calculatePercentage(
                            totalApplicants_junior,
                            totalUploadedResultJunior
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculatePercentage(
                            totalApplicants_junior,
                            totalUploadedResultJunior
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>

                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong>
                        {{
                          totalApplicants_junior
                            ? totalApplicants_junior.toLocaleString("en-US")
                            : 0
                        }}
                        {{
                          userType == "administrative"
                            ? "Applicants "
                            : "Applicants in LGA"
                        }}
                      </strong>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark">Combined Secondary</strong>
                  </div>
                </div>
                <span class="text-dark"
                  >Total student completely uploaded: (
                  <strong>{{
                    totalUploadedResultCombined
                      ? totalUploadedResultCombined.toLocaleString("en-US")
                      : 0
                  }}</strong>
                  )</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{
                        calculatePercentage(
                          totalApplicants_combined,
                          totalUploadedResultCombined
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="
                          calculatePercentage(
                            totalApplicants_combined,
                            totalUploadedResultCombined
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculatePercentage(
                            totalApplicants_combined,
                            totalUploadedResultCombined
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <!-- <span class="text-dark">
                                Total students yet to be completely uploaded: (
                                    <strong> {{((totalApplicants_combined?totalApplicants_combined:0) - (totalUploadedResultCombined ? totalUploadedResultCombined:0)).toLocaleString('en-US')}} </strong>
                                )
                            </span> -->
                <!-- <div class="widget-content-wrapper">
                                <div class="widget-content-left pr-2 fsize-1">
                                    <div class="widget-numbers mt-0 fsize-3 text-danger">{{100-(calculatePercentage(totalApplicants_combined,totalUploadedResultCombined))+'%'}}</div>
                                </div>
                                <div class="widget-content-right w-100">
                                    <div class="progress-bar-xs progress">
                                        <div class="progress-bar bg-danger" role="progressbar" :aria-valuenow="(100-(calculatePercentage(totalApplicants_combined,totalUploadedResultCombined)))+'%'" aria-valuemin="0" aria-valuemax="100" :style="'width:'+(100-(calculatePercentage(totalApplicants_combined,totalUploadedResultCombined)))+'%'"></div>
                                    </div>
                                </div>
                            </div> -->
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong
                        >{{
                          totalApplicants_combined
                            ? totalApplicants_combined.toLocaleString("en-US")
                            : 0
                        }}
                        {{
                          userType == "administrative"
                            ? "Applicants"
                            : "Applicants in LGA"
                        }}</strong
                      >
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i
            class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"
          ></i>
          Bece Score Upload Report &nbsp;
          <b-badge href="#" variant="info" id="subTchManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
          <button
            class="btn btn-primary"
            style="position: absolute; right: 3px"
            @click="downloadReport"
          >
            Download Report
          </button>
        </div>
        <b-popover
          :target="'subTchManager'"
          :placement="'right'"
          title="Report"
          triggers="hover focus"
          :content="'Shows user the Analytics of Bece Uploaded scores'"
        >
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <b-row>
                <b-col lg="12">
                  <div class="main-card mb-3 mt-3 card">
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-list icon-gradient bg-amy-crisp"
                        ></i>
                        Report
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-3 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Session</span>
                            </div>
                            <select
                              @change="fetchLgas(filters)"
                              class="form-control custom-select"
                              v-model="filters.ses_id"
                            >
                              <option value="">-- Select Session --</option>
                              <option
                                v-for="ses_term in session"
                                :key="ses_term.id"
                                :value="ses_term.id"
                              >
                                {{ ses_term.session_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Local Government</span
                              >
                            </div>
                            <select
                              @change="showCategoryOptions"
                              class="form-control custom-select"
                              v-model="filters.local_govt_id"
                            >
                              <option value="">-- Select LGA --</option>
                              <option
                                v-for="lga in lgas"
                                :key="lga.id"
                                :value="lga.id"
                              >
                                {{ lga.lganame }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div
                          id="showStatus"
                          class="col-md-3 mb-3"
                          v-if="showStatus"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >School Category</span
                              >
                            </div>
                            <select
                              @change="showTypeOptions()"
                              class="form-control custom-select"
                              v-model="filters.category"
                            >
                              <option value="">-- Select Category --</option>
                              <option value="public">Public</option>
                              <option value="aprivate">A.Private</option>
                              <option value="uprivate">U.Private</option>
                            </select>
                          </div>
                        </div>
                        <div
                          id="showStatus"
                          class="col-md-3 mb-3"
                          v-if="showType"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Exam type</span>
                            </div>
                            <select
                              @change="fetchData(filters)"
                              class="form-control custom-select"
                              v-model="filters.type"
                            >
                              <option value="">-- Select Type --</option>
                              <option value="cas">CAS</option>
                              <option value="cbt">Objective</option>
                              <option value="theory">Theory</option>
                              <option value="all">All</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div
                          id="showStatus"
                          class="col-md-3 mb-3"
                          v-if="showType"
                        >
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Search School</span
                              >
                            </div>
                            <input
                              @keyup.enter="fetchData(filters)"
                              type="text"
                              placeholder="Search School"
                              class="form-control"
                              v-model="filters.search"
                            />
                          </div>
                        </div>
                        <div
                          class="col-md-2"
                          v-if="filters.search && filters.search.length"
                        >
                          <button
                            class="btn btn-success"
                            @click="fetchData(filters)"
                          >
                            Search
                          </button>
                        </div>
                      </div>
                      <br />
                      <div class="mb-3 card">
                        <div v-if="schools">
                          <table class="table table-bordered">
                            <thead>
                              <tr>
                                <th>#</th>
                                <th>School Name</th>
                                <th>
                                  Bece Subjects (Total result uploaded for
                                  students / Total No. of Applicants)
                                </th>
                              </tr>
                            </thead>

                            <tbody
                              v-for="(sch, index) in schools"
                              :key="sch.id"
                            >
                              <tr>
                                <td>{{ index + 1 }}</td>
                                <td>
                                  <div class="widget-content p-0">
                                    <div class="widget-content-wrapper">
                                      <div class="widget-content-left mr-3">
                                        <img
                                          width="42"
                                          height="50"
                                          :src="sch.school_logo"
                                          alt=""
                                          class="rounded"
                                        />
                                      </div>
                                      <div class="widget-content-left">
                                        <div class="widget-heading">
                                          {{
                                            sch.allocated_schools.school_name
                                          }}
                                          <!-- admission.admin.bece.learners_enrollment.bece.script_distribution.clear_scores -->
                                        </div>
                                        <div
                                          class="widget-subheading"
                                          style="opacity: 1 !important"
                                        >
                                          <span
                                            class="badge badge-danger mr-2"
                                            >{{
                                              sch.school_code
                                                ? sch.school_code
                                                : "No School Code"
                                            }}</span
                                          >
                                          <button
                                            v-if="
                                              filters.type != 'all' &&
                                              userHasPermission(
                                                'admission.admin.bece.script_distribution.clear_scores'
                                              )
                                            "
                                            class="btn btn-alternate btn-sm"
                                            @click="
                                              clear_scores(
                                                filters.ses_id,
                                                filters.type,
                                                sch.id,
                                                sch.allocated_schools
                                                  .school_name
                                              )
                                            "
                                          >
                                            Clear Scores
                                          </button>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </td>
                                <td>
                                  <div>
                                    <table>
                                      <thead
                                        class="bg-success text-white hover-style"
                                      >
                                        <tr width="100">
                                          <th
                                            class="text-center"
                                            v-for="subject in sch.subjectApplicantAnalytics"
                                            :key="subject.subject_id"
                                          >
                                            {{ subject.subject_code }}
                                          </th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr>
                                          <td
                                            class="text-center pointer"
                                            v-for="subject in sch.subjectApplicantAnalytics"
                                            :key="subject.subject_id"
                                            :class="{
                                              'text-success':
                                                subject.total_sub_uploaded ==
                                                subject.total_applicants,
                                              'text-danger':
                                                subject.total_sub_uploaded !=
                                                subject.total_applicants,
                                            }"
                                          >
                                            <span
                                              @click="
                                                $bvModal.show('studentList');
                                                current = subject.subject_id;
                                                sch_id = sch.id;
                                                session = filters.ses_id;
                                                school_name = sch.school_name;
                                                subject_name =
                                                  subject.subject_name;
                                                exam_type = filters.type;
                                              "
                                              class="underline font-weight-bold"
                                              style="font-size: 10px !important"
                                            >
                                              {{
                                                subject.total_sub_uploaded
                                                  ? subject.total_sub_uploaded
                                                  : 0
                                              }}
                                              /
                                              {{
                                                subject.total_applicants
                                                  ? subject.total_applicants
                                                  : 0
                                              }}
                                            </span>

                                            <a
                                              v-show="
                                                filters.type == 'theory' &&
                                                subject.teacher_id
                                              "
                                              :href="
                                                profileLink(subject.teacher_id)
                                              "
                                              tabindex="0"
                                              class="dropdown-item pointer"
                                              target="blank"
                                            >
                                              <i
                                                class="dropdown-icon lnr-user font-weight-bold underline"
                                              ></i>
                                              Teacher
                                            </a>
                                          </td>
                                        </tr>
                                        <tr>
                                          <td
                                            v-if="
                                              sch.zeo_schools &&
                                              sch.zeo_schools.school_name
                                            "
                                            :colspan="
                                              sch.subjectApplicantAnalytics &&
                                              sch.subjectApplicantAnalytics
                                                .length
                                            "
                                          >
                                            <div class="underline pointer">
                                              <strong> Allocated To: </strong>
                                              &nbsp;
                                              <span
                                                @click="
                                                  setValueToFilter(
                                                    sch.zeo_schools.school_name
                                                  )
                                                "
                                                >{{
                                                  sch.zeo_schools &&
                                                  sch.zeo_schools.school_name
                                                }}
                                                <strong
                                                  >(
                                                  {{
                                                    sch.zeo_schools &&
                                                    sch.zeo_schools.school_code
                                                  }}
                                                  )</strong
                                                ></span
                                              >
                                              &nbsp;
                                            </div>
                                          </td>
                                          <td v-else>
                                            <strong>
                                              Not allocated to any school!!!
                                            </strong>
                                          </td>
                                        </tr>
                                      </tbody>
                                    </table>
                                    <div
                                      v-if="
                                        sch.subjectApplicantAnalytics &&
                                        sch.subjectApplicantAnalytics.length ==
                                          0
                                      "
                                      role="alert"
                                      aria-live="polite"
                                      aria-atomic="true"
                                      class="alert alert-info"
                                    >
                                      No Applicants for this school
                                    </div>
                                  </div>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                        <div v-else class="alert alert-info text-center mt-3">
                          No record found!!!
                        </div>
                        <!-- <div v-else class="alert alert-info text-center mt-3">Please select a <strong>local government</strong> and <strong>school category</strong>!!!</div> -->
                      </div>
                      <!-- <div class="d-block text-right" v-if="schools && schools.links">
                                    <pagination :links="schools.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                                </div> -->
                    </div>
                  </div>
                </b-col>
              </b-row>
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
    <b-modal
      id="studentList"
      size="lg"
      hide-footer
      title="BECE Score Upload Analysis"
    >
      <studentList
        :current="current"
        :exam_type="exam_type"
        :school_name="school_name"
        :subject_name="subject_name"
        :sch_id="sch_id"
        :session="session"
        :my_modal="$bvModal"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";
import Sparkline from "vue-sparklines";
import studentList from "./Partials/list_of_students";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Sparkline,
    studentList,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Bece Score Upload Report",
      subheading: " View Bece Score Upload Report",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      session: {},
      lgas: {},
      filters: { local_govt_id: "", category: "", type: "" },
      loading: false,
      analyticsLoading: false,
      uploadedDataLoading: false,
      local_govt: {},
      students: {},
      schools: [],
      subjects: [],
      allData: [],
      showStatus: false,
      showType: false,
      analytic: 678,
      totalApplicants_combined: 0,
      totalApplicants_junior: 0,
      userType: 0,
      totalUploadedResultJunior: 0,
      totalUploadedResultCombined: 0,
      current: {},
      sch_id: {},
      session: {},
      school_name: {},
      subject_name: {},
      exam_type: {},
      script: {},
    };
  },

  methods: {
    getNextPage(k) {
      this.fetchData(this.filters, k);
      this.currentLink = k;
    },
    setValueToFilter(filter) {
      this.filters.clicked_search = filter;
      this.fetchData(this.filters);
    },
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
          this.filters.ses_id = this.$page.props.active_session.session_id;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchLgas(filters) {
      let url = this.route("api.get_moest_lga");
      axios
        .get(url, { filters: filters })
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          // this.schMappingLoading = false;
        });
    },
    showCategoryOptions() {
      this.showStatus = true;
      this.filters.category = "";
      this.filters.type = "";
    },
    showTypeOptions() {
      this.showType = true;
      this.filters.type = "";
    },
    fetchData(filters = null, url = false) {
      this.get_total_uploaded_std();
      this.get_total_applicants();
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.bece.script_distribution.admin.report.get_school_data"
          );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.schools = res.data.schools;
          this.loading = false;
          this.filters.clicked_search = "";
          // console.log(this.schools)
        })
        .catch((err) => {
          toastr.error("Unable to fetch Data");
          this.loading = false;
        });
    },
    get_total_uploaded_std() {
      this.uploadedDataLoading = true;
      let url = this.route(
        "learners_enrollment.bece.script_distribution.admin.report.get_total_uploaded_std"
      );
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.uploadedDataLoading = false;
          this.totalUploadedResultJunior = res.data.totalUploadedResultJunior;
          this.totalUploadedResultCombined =
            res.data.totalUploadedResultCombined;
        })
        .catch((err) => {
          this.uploadedDataLoading = false;
        });
    },
    get_total_applicants() {
      this.analyticsLoading = true;
      let url = this.route(
        "learners_enrollment.bece.script_distribution.admin.report.get_total_applicants"
      );
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.analyticsLoading = false;
          this.totalApplicants_combined = res.data.totalApplicants_combined;
          this.totalApplicants_junior = res.data.totalApplicants_junior;
        })
        .catch((err) => {
          this.analyticsLoading = false;
        });
    },
    calculatePercentage(totalApplicant, totalUploadedFor) {
      var tot = Math.floor(
        Math.round(
          (totalUploadedFor / (totalApplicant == 0 ? 1 : totalApplicant)) * 100
        )
      );
      return tot;
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    downloadReport() {
      this.analyticsLoading = true;
      this.loading = true;
      axios({
        url: route(
          "learners_enrollment.bece.script_distribution.admin.report.download_report_analysis"
        ),
        method: "post",
        data: { filters: this.filters },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "_BECE_result_upload_report.xlsx");
          document.body.appendChild(fileLink);

          fileLink.click();
          // this.analyticsLoading = false
          this.loading = false;
        })
        .finally(() => (this.analyticsLoading = false));
    },

    clear_scores(sess_id, exam_type, sch_id, sch_name) {
      this.$swal({
        icon: "info",
        title: "Clear BECE Scores For " + sch_name,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              route(
                "learners_enrollment.bece.script_distribution.admin.report.clear_scores",
                { session_id: sess_id, exam_type: exam_type, sch_id: sch_id }
              )
            )
            .then((res) => {
              toastr["success"]("scores cleared successfully");
              this.fetchData(this.filters);
            })
            .catch((err) => {
              toastr["error"]("Error clearing scores");
            })
            .finally(() => {
              this.analyticsLoading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  mounted() {
    this.getAllSession();
    this.filters.ses_id = this.$page.props.active_session.session_id;
    this.fetchLgas(this.$page.props.active_session.session_id);
    this.get_total_uploaded_std();
    this.get_total_applicants();
    this.filters.staff_type =
      this.$page.props.auth.user.ministry_staff.staff_type;
    this.filters.zonal_lga_id =
      this.$page.props.auth.user.ministry_staff.zonal_lga_id;
    this.userType = this.$page.props.auth.user.ministry_staff.staff_type;
  },
};
</script>
<style scoped>
.mySpin {
  display: none;
}
.hover-style:hover {
  color: black !important;
  background-color: rgba(0, 128, 0, 0.765) !important;
}
.pointer {
  cursor: pointer !important;
}
.underline:hover {
  text-decoration: underline !important;
}
</style>
