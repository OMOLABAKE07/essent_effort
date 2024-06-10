<template>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      
      <div>


      </div>
        
    </div>
  </template>
  
  <script>
  import toastr from "toastr";
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import VueElementLoading from "vue-element-loading";
  import vSelect from "vue-select";
  import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
  } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
  
  library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
  );
  
  export default {
    components: {
      PageTitle,
      "font-awesome-icon": FontAwesomeIcon,
      "v-select": vSelect,
      
    },
    data() {
      return {
        heading: "Teacher's Manager",
        subheading: ".",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        current_users: null,
        
      };
    },
    methods: {
    
    },
    computed: {},
    mounted() {
      
    },
    layout: (h, page) => h(Main, [page]),
  };
  </script>
  
  <style></style>
  