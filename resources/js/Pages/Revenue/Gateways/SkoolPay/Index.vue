<template>
  <div>
    <div class="card-body bg-white text-center h-100">
      <h3>Connecting to Payment Gateway...</h3>
      <img :src="'/images/loader.gif'" alt="" />
      <div class="row">
        <form method="post" name="submit2cepay_form" :action="data.url">
          <input type="hidden" name="request_id" :value="data.request_id" />
          <input type="hidden" name="callback_url" :value="data.callback_url" />
          <input
            type="hidden"
            name="customer_phone"
            :value="data.customer_phone"
          />
          <input
            type="hidden"
            name="customer_email"
            :value="data.customer_email"
          />
          <input type="hidden" name="customer_id" :value="data.customer_id" />
          <input
            type="hidden"
            name="customer_first_name"
            :value="data.customer_first_name"
          />
          <input
            type="hidden"
            name="customer_last_name"
            :value="data.customer_last_name"
          />
          <input
            type="hidden"
            name="customer_address"
            :value="data.customer_address"
          />
          <input type="hidden" name="school_code" :value="data.school_code" />
          <input type="hidden" name="public_key" :value="data.public_key" />
          <input type="hidden" name="revenue_code" :value="data.revenue_code" />
          <input
            type="hidden"
            name="billed_amount"
            :value="data.billed_amount"
          />
          <input
            type="hidden"
            name="bill_description"
            :value="data.bill_description"
          />
          <input type="hidden" name="hash" :value="data.hash" />
          <input type="hidden" name="hash_type" :value="data.hash_type" />
          <!-- <button type="submit">Connect to Edutams</button> -->
        </form>
      </div>
    </div>
    <!-- onLoad="document.submit2cepay_form.submit()" -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';

export default {
  props: {
    data: Object,
  },
  data: () => ({
    heading: "SkoolPay Payment Gateway",
    subheading: "Connecting to Payment Gateway...",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: true,
    applicants: {},
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    InitateSkoolPay() {
      this.makeSkoolPayPayment(this.data)
    },
  },
  mounted() {
    this.InitateSkoolPay();
    // console.log(this.data.creditpay_split_details);
    eventBus.$on('PaymentSuccessful', () => {
      toastr["success"]("Payment Successful", "Success");
      window.location.replace(
        this.data.callback_url +
          "?transaction_id=" +
          this.data.request_id
      );
    })

    eventBus.$on('PaymentFailed', () => {
      this.$swal("Error", "Payment not Successful", "error");
    })
  },
};
</script>

<style>
</style>
