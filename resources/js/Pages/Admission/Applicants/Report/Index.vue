<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />

      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">C.E Schools</span>
                  <span class="widget-numbers text-dark">{{
                    school_analytics.ce_sch_total
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Card -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ school_analytics.ce_cards }}</span
                    ></span
                  ><br />
                  <span
                    >Used -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 16px"
                      >{{ school_analytics.ce_card_used }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon pe-7s-user mr-3 text-muted opacity-6">
                </i>
                All Applicants
              </div>

              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn mt-1"
              >
                <button class="btn btn-success mr-3" @click="exportList">
                  <i class="pe-7s-cloud-download mr-2"></i>
                  Export List
                </button>
                <button class="btn btn-alternate mr-3" @click="printPage()">
                  <i class="pe-7s-print mr-2"></i>
                  Print List
                </button>
                <button
                  class="btn btn-info mr-3"
                  @click="generateNumber"
                  :disabled="downloadLoading == true"
                >
                  <i class="pe-7s-generate"></i>
                  Generate Student No.
                </button>
              </div>
            </div>
            <div class="row mb-3 px-4">
              <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">L.G.A</span>
                  </div>
                  <select
                    name=""
                    id=""
                    class="form-control custom-select"
                    v-model="filter.lgaId"
                  >
                    <option value="">--Select Admission--</option>
                    <option
                      v-for="lga in ogunLgas"
                      :key="lga.id"
                      :value="lga.id"
                    >
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.schId"
                    @change="searchApplicant"
                  >
                    <option value="">--Select School--</option>
                    <option
                      v-for="sch in schools"
                      :key="sch.id"
                      :value="sch.id"
                    >
                      {{ sch.school_name }}
                    </option>
                  </select>
                </div>
              </div>

              <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Search</span>
                  </div>
                  <input
                    type="text"
                    v-model="filter.search"
                    class="form-control"
                    @keyup.enter="searchApplicant"
                    placeholder="Search by Name or Form Number."
                  />
                </div>
              </div>
            </div>
            <div class="scroll-area-lg">
              <table
                class="align-middle mb-0 table table-borderless table-striped table-hover"
              >
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Registration No.</th>
                    <th class="text-center">Student No.</th>
                    <th class="text-center">Full Name (Gender)</th>
                    <th class="text-center">School</th>
                    <th class="text-center">L.G.A</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(app, index) in applicants.data" :key="app.app_id">
                    <td class="text-center text-muted">{{ index + 1 }}</td>
                    <td class="text-center">{{ app.form_number }}</td>
                    <td class="text-center">
                      {{
                        app.applicant_number == null
                          ? "-"
                          : app.applicant_number
                      }}
                    </td>
                    <td class="text-center">
                      {{ app.app_lname }} {{ app.app_fname }}
                      {{ app.app_mname }} &nbsp; ({{
                        app.app_gender == "Male" ? "M" : "F"
                      }})
                      <i
                        v-if="app.ca != null"
                        class="fa fa-check-circle ml-1"
                      ></i>
                    </td>
                    <td class="text-center">
                      {{ app.school_name }}
                    </td>
                    <td class="text-center">
                      {{ app.lganame }}
                    </td>
                    <td class="text-center">
                      <div
                        class="badge badge-pill"
                        :class="{
                          'badge-warning': app.form_submit_status == 'pending',
                          'badge-success':
                            app.form_submit_status == 'completed',
                        }"
                      >
                        {{ app.form_submit_status }}
                      </div>
                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content"
                            ><font-awesome-icon icon="th"
                          /></span>
                          <div>
                            <inertia-link
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              :href="'/ce/form?id=' + app.app_id"
                            >
                              <i class="dropdown-icon lnr-inbox"> </i
                              ><span>Edit Application Form</span>
                            </inertia-link>
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="deleteApplicant(app.app_id, index)"
                            >
                              <i class="dropdown-icon lnr-trash"> </i
                              ><span>Delete Application</span>
                            </button>
                            <inertia-link
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              :href="'/ce/printform?id=' + app.app_id"
                            >
                              <i class="dropdown-icon lnr-inbox"> </i
                              ><span>View Application Form</span>
                            </inertia-link>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              v-if="
                                has_permission('core.users.students.login_as')
                              "
                              @click="
                                setApplicant(app);
                                doLoginAs(app);
                              "
                            >
                              <i class="dropdown-icon lnr-inbox"> </i
                              ><span>Login As</span>
                            </button>

                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                            >
                              <i class="dropdown-icon lnr-inbox"> </i
                              ><span>Process Application</span>
                            </button>
                            <!-- <inertia-link
                                  :href="'/bece/printform?id=' + app.id"
                                  v-if="app.form_submit_status == 'completed'"
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                >
                                  <i class="dropdown-icon lnr-inbox"> </i
                                  ><span>Print App Form</span>
                                </inertia-link> -->
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="applicants.data == ''">
                    <td colspan="8">
                      <div class="col-12 alert alert-warning text-center">
                        <h5>No Record Found</h5>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="card-footer d-block">
              <pagination
                :data="applicants"
                :show-disabled="true"
                :limit="2"
                @pagination-change-page="fetchLgaApplicants"
                align="right"
              >
                <span slot="prev-nav">&lt; Previous</span>
                <span slot="next-nav">Next &gt;</span>
              </pagination>
            </div>

            <!-- ** Print Area Div -->
            <div id="printArea" class="px-4" style="display: none">
              <div class="row pt-3 mb-5">
                <div class="col-sm-1">
                  <div class="logo">
                    <img
                      src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png"
                      alt=""
                      height="100px"
                    />
                  </div>
                </div>
                <div class="col-sm-11">
                  <div class="first-text text-center mt-3">
                    <h3 style="color: green; font-weight: bold">
                      MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                    </h3>
                    <p class="others">
                      COMMON ENTRANCE EXAMINATION APPLICANTS FOR
                      {{ $page.props.active_session.session_name }} ACADEMIC
                      SESSION
                    </p>
                  </div>
                </div>
              </div>
              <table
                class="align-middle table table-borderless table-striped table-hover"
              >
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Registration No.</th>
                    <th class="text-center">Student No.</th>
                    <th class="text-center">Full Name (Gender)</th>
                    <th class="text-center">School</th>
                    <th class="text-center">L.G.A</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(app, index) in applicant_print" :key="index">
                    <td class="text-center text-muted">{{ index + 1 }}</td>
                    <td class="text-center">{{ app.form_number }}</td>
                    <td class="text-center">
                      {{
                        app.applicant_number == null
                          ? "-"
                          : app.applicant_number
                      }}
                    </td>
                    <td class="text-center">
                      {{ app.app_lname }} {{ app.app_fname }}
                      {{ app.app_mname }} &nbsp; ({{
                        app.app_gender == "Male" ? "M" : "F"
                      }})
                    </td>
                    <td class="text-center">
                      {{ app.school_name }}
                    </td>
                    <td class="text-center">
                      {{ app.lganame }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- ** End of Print Area Div -->
          </div>
        </div>
      </div>

      <!-- upload result modal -->
      <b-modal
        id="upload-result"
        size="md"
        hide-footer
        :title="
          'Upload Exam Score for BECE Applicants in ' +
          this.currentApplicantData.lgaName
        "
      >
        <UploadExamScore
          :my_modal="this.$bvModal"
          :currentApplicant="currentApplicantData"
          @upload-successful="addUploaded"
        />
      </b-modal>
      <!-- END upload result modal -->
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "C.E Report",
    subheading: "",
    icon: "pe-7s-graph icon-gradient bg-ripe-malin",
    loading: false,
    applicants: {},
    schools: {},
    ogunLgas: {},
    currentApplicantData: [],
    school_analytics: {},
    applicant_print: {},
    filter: {
      lgaId: "",
      search: "",
      schId: "",
      lga: "",
    },
  }),
  methods: {
    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    fetchLgaApplicants(page = 1) {
      this.loading = true;
      axios
        .post("/ce/admin/applicants/report/fetch?page=" + page, {
          filters: this.filter,
        })
        .then((res) => {
          this.applicants = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchCELgaApplicantsPrint() {
      this.loading = true;
      axios
        .post("/ce/admin/applicants/report/fetch/print", {
          filters: this.filter,
        })
        .then((res) => {
          this.applicant_print = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    generateNumber() {
      this.$swal({
        icon: "info",
        title: "Generate Student Number",
        text: "Are you sure you are done adding all applicants before generating Student Number for them?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(route("bece.admin.applicants.report.student_number"), {
              admYear: this.$page.props.active_session.session_name,
              type: "ce",
            })
            .then((res) => {
              toastr["success"](
                "Student Number generated successfully",
                "Success"
              );
              this.fetchLgaApplicants();
              this.getAnalytics();
              this.fetchCELgaApplicantsPrint();
            })
            .catch((err) => {
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => (this.loading = false));
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    setApplicant(data) {
      this.currentApplicantData = data;
    },
    searchApplicant() {
      this.fetchLgaApplicants(this.filter);
    },
    getSchools(lgaId) {
      this.loading = true;
      axios
        .get("/api/application/schools?lgaId=" + lgaId + "&type=ce")
        .then((res) => {
          this.schools = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    addUploaded() {
      this.fetchLgaApplicants();
    },
    downloadExcel() {
      this.loading = true;
      axios({
        url: route("bece.admin.result.download"),
        method: "post",
        data: {
          applicantData: this.currentApplicantData.applicantWithoutExam,
          lgaName: this.currentApplicantData.lgaName,
          lgaId: this.currentApplicantData.lgaId,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session_name +
              " " +
              this.currentApplicantData.lgaName +
              "_BECE_exam_score_template.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics() {
      this.loading = true;
      this.filter.lga = this.filter.lgaId;
      axios
        .post("/school/analytics", this.filter)
        .then((res) => {
          this.school_analytics = res.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: rec,
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    printPage() {
      this.$htmlToPaper("printArea");
    },
    exportList() {
      this.loading = true;
      axios({
        url: route("ce.admin.applicants.report.export"),
        method: "post",
        data: {
          applicantData: this.applicant_print,
          session: this.$page.props.active_session.session_name,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session_name +
              "_CE_applicants_list.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .finally(() => {
          this.loading = false;
        });
    },

    deleteApplicant(id, index) {
      this.$swal({
        icon: "warning",
        title: "Delete Application Form",
        text: "Are you sure you want to perform this operation?",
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
            .delete(this.route("api.delete_application", id))
            .then((res) => {
              this.loading = false;
              if (res.data.status) {
                this.applicants.data.splice(index, 1);
              }
            })
            .catch((err) => {
              this.loading = false;
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Canceled", "info");
        }
      });
    },
  },
  mounted() {
    this.fetchOgunLga();
    this.fetchLgaApplicants();
    this.getAnalytics();
    this.fetchCELgaApplicantsPrint();
  },
  watch: {
    "filter.lgaId": function () {
      this.fetchLgaApplicants();
      this.getSchools(this.filter.lgaId);
      this.getAnalytics(this.filter);
      this.fetchCELgaApplicantsPrint();
    },
  },
};
</script>

<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>