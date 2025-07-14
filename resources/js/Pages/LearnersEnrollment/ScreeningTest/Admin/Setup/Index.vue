<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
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
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Manage Screening Test Application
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
                      @click="$bvModal.show('create-card')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New Admission</span>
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
                      <span class="input-group-text">Filter By Session</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session_id"
                      @change="getAllPaginatedAdmission(filters)"
                    >
                      <option value="">--select session--</option>
                      <option v-for="s in sessions" :value="s.id" :key="s.id">
                        {{ s.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-sm table-bordered table-hover">
                    <thead>
                      <tr>
                        <th width="3%">#</th>
                        <th width="15%">Admission Name</th>
                        <th>Exam Date & Time</th>
                        <th>Resumption Date & Time</th>
                        <th>Flag & Counter</th>
                        <th>Admission Payments</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(adm, index) in admissions.data" :key="adm.id">
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{ adm.session.session_name }}
                          {{ adm.apptype.apptype_name }}
                        </td>
                        <td>
                          {{
                            adm.exam_date_and_time
                              | moment("dddd Do MMMM, YYYY; hh:mma")
                          }}
                        </td>
                        <td>
                          {{
                            adm.resumption_date_and_time
                              | moment("dddd Do MMMM, YYYY; hh:mma")
                          }}
                        </td>

                        <td>
                          <table
                            class="table table-sm table-bordered table-hover"
                          >
                            <tbody>
                              <tr>
                                <th>Apply Status</th>
                                <td>
                                  <div
                                    class="
                                      mb-2
                                      mr-2
                                      badge badge-pill badge-success
                                    "
                                    :class="{
                                      'badge-success':
                                        adm.apply_status == 'active',
                                      'badge-danger':
                                        adm.apply_status == 'inactive',
                                    }"
                                  >
                                    {{ adm.apply_status }}
                                  </div>
                                </td>
                              </tr>
                              <tr>
                                <th>Process Status</th>
                                <td>
                                  <div
                                    class="
                                      mb-2
                                      mr-2
                                      badge badge-pill badge-success
                                    "
                                    :class="{
                                      'badge-success': adm.status == 'active',
                                      'badge-danger': adm.status == 'inactive',
                                    }"
                                  >
                                    {{ adm.status }}
                                  </div>
                                </td>
                              </tr>
                              <tr>
                                <th>Result Uploaded</th>
                                <td>
                                  <div
                                    class="
                                      mb-2
                                      mr-2
                                      badge badge-pill badge-success
                                    "
                                    :class="{
                                      'badge-success':
                                        adm.is_result_uploaded == 'yes',
                                      'badge-danger':
                                        adm.is_result_uploaded == 'no',
                                    }"
                                  >
                                    {{ adm.is_result_uploaded }}
                                  </div>
                                </td>
                              </tr>
                              <!-- <tr>
                                <th>Min Pass Mark</th>
                                <td>{{ adm.cut_off }}</td>
                              </tr> -->
                              <tr>
                                <th>No. of Applicabe School</th>
                                <td>{{ adm.admission_school_cutoff_count }}</td>
                              </tr>
                            </tbody>
                          </table>
                        </td>
                        <td>
                          <table
                            class="table table-sm table-bordered table-hover"
                            v-if="
                              adm.admission_payments &&
                              adm.admission_payments.length
                            "
                          >
                            <tbody>
                              <tr
                                v-for="(sch, i) in adm.admission_payments"
                                :key="i"
                              >
                                <td>
                                  {{
                                    sch.payment_schedule.payment_name.name +
                                    "/" +
                                    sch.payment_schedule.payment_revenue
                                      .revenue_name +
                                    "/" +
                                    sch.payment_schedule.payment_gateway.name
                                  }}
                                </td>
                                <td>₦ {{ sch.payment_schedule.amount }}</td>
                              </tr>
                            </tbody>
                          </table>
                          <div v-else class="alert alert-danger">
                            No Application payables define yet
                          </div>
                        </td>
                        <td>
                          <div
                            class="
                              btn-actions-pane-right
                              text-capitalize
                              actions-icon-btn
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
                                  @click="
                                    setCurrentSession(adm);
                                    $bvModal.show('update-card');
                                  "
                                >
                                  <i
                                    class="
                                      pe-7s-note
                                      icon-gradient
                                      bg-happy-itmeo
                                      mr-2
                                    "
                                  ></i>
                                  <span>Edit Admission</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    setCurrentSession(adm);
                                    $bvModal.show('applicable-schools');
                                  "
                                >
                                  <i
                                    class="
                                      pe-7s-note
                                      icon-gradient
                                      bg-happy-itmeo
                                      mr-2
                                    "
                                  ></i>
                                  <span>Manage Schools</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    setCurrentSession(adm);
                                    $bvModal.show('manage-payments');
                                  "
                                >
                                  <i
                                    class="
                                      pe-7s-note
                                      icon-gradient
                                      bg-happy-itmeo
                                      mr-2
                                    "
                                  ></i>
                                  <span>Manage Payables</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="adm.is_result_uploaded == 'no'"
                                  @click="activateResult(adm, 'yes')"
                                >
                                  <i
                                    class="
                                      pe-7s-close-circle
                                      icon-gradient
                                      bg-strong-bliss
                                      mr-2
                                    "
                                  ></i>
                                  <span>Enable Result</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="adm.is_result_uploaded == 'yes'"
                                  @click="activateResult(adm, 'no')"
                                >
                                  <i
                                    class="
                                      pe-7s-close-circle
                                      icon-gradient
                                      bg-strong-bliss
                                      mr-2
                                    "
                                  ></i>
                                  <span>Disable Result</span>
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
            </div>
            <div class="card-footer">
              <pagination
                :links="admissions.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-card" size="xl" hide-footer title="Create Admission">
      <create
        :my_modal="this.$bvModal"
        @admission-created="getAllPaginatedAdmission(filters)"
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="update-card" size="md" hide-footer title="Edit Admission">
      <edit
        :my_modal="this.$bvModal"
        @admission-updated="getAllPaginatedAdmission(filters)"
        :current_admission="current_admission"
      />
    </b-modal>
    <!-- END create Application modal -->

    <b-modal
      id="applicable-schools"
      size="xl"
      hide-footer
      title="Applicable Flagship Schools"
    >
      <ManageApplicableSchool :admission="current_admission" />
    </b-modal>
    <b-modal
      id="manage-payments"
      size="md"
      hide-footer
      title="Manage Admission payments"
    >
      <Payment
        :admission="current_admission"
        @admission-updated="getAllPaginatedAdmission(filters)"
        :my_modal="this.$bvModal"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import create from "./partials/Create";
