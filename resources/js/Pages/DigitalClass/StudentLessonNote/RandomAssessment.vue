<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">Dashboard</li>
          <li class="breadcrumb-item active" aria-current="page">E-Learning</li>
        </ol>
      </nav>

      <div class="main-card mb-3">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

        <div class="row">
          <div class="col-md-8">

            <!-- Button to Toggle -->
            <div class="button-container ml-3">
              <button @click="toggleContent" class="mobile-toggle-button btn-success btn-sm">
                Take Assessment
              </button>
            </div>

            <div class="p-2 mobile-dropdown-content">
              <div class="col-md-3">
                <div style="background-color: #0B6914;" class="p-3 text-center">
                  <h1 style="font-size:15px; color: white;">Take Weekly Assessment</h1>
                </div>
                <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                  <p style="font-size:12px; color: black;"><span style="color: black; font-weight: 700;">Note:</span>
                    You
                    must finish the previous assessment before you can
                    assess the next.</p>
                </div>

                <div v-for="(week, ind) in weeks" :key="ind">
                  <inertia-link :href="'/digital_class/student_lesson_note/random_assessment/' + week.id">
                    <div class="mb-1 mx-2 text-center" :class="{ 'selected-week': week.id === selectedWeekId }" :style="{
                      'background-color': week.id === selectedWeekId ? '#7eb217' : '#D6DBD4',
                      'color': week.id === selectedWeekId ? '#FFFFFF' : '#000000',
                      'border': week.id === selectedWeekId ? '2px solid #FFFFFF' : 'none',
}
  ">
                      <span class="btn" style="font-weight: 700; font-size: 13px;">
                        {{ week.week_name }} Assessment
                        <span v-if="week.id === selectedWeekId">
                          <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                        </span>
                      </span>
                    </div>
                  </inertia-link>
                </div>

              </div>
            </div>

            <!-- Mobile view ends -->
            <!-- <div v-if="quizProp != null"> -->
            <div class="py-0 px-2" style="background-color: #038700; ">
              <div class=" row">
              <div class="col-md-4 text-white py-2" style="font-weight: 800; font-size: 15px;">
                Take Week {{ quizProp[0].week_id }} Assessment
              </div>
              <div class="col-md-4">
                <center>
                  <vue-countdown-timer @start_callback="startCallBack('event started')"
                    @end_callback="endCallBack('event ended')" :start-time="startTime" :end-time="endTime"
                    :interval="1000" :start-label="''" :end-label="''" label-position="begin" :end-text="'Event ended!'"
                    :day-txt="'days'" :hour-txt="'hours'" :minutes-txt="' :'" :seconds-txt="''">
                    <template slot="countdown" slot-scope="scope">
                      <button class="mb-2 mr-2 mt-2 btn btn-info btn-xl">
                        Time
                        <span class="badge badge-pill badge-light badge-xl" style="font-size: 15px"><strong>{{
                          scope.props.minutes }} :
                            {{ scope.props.seconds }}</strong>
                        </span>
                      </button>
                    </template>
                  </vue-countdown-timer>
                </center>
              </div>
              <div class="col-md-2"></div>
              <div class="col-md-1 my-auto pl-5 text-capitalize actions-icon-btn">
                <button class="btn btn-danger" @click="endExamButton()">Submit
                  <span class="badge badge-focus badge-dot badge-dot-lg"></span>
                </button>
              </div>
            </div>
            </div>
            <div class="card bg-gray">

              <div class="card-body" v-if="quizProp.length > 0">
                <p class="qr">Questions {{ currentQuestionIndex }} / {{ questionData.length }}</p>
                <div class="question">
                  <div>
                    <h3 class="q-title">
                      <span class="qm">?</span>
                    </h3>
                  </div>
                </div>

                <div class="row mt-5">
                  <div class="col-md-12">
                    <div v-for="(q, index) in questionItems" :key="index">
                      <multipleChoiceTiles v-if="q.style.name == 'Multiple Choice (Tiles)'"
                        @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                        :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                      <multipleChoiceList v-if="q.style.name == 'Multiple Choice (List)'"
                        @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                        :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                      <multipleChoiceShapes v-if="q.style.name == 'Multiple Choice (Shapes)'"
                        @sendAnswer="saveAnswer($event)" @visitNext="nextQuestion" @visitPrevious="previousQuestion"
                        :question="q" :quiz="quiz" :index="initialPage" :key="randomNum" />
                      <multipleChoiceTrueFalse v-if="q.style.name == 'True or False'" @sendAnswer="saveAnswer($event)"
                        @visitNext="nextQuestion" @visitPrevious="previousQuestion" :question="q" :quiz="quiz"
                        :index="initialPage" :key="randomNum" />
                    </div>
                    <div class="col-md-12 mt-4">
                      <div class="progress" style=" height: 10px">
                        <div class="progress-bar" role="progressbar"
                          :style="{ width: (currentQuestionIndex / questionData.length * 100) + '%' }"
                          aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                          <span class="progress-label text-alternate">{{ (currentQuestionIndex /
                            questionData.length * 100).toFixed(0) }}%</span>
                        </div>
                      </div>
                    </div>
                    <center class="mt-4"> <jw-pagination :items="questionData" @changePage="onChangePage" :pageSize="1"
                        :initialPage="initialPage" :key="initialPage" class="mb-4"></jw-pagination> </center>
                  </div>
                </div>
              </div>

              <div v-else>
                <div class="card-body">
                  <p class="text-center mt-5">No quiz available for this week yet. Enjoy your break!</p>
                  <!-- You can add more styling or customize the message as needed -->
                </div>
              </div>
            </div>
            <!-- </div> -->
          </div>

          <div class="col-md-4">
            <div class="card mb-3">
              <div class="p-3 text-center">
                <div class="btn btn-success py-2 px-2" style="font-size: 15px; font-weight: 700;">
                  <inertia-link href="/digital_class/student_lesson_note" class="text-white"
                    style="font-size: 15px; font-weight: 700; text-decoration: none">
                    <i class="fa fa-arrow-left mr-1"></i>Back To Subject assessment
                  </inertia-link>
                </div>
              </div>
            </div>

            <div class="large-dropdown-content order-2 order-sm-1">
              <div style="background-color: #0B6914;" class="p-2 text-center">
                <h1 style="font-size:15px; font-weight: 700; color: white;">Take Weekly Assessment</h1>
              </div>
              <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                <p style="font-size:12px;">
                  <span style="color: black; font-weight: 700;">Note:</span> You
                  must finish the previous assessment before you can
                  assess the next.
                </p>
              </div>

              <div class="card p-2 scroll-area-lg">
                <div class="" v-for="(week, ind) in weeks" :key="ind">
                  <inertia-link :href="'/digital_class/student_lesson_note/random_assessment/' + week.id">
                    <div class="mb-1 mx-2 text-center" :class="{ 'selected-week': week.id === selectedWeekId }" :style="{
                      'background-color': week.id === selectedWeekId ? '#7eb217' : '#D6DBD4',
                      'color': week.id === selectedWeekId ? '#FFFFFF' : '#000000',
                      'border': week.id === selectedWeekId ? '2px solid #FFFFFF' : 'none',
                    }">
                      <span class="btn" style="font-weight: 700; font-size: 13px;">
                        {{ week.week_name }} Assessment
                        <span v-if="week.id === selectedWeekId">
                          <img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
                        </span>
                      </span>
                    </div>
                  </inertia-link>

                </div>

              </div>
            </div>

          </div>

        </div>



      </div>
    </div>
  </transition>
