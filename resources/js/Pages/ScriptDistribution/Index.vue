<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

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
              <LgaMapping />
            </div>
          </div>
        </b-card>
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab2'">
        <b-card class="mb-3" no-body>
          <div class="row">
            <div class="col-md-12">
              <SchoolMapping />
            </div>
          </div>
        </b-card>
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab3'">
        <b-card class="mb-3" no-body>
          <div class="row">
            <div class="col-md-12">
              <TeacherMapping />
            </div>
          </div>
        </b-card>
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
import LgaMapping from "./lga_listing/lga_mapping.vue";
import SchoolMapping from "./school_listing/sch_mapping.vue";
import TeacherMapping from "./spa_listing/spa_mapping.vue";

import Tabs from "vue-tabs-with-active-line";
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
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Tabs,
    LgaMapping,
    SchoolMapping,
    TeacherMapping,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "BECE Scrip Allocation Module",
    subheading: "BECE Script Mapping",
    icon: "pe-7s-lock icon-gradient bg-tempting-azure",
    tabs: [],
    currentTab: "tab1",
  }),

  methods: {
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
      if (tab == "3") {
        this.currentTab = newTab;
      }
    },
  },
  mounted() {
    if (
      this.has_permission(
        "learners_enrollment.bece.script_distribution.lga_mapping"
      )
    ) {
      this.tabs.push({
        title: "LGA Mapping.",
        value: "tab1",
        disabled: false,
      });
    }
    if (
      this.has_permission(
        "learners_enrollment.bece.script_distribution.school_mapping"
      )
    ) {
      this.tabs.push({
        title: "School Mapping.",
        value: "tab2",
        disabled: false,
      });
    }
    if (
      this.has_permission(
        "learners_enrollment.bece.script_distribution.teacher_mapping"
      )
    ) {
      this.tabs.push({
        title: "Teacher Mapping.",
        value: "tab3",
        disabled: false,
      });
    }

    this.currentTab = this.tabs[0].value;
  },
};
</script>

<style></style>
