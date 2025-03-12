<template>
  <div>
    <!-- <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title> -->
    <div class="row">
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Total Applications</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic.total_applied
                }}</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span
                  >Male -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.male_applied }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.female_applied }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Approved</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic.total_approved
                }}</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span
                  >Male
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.male_approved }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.female_approved }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Pending</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic.total_zonal
                }}</span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span
                  >Male
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.male_pending }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.female_pending }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="col-md-12 mb-2"> -->
      <div
        class="btn-actions-pane-right text-capitalize actions-icon-btn ml-auto"
      >
        <inertia-link
          class="btn btn-success mr-3"
          style="background-color: #118e34 !important"
          href="/ogsq/training_center/client/certificate"
        >
          <i class="pe-7s-plus mr-2"></i>
          Apply for Certification
        </inertia-link>
      </div>
      <!-- </div> -->
      <div class="col-md-12">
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
            <template v-slot:title
              >Approved/Rejected Centers
              <b-badge href="#" variant="info" id="rolePerm" pill
                ><i class="fa fa-question" aria-hidden="true"></i></b-badge
            ></template>
            <b-popover
              :target="'approvedCenters'"
              :placement="'right'"
              title="Role Perm Help"
              triggers="hover focus"
              :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
            >
            </b-popover>
            <div class="row">
              <div class="col-md-12">
                <ByBatch @dcreate="getAnalytics" />
              </div>
            </div>
          </b-card>
        </div>
        <div class="col-md-12" v-if="currentTab === 'tab2'">
          <b-card class="mb-3" no-body>
            <template v-slot:title
              >Pending Applications
              <b-badge href="#" variant="info" id="manageRolePerm" pill
                ><i class="fa fa-question" aria-hidden="true"></i></b-badge
            ></template>
            <b-popover
              :target="'manageRolePerm'"
              :placement="'right'"
              title="manage pending/withdrawn applications"
              triggers="hover focus"
              :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
            >
            </b-popover>
            <div class="row">
              <div class="col-md-12">
                <BySkillQualification @dcreate="getAnalytics" />
              </div>
            </div>
          </b-card>
        </div>
      </div>
    </div>
  </div>
</template>
      
      <script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import Tabs from "vue-tabs-with-active-line";
import Slick from "vue-slick";
import Trend from "vuetrend";
import Spinner from "vue-spinkit";
import ByBatch from "./Applications/ByBatch/Index.vue";
import BySkillQualification from "./Applications/BySkillQualification/Index";

import VueElementLoading from "vue-element-loading";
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

const TABS = [
  {
    title:
      '<i class="badge badge-pill badge-primary">1</i> Application by Batch ',
    value: "tab1",
    disabled: false,
  },
  {
    title:
      '<i class="badge badge-pill badge-primary">2</i> Application by Skill Qualification ',
    value: "tab2",
    disabled: false,
  },
];

export default {
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Tabs,
    Slick,
    trend: Trend,
    Spinner,
    ByBatch,
    BySkillQualification,
  },
  props: ["skillQualificationAnalytic"],
  data() {
    return {
      heading: null,
      subheading: "dashboard",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      skillQualification: { data: [] },
      filters: {},
      current: {},
      loading: false,
      tabs: TABS,
      currentTab: "tab1",
      trainCenterAnalytic: {},
      min_analytics_staff: {},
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
    },
    getAnalytics(filters = null) {
      axios
        .post(this.route("ogsq.training_center.client.analytic"))
        .then((res) => {
          this.trainCenterAnalytic = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  computed: {},
  created() {
    eventBus.$on("reload", () => {
      console.log(12222);

      this.getAnalytics();
    });
  },
  mounted() {
    this.heading = this.$page.props.auth.ogsq_org_info?.org_name;

    this.getAnalytics();
  },
  // layout: (h, page) => h(Main, [page]),
};
</script>
      
<style></style>
      