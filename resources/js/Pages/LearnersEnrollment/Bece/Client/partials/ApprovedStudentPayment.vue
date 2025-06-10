<template>
  <div>
    <div class="card">
      <div class="card-body">
        <div class="alert alert-info text-center">
          <h3>
            Please de-select the candidates you have already paid for, as shown
            below,go back and select the one you have not paid for then proceed
            with the payment.
          </h3>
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
                  <h3>No Approved Payment Made Yet,Proceed!!!</h3>
                </div>
              </div>
            </div>
          </div>
          <div class="d-block text-right card-footer">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Close
            </button>
            <!-- <button
              type="button"
              class="btn btn-primary btn-sm"
              @click="confirmation"
            >
              Confirm And Proceed
            </button> -->
          </div>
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
    closeMe() {
      this.my_modal.hide("view-approved-student");
    },
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
</style>
