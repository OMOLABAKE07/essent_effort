<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title
                :heading="heading"
                :subheading="subheading"
                :icon="icon"
            ></page-title>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Recorded Class
                    </li>
                </ol>
            </nav>

            <div class="main-card mb-3 card shadow">
                <VueElementLoading
                    :active="RecordedLoading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
                <div class="card-header">
                    <i
                        class="header-icon pe-7s-display1 icon-gradient bg-plum-plate"
                    ></i
                    >Recorded Class
                </div>
                <div class="card-body">
                    <div
                        class="row mb-4"
                        style="border-bottom: 1px solid #dddddd !important"
                    >
                        <div class="col-md-3">
                            <div
                                class="card mb-3 widget-content"
                                style="height: 80px"
                            >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">
                                            Students
                                        </div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-success"
                                        >
                                            <span>{{
                                                stat.totalStudents
                                            }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div
                                class="card mb-3 widget-content"
                                style="height: 80px"
                            >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">
                                            Avg. Number of Students Participated
                                        </div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-success"
                                        >
                                            <span>{{ avgJoined }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div
                                class="card mb-3 widget-content"
                                style="height: 80px"
                            >
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">Total</div>
                                        <div class="widget-subheading">
                                            Week Ratings
                                        </div>
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-success"
                                        >
                                            <span>{{ stat.totalRate }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card mb-3 widget-content">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left">
                                        <div class="widget-heading">
                                            Average Rating
                                        </div>
                                        <rate
                                            :length="5"
                                            :value="stat.avgRating"
                                            :readonly="true"
                                        />
                                    </div>
                                    <div class="widget-content-right">
                                        <div
                                            class="widget-numbers text-success"
                                        >
                                            <span>{{ stat.avgRating }}</span>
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
                                    <span class="input-group-text"
                                        >Session-Term</span
                                    >
                                </div>
                                <select
                                    class="form-control custom-select"
                                    v-model="filter.sessTermId"
                                >
                                    <option value="">-- Select Term --</option>
                                    <option
                                        v-for="ses_term in sesTermAll"
                                        :key="ses_term.id"
                                        :value="ses_term.id"
                                    >
                                        {{
                                            ses_term.session_name +
                                            " - " +
                                            ses_term.term_name
                                        }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span
                                        class="input-group-text"
                                        v-if="getClassesLoading"
                                    >
                                        <i
                                            class="fa fa-spinner fa-pulse fa-1x"
                                        ></i>
                                    </span>
                                    <span class="input-group-text" v-else
                                        >Class</span
                                    >
                                </div>
                                <select
                                    class="form-control custom-select"
                                    v-model="filter.classSchId"
                                    @change="fetchSubjects(filter.classSchId)"
                                >
                                    <option value="">-- Select Class --</option>
                                    <option
                                        v-for="cl_sch in classSchools"
                                        :key="cl_sch.Id"
                                        :value="cl_sch.id"
                                    >
                                        {{ cl_sch.name }}{{ cl_sch.armname }} -
                                        {{ cl_sch.prog_name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span
                                        class="input-group-text"
                                        v-if="getSubjectLoading == true"
                                    >
                                        <i
                                            class="fa fa-spinner fa-pulse fa-1x"
                                        ></i>
                                    </span>
                                    <span class="input-group-text" v-else
                                        >Subject</span
                                    >
                                </div>
                                <select
                                    class="form-control custom-select"
                                    v-model="filter.subjectId"
                                >
                                    <option value="">
                                        -- Select Subject --
                                    </option>
                                    <option
                                        v-for="subj in subjects"
                                        :key="subj.id"
                                        :value="subj.id"
                                    >
                                        {{ subj.subject_name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2 d-flex align-items-center">
                            <button
                                class="btn btn-sm btn-alternate"
                                @click="getRecordedClass"
                            >
                                FETCH
                            </button>
                        </div>
                    </div>
                    <br />

                    <div
                        class="alert alert-info text-center"
                        v-if="
                            filter.sessTermId == '' ||
                            filter.classSchId == '' ||
                            filter.subjectId == ''
                        "
                    >
                        <i class="fas fa-info-circle"></i>
                        <b>Select all filters to fetch Recorded Videos</b>
                    </div>
                    <div v-else>
                        <div
                            role="alert"
                            aria-live="polite"
                            aria-atomic="true"
                            class="alert alert-info"
                            v-if="selectedTerm && selectedClass && selectedSubj"
                        >
                            <div class="col-sm-12">
                                <div
                                    class="text-center bg-body-light py-2 mb-2"
                                >
                                    <h4>
                                        <b>
                                            Recorded Videos for
                                            {{ selectedSubj[0].subject_name }}
                                            {{ selectedClass[0].name }}
                                            {{ selectedClass[0].armname }}
                                            ({{ selectedTerm[0].session_name }}
                                            {{ selectedTerm[0].term_name }})
                                        </b>
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <br />
                        <div
                            class="scroll-area-lg"
                            v-if="recorded_videos.length"
                        >
                            <table
                                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                            >
                                <thead>
                                    <th>Week</th>
                                    <th>Teacher's Fullname</th>
                                    <th>Topic</th>
                                    <th>Stat.</th>
                                    <th v-if="rating == true">Rating</th>
                                    <th>Approval Status</th>
                                    <th width="8%">Action</th>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="rv in recorded_videos"
                                        :key="rv.id"
                                    >
                                        <td>Week {{ rv.week_id }}</td>
                                        <td>
                                            <div v-if="rv.fname != null">
                                                {{ rv.lname + " " + rv.fname }}
                                            </div>
                                            <div v-else>-</div>
                                        </td>
                                        <td>
                                            {{ rv.topic }}
                                        </td>
                                        <td>
                                            Student:
                                            <b>
                                                {{ rv.studentJoined }} of
                                                {{ stat.totalStudents }}
                                            </b>
                                            <br />
                                            Material:
                                            <b v-if="rv.video">
                                                {{ rv.videoLength }} of 5
                                            </b>
                                            <b v-else> 0 of 5 </b>
                                        </td>
                                        <td v-if="rating == true">
                                            <rate
                                                :length="5"
                                                :value="
                                                    rv.avgRating == null
                                                        ? 0
                                                        : rv.avgRating
                                                "
                                                :readonly="true"
                                            />
                                        </td>
                                        <td>
                                            <div
                                                class="mb-2 mr-2 badge badge-pill"
                                                :class="{
                                                    'badge-success':
                                                        rv.lsstatus == 'active',
                                                    'badge-danger':
                                                        rv.lsstatus ==
                                                        'inactive',
                                                    'badge-warning':
                                                        rv.lsstatus == null,
                                                }"
                                            >
                                                {{
                                                    rv.lsstatus == null
                                                        ? "pending"
                                                        : rv.lsstatus
                                                }}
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
                                                        <font-awesome-icon
                                                            icon="th"
                                                        />
                                                    </span>
                                                    <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        v-if="
                                                            rv.content == null
                                                        "
                                                    >
                                                        <i
                                                            class="alert alert-info"
                                                            >No Content Added
                                                        </i>
                                                    </button>
                                                    <button v-if="userHasPermission('digital_class.recorded_class.content.edit')"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="
                                                            $bvModal.show(
                                                                'add-content'
                                                            );
                                                            setCurrent(rv);
                                                        "
                                                    >
                                                        <i
                                                            class="pe-7s-plus icon-gradient bg-info mr-2"
                                                        ></i>
                                                        Add New Content
                                                    </button>
                                                    <a
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        :href="
                                                            '/digital_class/recorded_class/view_content?id=' +
                                                            rv.id
                                                        "
                                                        target="_blank"
                                                        v-if="rv.content && userHasPermission('digital_class.recorded_class.content.edit')"
                                                    >
                                                        <i
                                                            class="pe-7s-plus icon-gradient bg-info mr-2"
                                                        ></i>
                                                        View/Manage Content
                                                    </a>
                                                    <a v-if="userHasPermission('digital_class.recorded_class.content.join_class')"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        target="_blank"
                                                        @click="
                                                            studentJoined(rv)
                                                        "
                                                        :href="
                                                            '/digital_class/recorded_class/view_content?id=' +
                                                            rv.id
                                                        "
                                                    >
                                                        <i
                                                            class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                                                        ></i>
                                                        Join Class
                                                    </a>
                                                    <button v-if="userHasPermission('digital_class.recorded_class.content.rate_class')"
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="
                                                            $bvModal.show(
                                                                'rate-video'
                                                            );
                                                            setCurrent(rv);
                                                        "
                                                    >
                                                        <i
                                                            class="pe-7s-star icon-gradient bg-warning mr-2"
                                                        ></i>
                                                        Rate Class
                                                    </button>
                                                    <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="
                                                            activateVideo(
                                                                rv,
                                                                'active'
                                                            )
                                                        "
                                                        v-if="
                                                            rv.lsstatus ==
                                                                'inactive' &&
                                                            rv.lsid != null && userHasPermission('digital_class.recorded_class.content.edit')"
                                                    >
                                                        <i
                                                            class="pe-7s-check icon-gradient bg-success mr-2"
                                                        ></i>
                                                        Approve
                                                    </button>
                                                </b-dropdown>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-info text-center" v-else>
                            Scheme of work not set yet
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit payname bank modal  here -->
            <b-modal id="add-content" size="md" hide-footer title="Add Content">
                <AddContent
                    :my_modal="this.$bvModal"
                    :currentRecordedClass="currentRecordedClass"
                    @contentAdded="getRecordedClass"
                />
            </b-modal>

            <!-- Edit payname bank modal  here -->
            <b-modal id="setup" hide-footer>
                <template v-slot:modal-title>
                    Recorded Class
                    <b-badge href="#" variant="info" id="setupinfo" pill>
                        <i class="fa fa-question" aria-hidden="true"></i>
                    </b-badge>
                </template>
                <b-popover
                    :target="'setupinfo'"
                    :placement="'right'"
                    title="Recorded Class"
                    triggers="hover focus"
                    :content="'Here, subject teacher switch the rating button to YES to allow student give their feedback.'"
                ></b-popover>

                <!-- <RecordedClass :my_modal="this.$bvModal" :value="rating"/> -->
            </b-modal>

            <!-- Edit payname bank modal  here -->
            <b-modal id="rate-video" hide-footer>
                <template v-slot:modal-title> Rating </template>
                <rateTeacher
                    :my_modal="this.$bvModal"
                    :lesson="currentRecordedClass"
                    @videoRated="getRecordedClass()"
                />
            </b-modal>
        </div>
    </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import RecordedClass from "./RecordedClassSetup";
import rateTeacher from "./RateTeacher";
import AddContent from "./AddContent";

import Trend from "vuetrend";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
//   import Vue from 'vue'
//   import rate from 'vue-rate';
//   import 'vue-rate/dist/vue-rate.css'
//   Vue.use(rate);

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    // props: {

    // },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        RecordedClass,
        rateTeacher,
        AddContent,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Recorded Class",
            getClassesLoading: false,
            getSubjectLoading: false,
            RecordedLoading: false,
            subheading: "Recorded Class",
            icon: "vsm-icon pe-7s-display1",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            filter: {
                classSchId: "",
                subjectId: "",
                sessTermId: "",
            },
            school_id: this.$page.props.auth.school.id,
            currentRecordedClass: "",
            recorded_videos: [],
            rating: false,
            stat: {},
            sesTermAll: {},
            classSchools: {},
            subjects: {},
            rating: "",
            selectedTerm: "",
            selectedClass: "",
            selectedSubj: "",
            avgJoined: 0,
        };
    },
    methods: {
        setCurrent(data) {
            this.currentRecordedClass = data;
        },

        getAllTerm() {
            this.loading = true;
            axios
                .get(this.route("api.get_session_term"))
                .then((res) => {
                    this.sesTermAll = res.data.data;
                    this.filter.sessTermId = this.$page.props.active_session.id;
                })
                .catch((err) => {
                    this.$swal("Error", "Error", "error");
                })
                .finally(() => {
                    this.loading = false;
                    this.schemeLoading = false;
                });
        },

        getClasses() {
            this.getClassesLoading = true;
            axios
                .get(
                    "/digital_class/lesson_note/classes/" +
                        this.$page.props.auth.school.id
                )
                .then((res) => {
                    this.classSchools = res.data;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },
        getData() {
            this.selectedTerm = this.sesTermAll.filter(
                (e) => e.id == this.filter.sessTermId
            );
            this.selectedSubj = this.subjects.filter(
                (e) => e.id == this.filter.subjectId
            );
            this.selectedClass = this.classSchools.filter(
                (e) => e.id == this.filter.classSchId
            );
        },

        fetchSubjects(class_school_id) {
            this.getSubjectLoading = true;
            axios
                .post("/digital_class/lesson_note/subjects", {
                    class_school_id,
                    school_id: this.$page.props.auth.school.id,
                })
                .then((res) => {
                    this.subjects = res.data;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getSubjectLoading = false;
                });
        },
        getRecordedClass() {
            this.RecordedLoading = true;
            this.getData();
            let uri = "/digital_class/recorded_class/get_recorded_videos";
            axios
                .post(uri, this.filter)
                .then((res) => {
                    this.recorded_videos = res.data.videos;
                    this.stat = res.data.stat;
                    this.avgJoined = Math.round(this.stat.avgJoined);
                    this.recorded_videos.forEach((rv) => {
                        if (rv.content) {
                            rv.content = JSON.parse(rv.content);
                            rv.video = rv.content.video;
                            rv.videoLength = rv.content.video.length;
                        } else {
                            rv.videoLength = 0;
                        }
                    });
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch Data", "error");
                })
                .finally(() => {
                    this.RecordedLoading = false;
                });
        },
        activateVideo(rv, status) {
            this.$swal({
                icon: "warning",
                title: "Approve Lesson Note",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.Loading = true;
                    axios
                        .get(
                            "/digital_class/recorded_class/activate?id=" +
                                rv.lsid +
                                "&status=" +
                                status
                        )
                        .then((data) => {
                            toastr["success"](
                                "Recorded Video approved successfully",
                                "Success"
                            );
                            this.getRecordedClass();
                        })
                        .catch((error) => {
                            this.$swal(
                                "Error",
                                "An error occured. Please, try again",
                                "error"
                            );
                            this.Loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
        },
        studentJoined(data) {
            if (
                this.$page.props.auth.user.user_type.user_type_name == "Student"
            ) {
                let uri = "/digital_class/recorded_class/student/joined";
                axios.post(uri, data).then((res) => {});
            }
        },

        reloadData() {
            this.getAllTerm();
            this.getClasses();
        },
    },

    mounted: function () {
        this.reloadData();
    },
};
</script>
<style scoped>
.button2 {
    display: flex;
    justify-content: right;
}
</style>