</template>



<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueCircle from "vue2-circle-progress";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import moment from 'moment';
import Analytics from "./Analytics.vue";

import Trend from "vuetrend";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
import Vue from "vue";
Vue.use(rate);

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

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
import multipleChoiceTiles from "../../Quiz/Attempt/MultipleChoiceTiles.vue";
import multipleChoiceList from "../../Quiz/Attempt/MultipleChoiceList.vue";
import multipleChoiceShapes from "../../Quiz/Attempt/MultipleChoiceShapes.vue";
import multipleChoiceTrueFalse from "../../Quiz/Attempt/MultipleChoiceTrueFalse.vue";
import JwPagination from 'jw-vue-pagination';
Vue.component('jw-pagination', JwPagination);

export default {
  props: {
    quizProp: Object | Array,
    quizQuestion: Object | Array
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    VueCircle,
    Analytics,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    multipleChoiceList,
    multipleChoiceShapes,
    multipleChoiceTrueFalse,
    multipleChoiceTiles
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    const totalDuration = this.quizProp.reduce((sum, quiz) => {
      return sum + (parseInt(quiz.duration) || 0); 
    }, 0);
    return {
      heading: "Lesson Note",
      subheading: "E-Learning",
      icon: "vsm-icon pe-7s-display1",
      loading: false,
      showModal: false,
      startTime: moment(),
      computeStartTime: moment(),
      // endTime: moment().add(this.quizProp.duration, 'm'),
      endTime: moment().add(totalDuration, 'm'),
      questionItems: [],
      quiz: '',
      // quiz: [],
      questionData: this.quizQuestion,
      // questionData: [],
      randomNum: Math.random(),
      initialPage: 1,


      activeIndex: null,
      activeLessonIndex: null,
      activeIndex: null,
      selectedLearningObjective: null,
      subIndexs: null,
      subjectLesson: [],
      subId: this.$page.props.sub_id,
      userName: this.$page.props.auth.user.lname,
      schemeOfWorkId: '',
      currentQuestionIndex: 1,
      weeks: [],
      quizes: [],
      // user_id: this.$page.props.auth.user.id,
      // week_id: this.$page.props.active_week.week_id,
      // selectedWeekId: this.$page.props.quizProp.length > 0 ? this.$page.props.quizProp[0].week_id : this.$page.props.quizProp.week_id ,
      selectedWeekId: Number(this.$page.props.week_id),
      week_id: this.$page.props.week_id,
      test: '',
      correctAnswer: false,

    };
  },
  metaInfo() {
    return {
      title: "Lesson Notes",
    };
  },
  methods: {

    goBack() {
      window.history.back();
    },

    dismiss() {
      this.showPopup = false;
      this.showModal = false
    },

    loadWeeks() {
      this.loading = true;
      axios.get('/digital_class/student_lesson_note/weeks')
        .then(response => {
          this.weeks = response.data;
          this.loading = false;
        })
        .catch(error => {
          this.loading = false;
        });
    },

    handleInertiaLink() {
      eventBus.$emit('lesson-index-selected', this.subIndexs);
      // console.log('Emitted lesson index fron function:', this.subIndexs);
    },


    toggleContent() {
      const content = document.querySelector('.mobile-dropdown-content');
      const button = document.querySelector('.mobile-toggle-button');
      if (content.style.display === 'none' || content.style.display === '') {
        content.style.display = 'block';
        button.classList.add('active');
      } else {
        content.style.display = 'none';
        button.classList.remove('active');
      }
    },

    //
    // endExamButton() {
    //   this.$swal({
    //     icon: "warning",
    //     title: "End Assessment?",
    //     text: "Are you sure you want to perform this operation?",
    //     showCancelButton: true,
    //     confirmButtonText: "Yes Continue!",
    //     cancelButtonText: "No, Exit!",
    //     cancelButtonColor: "#d92550",
    //     showCloseButton: true,
    //   }).then((result) => {
    //     if (result.value) {
    //       this.endExam()
    //     } else {
    //       this.$swal("Cancelled", "Operation Cancelled", "info");
    //       this.Loading = false;
    //     }
    //   });
    // },
    endExamButton() {
      this.$swal({
        icon: "warning",
        title: "End Assessment?",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.endExam();
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.Loading = false;
        }
      });
    },
    startCallBack(x) {

    },
    endCallBack(event) {
      this.endExam()
    },

    endExam() {
      this.saveTime()
      const quizIds = [];

      if (Array.isArray(this.quizProp)) {
        this.quizProp.forEach(quiz => {
          quizIds.push(quiz.id);
        });
      } else if (this.quiz && typeof this.quiz.id !== 'undefined') {
        quizIds.push(this.quiz.id);
      }


      var formData = new Form({
        quiz_ids: quizIds,
        week_id: this.week_id,
        start: this.startTime,
        end: this.endTime,
      });
      
      formData.post('/digital_class/student_lesson_note/weekly_endExam')
        .then((res) => {
          toastr["success"]("Success", "Success");
          eventBus.$emit('exam-ended', res.data);
          this.removeBlurEventListener();
          const quizIdsParam = quizIds.join(',');
          // Include quizIds as a query parameter in the URL
          this.$inertia.visit(`/digital_class/student_lesson_note/completedRandom/${this.$page.props.auth.user.id}?quizIds=${quizIdsParam}`);
          // this.$inertia.visit("/digital_class/student_lesson_note/completedRandom/" + this.quiz[0].id + "/" + this.$page.props.auth.user.id);
        })
        .catch((err) => {
          // this.$swal("Error", "Errorrrrr", "error");
        })
    },
    removeBlurEventListener() {
      window.onblur = null;
    },


    getQuiz() {
      axios
        .get("/digital_class/student_lesson_note/get-quiz-random/" + this.$page.props.week_id)
        .then((res) => {
          this.quiz = res.data;
          this.handleShuffle("NO")
          this.randomNum = Math.random()
          this.nextQuestion()
        })
    },
   
    saveAnswer(event) {
      var formData = new Form({
        question: event.question,
        chosen: event.selectedAnswer,
        text: event.answer,
        week_id: this.week_id
      });
      formData.post('/digital_class/student_lesson_note/saveAnswer')
        .then((res) => {
          this.getQuiz();
          this.saveTime();
          //check for wrong answer and correct option
          // if (res.data.chosen_opton == res.data.correct_opton) {
          //   toastr["success"]("Correct answer!", "Success");
            // this.correctAnswer = true;
            // this.nextQuestion();
          // } 
          // else {
          //   // toastr["error"]("Wrong answer, please try again.", "Error");
          //   this.$swal("Wrong answer, please try again.", "Operation Cancelled", "error");
            
          //   this.correctAnswer = false;
          // }
          // No need to call getQuiz() unless you want to refresh quiz data
        })
        .catch((err) => {
          console.error('Error saving answer:', err); // Debugging statement
          swal("Error", "Error", "error");
        });
    },
    nextQuestion() {
      // if (this.correctAnswer) {
        this.randomNum = Math.random()
        this.questionData.forEach((q, index) => {
          if (q.id == this.questionItems[0].id) {
            this.initialPage = index + 2
          }
        });
        const currentQuestionIndex = this.questionData.findIndex(q => q.id === this.questionItems[0].id);
        if (currentQuestionIndex !== -1 && currentQuestionIndex < this.questionData.length - 1) {
          this.currentQuestionIndex = currentQuestionIndex + 2;
        }
        // this.correctAnswer = false;  // Reset for next question
      // }
      // else {
      //   toastr["error"]("Please choose the correct answer to proceed.", "Error");
      // }
      this.saveTime();

    },
    previousQuestion() {
      this.randomNum = Math.random()
      this.questionData.forEach((q, index) => {
        if (q.id == this.questionItems[0].id) {
          this.initialPage = (index + 2) - 2
        }
      });

      this.saveTime()
    },
    onChangePage(questionItems) {
      this.randomNum = Math.random()
      this.questionItems = questionItems;
       this.saveTime()
    },
    shuffle(array) {
      var currentIndex = array.length, temporaryValue, randomIndex;

      // While there remain elements to shuffle...
      while (0 !== currentIndex) {
        // Pick a remaining element...
        randomIndex = Math.floor(Math.random() * currentIndex);
        currentIndex -= 1;

        // And swap it with the current element.
        temporaryValue = array[currentIndex];
        array[currentIndex] = array[randomIndex];
        array[randomIndex] = temporaryValue;
      }


      return array;
    },

    handleShuffle(getShuffle) {
      if (Array.isArray(this.quiz)) {
        // Iterate through each quiz in the array
        this.quiz.forEach((quiz) => {
          if (quiz.enable_random === 'yes') {
            var UnDoneQuestions = [];
            var DoneQuestion = [];
            var AllQuestions = quiz.questions;

            AllQuestions.forEach((e) => {
              if (e.answer.length == 0) {
                UnDoneQuestions.push(e);
              } else {
                DoneQuestion.push(e);
              }
            });

            AllQuestions = [];
            DoneQuestion.forEach((e) => {
              AllQuestions.push(e);
            });

            UnDoneQuestions = this.shuffle(UnDoneQuestions);

            UnDoneQuestions.forEach((e) => {
              AllQuestions.push(e);
            });

            if (getShuffle == 'YES') {
              quiz.questionData = AllQuestions;
            }

            quiz.questionData.forEach((e, index) => {
              if (e.id == AllQuestions[index].id) {
                e.answer = AllQuestions[index].answer;
              }
            });
          } else {
            quiz.questionData = quiz.questions;
          }
        });

      }
    },

    saveTime() {
      const quizIds = this.quizProp.map((quiz) => {
        return quiz.id || 0;
      }, 0);
      var formData = new Form({
        id: quizIds,
        start: this.computeStartTime,
        week_id: this.quizProp[0].week_id
      });
      formData
        .post("/digital_class/student_lesson_note/saveTImeForWeeklyAssessment")
        .then((res) => {
          this.computeStartTime = this.computeStartTime.add(
            res.data.minutes,
            "m"
          );
          this.computeStartTime = this.computeStartTime.add(
            res.data.seconds,
            "s"
          );
        });
    },

    recordQuizVisit() {
      const quizData = this.quizProp.map((quiz) => {
        return {
          quiz_id: quiz.id || 0,
          scheme_of_work_id: quiz.scheme_of_work_id || null,
          lesson_note_id: quiz.lesson_id || null,
          week_id: quiz.week_id || null,


        };
      });
      axios
        .post("/digital_class/student_lesson_note/record-quiz-visit-weekly-assessment", {
          quizData: quizData,
          user_id: this.user_id,
        })
        .then((response) => {
          // Handle success if needed
          // console.log(response.data);
        })
        .catch((error) => {
          // Handle error if needed
          console.error("Error:", error);
        });
    }

  },
  computed: {
  },
  watch: {
    
  },
  created() {

  },
  mounted() {
    console.log(this.quizProp, 999);
    this.recordQuizVisit();
    this.handleShuffle("YES")
    this.loadWeeks()

    // Calculate total duration from quizProp array
    const totalDuration = this.quizProp.reduce((sum, quiz) => {
      return sum + (parseInt(quiz.duration) || 0); // Convert string duration to number
    }, 0);

    // Update endTime based on quiz_time_spent if it exists
    this.endTime = this.quizProp.quiz_time_spent[0]
      ? moment()
        .add(totalDuration, "m") // Use totalDuration here
        .subtract(this.quizProp.quiz_time_spent[0].minutes || 0, "m")
        .subtract(this.quizProp.quiz_time_spent[0].seconds || 0, "s")
      : moment().add(totalDuration, "m");

    console.log(this.endTime, 777);

    // Event handling for page unload and blur
    window.onbeforeunload = function () {
      eventBus.$emit("saveTimeEvent");
    };

    var blurCount = 0;
    window.onblur = function () {
      blurCount += 1; // Increment blurCount
      if (blurCount === 1) {
        window.alert("You just left this page.");
      }
      if (blurCount === 2) {
        window.alert("If you leave this page one more time your quiz will end.");
      }
      if (blurCount === 3) {
        eventBus.$emit("endExamEvent");
      }
    };

    // Listen for save and end exam events
    eventBus.$on("saveTimeEvent", () => {
      this.saveTime();
    });
    eventBus.$on("endExamEvent", () => {
      this.endExam();
    });
  },

  watch: {

  },
};
</script>

