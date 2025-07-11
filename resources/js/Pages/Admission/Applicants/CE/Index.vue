<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-2" v-if="$page.props.auth.user.user_type_id != 4">
          <button @click="$bvModal.show('create-card')" class="widget-link-tag">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">Create Application</div>
            </div>
          </button>
        </div>
        <div
          :class="
            $page.props.auth.user.user_type_id != 4 ? 'col-sm-10' : 'col-sm-12'
          "
        >
          <div class="row">
            <div class="col-6">
              <div
                class="alert alert-info"
                v-if="$page.props.auth.user.user_type_id != 4"
              >
                Learner Identification Number (LIN) is REQUIRED for all
                Applicants from Public and Private Schools in Ogun State to
                COMPLETE the online Screening Test Application. Applicants
                should contact their School Heads for the LIN.
              </div>
            </div>
            <div class="col-6">
              <div class="alert alert-warning">
                <p class="h6">
                  For which account has been debited, click on the Check Status
                  from the Action Menu to auto update your transaction. The
                  status will be automatically updated as APPROVED if the
                  transaction is found successful. Otherwise, check with your
                  Bank
                </p>
              </div>
            </div>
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
                <div class="input-group">
                  <!-- <div class="input-group-prepend">
                    <span class="input-group-text">Filter by Admission </span>
                  </div> -->
                  <!-- <select
                    name=""
                    id=""
                    class="form-control custom-select"
                    v-model="filter.admission_id"
                    @change="fetchParentApplicants(filter.admission_id)"

                  >
                    <option value="">--Select LGA--</option>
                  </select> -->
                  <!-- <option :value="adm.id" v-for="adm in admissions" :key="adm.id">{{ adm.admission_name }}</option> -->
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row" v-if="applicants != ''">
                <div class="col-md-4" v-for="app in applicants" :key="app.id">
                  <div class="card-shadow-primary card-border mb-3 card">
                    <div class="dropdown-menu-header">
                      <div class="dropdown-menu-header-inner bg-dark">
                        <div class="menu-header-content">
                          <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                            <div class="avatar-icon">
                              <img :src="app.image" alt="Avatar 5" />
                            </div>
                          </div>
                          <div>
                            <h5 class="menu-header-title">
                              <span style="font-size: 11px">
                                {{ app.learner_id }}</span
                              ><br />
                              {{ app.lname }} {{ app.fname }} {{ app.mname }}
                            </h5>
                            <h6 class="menu-header-subtitle">
                              {{ app.form_number }}
                            </h6>
                            <h6 class="menu-header-subtitle">
                              {{ app.gender }}
                            </h6>
                          </div>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="app.form_submit_status == 'pending'"
                          >
                            <div class="badge badge-danger">
                              Application Not Completed
                            </div>
                          </div>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="app.form_submit_status == 'completed'"
                          >
                            <div class="badge badge-success mb-2">
                              Application Completed
                            </div>
                          </div>
                          <div
                            class="row"
                            v-if="
                              app.admission &&
                              app.admission.is_result_uploaded == 'yes'
                            "
                          >
                            <div
                              class="col-6"
                              v-if="app.ce_score && app.admitted_school_id > 0"
                            >
                              <div>
                                <div class="badge badge-success mb-2">
                                  Admitted
                                </div>
                              </div>
                            </div>
                            <div class="col-6" v-if="app.ce_score">
                              <div>
                                <b class="text-uppercase">Score:</b>
                                <div class="badge badge-primary mb-2">
                                  {{ app.ce_score }}
                                </div>
                              </div>
                            </div>
                            <div class="col-12" v-if="app.admitted_school">
                              {{ app.school_choice_one.school_name }} ({{
                                app.school_choice_one.school_code
                              }})
                            </div>
                            <div class="col-12" v-else>
                              <div v-if="app.school_choice_one">
                                {{ app.school_choice_one.school_name }} ({{
                                  app.school_choice_one.school_code
                                }})
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="
                        app.form_submit_status == 'pending' &&
                        app.is_paid == 'yes'
                      "
                    >
                      <inertia-link
                        class="btn-shadow btn-wide btn-pill btn btn-warning"
                        :href="'/admission/client/ce/form/' + app.id"
                      >
                        Complete Application
                      </inertia-link>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="
                        app.form_submit_status == 'pending' &&
                        app.is_paid == 'no'
                      "
                    >
                      <button
                        @click="makePayment(app)"
                        class="btn-shadow btn-wide btn-pill btn btn-info"
                        :href="'/admission/form?id=' + app.id"
                      >
                        Make Payment
                      </button>
                    </div>
                    <div class="text-center d-block card-footer">
                      <div class="row">
                        <div class="col-6">
                          <inertia-link
                            class="btn-shadow btn-sm btn-block btn btn-info"
                            :href="'/admission/payment-history/' + app.id"
                          >
                            Pay. History
                          </inertia-link>
                        </div>
                        <div
                          class="col-6"
                          v-if="app.form_submit_status == 'completed'"
                        >
                          <a
                            class="btn-shadow btn-sm btn-block btn btn-dark"
                            :href="
                              '/admission/client/ce/printform?id=' + app.id
                            "
                            target="tabs"
                          >
                            Print Form
                          </a>
                          <inertia-link
                            v-if="
                              app.admission &&
                              app.admission.apply_status == 'active'
                            "
                            class="btn-shadow btn-wide btn-pill btn-block btn btn-info mt-2"
                            :href="'/admission/client/ce/form/' + app.id"
                          >
                            Edit Form
                          </inertia-link>
                        </div>
                      </div>
                    </div>
                    <div
                      class="text-center d-block card-footer"
                      v-if="app.form_submit_status == 'completed'"
                    >
                      <!-- $bvModal.show('change-school') -->
                      <div
                        v-if="
                          app.admission &&
                          app.admission.is_result_uploaded == 'yes'
                        "
                      >
                        <div
                          class="row"
                          v-if="app.ce_score >= app.admission.cut_off"
                        >
                          <div class="col-12" v-if="!app.cutoff">
                            <div class="alert alert-danger text-center">
                              Cut off mark not set !
                            </div>
                          </div>
                          <div class="col-6" v-else>
                            <div
                              v-if="
                                app.ce_score &&
                                app.ce_score < app.cutoff &&
                                !app.admitted_school_id
                              "
                            >
                              <span
                                class="btn-sm btn btn-block btn-warning"
                                @click="
                                  currentInfo(app);
                                  checkIfPaid(app, 'change_school');
                                "
                              >
                                Change School
                              </span>
                            </div>
                            <div v-else>
                              <button
                                v-if="app.is_accepted == 'no'"
                                class="btn-sm btn btn-block btn-success"
                                @click="
                                  currentInfo(app);
                                  checkIfPaid(app, 'accept_offer');
                                "
                              >
                                Accept Offer
                              </button>
                              <button
                                v-else
                                class="btn-sm btn btn-block btn-success"
                                target="tabs"
                                @click="
                                  currentInfo(app);
                                  checkIfPaid(app, 'print_letter');
                                "
                              >
                                Print Letter
                              </button>
                            </div>
                          </div>
                        </div>

                        <div class="alert alert-danger text-center" v-else>
                          You are not Qualified
                        </div>

                        <div
                          class="text-center d-block card-footer"
                          v-if="$page.props.auth.user.user_type_id == 4"
                        >
                          <inertia-link
                            class="btn-shadow btn-wide btn-pill btn btn-warning"
                            :href="'/placements/my-placement'"
                          >
                            View Placement
                          </inertia-link>
                        </div>
                        <div class="mt-3">
                          <span
                            class="btn-sm btn btn-block btn-secondary"
                            @click="
                              currentInfo(app);
                              checkStatus(app);
                            "
                          >
                            Check Status
                          </span>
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
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-card"
      size="lg"
      hide-footer
      title="Create Application for Common Entrance Exam."
    >
      <createAcct
        :my_modal="this.$bvModal"
        :admission="admissions"
        @applicant-created="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <ChangeSchool
        :my_modal="this.$bvModal"
        :data="student_data"
        @schoolChanged="schoolChanged"
      />
    </b-modal>

    <!-- create Application modal -->
    <b-modal id="accept-offer" size="md" hide-footer title="Accept Offer.">
      <AcceptOffer
        :data="student_data"
        @offer_accepted="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import toastr from "toastr";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import ChangeSchool from "./partials/ChangeSchool";
