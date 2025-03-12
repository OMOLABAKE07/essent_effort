<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Total</span>
                <span class="widget-numbers text-dark">{{
                  min_analytics_staff.total
                }}</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span
                  >Male -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ min_analytics_staff.total_male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ min_analytics_staff.total_female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Administrative</span>
                <span class="widget-numbers text-dark">{{
                  min_analytics_staff.total_admin
                }}</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span
                  >Male
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ min_analytics_staff.total_admin_male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 16px"
                    >{{ min_analytics_staff.total_admin_female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Zonal</span>
                <span class="widget-numbers text-dark">{{
                  min_analytics_staff.total_zonal
                }}</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span
                  >Male
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ min_analytics_staff.total_zonal_male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 16px"
                    >{{ min_analytics_staff.total_zonal_female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Ministry staff manager
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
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
                      @click="$bvModal.show('create-ministy-staff')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New Ministry Staff</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-ministry-staff')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Upload multiple</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Ministry Category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.staff_category"
                      @change="getPaginatedMinStaff(filters)"
                    >
                      <option value="">-- choose --</option>
                      <option value="all">All</option>
                      <option value="tescom">TESCOM</option>
                      <option value="subeb">SUBEB</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter by type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.staff_type"
                      @change="getPaginatedMinStaff(filters)"
                    >
                      <option value="">-- choose --</option>
                      <option value="zonal">Zonal</option>
                      <option value="administrative">Administrative</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      @keyup="getPaginatedMinStaff(filters)"
                    />
                  </div>
                </div>
              </div>

              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="table-responsive-sm" v-if="mins_staff.data.length">
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="70%">Basic Info</th>
                      <th width="10%">Staff Category</th>
                      <th width="10%">Staff Type</th>
                      <th width="10%">Staff Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(min_staff, index) in mins_staff.data"
                      :key="index"
                    >
                      <td>{{ index + 1 }}</td>
                      <td class="">
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="min_staff.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  min_staff.lname +
                                  " " +
                                  min_staff.fname +
                                  " " +
                                  min_staff.mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ min_staff.email }}
                              </div>
                              <div class="widget-subheading">
                                {{ min_staff.phone }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ min_staff.userid }}
                              </div>
                              <br />
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="badge badge-info my-2">
                          {{ min_staff.ministry_staff_category }}
                        </div>
                      </td>
                      <td>
                        <div
                          class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{
                            'badge-success':
                              min_staff.staff_type == 'administrative',
                            'badge-warning': min_staff.staff_type == 'zonal',
                          }"
                        >
                          {{ min_staff.staff_type + " Officer" }}
                        </div>
                        <div
                          class="ml-1 badge badge-pill badge-success"
                          v-if="min_staff.staff_type == 'zonal'"
                        >
                          {{ min_staff.lganame }}
                        </div>
                      </td>
                      <td>
                        <div class="badge badge-pill badge-alternate">
                          {{ min_staff.status }}
                        </div>
                      </td>
                      <td>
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
                              <inertia-link
                                :href="profileLink(min_staff.user_id)"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <i class="dropdown-icon lnr-inbox"></i> View
                                profile
                              </inertia-link>
                            </div>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="userHasRole('ministry_admin')"
                                @click="
                                  $bvModal.show('edit-mins-staff');
                                  setCurrentUser(min_staff);
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Edit Ministry Staff</span>
                              </button>
                            </div>
                            <!-- v-if="
                                  has_permission('core.users.students.login_as')
                                " -->
                            <div>
                              <button
                                v-if="userHasRole('ministry_admin')"
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="doLoginAs(min_staff)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Login in as</span>
                              </button>
                            </div>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="userHasRole('ministry_admin')"
                                @click="resetPassword(min_staff)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Reset Password</span>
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
            <div class="card-footer">
              <pagination
                :links="mins_staff.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-ministy-staff"
      size="lg"
      hide-footer
      title="Create Ministry Staff"
    >
      <CreateMinStaff
        :my_modal="this.$bvModal"
        @min_staff_created="
          getPaginatedMinStaff(filters);
          getAnalytics;
        "
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal
      id="edit-mins-staff"
      size="lg"
      hide-footer
      title="Edit Ministry staff"
    >
      <EditMinStaff
        :my_modal="this.$bvModal"
        :cur_min_st="current_min_staff"
        @updated="getPaginatedMinStaff(filters)"
      />
    </b-modal>
    <b-modal
      id="upload-ministry-staff"
      size="lg"
      hide-footer
      title="Add Multiple Ministry staff"
    >
      <UploadMinStaff
        :my_modal="this.$bvModal"
        :lgas="lgas"
        @multiple-ministry-created="getPaginatedMinStaff(filters)"
      />
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import CreateMinStaff from "./Partials/CreateMinStaff";
import EditMinStaff from "./Partials/EditMinStaff";
import VueElementLoading from "vue-element-loading";
import UploadMinStaff from "./Partials/UploadMultiple";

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
    PageTitle,
    Pagination,
    CreateMinStaff,
    EditMinStaff,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    UploadMinStaff,
  },
  data() {
    return {
      heading: "Minstry Staff Manager",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_min_staff: null,
      mins_staff: { data: {} },
      user_types: {},
      current: {},
      filters: {},
      sts: false,
      lgas: [],
      loading: false,
      min_analytics_staff: {},
    };
  },
  methods: {
    // method to get all sessions
    getPaginatedMinStaff(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("core.users.ministry_staff.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.mins_staff = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrent(data) {
      this.current = data;
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    reset() {
      this.filters.school_id = null;
      this.sts = false;
      this.getPaginatedMinStaff(this.filters);
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedMinStaff(this.filter, k);
    },
    setCurrentUser(user) {
      this.current_min_staff = user;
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
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    getAnalytics(filters = null) {
      axios
        .post(this.route("core.users.ministry_staff.analytics"), {
          filters: filters,
        })
        .then((res) => {
          this.min_analytics_staff = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    resetPassword(rec) {
      this.$swal({
        icon: "info",
        title: "Reset " + rec.lname + "'s Password",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          axios({
            url: route("reset_password"),
            method: "post",
            data: { id: rec.user_id },
          })
            .then((res) => {
              toastr.success("Password Updated Succesfully", "success");
            })
            .catch((err) => {
              // console.log(err);
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  },
  computed: {},
  mounted() {
    this.getPaginatedMinStaff();
    this.fetchMoestLgas();
    this.getAnalytics();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

