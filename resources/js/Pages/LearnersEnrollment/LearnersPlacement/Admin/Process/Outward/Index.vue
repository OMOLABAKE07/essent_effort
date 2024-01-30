<template>
    <transition name="fade" mode="out-in">
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="row">
                    <VueElementLoading :active="analyticsLoading" spinner="line-scale" color="var(--primary)" />

                    <div class="col-md-4">
                        <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-left fsize-1 mb-3">
                                        <div class="text-muted text-center opacity-6">
                                            <strong class="text-dark h4">Catchment</strong>
                                        </div>
                                    </div>

                                    <div class="text-center click-me" @click="$bvModal.show('show_schools')">
                                        <h1>{{ analytics.attached_count }}</h1>
                                    </div>
                                    <div class="widget-content-left fsize-1">
                                        <div class="text-muted text-center opacity-6">
                                            <span class="text-dark">
                                                <strong>School </strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
                            <div class="widget-content p-0 w-100">
                                <div class="widget-content-outer">
                                    <div class="widget-content-left fsize-1 mb-3">
                                        <div class="text-muted text-center opacity-6">
                                            <strong class="text-dark h4">Placement Quota</strong>
                                        </div>
                                    </div>
                                    <span class="text-dark">Placement: ({{
                                        analytics.total_placed.toLocaleString()
                                    }})</span>
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left pr-2 fsize-1">
                                            <div class="widget-numbers mt-0 fsize-3 text-success">
                                                {{ analytics.percentage }}%
                                            </div>
                                        </div>
                                        <div class="widget-content-right w-100">
                                            <div class="progress-bar-xs progress">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    :aria-valuenow="analytics.percentage + '%'" aria-valuemin="0"
                                                    aria-valuemax="100" :style="'width:' + analytics.percentage + '%'">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget-content-left fsize-1">
                                        <div class="text-muted opacity-6">
                                            <span class="text-dark">
                                                <strong>Quota: ({{
                                                    Number(
                                                        analytics.school_quota_given
                                                    ).toLocaleString()
                                                }})</strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card card-sm widget-chart widget-chart2 text-left py-5">
                            <div class="widget-chart-content">
                                <div class="widget-chart-flex">
                                    <div class="widget-title text-center">
                                        <strong class="text-dark my-3 h4">Placement</strong>
                                        <h1>
                                            {{ Number(analytics.total_placed).toLocaleString() }}
                                        </h1>
                                    </div>
                                    <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                        <span class="h4">Male -
                                            <span class="ml-3 text-right text-danger" style="font-weight: 500">{{
                                                analytics.male.toLocaleString() }}</span></span><br />
                                        <span class="h4">Female -
                                            <span class="ml-3 text-right text-danger" style="font-weight: 500">{{
                                                analytics.female.toLocaleString() }}</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Outgoing Placement
                        <div class="ml-auto">
                            <button class="btn-sm btn btn-info mr-2" @click="downloadCsv()">
                                <i class="fa fa-download"></i>
                                Download CSV
                            </button>
                            <button class="btn-sm btn btn-primary" @click="print()">
                                <i class="fa fa-print"></i>
                                Print List
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Admissions filter</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.admission_id"
                                        @change="getRecords(filters)">
                                        <option value="">--select Admission--</option>
                                        <option v-for="adm in admissions" :value="adm.id" :key="adm.id">
                                            {{
                                                adm.session &&
                                                adm.session.session_name +
                                                " " +
                                                adm.apptype.apptype_name +
                                                " " +
                                                adm.admission_name
                                            }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Placement Status</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.placed_status"
                                        @change="getRecords(filters)">
                                        <option value="">--select Admission--</option>
                                        <option value="placed">Placed</option>
                                        <option value="unplaced">Unplaced</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">LIN</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="filters.search" />
                                    <div class="input-group-append">
                                        <button type="button" @click="getEligibleLearnerForPlacement(filters)"
                                            class="btn btn-primary btn-sm">
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale"
                                color="var(--primary)" />
                            <div class="col-md-12">
                                <div class="alert alert-success" v-if="school_admission.apply_status == 'active'">
                                    The selected placement batch is open for Learners placement.
                                    Use the action button at the front of each learner to place
                                    the learner to school.
                                </div>
                                <div class="alert alert-danger" v-if="school_admission.apply_status == 'inactive'">
                                    Sorry! The selected placement batch is Currently Close for
                                    Learners Placement
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive-sm" v-if="placable_learners.data && placable_learners.data.length > 0
                                    ">
                                    <table class="table table-sm table-bordered table-hover"
                                        v-if="school_admission.admission_sch_eligible">
                                        <thead>
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="30%">Learner's Info.</th>
                                                <th width="40%">School Placed</th>
                                                <th width="20%">Placement Type</th>
                                                <th width="5%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(plc, index) in placable_learners.data" :key="index">
                                                <td>{{ index + 1 }}</td>
                                                <td>
                                                    <div class="widget-content p-0">
                                                        <div class="widget-content-wrapper">
                                                            <div class="widget-content-left mr-3">
                                                                <img width="42" height="50" :src="plc.user.image" alt=""
                                                                    class="rounded" />
                                                            </div>
                                                            <div class="widget-content-left">
                                                                <div class="widget-heading">
                                                                    {{
                                                                        plc.user.lname +
                                                                        " " +
                                                                        plc.user.fname +
                                                                        " " +
                                                                        plc.user.mname
                                                                    }}
                                                                </div>
                                                                <div class="widget-subheading">
                                                                    {{ plc.user.sex }}<br />
                                                                    {{ plc.user.dob }}
                                                                </div>
                                                            </div>
                                                            <div class="widget-content-right">
                                                                <div class="badge badge-danger">
                                                                    {{ plc.user.userid }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="alert alert-success" v-if="plc.school_placed">
                                                        <b>Placed to: </b>{{ plc.school_name + " " + plc.school_code }}
                                                    </div>
                                                    <div class="alert alert-danger" v-else>
                                                        Learner is yet to be placed
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="alert alert-info">
                                                        {{
                                                            plc.apptype_name
                                                            ? "This learner was placed through " +
                                                            plc.apptype_name
                                                            : "-"
                                                        }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-actions-pane-right actions-icon-btn">
                                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
                                                            right>
                                                            <span slot="button-content">
                                                                <font-awesome-icon icon="th" />
                                                            </span>
                                                            <button type="button" tabindex="0" class="dropdown-item" v-if="school_admission.apply_status == 'active' &&
                                                                    plc.school_placed < 1
                                                                    " @click="
            setSelectedItem({ plc, school_admission });
        $bvModal.show('place_learner');
        ">
                                                                <i class="dropdown-icon lnr-inbox"></i>
                                                                <span>Place to Schools</span>
                                                            </button>
                                                        </b-dropdown>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="alert alert-danger" v-else>
                                        <h5 class="text-center">
                                            Your School is not Eligible for Placement Registration,
                                            Please Contact the Ministry for more information.
                                        </h5>
                                    </div>
                                </div>
                                <vue-easy-print tableShow ref="easyPrint" v-if="placable_learners_print.length">
                                    <table class="table table-sm table-bordered table-hover"
                                        v-if="school_admission.admission_sch_eligible">
                                        <thead>
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="30%">Learner's Info.</th>
                                                <th width="40%">School Placed</th>
                                                <th width="20%">Placement Type</th>
                                                <th width="5%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(plc, index) in placable_learners_print" :key="index">
                                                <td>{{ index + 1 }}</td>
                                                <td>
                                                    <div class="widget-content p-0">
                                                        <div class="widget-content-wrapper">
                                                            <div class="widget-content-left mr-3">
                                                                <img width="42" height="50" :src="plc.user.image" alt=""
                                                                    class="rounded" />
                                                            </div>
                                                            <div class="widget-content-left">
                                                                <div class="widget-heading">
                                                                    {{
                                                                        plc.user.lname +
                                                                        " " +
                                                                        plc.user.fname +
                                                                        " " +
                                                                        plc.user.mname
                                                                    }}
                                                                </div>
                                                                <div class="widget-subheading">
                                                                    {{ plc.user.sex }}<br />
                                                                    {{ plc.user.dob }}
                                                                </div>
                                                            </div>
                                                            <div class="widget-content-right">
                                                                <div class="badge badge-danger">
                                                                    {{ plc.user.userid }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="alert alert-success" v-if="plc.school_placed">
                                                        <b>Placed to: </b>{{ plc.school_name + " " + plc.school_code }}
                                                    </div>
                                                    <div class="alert alert-danger" v-else>
                                                        Learner is yet to be placed
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="alert alert-info">
                                                        {{
                                                            plc.apptype_name
                                                            ? "This learner was placed through " +
                                                            plc.apptype_name
                                                            : "-"
                                                        }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-actions-pane-right actions-icon-btn">
                                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
                                                            right>
                                                            <span slot="button-content">
                                                                <font-awesome-icon icon="th" />
                                                            </span>
                                                            <button type="button" tabindex="0" class="dropdown-item" v-if="school_admission.apply_status == 'active' &&
                                                                    plc.school_placed < 1
                                                                    " @click="
            setSelectedItem({ plc, school_admission });
        $bvModal.show('place_learner');
        ">
                                                                <i class="dropdown-icon lnr-inbox"></i>
                                                                <span>Place to Schools</span>
                                                            </button>
                                                        </b-dropdown>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </vue-easy-print>
                                <div class="alert alert-danger" v-else>
                                    <h5 class="text-center">
                                        Your School is not Eligible for Placement Registration,
                                        Please Contact the Ministry for more information.
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer" v-if="school_admission.admission_sch_eligible">
                        <pagination :links="placable_learners.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div>
                </div>
            </div>
            <b-modal id="place_learner" size="xl" hide-footer title="Place Learner to schools">
                <PlaceLearner :my_modal="$bvModal" :current="slected_data"
                    @learner-placed="getEligibleLearnerForPlacement(filters)" />
            </b-modal>

            <b-modal id="show_schools" size="lg" hide-footer title="Schools">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="40%">School Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(dt, index) in analytics.all_schools" :key="index">
                            <td class="text-muted">{{ index + 1 }}</td>
                            <td>
                                <div class="widget-content p-0">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left mr-3">
                                            <img width="42" height="50" :src="dt.school_logo" alt="" class="rounded" />
                                        </div>
                                        <div class="widget-content-left">
                                            <div class="widget-heading">
                                                {{ dt.school_name }} {{ dt.lganame }}
                                            </div>
                                            <div class="widget-subheading">
                                                {{ dt.type }} ({{ dt.school_category }})
                                            </div>
                                            <div class="widget-subheading" v-if="dt.school_category == 'private'"></div>
                                        </div>
                                        <div class="widget-content-right">
                                            <div class="badge badge-danger" v-if="dt.school_code">
                                                {{ dt.school_code }}
                                            </div>
                                            <br />
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </b-modal>
        </div>
    </transition>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import PlaceLearner from "./Partials/PlaceLeaner";
import vueEasyPrint from "vue-easy-print";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    props: {},
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        Pagination,
        PlaceLearner,
        vueEasyPrint,
    },
    data() {
        return {
            loading: false,
            loading_text: "",
            filters: {},
            admissions: {},
            placable_learners: {},
            school_admission: {},
            slected_data: {},
            analytics: {},
            analyticsLoading: false,
            placable_learners_print: []
        };
    },

    methods: {
        print() {
            this.loading_text = "Fetching Eligible Learner for placement";
            ("Fetching all eligble Learners for your school please wait...");
            let uri = this.route(
                "learners_enrollment.learner_placement.admin.process.get_eligible_learners",
                { fetch_type: "non-paginated" }
            );
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.loading = true;
                    this.placable_learners_print = res.data.data;
                    this.loading = false;
                    this.$refs.easyPrint.print();
                    //   this.placable_learners = res.data.data;
                    //   this.school_admission = res.data.admission;
                })
                .catch((err) => {
                    this.loading = false;
                    // console.log(err);
                })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },
        downloadCsv() {
            this.loading = true;
            this.loading_text = "Downloading students please wait..";
            axios({
                url: route(
                    "learners_enrollment.learner_placement.admin.process.downlodcsv"
                ),
                method: "post",
                responseType: "blob",
                data: {
                    filters: this.filters,
                },
            })
                .then((response) => {
                    var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                    var fileLink = document.createElement("a");

                    fileLink.href = fileURL;

                    fileLink.setAttribute(
                        "download",

                        "School Quota Information.csv"
                    );
                    document.body.appendChild(fileLink);

                    fileLink.click();
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },
        setSelectedItem(d) {
            this.slected_data = d;
        },

        getAllNormalPlacememtAdmission() {
            this.loading = true;
            this.loading_text = "fetching Admissions please wait..";
            axios
                .get(
                    route(
                        "learners_enrollment.learner_placement.admin.setup.get_all_paginated_admission",
                        { fetch_type: "non-paginated" }
                    )
                )
                .then((res) => {
                    this.admissions = res.data.data;

                    var activeAdm = this.admissions.filter((ele) => {
                        return ele.status == "active";
                    });

                    this.filters.admission_id = activeAdm[0] && activeAdm[0].id;

                    this.getRecords();
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },

        getEligibleLearnerForPlacement(filters = null, url = false) {
            this.loading = true;
            this.loading_text = "Fetching Eligible Learner for placement";
            ("Fetching all eligble Learners for your school please wait...");
            let uri = url
                ? url
                : this.route(
                    "learners_enrollment.learner_placement.admin.process.get_eligible_learners"
                );
            axios
                .post(uri, { filters: filters })
                .then((res) => {

                    this.placable_learners = res.data.data;
                    this.school_admission = res.data.admission;
                })
                .catch((err) => {
                    this.loading = false;
                    // console.log(err);
                })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },

        getNextPage(k) {
            this.getEligibleLearnerForPlacement(this.filters, k);
        },

        getAnalytics(filters = null, url = false) {
            this.analyticsLoading = true;
            let uri = url
                ? url
                : this.route(
                    "learners_enrollment.learner_placement.admin.process.get_analytics",
                    { school_id: this.$page.props.auth.user.teacher.school_id }
                );
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.analytics = res.data.data;
                    this.analyticsLoading = false;
                })
                .catch((err) => {
                    this.analyticsLoading = false;
                })
                .finally(() => {
                    this.analyticsLoading = false;
                });
        },

        getRecords() {
            this.getEligibleLearnerForPlacement(this.filters);
            this.getAnalytics(this.filters);
        },
    },
    mounted() {
        this.getAllNormalPlacememtAdmission();
    },
};
</script>
