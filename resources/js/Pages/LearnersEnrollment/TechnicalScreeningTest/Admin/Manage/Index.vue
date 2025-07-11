<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div>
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
            <template v-slot:title></template>
            <div class="row">
              <div class="col-md-12">
                <AllApplicants />
              </div>
            </div>
          </b-card>
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab2'">
          <b-card class="mb-3" no-body>
            <template v-slot:title></template>
            <div class="row">
              <div class="col-md-12">
                <ApplicantOutsideState />
              </div>
            </div>
          </b-card>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import AllApplicants from "./AllApplicants/Index";
import ApplicantOutsideState from "./ApplicantFromOutsideState/Index";

import Trend from "vuetrend";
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
const TABS = [
  {
    title: "Manage Applicant.",
    value: "tab1",
    disabled: false,
  },
  {
    title: "Approve Applicant Outside State.",
    value: "tab2",
    disabled: false,
  },
];

export default {
  layout: (h, page) => h(Main, [page]),
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Tabs,
    AllApplicants,
    ApplicantOutsideState,
  },

  data: () => ({
    tabs: TABS,
    currentTab: "tab1",
    heading: "Manage Technical Screening Test Applicant Form",
    subheading:
      "Management of Technical Screening Application into Flagship Schools ",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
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
    },
  },
};
</script>
