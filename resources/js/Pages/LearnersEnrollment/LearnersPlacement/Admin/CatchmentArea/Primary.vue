<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-12">
          <div class="row">
            <VueElementLoading
              :active="analyticsLoading"
              spinner="line-scale"
              color="var(--primary)"
            />

            <div class="col-md-4">
              <div
                class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
              >
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Catchments</strong>
                      </div>
                    </div>
                    <span class="text-dark"
                      >Schools with Catchment Area: (
                      <strong
                        >{{
                          Number(analytics.total_catchment).toLocaleString()
                        }}
                      </strong>
                      )</span
                    >
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left pr-2 fsize-1">
                        <div class="widget-numbers mt-0 fsize-3 text-success">
                          {{ Number(analytics.catchment_percentage) }}%
                        </div>
                      </div>
                      <div class="widget-content-right w-100">
                        <div class="progress-bar-xs progress">
                          <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            :aria-valuenow="
                              analytics.catchment_percentage + '%'
                            "
                            aria-valuemin="0"
                            aria-valuemax="100"
                            :style="
                              'width:' + analytics.catchment_percentage + '%'
                            "
                          ></div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted opacity-6">
                        <span class="text-dark">
                          <strong
                            >Approved Pry Schools : (
                            {{
                              Number(
                                analytics.total_avail_school
                              ).toLocaleString()
                            }}
                            )</strong
                          >
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div
                class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
              >
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Quota</strong>
                      </div>
                    </div>
                    <span class="text-dark"
                      >Schools with Placement Quota: (
                      <strong
                        >{{
                          Number(
                            analytics.total_school_quota
                          ).toLocaleString() ?? 0
                        }}
                      </strong>
                      )</span
                    >
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left pr-2 fsize-1">
                        <div class="widget-numbers mt-0 fsize-3 text-success">
                          {{ analytics.quota_percentage }}%
                        </div>
                      </div>
                      <div class="widget-content-right w-100">
                        <div class="progress-bar-xs progress">
                          <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            :aria-valuenow="analytics.quota_percentage + '%'"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            :style="'width:' + analytics.quota_percentage + '%'"
                          ></div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted opacity-6">
                        <span class="text-dark">
                          <strong
                            >Approved Pry Schools : (
                            {{
                              Number(
                                analytics.total_avail_school
                              ).toLocaleString()
                            }}
                            )</strong
                          >
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div
                class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
              >
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Placement</strong>
                      </div>
                    </div>
                    <span class="text-dark"
                      >Total Placement Quota: (
                      <strong
                        >{{
                          Number(analytics.total_quota).toLocaleString() ?? 0
                        }}
                      </strong>
                      )</span
                    >
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left pr-2 fsize-1">
                        <div class="widget-numbers mt-0 fsize-3 text-success">
                          {{ analytics.percentage }}%
                        </div>
                      </div>
                      <div class="widget-content-right w-100">
                        <div class="progress-bar-xs progress">
                          <div
                            class="progress-bar bg-success"
                            role="progressbar"
                            :aria-valuenow="analytics.percentage + '%'"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            :style="'width:' + analytics.percentage + '%'"
                          ></div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted opacity-6">
                        <span class="text-dark">
                          <strong
                            >Registered Learners : (
                            {{ Number(analytics.learners).toLocaleString() }}
                            )</strong
                          >
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="col-md-4">
              <div
                class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
              >
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4"
                          >Total Available for Placement</strong
                        >
                      </div>
                    </div>

                    <div class="text-center">
                      <h1>{{ Number(analytics.learners).toLocaleString() }}</h1>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted text-center opacity-6">
                        <span class="text-dark">
                          <strong>Learners </strong>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
        </div>
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                School Quota Management for Primary Schools
                {{
                  school_admission.session &&
                  school_admission.session.session_name +
                    " " +
                    school_admission.apptype.apptype_name +
                    " " +
                    school_admission.admission_name
                }}
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Admissions</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.admission_id"
                      @change="getRecords(filters)"
                    >
                      <option value="">--select admission--</option>
                      <option
                        v-for="adm in admissions"
                        :value="adm.id"
                        :key="adm.id"
                      >
                        {{
                          adm.session &&
                          adm.session.session_name +
                            " " +
                            adm.admission_name +
                            " " +
                            adm.admission_name
                        }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="getRecords(filters)"
                    >
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                      @change="getRecords()"
                    >
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-1 mb-2">
                  <button
                    @click="getRecords(filters)"
                    type="button"
                    class="btn btn-success"
                  >
                    Search
                  </button>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  class="table-responsive"
                  v-if="all_pry_schools.data.length"
                >
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th width="10%">Placement Quota</th>
                        <th width="35%">Secondary schools</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(data, index) in all_pry_schools.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="data.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ data.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ data.lga.lganame + " LGA" }} ({{
                                    data.school_category
                                  }})
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ data.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td class="text-center">{{ data.quota ?? 0 }}</td>
                        <td>
                          <div v-if="data.catchment_seconadry_schools.length">
                            <span
                              class="badge badge-dark m-1"
                              v-for="(
                                sc, i
                              ) in data.catchment_seconadry_schools"
                              :key="i"
                            >
                              {{ sc.school_name + " - " + sc.school_code }}
                            </span>
                          </div>
                          <div class="alert alert-danger" v-else>
                            <p>Secondary School not set</p>
                          </div>
                        </td>
                        <td>
                          <div
                            class="btn-actions-pane-right actions-icon-btn"
                            v-if="filters.admission_id"
                          >
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                              v-if="school_admission.status == 'active'"
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div v-if="data.is_special == 'no'">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('add');
                                    current = data;
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Set Cachment Areas</span>
                                </button>
                              </div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="data.is_special == 'yes'"
                                @click="
                                  $bvModal.show('add-special');
                                  current = data;
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Special School Catchment</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('set-quota');
                                  current = data;
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Set Placement Quota</span>
                              </button>
                            </b-dropdown>
                            <span class="badge badge-danger" v-else>
                              Inactive
                            </span>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="all_pry_schools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- MODAL -->
    <b-modal id="add" size="xl" hide-footer title="Add Secondary School">
      <Create
        :my_modal="this.$bvModal"
        :current="current"
        :lgas="lgas"
        @created="getPaginatedSchools(filters, currentLink)"
      />
    </b-modal>
    <!-- Special cachment -->
    <b-modal id="add-special" size="lg" hide-footer title="Add Flagship School">
      <SpecialPlacement
        :my_modal="this.$bvModal"
        :current="current"
        :lgas="lgas"
        @created="getPaginatedSchools(filters, currentLink)"
      />
    </b-modal>

    <b-modal id="set-quota" size="md" hide-footer title="Set placement Quota">
      <SetQuota
        :my_modal="this.$bvModal"
        :current="[current, school_admission]"
        @created="getPaginatedSchools(filters, currentLink)"
      />
    </b-modal>
  </div>