<style lang="scss" scoped>
.active-bg-color {
  background-color: honeydew !important
}

:deep label {
  font-size: 16px !important;

}

:deep .Rate .icon {
  margin: -5px !important;
  width: 20px !important;
  height: 23px !important;
}

@media (max-width: 768px) {

  :deep .Rate .icon {
    margin: -5px !important;
    width: 23px !important;
    height: 26px !important;
  }
}

:deep .ratingstyle .Rate__star {
  padding: -2px !important;
}

.lesson_note_subtopic:hover {
  background-color: lightblue;
  cursor: pointer;
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity 0s, transform 1s;
}

.slide-fade-enter,
.slide-fade-leave-to {
  opacity: 4s;
  transform: translateY(-20px);
}

:deep .q_multi_choice {
  // position: absolute;
  // top: -91px;
  // left: -63px;
  // color: #000000;

  position: absolute;
  top: -80px;
  left: 60px;
  color: #000000;
}

:deep .pe-7s-angle-left-circle {
  display: none !important;
}

:deep .pe-7s-angle-right-circle {
  display: none !important;
}

.selected-week {
  background-color: #7DB117 !important;
}

.selectedWeekId {
  width: 20px;
  height: 20px;
}

.mobile-dropdown-content {
  display: none;
}

.button-container {
  display: flex;
  justify-content: flex-end;
  margin-bottom: 10px;
}

