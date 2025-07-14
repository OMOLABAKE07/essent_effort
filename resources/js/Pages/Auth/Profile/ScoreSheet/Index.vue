<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <!-- <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('result.admin.setup')">Result</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('result.admin.upload')">Upload Result</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Score Sheet </li>
            </ol>
        </nav> -->
        <div>
            <ViewScoresheet :subject_teacher_id="subject_teacher_id"/>
        </div>
    </div>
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
import ViewScoresheet from "./ViewScoresheet";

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

components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    ViewScoresheet,
},
props:{
      subject_teacher_id: String,
  },
layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUMOEST - Result"
    };
  },
data () {
return {
    heading: "Score Sheet",
    subheading:"",
    icon: "pe-7s-news-paper icon-gradient bg-mean-fruit",
}},

mounted(){
},

}
</script>

<style scoped>

</style>
