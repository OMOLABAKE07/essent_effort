<template>
    <transition name="fade" mode="out-in">
      <div>
        <page-title
          :heading="heading"
          :subheading="subheading"
          :icon="icon"
        ></page-title>
        <div>
          <!-- <tabs
            :tabs="tabs"
            :currentTab="currentTab"
            :wrapper-class="'body-tabs shadow-tabs'"
            :tab-class="'tab-item'"
            :tab-active-class="'tab-item-active'"
            :line-class="'tab-item-line'"
            @onClick="handleClick"
          /> -->
        </div>
        <!-- <div class="col-md-12" v-if="currentTab === 'tab1'"> -->
            <GraphicalAnalysis  />
        <!-- </div> -->
        <!-- <div class="col-md-12" v-if="currentTab === 'tab2'">
            <SubjectTeacher  />
        </div> -->
      </div>
    </transition>
  </template>

  <script>
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import Tabs from "vue-tabs-with-active-line";
  import GraphicalAnalysis from "./Partials/GraphicalAnalysis.vue";
  const TABS = [
    {
      title: '<i class="badge badge-pill badge-primary">1</i>  Teacher Distribution',
      value: "tab1",
      disabled: false,
    },
    {
      title: '<i class="badge badge-pill badge-primary">2</i> Subject Teacher Distribution',
      value: "tab2",
      disabled: false,
    }
  ];
  import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faSearch,
  } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

  library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faSearch
  );
  export default {
    props :{
      election :Object
    },
    components: {
      PageTitle,
      "font-awesome-icon": FontAwesomeIcon,
      Tabs,
      GraphicalAnalysis,

    },
    methods: {
      handleClick(newTab) {
        var tab = newTab.replace("tab", "");
        if (tab == "1") {
          this.currentTab = newTab;
        }
        if (tab == "2") {
          this.currentTab = newTab;
        }
      },
    },
    data: () => ({
      heading: "Details",
      subheading: ".",
      icon: "fa fa-list-ul icon-gradient bg-tempting-azure",
      tabs: TABS,
      currentTab: "tab1",
    }),
    mounted(){
        // console.log(this.election)
    },
    layout: (h, page) => h(Main, [page]),
  };
  </script>

  <style>
  </style>
