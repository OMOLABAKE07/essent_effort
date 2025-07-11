<template>
  <div>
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
              Teacher LessonNote
            </li>
          </ol>
        </nav>

        <div class="main-card mb-3 card shadow">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="card mt-4 mt-lg-4 mt-md-4">
                  <div
                    class="card-header p-4 shadow-md"
                    style="
                      background-color: #fafffc !important;
                      border-bottom: none !important;
                    "
                  >
                    <div class="d-flex px-1">
                      <div>
                        <strong
                          style="
                            color: #000000;
                            font-weight: 500;
                            font-size: 15px !important;
                          "
                          >LESSON NOTE CONTENT
                        </strong>
                        <span class="px-4 py-2 btn-g text-center mt-md-3 ml-3">
                          Week {{ lesson_note.week_id }}
                        </span>
                      </div>
                    </div>
                    <div class="ml-auto">
                      <button
                        class="p-2"
                        style="
                          font-size: 12px;
                          background: #7db117 !important;
                          color: #f8f8f8;
                          border-radius: 4px;
                        "
                        @click="downloadNote"
                      >
                        <!-- <inertia-link href="/digital_class/student_lesson_note/subject_assessment" class="text-dark"
                          style="text-decoration: none"> -->

                        <i class="fa fa-download mr-2"></i>Download Note
                        <!-- </inertia-link> -->
                      </button>
                    </div>
                    <inertia-link
                      class="ml-auto"
                      :href="`/digital_class/teacher_lesson_note/show_quiz_report/?weekId=${lesson_note.week_id}&sessTermId=${sessTermId}&classDescId=${lesson_note.class_description_id}&progId=${lesson_note.prog_ig}&subjectId=${lesson_note.subject_id}&topic=${lesson_note.topic}`"
                      style="text-decoration: none"
                    >
                      <div class="ml-auto">
                        <div class="">
                          <button
                            class="p-2"
                            style="
                              background: #7db117 !important;
                              color: #f8f8f8;
                              border-radius: 4px;
                            "
                          >
                            View Ass. Questions
                          </button>
                        </div>
                      </div>
                    </inertia-link>
                    <div class="ml-auto">
                      <button
                        class="btn btn-sm btn-white p-1"
                        style="
                          font-size: 17px;
                          background-color: #f6f9f2 !important;
                        "
                        @click="goBack"
                      >
                        <i class="fa fa-arrow-left mr-2"></i>Back
                      </button>
                    </div>
                  </div>
                  <div class="card-body px-3">
                    <div class="row">
                      <div class="col-md-8">
                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Topic</strong>
                                  </h3>
                                  <p
                                    class="text-dark"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.topic }}
                                  </p>
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Sub-Topic</strong>
                                  </h3>
                                  <p
                                    class="text-dark"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.subtopic }}
                                  </p>
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Starter</strong>
                                  </h3>
                                  <p
                                    class="text-dark"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.starter }}
                                  </p>
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Learning Objectives</strong>
                                  </h3>
                                  <p
                                    class="text-dark"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.learning_objective }}
                                  </p>
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Teacher's Activivty</strong>
                                  </h3>
                                  <p
                                    class="text-dark mb-0"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    - {{ lesson_note.teacher_activity }}
                                  </p>
                                  <!-- <p class="text-dark" style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    ">
                                    -The teacher guides the learners to outline
                                    their story.
                                  </p> -->
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Learner's Activity</strong>
                                  </h3>
                                  <p
                                    class="text-dark"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.learner_activity }}
                                  </p>
                                </div>
                              </div>

                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Practical Approach</strong>
                                  </h3>
                                  <p
                                    class="text-dark"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.practical_approach }}
                                  </p>
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong
                                      >Instructional Resources and References
                                    </strong>
                                  </h3>
                                  <p
                                    class="text-dark mb-0"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.instructional_resources }}
                                  </p>
                                  <!-- <p class="text-dark" style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    ">

                                    https://www.dictionary.com
                                  </p> -->
                                </div>
                              </div>
                              <div class="col-md-12 mb-2">
                                <div
                                  class="px-3 p-1"
                                  style="
                                    background-color: #eff5e9 !important;
                                    border-radius: 5px !important;
                                  "
                                >
                                  <h3
                                    class=""
                                    style="
                                      font-size: 17px !important;
                                      font-weight: 500 !important;
                                      color: #000000 !important;
                                    "
                                  >
                                    <strong>Resouces Link </strong>
                                  </h3>
                                  <p
                                    class="text-dark mb-0"
                                    style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    "
                                  >
                                    {{ lesson_note.resource_links }}
                                  </p>
                                  <!-- <p class="text-dark" style="
                                      font-size: 15px !important;
                                      font-weight: 400 !important;
                                    ">

                                    https://www.dictionary.com
                                  </p> -->
                                </div>
                              </div>
                              <div class="col-md-12 mt-3 mb-2">
                                <div
                                  class="main-topic"
                                  style="
                                    border: 4px solid #cae0b7;
                                    border-top: none;
                                  "
                                >
                                  <!-- <div class="input-group mb-1" style="background-color: #cae0b7">
                                    <div class="input-group-prepend mr-1" style="border-right: 4px solid white">
                                      <span class="btn px-5" style="
                                          background-color: #f19638;
                                          font-size: 15px;
                                          font-weight: 600;
                                          color: white;
                                        ">
                                        Main Topic
                                      </span>
                                    </div>
                                    <div class="d-flex justify-content-center text-center" style="
                                        font-size: 15px;
                                        background-color: #cae0b7;
                                        font-weight: 600;
                                        color: black;
                                      ">
                                      {{ lesson_note.topic }}
                                    </div>
                                  </div>

                                  <div class="input-group" style="background-color: #cae0b7">
                                    <div class="input-group-prepend mr-1" style="border-right: 4px solid white">
                                      <span class="btn px-5" style="
                                          background-color: #f19638;
                                          font-size: 15px;
                                          font-weight: 600;
                                          color: white;
                                        ">
                                        Sub -Topic
                                      </span>
                                    </div>
                                    <div class="d-flex justify-content-center text-center" style="
                                        font-size: 15px;
                                        background-color: #cae0b7;
                                        font-weight: 600;
                                        color: black;
                                      ">
                                      {{ lesson_note.subtopic }}
                                    </div>
                                  </div>
                                  <div class="" style="background-color: #9fcd63">
                                    <div class=" p-2" style="
                                        display: flex;
                                        justify-content: center;
                                        align-items: center;
                                        padding-left: 100px !important;
                                      ">
                                      <h6 style="font-weight: 700">
                                        Lesson
                                      </h6>
                                    </div>
                                  </div> -->
                                  <div ref="lessonContent">
                                    <!-- {{ content[0] }} -->
                                    <VueDocPreview
                                      :value="content[0]"
                                      type="office"
                                    />
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <!-- <div class="card mb-3">
                          <div class="p-3 text-center">
                            <div class="btn btn-success py-2 px-5" style="font-size: 15px; font-weight: 700;" @click="proceedToNextLesson" >
                              Go to Next Lesson <i class="fa fa-arrow-right mr-2"></i>
                            </div>
                          </div>
                        </div> -->

                        <div class="">
                          <div class="card mb-3" v-if="user_type === 1">
                            <div class="card-body">
                              <div class="row">
                                <div class="col-md-12 mb-3">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text"
                                        >School LGA</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      v-model="filters.lga"
                                      @change="getSchool(filters)"
                                    >
                                      <option value="">--Choose LGA--</option>
                                      <option
                                        v-for="lga in lgas"
                                        :value="lga.id"
                                        :key="lga.id"
                                      >
                                        {{ lga.lganame }}
                                      </option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-12 mb-2">
                                  <span v-if="schoolLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                  </span>
                                  <span>
                                    <v-select
                                      label="school_name"
                                      v-model="filters.school_id"
                                      :options="schools"
                                      @input="showSchoolInfo(filters)"
                                    ></v-select>
                                  </span>
                                </div>
                                <div
                                  class="col-md-4 mb-2 d-flex align-items-center"
                                >
                                  <button
                                    class="btn btn-sm btn-alternate btn-block"
                                    @click="fetchData"
                                  >
                                    FETCH
                                  </button>
                                </div>
                              </div>
                            </div>
                          </div>
                          <Forum
                            :modelID="lesson_note.id"
                            :model="'lessonNote'"
                            :sendChat="false"
                          ></Forum>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <!-- <pagination
                  :links="all_student_request.students.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination> -->
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueDocPreview from "vue-doc-preview";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Note from "./Note";
// import Forum from "./StudentForum/Index.vue";
import Forum from "../StudentForum/Index.vue";

