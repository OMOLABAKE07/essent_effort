<template>
    <transition name="fade" mode="out-in">
     <div>
       <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <div class="pt-4">
           <tabs
           :tabs="tabs"
           :currentTab="currentTab"
           :wrapper-class="'body-tabs shadow-tabs'"
           :tab-class="'tab-item'"
           :tab-active-class="'tab-item-active'"
           :line-class="'tab-item-line'"
           @onClick="handleClick"
         />
       </div>

   <div class="col-md-12" v-if="currentTab === 'tab1'">
       <b-card class="mb-3" no-body>
         <div class="row">
                 <div class="col-md-12">
                   <Junior />
                 </div>
             </div>
       </b-card>
   </div>
   <!-- <div class="col-md-12" v-if="currentTab === 'tab2'">
      <b-card class="mb-3" no-body>
         <div class="row">
             <div class="col-md-12">
               <Secondary />
             </div>
         </div>
     </b-card>
   </div> -->

     </div>
   </transition>
 </template>

 <script>
 import Main from "@/Layout/Wrappers/baseLayout";
 import PageTitle from '@/Layout/Components/PageTitle'
 import VuePerfectScrollbar from "vue-perfect-scrollbar";
 import VueElementLoading from "vue-element-loading";
 import Slick from "vue-slick";
 import Spinner from "vue-spinkit";
 import Trend from "vuetrend";
 import Tabs from 'vue-tabs-with-active-line';
 import Junior from "./Junior";
 import Secondary from "./Secondary";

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
 const TABS = [{
     title: '<i class="badge badge-pill badge-primary">1</i>  Junior Secondary School Catchment and Quota.',
     value: 'tab1',
     disabled: false,
   }
   ];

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
     Tabs,
     Junior,
     Secondary
   },
   layout: (h, page) => h(Main, [page]),
   data: () => ({
    heading: "Catchement Area management",
        subheading: "Secondary Schools Catchemet Area management",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
     tabs: TABS,
     currentTab: 'tab1',
   }),

   methods: {
       handleClick(newTab) {
       var tab = newTab.replace('tab', '')
       if(tab == '1'){
           this.currentTab = newTab;
       }
       if(tab == '2'){
           this.currentTab = newTab;
         }
         if(tab == '3'){
           this.currentTab = newTab;
         }
       },
   },
 };
 </script>

 <style></style>
