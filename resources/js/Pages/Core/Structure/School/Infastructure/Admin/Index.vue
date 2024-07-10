<template>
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

    <div class="row">
      <div class="col-md-12" v-if="currentTab === 'tab1'">
        <b-card class="mb-3" no-body>
          <template v-slot:title></template>
          <div class="row">
            <div class="col-md-12">
              <Graphical />
            </div>
          </div>
        </b-card>
      </div>

      <div
        class="col-md-12"
        v-if="
          currentTab == 'tab2' &&
          $page.props.auth.user.user_type_id == 1 &&
          $page.props.auth.user.ministry_staff.staff_type != 'zonal'
        "
      >
        <b-card class="mb-3" no-body>
          <template v-slot:title></template>
          <div class="row">
            <div class="col-md-12"><DownloadReport /></div>
          </div>
        </b-card>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";

import Sparkline from "vue-sparklines";
import Tabs from "vue-tabs-with-active-line";
import DownloadReport from "./DownloadReport";
import Graphical from "./Graphical";

import { library } from "@fortawesome/fontawesome-svg-core";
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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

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
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    Tabs,
    DownloadReport,
    Graphical,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Schools Infrastructure Data",
      subheading: "",
      icon: "pe-7s-study icon-gradient bg-ripe-malin",
      currentTab: "tab1",
    };
  },
  computed: {
    tabs() {
      let tabs = [
        {
          title:
            '<i class="badge badge-pill badge-primary">1.</i> Infrastructure Analysis.',
          value: "tab1",
          disabled: false,
        },
      ];
      if (
        this.$page.props.auth.user.user_type_id == 1 &&
        this.$page.props.auth.user.ministry_staff.staff_type != "zonal"
      ) {
        tabs.push({
          title:
            '<i class="badge badge-pill badge-primary">2.</i> Infrastructure Report.',
          value: "tab2",
          disabled: false,
        });
      }
      return tabs;
    },
  },
  methods: {
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (
        this.$page.props.auth.user.user_type_id == 1 &&
        this.$page.props.auth.user.ministry_staff.staff_type != "zonal"
      ) {
        if (tab == "2") {
          this.currentTab = newTab;
        }
      }
    },
  },
};
</script>
