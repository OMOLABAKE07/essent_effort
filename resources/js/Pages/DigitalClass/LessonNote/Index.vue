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
          <li class="breadcrumb-item active" aria-current="page">E-Learning</li>
        </ol>
      </nav>

      <div class="main-card mb-3 card shadow">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <!-- <div class="card-header">
          <div class="btn-actions-pane-right">
            <button class="btn btn-md btn-alternate float-right" type="button">
              <i class="fa fa-sliders mr-2" aria-hidden="true"></i>
              <span>Setup</span>
            </button>
          </div>
        </div> -->
        <div class="card-body">
          <div
            class="row mb-4"
            style="border-bottom: 1px solid #dddddd !important"
          >
            <div class="col-md-3">
              <div class="card mb-3 widget-content" style="height: 80px">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">Total</div>
                    <div class="widget-subheading">Reg. Students</div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers text-success">
                      <span>
                        {{ stat.totalStudents }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card mb-3 widget-content" style="height: 80px">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">Average</div>
                    <div class="widget-subheading">Student Views</div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers text-success">
                      <span>{{ avgJoined }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="col-md-3">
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
                        </div> -->
            <div class="col-md-3">
              <div class="card mb-3 widget-content">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">School Rating</div>
                    <rate
                      :length="5"
                      :value="stat.avgRating"
                      :readonly="true"
                    />
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers text-success">
                      <span> {{ stat.avgRating }} </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card mb-3 widget-content">
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">General Rating</div>
                    <rate
                      :length="5"
                      :value="stat.avgRating"
                      :readonly="true"
                    />
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers text-success">
                      <span> {{ stat.avgRating }} </span>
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
                  <span class="input-group-text">Session-Term</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.selectedSesTerm"
                >
                  <option value="">-- Select Term --</option>
                  <option
                    v-for="ses_term in sesTermAll"
                    :key="ses_term.id"
                    :value="ses_term.id"
                  >
                    {{ ses_term.session_name + " - " + ses_term.term_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Programme</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.progId"
                  @change="getClasses(filters.progId)"
                >
                  <option value="">--Select Programme--</option>
                  <option
                    v-for="prog in school_programmes"
                    :key="prog.id"
                    :value="prog.id"
                  >
                    {{ prog.name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-2 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getClassesLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Class</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.classId"
                  @change="getSubject(filter.classId)"
                >
                  <option value="">-- Select Class --</option>
                  <option v-for="cls in classes" :key="cls.id" :value="cls.id">
                    {{ cls.name }}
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
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Subject</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filter.subjectId"
                >
                  <option value="">-- Select Subject --</option>
                  <option
                    v-for="subj in subjects"
                    :key="subj.subject_id"
                    :value="subj.subject_id"
                  >
                    {{ subj.subject_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-1 mb-2 d-flex align-items-center">
              <button
                @click="getLesson"
                class="btn btn-sm btn-alternate btn-block"
              >
                FETCH
              </button>
            </div>

            <!-- <div class="col-md-6 mb-2" v-if="existingNotes.length > 0">
                      <div class="alert alert-info">
                        Lesson note content available from previous session. Do you want to import?
                        <button @click="importNotes" class="btn btn-alternate btn-sm ml-3">Yes, Import</button>
                      </div>
                    </div> -->
          </div>
          <br />
          <div
            class="alert alert-info text-center"
            v-if="
              filter.classId == '' ||
              filter.subjectId == '' ||
              filter.progId == '' ||
              filter.selectedSesTerm == ''
            "
          >
            <i class="fas fa-info-circle"></i>
            <b>Select all filters to fetch Lesson Note</b>
          </div>
          <div v-else>
            <div class="alert alert-warning text-center">
              <b
                >Note: Upload content that has been formatted using microsoft
                word only.</b
              >
            </div>
            <br />
            <div class="scroll-area-lg" v-if="lessons.length">
              <table
                class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
              >
                <thead>
                  <th>Week</th>
                  <!-- <th>Teacher's Fullname</th> -->
                  <th width="40%">Topic</th>
                  <th>Stat.</th>
                  <th v-if="rating == true">Rating</th>
                  <th width="10%">Approval Status</th>
                  <th width="8%">Action</th>
                </thead>
                <tbody>
                  <tr v-for="ls in lessons" :key="ls.id">
                    <td>Week {{ ls.week_id }}</td>
                    <!-- <td>
                                            <div v-if="ls.fname != null">
                                                {{ ls.lname + " " + ls.fname }}
                                            </div>
                                            <div v-else>-</div>
                                        </td> -->
                    <td>
                      {{ ls.topic }}
                    </td>
                    <td>
                      Student:
                      <b>
                        {{ ls.studentJoined }} of
                        {{ stat.totalStudents }}
                      </b>
                      <br />
                      Material:
                      <b v-if="ls.word"> {{ ls.wordLength }} of 5 </b>
                      <b v-else> 0 of 5 </b>
                    </td>
                    <td v-if="rating == true">
                      <rate
                        :length="5"
                        :value="ls.avgRating == null ? 0 : ls.avgRating"
                        :readonly="true"
                      />
                    </td>
                    <td>
                      <div
                        class="mb-2 mr-2 badge badge-pill"
                        :class="{
                          'badge-success': ls.lsstatus == 'active',
                          'badge-danger': ls.lsstatus == 'inactive',
                          'badge-warning': ls.lsstatus == null,
                        }"
                      >
                        {{ ls.lsstatus == null ? "pending" : ls.lsstatus }}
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
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            v-if="ls.content == null"
                          >
                            <i class="alert alert-info">No Content Added </i>
                          </button>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                              $bvModal.show('add-content');
                              setCurrent(ls);
                            "
                          >
                            <!-- (ls.wordLength < 5) && -->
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
                              '/digital_class/lesson_note/view_content?id=' +
                              ls.id
                            "
                            target="_blank"
                          >
                            <i
                              class="pe-7s-plus icon-gradient bg-info mr-2"
                            ></i>
                            View/Manage Content
                          </a>
                          <a
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            target="_blank"
                            @click="studentJoined(ls)"
                            :href="
                              '/digital_class/lesson_note/classroom?id=' + ls.id
                            "
                          >
                            <i
                              class="pe-7s-right-arrow icon-gradient bg-focus mr-2"
                            ></i>
                            Join Class
                          </a>
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                              $bvModal.show('rate-lesson');
                              setCurrent(ls);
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
                            @click="activateLesson(ls, 'active')"
                            v-if="
                              ls.lsstatus == 'inactive' &&
                              ls.lsid != null &&
                              userHasPermission(
                                'digital_class.lesson_note.content.edit'
                              )
                            "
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
      <b-modal id="add-content" hide-footer>
        <template v-slot:modal-title> Add Content </template>

        <addContent
          :my_modal="this.$bvModal"
          :currentLesson="currentLesson"
          @contentAdded="getLesson"
        />
      </b-modal>

      <!-- Edit payname bank modal  here -->
      <b-modal id="setup" hide-footer>
        <template v-slot:modal-title>
          E-Learning
          <b-badge href="#" variant="info" id="setupinfo" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </template>
        <b-popover
          :target="'setupinfo'"
          :placement="'right'"
          title="E-Learning Rating"
          triggers="hover focus"
          :content="'Here, subject teacher switch the rating button to YES to allow student give their feedback.'"
        ></b-popover>

        <ELearningSetup :my_modal="this.$bvModal" :value="rating" />
      </b-modal>

      <!-- Edit payname bank modal  here -->
      <b-modal id="rate-lesson" hide-footer>
        <template v-slot:modal-title> Rating </template>
        <rateTeacher
          :my_modal="this.$bvModal"
          :lesson="currentLesson"
          @lessonRated="getLesson()"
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
import addContent from "./AddContent";
import viewMangeContent from "./ViewManageContent";
import joinClass from "./JoinClass";
import ELearningSetup from "./ELearningSetup";
import rateTeacher from "./RateTeacher";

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
    addContent,
    ELearningSetup,
    viewMangeContent,
    joinClass,
    rateTeacher,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Lesson Note",
      subheading: "E-Learning",
      icon: "vsm-icon pe-7s-display1",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      currentLesson: {},
      lessons: [],
      //   rating: false,
      stat: {},
      avgJoined: 0,
      getSubjectLoading: false,
      getClassesLoading: false,
      sesTermAll: "",
      school_programmes: {},
      filter: {
        classId: "",
        subjectId: "",
        selectedSesTerm: "",
        progId: "",
      },
      loading: false,
      existingNotes: [],
      classes: {},
      subjects: {},
      rating: "",
    };
  },
  metaInfo() {
    return {
      title: "Lesson Notes",
    };
  },
  methods: {
    setCurrent(data) {
      this.currentLesson = data;
    },
    // Get all Term
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_session_term"))
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSchoolProgrammes() {
      let url = this.route("api.getAllProgrammes");
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },
    getLesson() {
      this.loading = true;
      let uri = this.route("digital_class.lesson_note.fetch");
      axios
        .post(uri, this.filter)
        .then((res) => {
          this.lessons = res.data.lessons;
          this.stat = res.data.stat;
          this.existingNotes = res.data.existing_lesson_notes;
          this.avgJoined = Math.round(this.stat.avgJoined);
          this.lessons.forEach((ls) => {
            if (ls.content) {
              ls.content = JSON.parse(ls.content);
              ls.word = ls.content.word;
              ls.wordLength = ls.content.word.length;
            } else {
              ls.wordLength = 0;
            }
          });
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => (this.loading = false));
    },
    getClasses() {
      this.filter.classId = "";
      this.getClassesLoading = true;

      // console.log(this.filter.progId, this.filter.sessTermId, 2233);
      axios
        .get("/api/classes/" + this.filter.progId)
        .then((res) => {
          this.classes = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getClassesLoading = false;
        });
    },
    setClassName(class_school_id) {},
    getSubject() {
      this.filter.subjectId = "";
      this.getSubjectLoading = true;
      axios
        .get("/api/programme-subject/" + this.filter.progId)
        .then((res) => {
          this.subjects = res.data.data;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
    },
    activateLesson(ls, status) {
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
              "/digital_class/lesson_note/activate?id=" +
                ls.lsid +
                "&status=" +
                status
            )
            .then((data) => {
              toastr["success"]("Lesson note approved successfully", "Success");
              this.getLesson();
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
      if (this.$page.props.auth.user.user_type.user_type_name == "Student") {
        let uri = "/digital_class/lesson_note/student/joined";
        axios.post(uri, data).then((res) => {});
      }
    },
  },
  mounted() {
    this.getAllTerm();
    this.getClasses();
    this.getSchoolProgrammes();
    this.filter.selectedSesTerm = this.$page.props.active_session.id;
  },

  watch: {
    "filter.progId": function () {
      this.getClasses();
    },
  },
};
</script>
<style scoped></style>