</template>

  <script>
//   import Main from "@/Layout/Wrappers/baseLayout";
//   import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import Create from "./Partials/Create";
import SpecialPlacement from "./Partials/SpecialPlacement";
// import Edit from "./Partials/Edit";
import SetQuota from "./Partials/SetQuota";
import VueElementLoading from "vue-element-loading";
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
    //   PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Create,
    SetQuota,
    SpecialPlacement,
    VueElementLoading,
  },
  props: ["migrate", "prev_ses_term"],
  data() {
    return {
      all_pry_schools: { data: [] },
      current: {},
      filters: {},
      lgas: {},
      analytics: {},
      analyticsLoading: false,
      admissions: {},
      school_admission: {},
      loading: false,
      session_term: [],
      currentLink: "",
      lgas: [],
    };
  },
  methods: {
    getAllNormalPlacememtAdmission() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.learner_placement.admin.setup.get_all_paginated_admission",
            { fetch_type: "non-paginated" }
          )
        )
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.learner_placement.admin.catchment_area.get_all_paginated_schools"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loading = false;
          this.all_pry_schools = res.data.data;
          this.school_admission = res.data.admission;
          this.filters.admission_id = res.data.admission.id;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics(filters = null, url = false) {
      this.analyticsLoading = true;
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.learner_placement.admin.catchment_area.get_placement_primary_analytics"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.analytics = res.data.data;
          this.analyticsLoading = false;
        })
        .catch((err) => {
          this.analyticsLoading = false;
        })
        .finally(() => {
          this.analyticsLoading = false;
        });
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
      this.currentLink = k;
    },

    getRecords() {
      this.getPaginatedSchools(this.filters);
      this.getAnalytics(this.filters);
    },
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },
    removeSubject(secId, pryId) {
      let payload = { secId, pryId };
      this.loading = true;
      axios
        .post(this.route("placements.admin.remove.school"), payload)
        .then((res) => {
          toastr.success("School removed successful");
          this.getPaginatedSchools(this.filters, this.currentLink);
          this.loading = false;
        })
        .catch((err) => {
          toastr.error("Unable to remove school");
          this.loading = false;
        });
    },
    calculatePercentage(total_placed, total_quota) {
      var tot = Math.floor(
        Math.round(
          ((total_placed ? total_placed : 0) /
            (total_quota == 0 ? 1 : total_quota)) *
            100
        )
      );
      return tot;
    },
  },
  computed: {},
  mounted() {
    this.fetchMoestLgas();
    this.getAllNormalPlacememtAdmission();
    this.getRecords();
    this.getSessionTerm();
  },
  // layout: (h, page) => h(Main, [page]),
};
</script>
