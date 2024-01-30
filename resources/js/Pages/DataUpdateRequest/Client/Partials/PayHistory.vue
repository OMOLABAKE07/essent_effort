<template>
    <div class="main-card card">
      <!-- <div class="card mb-4">
          <div class="card-body">
              <div class="alert alert-info">
                  <p class="h6">

                  If you have a Decline Transaction for which account has been debited,
                  click on the Check Status from the Action Menu to auto update your transaction.
                  The status will be automatically updated as APPROVED if the transaction is found successful.
                  Otherwise, check with your Bank

                  </p>

                  <p style="margin-top: 33px;" class="h5">

                      <button type="button" @click="reset()" class="btn btn-success btn-lg">Click to view all</button>
                  </p>
              </div>
              <div class="row" >
                  <div class="col-md-4 mb-2">
                      <div class="input-group">
                          <div class="input-group-prepend">
                          <span class="input-group-text">Gateway type </span>
                          </div>
                          <select
                              name=""
                              id=""
                              class="form-control custom-select"
                              v-model="filters.gateway_type"
                              @change="fetchPayHistory()"

                          >
                          <option value="">--Select--</option>
                          <option value="creditpay">Credit Pay</option>
                          </select>
                      </div>
                  </div>
                  <div class="col-md-4 mb-2">
                      <div class="input-group">
                          <div class="input-group-prepend">
                          <span class="input-group-text">Status </span>
                          </div>
                          <select
                              name=""
                              id=""
                              class="form-control custom-select"
                              v-model="filters.status"
                              @change="fetchPayHistory()"

                          >
                          <option value="">--Select--</option>
                          <option value="pending">PENDING</option>
                          <option value="approved">APPROVED</option>
                          <option value="declined">DECLINED</option>
                          </select>
                      </div>
                  </div>
                  <div class="col-md-4 mb-2">
                      <div class="input-group">
                          <div class="input-group-prepend">
                          <span class="input-group-text">Reference ID </span>
                          </div>
                      <input type="text" class="form-control " v-model="filters.transaction_reference_id" @keyup="fetchPayHistory()">
                      </div>
                  </div>
              </div>
          </div>
         </div> -->
      <div class="scroll-area-lg">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
          text="Running transaction requery..."
        />
        <table class="table table-sm table-striped table-bordered table-hover">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="15%">Transaction ID</th>
              <th width="15%">Payment Code</th>
              <th width="15%">Amount (₦)</th>
              <th>Transaction Date</th>
              <th width="15%">Status</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(his, index) in history.data" :key="his.id">
              <td>{{ index + 1 }}</td>
              <td>{{ his.transaction_reference_id }}</td>
              <td>{{ getPayCode(his.raw_response) }}</td>
              <td>{{ Number(his.expected_amount).toLocaleString() }}</td>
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
              <td>
                <div
                  class="btn-actions-pane-right text-capitalize actions-icon-btn"
                >
                  <b-dropdown
                    toggle-class="btn-icon btn-icon-only"
                    variant="link"
                    right
                  >
                    <span slot="button-content">
                      <font-awesome-icon icon="th" />
                    </span>
                    <div>
                      <button
                        type="button"
                        v-if="
                          his.payment_schedule.payment_gateway.id == '2' && his.status != 'approved'
                        "
                        tabindex="0"
                        class="dropdown-item"
                        @click="checkStatus(his.transaction_reference_id)"
                      >
                        <i
                          class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                        ></i>
                        <span>Check Status</span>
                      </button>
					  <a
                      type="a"
                      target="_blank"
                      v-if="his.status == 'approved'"
                      tabindex="0"
                      class="dropdown-item"
                      :href="'print_receipt/' + his.transaction_reference_id"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                      ></i>
                      <span>Print Receipt</span>
                    </a>
                      <!-- <a
                                  type="a"
                                  v-if="his.status == 'approved'"
                                  tabindex="0"
                                  class="dropdown-item"
                                  :href="'../client/ce/print_receipt/'+his.transaction_reference_id"
                              >
                              <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                              <span>Print Receipt</span>
                              </a> -->
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="">
          <pagination
            :links="history.links"
            v-on:fetchDataFrom="getNextPage($event)"
          ></pagination>
        </div>
      </div>
    </div>
  </template>
   <script>
  import VueElementLoading from "vue-element-loading";
  import toastr from "toastr";
  import Pagination from "@/Layout/Components/Pagination";
  import { library } from "@fortawesome/fontawesome-svg-core";

  import {
    faAngleDown,
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleUp,
    faTh,
    faQrcode,
    faArrowLeft,
    faArrowRight,
    faEdit,
  } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
  library.add(
    faAngleDown,
    faArrowLeft,
    faArrowRight,
    faAngleUp,
    faEdit,
    faTrashAlt,
    faCheck,
    faTh,
    faCalendarAlt,
    faQrcode
  );

  export default {
    components: {
      VueElementLoading,
      "font-awesome-icon": FontAwesomeIcon,
      Pagination,
    },
    props: ["my_modal", "beceId"],

    data() {
      return {
        loading: false,
        loading: false,
        history: [],
        currentLink: false,
        filters: {},
      };
    },

    methods: {
      getNextPage(k) {
        this.getPayHistory(k);
      },
      checkStatus(data) {
        this.loading = true;
        axios
          .post("/data_update_request/client/callback-autocredit", {
            request_id: data,
          })
          .then((res) => {
            // this.getPayHistory();
            // this.check_payment_status();
          })
          .catch((err) => {

		  })
          .finally(() => {
			this.$emit('fetch');
            this.getPayHistory();
            this.loading = false;
          });
      },
      getPayCode(response) {
        if (response && response.status) {
          return response.payment_code;
        }
        return null;
      },
      closeMe() {
        this.my_modal.hide("pay_history");
      },
      getPayHistory(url = false) {
        this.loading = true;
        let uri = url ? url : this.route("data_update_request.client.pay_history");
        axios
          .post(uri, { filters: this.filters })
          .then((res) => {
            this.history = res.data.data;
            // console.log(this.records)
          })
          .catch((err) => {})
          .finally(() => {
            this.loading = false;
          });
      },
    },
    mounted() {
      this.getPayHistory();
    },
  };
  </script>

  <style>
  .tyle {
    height: 18px !important;
    width: 18px !important;
  }
  .b {
    font-size: 18px !important;
  }
  .h6 {
    line-height: 23px !important;
  }
  </style>