import AcceptOffer from "./partials/AcceptOffer";
import VueElementLoading from "vue-element-loading";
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
    AcceptOffer,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data: () => ({
    heading: "Screening Test Application",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: false,
    admission_id: "",
    current_applicant_id: "",
    current_id: "",
    applicants: [],
    admissions: {},
    admission: {},
    student_data: {},
    filter: {},
  }),
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getActiveCeAdmission();
  },
  methods: {
    fetchParentApplicants(id = null) {
      this.loading = true;

      axios
        .get(route("admission.client.ce.get_applicant", { admission_id: id }))
        .then((res) => {
          this.applicants = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getActiveCeAdmission() {
      axios
        .get(route("admission.getOpenedAdmissions", { id: 1 }))
        .then((res) => {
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

    makePayment(data) {
      this.$inertia
        .post("/payment", data)
        .then((res) => {
          this.applicants = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    checkIfPaid(current, stat) {
      this.loading = true;
      axios
        .post(route("admission.check_if_paid"), current)
        .then((res) => {
          if (stat == "print_letter") {
            window.open(
              "/admission/client/ce/ce_admission_letter/" + current.form_number,
              "_blank"
            );
          }
          if (stat == "accept_offer") {
            this.$bvModal.show("accept-offer");
          }
          if (stat == "change_school") {
            this.$bvModal.show("change-school");
          }
        })
        .catch((err) => {
          toastr.info(err.response.data.message);
          this.$swal({
            icon: "info",
            title: "This action requires a service charge of ₦500",
            text: "Are you sure you want to perform this operation?",
            showCancelButton: true,
            confirmButtonText: "Continue!",
            cancelButtonText: "Cancel",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
          }).then((result) => {
            if (result.value) {
              this.payWithAutocredit(err.response.data.data);
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },

    checkStatus(current) {
      this.loading = true;
      axios
        .post(route("admission.check_status"), current)
        .then((res) => {
          toastr.success(res.data.message);
          this.fetchParentApplicants(this.admissions.id);
        })
        .catch((err) => {
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    payWithAutocredit($data) {
      let request_id = $data.request_id;

      let handler = PayDirect.invoice({
        public_key: $data.public_key,
        order_id: request_id,
        revhead_id: $data.school_rev_code,
        revenue_head_code: $data.school_rev_code,
        customer: {
          first_name: '"' + $data.customer_fname + '"',
          last_name: '"' + $data.customer_lname + '"',
          email: $data.customer_email,
          phone: '"' + $data.customer_phone + '"',
        },
        due_date: "12/30/2016",
        fee_bearer: "merchant",
        items: [
          {
            item: "Screening Test Payment",
            unit_cost: $data.amount,
            revenue_head_code: $data.school_rev_code,
          },
        ],
        split_details: [
          {
            // reserve rev code
            subAccountCode: $data.reserve_rev_code,
            feePercentage: 10,
            sub_account_code: $data.reserve_rev_code,
            fee_percentage: 10,
          },
          {
            // ministry rev code
            sub_account_code: $data.ministry_rev_code,
            fee_percentage: 20,
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post("/payment/pay/callback-autocredit", { request_id: data })
            .then((res) => {
              $this.fetchParentApplicants();
            })
            .catch((err) => {})
            .finally(() => {
              $this.loading = false;
            });
        },
        onClose: function () {
          // console.log("Window Closed.");
        },
      });
      handler.openIframe();
    },

    currentInfo(info) {
      this.student_data = info;
    },

    getCurrentData(applicant_id, id) {
      this.current_applicant_id = applicant_id;
      this.current_id = id;
    },

    schoolChanged() {
      this.fetchParentApplicants(this.admissions.id);
    },
  },
};
</script>

<style>
</style>
