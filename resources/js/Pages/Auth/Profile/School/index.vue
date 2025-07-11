<template>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
    
      <div class="row">
        
      </div>
      

    </div>
  </template>
  
  <script>
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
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
    },
    data: () => ({
      heading: "Dashboard",
      subheading: "",
      icon: "pe-7s-graph icon-gradient bg-ripe-malin",
      current : {}
    }),
    methods : {
      
    },
    mounted() {
        
    },
    layout: (h, page) => h(Main, [page]),
    
  };
  </script>
  
  <style scope>
    
    
  </style>
  