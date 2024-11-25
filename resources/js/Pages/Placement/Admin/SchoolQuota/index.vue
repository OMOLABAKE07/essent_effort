<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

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
                      <span class="input-group-text">Session</span>
                    </div>
                    <select
                      @change="getPaginatedSchools(filters)"
                      class="form-control custom-select"
                      v-model="filters.ses_id"
                    >
                      <option value="">-- Select --</option>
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
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="getPaginatedSchools(filters)"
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
                      @change="getPaginatedSchools(filters)"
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
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Cat.</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                      @change="getPaginatedSchools(filters)"
                    >
                      <option value="">-- choose type --</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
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
                      <th width="50%">School Deatails</th>
                      <th width="40%">Quota Info</th>
                      <!-- <th>Cut-Off-Mark</th> -->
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
                                {{ dt.lga.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.school_type.type }} ({{
                                  dt.school_category
                                }})
                              </div>
                            </div>
                            <br />
                            <div class="">
                              <div class="badge badge-danger">
                                {{ dt.school_code }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>

                      <td class="text-center">
                        <div
                          v-if="dt.placement_quotas.length"
                          class="d-flex justify-content-between"
                        >
                          <div class="">
                            Quota:
                            <p>
                              <span class="badge badge-success">{{
                                dt.placement_quotas.length
                                  ? dt.placement_quotas[0].quota
                                  : "Not set"
                              }}</span>
                            </p>
                          </div>
                          <div class="">
                            Used:
                            <p>
                              <span class="badge badge-secondary">{{
                                dt.student_placement_secondary.length
                              }}</span>
                            </p>
                          </div>
                        </div>
                        <div v-else class="alert alert-info">
                          <p>Quota not set</p>
                        </div>
                      </td>

                      <!-- <td class="text-center">
                        <span class="badge badge-pills badge-primary">{{dt.quota}}</span>
                      </td> -->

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
      <b-modal id="set-quota" hide-footer title="Set School Quota">
        <SetQuota
          :my_modal="this.$bvModal"
          :school="current"
          :session="session"
          :selected_session="filters.ses_id"
          @quota-created="getPaginatedSchools(filters)"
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
    heading: "School Quota Information ",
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
    session: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.admin.quota.painated");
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

    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.filters.ses_id = this.$page.props.active_session.session_id;
    this.getAllSession();

    this.fetchMoestLgas();

    this.getPaginatedSchools(this.filters);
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