import Trend from "vuetrend";
import Tabs from "vue-tabs-with-active-line";
import vSelect from "vue-select";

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

const TABS = [
  {
    title: "Note.",
    value: "tab1",
    disabled: false,
  },
  {
    title: "Video.",
    value: "tab2",
    disabled: false,
  },
];
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    // lesson: Object,
    content: Array,
    lesson_note: Array,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    VueDocPreview,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Tabs,
    Note,
    Forum,
    "v-select": vSelect,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "View Lesson Note content",
      // this.lesson.staff_subject.scheme_of_work.subject.subject_name,
      subheading: "",
      // heading: this.lesson.staff_subject.scheme_of_work.subject.subject_name,
      // subheading:
      //   this.lesson.staff_subject.scheme_of_work.topic,
      icon: "vsm-icon pe-7s-display1",
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      loading: false,
      filters: {
        lga: "",
        school_category: "public",
        school_type: "",
        school_id: "",
      },
      schools: [],
      lgas: {},
      sch_n: "",
      form: {
        school_id: "",
      },
      stat: {
        avgRating: 3,
        generalAvgRating: 5,
      },
      schoolLoading: false,
      selectedClass: "",
      selectedSubject: "",
      selectedSesTerm: "",
      tabs: TABS,
      currentTab: "tab1",
      activeIndex: null,
      activeLessonIndex: null,
      sessTermId: this.$page.props.active_session.term_id,
      user_type: this.$page.props.auth.user.user_type_id,
    };
  },
  metaInfo() {
    return {
      title: "Digital Class - Lesson Notes",
    };
  },
  methods: {
    recordVisit() {
      axios
        .post("/digital_class/teacher_lesson_note/record-visit", {
          lesson_note_id: this.$page.props.lesson_note?.id,
          scheme_of_work_id: this.$page.props.scheme_of_work_id,
          user_id: this.$page.props.auth?.user?.id,
        })
        .then((response) => {
          // Handle success if needed
          // console.log(response.data);
        })
        .catch((error) => {
          // Handle error if needed
          console.error("Error:", error);
        });
    },
    goBack() {
      window.history.back();
    },

    downloadNote() {
      const noteUrl = this.content[0];

      // Open a new window or tab to trigger the download
      window.open(noteUrl, "_blank");
    },

    getSchool(filters = null) {
      this.filters.school_id = {};
      this.schools = [];
      this.form.school_id = "";
      let uri = this.route("core.structure.school.get");

      if (this.filters.lga) {
        this.schoolLoading = true;
        axios
          .post(uri, { filters: filters })
          .then((res) => {
            this.schools = res.data.data;
          })
          .catch((err) => {})
          .finally(() => {
            this.schoolLoading = false;
          });
      }
    },
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },

    showSchoolInfo(data) {
      this.sch_n = data.school_id.school_name;
      this.form.school_id = data.school_id.id;
    },
    fetchData() {
      eventBus.$emit("fetchMessages", this.form);
    },
  },
  mounted: function () {
    this.recordVisit();
    this.fetchMoestLgas();
  },
};
</script>
<style scoped>
.btn-g {
  color: #f5f5f5;
  background: #0a6914 !important;
  font-weight: 500;
  font-size: 14px !important;
  border-radius: 35px !important;
}

@media (max-width: 768px) {
  .border-bottom-sm {
    border-bottom: 1px solid rgb(0, 0, 0, 0.2);
    margin: 0 14px 0 14px;
  }
}
</style>