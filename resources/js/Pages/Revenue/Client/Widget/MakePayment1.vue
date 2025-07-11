<template>
  <div class="main-card card">
    <form @submit.prevent="proceedToGateway">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Payer Full Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                :value="
                  $page.props.auth.user.lname +
                  ' ' +
                  $page.props.auth.user.fname +
                  ' ' +
                  $page.props.auth.user.mname
                "
                readonly
              />
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Payment Description</span>
              </div>
              <input
                type="text"
                class="form-control"
                :value="
                  payment_schedule.payable.payment_schedule.payment_name.name
                "
                readonly
              />
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Amount Payable</span>
              </div>
              <input
                type="text"
                class="form-control"
                :value="payment_schedule.payable.payment_schedule.amount"
                readonly
              />
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Paying For</span>
              </div>
              <input
                type="text"
                class="form-control"
                :value="
                  payment_schedule.applicant.user.lname +
                  ' ' +
                  payment_schedule.applicant.user.fname +
                  ' ' +
                  payment_schedule.applicant.user.mname
                "
                readonly
              />
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <h5>NGN {{ payment_schedule.payable.payment_schedule.amount }}</h5>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Proceed To Payment Gateway
        </button>
      </div>
    </form>
  </div>
</template>

<script>
export default {
  props: {
    payment_schedule: Object,
  },
  data() {
    return {
      loading: false,
      current_instalment: {},
      instalments: [],
      payable_details: {},
    };
  },
  methods: {
    getPayable() {
      axios
        .post(
          this.route("bursary.student_accounts.client.payment.get_payable"),
          {
            user_id: this.$page.props.auth.user.id,
            schedule_id: this.payment_schedule.id,
          }
        )
        .then((res) => {
          this.payable_details = res.data.data;
        })
        .catch((err) => {
          if (err.response.status >= 500) {
            this.$swal("Error", err.response.data.message, "error");
          } else {
            this.errors = err.response.data.errors;
          }
        });
    },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("make-payment-widget");
    },
    proceedToGateway() {
      this.loading = true;
      //   let form_data = {

      this.$inertia.post(
        this.route("revenue_manager.client.initiate"),
        this.payment_schedule
      );
      // .then((res) => {
      //   console.log(res);
      // })
      // .catch((err) => {
      //   // this.$swal("Error", "Network Issue.Pls try again ", "error");
      // })
      // .finally(() => {
      //   this.loading = false;
      // });
    },
  },
  mounted() {
    // console.log("current schedule", this.payment_schedule);
    // this.getPayable();
  },
};
</script>

<style>
</style>
