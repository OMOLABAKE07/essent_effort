<template>
    <div>
        <transition name="fade" mode="out-in">
            <div class="card">
                <div class="card-header">
                    Proccess Application for
                    {{
                        admission_data.admission &&
                        admission_data.admission.session.session_name +
                        " " +
                        admission_data.admission.apptype.apptype_name
                    }}
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="card mb-3 widget-chart widget-chart2 text-left">
                                <div class="widget-chart-content">
                                    <div class="widget-chart-flex">
                                        <div class="widget-title text-center">
                                            <span class="text-primary">Primary</span>
                                            <span class="widget-numbers text-dark"></span>
                                        </div>
                                        <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                            <span>Male -
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span><br />
                                            <span>Female
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-3 widget-chart widget-chart2 text-left">
                                <div class="widget-chart-content">
                                    <div class="widget-chart-flex">
                                        <div class="widget-title text-center">
                                            <span class="text-primary">Junior</span>
                                            <span class="widget-numbers text-dark"></span>
                                        </div>
                                        <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                            <span>Male
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span><br />
                                            <span>Female
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-3 widget-chart widget-chart2 text-left">
                                <div class="widget-chart-content">
                                    <div class="widget-chart-flex">
                                        <div class="widget-title text-center">
                                            <span class="text-primary">Senior</span>
                                            <span class="widget-numbers text-dark"></span>
                                        </div>
                                        <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                            <span>Male
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span><br />
                                            <span>Female
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-3 widget-chart widget-chart2 text-left">
                                <div class="widget-chart-content">
                                    <div class="widget-chart-flex">
                                        <div class="widget-title text-center">
                                            <span class="text-primary">Combined</span>
                                            <span class="widget-numbers text-dark"></span>
                                        </div>
                                        <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                            <span>Male
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span><br />
                                            <span>Female
                                                <span class="ml-3 text-right text-danger"
                                                    style="font-weight: 500; font-size: 12px"></span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Filter By Admissions</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.admission_id"
                                    @change="getAllApplicant(filters)">
                                    <option value="">--select session--</option>
                                    <option v-for="adm in admissions" :value="adm.id" :key="adm.id">
                                        {{
                                            adm.session.session_name +
                                            " " +
                                            adm.admission_name +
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
                                    <span class="input-group-text">Filter By Status</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.status"
                                    @change="
                                        getAllApplicant(filters);
                                    getAnalyticsReport();
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      ">
                                    <option value="">--select session--</option>
                                    <option value="approved">Approved</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Search</span>
                                </div>
                                <input type="text" class="form-control" v-model="filters.form_number"
                                    placeholder="By Name, form number, LIN" @change="getAllApplicant(filters)" />
                            </div>
                        </div>
                    </div>
                    <hr />

                    <div class="row">
                        <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale"
                            color="var(--primary)" />

                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th width="3%">#</th>
                                            <th width="5%">Registration No.</th>
                                            <th width="30%">Student Info.</th>
                                            <th width="25%">Prev. School</th>
                                            <th width="25%">School Choice 1</th>
                                            <th width="5%">Form Submit status</th>
                                            <th width="5%">Form Approval status</th>
                                            <th width="5%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(applicant, index) in applicants.data" :key="index">
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ applicant.form_number }}</td>
                                            <td>
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                            <img width="42" height="50" :src="applicant.user.image" alt=""
                                                                class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                <div class="badge badge-danger">
                                                                    {{ applicant.user.userid }}
                                                                </div>
                                                                <br />
                                                                {{
                                                                    applicant.user.lname +
                                                                    " " +
                                                                    applicant.user.fname +
                                                                    " " +
                                                                    applicant.user.mname
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{ applicant.user.sex }}<br />
                                                                <b class="text-dark">
                                                                    ({{ applicant.p_phone }}) </b><br />
                                                                {{ applicant.user.dob }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="alert alert-danger">
                                                    {{ applicant.prev_sch_name }}
                                                </div>
                                            </td>
                                            <td>{{ applicant.school_choice_one.school_name }}</td>
                                            <td>
                                                <div class="badge" :class="{
                                                    'badge-success':
                                                        applicant.form_submit_status == 'submitted',
                                                }">
                                                    {{ applicant.form_submit_status }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="badge" :class="{
                                                    'badge-success':
                                                        applicant.form_approve_status == 'approved',
                                                    'badge-warning':
                                                        applicant.form_approve_status == 'pending',
                                                }">
                                                    {{ applicant.form_approve_status }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div>
                                                            <button type="button" tabindex="0" class="dropdown-item"
                                                                v-if="applicant.form_approve_status != 'approved'"
                                                                @click="setSelectedItem(applicant); $bvModal.show('approve-application');">
                                                                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                                                <span>Approve Application</span>
                                                            </button>
                                                        </div>
                                                    </b-dropdown>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <pagination :links="applicants.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                </div>
            </div>
        </transition>

        <b-modal id="approve-application" size="xl" hide-footer :title="'Approve Application Form'">
            <ApproveApplication :my_modal="this.$bvModal" :applicant="selected_data"
                @applicant-form-approved="getAllApplicant(filters, last_url)" />
        </b-modal>
    </div>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import ApproveApplication from "./Partials/ApproveApplication";

import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
);

export default {
    components: {
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        Link,
        Pagination,
        ApproveApplication,
        VuePerfectScrollbar
    },

    data() {
        return {
            loading: false,
            loading_text: "",

            filters: {},
            admissions: {},
            admission_data: {},
            applicants: {},
            selected_data: {},
            last_url: "",
            settings: {
                // maxScrollbarLength: 60
            }
        };
    },
    methods: {
        getAllCEAdmission() {
            this.loading = true;
            this.loading_text = "fetching Admissions please wait..";
            axios
                .get(
                    route(
                        "learners_enrollment.screening_test.admin.setup.get_all_paginated_admission",
                        { fetch_type: "non-paginated" }
                    )
                )
                .then((res) => {
                    this.admissions = res.data.data;
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },
        getAllApplicant(filters = null, url = false) {
            this.loading = true;
            this.loading_text = "Fetching you applicantions record. Please wait... ";
            let uri = url
                ? url
                : route(
                    "learners_enrollment.screening_test.admin.manage.applicants_outside_state.get_all"
                );
            axios
                .post(uri, { filters: this.filters })
                .then((res) => {
                    this.applicants = res.data.data;
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },

        setSelectedItem(d) {
            this.selected_data = d;
        },
        getNextPage(k) {
            this.last_url = k;
            this.getAllApplicant(this.filters, this.last_url);
        },
    },

    mounted() {
        this.getAllCEAdmission();
        this.getAllApplicant();
    },
};
</script>

<style>
.scroll-area {
    position: relative;
    margin: auto;
    width: 400px;
    height: 300px;
}
</style>
