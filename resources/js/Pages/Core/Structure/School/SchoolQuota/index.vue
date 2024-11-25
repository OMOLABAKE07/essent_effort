<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <!-- <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_school }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black;"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Pry.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_primary }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black;"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_primary_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_primary_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Jnr</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_junior }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black;"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_junior_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_junior_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Snr.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_senior }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black;"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_senior_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_senior_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Cmb.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_combine }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black;"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_combine_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px;"
                    >
                      {{ school_analytics.total_combine_private }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> -->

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
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.ses_term_id"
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
                <div class="col-md-6 my-3">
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
                <div class="col-md-2 my-3">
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
                </div>
              </div>
              <div class="table-responsive-sm">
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
                      <th>School Deatails</th>
                      <th>Quota</th>
                      <th>Cut-Off-Mark</th>
                      <th>Status</th>
                      <th>Action</th>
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
                                {{ dt.type }} ({{ dt.school_category }})
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.school_code }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>

                      <td class="text-center">
                        <span class="badge badge-pills badge-primary">45</span>
                      </td>

                      <td class="text-center">
                        <span class="badge badge-pills badge-primary">200</span>
                      </td>

                      <td class="">
                        <div
                          class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{
                            'badge-success': dt.status == 'active',
                            'badge-danger': dt.status == 'inactive',
                          }"
                        >
                          {{ dt.status }}
                        </div>
                      </td>
                      <td class="">
                        <div class="btn-actions-pane-right actions-icon-btn">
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
                                @click="
                                  setCurrent(dt);
                                  $bvModal.show('set-quota');
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Set Quota</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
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

      <!-- Manage School Admin -->
      <b-modal
        id="set-quota"
        hide-footer
        title="Set School Quota and Cut-Off-Mark"
      >
        <SetQuota
          :my_modal="this.$bvModal"
          :school="current"
          @school-logo-uploaded="getPaginatedSchools(filters)"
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
import SetQuota from "./Partials/SetQuota";
import Pagination from "@/Layout/Components/Pagination";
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
    SetQuota,
    // CreateSchool,
    // EditSchool,
    // SchoolAdminUser,
    // UploadSchool,

    // UploadSchooLogo,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Information ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",

    school_analytics: {},
    lgas: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    ses_term_id: "",
    schools: {},
    admCat: {},
    sesTermAll: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.structure.school.quota.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data;
          }
        })
        .catch((err) => {})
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
        text: "Are you sure you want to Perform this operation ? ",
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
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_session_term"))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getActiveSessTerm() {
      let url = this.route("api.get_active_term");
      axios
        .get(url)
        .then((res) => {
          this.filters.ses_term_id = res.data.data.id;

          this.session_term =
            res.data.data.session.session_name +
            " - " +
            res.data.data.term.term_name;
        })
        .catch((err) => {
          this.$this.$swal(
            "Error",
            "Unable to fetch active session-term",
            "error"
          );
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

    getAnalytics(filters = null) {
      this.analytics_loading = true;
      axios
        .post(this.route("core.structure.school.analytics"), {
          filters: filters,
        })
        .then((res) => {
          this.school_analytics = res.data.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
  },
  mounted() {
    this.getAllTerm();
    this.getActiveSessTerm();
    this.fetchMoestLgas();
    this.getAnalytics();
    this.getPaginatedSchools();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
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
