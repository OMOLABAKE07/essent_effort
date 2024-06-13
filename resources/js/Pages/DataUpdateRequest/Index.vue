<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <div class="col-md-3">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">Total Applicants</strong>
                  </div>
                </div>

                <div class="text-center">
                  <h1>
                    {{
                      analytics.total_applicants
                        ? Number(analytics.total_applicants).toLocaleString()
                        : "0"
                    }}
                  </h1>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong></strong>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">Processing Applicants</strong>
                  </div>
                </div>

                <div class="text-center">
                  <h1>
                    {{
                      analytics.total_processing_applicants
                        ? Number(
                            analytics.total_processing_applicants
                          ).toLocaleString()
                        : "0"
                    }}
                  </h1>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong></strong>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">Approved Applicants</strong>
                  </div>
                </div>

                <div class="text-center">
                  <h1>
                    {{
                      analytics.total_approved_applicants
                        ? Number(
                            analytics.total_approved_applicants
                          ).toLocaleString()
                        : "0"
                    }}
                  </h1>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong></strong>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1 mb-3">
                  <div class="text-muted text-center opacity-6">
                    <strong class="text-dark h4">Declined Applicants</strong>
                  </div>
                </div>

                <div class="text-center">
                  <h1>
                    {{
                      analytics.total_declined_applicants
                        ? Number(
                            analytics.total_declined_applicants
                          ).toLocaleString()
                        : "0"
                    }}
                  </h1>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    <span class="text-dark">
                      <strong></strong>
                    </span>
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
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Biodata and change of class request Information.
              </div>
              <!-- <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn d-flex"
              >
                <div>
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
                                @click="$bvModal.show('change-data')"
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Add Learner's with LIN</span>
                              </button>
                    </div>
                  </b-dropdown>
                </div>
              </div> -->
            </div>
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
                is-full-screen
              />

              <div class="card my-3">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Session</span>
                        </div>
                        <select
                          class="form-control custom-select"
                          v-model="filters.session_id"
                          @change="
                            getPaginatedRequest();
                            getAnalytics();
                          "
                        >
                          <option value="">--select session--</option>
                          <option
                            v-for="s in sessions"
                            :value="s.id"
                            :key="s.id"
                          >
                            {{ s.session_name }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <!-- <small class="text-muted">Filter by lgas</small> -->
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Lgas</span>
                        </div>
                        <select
                          name="lgas"
                          v-model="filters.lga"
                          @change="getPaginatedRequest"
                          id=""
                          class="form-control custom-select"
                        >
                          <option value="">--select--</option>
                          <option
                            v-for="(lg, i) in lgas"
                            :key="i"
                            :value="lg.id"
                          >
                            {{ lg.lganame }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="input-group">
                        <div class="input-group-append">
                          <div class="input-group-text">Status</div>
                        </div>
                        <select
                          name=""
                          v-model="filters.status"
                          @change="getPaginatedRequest"
                          id=""
                          class="form-control custom-select"
                        >
                          <option value="">--select status--</option>
                          <option value="processing">Processing</option>
                          <option value="approved">Approved</option>
                          <option value="declined">Declined</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="input-group">
                        <input
                          type="text"
                          v-model="filters.search"
                          class="form-control"
                          id=""
                          placeholder="Search by firstname,lastname,lin"
                        />
                        <div class="input-group-append">
                          <button
                            class="btn btn-primary"
                            @click="getPaginatedRequest(filters)"
                          >
                            search
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="table-responsive-sm" v-if="records.data.length">
                <table class="table table-bordered table-sm">
                  <thead>
                    <tr>
                      <th width="2%">#</th>
                      <th width="48%" style="text-align: center">
                        Original Data
                      </th>
                      <th width="48%" style="text-align: center">
                        Edited Data
                      </th>
                      <th width="10%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(stu, index) in records.data" :key="index">
                      <td style="vertical-align: middle">{{ index + 1 }}</td>
                      <td colspan="2">
                        <div class="card text-center">
                          <div class="card-body special">
                            <h4 style="line-height: 22px; font-size: 1.1rem">
                              {{
                                stu.school &&
                                stu.school.school_name +
                                  " " +
                                  " " +
                                  "(" +
                                  stu.school.school_code +
                                  ")"
                              }}
                            </h4>
                          </div>
                        </div>
                        <table class="" style="width: 100%">
                          <tr>
                            <td style="padding-left: 0">
                              <div class="card">
                                <div class="card-body">
                                  <div
                                    class="widget-content p-0"
                                    style="vertical-align: bottom !important"
                                  >
                                    <div class="widget-content-wrapper">
                                      <div
                                        class="widget-content-left mr-3"
                                        v-if="stu.initial_data.userRecords"
                                      >
                                        <img
                                          width="42"
                                          height="50"
                                          :src="
                                            stu.initial_data.userRecords.image
                                          "
                                          alt=""
                                          class="rounded"
                                        />
                                      </div>
                                      <div
                                        class="widget-content-left"
                                        v-if="stu.initial_data.userRecords"
                                      >
                                        <div
                                          class="widget-heading"
                                          v-if="stu.initial_data.userRecords"
                                        >
                                          {{
                                            stu.initial_data.userRecords &&
                                            stu.initial_data.userRecords.lname +
                                              " " +
                                              stu.initial_data.userRecords
                                                .fname +
                                              " " +
                                              stu.initial_data.userRecords.mname
                                          }}
                                        </div>
                                        <div class="widget-subheading">
                                          {{ stu.initial_data.userRecords.sex }}
                                          {{ stu.initial_data.userRecords.dob }}
                                        </div>
                                        <div class="widget-subheading mb-1">
                                          <p
                                            class="mb-0"
                                            v-if="
                                              stu.initial_data.userRecords
                                                .lga != null
                                            "
                                          >
                                            <b>Lga </b
                                            >{{
                                              stu.initial_data.userRecords.lga
                                                .state.stname +
                                              " - " +
                                              stu.initial_data.userRecords.lga
                                                .lganame
                                            }}
                                          </p>
                                          <p class="mb-0" v-else>
                                            <b>Lga: </b>Not set
                                          </p>
                                        </div>
                                        <div class="widget-subheading mb-1">
                                          <b>Religion:</b>
                                          {{
                                            stu.initial_data.userRecords
                                              .religion != null
                                              ? stu.initial_data.userRecords
                                                  .religion
                                              : "Not set"
                                          }}
                                        </div>
                                        <div class="widget-subheading mb-1">
                                          <b>Class name:</b>
                                          {{
                                            stu.initial_data.userRecords
                                              .class_name
                                          }}
                                        </div>
                                        <div class="widget-subheading">
                                          <b>Request date:</b>
                                          {{
                                            stu.created_at
                                              | moment(
                                                "dddd, MMMM Do YYYY, h:mm:ss a"
                                              )
                                          }}
                                        </div>
                                      </div>
                                      <div
                                        class="widget-content-right"
                                        v-if="
                                          stu.initial_data.userRecords &&
                                          stu.initial_data.userRecords.userid
                                        "
                                      >
                                        <div class="badge badge-danger">
                                          {{
                                            stu.initial_data.userRecords.userid
                                          }}
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                            <td style="padding-right: 0">
                              <div class="card">
                                <div class="card-body">
                                  <div
                                    class="widget-content p-0"
                                    style="vertical-align: bottom;!important"
                                  >
                                    <div class="widget-content-wrapper">
                                      <div class="widget-content-left mr-3">
                                        <img
                                          width="42"
                                          height="50"
                                          :src="stu.image"
                                          alt=""
                                          class="rounded"
                                        />
                                      </div>
                                      <div class="widget-content-left">
                                        <div class="widget-heading">
                                          {{
                                            stu.lname +
                                            " " +
                                            stu.fname +
                                            " " +
                                            stu.mname
                                          }}
                                        </div>
                                        <div class="widget-subheading">
                                          {{ stu.sex }} {{ stu.dob }}
                                        </div>
                                        <div class="widget-subheading mb-1">
                                          <p
                                            class="mb-0"
                                            v-if="stu.lga != null"
                                          >
                                            <b>Lga </b
                                            >{{
                                              stu.lga.state.stname +
                                              " - " +
                                              stu.lga.lganame
                                            }}
                                          </p>
                                          <p class="mb-0" v-else>
                                            <b>Lga: </b>Not set
                                          </p>
                                        </div>
                                        <div class="widget-subheading mb-1">
                                          <b>Religion:</b>
                                          {{
                                            stu.religion != null
                                              ? stu.religion
                                              : "Not set"
                                          }}
                                        </div>
                                        <div class="widget-subheading mb-1">
                                          <b>Class name:</b>
                                          {{ stu.class_name }}
                                        </div>
                                        <div class="widget-subheading">
                                          <b>Last edit:</b>
                                          {{
                                            stu.updated_at
                                              | moment(
                                                "dddd, MMMM Do YYYY, h:mm:ss a"
                                              )
                                          }}
                                        </div>
                                      </div>
                                      <div
                                        class="widget-content-right"
                                        v-if="stu.userid"
                                      >
                                        <div class="badge badge-danger">
                                          {{ stu.userid }}
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                          </tr>
                        </table>
                      </td>

                      <!-- <td>



                                  </td> -->
                      <td style="vertical-align: middle">
                        <span
                          class="badge"
                          :class="{
                            'badge-danger': stu.status == 'declined',
                            'badge-success': stu.status == 'approved',
                            'badge-warning': stu.status == 'processing',
                          }"
                        >
                          {{ stu.status }}
                        </span>
                      </td>
                      <td style="vertical-align: middle">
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
                                  changeOfDataProve(stu.change_of_data_prove)
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>View Change of data proof </span>
                              </button>
                            </div>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="changeStatus(stu.id, 'approved')"
                                v-if="
                                  stu.status == 'processing' ||
                                  stu.status == 'declined'
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Approve </span>
                              </button>
                            </div>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('decline'), (current = stu)
                                "
                                v-if="stu.status == 'processing'"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Decline </span>
                              </button>
                            </div>
                            <div class="pl-2" v-if="stu.status == 'approved'">
                              <!-- <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  v-if="stu.status == 'approved'"
                                              > -->
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span class="pl-2">No action </span>
                              <!-- </button> -->
                            </div>
                            <div v-if="stu.status == 'approved'">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="ReverseApplication(stu.id)"
                                v-if="stu.status == 'approved'"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Reverse Application</span>
                              </button>
                            </div>
                          </b-dropdown>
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

            <div class="card-footer table-responsive">
              <pagination
                :links="records.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>

      <b-modal size="lg" id="decline" title="Decline request  " hide-footer>
        <DeclineReason
          :my_modal="$bvModal"
          :current="current"
          @created="getPaginatedRequest"
        />
      </b-modal>
      <!-- <b-modal size="lg" id="change-data" title="Find Learner with LIN" hide-footer>
        <ChangeData
          :my_modal="$bvModal"
          :current="current"
          @created="getPaginatedRequest"
        />
      </b-modal> -->
      <b-modal
        id="change_of_data"
        size="lg"
        title="Change of data proof  "
        hide-footer
      >
        <div class="card text-center">
          <div class="card-body">
            <embed
              style="width: 50%; height: 400px"
              :src="change_of_data_prove"
            />
          </div>
        </div>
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
import Pagination from "@/Layout/Components/Pagination";
import DeclineReason from "./Partials/DeclineReason";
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
    DeclineReason,
    // ChangeData
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Data Update Request ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",
    filters: {
      status: "",
      lga: "",
    },
    sessions: {},
    loading: false,
    current: {},
    records: { data: [] },
    change_of_data_prove: "",
    analytics: {},
    currentPg: 1,
  }),
  methods: {
    getLgas() {
      axios
        .get("/api/moest/lgas")
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getAllSessions() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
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
    setCurrent(cur) {
      this.current = cur;
    },
    getPaginatedRequest(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("data_update_request.paginated");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.records = res.data;
          // console.log(this.records)
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics() {
      this.loading = true;
      axios
        .post(this.route("data_update_request.analytics"), {
          filters: this.filters,
        })
        .then((res) => {
          this.analytics = res.data;
          // this.prospective_teachers = res.data.prospective_teachers;
        })
        .catch((err) => {
          // toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    ReverseApplication(id) {
      this.$swal({
        icon: "warning",
        title: `Reverse Application`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Continue",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(
              this.route("data_update_request.reverse_application", { id: id })
            )
            .then((res) => {
              toastr.success("Data Update Request status updated successfully");
            })
            .catch((err) => {
              if (err.response.status == 400) {
                return this.$swal("Error", err.response.data, "error");
              }
              this.$swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.loading = false;
              this.getPaginatedRequest(this.filters, this.currentPg);
              this.getAnalytics();
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedRequest(this.filters, k);
      console.log(k,3433);
      this.currentPg = k;
    },
    changeStatus(id, status) {
      this.$swal({
        icon: "warning",
        title: `Change Data update request status to ${status}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, (this action is irreversable!)",

        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .put(this.route("data_update_request.change-status"), {
              id,
              status,
            })
            .then((res) => {
              toastr.success("Data Update Request status updated successfully");
              this.getPaginatedRequest(this.filters,this.currentPg);
            })
            .catch((err) => {
              if (err.response.status == 400) {
                return this.$swal("Error", err.response.data, "error");
              }
              this.$swal(
                "Error",
                "Something went wrong, please try again later ",
                "error"
              );
            })
            .finally(() => {
              this.getAnalytics();
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    changeOfDataProve(d) {
      this.$bvModal.show("change_of_data");
      this.change_of_data_prove = d;
    },
  },
  mounted() {
    this.getPaginatedRequest();
    this.getAllSessions();
    this.getAnalytics();
    this.getLgas();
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

.special {
  padding: 0.2rem !important;
}
</style>
