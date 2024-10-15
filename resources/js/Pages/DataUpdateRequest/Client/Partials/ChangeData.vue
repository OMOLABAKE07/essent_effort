<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="submitRequestForLearner">
      <div class="card-body">
        <!-- <div class="alert alert-info shadow-sm" v-if="error_mssg">
                  <h4>{{error_mssg}}</h4>
                </div> -->
        <div class="row">
          <div class="col-md-8 my-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Learner's ID</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.lin"
                placeholder="Enter Learner ID"
              />
            </div>
          </div>
          <div class="col-md-4 my-3">
            <button
              type="button"
              class="btn btn-primary btn-block btn-md"
              @click="getStudentByLIN()"
            >
              Search
            </button>
          </div>
          <div class="col-12">
            <div v-if="details">
              <div class="row">
                <div class="col-md-3">
                  <img :src="details.image" alt="" class="w-100" />
                </div>
                <div class="col-md-9">
                  <table class="table table-bordered table-sm">
                    <tr>
                      <th>Fullname</th>
                      <th>
                        {{
                          details.lname +
                          " " +
                          details.fname +
                          " " +
                          details.lname
                        }}
                      </th>
                    </tr>
                    <tr>
                      <th>Date of Birth</th>
                      <th>{{ details.dob }}</th>
                    </tr>
                    <tr>
                      <th>Address</th>
                      <th>{{ details.address }}</th>
                    </tr>
                    <tr>
                      <th>School Name</th>
                      <th>{{ details.school_name }}</th>
                    </tr>
                    <tr>
                      <th>Class</th>
                      <th>{{ details.class_name }} {{ details.class_desc }}</th>
                    </tr>
                    <tr>
                      <th>Gender</th>
                      <th>{{ details.sex }}</th>
                    </tr>
                  </table>
                </div>
                <div class="col-12 my-2">
                  <span class="mr-3 font-weight-bold"
                    >Please Confirm your details before you create an
                    account</span
                  >
                  <button
                    type="button"
                    class="mr-2 btn btn-link btn-sm"
                    @click.prevent="clearDetails"
                  >
                    No
                  </button>
                  <button
                    type="button"
                    class="btn btn-primary btn-sm"
                    @click.prevent="
                      checkPayment();
                      confirmDetails();
                    "
                  >
                    Yes it's me
                  </button>
                </div>
                <div class="col-12" v-if="confirm">
                  <div class="alert alert-info shadow-sm" role="alert">
                    <strong>
                      Note : Data Update for information is per request
                    </strong>
                    <p v-if="check_exist_payment">
                      You Currently Requested to update
                      {{ check_exist_payment_info.data_update_field }} which is
                      yet to be approved
                    </p>
                    <p v-else>
                      No Request Made Yet,Kindly Make your request for Data
                      Update
                    </p>
                  </div>
                  <table class="table table-striped table-hovered">
                    <tbody>
                      <tr
                        v-for="(paylist, idx) in filteredPaymentLists"
                        :key="idx"
                      >
                        <td v-if="!terminalClasses.includes(details.class_id)">
                          <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <div class="input-group-text">
                                <input
                                  type="radio"
                                  :value="idx"
                                  v-model="selectedPayIndex"
                                  :disabled="check_exist_payment == true"
                                />
                              </div>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              placeholder="Some text"
                              disabled
                              :value="paylist"
                            />
                            <div class="input-group-append">
                              <button
                                type="button"
                                @click="
                                  $bvModal.show('change_pay');
                                  selected2 = paylist;
                                "
                                class="btn btn-primary btn-sm"
                                :disabled="selectedPayIndex !== idx"
                                v-if="selectedPayIndex === idx"
                              >
                                Make Payment
                              </button>
                            </div>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="alert alert-danger" v-if="showMessage">
              {{ showMessage }}
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>

        <!-- <button
          type="button"
          @click="$bvModal.show('change_pay')"
          class="btn btn-primary btn-sm"
          v-if="confirm"
        >
          Make Payment
        </button> -->
      </div>
    </form>
    <b-modal
      id="change_pay"
      size="md"
      hide-footer
      :title="`Make Payment For ${selected2} Data Update`"
    >
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <form @submit.prevent="makePayment">
        <div class="card">
          <div class="card-body">
            <div class="col-md-12 mb-2">
              <div class="alert alert-warning">
                <h5><strong>NOTE</strong> This is a paid service</h5>
                <p>
                  You are required to pay a sum
                  <strong>₦{{ payment_schedule?.amount }}</strong>
                  per Student.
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
  </div>