import edit from "./partials/Edit";
import ManageApplicableSchool from "./ApplicableSchool/Index";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import Payment from "./partials/Payments.vue";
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
import toastr from "toastr";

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
    create,
    edit,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    ManageApplicableSchool,
    Payment,
  },
  data() {
    return {
      heading: "Screening Test Manage page",
      subheading: "Management of Screening Application into Flagship Schools ",
      loading: false,
      icon: "pe-7s-plane icon-gradient bg-tempting-azure",
      filters: {},
      current_admission: {},
      sessions: {},
      admissions: {},
    };
  },
  methods: {
    // method to get all sessions
    getAllSessions() {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      axios
        .get(route("core.structure.calendar.session.index"))
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getAllPaginatedAdmission(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route(
            "learners_enrollment.screening_test.admin.setup.get_all_paginated_admission"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    activateResult(session, is_result_uploaded) {
      var data = {
        admission: session,
        is_result_uploaded,
      };
      var swalStat = is_result_uploaded == "yes" ? "Activate" : "Deactivate";
      this.$swal({
        icon: "info",
        title:
          "Do you want to " +
          swalStat +
          " Result For " +
          session.admission_name +
          "?",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let uri = route(
            "learners_enrollment.screening_test.admin.setup.toggle_result_enablement"
          );
          axios
            .post(uri, data)
            .then((res) => {
              toastr.success("Result " + swalStat);
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
              this.getAllPaginatedAdmission(this.filters);
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    // method to get the next page of items
    getNextPage(k) {
      this.getAllPaginatedAdmission(this.filters, k);
    },
    setCurrentSession(adm) {
      this.current_admission = adm;
    },
  },

  mounted() {
    this.getAllSessions();
    this.getAllPaginatedAdmission();
  },
  created() {
    eventBus.$on("school-added-to-admission", () => {
      this.getAllPaginatedAdmission(this.filters);
    });
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
</style>
