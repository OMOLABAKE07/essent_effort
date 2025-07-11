<template>
  <div>
    <VueElementLoading
      :active="analytics_loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header">
          <i class="header-icon pe-7s-id icon-gradient bg-plum-plate"></i>
          Overview Activities &nbsp;
        </div>
      </div>
    </div>

    <div class="card-body">
      <div class="row">
        <div class="col-md-4">
          <div class="card-shadow-danger mb-3 widget-chart text-left card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left">
                  <div class="text-dark text-center fsize-1">
                    <b>Uploaded Contents</b>
                  </div>
                </div>
                <span
                  v-if="filter.subjectId === '' && uploadAnalytics"
                  class="text-dark mb-3 text-center"
                  >Total number of content uploaded:
                  {{ uploadAnalytics.total_uploaded }}
                </span>
                <span v-else class="text-dark mb-3 text-center"
                  >Total number of content uploaded:
                  {{ uploadAnalyticsSubject?.total_uploaded }}
                </span>
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div
                      v-if="filter.subjectId == ''"
                      class="widget-numbers mt-0 fsize-1 text-alternate"
                    >
                      {{
                        calculatePacentage(
                          uploadAnalytics.total_uploaded,
                          uploadAnalytics.total_content
                        ) + "%"
                      }}
                    </div>
                    <div
                      v-else
                      class="widget-numbers mt-0 fsize-1 text-alternate"
                    >
                      {{
                        calculatePacentage(
                          uploadAnalyticsSubject?.total_uploaded,
                          uploadAnalyticsSubject?.total_content
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        v-if="filter.subjectId == ''"
                        class="progress-bar bg-alternate"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="
                          calculatePacentage(
                            uploadAnalytics.total_uploaded,
                            uploadAnalytics.total_content
                          ) + '%'
                        "
                        :style="
                          'width:' +
                          calculatePacentage(
                            uploadAnalytics.total_uploaded,
                            uploadAnalytics.total_content
                          ) +
                          '%'
                        "
                      ></div>
                      <div
                        v-else
                        class="progress-bar bg-alternate"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="
                          calculatePacentage(
                            uploadAnalyticsSubject?.total_uploaded,
                            uploadAnalyticsSubject?.total_content
                          ) + '%'
                        "
                        :style="
                          'width:' +
                          calculatePacentage(
                            uploadAnalyticsSubject?.total_uploaded,
                            uploadAnalyticsSubject?.total_content
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <div class="widget-content-left fsize-1">
                  <div
                    v-if="filter.subjectId == ''"
                    class="text-dark text-center"
                  >
                    <b>{{ uploadAnalytics.total_content }} Total Contents</b>
                  </div>

                  <div v-else class="text-dark text-center">
                    <b
                      >{{ uploadAnalyticsSubject?.total_content }} Total
                      Contents</b
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-shadow-danger mb-3 widget-chart text-left card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left">
                  <div class="text-dark text-center fsize-1">
                    <b>Coordinator's Approval</b>
                  </div>
                </div>
                <span
                  v-if="filter.subjectId === '' && uploadAnalytics"
                  class="text-dark mb-3 text-center"
                >
                  Total number of approved contents:
                  {{ uploadAnalytics.total_cordinator_approval }}
                </span>
                <span v-else class="text-dark mb-3 text-center">
                  Total number of approved contents:
                  {{ uploadAnalyticsSubject?.total_cordinator_approval }}
                </span>
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div
                      v-if="filter.subjectId === '' && uploadAnalytics"
                      class="widget-numbers mt-0 fsize-1 text-info"
                    >
                      {{
                        calculatePacentage(
                          uploadAnalytics.total_cordinator_approval,
                          uploadAnalytics.total_uploaded
                        ) + "%"
                      }}
                    </div>
                    <div v-else class="widget-numbers mt-0 fsize-1 text-info">
                      {{
                        calculatePacentage(
                          uploadAnalyticsSubject?.total_cordinator_approval,
                          uploadAnalyticsSubject?.total_uploaded
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        v-if="filter.subjectId === '' && uploadAnalytics"
                        class="progress-bar bg-info"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="
                          calculatePacentage(
                            uploadAnalytics.total_cordinator_approval,
                            uploadAnalytics.total_uploaded
                          ) + '%'
                        "
                        :style="
                          'width:' +
                          calculatePacentage(
                            uploadAnalytics.total_cordinator_approval,
                            uploadAnalytics.total_uploaded
                          ) +
                          '%'
                        "
                      ></div>
                      <div
                        v-else
                        class="progress-bar bg-info"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="
                          calculatePacentage(
                            uploadAnalyticsSubject?.total_cordinator_approval,
                            uploadAnalyticsSubject?.total_uploaded
                          ) + '%'
                        "
                        :style="
                          'width:' +
                          calculatePacentage(
                            uploadAnalyticsSubject?.total_cordinator_approval,
                            uploadAnalyticsSubject?.total_uploaded
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <div class="widget-content-left fsize-1">
                  <div
                    v-if="filter.subjectId === '' && uploadAnalytics"
                    class="text-dark text-center"
                  >
                    <b
                      >{{ uploadAnalytics.total_uploaded }} Uploaded Contents</b
                    >
                  </div>
                  <div v-else class="text-dark text-center">
                    <b
                      >{{ uploadAnalyticsSubject?.total_uploaded }} Uploaded
                      Contents</b
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-shadow-danger mb-3 widget-chart text-left card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left">
                  <div class="text-dark text-center fsize-1">
                    <b>Reviewer's Approval</b>
                  </div>
                </div>
                <span
                  v-if="filter.subjectId === '' && uploadAnalytics"
                  class="text-dark mb-3 text-center"
                >
                  Total number of approved contents:
                  {{ uploadAnalytics.total_reviewer_approval }}
                </span>
                <span v-else class="text-dark mb-3 text-center">
                  Total number of approved contents:
                  {{ uploadAnalyticsSubject?.total_reviewer_approval }}
                </span>
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div
                      v-if="filter.subjectId === '' && uploadAnalytics"
                      class="widget-numbers mt-0 fsize-1 text-success"
                    >
                      {{
                        calculatePacentage(
                          uploadAnalytics.total_reviewer_approval,
                          uploadAnalytics.total_uploaded
                        ) + "%"
                      }}
                    </div>
                    <div
                      v-else
                      class="widget-numbers mt-0 fsize-1 text-success"
                    >
                      {{
                        calculatePacentage(
                          uploadAnalyticsSubject?.total_reviewer_approval,
                          uploadAnalyticsSubject?.total_uploaded
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        v-if="filter.subjectId === '' && uploadAnalytics"
                        class="progress-bar bg-success"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="
                          calculatePacentage(
                            uploadAnalytics.total_reviewer_approval,
                            uploadAnalytics.total_uploaded
                          ) + '%'
                        "
                        :style="
                          'width:' +
                          calculatePacentage(
                            uploadAnalytics.total_reviewer_approval,
                            uploadAnalytics.total_uploaded
                          ) +
                          '%'
                        "
                      ></div>
                      <div
                        v-else
                        class="progress-bar bg-success"
                        role="progressbar"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :aria-valuenow="
                          calculatePacentage(
                            uploadAnalyticsSubject?.total_reviewer_approval,
                            uploadAnalyticsSubject?.total_uploaded
                          ) + '%'
                        "
                        :style="
                          'width:' +
                          calculatePacentage(
                            uploadAnalyticsSubject?.total_reviewer_approval,
                            uploadAnalyticsSubject?.total_uploaded
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <div class="widget-content-left fsize-1">
                  <div
                    v-if="filter.subjectId === '' && uploadAnalytics"
                    class="text-dark text-center"
                  >
                    <b
                      >{{ uploadAnalytics.total_uploaded }} Uploaded Contents</b
                    >
                  </div>
                  <div v-else class="text-dark text-center">
                    <b
                      >{{ uploadAnalyticsSubject?.total_uploaded }} Uploaded
                      Contents</b
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <div class="row my-3">
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Term</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.termId"
                >
                  <option value="">--Select Term--</option>
                  <option v-for="term in terms" :key="term.id" :value="term.id">
                    {{ term.term_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Division</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.divisionId"
                  @change="getClasses(filter.divisionId)"
                >
                  <option value="">--select Division--</option>
                  <option
                    v-for="div in divisions"
                    :key="div.id"
                    :value="div.id"
                  >
                    {{ div.name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-2 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getClassesLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span v-else class="input-group-text">Class</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.classId"
                  @change="getSubjects()"
                >
                  <option value="">--Select Class--</option>
                  <option
                    v-for="cls in division_classes"
                    :key="cls.id"
                    :value="cls.id"
                  >
                    {{ cls.name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getSubjectLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span v-else class="input-group-text">Subject</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.subjectId"
                >
                  <option value="">--Select Subject--</option>
                  <option
                    v-for="subject in division_subjects"
                    :key="subject.id"
                    :value="subject.id"
                  >
                    {{ subject.subject_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-1 mb-3 d-flex align-items-center">
              <button
                v-if="
                  filter.termId.length != '' &&
                  filter.divisionId.length != '' &&
                  filter.classId.length != ''
                "
                class="btn btn-sm btn-alternate btn-block"
                @click="getUploadAnalytics(), fetchUploadAnalytics()"
              >
                FETCH
              </button>
            </div>
          </div>
          <br />
          <div
            class="alert alert-warning text-center"
            v-if="!filter.termId || !filter.divisionId || !filter.classId"
          >
            <i class="fas fa-info-circle"></i>
            <b>Select all filters to fetch scheme of work</b>
          </div>
          <div
            v-else
            class="scroll-area-lg"
            style="overflow-x: scroll !important; height: 500px"
          >
            <div class="table-responsive">
              <table class="table table-sm table-striped table-hover">
                <thead>
                  <tr>
                    <th width="5%">S/N</th>
                    <th width="15%">Subject Name</th>
                    <th width="15%" class="text-center">Teacher Upload</th>
                    <th width="15%" class="text-center">
                      Coordinator's Approval
                    </th>
                    <th width="15%" class="text-center">Reviewer's Approval</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(week, i) in content_subjects" :key="i">
                    <td>
                      {{ i + 1 }}
                    </td>
                    <td>
                      {{ week.subject_name }}
                    </td>
                    <td class="text-center">
                      <b>
                        {{ week.uploaded_content_count }}
                        <span class="text-success">of</span>
                        {{ week.scheme_sub_topic_count }}</b
                      >
                    </td>
                    <td class="text-center">
                      <b>
                        {{ week.coordinator_approved_count }}
                        <span class="text-success">of</span>
                        {{ week.uploaded_content_count }}</b
                      >
                    </td>
                    <td class="text-center">
                      <b>
                        {{ week.reviewer_approved_count }}
                        <span class="text-success">of</span>
                        {{ week.uploaded_content_count }}</b
                      >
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
</template>
  
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  components: {
    VueElementLoading,
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VuePerfectScrollbar,
    Spinner,
  },
  data: () => ({
    heading: "Dashboard",
    analytics_loading: false,
    upload_loading: false,
    getClassesLoading: false,
    getSubjectLoading: false,
    loading: false,
    terms: [],
    divisions: [],
    division_classes: [],
    division_subjects: [],
    currentContent: {},
    userType: null,
    uploadAnalytics: [],
    uploadAnalyticsSubject: [],
    filter: {
      termId: "",
      divisionId: "",
      classId: "",
      subjectId: "",
    },
    content_subjects: {},
  }),
  methods: {
    fetchUploadAnalytics() {
      this.analytics_loading = true;
      axios
        .post(
          this.route("digital_content.upload_report.analytics_without_subject"),
          this.filter
        )
        .then((res) => {
          this.uploadAnalytics = res.data.full_data[0];
          this.uploadAnalyticsSubject = res.data.per_subj[0];

          //   console.log(this.uploadAnalytics, 222);
          console.log(this.uploadAnalyticsSubject, 222);
        })
        .catch((err) => {
          // swal("Error", err.response.message, "Error");
        })
        .finally(() => (this.analytics_loading = false));
    },

    calculatePacentage(param, total) {
      try {
        if (total === 0 || total === undefined) {
          return 0;
        }
        var percentage = Math.floor((100 * Number(param)) / Number(total));
        return isNaN(percentage) ? 0 : percentage;
      } catch (error) {
        // console.log(error);
        return 0;
      }
    },

    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_term"))
        .then((res) => {
          this.terms = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getDivisions() {
      let url = this.route(
        "digital_content.content_creator.get_divisions_mapping"
      );
      axios.get(url).then((res) => {
        this.divisions = res.data.data;
      });
    },

    getClasses() {
      this.filter.classId = "";
      this.getClassesLoading = true;

      axios
        .get("/api/division/" + this.filter.divisionId)
        .then((res) => {
          this.division_classes = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },

    getSubjects() {
      this.filter.subjectId = "";
      this.getSubjectLoading = true;

      axios
        .get("/api/subjects/" + this.filter.divisionId)
        .then((res) => {
          this.division_subjects = res.data.data;
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
    },

    getUploadAnalytics(filter = null) {
      this.loading = true;
      let url = this.route(
        "digital_content.upload_report.report_analytics.get_upload_analytics",
        {
          filter: this.filter,
        }
      );
      axios
        .get(url)
        .then((res) => {
          this.content_subjects = res.data.data;

          res.data.data.forEach((e, i) => {
            if (e.user_id && e.lname && e.fname) {
              let selected = {
                teacher_id: e.user_id,
                teacher_name: e.lname + " " + e.fname,
              };
              this.selected_teacher[i] = selected;
            }
          });
        })
        .catch((err) => {
          // swal("Error", "Error", "Error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.getAllTerm();
    this.getDivisions();
    this.fetchUploadAnalytics();
    this.filter.termId = this.$page.props.active_week.session_term.term.id;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
<style scoped>
.widget-chart {
  text-align: center;
  padding: 2rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
  position: absolute;
  top: 10px;
  left: 5px;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
  margin-left: 10px !important;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;

}
</style>