</template>
      <script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "v-select": vSelect,
  },
  props: ["my_modal", "lgas", "school_type"],
  data() {
    return {
      form: {
        lin: "",
      },
      selected: {},
      selected2: {},
      sch_n: "",
      loading: false,
      showMessage: false,
      filters: {},
      details: false,
      schools: [],
      error_mssg: "",
      school_programmes: [],
      class_school: [],
      getClassesLoading: false,
      confirm: false,
      user_type: "",
      school_category: "",
      school_typ: "",
      allStates: [],
      state_id: "",
      state_lgas: [],
      challenge_values: [],
      dobCorrect: false,
      dobError: false,
      learner_detail: {},
      classes: {},
      payment_schedule: {},
      terminalClasses: [12, 10, 13, 16],
      payment_lists: [
        "surname",
        "first_name",
        "middle_name",
        "date_of_birth",
        "sex",
        "religion",
        "state_of_origin",
        "lga_of_origin",
        "address",
        "class_with_document_upload",
      ],
      selectedPayIndex: null,
      check_exist_payment: false,
      check_exist_payment_info: {},
    };
  },
  computed: {
    transformedPaymentLists() {
      return this.payment_lists.map((item) =>
        item.toUpperCase().replace(/_/g, " ")
      );
    },
    filteredPaymentLists() {
      if (this.terminalClasses.includes(this.details.class_id)) {
        return this.transformedPaymentLists.filter(
          (item) => item !== "CLASS WITH DOCUMENT UPLOAD"
        );
      }
      return this.transformedPaymentLists;
    },
  },
  methods: {
    closeMe2() {
      this.$bvModal.hide("change_pay");
    },
    closeMe() {
      this.$bvModal.hide("change-data");
    },
    makePayment() {
      if (this.selected2 === "FIRST NAME") {
        this.selected2 = "first_name";
      } else if (this.selected2 === "SURNAME") {
        this.selected2 = "surname";
      } else if (this.selected2 === "MIDDLE NAME") {
        this.selected2 = "middle_name";
      } else if (this.selected2 === "DATE OF BIRTH") {
        this.selected2 = "date_of_birth";
      } else if (this.selected2 === "SEX") {
        this.selected2 = "sex";
      } else if (this.selected2 === "RELIGION") {
        this.selected2 = "religion";
      } else if (this.selected2 === "STATE OF ORIGIN ") {
        this.selected2 = "state_of_origin";
      } else if (this.selected2 === "LGA OF ORIGIN") {
        this.selected2 = "lGA_of_origin";
      } else if (this.selected2 === "ADDRESS") {
        this.selected2 = "address";
      } else if (this.selected2 === "CLASS WITH DOCUMENT UPLOAD") {
        this.selected2 = "class_with_document_upload";
      }
      this.loading = true;
      axios
        .post(route("data_update_request.client.make_payment"), {
          selectedApplicant: this.details,
          payment_schedule: this.payment_schedule,
          paylist: this.selected2,
        })
        .then((res) => {
          this.makeSkoolPayPayment(res.data.data);
        })
        .catch((err) => {
          console.log(err);
          // this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    payWithAutocredit($data, $this) {
      let request_id =
        $data.tranasction_response &&
        $data.tranasction_response.tranaction.transaction_reference_id;
      let handler = PayDirect.invoice({
        public_key: $data.tranasction_response.public_key,
        order_id: request_id,
        customer: {
          first_name: $data && $data?.customer && $data?.customer?.fname,
          last_name: $data && $data?.customer && $data?.customer?.lname,
          email: $data && $data?.customer && $data?.customer?.email,
          phone: $data && $data?.customer && $data?.customer?.phone,
        },
        due_date: "12/30/2016",
        feeBearer: "merchant",

        items: [
          {
            item: "Change Of Data fee",
            unit_cost:
              $data &&
              $data?.tranasction_response &&
              $data?.tranasction_response?.tranaction?.amount_paid,
            revenue_head_code: "REV_363162391514",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post("/data_update_request/client/callback-autocredit", {
              request_id: request_id,
              learner_info: this.details,
            })
            .then((res) => {
              $this.closeMe();
              this.$emit("created");
              toastr["success"](res.data.message, "Success");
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
    getPaySchedule() {
      this.loading = true;
      axios
        .get(
          route(
            "data_update_request.client.get_payment_schedule_for_change_of_data"
          )
        )
        .then((res) => {
          this.loading = false;
          this.payment_schedule = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
          this.showMessage = err.response.data.message;
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getStudentByLIN() {
      this.loading = true;
      this.details = false;
      this.showMessage = false;
      this.confirm = false;

      let url = this.route("data_update_request.client.get_learner_with_lin");
      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          this.details = res.data.data;
          // this.confirm = true;
        })
        .catch((err) => {
          this.loading = false;
          this.showMessage = err.response.data.message;
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    submitRequestForLearner() {
      this.loading = true;
      let url = this.route("data_update_request.request_for_learner");
      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          toastr.success(res.data.message);
          this.$emit("student_added");
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    checkPayment() {
      // this.loading = true;
      let url = this.route("data_update_request.client.check_payment");
      axios
        .post(url, this.form)
        .then((res) => {
          this.check_exist_payment = res.data.status;
          this.check_exist_payment_info = res.data.data;

          if (
            this.check_exist_payment_info.data_update_field === "first_name"
          ) {
            this.check_exist_payment_info.data_update_field = "FIRST NAME";
          } else if (
            this.check_exist_payment_info.data_update_field === "surname"
          ) {
            this.check_exist_payment_info.data_update_field = "SURNAME";
          } else if (
            this.check_exist_payment_info.data_update_field === "middle_name"
          ) {
            this.check_exist_payment_info.data_update_field = "MIDDLE NAME";
          } else if (
            this.check_exist_payment_info.data_update_field === "date_of_birth"
          ) {
            this.check_exist_payment_info.data_update_field = "DATE OF BIRTH";
          } else if (
            this.check_exist_payment_info.data_update_field === "sex"
          ) {
            this.check_exist_payment_info.data_update_field = "SEX";
          } else if (
            this.check_exist_payment_info.data_update_field === "religion"
          ) {
            this.check_exist_payment_info.data_update_field = "RELIGION";
          } else if (
            this.check_exist_payment_info.data_update_field ===
            "state_of_origin"
          ) {
            this.check_exist_payment_info.data_update_field =
              "STATE OF ORIGIN ";
          } else if (
            this.check_exist_payment_info.data_update_field === "lga_of_origin"
          ) {
            this.check_exist_payment_info.data_update_field = "LGA OF ORIGIN";
          } else if (
            this.check_exist_payment_info.data_update_field === "address"
          ) {
            this.check_exist_payment_info.data_update_field = "ADDRESS";
          } else if (
            this.check_exist_payment_info.data_update_field ===
            "class_with_document_upload"
          ) {
            this.check_exist_payment_info.data_update_field =
              "CLASS WITH DOCUMENT UPLOAD";
          }
        })
        .catch((err) => {})
        .finally(() => {});
    },

    clearDetails() {
      this.details = false;
      this.confirm = false;
    },
    confirmDetails() {
      this.confirm = true;
    },
    closeMe() {
      this.my_modal.hide("change-data");
    },
  },
  mounted() {
    this.getPaySchedule();

    eventBus.$on("PaymentSuccessful", () => {
      this.closeMe();
      this.$emit("created");
      toastr["success"](res.data.message, "Success");
    });

    eventBus.$on("PaymentFailed", () => {
      this.$swal("Error", "Payment not Successful", "error");
    });
  },
};
</script>
<style scoped>
.table th,
.table td {
  padding: 0.55rem;
  vertical-align: top;
  /* border-top: 1px solid #e9ecef; */
  border: "none" !important;
}
</style>