.mobile-toggle-button {
  color: black;
  border: none;
  cursor: pointer;
  font-size: 15px;
  display: flex;
  display: none;
}

.mobile-toggle-button.active {
  background-color: #FDF0D3;
  color: black;
}

/* Style for the content */
.mobile-dropdown-content {
  background-color: #FDF0D3;
  border: 2px dotted black;
}

@media (max-width: 768px) {
  .mobile-dropdown-content {
    display: none;
  }

  .large-dropdown-content {
    display: none;
  }

  .mobile-toggle-button {
    display: block;

  }

  :deep .q_multi_choice {
    position: absolute !important;
    top: -91px !important;
    left: 47px !important;
    color: #000000 !important;
  }

  .border-bottom-sm {
    border-bottom: 1px solid rgb(0, 0, 0, 0.2);
    margin: 0 14px 0 14px;
  }

  // .large-dropdown-content {
  //   display: none;
  // }

  // .mobile-toggle-button {
  //   display: block;
  // }
}

.progress-circle {
  position: relative;
  width: 50px;
  height: 50px;
  display: inline-block;
  transform: rotate(-90deg);
}

.progress-circle-bg {
  fill: none;
  stroke: #ccc;
  stroke-width: 5;
  /* Adjust thickness as needed */
  stroke-dasharray: 125.6;
  /* Adjust based on the new radius */
}

