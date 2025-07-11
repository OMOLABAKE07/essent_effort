<template>
  <div>
            <div class="card-body bg-white text-center h-100">
                <h3>Connecting to Payment Gateway...</h3>
              <img :src="'/images/loader.gif'" alt="">
              <div class="row">
                   <form method="post" name="submit2cepay_form" :action="data.url" >
                        <input type="hidden" name="request_id" :value="data.request_id" />
                        <input type="hidden" name="callback_url" :value="data.callback_url" />
                        <input type="hidden" name="customer_phone" :value="data.customer_phone" />
                        <input type="hidden" name="customer_email" :value="data.customer_email" />
                        <input type="hidden" name="customer_id" :value="data.customer_id" />
                        <input type="hidden" name="customer_first_name" :value="data.customer_fname" />
                        <input type="hidden" name="customer_last_name" :value="data.customer_lname" />
                        <input type="hidden" name="customer_address" value="12, ajilate street" />
                        <input type="hidden" name="school_code" :value="data.school_key" />
                        <input type="hidden" name="public_key" :value="data.public_key" />
                        <input type="hidden" name="revenue_code" :value="data.school_rev_code" />
                        <input type="hidden" name="billed_amount" :value="data.amount" />
                        <input type="hidden" name="bill_description" :value="data.pay_type" />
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
    props : {
        data : Object
    },
    data: () => ({
    heading: "Placement Requests",
    subheading: "Application for placement into Secondary schools in Ogun State",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: true,
    admission_id: "",
    applicants: {},
  }),
     layout: (h, page) => h(Main, [page]),
mounted () {
    window.document.submit2cepay_form.submit()
    }
}
</script>

<style>

</style>