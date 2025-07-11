<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">Quiz</li>
                    <li class="breadcrumb-item active" aria-current="page">Quiz Setup</li>
                </ol>
            </nav>
            <div class="main-card mb-4 mt-4 card">
                <div class="card-header">
                    <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Quiz Setup
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <!-- <quizCategory /> -->
                        </div>
                        <div class="col-12 col-md-12">
                            <quizStyle />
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
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
// import quizCategory from "./QuizCategory";
import quizStyle from "./QuizStyle";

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

    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        // quizCategory,
        quizStyle,
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Quiz Setup ",
            subheading:
                "",
            icon: "vsm-icon pe-7s-tools",
            currentTab: 'tab1',
            subschool: {},
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            SSLoading: false,
            
        }
    },

    methods: {

    },
    mounted: function () {

    },
};
</script>
<style scoped></style>
  