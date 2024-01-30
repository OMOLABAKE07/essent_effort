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
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i
                  class="header-icon lnr-apartment mr-3 text-muted opacity-6"
                ></i>
                School Information
              </div>
              <!-- <div class="btn-actions-pane-right actions-icon-btn"></div> -->
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Admission</span>
                    </div>
                    <select
                      @change="getPaginatedSchools(filters)"
                      class="form-control custom-select"
                      v-model="filters.admission_id"
                    >
                      <option value="">-- Select --</option>
                      <option
                        v-for="ses_term in sessions"
                        :key="ses_term.id"
                        :value="ses_term.id"
                      >
                        {{ ses_term.session_name }}/{{
                          ses_term.apptype_name
                        }}/{{ ses_term.admission_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-3">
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
                <div class="col-md-3 mb-3">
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
                <div class="col-md-3 mb-3">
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
                      <option value="private">Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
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
              </div>
              <div class="table-responsive">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="
                    align-middle
                    my-3
                    table table-borderless table-striped table-hover
                    m-2
                  "
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="40%">School Deatails</th>
                      <th>
                        <div class="text-center">Cut-Off Mark</div>
                      </th>
                      <!--<th>Status</th>-->
                      <th>Quota</th>
                      <th>Used</th>
                      <th width="5%">Action</th>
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
                                {{ dt.school_name }} {{ dt.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.type }} ({{ dt.school_category }})
                              </div>
                              <div
                                class="widget-subheading"
                                v-if="dt.school_category == 'private'"
                              >
                                <span v-if="dt.school_abbreviation !== null">
                                  <a
                                    target="_blank"
                                    :href="`http://${dt.school_abbreviation}.moest.ogunstate.gov.ng/`"
                                    >{{
                                      dt.school_abbreviation
                                    }}.moest.ogunstate.gov.ng</a
                                  >
                                </span>
                                <button
                                  @click="
                                    current = dt;
                                    $bvModal.show('abbreviation_form');
                                  "
                                  v-else
                                  class="badge badge-dark"
                                  style="background-color: #000000 !important"
                                >
                                  Create Moest Profile
                                </button>
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div
                                class="badge badge-danger"
                                v-if="dt.school_code"
                              >
                                {{ dt.school_code }}
                              </div>
                              <br />
                              <div
                                v-if="
                                  dt.school_category == 'private' &&
                                  dt.school_type_id == 1
                                "
                                class="mt-2 badge"
                                :class="{
                                  'badge-warning':
                                    dt.approval_status == 'ineligible',
                                  'badge-success':
                                    dt.approval_status == 'eligible',
                                }"
                              >
                                {{
                                  dt.approval_status == "eligible"
                                    ? "Eligible for placement"
                                    : "Not eligible for placement"
                                }}
                              </div>
                              <div
                                class="widget-content-left"
                                v-if="dt.longitude && dt.latitude"
                              >
                                <inertia-link :href="'/location/' + dt.schid">
                                  <span
                                    class="fa fa-map-marker fa-2x"
                                    title="View Location Google Map"
                                  ></span>
                                </inertia-link>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="text-center">
                          <span class="badge badge-primary" v-if="dt.cutoff">{{
                            dt.cutoff
                          }}</span>
                        </div>
                      </td>
                      <!--<td class="">-->
                      <!--    <div-->
                      <!--    class="-->
                      <!--        ml-1-->
                      <!--        badge badge-pill badge-success badge-success-->
                      <!--    "-->
                      <!--    :class="{-->
                      <!--        'badge-success': dt.status == 'active',-->
                      <!--        'badge-danger': dt.status == 'inactive',-->
                      <!--    }"-->
                      <!--    >-->
                      <!--    {{ dt.status }}-->
                      <!--    </div>-->
                      <!--</td>-->
                      <td class="">
                        <div class="badge badge-warning">
                          {{ dt.quota }}
                        </div>
                      </td>
                      <td class="">
                        <div
                          class="badge badge-danger"
                          @click="
                            setCurrent(dt);
                            $bvModal.show('placed_list');
                          "
                        >
                          {{ dt.total_placed }}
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
                                  <span>Set Cut Off Mark</span>
                                </button>
                              </div>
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

      <b-modal id="set-quota" hide-footer title="Set School Cut Off Mark">
        <div class="main-card card">
          <form @submit.prevent="setCutOffMark">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-body">
              <div class="col-12">
                <div class="alert alert-info">
                  <h4>
                    {{ form.school_name }}
                  </h4>
                </div>
              </div>
              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Cut Off Mark</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.cutoff"
                    required
                  />
                </div>
                <small class="text-danger">{{ errorMsg.cutoff }}</small>
              </div>
              <div class="col-12">
                <div class="text-right">
                  <button
                    class="btn btn-light"
                    type="button"
                    @click="$bvModal.hide('set-quota')"
                  >
                    Cancel
                  </button>
                  <button class="btn btn-primary" type="submit">
                    Set Cut Off
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </b-modal>

      <b-modal id="placed_list" hide-footer title="Placed" size="lg">
        <PlacedList :my_modal="this.$bvModal" :current="form" />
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
import Abbreviation from "./Partials/Abbreviation";
import ViewKeys from "./Partials/ViewKeys";
import EditSchool from "./Partials/EditSchool";
import UploadSchool from "./Partials/UploadSchool";
import PlacedList from "./Partials/PlacedList";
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
    Abbreviation,
    ViewKeys,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    CreateSchool,
    EditSchool,
    SchoolAdminUser,
    UploadSchool,
    UploadSchooLogo,
    PlacedList,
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
    sessions: {},
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    schools: {},
    admCat: {},
    errorMsg: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.form = cur;
    },

    setCutOffMark() {
      axios
        .post("../school/set-cut-off/" + this.form.id, this.form)
        .then((res) => {
          toastr.success("Operation Successfully");
          this.getPaginatedSchools(this.filters);
          this.$bvModal.hide("set-quota");
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.structure.school.quota_paginated");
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

    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
    },

    getOpenedAdmission() {
      var url = this.route("core.structure.school.getOpenedAdmissions", {
        apptype_id: 1,
      });
      this.loading = true;
      axios
        .get(url)
        .then((res) => {
          this.sessions = res.data;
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
    this.fetchMoestLgas();
    this.getOpenedAdmission();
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

.widget-content-right .badge-warning {
  background-color: #c5931a !important;
}
</style>
