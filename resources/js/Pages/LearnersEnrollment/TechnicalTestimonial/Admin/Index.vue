<template>
    <div>
        <div class="row">
            <VueElementLoading :active="loading || analyticsLoading" spinner="line-scale" color="var(--primary)" />
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-header-tab card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
                            Technical School Testimonial

                            <span class="position-absolute" style="right: 1%">
                                <a :href="`/learners_enrollment/technical/admin/print-tech-testimonial/${filters.sessTermId}/${filters.school_id}`"
                                    target="_blank" class="btn btn-warning" @click="printBulk()">
                                    <i class="fa fa-print"></i> Print Testimonial
                                </a>

                                <button class="btn btn-info ml-2" style="right: 1%" @click="showDateModal()">
                                    <i class="fa fa-calendar"></i> Set Testimonial Date
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3 px-4 my-4">
                            <!-- <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Admissions</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.admission_id"
                                        @change="fetchCertificateDate">
                                        <option value="">--select Admission--</option>
                                        <option v-for="adm in admissions" :value="adm.id" :key="adm.id">
                                            {{ adm.session && adm.session.session_name + " " + adm.apptype.apptype_name
                                            + " " + adm.admission_name }}
                                        </option>
                                    </select>
                                </div>
                            </div> -->
                            <div class="col-md-3 mb-2 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Session Term</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.sessTermId" @change="getAllCEAdmission(filters.sessTermId)">
                                        <option value="">--select--</option>
                                        <option v-for="item in session_term" :key="item.id" :value="item.id">
                                            {{ item.session_name }} {{ item.term_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Filter By Admissions</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.admission_id" >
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
                                        <span class="input-group-text">LGA</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.lga"
                                        @change="getSchools">
                                        <option value="">-- choose one --</option>
                                        <option v-for="(lg, index) in lgas" :key="index" :value="lg.id">
                                            {{ lg.lganame }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">School Cat.</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.school_category"
                                        @change="getSchools">
                                        <option value="">-- choose type --</option>
                                        <option value="public">Public</option>
                                        <!-- <option value="aprivate">Approved Private</option> -->
                                        <!-- <option value="uprivate">U.Private</option> -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">School Type</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.school_type" @change="
                                        getSchools
                                    ">
                                        <option value="">-- choose type --</option>
                                        <option v-for="(typ, index) in school_type" :key="index" :value="typ.id">
                                            {{ typ.type }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" v-if="getSchoolLoading == true"><i
                                                class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                        <span class="input-group-text" v-else>School</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="filters.school_id">
                                        <option value="">-- select school --</option>
                                        <option v-for="school in schools" :value="school.id" :key="school.id">
                                            {{ school.school_name }} - ({{ school.school_code }})
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Search</span>
                                    </div>
                                    <input type="text" v-model="filters.search" class="form-control"
                                        placeholder="Search by name or ID" />
                                </div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <button class="btn btn-alternate" @click="getRecords(filters)">Fetch</button>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="alert alert-warning" v-if="errorMessage">{{ errorMessage }}</div>
                            <div class="table-responsive-sm" v-if="students_data.data && students_data.data.length > 0">
                                <table class="table table-bordered table-striped table-hover m-2" id="printMe">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Learner Details</th>
                                            <th>Registered</th>
                                            <th>Printed</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(student, index) in students_data.data" :key="student.id">
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-wrapper">
                                                        <div class="widget-content-left mr-3">
                                                            <img width="42" height="50" :src="student.user.image" alt=""
                                                                class="rounded" />
                                                        </div>
                                                        <div class="widget-content-left">
                                                            <div class="widget-heading">
                                                                {{
                                                                student.user.lname +
                                                                " " +
                                                                student.user.fname +
                                                                " " +
                                                                student.user.mname
                                                                }}
                                                            </div>
                                                            <div class="widget-subheading">
                                                                {{ student.user.sex }}<br />
                                                                {{ student.user.dob }}
                                                            </div>
                                                        </div>
                                                        <div class="widget-content-right">
                                                            <div class="badge badge-danger">
                                                                {{ student.user.userid }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- <span
                                                    :class="`badge badge-pill ${student.is_registered && student.is_registered == 'yes' ? 'badge-success' : 'badge-danger'}`">
                                                    {{ student.is_registered && student.is_registered == 'yes' ? 'Yes' :
                                                    'No' }}
                                                </span> -->
                                                <span
                                                    :class="`badge badge-pill ${student.is_registered && student.is_registered == 'yes' ? 'badge-success' : 'badge-danger'}`">
                                                    {{ student.is_registered && student.is_registered == 'yes' ? 'Yes' :
                                                    'No' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    :class="`badge badge-pill ${student.is_printed && student.is_printed == 'yes' ? 'badge-alternate' : 'badge-danger'}`">
                                                    {{ student.is_printed && student.is_printed == 'yes' ? 'Yes' :
                                                    'No' }}
                                                </span>
                                            </td>
                                            <td>
                                                <!-- v-if="has_permission('fslc.print_certificate')" -->
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
                                                        right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div>
                                                            <a :href="`/learners_enrollment/technical/admin/print-tech-testimonial/${filters.sessTermId}/${filters.school_id}/${student.user.id}/${student.id}`"
                                                                type="button" tabindex="0" class="dropdown-item"
                                                                target="_blank">
                                                                <i class="fa fa-print mr-3"></i>
                                                                <span>Print</span>
                                                            </a>
                                                            <!-- <button type="button" v-else tabindex="0"
                                                                class="dropdown-item">
                                                                <i class="fa fa-print mr-3"></i>
                                                            </button> -->

                                                        </div>
                                                    </b-dropdown>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="alert alert-danger" v-else-if="!errorMessage">
                                No student records found. Use the filter to query the needed data.
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <pagination :links="students_data.links" v-on:fetchDataFrom="getNextPage($event)" />
                    </div>
                </div>
            </div>
        </div>
        <!-- Date Input Modal -->
        <b-modal id="set-testimonial-date" size="md" hide-footer title="Set Certificate Date">
            <div class="form-group">
                <label for="testimonial">Certificate Date</label>
                <input type="date" id="testimonial" v-model="testimonial" class="form-control" required />
            </div>
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-danger btn-sm mr-2" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" @click="saveTestimonialDate">Confirm</button>
            </div>
        </b-modal>
    </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh, faSearch } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import axios from "axios";
import toastr from 'toastr'

library.add(faTh, faSearch);

export default {
    components: {
        PageTitle,
        VueElementLoading,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Technical Schools Registered Students",
            subheading: ".",
            icon: "pe-7s-plane icon-gradient bg-tempting-azure",
            loading: false,
            getSchoolLoading: false,
            loading_text: "",
            analyticsLoading: false,
            filters: {
                lga: "",
                school_category: "",
                school_id: "",
                search: "",
                fetch_type: "paginated",
                sessTermId: "",
                admission_id: "",
                session_id: ""
            },
            lgas: [],
            students_data: { data: [], links: [] },
            current_data: {},
            errorMessage: null,
            schools: {},
            school_type: {},
            testimonial: "",
            session_term: [],
            admissions:[],
        };
    },
    methods: {
        getAllCEAdmission(sessionTermId) {
            this.loading = true;
            axios
                .get(
                    route(
                        "learners_enrollment.technical_screening_test.admin.setup.get_all_paginated_admission",
                        { fetch_type: "non-paginated", sessionTermId }
                    )
                )
                .then((res) => {
                    this.admissions = res.data.data;
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },
        fetchMoestLgas() {
            axios.get(this.route("api.get_moest_lga"))
                .then((res) => {
                    this.lgas = res.data || [];
                })
                .catch((err) => {
                    console.error("Error fetching LGAs:", err);
                });
        },
        getSchoolType() {
            var url = this.route('core.structure.school.type')
            axios
                .get(url)
                .then((res) => {
                    // this.school_type = res.data.data
                    this.school_type = res.data.data.filter(school_type => school_type.id === 5);
                })
                .catch((err) => { })
        },
        getSchools() {
            this.filters.school_id = ''
            this.getSchoolLoading = true;
            var url = this.route('core.structure.school.get')
            axios
                .post(url, { filters: this.filters })
                .then((res) => {
                    this.schools = res.data.data
                })
                .catch((err) => { })
                .finally(() => { this.getSchoolLoading = false })
        },
       
        getNextPage(url) {
            this.getAllStudents(this.filters, url);
        },
        getAllStudents(filters = null, url = false) {
            this.loading = true;
            this.loading_text = "Fetching Registered Students please wait...";
            let uri = url || this.route("learners_enrollment.technical.admin.get_eligible_learners_technical");

            return axios.post(uri, { filters })
                .then((res) => {
                    if (res.data.status) {
                        this.errorMessage = null;
                        this.students_data = res.data.data;
                    } else {
                        this.students_data = { data: [], links: [] };
                        this.errorMessage = res.data.message || "No data available";
                    }
                })
                .catch((err) => {
                    console.error("Error fetching students:", err);
                    this.students_data = { data: [], links: [] };
                    this.errorMessage = "An error occurred while fetching data";
                })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },
        getSessionTerm() {
            let url = this.route("api.get_session_term");
            axios.get(url).then((res) => {
                this.session_term = res.data.data;
                let sessTerm = res.data.data.find((el) => el.status == "active");
                this.activeTerm = sessTerm;
                this.filters.sessTermId = sessTerm.id;
                this.getAllCEAdmission(this.filters.sessTermId)

            });
        },
        getRecords(filters) {
            this.getAllStudents(filters);
        },
        setCurrent(student) {
            this.current_data = student;
        },

        fetchCertificateDate() {
            if (!this.filters.sessTermId) {
                this.testimonial = "";
                return;
            }
            axios
                .get(`/learners_enrollment/technical/admin/get-testimonial-date/${this.filters.sessTermId}`
                )
                .then((response) => {
                    if (response.data && response.data.testimonial_date) {
                        this.testimonial = response.data.testimonial_date; 
                    } else {
                        this.testimonial = "";
                    }
                })
                .catch((error) => {
                    console.error("Error fetching testimonial date:", error.response?.data || error.message);
                    toastr.error(
                        "Failed to fetch testimonial date: " +
                        (error.response?.data?.message || error.message)
                    );
                    this.testimonial = "";
                });
        },
        showDateModal() {
            this.fetchCertificateDate();
            this.$bvModal.show("set-testimonial-date");
        },
        closeMe() {
            this.$bvModal.hide("set-testimonial-date");
        },
        saveTestimonialDate() {
            this.loading = true;
            if (!this.testimonial) {
                toastr.error("Please select a testimonial date");
                this.loading = false;
                return;
            }

            const dateParts = this.testimonial.split("-");
            if (dateParts.length !== 3) {
                toastr.error("Please select a valid date");
                this.loading = false;
                return;
            }

            const [year, month, day] = dateParts;
            const date = new Date(`${year}-${month}-${day}`);
            if (isNaN(date.getTime())) {
                toastr.error("Invalid date");
                this.loading = false;
                return;
            }

            const testimonialISO = this.testimonial;

            axios
                .post(
                    "/learners_enrollment/technical/admin/generate-testimonial-date",
                    {
                        session_term_id: this.filters.sessTermId,
                        testimonial_date: testimonialISO,
                    }
                )
                .then((response) => {
                    console.log("Save testimonial date response:", response.data);
                    if (response.data.success) {
                        this.testimonial = response.data.testimonial_date; 
                        toastr.success("Certificate date saved successfully!");
                        this.$bvModal.hide("set-testimonial-date");
                    } else {
                        toastr.error(
                            response.data.message || "Failed to save testimonial date"
                        );
                    }
                })
                .catch((error) => {
                    console.error("Error saving testimonial date:", error.response?.data || error.message);
                    toastr.error(
                        "Failed to save testimonial date: " +
                        (error.response?.data?.message || error.message)
                    );
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        
    },
    mounted() {
        this.fetchMoestLgas();
        this.getSchoolType()
        this.getSessionTerm()
    },
};
</script>

<style scoped>
.mySpin {
    display: none;
}

.hover-style:hover {
    color: black !important;
    background-color: rgba(0, 128, 0, 0.765) !important;
}

.pointer {
    cursor: pointer !important;
}

.underline:hover {
    text-decoration: underline !important;
}

.card {
    width: 100%;
}

.btn-sm {
    max-width: 70px;
}
</style>
