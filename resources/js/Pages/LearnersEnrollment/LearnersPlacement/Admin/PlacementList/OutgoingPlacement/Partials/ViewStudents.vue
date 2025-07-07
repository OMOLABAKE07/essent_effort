<template>
    <div>
        <div class="row">
            <VueElementLoading :active="loading || analyticsLoading" spinner="line-scale" color="var(--primary)" />
            <div class="col-12">
                <div class="card mb-3">
                    <div class="card-body">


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
                                                            <!-- v-if="student.is_printed" -->
                                                            <a :href="`/learners_enrollment/learner_placement/admin/process/print-flsc-certificate/${admission_id}/${school_id}/${student.user.id}`"
                                                                type="button" tabindex="0" class="dropdown-item"
                                                                target="_blank">
                                                                <i class="fa fa-print mr-3"></i>
                                                                <span>{{ student.is_printed == 'yes' ? 'Re-print' :
                                                                    'Print' }}</span>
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

    </div>
</template>

<script>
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
        VueElementLoading,
        Pagination,
        "font-awesome-icon": FontAwesomeIcon,
    },
    props: ['my_modal', 'school_id','admission_id'],
    data() {
        return {
            loading: false,
            getSchoolLoading: false,
            loading_text: "",
            analyticsLoading: false,
            filters: {
                search: "",
                fetch_type: "paginated"
            },
           
            students_data: { data: [], links: [] },
            current_data: {},
            errorMessage: null,
            generatedDate: null,
            certificateDate: "",
        };
    },
    methods: {
       
        getNextPage(url) {
            this.getAllStudents(this.filters, url);
        },
        getAllStudents(filters = null, url = false) {
            this.loading = true;
            this.loading_text = "Fetching Registered Students please wait...";
            let uri = url || this.route("learners_enrollment.learner_placement.admin.process.get_eligible_learners_flsc");

            return axios.post(uri, {
                ...filters,
                admission_id: this.admission_id,
                school_id: this.school_id
            })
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
       
        setCurrent(student) {
            this.current_data = student;
        },

       
        closeMe() {
            this.$bvModal.hide("view-learner");
        },
      
    },
    mounted() {
        console.log(this.school_id, this.admission_id, 5456)
        this.getAllStudents()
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
