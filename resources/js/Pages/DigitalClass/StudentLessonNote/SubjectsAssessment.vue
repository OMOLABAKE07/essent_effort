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

                <div class="card">
                    <div class="row p-3 m-0" style="background-color: #0B6914;">
                        <div class="col-md-8">
                            <span class="text-sm" style="font-size:20px; font-weight: 700; color: white;">
                                {{ subjectLesson.length > 0 ? subjectLesson[0].subject_name : '' }} OUTLINE
                            </span>
                        </div>
                        <div class="col-md-4 text-right">
                            <span style=" font-size: 13px; color: black; background-color: #FDFEF4;" class="btn"
                                @click="goBack">
                                <i class="fa fa-arrow-left mr-2"></i> Back
                            </span>
                        </div>
                    </div>

                    <div class="row my-5">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div class="col-md-1"></div>
                        <div class="col-md-12 col-lg-6 order-2 order-sm-1 mb-4">
                            <div v-for="(week, index) in uniqueWeeks" :key="index" class="mb-4">
                                <div class="week-heading text-sm ml-2" @click="toggleLessonNotes(index)">
                                    <img src="/images/Vector_icon.png" class="mr-3 w-5" alt="">
                                    <span style="font-weight: 800; font-size: 18px;"> {{ (week.week_name) }}: <span
                                            style="font-weight: 400; font-size: 17px;">Outline</span></span>
                                    <!-- <div class="float-right mr-2"> -->

                                    <span class="fa fa-angle-down ml-3 mt-1" v-if="activeIndex !== index" style="
                                      font-weight: 800 !important;
                                      font-size: 17px;
                                    "></span>
                                    <span v-else class="fa fa-angle-up ml-3 mt-1" style="
                                      font-weight: 800 !important;
                                      font-size: 13px;
                                    "></span>
                                    <!-- </div> -->
                                </div>
                                <transition name="slide-fade">
                                    <div class="lesson-notes pl-5" v-if="activeIndex === index">
                                        <div v-for="(topic, topicIndex) in week.subtopics" :key="topicIndex">
                                            <div class="topic-heading text-sm ml-2">
                                                <span class="week-heading"> Topic:</span>
                                                <span class="week-heading text-uppercase">
                                                    {{ (topic.topic) }}
                                                </span>
                                                <div v-for="(sub, subIndex) in topic.subtopics" :key="subIndex"
                                                    class="lesson_note_subtopic"
                                                    :class="{ 'active-lesson': subIndex === activeLessonIndex }"
                                                    style="border: 1px solid black; cursor: pointer; display: flex; 
                                                    padding-top: 10px !important; background-color: honeydew !important;
                                                    justify-content: space-between; margin-bottom: 10px; padding: 0 10px;">
                                                    <div style="flex: 1;">
                                                        <span class="mb-2"
                                                            style="font-size: 14px; font-weight: 800; color: #000000;">
                                                            Lesson {{ subIndex + 1 }}:
                                                        </span>
                                                        <div>
                                                            <p class="lesson">{{ (sub.subtopic) }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2" style="flex-shrink: 0;">
                                                        <span class="btn btn-alternate text-white py-2 px-2 mr-1"
                                                            v-if="sub.lesson_id != null"
                                                            @click="showLessonModal(sub.scheme_of_work_id, topicIndex, subIndex)"
                                                            style="font-size: 11px; color: black;">
                                                            <span>View Note</span>
                                                        </span>
                                                        <!-- <span class="btn btn-primary"
                                                            v-if="sub.qz_scheme_of_work_id != null && quizVisitCount > 1"
                                                            @click="$event.stopPropagation()">
                                                            <inertia-link style="text-decoration: none;"
                                                                :href="'/digital_class/student_lesson_note/student_assessment/' + sub.scheme_of_work_id">
                                                                <span class="py-0 px-1"
                                                                    style="font-size: 11px; color: black;">Take
                                                                    Quiz
                                                                </span>
                                                            </inertia-link>
                                                        </span> -->
                                                        <span v-if="sub.qz_scheme_of_work_id != null">
                                                            <template>
                                                                <span v-if="quizVisitCount >= 1">
                                                                    <span class="btn btn-secondary"
                                                                        style="cursor: not-allowed; text-decoration: none;">
                                                                        <span class="py-0 px-1"
                                                                            style="font-size: 11px; color: white;">Take
                                                                            Quiz</span>
                                                                    </span>
                                                                </span>

                                                                <inertia-link v-else class="btn btn-primary"
                                                                    style="text-decoration: none;"
                                                                    :href="'/digital_class/student_lesson_note/student_assessment/' + sub.scheme_of_work_id">
                                                                    <span class="py-0 px-1"
                                                                        style="font-siz: 11px; color: black;">Take
                                                                        Quiz</span>
                                                                </inertia-link>
                                                            </template>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </transition>

                            </div>
                        </div>

                        <div class="col-md-12 col-lg-4 order-1 order-lg-2 mb-4 m-2">
                            <div style="border: 2px dotted black;">
                                <div class="p-3">
                                    <h4 style="font-weight: 900; font-size: 16px;">Welcome {{ userName }} ...</h4>
                                    <p style="font-size: 13px; font-weight: 700;">You are on your journey to Greatness
                                    </p>
                                </div>
                                <div style="margin-top: -90px;">
                                    <img src="/images/Frame_3470989-removebg-preview.png" class="image-fluid w-100"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="">
                <b-modal class="custom-modal" v-model="showModal" hide-footer :no-close-on-backdrop="true" hide-header
                    :hide-header-close="true">
                    <div class="popup">
                        <div class="alert show " role="alert" id="alert">
                            <div class=" mt-4">
                                <i class="fa fa-times-circle-o" aria-hidden="true" @click="dismiss"></i>
                                <div class="px-md-5 pt-md-3">
                                    <h3 class="text-center" style="font-size: 25px; font-weight: 800;">Learning Outcome:
                                    </h3>
                                    <div class="d-flex" style="position: relative;">
                                        <div>
                                            <img src="/images/emoji_Hi.png" class="image-fluid" alt="">
                                        </div>
                                        <h3
                                            style="font-size: 20px; top: 38px; left: 94px; font-weight: 700; position: absolute;">
                                            {{ userName }} ...</h3>
                                    </div>
                                    <div style="margin-left: 50px;">
                                        <p class="mt-3" style="font-size: 15px; font-weight: 700px;">By the end of this
                                            lesson, You should be able to:</p>
                                        <ul>
                                            <li> {{ selectedLearningObjective }}</li>
                                        </ul>
                                        <p>Let's get started</p>
                                    </div>
                                    <div class="text-center">
                                        <inertia-link
                                            :href="'/digital_class/student_lesson_note/lesson_content/' + schemeOfWorkId"
                                            @click="handleInertiaLink" class="btn btn-success text-white">Let's Get
                                            Started
                                            Now</inertia-link>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </b-modal>
            </div>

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


library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    props: {
        // subjectLesson: Array,
        userName: String | Array | Object
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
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
            activeIndex: null,
            activeLessonIndex: null,
            selectedLearningObjective: null,
            subIndexs: null,
            subjectLesson: [],
            subId: this.$page.props.subId,
            schemeOfWorkId: '',
            quizVisitCount: 0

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

        capitalizeFirstLetter(word) {
            return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
        },
        capitalizeLetter(word) {
            return word.toUpperCase();
        },
        dismiss() {
            this.showPopup = false;
            this.showModal = false
        },

        fetchSubjectTopic() {
            this.loading = true;
            axios.get(`/digital_class/student_lesson_note/subject_assessment/lesson/${this.subId}`)
                .then((response) => {
                    this.subjectLesson = response.data[0];
                    this.quizVisitCount = response.data[1].count;
                })
                .catch((error) => {
                    this.loading = false;
                    console.error(error);
                })
                .finally(() => (this.loading = false));
        },


        toggleLessonNotes(index) {
            if (this.activeIndex === index) {
                this.activeIndex = null;
            } else {
                this.activeIndex = index;
            }
        },
        showLessonModal(schemeOfWorkId, topicIndex, subIndex) {
            // Store the learning_objective of the selected subtopic
            this.selectedLearningObjective = this.uniqueWeeks[this.activeIndex].subtopics[topicIndex].subtopics[subIndex].learning_objective;
            this.subIndexs = subIndex + 1;
            // eventBus.$emit('lesson-index-selected', this.subIndexs);
            // Set the scheme_of_work_id to be used in the link
            this.schemeOfWorkId = schemeOfWorkId;


            // Show the modal
            this.showModal = true;
            this.activeLessonIndex = subIndex;
        },

        handleInertiaLink() {
            eventBus.$emit('lesson-index-selected', this.subIndexs);
            // console.log('Emitted lesson index fron function:', this.subIndexs);
        },

        saveTime() {
            var formData = new Form({
                id: this.quiz.id,
                start: this.computeStartTime,
            })
            formData.post('/quiz/client/saveTIme')
                .then((res) => {
                    this.computeStartTime = this.computeStartTime.add(res.data.minutes, 'm')
                    this.computeStartTime = this.computeStartTime.add(res.data.seconds, 's')
                })
        },
    },
    mounted() {
        this.fetchSubjectTopic(this.subId)
        this.toggleLessonNotes(0)

        window.onbeforeunload = function () {
            eventBus.$emit("saveTimeEvent");
        }

        var blurCount = 0
        window.onblur = function () {
            blurCount = blurCount + 1
            if (blurCount == 1) {
                window.alert('You just left this page.')
            }
            if (blurCount == 2) {
                window.alert('If you leave this page one more time your quiz will end.')
            }
            if (blurCount == 3) {
                eventBus.$emit("endExamEvent");
            }
        }
        console.log(saveTime(), 333);
    },
    created() {

    },
    computed: {

        uniqueWeeks() {
            // Modify your uniqueWeeks computation to group by week and then by topic
            const uniqueWeeks = [];
            this.subjectLesson.forEach(sub => {
                const existingWeek = uniqueWeeks.find(week => week.week_name === sub.week_name);
                if (existingWeek) {
                    const existingTopic = existingWeek.subtopics.find(topic => topic.topic === sub.topic);
                    if (existingTopic) {
                        existingTopic.subtopics.push({
                            ...sub,
                            learning_objective: sub.learning_objective,
                        });
                    } else {
                        existingWeek.subtopics.push({
                            topic: sub.topic,
                            subtopics: [{
                                ...sub,
                                learning_objective: sub.learning_objective,
                            }],
                        });
                    }
                } else {
                    uniqueWeeks.push({
                        week_name: sub.week_name,
                        subtopics: [{
                            topic: sub.topic,
                            subtopics: [{
                                ...sub,
                                learning_objective: sub.learning_objective,
                            }],
                        }],
                    });
                }
            });
            return uniqueWeeks;
        },
    },

    watch: {

    },
};
</script>
<style scoped>
.active-bg-color {
    background-color: honeydew !important
}

.lesson_note_subtopic:hover {
    background-color: lightblue;
    cursor: pointer;
}

/* .lesson_note_subtopic{
    margin-left: 10px !important;

} */

.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: opacity 0s, transform 1s;
}

.slide-fade-enter,
.slide-fade-leave-to {
    opacity: 4s;
    transform: translateY(-20px);
}

.week-heading {
    font-size: 13px;
    font-weight: 900;
    cursor: pointer;
}

.lesson {
    font-size: 12px;
    color: #000000;
    font-weight: 500;
}

.boby {
    font-family: 'Rubik', sans-serif;
}

.active-week {
    background-color: #DEDDDB;
}

.active-lesson {
    background-color: #DEDDDB;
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

@media (max-width: 768px) {

    .view_note {
        margin-left: 100px !important;

    }


}
</style>
