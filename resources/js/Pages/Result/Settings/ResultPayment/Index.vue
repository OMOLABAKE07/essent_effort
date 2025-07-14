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
                Manage Result Payment Set Up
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
                      <span>Add New Result Payment</span>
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
                      @change="getAllPaginatedResultPayment(filters)"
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
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th>Admission Name</th>
                        <th>Session</th>
                        <th>Payments</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(adm, index) in admissions.data" :key="adm.id">
                        <td>{{ index + 1 }}</td>
                        <td>{{ adm.payment_schedule.payment_name.name }}</td>
                        <td>
                          {{
                            adm.session_term.session.session_name +
                            "_" +
                            adm.session_term.term.term_name
                          }}
                        </td>
                        <td>
                          <table class="table table-boderless">
                            <tbody>
                              <tr>
                                <td>
                                  {{
                                    adm.payment_schedule.payment_name.name +
                                    "/" +
                                    adm.payment_schedule.payment_revenue
                                      .revenue_name +
                                    "/" +
                                    adm.payment_schedule.payment_gateway.name
                                  }}
                                </td>
                                <td>{{ adm.payment_schedule.amount }}</td>
                              </tr>
                            </tbody>
                          </table>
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
                                    $bvModal.show('update-card2');
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Edit Admission</span>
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
    <b-modal
      id="create-card"
      size="xl"
      hide-footer
      title="Create Result Payment"
    >
      <create
        :my_modal="this.$bvModal"
        @payment-created="getAllPaginatedResultPayment(filters)"
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal
      id="update-card2"
      size="xl"
      hide-footer
      title="Edit Result Payment Set Up"
    >
      <edit
        :my_modal="this.$bvModal"
        @admission-updated="getAllPaginatedResultPayment(filters)"
        :current_admission="current_admission"
      />
    </b-modal>
    <!-- END create Application modal -->

    <!-- <b-modal
      id="applicable-schools"
      size="xl"
      hide-footer
      title="Applicable Schools"
    >
      <ManageApplicableSchool :admission_id="current_admission.id" />
    </b-modal> -->

    <b-modal
      id="manage-payments"
      size="md"
      hide-footer
      title="Manage Admission payments"
    >
      <Payment
        :admission="current_admission"
        @admission-updated="getAllPaginatedResultPayment(filters)"
        :my_modal="this.$bvModal"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import create from "./Partials/Create.vue";
import edit from "./Partials/Edit";
// import ManageApplicableSchool from "./ApplicableSchool/Index";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import Payment from "./Partials/Payments.vue";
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
    // ManageApplicableSchool,
    Payment,
  },
  data() {
    return {
      heading: "Payment Set Up",
      subheading: "Management Result Payment Set Up ",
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

    getAllPaginatedResultPayment(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("result.admin.setup.result_payment_all");

      axios
        .post(uri, { filters: filters })
        .then((res) => {
          console.log(res.data.data);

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
          // this.$swal("Info", "Cannot delete question.", "info");
          this.loading = true;
          let uri = route("admission.toggleResult");
          axios
            .post(uri, data)
            .then((res) => {
              this.$inertia.visit("/admission/setup");
              toastr.success("Result " + swalStat);
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    // method to get the next page of items
    getNextPage(k) {
      this.getAllPaginatedResultPayment(this.filters, k);
    },
    setCurrentSession(adm) {
      console.log(adm, 54242424);

      this.current_admission = adm;
    },
  },

  mounted() {
    this.getAllSessions();
    this.getAllPaginatedResultPayment();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
</style>
