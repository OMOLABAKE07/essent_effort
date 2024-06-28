<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="row">
      <div class="col-md-4"></div>
      <div class="col-md-3">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Total</span>
                <span class="widget-numbers text-dark">{{
                  guardians_analytics.total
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
                    >{{ guardians_analytics.male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ guardians_analytics.female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4"></div>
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
                Parent Manager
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
                      @click="$bvModal.show('create-parents')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add Parent</span>
                    </button>
                    <!-- <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-guardian')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Upload Multiple Parents</span>
                    </button> -->
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter by gender</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.sex"
                      @change="getPaginatedGuardians(filters)"
                    >
                      <option value="">--select--</option>

                      <option value="male">Male</option>
                      <option value="female">Female</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter by Name</span>
                    </div>
                    <input
                      type="text"
                      name=""
                      id=""
                      class="form-control"
                      v-model="filters.search"
                      @input="getPaginatedGuardians(filters)"
                    />
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="getPaginatedGuardians(filters)"
                    >
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- <div class="col-md-6" v-if="sts">
                  <div class="alert alert-info shadow-sm d-flex justify-content-between">
                    Currently filtering by <b> {{ sch_n}}</b>
                    <span style="cursor:pointer" @click="reset">X</span>
                  </div>
                </div> -->
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="guardians.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <!-- <th width="6%">User ID</th> -->
                        <th width="30%">Basic Info</th>
                        <th width="10%">Occupation</th>
                        <th width="10%">Relationship</th>
                        <th width="30%">Address</th>
                        <th width="10%">Total ward</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(gd, index) in guardians.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="
                                    gd.image
                                      ? gd.image
                                      : 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
                                  "
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ gd.title ? gd.title + " " : ""
                                  }}{{
                                    gd.lname + " " + gd.fname + " " + gd.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ gd.email }}
                                </div>
                                <div class="widget-subheading">
                                  {{ gd.phone }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ gd.lganame }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          {{ gd.occupation }}
                        </td>
                        <td>
                          {{ gd.relationship }}
                        </td>
                        <td>
                          {{ gd.address }}
                        </td>
                        <td>
                          <span class="badge badge-info">{{
                            gd.total_count
                          }}</span>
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
                                  :href="profileLink(gd.user_id)"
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
                                  @click="
                                    $bvModal.show('attach-student');
                                    getCurrent(gd);
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Manage student</span>
                                </button>
                              </div>
                              <!-- <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('manage-student')
                                    getCurrent(gd)
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Manage attached student</span>
                                </button>
                              </div> -->
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('edit-guardian');
                                    getCurrent(gd);
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Edit Parent</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="doLoginAs(gd)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Login in as</span>
                                </button>
                              </div>
                              <div></div>
                              <div></div>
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
            </div>
            <div class="card-footer">
              <pagination
                :links="guardians.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-parents" size="lg" hide-footer title="Create Parent">
      <CreateParent
        :my_modal="this.$bvModal"
        @parent_created="getPaginatedGuardians"
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-guardian" size="lg" hide-footer title="Edit Guardian">
      <EditGuardian
        :my_modal="this.$bvModal"
        :data="guardian_data"
        @updated="getPaginatedGuardians"
      />
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="upload-guardian"
      size="md"
      hide-footer
      title="Add Multiple Guardians"
    >
      <UploadGuardian
        :my_modal="this.$bvModal"
        @uploaded="getPaginatedGuardians"
      />
    </b-modal>

    <b-modal id="attach-student" size="lg" hide-footer title="Attach Student">
      <AddStudent
        :my_modal="this.$bvModal"
        :school_type="school_type"
        :lgas="lgas"
        :guardian="guardian_data"
        @uploaded="getPaginatedGuardians"
      />
    </b-modal>

    <b-modal
      id="manage-student"
      size="lg"
      hide-footer
      :title="
        'Manage attached student for this parent (' + guardian_data.lname + ')'
      "
    >
      <MangeStudent
        :my_modal="this.$bvModal"
        :school_type="school_type"
        :lgas="lgas"
        :guardian="guardian_data"
        @updated="getPaginatedGuardians"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import CreateParent from "./Partials/CreateParent";
import EditGuardian from "./Partials/EditGuardian";
import UploadGuardian from "./Partials/UploadGuardian";
import AddStudent from "./Partials/AddStudent";
import MangeStudent from "./Partials/MangeStudent";
import VueElementLoading from "vue-element-loading";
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
    "font-awesome-icon": FontAwesomeIcon,
    CreateParent,
    EditGuardian,
    VueElementLoading,
    UploadGuardian,
    AddStudent,
    MangeStudent,
  },
  data() {
    return {
      heading: "Parent Manager",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      guardians: { data: [] },
      user_types: {},
      filters: {},
      guardian_data: {},
      loading: false,
      sts: false,
      sch_n: "",
      counts: {},
      guardians_analytics: {},
      lgas: [],
      school_type: [],
      currentPg: false,
    };
  },
  methods: {
    // method to get all teachers
    getPaginatedGuardians(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.users.parents.paginated");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.guardians = res.data.data;
          this.getAnalytics();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrent(data) {
      this.guardian_data = data;
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data;
        })
        .catch((err) => {})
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
            data: { id: rec.user_id },
            onFinish: (page) => {
              // location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getAnalytics(filters = null) {
      axios
        .post(this.route("core.users.parents.analytics"), { filters: filters })
        .then((res) => {
          this.guardians_analytics = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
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
    getNextPage(k) {
      this.getPaginatedGuardians(this.filters, k);
      this.currentPg = k;
    },
  },
  computed: {},
  mounted() {
    this.getUserType();
    this.getPaginatedGuardians(this.filters);
    this.getSchoolType();
    this.fetchMoestLgas();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
