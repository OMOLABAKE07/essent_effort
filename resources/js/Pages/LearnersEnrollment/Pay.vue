<template>
  <div>
    <div class="card">
      <div class="card-body" v-if="!confirm">
        <div class="alert alert-info text-center">
          <h3>List Of Existing Student That already Has Payment</h3>
        </div>
        <div>
          <div class="card-body">
            <div class="row">
              <div
                class="col-md-12 table-responsive-sm"
                v-if="existing_paid_student_data.length > 0"
              >
                <div class="scroll-area-lg">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="2%">#</th>
                        <th>Basic Info</th>
                        <th width="20%">Transaction Batch ID</th>
                        <th width="15%">Amount Paid (₦)</th>

                        <th width="20%">Transaction Date</th>
                        <th width="5%">Status</th>
                        <!-- <th width="3%">Action</th> -->
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(his, index) in existing_paid_student_data"
                        :key="his.id"
                      >
                        <td>{{ index + 1 }}</td>
                        <th>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="his.pay_for.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    his.pay_for.lname +
                                    " " +
                                    his.pay_for.fname +
                                    " " +
                                    his.pay_for.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ his.pay_for.sex }}, {{ his.pay_for.dob }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ his.pay_for.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </th>
                        <td>{{ his.batch_id }}</td>
                        <td>
                          <span v-if="his.amount_paid == ''"
                            >No Amount Made Yet</span
                          >
                          <span v-else>{{ his.amount_paid }}</span>
                        </td>
                        <td>{{ his.transaction_date }}</td>
                        <td>
                          <div
                            class="mb-2 mr-2 badge badge-pill"
                            :class="{
                              'badge-success': his.status == 'approved',
                              'badge-danger': his.status == 'declined',
                              'badge-secondary': his.status == 'pending',
                            }"
                          >
                            {{ his.status }}
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-12" v-else>
                <div class="alert alert-info text-center">
                  <h3>No record found</h3>
                </div>
              </div>
            </div>
          </div>
          <div class="d-block text-right card-footer">
            <!-- <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button> -->
            <button
              type="button"
              class="btn btn-primary btn-sm"
              @click="confirmation"
            >
              Confirm And Proceed
            </button>
          </div>
        </div>
      </div>
      <div class="card-body bg-white text-center h-100" v-if="confirm">
        <h3>Connecting to Payment Gateway...</h3>
        <img :src="'/images/loader.gif'" alt="" />
        <div class="row">
          <form method="post" name="submit2cepay_form" :action="data.url">
            <input type="hidden" name="request_id" :value="data.request_id" />
            <input
              type="hidden"
              name="callback_url"
              :value="data.callback_url"
            />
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
              :value="data.customer_fname"
            />
            <input
              type="hidden"
              name="customer_last_name"
              :value="data.customer_lname"
            />
            <input
              type="hidden"
              name="customer_address"
              value="12, ajilate street"
            />
            <input type="hidden" name="school_code" :value="data.school_key" />
            <input type="hidden" name="public_key" :value="data.public_key" />
            <input
              type="hidden"
              name="revenue_code"
              :value="data.school_rev_code"
            />
            <input type="hidden" name="billed_amount" :value="data.amount" />
            <input
              type="hidden"
              name="bill_description"
              :value="data.pay_type"
            />
            <input type="hidden" name="hash" :value="data.hash" />
            <input type="hidden" name="hash_type" :value="data.hash_type" />
            <!-- <button type="submit">Connect to Edutams</button> -->
          </form>
        </div>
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
    existing_paid_student_data: Array,
  },
  data: () => ({
    heading: "Placement Requests",
    subheading:
      "Application for placement into Secondary schools in Ogun State",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: true,
    admission_id: "",
    applicants: {},
    confirm: false,
  }),
  methods: {
    confirmation() {
      this.confirm = true;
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
        fee_bearer: $data.fee_bearer,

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
  layout: (h, page) => h(Main, [page]),
  mounted() {
    if (this.data.schedule.payment_gateway.gateway_slug == "ticrms") {
      window.document.submit2cepay_form.submit();
    } else {
      this.payWithAutocredit(this.data, this);
    }
  },
};
</script>

<style>
</style>
