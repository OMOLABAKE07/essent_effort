<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition
      name="fade"
      mode="out-in"
      v-if="school.school_category == 'public' || learner_id"
    >
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header" style="position: relative">
              <button
                v-if="
                  payment_status == 'declined' || payment_status == 'pending'
                "
                class="btn btn-dark"
                style="position: absolute !important; right: 10px !important"
                @click="$bvModal.show('print-bece-dossier')"
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Print Result
              </button>
              <button
                v-if="show_transaction_btn == true"
                class="btn btn-info"
                style="position: absolute !important; right: 150px !important"
                @click="
                  $bvModal.show('bece-transaction-history');
                  beceId = applicant_no;
                "
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Transaction History
              </button>
              <div class="font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                VIEW BECE Result
              </div>
              <a
                v-if="
                  payment_status == 'approved' &&
                  getRemark(this.preview_bece) == 'Pass'
                "
                class="btn btn-primary"
                style="position: absolute !important; right: 10px !important"
                target="blank"
                :href="
                  '/admission/admin/bece/view_dossier/verify_dossier/' +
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
                      <th scope="col">Grade</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(stu, i) in preview_bece" :key="i">
                      <td v-if="stu.score.grade != '-'" scope="row">
                        {{ i + 1 }}
                      </td>
                      <td v-if="stu.score.grade != '-'">
                        {{ stu.subject_name }}
                      </td>
                      <td v-if="stu.score.grade != '-'">
                        <!-- {{ stu.score.grade }} -->
                        <span class="text-danger">{{ stu.score.grade }}</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- <div class="text-center">
                <h2>
                  Remark: &nbsp;
                  <div
                    class="badge badge-bg badge-success"
                    v-if="getRemark(this.preview_bece) == 'Pass'"
                  >
                    {{ getRemark(this.preview_bece) }}
                  </div>
                  <div
                    class="badge badge-bg badge-warning"
                    v-if="getRemark(this.preview_bece) == 'Resit'"
                  >
                    {{ getRemark(this.preview_bece) }}
                  </div>
                  <div
                    class="badge badge-bg badge-danger"
                    v-if="getRemark(this.preview_bece) == 'Fail'"
                  >
                    {{ getRemark(this.preview_bece) }}
                  </div>
                </h2>
              </div> -->
            </div>
            <div class="card-footer"></div>
          </div>
        </div>
      </div>
    </transition>
    <transition name="fade" mode="out-in" v-else>
      <div class="row">
        <div class="col-sm-12">
          <div class="alert alert-warning text-center">
            <h3>
              Please Contact your school administrator to view your BECE result.
            </h3>
          </div>
        </div>
      </div>
    </transition>
    <b-modal
      id="bece-transaction-history"
      size="lg"
      hide-footer
      title="Bece Transaction History"
    >
      <PayHistory :my_modal="this.$bvModal" :beceId="beceId" />
    </b-modal>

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
                <h5><strong>NOTE</strong> This is a paid service</h5>
                <p>
                  You are required to pay a sum
                  <strong
                    >₦{{
                      admission.admission_payments &&
                      admission.admission_payments[0].payment_schedule.amount
                    }}</strong
                  >
                  per applicant.
                </p>
                <p>click Proceed to Payment to begin process.</p>
              </div>
            </div>
            <button type="submit" class="btn btn-block btn-primary">
              Proceed to Payment
            </button>
            <div class="d-block text-right card-footer col-md-12">
              <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMeTwo"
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
      admission: {},
      show_transaction_btn: false,
      result: [],
      school: {},
    };
  },
  props: ["learner_id"],
  methods: {
    // closeMe() {
    //   this.my_modal.hide("print-bece-dossier");
    // },
    closeMeTwo() {
      this.$bvModal.hide("print-bece-dossier");
    },
    preview_bece_result(filters = null) {
      let learner_id = this.learner_id
        ? this.learner_id
        : this.$page.props.auth.user.userid;
      let uri =
        "/admission/admin/bece/view_dossier/student_preview_bece_result/" +
        learner_id;
      axios
        .get(uri, { filters: filters })
        .then((res) => {
          this.preview_bece = res.data.registrations[0].results;
          var data = [];
          this.preview_bece.forEach((ele) => {
            if (ele.score.grade != "-") {
              data.push(ele);
            }
          });
          this.preview_bece = data;
          this.applicant_no = res.data.registrations[0].applicant_no;
          this.school = res.data.school;
          this.session = res.data.session;
          this.admission = res.data.admission;
          this.check_payment_status();
          this.display_transaction_btn();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    check_payment_status() {
      axios
        .get(
          "/admission/admin/bece/view_dossier/check_payment_status/" +
            this.applicant_no
        )
        .then((res) => {
          this.payment_status = res.data.data;
          //   console.log(this.payment_status);
        })
        .catch((err) => {
          toastr["error"]("Admission Payment Not Set", "Success");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    makePayment() {
      axios
        .post(route("admission.admin.bece.view_dossier.create_transaction"), {
          bece_id: this.applicant_no,
        })
        .then((res) => {
          // this.payWithAutocredit(res.data, this);
          this.makeSkoolPayPayment(res.data);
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
          axios
            .post("/admission/admin/bece/view_dossier/callback-autocredit", {
              request_id: request_id,
            })
            .then((res) => {
              toastr["success"]("Payment  updated Successfully", "Success");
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

    display_transaction_btn() {
      axios
        .get(
          "/admission/admin/bece/view_dossier/display_transaction_btn/" +
            this.applicant_no
        )
        .then((res) => {
          this.result = res.data.data;
          if (this.result) {
            this.show_transaction_btn = true;
          } else {
            this.show_transaction_btn = false;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getRemark(result) {
      // for pass condition
      // you must pass math and eng and any other 4 subjects
      // for resit fail math and eng and pass any other four
      // fail.

      // first get the maths and english result of the student in an array
      var compulsory = [];
      var otherSubjects = [];
      var passStatus = "Fail";
      result.forEach((element) => {
        if (element.subject_code === "ENG" || element.subject_code == "MTH") {
          compulsory.push(element);
        } else {
          otherSubjects.push(element);
        }
      });
      var comp = this.checkPassSubject(compulsory);
      var others = this.checkPassSubject(otherSubjects);

      if (comp >= 0 && others > 3) {
        passStatus = "Resit";
      }

      if (comp == 2 && others > 3) {
        passStatus = "Pass";
      }

      return passStatus;
    },
    checkPassSubject(compulsory) {
      var countPass = 0;

      compulsory.forEach((ele) => {
        if (ele.score.grade != "-") {
          if (ele.score.grade != "F") {
            countPass++;
          }
        }
      });

      return countPass;
    },
  },
  computed: {},
  mounted() {
    this.preview_bece_result();

    eventBus.$on('PaymentSuccessful', () => {
      toastr["success"]("Payment Successful", "Success");
      this.closeMeTwo()
      this.preview_bece_result();
    })

    eventBus.$on('PaymentFailed', () => {
      this.$swal("Error", "Payment not Successful", "error");
    })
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