.progress-circle-fill {
  fill: none;
  stroke: #4caf50;
  stroke-width: 5;
  stroke-dasharray: 125.6;
  transform-origin: center;
  transform: rotate(90deg);
  transition: stroke-dashoffset 0.5s;
}

.progress-label {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 10px;
}

.week-heading {
  font-size: 17px;
  font-weight: 600;
  cursor: pointer;
}

.lesson {
  font-size: 9px;
  color: #000000;
  font-weight: 500;
  // padding-right: 40px !important;
  // word-wrap: break-word;
}

.but {
  background: #7db117 !important;

}

.qm {
  background: #7DB117;
  padding-left: 3px;
  padding-right: 3px;
  font-size: 20px !important;
  height: fit-content;
  font-weight: 800;
  border-radius: 5px;
  color: #f8f8f8;
}

.qr {
  font-family: Poppins;
  font-size: 14px;
  font-weight: 600;
  line-height: 18px;
  letter-spacing: 0px;
  text-align: left;
  color: #747171;
}

.q-title {
  font-family: Poppins;
  font-size: 20px;
  font-weight: 600;
  line-height: 26px;
  letter-spacing: 0px;
  text-align: left;
  color: #000000;
}

.question {
  padding: 7px;
  background: #E4ECD4;
  border-radius: 8px;
}

