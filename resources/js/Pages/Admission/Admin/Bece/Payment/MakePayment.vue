<template>
  <div class="row">
    <div class="col-md-5">
      <div class="main-card card mb-3">
        <div class="card-body">
          <div class="alert alert-info">
            <h5>
              <b
                >Note: This service requires payment for the platform and
                technology</b
              >
            </h5>
            <p style="margin-bottom: 0 !important">
              You are to pay <b class="text-danger">₦{{ price }}</b> per
              Applicant
            </p>
          </div>
          <div class="row mt-4">
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <div class="media">
                    <div class="media-aside mr-2 align-self-start">
                      <span
                        class="b-avatar badge-light-info rounded-circle"
                        style="width: 48px; height: 48px"
                      >
                        <span class="b-avatar-custom">
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24px"
                            height="24px"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="feather feather-user"
                          >
                            <circle cx="9" cy="7" r="4"></circle>
                            <path
                              d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
                            ></path>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            <!-- <circle cx="12" cy="7" r="4"></circle> -->
                          </svg> </span
                        ><!---->
                      </span>
                    </div>
                    <div class="media-body my-auto">
                      <h4 class="font-weight-bolder mb-0">
                        {{ applicants.length }}
                      </h4>
                      <p class="card-text font-small-3 mb-0">Applicants</p>
                    </div>
                  </div>
                </div>
              </div>

              <button
                type="button"
                class="btn btn-success mt-4 btn-block"
                href="/admission/admin/bece/broadsheet"
                @click="makePayment"
              >
                <i class="pe-7s-cash mr-2"></i> PAY NOW
              </button>
            </div>
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <div class="media">
                    <div class="media-aside mr-2 align-self-start">
                      <span
                        class="b-avatar badge-light-primary rounded-circle"
                        style="width: 48px; height: 48px"
                      >
                        <span class="b-avatar-custom">
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24px"
                            height="24px"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="feather feather-credit-card"
                          >
                            <rect
                              x="1"
                              y="4"
                              width="22"
                              height="16"
                              rx="2"
                              ry="2"
                            ></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                          </svg> </span
                        ><!---->
                      </span>
                    </div>
                    <div class="media-body my-auto">
                      <h4 class="font-weight-bolder mb-0">
                        ₦{{
                          Math.floor(price * applicants.length).toLocaleString()
                        }}
                      </h4>
                      <p class="card-text font-small-3 mb-0">Amount</p>
                    </div>
                  </div>
                </div>
              </div>
              <button
                type="button"
                class="btn btn-info mt-4 btn-block"
                href="/admission/admin/bece/broadsheet"
                @click="$bvModal.show('payment-history')"
              >
                <i class="pe-7s-clock mr-2"></i> Transaction History
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="main-card mb-4 card">
        <div class="card-header">
          <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i
          >BECE Result Payment &nbsp;
          <div
            class="btn-actions-pane-right text-capitalize actions-icon-btn"
            v-if="applicants.length"
          >
            <!-- v-if="!trans.length" -->
            <inertia-link
              type="button"
              class="btn btn-alternate px-3"
              href="/admission/admin/bece/broadsheet"
            >
              <i class="pe-7s-check mr-2"></i> Back
            </inertia-link>
            <!-- <button v-if="userHasPermission('ogsera.bece.result.fetch') && applicants.length" type="button" class="btn btn-dark btn-sm ml-2" @click="$bvModal.show('payment-history');">
                    <i class="pe-7s-map"></i> View Transaction
                  </button> -->
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <div class="scroll-area-lg" v-if="applicants.length">
              <div class="row">
                <div class="col-md-12 table-responsive-sm">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="50%">Applicant Info</th>
                        <th width="30%">Learner ID</th>
                        <th>Gender</th>
                        <!-- <th width="5%">Action</th> -->
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        class="py-4"
                        v-for="(applicant, i) in applicants"
                        :key="applicant.id"
                      >
                        <td>{{ i + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  data-v-d1e39166=""
                                  src="https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
                                  alt="Student Image"
                                  class="img-fluid rounded-circle"
                                  width="42"
                                  height="50"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ applicant.lname }} {{ applicant.fname }}
                                  {{ applicant.mname }}
                                </div>
                                <div
                                  class="widget-subheading mt-1"
                                  style="opacity: 1 !important"
                                >
                                  <span class="badge badge-danger mr-2">
                                    {{ applicant.applicant_number }}
                                  </span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div class="badge badge-secondary">
                            {{ applicant.learner_id }}
                          </div>
                        </td>
                        <td>{{ applicant.gender }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div v-else class="alert alert-info text-center font-weight-bold">
              NO RECORD FOUND FOR SELECTED SESSION
            </div>
          </div>
        </div>
      </div>
    </div>

    <b-modal size="lg" id="payment-history" title="Payment History" hide-footer>
      <PaymentHistory
        :my_modal="$bvModal"
        :session_id="session_id"
        :schoolId="schoolId"
      />
    </b-modal>
  </div>
</template>
  
  <script>
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import PaymentHistory from "./PaymentHistory";
import toastr from "toastr";

export default {
  props: ["session_id", "applicants", "noLinCount", "schoolId"],
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    PaymentHistory,
  },

  data() {
    return {
      loading: false,
      trans: {},
      school_code: this.$page.props.auth.school.school_code,
      price: this.$page.props.bece_result_pay,
    };
  },
  mounted() {
    //   this.checkTransaction()
  },
  methods: {
    makePayment() {
      axios
        .post(
          "/admission/admin/bece/result/payment/create_transaction",
          this.applicants
        )
        .then((res) => {
          this.payWithAutocredit(res.data, this);
        })
        .catch((err) => {
          // this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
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
            item: "Bece Result Service Charge",
            unit_cost: $data.amount,
            revenue_head_code: "REV_184745082686",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post("/admission/admin/bece/result/payment/callback-autocredit", {
              request_id: request_id,
            })
            .then((res) => {
              toastr["success"]("Payment  Successful", "Success");
              this.$inertia.visit("/admission/admin/bece/broadsheet");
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
  },
};
</script>
  
<style>
.media {
  display: flex;
  -webkit-box-align: start;
  align-items: flex-start;
}
.media-aside {
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
}
.b-avatar.badge-light-info {
  background-color: rgba(0, 207, 232, 0.12);
}
.b-avatar.badge-light-info {
  color: #00cfe8;
}
.b-avatar.badge-light-primary {
  background-color: rgba(115, 103, 240, 0.12);
}
.b-avatar.badge-light-primary {
  color: #7367f0;
}
.b-avatar {
  font-size: 0.857rem;
  font-weight: 600;
  color: #fff;
  display: inline-flex;
  -webkit-box-align: center;
  align-items: center;
  -webkit-box-pack: center;
  justify-content: center;
  vertical-align: middle;
  line-height: 1;
  max-width: 100%;
  overflow: visible;
  position: relative;
  transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out,
    box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
}
.b-avatar .b-avatar-custom,
.b-avatar .b-avatar-img,
.b-avatar .b-avatar-text {
  width: 100%;
  height: 100%;
  overflow: hidden;
  display: flex;
  -webkit-box-pack: center;
  justify-content: center;
  -webkit-box-align: center;
  align-items: center;
}
</style>
  