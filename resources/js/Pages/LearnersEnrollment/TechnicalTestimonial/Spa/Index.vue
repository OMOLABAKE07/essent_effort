<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <transition name="fade" mode="out-in">
            <div class="row">
                <div class="col-sm-2">
                    <VueElementLoading :active="importLoading" spinner="line-scale" color="var(--primary)" />
                    <button class="widget-link-tag" @click="getAllTechnicalStudents">
                        <div class="card mb-3 widget-chart">
                            <div class="icon-wrapper rounded-circle">
                                <div class="icon-wrapper-bg bg-primary"></div>
                                <i :class="'pe-7s-tools text-primary'"></i>
                            </div>
                            <div class="widget-numbers">Import Technical Students</div>
                        </div>
                    </button>
                    <div class="card mb-3 bg-success widget-chart">
                        <div class="text-center font-weight-bold text-white">
                            Registered Students
                            <h2>{{ count }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-sm-10">
                    <div class="mb-3 card">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div class="card-header-tab card-header">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                                Technical List
                            </div>
                            <div class="btn-actions-pane-right actions-icon-btn">
                                <div class="col-md-12 my-4">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Session Term</span>
                                        </div>
                                        <select class="form-control custom-select" v-model="filter.sessTermId"
                                            @change="getTechnicalStudents">
                                            <option value="">--select--</option>
                                            <option v-for="item in session_term" :key="item.id" :value="item.id">
                                                {{ item.session_name }} {{ item.term_name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- <VueElementLoading :active="TechnicalStudentLoading" spinner="line-scale" color="var(--primary)" /> -->

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <div class="alert alert-info">
                                                kindly use the remove button to remove ineligible students
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="float-right">
                                                <!-- <button class="btn btn-success"
                                                    @click="$bvModal.show('trade-subject');">
                                                    Add Trade
                                                </button> -->
                                                <a :href="`/technical-student-list/${$page?.props?.auth?.school?.id}/${filter.sessTermId}`"
                                                    target="_blank" class="btn btn-primary" rel="noopener noreferrer">
                                                    Print Students List
                                                </a>
                                                <!-- <button class="btn btn-success">
							Print Students List
						</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <!-- <VueElementLoading :active="TechnicalStudentLoading" spinner="line-scale" color="var(--primary)" /> -->
                                    <div>
                                        <div class="table-responsive-sm">
                                            <table class="table table-bordered table-sm table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th width="40%">Basic Info</th>
                                                        <th width="10%">Class</th>
                                                        <th width="20%">Academic Ability</th>
                                                        <th width="15%">Conduct</th>
                                                        <th width="10%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(student, index) in technicalStudents" :key="student.id">
                                                        <td>{{ index + 1 }}</td>
                                                        <td>
                                                            <div class="widget-content p-0">
                                                                <div class="widget-content-wrapper">
                                                                    <div class="widget-content-left mr-3">
                                                                        <img widtd="42"
                                                                            :src="student?.registration?.user?.image"
                                                                            height="50" alt="" class="rounded" />
                                                                    </div>
                                                                    <div class="widget-content-left">
                                                                        <div class="widget-heading">
                                                                            {{ student.registration?.user?.lname }}
                                                                            {{ student.registration?.user?.mname }}
                                                                            {{ student.registration?.user?.fname }}
                                                                        </div>
                                                                        <div class="widget-subheading">
                                                                            {{ student.registration?.user?.sex || 'N/A'
                                                                            }},
                                                                            {{ student.registration?.user?.dob || 'N/A'
                                                                            }}
                                                                        </div>
                                                                    </div>
                                                                    <div class="widget-content-right">
                                                                        <div class="badge badge-danger">
                                                                            {{ student.registration?.user?.userid }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div>
                                                                {{
                                                                student.registration?.class_school?.class_description[0]?.class_programme[0]?.classess[0]?.name
                                                                || 'N/A' }} {{
                                                                student.registration?.class_school?.class_description[0]?.name
                                                                || ''
                                                                }}
                                                            </div>
                                                        </td>
                                                        <td class="wrap-text">
                                                            {{
                                                            student?.academic_ability
                                                            || ''
                                                            }}
                                                        </td>
                                                        <td class="wrap-text">
                                                            {{
                                                            student?.conduct
                                                            || ''
                                                            }}
                                                        </td>
                                                        <td>
                                                            <div class="btn-actions-pane-right actions-icon-btn">
                                                                <b-dropdown toggle-class="btn-icon btn-icon-only"
                                                                    variant="link" right>
                                                                    <span slot="button-content">
                                                                        <font-awesome-icon icon="td" />
                                                                    </span>
                                                                    <div>
                                                                        <button type="button" tabindex="0"
                                                                            class="dropdown-item"
                                                                            @click="deleteStudent(student.id)">
                                                                            <i class="dropdown-icon lnr lnr-trash"></i>
                                                                            <span>Remove From List</span>
                                                                        </button>
                                                                    </div>
                                                                    <div>
                                                                        <button type="button" tabindex="0"
                                                                            class="dropdown-item"
                                                                            @click="$bvModal.show('add-comment'); getCurrent(student);">
                                                                            <i class="dropdown-icon lnr-inbox"></i>
                                                                            <span>Add Comment</span>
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
                            <div class="row" v-if="!technicalStudents.length">
                                <VueElementLoading :active="TechnicalStudentLoading" spinner="line-scale"
                                    color="var(--primary)" />
                                <div class="col-12 alert alert-info text-center">
                                    <h5>You have no Application created yet</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </transition>

        <!-- Add Comment -->
        <b-modal id="add-comment" size="lg" hide-footer title="Add Comment">
            <Comment :my_modal="this.$bvModal" :data="add_commet_data" @updated_comment="getTechnicalStudents" />
        </b-modal>
        <b-modal id="trade-subject" size="lg" hide-footer title="Add Trade Subject">
            <TradeSubject  :my_modal="this.$bvModal" />
        </b-modal>

    </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import Comment from "./Partials/Comment.vue";
import TradeSubject from "./Partials/TradeSubject.vue";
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
        PageTitle,
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        Comment,
        TradeSubject
    },
    data: () => ({
        heading: "Technical Schools Registered Students",
        subheading: ".",
        icon: "pe-7s-plane icon-gradient bg-tempting-azure",
        loading: false,
        TechnicalStudentLoading: true,
        session_term: [],
        filter: {
            sessTermId: ""
        },
        technicalStudents: [],
        count: 0,
        importLoading: false,
        add_commet_data: {}
    }),
    layout: (h, page) => h(Main, [page]),
    mounted() {
        this.getSessionTerm();
        this.filter.sessTermId = this.$page.props.active_session.id;
        this.school_id = this.$page.props.auth.school.id,
            this.getTechnicalStudents();
    },
    methods: {
        getSessionTerm() {
            let url = this.route("api.get_session_term");
            axios.get(url).then((res) => {
                this.session_term = res.data.data;
                let sessTerm = res.data.data.find((el) => el.status == "active");
                this.activeTerm = sessTerm;
                this.filter.sessTermId = sessTerm.id;
            });
        },
        getAllTechnicalStudents(id = null) {
            this.importLoading = true;
            this.error = null;
            const payload = {
                school_id: this.school_id,
                sesterm_id: this.filter.sessTermId,
            }

            axios
                .get(
                    route('learners_enrollment.technical.spa.all_technical_students', payload)
                )
                .then((res) => {
                    this.students = res.data;
                    this.getTechnicalStudents();
                })
                .catch((err) => {
                    this.error = 'Failed to fetch technical students. Please try again later.';
                })
                .finally(() => {
                    this.importLoading = false;
                });
        },

        getTechnicalStudents(id = null) {
            this.TechnicalStudentLoading = true;
            this.error = null;
            const payload = {
                school_id: this.school_id,
                sesterm_id: this.filter.sessTermId,
            }

            axios
                .get(
                    route('learners_enrollment.technical.spa.technical_students', payload)
                )
                .then((res) => {
                    this.technicalStudents = res.data.data;
                    this.count = res.data.count;
                })
                .catch((err) => {
                    this.error = 'Failed to fetch technicalstudents. Please try again later.';
                    this.TechnicalStudentLoading = false;
                })
                .finally(() => {
                    this.TechnicalStudentLoading = false;
                });
        },
        deleteStudent(studentId) {
            this.TechnicalStudentLoading = true;

            this.$swal({
                icon: 'warning',
                title: 'Delete Student',
                text: 'Are you sure you want to remove this student from the list?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Continue!',
                cancelButtonText: 'No, Exit!',
                cancelButtonColor: '#d92550',
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then(result => {
                if (result.value) {
                    this.TechnicalStudentLoading = true;
                    let url = this.route('learners_enrollment.technical.spa.delete_student', { id: studentId });
                    axios
                        .post(url)
                        .then(res => {
                            this.TechnicalStudentLoading = false;
                            toastr.success('Student removed successfully');
                            this.getTechnicalStudents();
                        })
                        .catch(err => {
                            this.TechnicalStudentLoading = false;
                            toastr.error('Unable to remove student');
                            console.error(err);
                        })
                        .finally(() => {
                            this.TechnicalStudentLoading = false;
                        });
                } else {
                    this.$swal('Cancelled', 'Operation Cancelled', 'info');
                    this.TechnicalStudentLoading = false;
                }
            });
        },

        getCurrent(data) {
            this.add_commet_data = data;
        },




    },
};
</script>

<style>
.widget-chart {
    text-align: center;
    padding: 1.5em;
    position: relative;
}
.wrap-text {
    word-break: break-word;
    white-space: normal;
    max-width: 200px;
}
</style>
