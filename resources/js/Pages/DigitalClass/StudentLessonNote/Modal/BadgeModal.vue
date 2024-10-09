<template>
    <!-- Modal to show Students Lesson analytics question -->
    <b-modal id="badge-analytics" class="custom-modal" v-if="badgePoint[0].status === 'pending'" v-model="showModal3" hide-footer :no-close-on-backdrop="true"
        hide-header :hide-header-close="true">
        <div class="popup">
            <div class="card alert show pt-md-4 px-md-5" style="border-top: 1px solid #7db117 !important">
                <div>
                    <div class="text-center mb-2">
                        <div class="mb-3" style="font-weight: 800">
                            <img src="/images/lessonNote-badge1.png" alt="Badge">
                        </div>
                        <h5 style="font-style: italic; font-size: 25px; font-weight: 900;">
                            <strong> Hoorayyy!!!!!!!</strong>
                        </h5>
                    </div>
                    <div class="my-4">
                        <h5 style="border: 2px dotted #0000; text-align: justify;">
                            <strong>You’ve just earned <span style="font-size: 15px;" class="badge badge-success">{{ badgePoint[0].total_points_earned }} </span> points for your weekly learning task. Don’t forget to claim
                                them and boost your progress.
                            </strong>
                        </h5>
                    </div>

                </div>
                <div class="text-center d-flex justify-content-center">
                    <button style="font-size: 20px" type="submit" class="btn col-md-4 rounded btn-sm btn-primary mt-3" @click="claimBagde">
                        Claim points
                    </button>

                </div>
            </div>
        </div>
    </b-modal>
</template>

<script>
import VueCircle from "vue2-circle-progress";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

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
    name: 'BadgeModal', 
    props: {
        showModal3: Boolean, // Accept the prop from parent component
        week_id: String, 
    },
    components: {

        VueElementLoading,
        VueCircle,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
    },
    //   layout: (h, page) => h(Main, [page]),
    data() {
        return {
            loading: false,
            badgePoint:{},
        };
    },
    metaInfo() {
        return {
            title: "Lesson Notes",
        };
    },
    methods: {

        claimBagde() {
            axios
                .post('/digital_class/student_lesson_note/claim-badge-point',
                    {
                         week_id: this.week_id 
                    }
                )
                .then((response) => {
                    // this.showModal3 = false;
                    toastr.success(response.data.message);
                    this.$emit('showModal3'); 
                    this.showModal3 = false;  // Close the modal
                })
                .catch((error) => {
                    // Handle error
                    toastr.error('Error in claiming point', error.response.data.error);
                });
        },

        getBadgePoint() {
            console.log(this.week_id);

            this.loading = true;
            axios.get('/digital_class/student_lesson_note/get-badge-point',
                {
                    params: { week_id: this.week_id }
                }
            )
                .then(response => {
                    this.badgePoint = response.data;
                    console.log(this.badgePoint.total_points_earned, 999);
                    
                    this.loading = false;
                })
                .catch(error => {
                    this.loading = false;
                });
        },
        


    },


    created() {

    },
    mounted() {
        this.getBadgePoint()
    },

    computed: {


    },

    watch: {},
};
</script>

<style scoped>
.active-bg-color {
    background-color: honeydew !important;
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

.week-heading {
    font-size: 14px !important;
    font-weight: 900;
    cursor: pointer;
}

.lesson {
    font-size: 10px;
    color: #000000;
    font-weight: 500;
}

.mobile-overlay {
    position: absolute;
    display: none;
    z-index: 999 !important;
    background-color: rgba(0, 0, 0, 0.5) !important;
}

.active-overlay {
    display: block;
}

.active-week {
    background-color: #dedddb;
}

.active-lesson {
    background-color: #dedddb;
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

@media (max-width: 768px) {
    .border-bottom-sm {
        border-bottom: 1px solid rgb(0, 0, 0, 0.2);
        margin: 0 14px 0 14px;
    }
}

:deep .modal-backdrop {
    background-color: rgba(0, 0, 0, 0.794) !important;
}

:deep .modal-content {
    /* border: 1px solid rgba(0, 0, 0, 0.2) !important; */
    /* border:  1rem solid #7DB117; */
    border-top: 0.5rem solid #7db117;
    border-radius: 1.2rem !important;
    /* background-color: #e2f0d9 !important; */
    background-color: #ffffff !important;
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