<template>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

      <div class="row" v-if="$page.props.auth.user.user_type_id == 3">
       <div class="col-md-8">
         <div class="col-md-12 mb-4">
            <ClassStudentGraph />
          </div>
        </div>
        <div class="col-md-4">
          <div class="col-md-12 mb-4">
            <SchoolAnalyticsTiles />
          </div>
        </div>
        <div class="col-md-12 mb-4">
            <SearchSchool />
        </div>
      </div>
    </div>
  </template>

  <script>
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
  import Sparkline from "vue-sparklines";
  import SchoolAnalyticsTiles from "./Partials/SchoolAnalyticsTiles.vue"; //
  import SearchSchool from "./Partials/SearchSchool.vue";//
  import ClassStudentGraph from "./Partials/ClassStudentGraph";//
  import VueCircle from "vue2-circle-progress";
  import VueElementLoading from "vue-element-loading";
  import { library } from "@fortawesome/fontawesome-svg-core";

  import {
    faAngleDown,
    faArrowLeft,
    faArrowRight,
    faAngleUp,
  } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
  library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
  export default {
    components: {
      PageTitle,
      VueElementLoading,
      "font-awesome-icon": FontAwesomeIcon,
      VueCircle,
      ClassStudentGraph,
      Sparkline,
      SchoolAnalyticsTiles,
      SearchSchool,
    },
    data: () => ({
      heading: "Dashboard",
      subheading: "",
      icon: "pe-7s-graph icon-gradient bg-ripe-malin",
      current: {},
    }),
    methods: {
      // checkIfSchoolRecordIsComplete(){
      //   var isSchoolAdmin = this.$page.props.auth.roles.includes("school_admin");
      //   var check = this.$page.props.auth.school
      //     if(isSchoolAdmin && (!check.longitude || !check.latitude || !check.	wards)){
      //       this.$bvModal.show('add-school-info');
      //     }
      // }
    },
    mounted() {
      // this.checkIfSchoolRecordIsComplete()
    },
    layout: (h, page) => h(Main, [page]),
  };
  </script>

  <style scope>
  .analytics-circle {
    width: 78px;
    border-radius: 50%;
    background: gray;
    height: 76px;
  }
  /* .btn-primary {
      background: blue;
    } */

  .fixed_height {
    height: 360px;
  }

  .card-big {
    background: rgba(0, 0, 255, 0.801);
  }

  @media screen and (max-width: 700px) {
    .fixed_height {
      height: auto;
    }
    .analytics-circle {
      margin: 0 auto;
    }
  }
  </style>
