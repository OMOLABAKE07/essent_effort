<template>
    <div>
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span class="text-primary">Today</span>
                                <span class="widget-numbers text-dark">
                                    <h5>{{ today.total | adenumberlize }}</h5>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span class="text-primary">This Week</span>
                                <span class="widget-numbers text-dark">
                                    <h5>{{ this_week.total | adenumberlize }}</h5>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span class="text-primary">This Month</span>
                                <span class="widget-numbers text-dark">
                                    <h5>{{ this_month.total | adenumberlize }}</h5>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="widget-chart-content">
                        <div class="widget-chart-flex">
                            <div class="widget-title">
                                <span class="text-primary">This Year</span>
                                <span class="widget-numbers text-dark">
                                    <h5>{{ this.this_year.total | adenumberlize }}</h5>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header-tab card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
                            All Transactions
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="row mb-3 px-4 my-4">
                                <div class="col-md-3 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Session</span>
                                        </div>
                                        <select class="form-control custom-select" v-model="filters.session">
                                            <option value="">-- choose one --</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">From</span>
                                        </div>
                                        <input type="date" v-model="filters.from_date" class="form-control" id="" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">To</span>
                                        </div>
                                        <input type="date" v-model="filters.to_date" class="form-control" id="" />
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Status</span>
                                        </div>
                                        <select class="form-control custom-select" v-model="filters.status">
                                            <option value="">-- choose one --</option>
                                            <option value="APPROVED">Approved</option>
                                            <option value="OTHERS">Not Approved</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Search Name</span>
                                        </div>
                                        <input type="text" v-model="filters.search" class="form-control" id="" />
                                        <div class="input-group-append">
                                            <button class="input-group-textbtn btn-sm btn-primary"
                                                @click="getPaginatedTransactions(filters); loadAnalytics()">
                                                Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                <div class="table-responsive-sm">
                                    <table class="align-middle  table table-bordered table-striped table-hover m-2">
                                        <thead>
                                            <tr>
                                                <th width="">#</th>
                                                <th width="">Batch ID</th>
                                                <th width="">Transaction ID</th>
                                                <th width="">Pay Code</th>
                                                <th width="">Pay Description</th>
                                                <th width="">Amount (₦)</th>
                                                <th width="">Payer Details</th>
                                                <th width="">Pay For</th>
                                                <th width="">Transaction Date</th>
                                                <th width="">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(trans, index) in transactions.data" :key="index">
                                                <td>{{ index + 1 }}</td>
                                                <td>{{ trans.batch_id }}</td>
                                                <td>{{ trans.transaction_reference_id }}</td>
                                                <td>{{ trans.ogun_pay_code }}</td>
                                                <td> {{ trans.payment_schedule.session.session_name }} {{
                                                    trans.payment_schedule.payment_name.name }}</td>
                                                <td :class="{
                                                    'text-success': trans.status == 'approved',
                                                    'text-danger': trans.status != 'approved',
                                                }">{{ trans.amount_paid | adenumberlize }}
                                                </td>
                                                <td>{{ trans.payer.lname + " " + trans.payer.fname + " " + trans.payer.mname
                                                }}
                                                </td>
                                                <td>{{ trans.pay_for.lname + " " + trans.pay_for.fname + " " +
                                                    trans.pay_for.mname }}
                                                </td>
                                                <td>{{ trans.transaction_date | moment("dddd, MMMM Do YYYY, h:mm:ss a") }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer table-responsive">
                        <pagination :links="transactions.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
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
        }
    },

    props: {},
    methods: {
        SelecteCurrent(cur) {
            this.current = cur;
        },

        getPaginatedTransactions(filters = null, url = false) {
            this.loading = true;
            this.loading_text = "Fetching all transaction. please wait..."
            let uri = url ? url : this.route("revenue_manager.admin.report.get_all_transaction");
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    if (res.data.status) {
                        this.transactions = res.data.data;
                    }
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = ""
                });
        },

        today_transactions(filters = null) {
            axios
                .post(route("revenue_manager.admin.report.today"), { filters: filters })
                .then((res) => {
                    if (res.data.status) {
                        this.today = res.data.data;
                    }
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },
        this_week_transactions(filters = null) {
            axios
                .post(route("revenue_manager.admin.report.this_week"), { filters: filters })
                .then((res) => {
                    if (res.data.status) {
                        this.this_week = res.data.data;
                    }
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },
        this_month_transactions(filters = null) {
            axios
                .post(route("revenue_manager.admin.report.this_month"), { filters: filters })
                .then((res) => {
                    if (res.data.status) {
                        this.this_month = res.data.data;
                    }
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },
        this_year_transactions(filters = null) {
            axios
                .post(route("revenue_manager.admin.report.this_year"), { filters: filters })
                .then((res) => {
                    if (res.data.status) {
                        this.this_year = res.data.data;
                    }
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },

        getNextPage(k) {
            this.getPaginatedTransactions(this.filters, k)
        },

        loadAnalytics() {
            this.today_transactions(this.filters);
            this.this_week_transactions(this.filters);
            this.this_month_transactions(this.filters);
            this.this_year_transactions(this.filters);
        }
    },
    mounted() {

    },
    created() {
        this.getPaginatedTransactions();
        this.loadAnalytics();
    }
};
</script>
<style scoped></style>
