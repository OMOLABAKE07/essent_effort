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
export default {
  props: {
    data: Object,
  },
  data: () => ({
    heading: "CreditPay Payment Gateway",
    subheading: "Connecting to Payment Gateway...",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: true,
    applicants: {},
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    InitateCreditPay() {
      var handler = window.PayDirect.invoice({
        public_key: this.data.public_key,
        order_id: this.data.request_id,
        revenue_head_code: this.data.revenue_code,
        customer: {
          first_name: this.data.customer_first_name,
          last_name: this.data.customer_last_name,
          email: this.data.customer_email,
          phone: this.data.customer_phone,
        },

        fee_bearer: this.data.charges_bearer,
        items: [
          {
            item: this.data.payment_head,
            description: this.data.bill_description,
            unit_cost: this.data.billed_amount,
            quantity: "1",
            revenue_head_code: this.data.revenue_code,
          },
        ],
        split_details: this.data.creditpay_split_details,
        // split_details: [
        //   {
        //     subAccountCode: this.data.revenue_code,
        //     feePercentage: 100,
        //   },
        // ],
        callback: function (response) {
          window.location.replace(
            this.data.callback_url +
              "?transaction_id=" +
              response.reference_code
          );
        },
        onClose: function () {
          window.history.back();
        },
      });

      handler.openIframe();
    },
  },
  mounted() {
    this.InitateCreditPay();
    // console.log(this.data.creditpay_split_details);
  },
};
</script>

<style>
</style>
