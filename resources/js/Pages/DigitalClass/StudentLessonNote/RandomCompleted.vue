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
  
              <!-- Mobile View start-->
              <div class="p-2 mobile-dropdown-content">
              <div class="col-md-3">
                <div style="background-color: #0B6914;" class="p-3 text-center">
                  <h1 style="font-size:15px; color: white;">Take Weekly Assessment</h1>
                </div>
                <div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
                  <p style="font-size:12px; color: black;"><span style="color: black; font-weight: 800;">Note:</span>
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


              <div class="card-body p-5">
                <div class="card mb-5" style="border-radius: 10px !important">
                  <div class="" style="background: #f7efdf !important">
                    <div class="question">
                      <div class="row">
                        <div class="col-md-6">
                          <span class="qm mr-3">?</span>
                          <span class="q-title">
                            Assessment Completed
                          </span>
                        </div>
                        <div class="col-md-4">
                          <div class="d-flex">
                            <div class="pl-2">
                              <div style="
                                font-size: 15px;
                                color: #544e4e;
                                line-height: 20px;
                                border-right: 1px solid #000; 
                              " class="assessment">
                                {{ Number((Number(totalCorrectAnswerSum) / SumtotalExpectedMark) * 100).toFixed(1) }}%
                                <p style="font-size: 10px;">Score</p>
                              </div>
                            </div>
                            <div class="pl-2">
                              <div style="
                                font-size: 15px;
                                color: #544e4e;
                                line-height: 20px;
                                border-right: 1px solid #000; 
                              " class="assessment">
                                {{ questionCount }}
                                <p style="font-size: 10px;">Questions</p>
                              </div>
                            </div>
                            <div class="pl-2">
                              <div style="
                                font-size: 15px;
                                color: #544e4e;
                                line-height: 20px;
                              " class="assessment">
                                {{ Number(SumOftotalCorrectAnswer) }}
                                <p style="font-size: 10px;">Correct</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body bg-gray px-md-5 px-sm-1">
                    <div class="main p-3">
                      <div v-if="Number((Number(totalCorrectAnswerSum) / SumtotalExpectedMark) * 100) < 50"
                        class="body-div mt-3" style="
                                background-color: #f8f8f8;
                                text-align: center;
                              ">
                        <div class="card p-md-4" style="border-top: 4px solid #7db117 !important">
                          <div class="card-body">
                            <div>
                              <img class="img-fluid" src="/images/dont_give_up.png" alt="" />
                            </div>
                            <div class="p-md-4 p-sm-1">
                              <div>
                                <h2 style="
                                          font-weight: 700;
                                          color: #000000;
                                          font-size: 20px;
                                        ">
                                  Don’t Give Up !!!
                                </h2>
                              </div>
                              <div style="text-align: center; border: 1px dashed #dbdbdb" class="mt-3 mb-3 p-2">
                                <div>
                                  <h5 class="mb-md-3 text-sm c" style="
                                    font-weight: 500;
                                    color: #353333;
                                    font-size: 15px;
                                  ">
                                    Take a moment to review the Note again,
                                    to help you understand the concept.
                                  </h5>
                                  <p class="text-sm c" style="
                                    font-weight: 500;
                                    color: #353333;
                                    line-height: 10px;
                                    font-size: 12px;
                                    font-style: italic;
                                  ">
                                    Keep Pushing forward and success will be
                                    within reach.
                                  </p>
                                </div>
                              </div>
                            </div>
                            <div class="row" style="margin-top: 20px !important">
                              <div class="col-md-6">
                                <inertia-link href="/digital_class/student_lesson_note">

                                    <button class="p-2" style="
                                      background: #7db117 !important;
                                      color: #f8f8f8;
                                      border-radius: 4px;
                                    ">
                                      REVIEW NOTE
                                    </button>
                                </inertia-link>
                              </div>
                              <div class="col-md-6">
                                <inertia-link :href="'/digital_class/student_lesson_note/random_assessment/'+week_id">
                                <button class="p-2" style="
                                  background: #7db117 !important;
                                  color: #f8f8f8;
                                  border-radius: 4px;
                                ">
                                  RETAKE ASS.
                                </button>
                            </inertia-link>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
  
                      <!-- /// ard for score higher than 50% -->
                      <div v-else class="body-div mt-3" style="
                                background-color: #f8f8f8;
                                text-align: center;
                              ">
                        <div class="card p-md-4" style="border-top: 4px solid #7db117 !important">
                          <div class="card-body">
                            <div>
                              <img class="img-fluid" src="/images/well_done.png" alt="" />
                            </div>
                            <div class="p-md-4 p-sm-1">
                              <div>
                                <h2 style="
                                  font-weight: 700;
                                  color: #000000;
                                  font-size: 20px;
                                ">
                                  Great Job {{ $page.props.auth.user.lname }} !!!
                                </h2>
                              </div>
  
                            </div>
                            <div style="margin-top: 20px !important">
  
                              <div class="">
  
                                <button class="p-2" style="
                                  background: #7db117 !important;
                                  color: #f8f8f8;
                                  border-radius: 4px;
                                " @click="proceedToNextLesson">
                                  <!-- <inertia-link
                                    :href="'/digital_class/student_lesson_note/lesson_content/' + scheme_of_work_id"> -->
                                  PROCEED TO NEXT LESSON <i class="fa fa-arrow-right mr-2"></i>
                                  <!-- </inertia-link> -->
                                </button>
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
  
            <div class="col-md-4">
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
  
  export default {
    props: {
        // question: Object,
        quizData: Array,
        examinedData: Object | Array,
        questionCount: Number,
        totalMark: Number,
        totalCorrectAnswerSum: Number,
        SumOftotalCorrectAnswer:Number,
        SumtotalExpectedMark: Number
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
    },
    layout: (h, page) => h(Main, [page]),
    data() {
      return {
        heading: "Lesson Note",
        subheading: "E-Learning",
        icon: "vsm-icon pe-7s-display1",
        loading: false,
        showModal: false,
        QuizOptionsData: 4,
        activeIndex: null,
        activeLessonIndex: null,
        activeIndex: null,
        selectedLearningObjective: null,
        subIndexs: null,
        subjectLesson: [],
        subId: this.$page.props.quizData.subject_id,
        userName: this.$page.props.auth.user.lname,
        schemeOfWorkId: '',
        currentLessonIndex: 0,
        selectedWeekId: Number(this.$page.props.examinedData[0].week_id),
        week_id: this.$page.props.examinedData[0].week_id,
        weeks: [],
      };
    },
    metaInfo() {
      return {
        title: "Lesson Notes",
      };
    },
    methods: {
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
  
      proceedToNextLesson() {
        // Find the index of the current lesson in the subjectLesson array
        const currentIndex = this.subjectLesson.findIndex(
          lesson => lesson.scheme_of_work_id === this.quizData.scheme_of_work_id
        );
  
        // Check if there is a next lesson
        if (currentIndex < this.subjectLesson.length - 1) {
          // Start from the next lesson
          for (let i = currentIndex + 1; i < this.subjectLesson.length; i++) {
            const nextLessonSchemeOfWorkId = this.subjectLesson[i].scheme_of_work_id;
  
            // Check if the next lesson's scheme_of_work_id is different from the current one
            if (nextLessonSchemeOfWorkId !== this.quizData.scheme_of_work_id) {
              // Concatenate the scheme_of_work_id to the inertia-link
              const nextLessonLink = `/digital_class/student_lesson_note/lesson_content/${nextLessonSchemeOfWorkId}`;
  
              // Navigate to the next lesson
              this.$inertia.visit(nextLessonLink);
              return; // Exit the loop once a different lesson is found
            }
          }
  
          // If you reach here, it means no different lesson was found
          this.$swal(
            "You have completed all quizzes set for your class.");
        } else {
          // You've reached the last lesson
          this.$swal(
            "You have completed all quizzes set for your class.");
        }
      },
  
      goBack() {
        window.history.back();
      },
  
     
      dismiss() {
        this.showPopup = false;
        this.showModal = false
      },
    
      toggleContent() {
        const content = document.querySelector(".mobile-dropdown-content");
        const button = document.querySelector(".mobile-toggle-button");
        if (content.style.display === "none" || content.style.display === "") {
          content.style.display = "block";
          button.classList.add("active");
        } else {
          content.style.display = "none";
          button.classList.remove("active");
        }
      },
   
      
    },
    mounted() {
        this.loadWeeks()
      
  
      
    },
  
    computed: {
  
   
     
    },
  
    created() {
  
      const lesson_note_Id = this.$page.props.quizData.id;
      localStorage.setItem('lesson_note_Id', lesson_note_Id); 
  
      // Save scheme_of_work_id to local storage
      const schemeOfWorkId = this.$page.props.quizData.scheme_of_work_id;
      localStorage.setItem('scheme_of_work_id', schemeOfWorkId);
    },
  
    watch: {},
  };
  </script>
    
  <style scoped lang="scss">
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
  
  .current-quiz {
    background-color: yellow;
    /* or any other highlighting style */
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
  
  .qm {
    background: #7DB117;
    padding-left: 7px;
    padding-right: 7px;
    font-size: 20px !important;
    height: fit-content;
    font-weight: 800;
    border-radius: 5px;
    color: #f8f8f8;
  }
  
  .q-title {
    font-size: 15px;
    font-weight: 700;
  
  }
  
  .mobile-dropdown-content {
    display: none;
  }
  
  .button-container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 10px;
    margin-right: 20px !important;
    margin-top: 10px !important;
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
    background-color: #fdf0d3;
    color: black;
  }
  
  .mobile-dropdown-content {
    background-color: #fdf0d3;
    border: 2px dotted black;
  }
  
  @media (max-width: 768px) {
  
    .bg-gray {
      background: #f8f8f8 !important;
      padding: 5px !important;
    }
  
    .mobile-dropdown-content {
      display: none;
    }
  
    .large-dropdown-content {
      display: none;
    }
  
    .mobile-toggle-button {
      display: block;
    }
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
  }
  
  .question {
    padding: 10px;
    // background: #e4ecd4;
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
  
  .bg-gray {
    background: #f8f8f8 !important;
    padding: 20px !important;
  }
  
  
  </style>
    