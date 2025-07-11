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
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Manage Normal Placement Application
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
                        <th width="5%">#</th>
                        <th width="30%">Admission Name</th>
                        <th width="20%">Registration Session Term</th>
                        <th width="20%">Resumption Date And Time</th>
                        <th width="10%">Apply Status</th>
                        <th width="10%">Process Status</th>
                        <th>Payments</th>

                        <!-- <th width="20%">Placement per Quota</th> -->
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(adm, index) in admissions.data" :key="adm.id">
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{ adm.session.session_name }}
                          {{ adm.apptype.apptype_name }}
                          ({{ adm.admission_name }})
                        </td>
                        <td>
                          {{
                            adm.eligible_learner_registered_session_term &&
                            adm.eligible_learner_registered_session_term.session
                              .session_name +
                              " " +
                              adm.eligible_learner_registered_session_term.term
                                .term_name
                          }}
                        </td>
                        <td>
                          {{
                            adm.resumption_date_and_time
                              | moment("dddd Do MMMM, YYYY; hh:mma")
                          }}
                        </td>
                        <td>
                          <div
                            class="mb-2 mr-2 badge badge-pill badge-success"
                            :class="{
                              'badge-success': adm.apply_status == 'active',
                              'badge-danger': adm.apply_status == 'inactive',
                            }"
                          >
                            {{ adm.apply_status }}
                          </div>
                        </td>
                        <td>
                          <div
                            class="mb-2 mr-2 badge badge-pill badge-success"
                            :class="{
                              'badge-success': adm.status == 'active',
                              'badge-danger': adm.status == 'inactive',
                            }"
                          >
                            {{ adm.status }}
                          </div>
                        </td>
                        <td>
                          <table
                            class="table table-boderless"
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
                                <td>{{ sch.payment_schedule.amount }}</td>
                              </tr>
                            </tbody>
                          </table>
                          <div class="alert alert-danger" v-else>
                            Payment Not Set
                          </div>
                        </td>
                        <!-- <td>
                          {{ adm.placed_students_count.toLocaleString() }}
                        </td> -->
                        <td>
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
                                  @click="
                                    setCurrentSession(adm);
                                    $bvModal.show('update-card');
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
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
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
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
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Manage Payments</span>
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
    <b-modal id="create-card" size="md" hide-footer title="Create Admission">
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
    <b-modal
      id="applicable-schools"
      size="xl"
      hide-footer
      title="Applicable Schools"
    >
      <ManageApplicableSchool
        :admission="current_admission"
        :admission_id="current_admission.id"
      />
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
import ManageApplicableSchool from "./ApplicableSchool/Index";
import create from "./partials/Create";
import edit from "./partials/Edit";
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
    ManageApplicableSchool,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    Payment,
  },
  data() {
    return {
      heading: "Normal Placement Management Page.",
      subheading:
        "Management of Normal Placement into public Junior Secondary Schools ",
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
            "learners_enrollment.learner_placement.admin.setup.get_all_paginated_admission"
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
