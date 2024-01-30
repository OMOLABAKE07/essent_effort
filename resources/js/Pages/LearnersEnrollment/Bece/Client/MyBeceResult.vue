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
            <div class="card-header" style="position: relative">
              <!-- <button
                v-if="payment_status=='declined'||payment_status=='pending'"
                class="btn btn-dark"
                style="position: absolute !important; right: 10px !important"
                @click="$bvModal.show('print-bece-dossier')"
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Print Result
              </button> -->
              <!-- <button
                class="btn btn-info"
                style="position: absolute !important; right: 150px !important"
                @click="
                  $bvModal.show('bece-transaction-history');
                  beceId = applicant_no;
                "
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Transaction History
              </button> -->
              <div class="font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                VIEW BECE Result
              </div>
              <a
                class="btn btn-primary"
                style="position: absolute !important; right: 10px !important"
                target="blank"
                :href="
                  '/learners_enrollment/bece/client/view_dossier/verify_dossier/' +
                  applicant_no
                "
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Print Dossier
              </a>
            </div>
            <div class="card-body">
              <div class="alert alert-info">
                Proceed to Printing your {{ session }} BECE Result by clicking
                on the <strong> Print Result </strong> button.
              </div>
              <div class="table-responsive-sm bece">
                <table class="table table-sm table-striped table-hover">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Subject</th>
                      <th scope="col">Total Score</th>
                      <th scope="col">Grade</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- v-if="stu.score.grade != '-'"
                      v-if="stu.score.grade != '-'"
                      v-if="stu.score.grade != '-'" -->
                    <tr v-for="(stu, index) in preview_bece" :key="index">
                      <td scope="row">
                        {{ index + 1 }}
                      </td>
                      <td>
                        {{ stu.subject_name }}
                      </td>
                      <td>
                        {{
                          Number(stu.score.ca_computed) +
                          Number(stu.score.exam_computed)
                        }}
                        <!-- <span class="text-danger">XX</span> -->
                      </td>
                      <td>
                        {{ stu.score.grade }}
                        <!-- <span class="text-danger">XX</span> -->
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card-footer"></div>
          </div>
        </div>
      </div>
    </transition>
    <!-- <b-modal
          id="bece-transaction-history"
          size="lg"
          hide-footer
          title="Bece Transaction History"
    >
      <PayHistory :my_modal="this.$bvModal" :beceId="beceId"/>
    </b-modal> -->

    <!--    Make Paymet Modal   -->
    <b-modal
      id="print-bece-dossier"
      size="md"
      hide-footer
      title="Print Bece Result"
    >
      <form @submit.prevent="makePayment">
        <div class="card">
          <div class="card-body">
            <div class="col-md-12 mb-2">
              <div class="alert alert-warning">
                <h5 class="text-center">
                  <strong>NOTE</strong> This is a paid service
                </h5>
                <p class="text-center">
                  You are required to pay a sum <strong>₦500</strong>, click
                  make payment to begin process
                </p>
              </div>
            </div>
            <button type="submit" class="btn btn-block btn-primary">
              Proceed to Payment
            </button>
            <div class="d-block text-right card-footer col-md-12">
              <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMe"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      </form>
    </b-modal>
  </div>
</template>
  
  <script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import PayHistory from "./PayHistoryModal";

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
    VueElementLoading,
    "v-select": vSelect,
    PayHistory,
  },
  data() {
    return {
      heading: "Print Bece Result",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      preview_bece: {},
      applicant_no: "",
      session: "",
      beceId: "",
      payment_status: "",
      show_transaction_btn: false,
      result: [],
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("print-bece-dossier");
    },
    closeMeTwo() {
      this.my_modal.hide("bece-transaction-history");
    },
    preview_bece_result(filters = null) {
      let learner_id = this.$page.props.auth.user.userid;
      this.applicant_no = learner_id;

      let uri = route(
        "learners_enrollment.bece.client.view_dossier.student_preview_bece_result",
        { learner_id: learner_id }
      );
      axios
        .get(uri, { filters: filters })
        .then((res) => {
          this.preview_bece = res.data.registrations[0].results;
          this.applicant_no = res.data.registrations[0].applicant_no;
          this.session = res.data.session;
        })
        .catch((err) => {
          console.log(this.applicant_no);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // check_payment_status() {
    //   axios
    //     .get(
    //       "/admission/admin/bece/view_dossier/check_payment_status/" +
    //         this.applicant_no
    //     )
    //     .then((res) => {
    //       this.payment_status = res.data.data;
    //     //   console.log(this.payment_status);
    //     })
    //     .catch((err) => {})
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },
    makePayment() {
      axios
        .post(route("admission.admin.bece.view_dossier.create_transaction"), {
          bece_id: this.applicant_no,
        })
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
            item: "Bece Dossier",
            unit_cost: $data.amount,
            revenue_head_code: "REV_184745082686",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post("/admission/admin/bece/view_dossier/callback-autocredit", {
              request_id: request_id,
            })
            .then((res) => {
              toastr["success"]("Payment  Successful", "Success");
              $this.preview_bece_result();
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
  computed: {},
  mounted() {
    this.preview_bece_result();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
  
<style>
@media print {
  .bece {
    display: none !important;
  }
  .bece html {
    user-select: none;
  }
}
</style>
  
