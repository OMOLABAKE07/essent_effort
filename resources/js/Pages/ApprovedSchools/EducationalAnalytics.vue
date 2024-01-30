<template>
  <section id="services" class="section">
    <div class="container-fluid p-5" id="app">
      <div class="row">
        <div class="col-sm-2">
          <img src="/images/Ogun-State-logo.png" height="150" width="150" />
        </div>
        <div class="col-sm-9 text-center">
          <h3>Ogun State Ministry of Education, Science and Technology</h3>
          <h4>Educational Analytics</h4>
          <!-- <h5>{{$school->school_name}} (Cut-Off Mark:- {{$school->ce_cutoff}})</h5> -->
        </div>
      </div>
      <hr />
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
        <!-- </div> -->
        <div class="row">
          <div class="col-md-12" v-if="currentTab === 'tab1'">
            <div>
              <h4>Distribution Analytics</h4>

              <div class="row mt-2">
                <div class="col-12">
                  <ProgressAnalytic />
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12" v-if="currentTab === 'tab2'">
            <div>
              <h4>School Distribution</h4>
              <div class="row mt-2">
                <div class="col-12">
                  <SchoolAnalyticsTiles2 />
                </div>
                <!-- <hr /> -->
                <!-- <div class="col-md-6 col-sm-12">
                <SearchUser />
              </div>
              <div class="col-md-6 col-sm-12">
                <SearchSchool />
              </div> -->
                <div class="col-lg-12 col-xl-6">
                  <SchoolLgaAnalyticsGraph />
                </div>
                <div class="col-lg-12 col-xl-6">
                  <LgaStudentGraph />
                </div>
                <div class="col-lg-12 col-xl-6">
                  <StudentTeacherRatioGraph />
                </div>
                <div class="col-lg-12 col-xl-6">
                  <!-- <StudentTeacherDoughnutGraph /> -->
                  <ClassStudentRatio />
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
    <!-- </div> -->
  </section>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import SchoolAnalyticsTiles2 from "./Partials/SchoolAnalyticsTiles2.vue";
import ProgressAnalytic from "./Partials/ProgressAnalytic.vue";
import SearchUser from "./Partials/SearchUser.vue";
import SearchSchool from "./Partials/SearchSchool.vue";
import SchoolLgaAnalyticsGraph from "./Partials/SchoolLgaAnalyticsGraph";
import LgaStudentGraph from "./Partials/LgaStudentGraph";
import ClassStudentGraph from "./Partials/ClassStudentGraph";
import StudentTeacherRatioGraph from "./Partials/StudentTeacherRatioGraph";
import VueCircle from "vue2-circle-progress";
import ClassStudentRatio from "./Partials/ClassStudentRatio";
import Tabs from "vue-tabs-with-active-line";
const TABS = [
  {
    title:
      '<i class="badge badge-pill badge-primary">1</i>  Distribution Analytics.',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>School Distribution.',
    value: "tab2",
    disabled: false,
  },
];
export default {
  components: {
    VueCircle,
    SchoolAnalyticsTiles2,
    SearchUser,
    SearchSchool,
    LgaStudentGraph,
    ClassStudentGraph,
    SchoolLgaAnalyticsGraph,
    StudentTeacherRatioGraph,
    ClassStudentRatio,
    Tabs,
    ProgressAnalytic,
  },
  props: {
    data: Object | Array,
    analytics: Object | Array,
    tot_quota: Number | String,
  },
  data() {
    return {
      currentTab: "tab1",
      tabs: TABS,
    };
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
      // if(tab == '3'){
      //   this.currentTab = newTab;
      // }
    },
  },
};
</script>

<style>
</style>
