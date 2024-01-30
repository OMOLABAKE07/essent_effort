<template>
  <div>
    <transition name="fade" mode="out-in">
      <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">
              Teacher LessonNote
            </li>
          </ol>
        </nav>

        <div class="main-card mb-3 card">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <div class="card-header p-1 px-4 shadow-md" style="
                    background-color: #fff5e1 !important;
                    border-bottom: none !important;
                  "></div>
                <div class="card mt-4 mt-lg-4 mt-md-4">
                  <div class="card-header px-4" style="background-color: #038700">
                    <div class="d-flex px-2">
                      <div>
                        <strong style="
                            color: #ffffff;
                            font-weight: 500;
                            font-size: 15px !important;
                          ">{{ week_name && week_name }} :</strong>
                        <strong style="
                            color: #ffffff;
                            font-weight: 400;
                            font-size: 14px !important;
                          ">Topics</strong>
                      </div>
                    </div>
                    <div class="ml-auto">
                      <button class="btn btn-sm btn-white p-1" style="
                          font-size: 17px;
                          background-color: #f6f9f2 !important;
                        " @click="goBack">
                        <i class="fa fa-arrow-left mr-2"></i>Back
                      </button>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row mt-lg-2 mt-2 mt-sm-1">
                      <div class="col-md-6">
                        <!-- <div class="" style="background-color: transparent !important">
                          <div class="p-3 mt-2">
                            <div v-for="(topic, index) in topics" :key="index" class="mb-4">
                              <span class="week-heading card-header d-flex justify-content-between" style="
                                font-size: 15px;
                                background-color: #b4cd93 !important;
                                border-bottom: none !important;
                              " @click="toggleLessonNotes(index)">
                                <div>
                                  <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="" />
                                  <strong class="text-capitalize" style="color: #000000 !important">Topic :</strong>
                                  <span style="color: #000000 !important" class="pl-md-3 text-sm">{{ topic.topic }}</span>
                                </div>
                                <div class="float-left mr-2">
                                  <span v-if="topic && topic.showLessonNotes == true"
                                    class="fa fa-angle-up ml-auto float-right mr-2" style="
                                    font-weight: 800 !important;
                                    font-size: 13px;
                                  "></span>
                                  <span class="fa fa-angle-down ml-auto float-right mr-2"
                                    v-if="topic && topic.showLessonNotes == false" style="
                                    font-weight: 800 !important;
                                    font-size: 17px;
                                  "></span>
                                </div>
                              </span>
                              <transition name="slide-fade">
                                <div v-if="topic && topic.showLessonNotes" class="lesson-notes card-body"
                                  style="background: #f6f9f2 !important">
                                  <ul class="list">
                                    <li class="mb-2 px-2 card" v-for="(subtopic, subtopicIndex) in topic.subtopics"
                                      :key="subtopicIndex">
                                      <div class="d-flex">
                                        <div class="w-70">
                                          <p class="lesson p-2" style="color: #000000 !important">
                                            <template v-if="subtopic.lesson_content !== null">
                                              <inertia-link
                                                :href="'/digital_class/teacher_lesson_note/view_content/' + subtopic.scheme_of_work_id"
                                                style="text-decoration: none;">
                                                <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                                  {{ subtopicIndex + 1 }} :
                                                </strong>&nbsp;
                                                <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                              </inertia-link>
                                            </template>
                                            <template v-else>
                                              <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                                +
                                                1 }} :</strong>&nbsp;
                                              <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                            </template>
                                          </p>
                                        </div>
                                      </div>
                                    </li>
                                  </ul>
                                </div>
                              </transition>
                            </div>
                          </div>
                        </div> -->
                        <div class="" style="background-color: transparent !important">
                          <div class="p-3 mt-2">
                            <div v-for="(topic, index) in topics" :key="index" class="mb-3">

                              <div  v-b-toggle="'collapse' + index" variant="primary"  class="p-2 mb-4 d-flex justify-content-between" style="
                                  font-size: 15px;
                                  font-weight: 800;
                                  background-color: #b4cd93 !important;
                                  border-bottom: none !important; 
                                  border-radius: 5px;
                                " @click="toggleCollapse(index)">
                                <div  class="d-flex ">
                                  <div class="d-flex my-auto">
                                    <div class="mr-2"><img src="/images/Vector_icon.png" class="image-fluid" style="width: 23px; height: auto;" alt="" /></div>
                                    <div class="text-capitalize" style="color: #000000 !important">Topic:</div>
                                  </div>
                                  <div style="color: #000000 !important; font-size: 13px;" class="pl-md-3 text-sm w-80">
                                    {{ topic.topic}}
                                  </div>
                                </div>
                                <div class="float-left mr-2 my-auto">
                                  <span v-if="topic && topic.showLessonNotes == true"
                                    class="fa fa-angle-up ml-auto float-right mr-2" style="
                                      font-weight: 800 !important;
                                      font-size: 23px; ">
                                  </span>
                                  <span class="fa fa-angle-down ml-auto float-right mr-2"
                                    v-if="topic && topic.showLessonNotes == false" style="
                                      font-weight: 800 !important;
                                      font-size: 23px;
                                    ">
                                  </span>
                                </div>
                              </div>
                              <template v-for="(subtopic, subtopicIndex) in topic.subtopics">
                                <b-collapse :id="'collapse' + index" class="mt-2" :visible="index === 0" :key="subtopicIndex">
                                  <b-card>
                                    <p class="card-text lesson p-2" style="color: #000000 !important">
                                      <template v-if="subtopic.lesson_content !== null">
                                        <inertia-link
                                          :href="'/digital_class/teacher_lesson_note/view_content/' + subtopic.scheme_of_work_id"
                                          style="text-decoration: none;">
                                          <strong style="color: #000000 !important">Sub-Topic &nbsp;
                                            {{ subtopicIndex + 1 }} :
                                          </strong>&nbsp;
                                          <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                        </inertia-link>
                                      </template>
                                      <template v-else>
                                        <strong style="color: #000000 !important">Sub-Topic &nbsp; {{ subtopicIndex
                                          +
                                          1 }} :</strong>&nbsp;
                                        <span style="font-weight: 400 !important">{{ subtopic.subtopic }}</span>
                                      </template>
                                    </p>
                                  </b-card>
                                </b-collapse>
                              </template>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <div v-for="(topic, index) in topics" :key="index"
                          class="card mt-4 mt-lg-5 mt-md-5 shadow-md w-md-75 w-100" style="
                            border-radius: 13px !important;
                            background-color: #fafffc !important;
                          ">
                          <div class="card-body card_hover">
                            <div>
                              <inertia-link
                                :href="`/digital_class/teacher_lesson_note/show_quiz_report/?weekId=${weekId}&sessTermId=${sessTermId}&classDescId=${classDescId}&progId=${progId}&subjectId=${subjectId}&topic=${topic.topic}`"
                                style="text-decoration: none;">
                                <div class="row">
                                  <div class="ml-2 mb-3"
                                    style="background-color: #0a6914 !important;
                                    border-radius: 10px;
                                    color: white;
                                    font-weight: 500;"
                                  >
                                    <div class="px-3 py-2">
                                      <span>
                                        {{ topic.topic }}
                                      </span>
                                    </div>
                                  </div>
                                  <div class="col-md-12 mb-4 mt-4 mt-sm-3 mt-lg-4 mt-md-4">
                                    <div class="" style="margin-left:33px">
                                        <img style="
                                          font-weight: 700 !important; width: 23px; height: auto;
                                        " src="/images/Assessment.png" alt="" class="image-fluid mr-2" />
                                      <span style="
                                          font-weight: 700;
                                          font-size: 600;
                                          color: #000000;
                                        ">
                                        Week Assessment:{{ topic.totalQuizCount }}
                                      </span>
                                    </div>
                                  </div>
                                </div>
                              </inertia-link>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer">
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
<style scoped>
.btn-g {
  color: #f5f5f5;
  background: #0a6914 !important;
  font-weight: 500;
  font-size: 14px !important;
  border-radius: 35px !important;
}

