<template>
  <transition name="fade" mode="out-in">
    <div>
      <div class="row">
        <div class="col-md-12 mb-3">
          <div class="row">
            <div class="col-md-3">
              <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Catchment</strong>
                      </div>
                    </div>

                    <div class="text-center click-me" @click="$bvModal.show('show_schools')">
                      <h1>{{ analytics.attached_count }}</h1>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted text-center opacity-6">
                        <span class="text-dark">
                          <strong>School </strong>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Placement Quota</strong>
                      </div>
                    </div>
                    <span class="text-dark">Placement: ({{
                      analytics.total_placed.toLocaleString()
                    }})</span>
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left pr-2 fsize-1">
                        <div class="widget-numbers mt-0 fsize-3 text-success">
                          {{ analytics.percentage }}%
                        </div>
                      </div>
                      <div class="widget-content-right w-100">
                        <div class="progress-bar-xs progress">
                          <div class="progress-bar bg-success" role="progressbar"
                            :aria-valuenow="analytics.percentage + '%'" aria-valuemin="0" aria-valuemax="100"
                            :style="'width:' + analytics.percentage + '%'">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted opacity-6">
                        <span class="text-dark">
                          <strong>Quota: ({{
                            Number(
                              analytics.school_quota_given
                            ).toLocaleString()
                          }})</strong>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Class Registration</strong>
                      </div>
                    </div>
                    <span class="text-dark">Learners Placed in Class: ({{
                      analytics.reg_count.toLocaleString()
                    }})</span>
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left pr-2 fsize-1">
                        <div class="widget-numbers mt-0 fsize-3 text-success">
                          {{ analytics.reg_percentage }}%
                        </div>
                      </div>
                      <div class="widget-content-right w-100">
                        <div class="progress-bar-xs progress">
                          <div class="progress-bar bg-success" role="progressbar"
                            :aria-valuenow="analytics.reg_percentage + '%'" aria-valuemin="0" aria-valuemax="100"
                            :style="'width:' + analytics.reg_percentage + '%'">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="widget-content-left fsize-1">
                      <div class="text-muted opacity-6">
                        <span class="text-dark">
                          <strong>Total Placement: ({{
                            Number(analytics.total_placed).toLocaleString()
                          }})</strong>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
                <div class="widget-content p-0 w-100">
                  <div class="widget-content-outer">
                    <div class="widget-content-left fsize-1 mb-3">
                      <div class="text-muted text-center opacity-6">
                        <strong class="text-dark h4">Placement </strong>
                      </div>
                    </div>

                    <div class="text-center">
                      <div class="row">
                        <div class="col-6">
                          <h1>{{ analytics.male }}</h1>
                          <span>Male</span>
                        </div>
                        <div class="col-6 border-left">
                          <h1>{{ analytics.female }}</h1>
                          <span>Female</span>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="widget-content-left fsize-1">
                                      <div class="text-muted text-center opacity-6">
                                        <span class="text-dark">
                                          <strong>Learners per School</strong>
                                        </span>
                                      </div>
                                    </div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              Incoming Placement
              <div class="ml-auto">
                <button class="btn-sm btn btn-info mr-2" @click="downloadCsv()">
                  <i class="fa fa-download"></i>
                  Download CSV
                </button>
                <button class="btn-sm btn btn-primary" @click="print()">
                  <i class="fa fa-print"></i>
                  Print List
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter By Session</span>
                    </div>
                    <select class="form-control custom-select" v-model="filters.session_id" @change="getRecords(filters)">
                      <option value="">--select session--</option>
                      <option v-for="s in sessions" :value="s.id" :key="s.id">
                        {{ s.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Placement Status</span>
                    </div>
                    <select class="form-control custom-select" v-model="filters.placed_status"
                      @change="getRecords(filters)">
                      <option value="">--select Admission--</option>
                      <option value="placed">Placed</option>
                      <option value="unplaced">Unplaced</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LIN</span>
                    </div>
                    <input type="text" class="form-control" v-model="filters.search" />
                    <div class="input-group-append">
                      <button type="button" @click="getRecords(filters)" class="btn btn-primary btn-sm">
                        Search
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale" color="var(--primary)" />
                <div class="col-md-12">
                  <div class="table-responsive-sm" v-if="placable_learners.data && placable_learners.data.length > 0
                    ">
                    <table class="table table-sm table-bordered table-hover">
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <th width="30%">Learner's Info.</th>
                          <th width="30%">Placed From</th>
                          <th width="20%">Placement Type</th>
                          <th width="10%">Class Placed</th>
                          <th width="5%">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(plc, index) in placable_learners.data" :key="index">
                          <td>{{ index + 1 }}</td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img width="42" height="50" :src="plc.user.image" alt="" class="rounded" />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{
                                      plc.user.lname +
                                      " " +
                                      plc.user.fname +
                                      " " +
                                      plc.user.mname
                                    }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ plc.user.sex }}<br />
                                    {{ plc.user.dob }}
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div class="badge badge-danger">
                                    {{ plc.user.userid }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td>
                            <div class="alert alert-success" v-if="plc.previous_school">
                              <b>Placed From: </b>{{
                                plc.previous_school.school_name +
                                " " +
                                plc.previous_school.school_code
                              }}
                            </div>
                            <div class="alert alert-danger" v-if="plc.previous_school &&
                                plc.previous_school.id == plc.school_placed.id
                                ">
                              Learner applied from Outside state.
                            </div>
                          </td>
                          <td>
                            <div class="alert alert-info">
                              {{
                                plc.admission.apptype.apptype_name
                                ? "This learner was placed through " +
                                plc.admission.apptype.apptype_name
                                : "-"
                              }} on {{ formatDate(plc?.application_date) }}
                            </div>
                          </td>
                          <td>
                            <div class="alert alert-success" v-if="plc.class_school_id > 0">
                              {{
                                plc.class_school.class_description[0]
                                  .class_programme[0].classess[0].name
                              }}
                              {{ plc.class_school.class_description[0].name }}
                            </div>
                            <div class="alert alert-danger" v-else>--</div>
                          </td>
                          <td>
                            <div class="btn-actions-pane-right actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                </span>
                                <button type="button" tabindex="0" class="dropdown-item" v-if="plc.class_school_id < 1"
                                  @click="
                                    setSelectedItem({ plc });
                                  $bvModal.show('place_learner');
                                  ">
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Place to Class</span>
                                </button>

                                <button type="button" tabindex="0" class="dropdown-item" v-else @click="
                                  setSelectedItem({ plc });
                                $bvModal.show('place_learner');
                                ">
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Re-add to Class</span>
                                </button>
                              </b-dropdown>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                    <div>
                      <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale"
                        color="var(--primary)" />
                      <vue-easy-print tableShow ref="easyPrint" v-if="placable_learners_print.length">
                        <table class="table table-sm table-bordered table-hover">
                          <thead>
                            <tr>
                              <th width="5%">#</th>
                              <th width="30%">Learner's Info.</th>
                              <th width="30%">Placed From</th>
                              <th width="20%">Placement Type</th>
                              <th width="10%">Class Placed</th>
                              <th width="5%">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="(plc, index) in placable_learners_print" :key="index">
                              <td>{{ index + 1 }}</td>
                              <td>
                                <div class="widget-content p-0">
                                  <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                      <img width="42" height="50" :src="plc.user.image" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                      <div class="widget-heading">
                                        {{
                                          plc.user.lname +
                                          " " +
                                          plc.user.fname +
                                          " " +
                                          plc.user.mname
                                        }}
                                      </div>
                                      <div class="widget-subheading">
                                        {{ plc.user.sex }}<br />
                                        {{ plc.user.dob }}
                                      </div>
                                    </div>
                                    <div class="widget-content-right">
                                      <div class="badge badge-danger">
                                        {{ plc.user.userid }}
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <div class="alert alert-success" v-if="plc.previous_school">
                                  <b>Placed From: </b>{{
                                    plc.previous_school.school_name +
                                    " " +
                                    plc.previous_school.school_code
                                  }}
                                </div>
                                <div class="alert alert-danger" v-if="plc.previous_school &&
                                    plc.previous_school.id == plc.school_placed.id
                                    ">
                                  Learner applied from Outside state.
                                </div>
                              </td>
                              <td>
                                <div class="alert alert-info">
                                  {{
                                    plc.admission.apptype.apptype_name
                                    ? "This learner was placed through " +
                                    plc.admission.apptype.apptype_name
                                    : "-"
                                  }} {{ formatDate(plc.application_date) }}
                                </div>
                              </td>
                              <td>
                                <div class="alert alert-success" v-if="plc.class_school_id > 0">
                                  {{
                                    plc.class_school.class_description[0]
                                      .class_programme[0].classess[0].name
                                  }}
                                  {{ plc.class_school.class_description[0].name }}
                                </div>
                                <div class="alert alert-danger" v-else>--</div>
                              </td>
                              <td>
                                <div class="btn-actions-pane-right actions-icon-btn">
                                  <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                    <span slot="button-content">
                                      <font-awesome-icon icon="th" />
                                    </span>
                                    <button type="button" tabindex="0" class="dropdown-item"
                                      v-if="plc.class_school_id < 1" @click="
                                        setSelectedItem({ plc });
                                      $bvModal.show('place_learner');
                                      ">
                                      <i class="dropdown-icon lnr-inbox"></i>
                                      <span>Place to Class</span>
                                    </button>

                                    <button type="button" tabindex="0" class="dropdown-item" v-else @click="
                                      setSelectedItem({ plc });
                                    $bvModal.show('place_learner');
                                    ">
                                      <i class="dropdown-icon lnr-inbox"></i>
                                      <span>Re-add to Class</span>
                                    </button>
                                  </b-dropdown>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </vue-easy-print>
                    </div>

                  </div>
                  <div class="alert alert-warning" v-else>
                    No record found. use the admission filter to select load
                    eligible Learners.
                  </div>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination :links="placable_learners.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
        <b-modal id="place_learner" size="xl" hide-footer title="Place Learner to Class">
          <PlaceLearnerToClass :my_modal="$bvModal" :current="slected_data"
            @learner-placed="getEligibleLearnerForPlacement(filters)" />
        </b-modal>
        <b-modal id="show_schools" size="lg" hide-footer title="Update School Quota">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="40%">School Details</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(dt, index) in analytics.all_schools" :key="index">
                <td class="text-muted">{{ index + 1 }}</td>
                <td>
                  <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left mr-3">
                        <img width="42" height="50" :src="dt.school_logo" alt="" class="rounded" />
                      </div>
                      <div class="widget-content-left">
                        <div class="widget-heading">
                          {{ dt.school_name }} {{ dt.lganame }}
                        </div>
                        <div class="widget-subheading">
                          {{ dt.type }} ({{ dt.school_category }})
                        </div>
                        <div class="widget-subheading" v-if="dt.school_category == 'private'"></div>
                      </div>
                      <div class="widget-content-right">
                        <div class="badge badge-danger" v-if="dt.school_code">
                          {{ dt.school_code }}
                        </div>
                        <br />
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </b-modal>
      </div>
      <b-modal id="place_learner" size="xl" hide-footer title="Place Learner to Class">
        <PlaceLearnerToClass :my_modal="$bvModal" :current="slected_data"
          @learner-placed="getEligibleLearnerForPlacement(filters, page)" />
      </b-modal>
      <b-modal id="show_schools" size="lg" hide-footer title="Update School Quota">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="40%">School Details</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dt, index) in analytics.all_schools" :key="index">
              <td class="text-muted">{{ index + 1 }}</td>
              <td>
                <div class="widget-content p-0">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left mr-3">
                      <img width="42" height="50" :src="dt.school_logo" alt="" class="rounded" />
                    </div>
                    <div class="widget-content-left">
                      <div class="widget-heading">
                        {{ dt.school_name }} {{ dt.lganame }}
                      </div>
                      <div class="widget-subheading">
                        {{ dt.type }} ({{ dt.school_category }})
                      </div>
                      <div class="widget-subheading" v-if="dt.school_category == 'private'"></div>
                    </div>
                    <div class="widget-content-right">
                      <div class="badge badge-danger" v-if="dt.school_code">
                        {{ dt.school_code }}
                      </div>
                      <br />
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </b-modal>
    </div>
  </transition>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import PlaceLearnerToClass from "./Partials/PlaceLeanerToClass";
