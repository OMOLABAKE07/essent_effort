<template>
  <div>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header-tab card-header">
            <div
              class="card-header-title font-size-lg text-capitalize font-weight-normal"
            >
              <i
                class="header-icon lnr-apartment mr-3 text-muted opacity-6"
              ></i>
              All Transactions
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="row mb-3 px-4 my-4">
                <div class="col-md-4 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session"
                    >
                      <option value="">-- choose one --</option>
                      <option v-for="s in sessions" :value="s.id" :key="s.id">
                        {{ s.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">From</span>
                    </div>
                    <input
                      type="date"
                      v-model="filters.from_date"
                      class="form-control"
                      id=""
                    />
                    <div class="input-group-append">
                      <span class="input-group-text">To</span>
                    </div>
                    <input
                      type="date"
                      v-model="filters.to_date"
                      class="form-control"
                      id=""
                    />
                  </div>
                </div>

                <div class="col-md-2 mb-3">
                  <div class="input-group">
                    <div class="input-group-append">
                      <button
                        class="input-group-textbtn btn-lg btn-primary"
                        @click="getPaginatedTransactions(filters)"
                      >
                        Search
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm">
                  <table
                    class="align-middle table table-bordered table-striped table-hover m-2"
                  >
                    <thead>
                      <tr>
                        <th width="">#</th>
                        <th width="">Payment Name</th>
                        <th width="">Payment Code</th>
                        <th width="">No. Of Transaction</th>
                        <th width="">No. Of Trans. Batch</th>
                        <th width="">Amount (₦)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(trans, index) in transactions.trans_list"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>{{ trans.name }}</td>
                        <td>{{ trans.code }}</td>
                        <td>{{ trans.tot_transaction | adenumberlize }}</td>
                        <td>{{ trans.tot_batch | adenumberlize }}</td>
                        <td>{{ trans.tot_amount | adenumberlize }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";

import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
// import TransDetails from "./Partials/TransDetails";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import swal from "sweetalert";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    VueElementLoading,
    Pagination,
  },
  data() {
    return {
      transactions: {},
      analytics_loading: false,
      loading: false,
      loading_text: "",
      filters: {},
      today: {},
      this_week: {},
      this_month: {},
      this_year: {},
      sessions: {},
    };
  },

  props: {},
  methods: {
    SelecteCurrent(cur) {
      this.current = cur;
    },
    getAllSessions() {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      axios
        .get(route("core.structure.calendar.session.index"))
        .then((res) => {
          console.log(res);
          this.sessions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getPaginatedTransactions(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching all transaction. please wait...";
      let uri = url
        ? url
        : this.route("revenue_manager.admin.report.payhead_report");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.transactions = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getNextPage(k) {
      this.getPaginatedTransactions(this.filters, k);
    },
  },
  mounted() {
    this.getAllSessions();
  },
  created() {
    this.getPaginatedTransactions();
  },
};
</script>
<style scoped></style>
