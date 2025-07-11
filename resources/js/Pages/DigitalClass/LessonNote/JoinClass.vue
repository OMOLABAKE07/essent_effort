<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <!-- <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('learning.index')">E-Learning</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Classroom</li>
            </ol>
        </nav>  -->

        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

        <div class="main-card mb-3 card shadow" style="min-height:600px">
            <div class="card-header">
              <i class="header-icon pe-7s-display1 icon-gradient bg-plum-plate"></i>Digital Classroom 
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <Note v-if="JSON.parse(lesson.content).word" :docs="JSON.parse(lesson.content).word" :lsID="lesson.id"></Note>
                    </div>  
                    <div class="col-md-4 mb-3">
                        <Forum :modelID="lesson.id" :model="'lessonNote'" :sendChat="true"></Forum>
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
import Note from "./Note";
import Forum from "../Forum/Index.vue";

import Trend from "vuetrend";
import Tabs from 'vue-tabs-with-active-line';;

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
  
  const TABS = [{
      title: 'Note.',
      value: 'tab1',
      disabled: false,
    }, {
      title: 'Video.',
      value: 'tab2',
      disabled: false,
    }]
  library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
  
  export default {
    props: {
      lesson: Object,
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
      Note,
      Forum
    },
    layout: (h, page) => h(Main, [page]),
    data () {
      return {
    heading: "Join Classroom",
    // this.lesson.staff_subject.scheme_of_work.subject.subject_name,
    subheading:"",
    // heading: this.lesson.staff_subject.scheme_of_work.subject.subject_name,
    // subheading:
    //   this.lesson.staff_subject.scheme_of_work.topic,
    icon: "vsm-icon pe-7s-display1",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    selectedClass: '',
    selectedSubject: '',
    selectedSesTerm: '',
     tabs: TABS,
    currentTab: 'tab1',
    }},
  metaInfo() {
    return {
        title: "Digital Class - Classroom"
    };
  },
  methods: {
      handleClick(newTab) {

        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;       
        }  
        if(tab == '2'){
            this.currentTab = newTab; 
          } 
          
        },
  },
  mounted : function(){
   
  },  

   
};
</script>
  <style scoped>
  
</style>
  
  
