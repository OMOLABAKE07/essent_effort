<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col" v-for="(analytic, index) in analytics" :key="index">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    {{ analytic.schoolCount }} {{ analytic.type }}(s)
                  </div>
                </div>
                <span class="text-success"
                  >SPA Published result ({{
                    analytic.spaResultPublished
                  }})</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(analytic, analytic.spaResultPublished) +
                        "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(analytic, analytic.spaResultPublished) +
                          '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(analytic, analytic.spaResultPublished) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span class="text-success"
                  >School Head Published result ({{
                    analytic.headResultPublished
                  }})</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(analytic, analytic.headResultPublished) +
                        "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(analytic, analytic.headResultPublished) +
                          '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(analytic, analytic.headResultPublished) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    {{ analytic.school_type_count }} Classes
                  </div>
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
                <i
                  class="header-icon lnr-apartment mr-3 text-muted opacity-6"
                ></i>
                School Information
                <span
                  class="position-absolute"
                  style="right: 10%"
                  v-if="generatingCode"
                >
                  Generating Code
                  <span class="text-danger fa fa-spinner fa-spin"></span>
                </span>
              </div>
              <div
                class="btn-actions-pane-right actions-icon-btn"
                v-if="
                  has_permission('core.structure.school.create') ||
                  has_permission('core.structure.school.generate_code')
                "
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Create School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Upload School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="generateCodeForSchool()"
                      v-if="
                        has_permission('core.structure.school.generate_code')
                      "
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Generate School Code</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
                <div class="col-md-3 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session-Term</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.ses_term_id"
                      @change="
                        getPaginatedSchools(filters);
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- Select Term --</option>
                      <option
                        v-for="ses_term in sesTermAll"
                        :key="ses_term.id"
                        :value="ses_term.id"
                      >
                        {{ ses_term.session_name + " - " + ses_term.term_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="
                        getPaginatedSchools(filters);
                        getAnalytics(filters);
                      "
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
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type_id"
                      @change="
                        getClasses(filters.school_type_id);
                        getPaginatedSchools(filters);
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose type --</option>
                      <option
                        v-for="(typ, index) in school_type"
                        :key="index"
                        :value="typ.id"
                      >
                        {{ typ.type }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Cat.</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                      @change="
                        getPaginatedSchools(filters);
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose type --</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search School</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      id=""
                      @keyup="getPaginatedSchools(filters)"
                      placeholder="Search by school name"
                    />
                  </div>
                </div>
                <!-- <div class="col-md-2 my-3">
                  <b-dropdown
                    no-flip
                    text="Export Data"
                    class="mb-2 mr-2"
                    variant="primary"
                  >
                    <button type="button" tabindex="0" class="dropdown-item">
                      As PDF
                    </button>
                    <button type="button" tabindex="0" class="dropdown-item">
                      As Excel
                    </button>
                  </b-dropdown>
                </div> -->
                <!-- <div class="alert alert-info">
                  {{schools.data}}
                </div> -->
              </div>
              <div class="table-responsive">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="40%">School Deatails</th>
                      <th v-for="(cl, index) in schClass" :key="index">
                        {{ cl.name }}
                      </th>
                      <!-- <th>Total Student</th> -->
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, index) in schools.data" :key="index">
                      <td class="text-muted">{{ index + 1 }}</td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="dt.school_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ dt.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.type }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td v-if="dt.CRECHE1 != undefined">{{ dt.CRECHE1 }}</td>
                      <td v-if="dt.CRECHE2 != undefined">{{ dt.CRECHE2 }}</td>
                      <td v-if="dt.KG1 != undefined">{{ dt.KG1 }}</td>
                      <td v-if="dt.KG2 != undefined">{{ dt.KG2 }}</td>
                      <td v-if="dt.PRY1 != undefined">{{ dt.PRY1 }}</td>
                      <td v-if="dt.PRY2 != undefined">{{ dt.PRY2 }}</td>
                      <td v-if="dt.PRY3 != undefined">{{ dt.PRY3 }}</td>
                      <td v-if="dt.PRY4 != undefined">{{ dt.PRY4 }}</td>
                      <td v-if="dt.PRY5 != undefined">{{ dt.PRY5 }}</td>
                      <td v-if="dt.PRY6 != undefined">{{ dt.PRY6 }}</td>
                      <td v-if="dt.JSS1 != undefined">{{ dt.JSS1 }}</td>
                      <td v-if="dt.JSS2 != undefined">{{ dt.JSS2 }}</td>
                      <td v-if="dt.JSS3 != undefined">{{ dt.JSS3 }}</td>
                      <td v-if="dt.SSS1 != undefined">{{ dt.SSS1 }}</td>
                      <td v-if="dt.SSS2 != undefined">{{ dt.SSS2 }}</td>
                      <td v-if="dt.SSS3 != undefined">{{ dt.SSS3 }}</td>
                      <!-- <td v-if="dt.TOTAL_REG_STUDENT !=undefined">{{ dt.TOTAL_REG_STUDENT }}</td> -->
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="card-footer table-responsive">
              <pagination
                :links="schools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>

      <b-modal id="upload-school-logo" hide-footer title="Upload School logo">
        <UploadSchooLogo
          :my_modal="this.$bvModal"
          :school="current"
          @school-logo-uploaded="getPaginatedSchools(filters)"
        />
      </b-modal>
      <!-- create Schoolmodal -->
      <b-modal id="create-school" hide-footer title="Create School" size="lg">
        <CreateSchool
          :my_modal="this.$bvModal"
          :data="used_by"
          :lgas="localGovt"
          :school_adm_cat="school_adm_cat"
          @school-created="getPaginatedSchools(filters)"
        />
      </b-modal>
      <!-- edit School modal -->
      <b-modal id="edit-school" hide-footer title="Edit School" size="lg">
        <EditSchool
          :my_modal="this.$bvModal"
          :current_school="current"
          @school-updated="getPaginatedSchools(filters)"
        />
      </b-modal>

      <!-- Manage School Admin -->
      <b-modal
        id="school-admin"
        hide-footer
        title="Manage School Admin"
        size="lg"
      >
        <SchoolAdminUser
          :my_modal="this.$bvModal"
          :school="current"
          @school-admin-detached="getPaginatedSchools"
        />
      </b-modal>

      <b-modal id="upload-school" hide-footer title="Upload " size="lg">
        <UploadSchool
          :my_modal="this.$bvModal"
          :lgas="localGovt"
          :school_adm_cat="school_adm_cat"
          :school_type="school_type"
          @school_uploaded="getPaginatedSchools"
        />
      </b-modal>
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
import CreateSchool from "./Partials/CreateSchool";
import EditSchool from "./Partials/EditSchool";
import UploadSchool from "./Partials/UploadSchool";
import UploadSchooLogo from "./Partials/UploadLogo";
import Pagination from "@/Layout/Components/Pagination";
import SchoolAdminUser from "./Admin/Index";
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
    Pagination,
    CreateSchool,
    EditSchool,
    SchoolAdminUser,
    UploadSchool,
    UploadSchooLogo,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Information ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",

    school_analytics: {},
    lgas: {},
    url: {},
    school_adm_cat: {},
    school_type: {},
    sesTermAll: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    analytics: {},
    form: {},
    used_by: {},
    schools: {},
    admCat: {},
    schClass: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.structure.school.paginatedStudentResultCount");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    getClasses(division_id) {
      this.loading = true;
      let uri = this.route("core.structure.school.getClasses");
      axios
        .post(uri, { division_id: division_id })
        .then((res) => {
          this.schClass = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_session_term"))
        .then((res) => {
          this.sesTermAll = res.data.data;
          this.filters.ses_term_id = this.sesTermAll[0].id;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    calculateTot(sch, param2) {
      var tot = Math.floor(Math.round((param2 / sch.school_type_count) * 100));
      return tot;
    },
    getSchoolAdmissionCategory() {
      var url = this.route(
        "core.structure.school.get_school_admission_category"
      );
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
    },

    deleteSchool(id) {
      this.$swal({
        icon: "warning",
        title: "Delete School",
        text: "Are you sure you want to Perform this operation ?",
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
            .delete("../structure/school/delete/" + id)
            .then((res) => {
              toastr.success("School Deleted Successfully");
              this.getPaginatedSchools();
            })
            .catch((err) => {
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    generateCodeForSchool() {
      this.$swal({
        icon: "warning",
        title: "Generate School Code",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.generatingCode = true;
          let url = this.route("core.structure.school.generate_code");
          axios
            .get(url)
            .then((res) => {
              toastr["success"](
                "School Code Generated Successfully",
                "Success"
              );
              this.getPaginatedSchools();
            })
            .catch((err) => {
              this.$swal("Error", "Error Generating School Code", "error");
            })
            .finally(() => {
              this.generatingCode = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    downloadCodeForSchool() {
      axios({
        url: "/school/download",
        method: "post",
        data: this.filter,
        responseType: "blob",
      })
        .then((res) => {
          var fileURL = window.URL.createObjectURL(new Blob([res.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session_name + "_schools.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {
          this.loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    pushWidth(val) {
      return val;
    },
    getAnalytics(filters = null) {
      this.loading = true;
      let uri = this.route("core.structure.school.getClassesResultAnalytics");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.analytics = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  computed: {
    progressStyles() {
      return {
        width: "50%",
      };
    },
  },
  mounted() {
    this.getAllTerm();
    this.fetchMoestLgas();
    this.getAnalytics();
    this.getPaginatedSchools();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    this.getClasses();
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
