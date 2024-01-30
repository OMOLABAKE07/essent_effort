<template>
  <div>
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
                    <strong class="text-dark h4">Total</strong>
                  </div>
                </div>

                <div class="text-center">
                  <h1>
                    {{ Number(analytics.quota).toLocaleString() }}
                  </h1>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong>Placement Quota </strong>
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
                  >Learners Placed: (<strong
                    >{{
                      Number(analytics.learners_placed).toLocaleString()
                    }} </strong
                  >)</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-success">
                      {{ analytics.learners_percentage }}%
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-success"
                        role="progressbar"
                        :aria-valuenow="analytics.learners_percentage + '%'"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="'width:' + analytics.learners_percentage + '%'"
                      ></div>
                    </div>
                  </div>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted opacity-6">
                    <span class="text-dark">
                      <strong
                        >Registered Learners: ({{
                          Number(analytics.learners).toLocaleString()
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
                    <strong class="text-dark h4">Average </strong>
                  </div>
                </div>

                <div class="text-center">
                  <h1>{{ Number(analytics.average_placed) }}</h1>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong>Learners per School</strong>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="mb-3 card">
      <div class="card-header-tab card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
          School Quota Information

          <span
            class="position-absolute"
            style="right: 1%"
            v-if="$page.props.auth.user.user_type_id == 1"
          >
            <button class="btn btn-info ml-2" @click="downloadCSV()">
              Download CSV
            </button>
            <button class="btn btn-primary" @click="print()">
              <i class="fa fa-print"></i> Print
            </button>
          </span>
        </div>
      </div>
      <div class="card-body">
        <div class="row mb-3 px-4 my-4">
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Sessions</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.session_id"
                @change="getRecords(filters)"
              >
                <option value="">--Choose Session--</option>
                <option v-for="se in sessions" :value="se.id" :key="se.id">
                  {{ se.session_name }}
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
                @change="getRecords(filters)"
              >
                <option value="">-- choose one --</option>
                <option v-for="(lg, index) in lgas" :key="index" :value="lg.id">
                  {{ lg.lganame }}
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
                @change="getRecords(filters)"
              >
                <option value="">-- choose type --</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search School</span>
              </div>
              <input
                type="text"
                v-model="filters.search"
                class="form-control"
                id=""
                @keyup="getRecords(filters)"
                placeholder="Search by school name"
              />
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <VueElementLoading
            :active="loading"
            :text="loading_text"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div
              class="table-responsive-sm"
              v-if="schools_data.data && schools_data.data.length > 0"
            >
              <table
                class="table table-bordered table-striped table-hover m-2"
                id="printMe"
              >
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="60%">School Details</th>
                    <th width="10%" class="text-center">Quota</th>
                    <th width="10%" class="text-center">Placement</th>
                    <th width="10%" class="text-center">Available Space</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(sch, ind) in schools_data.data" :key="ind">
                    <td>{{ ind + 1 }}</td>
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
                              {{ sch.school_name }} {{ sch.lga.lganame }}
                            </div>
                            <div class="widget-subheading">
                              {{ sch.school_category }} ({{
                                sch.school_category
                              }})
                            </div>
                          </div>
                          <div class="widget-content-right">
                            <div class="badge badge-danger">
                              {{ sch.school_code }}
                            </div>
                            <div
                              class="widget-content-left"
                              v-if="sch.longitude && sch.latitude"
                            >
                              <inertia-link :href="'/location/' + sch.schid">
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
                    <th class="table-info text-center">{{ sch.quota }}</th>
                    <th class="table-success text-center">
                      {{ sch.tot_placed }}
                    </th>
                    <th class="table-warning text-center">
                      {{ sch.quota - sch.tot_placed }}
                    </th>
                    <td v-if="$page.props.auth.user.user_type_id == 1">
                      <div class="btn-actions-pane-right actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <div v-if="Number(sch.tot_placed) > 0">
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="
                                setCurrent(sch);
                                $bvModal.show('placed-learner');
                              "
                            >
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span>View students </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
              <vue-easy-print tableShow ref="easyPrint" v-if="schools_data_print.length">
              <table
                class="table table-bordered table-striped table-hover m-2"
                id="printMe"
              >
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="60%">School Details</th>
                    <th width="10%" class="text-center">Quota</th>
                    <th width="10%" class="text-center">Placement</th>
                    <th width="10%" class="text-center">Available Space</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(sch, ind) in schools_data_print" :key="ind">
                    <td>{{ ind + 1 }}</td>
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
                              {{ sch.school_name }} {{ sch.lga.lganame }}
                            </div>
                            <div class="widget-subheading">
                              {{ sch.school_category }} ({{
                                sch.school_category
                              }})
                            </div>
                          </div>
                          <div class="widget-content-right">
                            <div class="badge badge-danger">
                              {{ sch.school_code }}
                            </div>
                            <div
                              class="widget-content-left"
                              v-if="sch.longitude && sch.latitude"
                            >
                              <inertia-link :href="'/location/' + sch.schid">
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
                    <th class="table-info text-center">{{ sch.quota }}</th>
                    <th class="table-success text-center">
                      {{ sch.tot_placed }}
                    </th>
                    <th class="table-warning text-center">
                      {{ sch.quota - sch.tot_placed }}
                    </th>
                  </tr>
                </tbody>
              </table>
              </vue-easy-print>
          </div>
          <div class="alert alert-danger" v-else>
              No record found use the filter to query the needed data.
            </div>
        </div>
      </div>

      <div class="card-footer">
        <pagination
          :links="schools_data.links"
          v-on:fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>
    <b-modal
      id="placed-learner"
      size="xl"
      hide-footer
      title="All Placed Learner"
    >
      <LearnerList :my_modal="this.$bvModal" :selected_data="current_data" />
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import vueEasyPrint from "vue-easy-print";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import LearnerList from "./Partials/Learner";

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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  components: {
    vueEasyPrint,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    LearnerList,
  },
  layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      analytics: {},
      analyticsLoading: {},
      lgas: {},
      filters: { lga: "" },
      school_type: {},
      sessions: {},
      schools_data: {},
      loading: false,
      loading_text: "",
      current_data: {},
      schools_data_print: [],
    };
  },

  methods: {
    printDoc(){
      this.$refs.easyPrint.print()
      this.schools_data_print=[]
    },
    print() {
      this.loading = true;
      this.loading_text =
        "Fetching Eligible Learner for placement please wait...";
      let uri = this.route(
        "learners_enrollment.learner_placement.admin.placement_list.outward_placement_schools",
        { fetch_type: "non-paginated" }
      );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.schools_data_print = res.data.data;
          this.printDoc()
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
    downloadCSV() {
      this.loading = true;
      this.loading_text = "Downloading students please wait..";
      axios({
        url: route(
          "learners_enrollment.learner_placement.admin.placement_list.downloadCSV"
        ),
        method: "post",
        responseType: "blob",
        data: {
          filters: this.filters 
        },
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;

          fileLink.setAttribute(
            "download",

            "School Quota Information.csv"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },

    getNextPage(k) {
      this.getAllOutwardPlacedSchools(this.filters, k);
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

    getAllOutwardPlacedSchools(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching Eligible Learner for placement";
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.learner_placement.admin.placement_list.outward_placement_schools"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools_data = res.data.data;
        })
        .catch((err) => {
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
            "learners_enrollment.learner_placement.admin.placement_list.outward_placement_analytics"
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
      this.getAllOutwardPlacedSchools(this.filters);
      this.getAnalytics(this.filters);
    },

    getSchoolQuotaAnalytics(filters) {
      this.analyticsLoading = true;
      this.loading = true;
      let uri = this.route(
        "placements.admin.list.paginated_placement_list_analytics"
      );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.analytics = res.data.analytics;
        })
        .catch((err) => {})
        .finally(() => {
          this.analyticsLoading = false;
        });
    },

    getSessions() {
      var url = this.route("core.structure.calendar.session.index");
      axios
        .get(url)
        .then((res) => {
          this.sessions = res.data.data;
          var activeSes = this.sessions.filter((ele) => {
            return ele.status == "active";
          });
          this.filters.session_id = activeSes[0] && activeSes[0].id;
          this.getRecords();
        })
        .catch((err) => {});
    },

    changeStudentSchool(changed_school) {
      this.$swal({
        icon: "info",
        title: "Change student school",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          let payload = {
            user_id: this.current2.user.id,
            school_placed: this.current2.school_placed,
            changed_school_id: changed_school.id,
          };
          this.loadData = true;
          axios
            .post(this.route("placements.admin.list.change_school"), payload)
            .then((res) => {
              this.$swal(
                "Success",
                "Student school changed successfully.",
                "success"
              );
              this.getPlacedStudent(this.current.id);
              this.all_schools = [];
              this.new_school = {
                placement_quotas: [],
                student_placement_secondary_count: 0,
              };
              this.$bvModal.hide("change_school");
            })
            .catch((er) => {
              if (
                er.response.status == 405 &&
                er.response.data.message == "Has registration entry"
              ) {
                return this.$swal(
                  "Not allowed",
                  "This student already have an active registration. Please remove student registration entry for this session term  before proceeding.",
                  "error"
                );
              }
              this.$swal("Error", "Something went wrong.", "error");
            })
            .finally(() => {
              this.loadData = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    setCurrent(d) {
      this.current_data = d;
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
  mounted() {
    this.getSessions();
    this.fetchMoestLgas();
    this.getSchoolType();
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