@media (max-width: 768px) {
  .g {
    width: 100% !important;
  }

}
</style>
    
<script>
import vueEasyPrint from "vue-easy-print";
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";

import vSelect from "vue-select";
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
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    vueEasyPrint,
  },

  props: {
    classDescId: String,
    weekId: String,
    subjectId: String,
    progId: String,
    sessTermId: String,
  },
  data() {
    return {
      session_term: {},
      student_analytics: [],
      heading: "School LIN Request",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",

      loading: false,
      all_student_request: {},
      form: {},
      topics: [],
      week_Topic: [],
      week_name: '',
      main_topic: [],
      // weekId: this.$page.props.weekId,
      showLessonNotes: false
    };
  },
  methods: {

    goBack() {
      window.history.back();
    },

    //func to get scheme
    getScheme() {
      this.loading = true;
      axios
        .get("/digital_class/teacher_lesson_note/get_topic", {
          params: {
            weekId: this.weekId,
            sessTermId: this.sessTermId,
            classDescId: this.classDescId,
            progId: this.progId,
            subjectId: this.subjectId,
          }
        })
        .then((res) => {
          this.main_topic = res.data
          this.week_Topic = res.data[0].week_name
          this.week_name = this.week_Topic
          // Organize the data into topics and subtopics
          this.topics = this.fetchTopicSubtopic(res.data);
          this.loading = false;
        })
        .catch((err) => {
          // Handle errors
          this.loading = false;
        });
    },
    calculateTotalQuizCount() {
      let totalQuizCount = 0;
      this.topics.forEach(topic => {
        topic.subtopics.forEach(subtopic => {
          totalQuizCount += subtopic.quiz_count || 0; // Ensure to handle null values
        });
      });
      return totalQuizCount;
    },
    fetchTopicSubtopic(data) {
      const topics = [];
      data.forEach(item => {
        const existingTopic = topics.find(topic => topic.topic === item.topic);
        if (existingTopic) {
          existingTopic.subtopics.push({
            subtopic: item.subtopic,
            weekId: item.week_id,
            scheme_of_work_id: item.scheme_of_work_id,
            lesson_content: item.content,
            quiz_count: item.quiz_count || 0,
          });
          // Increment the totalQuizCount for the existing topic
          existingTopic.totalQuizCount = (existingTopic.totalQuizCount || 0) + (item.quiz_count || 0);
        } else {
          topics.push({
            topic: item.topic,
            showLessonNotes: false,
            subtopics: [{
              subtopic: item.subtopic,
              weekId: item.week_id,
              scheme_of_work_id: item.scheme_of_work_id,
              lesson_content: item.content,
              quiz_count: item.quiz_count || 0,
            }],
            totalQuizCount: item.quiz_count || 0,
          });
        }
      });
      return topics;
    },
    // ...
    // ...
    toggleCollapse(index) {
      // Toggle the showLessonNotes property for the clicked topic
      this.topics[index].showLessonNotes = !this.topics[index].showLessonNotes;
    },

    toggleLessonNotes(index) {
      // Close all other topics
      this.topics.forEach((topic, i) => {
        if (i !== index) {
          topic.showLessonNotes = false;
        }
      });

      // Toggle the selected topic
      this.topics[index].showLessonNotes = !this.topics[index].showLessonNotes;
    },

    // toggleContent() {
    //   const content = document.querySelector(".mobile-dropdown-content");
    //   const button = document.querySelector(".mobile-toggle-button");
    //   if (content.style.display === "none" || content.style.display === "") {
    //     content.style.display = "block";
    //     button.classList.add("active");
    //   } else {
    //     content.style.display = "none";
    //     button.classList.remove("active");
    //   }
    // },
  },
  computed: {},
  created() {
  },

  mounted() {

    this.getScheme()

    this.$watch('topics', (newVal, oldVal) => {
      if (newVal.length > 0) {
        this.toggleLessonNotes(0);
      }
    });
  },

  watch: {

  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped lang="scss">
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity 0s, transform 1s;
}

.slide-fade-enter,
.slide-fade-leave-to {
  opacity: 4s;
  transform: translateY(-50px);
}

.list {

  li {

    &:hover {
      background-color: #e6ffe6;
      // background-color: #e6f7ff;
    }
  }
}

.card_hover:hover {
  background-color: #e6ffe6;
}
</style>
    
   
    