.bg-gray {
  background: #f8f8f8 !important;
  padding: 20px !important;
}

:deep .modal-backdrop {
  background-color: rgba(0, 0, 0, 0.794) !important;
}

:deep .modal-content {
  /* border: 1px solid rgba(0, 0, 0, 0.2) !important; */
  /* border:  1rem solid #7DB117; */
  border-top: 0.5rem solid #7DB117;
  border-radius: 1.2rem !important;
  /* background-color: #e2f0d9 !important; */
  background-color: #FFFFFF !important;
}

:deep .modal-body {
  padding: 0 !important;
}

:deep .modal-dialog {
  margin-top: 9rem !important;
}

#alert {
  padding: 0 !important;
}

.popup .alert h3 {
  font-weight: 700;
  font-size: 18px;
  color: black;
}

.popup .alert p {
  font-weight: 500;
  font-size: 15px;
  color: black;
}

.popup .align-items-center {
  position: relative;
}

.popup .alert a {
  font-style: italic;
  font-size: 14px;
  color: #0963b1;
  font-weight: 700;
  text-decoration: none;
}

.popup .fa-times-circle-o {
  font-size: 2rem;
  cursor: pointer;
  color: #28a745;
  font-weight: 300;
  position: absolute;
  right: 17px;
  top: 10px;
}

.popup .alert i:hover {
  color: #28a745;
}
</style>