import vueEasyPrint from "vue-easy-print";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {},
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    Pagination,
    PlaceLearnerToClass,
    vueEasyPrint,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      page: null,
      filters: {},
      admissions: {},
      placable_learners: {},
      placable_learners_print: [],
      school_admission: {},
      slected_data: {},
      sessions: {},
      analytics: {},
      analyticsLoading: false,
    };
  },

  data() {
    return {
      loading: false,
      loading_text: "",
      filters: {},
      admissions: {},
      placable_learners: {},
      placable_learners_print: [],
      school_admission: {},
      slected_data: {},
      sessions: {},
      analytics: {},
      analyticsLoading: false,
    };
  },
  methods: {
    formatDate(value) {
      if (!value) return ''
      return new Date(value).toLocaleString('en-US', {
        month: 'short',  
        day: 'numeric',  
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true 
      })
    },
    print() {
      this.loading = true;
      this.loading_text =
        "Fetching all eligble Learners for your school please wait...";
      let uri = this.route(
        "learners_enrollment.learner_placement.admin.process.into.get_eligible_learners",
        { fetch_type: "non-paginated" }
      );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
      this.loading = true;
          this.placable_learners_print = res.data.data;
      this.loading = false;

          this.$refs.easyPrint.print();
        })
        .catch((err) => {
          this.loading = false;
          console.log(err);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    downloadCsv() {
      this.loading = true;
      this.loading_text = "Downloading students please wait..";
      axios({
        url: route(
          "learners_enrollment.learner_placement.admin.process.into.downlodcsv"
        ),
        method: "post",
        responseType: "blob",
        data: {
          filters: this.filters,
        },
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;

          fileLink.setAttribute(
            "download",

            `${this.$page.props.auth.school.school_name} Placement Information.csv`
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => { })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    setSelectedItem(d) {
      this.slected_data = d;
    },
    getAllSessions() {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      axios
        .get(route("core.structure.calendar.session.index"))
        .then((res) => {
          this.sessions = res.data.data;
          var activeAdm = this.sessions.filter((ele) => {
            return ele.status == "active";
          });

          this.filters.session_id = activeAdm[0] && activeAdm[0].id;

          this.getRecords();
        })
        .catch((err) => { })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getEligibleLearnerForPlacement(filters = null, url = false) {
      this.loading = true;
      this.loading_text =
        "Fetching all eligble Learners for your school please wait...";
      let uri = url
        ? url
        : this.route(
          "learners_enrollment.learner_placement.admin.process.into.get_eligible_learners"
        );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.placable_learners = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
          console.log(err);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getAnalytics(filters = null, url = false) {
      this.analyticsLoading = true;
      let uri = url
        ? url
        : this.route(
          "learners_enrollment.learner_placement.admin.process.into.get_analytics",
          { school_id: this.$page.props.auth.user.teacher.school_id }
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
    getRecords() {
      this.getEligibleLearnerForPlacement(this.filters);
      this.getAnalytics(this.filters);
    },
    getNextPage(k) {
      this.page = k;
      this.getEligibleLearnerForPlacement(this.filters, k);
    },
  },
  mounted() {
    this.getAllSessions();
  }
}

</script>
