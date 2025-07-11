<template>
  <div class="main-card card">
    <form @submit.prevent="proceedToGateway">
      <div class="card-body"></div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Close
        </button>
        <!-- <button type="submit" class="btn btn-primary btn-sm">
          Proceed To Payment Gateway
        </button> -->
      </div>
    </form>
  </div>
</template>

<script>
export default {
  props: {
    applicant: Object,
    my_modal: Object,
  },
  data() {
    return {
      loading: false,
      transactions: {},
    };
  },
  methods: {
    getPayable() {
      axios
        .post(
          this.route("bursary.student_accounts.client.payment.get_history"),
          {
            user_id: this.$page.props.auth.user.id,
            schedule_id: this.payment_schedule.id,
          }
        )
        .then((res) => {
          this.transactions = res.data.data;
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
      this.my_modal.hide("payment-history");
    },
  },
  mounted() {
    console.log("current schedule", this.applicant);
    // this.getPayable();
  },
};
</script>

<style>
</style>
