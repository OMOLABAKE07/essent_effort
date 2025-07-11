

<template>
  <div class="main-card card">
    <div class="card mb-4">
      <div class="card-body">
        <!-- <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
                text="Running transaction requery..."
            /> -->
        <div class="alert alert-info">
          <p class="h6">
            If you have a Decline Transaction for which account has been
            debited, click on the Check Status from the Action Menu to auto
            update your transaction. The status will be automatically updated as
            APPROVED if the transaction is found successful. Otherwise, check
            with your Bank
          </p>

          <p style="margin-top: 33px" class="h5" v-if="filter_id">
            <span v-if="applicant_props">
              Currently viewing Only {{ applicant_props.lname }}
              {{ applicant_props.fname }}
              {{ applicant_props.mname }} Transaction histories.
            </span>
            <span v-else>
              Currently viewing Transaction histories for a slot you created.
            </span>
            <button
              type="button"
              @click="reset()"
              class="btn btn-success btn-lg"
            >
              Click to view all
            </button>
          </p>
        </div>
        <div class="row" v-if="!filter_id">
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
                <option value="skoolpay">SkoolPay</option>
                <option value="bpms">BPMS</option>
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
              <input
                type="text"
                class="form-control"
                v-model="filters.transaction_reference_id"
                @keyup="fetchPayHistory()"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="scroll-area-lg">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        text="Running transaction requery..."
      />
      <table
        class="table table-sm table-responsive-sm table-striped table-bordered table-hover"
      >
        <thead>
          <tr>
            <th width="5%">#</th>
            <th width="15%">Transaction ID</th>
            <th width="15%">Payment Code</th>
            <th width="15%">Amount (₦)</th>
            <th width="15%">Paid (₦)</th>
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
            <td>{{ Number(his.amount_paid).toLocaleString() }}</td>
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
                        his.status != 'approved' &&
                        his.payment_schedule.payment_gateway.gateway_slug ==
                          'ticrms'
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
                    <button
                      type="button"
                      v-if="
                        his.status != 'approved' &&
                        his.payment_schedule.payment_gateway.gateway_slug ==
                          'skoolpay'
                      "
                      tabindex="0"
                      class="dropdown-item"
                      @click="checkStatusAutocredit(his.id)"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                      ></i>
                      <span>Check Status </span>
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
  props: ["my_modal", "admission_id", "filter_id", "applicant_props"],

  data() {
    return {
      loading: false,
      loading: false,
      history: {},
      currentLink: false,
      filters: {},
    };
  },

  methods: {
    getNextPage(k) {
      this.currentLink = k;
      this.fetchPayHistory(this.currentLink);
    },
    fetchPayHistory(url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route(
            "admission.transfer_placement.transactions.fetch_all_payment_private_history"
          );
      let singleTransaction = false;
      let transactionable_id = "";
      if (this.filter_id != null) {
        singleTransaction = true;
        transactionable_id = this.filter_id;
      } else {
        singleTransaction = false;
        transactionable_id = "";
      }
      axios
        .post(uri, {
          admission_id: this.admission_id,
          filters: this.filters,
          singleTransaction,
          transactionable_id,
        })
        .then((res) => {
          this.history = res.data.history;
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    reset() {
      this.filter_id = null;
      this.applicant_props = null;
      this.fetchPayHistory();
    },

    checkStatusAutocredit(data) {
      this.loading = true;
      axios
        .post(
          "/admission/transfer_placement/transactions/pay/callback-autocredit",
          { request_id: data, modal_histories: true }
        )
        .then((res) => {
          this.fetchPayHistory(this.currentLink);
          this.$emit("historyUpdated");
        })
        .catch((err) => {
          if (err.response.status == 400) {
            return toastr.error(err.response.data);
          }
          toastr.error("Something went wrong");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    checkStatus(data) {
      this.loading = true;
      axios
        .post("/admission/transfer_placement/transactions/callback_home", {
          request_id: data,
        })
        .then((res) => {
          this.fetchPayHistory();
        })
        .catch((err) => {
          if (err.response.status == 400) {
            return toastr.error(err.response.data);
          }
          toastr.error("Something went wrong");
        })
        .finally(() => {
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
      this.my_modal.hide("transaction_history");
    },
  },
  mounted() {
    this.fetchPayHistory();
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