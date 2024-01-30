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
                      @click.prevent="confirmDetails"
                    >
                      Yes it's me
                    </button>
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

          <button type="button"  @click="$bvModal.show('change_pay');" class="btn btn-primary btn-sm" v-if="confirm">
           Make Payment
          </button>
        </div>
      </form>
      <b-modal id="change_pay" size="md" hide-footer title="Make Payment For Data Update">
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
                  <strong
                    >₦{{
                      payment_schedule.amount
                    }}</strong
                  >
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
        payment_schedule:{}
      };
    },
    methods: {
      closeMe2() {
      this.$bvModal.hide("change_pay");
    },
    closeMe() {
      this.$bvModal.hide("change-data");
    },
        makePayment() {
            this.loading = true;
            axios
                .post(
                route("data_update_request.client.make_payment"),
                {
                    selectedApplicant: this.details,
                    payment_schedule:this.payment_schedule
                }
                )
                .then((res) => {
                    let data = {
                        customer:res.data.data.customer,
                        tranasction_response:res.data.data
                    }
                this.payWithAutocredit(data, this);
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
        let request_id = ($data.tranasction_response && $data.tranasction_response.tranaction.transaction_reference_id);
      let handler = PayDirect.invoice({
        public_key: ($data.tranasction_response.public_key),
        order_id: request_id,
        customer: {
          first_name: ($data && $data.customer && $data.customer.fname),
          last_name: ($data && $data.customer && $data.customer.lname),
          email: ($data && $data.customer && $data.customer.email),
          phone:  ($data && $data.customer && $data.customer.phone),
        },
        due_date: "12/30/2016",
        fee_bearer: "merchant",

        items: [
          {
            item: "Change Of Data fee",
            unit_cost: ($data && $data.tranasction_response && $data.tranasction_response.tranaction.amount_paid),
            revenue_head_code: "REV_539474707718",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post("/data_update_request/client/callback-autocredit",
              { request_id: request_id, learner_info:this.details}
            )
            .then((res) => {
              $this.closeMe();
              this.$emit('created')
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
        this.loading = true
        axios
          .get(route("data_update_request.client.get_payment_schedule_for_change_of_data"))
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
        this.getPaySchedule()
    },
  };
  </script>
