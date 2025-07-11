<template>
    <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
      <div class="row">
        <div class="col-sm-4">
              <SchoolInfo :school="school"/>
        </div>
        <div class="col-sm-8">
              <ManageClass :school="school"/>
        </div>
        </div>
    </div>
  </transition>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";

import Sparkline from "vue-sparklines";
import ManageClass from "./Class/Index";
import { library } from "@fortawesome/fontawesome-svg-core";
import SchoolInfo from './Partials/Info'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
    props:{
      school:Object
    },

    components: {
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Sparkline,
        PageTitle,
        ManageClass,
        SchoolInfo
    },
  

    layout: (h, page) => h(Main, [page]),
    data: () => {
        return  {
            heading: "Manage School & School Class Description",
            subheading: "Manage school information",
            icon: "pe-7s-study icon-gradient bg-ripe-malin",
        }
    },
    methods : {
  
    },
    mounted() {
      
    }
}
</script>