<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-2" v-if="admission_status">
          <button @click="$bvModal.show('apply')" class="widget-link-tag">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">Create Account</div>
            </div>
          </button>
          <button
            @click="
              $bvModal.show('transaction_history');
              filter_id = null;
              applicant_props = null;
            "
            class="widget-link-tag"
          >
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-cash text-primary'"></i>
              </div>
              <div class="widget-numbers">Transaction History</div>
            </div>
          </button>
          <!-- <button @click="$bvModal.show('create-card')" class="widget-link-tag">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">Create Application</div>
            </div>
          </button> -->
        </div>
        <div class="col-sm-10">
          <div class="row">
            <div class="col-md-12 mb-2">
              <div class="alert alert-info">
                This Admission is for learners within and outside state
                seeking Admission into J.S.S 1 flagship schools fulfilling the
                following conditions: A. Already a learner within state with
                LIN but missed Placement B. Missed Schooling at the last
                Academic Session and is willing to return to School
              </div>
              <div class="mb-0 alert alert-danger" v-if="!admission_status">
                <p class="mb-0">Admision is not open.</p>
                <p class="mb-0">
                  You wont be able to complete application, create and view
                  transaction.
                </p>
              </div>
            </div>
            <!-- <div class="col-md-6 mb-2">
              <div class=" alert alert-warning">
                <h5><strong>NOTE</strong> This is a paid service</h5>
                <p>You are required to pay a sum <strong>₦500</strong> for each of your applicant.</p>
                <p>After initiating payment, if successful, a slot would be generated for you to process your applicant form.  </p>

                <p>Click make payment to begin process 👈</p>
              </div>
            </div> -->
          </div>

          <div class="mb-3 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Applicants
              </div>
              <div class="btn-actions-pane-right">
                <div class="row">
                  <div class="col-md-12">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Payment slot </span>
                      </div>
                      <select
                        name=""
                        id=""
                        class="form-control custom-select"
                        v-model="filter.slot"
                        @change="fetchParentApplicants(admissions.id)"
                      >
                        <option value="">--Select--</option>
                        <option value="used">USED</option>
                        <option value="not_used">NOTUSED</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row" v-if="applicants != ''">
                <div class="col-md-4" v-for="app in applicants" :key="app.id">
                  <div
                    class="card-shadow-primary card-border mb-3 card"
                    v-if="app.status == 'approved' && app.applicants"
                  >
                    <p
                      v-if="$page.props.auth.user.user_type_id != 6"
                      class="text-center pt-2"
                    >
                      {{ determineAgent(app) }}
                    </p>
                    <div class="dropdown-menu-header">
                      <div class="dropdown-menu-header-inner bg-dark">
                        <div class="menu-header-content">
                          <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                            <div class="avatar-icon" v-if="app.applicants">
                              <img :src="app.applicants.image" alt="Avatar 5" />
                            </div>
                          </div>
                          <div>
                            <h5 class="menu-header-title">
                              <span
                                v-if="app.applicants"
                                style="font-size: 11px"
                              >
                                {{ app.applicants.learner_id }}</span
                              ><br />
                              {{ app.applicants.lname }}
                              {{ app.applicants.fname }}
                              {{ app.applicants.mname }}
                            </h5>
                            <h6
                              v-if="app.applicants"
                              class="menu-header-subtitle"
                            >
                              {{ app.applicants.form_number }}
                            </h6>
                            <h6
                              v-if="app.applicants"
                              class="menu-header-subtitle"
                            >
                              {{ app.applicants.gender }}
                            </h6>
                          </div>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="
                              app.applicants &&
                              app.applicants.form_submit_status == 'pending'
                            "
                          >
                            <div class="badge badge-danger">
                              Application Not Completed
                            </div>
                          </div>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="
                              app.applicants &&
                              app.applicants.form_submit_status == 'completed'
                            "
                          >
                            <div class="badge badge-success mb-2">
                              Application Completed
                            </div>
                            <p
                              v-if="
                                app.applicants &&
                                app.applicants.form_submit_status ==
                                  'completed' &&
                                app.applicants &&
                                app.applicants.is_completed == 'yes'
                              "
                            >
                              Approval status
                              <span
                                class="badge"
                                v-if="app.applicants"
                                :class="{
                                  'badge-warning':
                                    app.applicants.transfer_placement.status ==
                                    'pending',
                                  'badge-success':
                                    app.applicants.transfer_placement.status ==
                                    'approved',
                                  'badge-danger':
                                    app.applicants.transfer_placement.status ==
                                    'declined',
                                }"
                              >
                                {{
                                  app.applicants.transfer_placement &&
                                  app.applicants.transfer_placement.status
                                }}
                              </span>
                            </p>
                          </div>
                          <div class="row">
                            <div class="col-6">
                              <div
                                v-if="
                                  app.applicants &&
                                  app.applicants.ce_score &&
                                  app.applicants &&
                                  app.applicants.admitted_school_id > 0
                                "
                              >
                                <div class="badge badge-success mb-2">
                                  Admitted
                                </div>
                              </div>
                            </div>
                            <div class="col-6">
                              <div
                                v-if="app.applicants && app.applicants.ce_score"
                              >
                                <b class="text-uppercase">Score:</b>
                                <div class="badge badge-primary mb-2">
                                  {{ app.applicants.ce_score }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="
                        app.applicants &&
                        app.applicants.form_submit_status == 'pending' &&
                        app.applicants &&
                        app.applicants.is_paid == 'yes' &&
                        admission_status
                      "
                    >
                      <inertia-link
                        class="btn-shadow btn-wide btn-pill btn btn-warning"
                        :href="
                          '/admission/transfer_placement/special_placement/form/' +
                          app.applicants.id
                        "
                      >
                        Complete Application
                      </inertia-link>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="
                        app.applicants &&
                        app.applicants.form_submit_status == 'pending' &&
                        app.applicants.is_paid == 'no' &&
                        admission_status
                      "
                    >
                      <button
                        @click="makePayment2(app.applicants)"
                        class="btn-shadow btn-wide btn-pill btn btn-info"
                      >
                        Make Payment
                      </button>
                    </div>
                    <div class="text-center d-block card-footer">
                      <div class="row">
                        <div
                          class="col-6"
                          v-if="app.applicants && admission_status"
                        >
                          <button
                            class="btn-shadow btn-sm btn-block btn btn-info"
                            @click="
                              $bvModal.show('transaction_history');
                              passData(app.applicants);
                            "
                          >
                            Pay. History
                          </button>
                        </div>
                        <div
                          class="col-6"
                          v-if="
                            app.applicants &&
                            app.applicants.form_submit_status == 'completed'
                          "
                        >
                          <a
                            class="btn-shadow btn-sm btn-block btn btn-dark"
                            :href="
                              '/admission/transfer_placement/special_placement/printform?id=' +
                              app.applicants.id
                            "
                            target="tabs"
                          >
                            Print Form
                          </a>
                          <inertia-link
                            v-if="
                              admission_status &&
                              app.applicants.form_submit_status ==
                                'completed' &&
                              app.applicants.transfer_placement.status ==
                                'pending'
                            "
                            class="btn-shadow btn-wide btn-pisll btn-block btn btn-info mt-2"
                            :href="
                              '/admission/transfer_placement/special_placement/form/' +
                              app.applicants.id
                            "
                          >
                            Edit Form
                          </inertia-link>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mt-2" v-else>
                    <div
                      class="card"
                      :class="{
                        'bg-success': app.status == 'approved',
                        'bg-dark': app.status != 'approved',
                      }"
                    >
                      <!-- <p class="mb-0 pr-1 text-right">
                      <span @click="removeSlot(app)" style="float:right !important" v-if="app.status!='approved'"  aria-label="Close" class="close text-white">×</span>

                    </p> -->

                      <div class="card-body py-5 text-center">
                        <button
                          v-if="app.status == 'approved' && admission_status"
                          @click="
                            $bvModal.show('create-card');
                            cur_id = app.id;
                          "
                          class="btn-lg btn-block text-center text-white"
                        >
                          Click to Apply
                        </button>
                        <h5 v-if="!admission_status">Admission not open</h5>

                        <h5
                          v-if="app.status != 'approved'"
                          class="text-center text-white"
                        >
                          Please complete payment to continue
                        </h5>
                      </div>
                      <div class="bg-white p-3">
                        <div class="row">
                          <div class="col-6" v-if="admission_status">
                            <button
                              class="btn-shadow btn-sm btn-block btn btn-info"
                              @click="
                                $bvModal.show('transaction_history');
                                filter_id = app.id;
                                applicant_props = null;
                              "
                            >
                              Pay. History
                            </button>
                          </div>
                          <div
                            class="col-6"
                            v-if="
                              app.applicants &&
                              app.applicants.form_submit_status == 'completed'
                            "
                          >
                            <a
                              class="btn-shadow btn-sm btn-block btn btn-dark"
                              :href="
                                '/admission/transfer_placement/special_placement/printform?id=' +
                                app.applicants.id
                              "
                              target="tabs"
                            >
                              Print Form
                            </a>
                            <!-- <inertia-link
                          v-if="app.admission && app.admission.apply_status == 'active'"
                            class="btn-shadow btn-wide btn-pill btn-block btn btn-info mt-2"
                            :href="'/admission/school_transfer/form/' + app.id"
                          >
                            Edit Form
                            
                          </inertia-link> -->
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row" v-else>
                <div class="col-12 alert alert-info text-center">
                  <h5>You have no Application created yet</h5>
                </div>
              </div>
            </div>
            <!-- <div class="col-12 alert alert-info text-center">
              <h5>Admission is not open</h5>
            </div> -->
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-card"
      size="lg"
      hide-footer
      title="Create Application for Special Placement."
    >
      <createAcct
        :paymentSlotId="cur_id"
        :my_modal="this.$bvModal"
        :admission="admissions"
        @applicant-created="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal
      id="apply"
      size="md"
      hide-footer
      title="Apply for Special Placement ."
    >
      <form @submit.prevent="makePayment">
        <div class="card">
          <div class="card-body">
            <div class="col-md-12 mb-2">
              <div class="alert alert-warning">
                <h5><strong>NOTE</strong> This is a paid service</h5>
                <p>
                  You are required to pay a sum
                  <strong
                    >₦{{
                      admissions.admission_payments[0] &&
                      admissions.admission_payments[0].payment_schedule.amount
                    }}</strong
                  >
                  per applicant.
                </p>
                <p>
                  After initiating payment, if successful, a slot would be
                  generated for you to process your form.
                </p>

                <p>Click make payment to begin process</p>
              </div>
            </div>
            <button type="submit" class="btn btn-block btn-primary">
              Proceed to Payment
            </button>
            <div class="d-block text-right card-footer col-md-12">
              <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMe2"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      </form>
    </b-modal>
    <b-modal
      id="transaction_history"
      size="lg"
      hide-footer
      title="Your transaction histories for Special Placement."
    >
      <TransactionHistory
        :admission_id="this.admissions.id"
        :filter_id="filter_id"
        :applicant_props="applicant_props"
        :my_modal="$bvModal"
        @created="getActiveSchoolTransferAdmission"
      />
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import TransactionHistory from "../TransactionHistory";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import ChangeSchool from "./partials/ChangeSchool";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faEdit,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faEdit);
export default {
  components: {
    PageTitle,
    createAcct,
    ChangeSchool,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    TransactionHistory,
  },
  props: ["require_primary_six"],
  data: () => ({
    heading: "Special Placement Application",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: false,
    admission_id: "",
    current_applicant_id: "",
    current_id: "",
    applicants: [],
    admissions: {},
    admission: {},
    filter: {},
    cur_id: "",
    filter_id: null,
    admission_status: false,
    applicant_props: null,
  }),
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getActiveSchoolTransferAdmission();

    eventBus.$on('PaymentSuccessful', () => {
      toastr["success"]("Payment Successful", "Success");
      this.closeMe2();
    })

    eventBus.$on('PaymentFailed', () => {
      this.$swal("Error", "Payment not Successful", "error");
    })
  },
  methods: {
    closeMe2() {
      this.$bvModal.hide("apply");
    },
    fetchParentApplicants(id = null) {
      this.loading = true;
      try {
        axios
          .post(
            route(
              "admission.transfer_placement.special_placement.get_applicant",
              { admission_id: id }
            ),
            { filters: this.filter }
          )
          .then((res) => {
            this.applicants = res.data;
          })
          .catch((err) => {
            // this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => {
            this.loading = false;
          });
      } catch (error) {
        // console.log(error);
      }
    },

    getActiveSchoolTransferAdmission() {
      axios
        .get(route("admission.getOpenedAdmissions", { id: 3 }))
        .then((res) => {
          if (res.data && res.data.apply_status != "active") {
            this.admission_status = false;
          } else {
            this.admission_status = true;
          }

          this.admissions = res.data;
          this.fetchParentApplicants(this.admissions.id);
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    makePayment() {
      axios
        .post(
          route("admission.transfer_placement.transactions.create_transaction"),
          { admission_id: this.admissions.id }
        )
        .then((res) => {
          // this.payWithAutocredit(res.data, this);
          this.makeSkoolPayPayment(res.data)
        })
        .catch((err) => {
          // this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    determineAgent(app) {
      if (this.$page.props.auth.user.id == app.agent_user_id)
        return "Applied by You";
      return (
        app.user &&
        "Applied by agent (" + app.user.fname + " " + app.user.lname + ")"
      );
    },
    payWithAutocredit($data, $this) {
      let request_id = $data.request_id;

      let handler = PayDirect.invoice({
        public_key: $data.public_key,
        order_id: request_id,
        customer: {
          first_name: $data.customer_fname,
          last_name: $data.customer_lname,
          email: $data.customer_email,
          phone: "" + $data.customer_phone + "",
        },
        due_date: "12/30/2016",
        fee_bearer: "merchant",

        items: [
          {
            item: "School Transfer Payment",
            unit_cost: $data.amount,
            revenue_head_code: "REV_352005182212",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post(
              "/admission/transfer_placement/transactions/callback-autocredit",
              { request_id: request_id }
            )
            .then((res) => {
              $this.closeMe2();
              // this.$emit('applicant-created')
              toastr["success"]("Payment  Successful", "Success");
              $this.fetchParentApplicants($this.admissions.id);
            })
            .catch((err) => {})
            .finally(() => {
              $this.loading = false;
            });
        },
        onClose: function () {
          location.reload();
        },
      });
      handler.openIframe();
    },

    makePayment2(d) {
      d.amount = d.admission.amount;
      this.$inertia
        .post(
          "/admission/transfer_placement/transactions/make_payment_transfer",
          d
        )
        .then((res) => {
          //  this.payWithAutocredit(res.data)
        })
        .catch((err) => {
          // this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getCurrentData(applicant_id, id) {
      this.current_applicant_id = applicant_id;
      this.current_id = id;
    },

    schoolChanged() {
      this.$inertia.visit("/ce");
    },
    passData(d) {
      this.filter_id = d.id;
      this.applicant_props = d;
    },
  },
};
</script>

<style>
</style>
