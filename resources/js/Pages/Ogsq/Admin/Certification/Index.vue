<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="row">
      <div class="col-md-3">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Total Applications</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic?.total_applications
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
                    >{{ trainCenterAnalytic.total_male_applied }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic.total_female_applied }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Approved</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic?.total_approved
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
                    >{{ trainCenterAnalytic?.total_approved_male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic?.total_approved_female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Pending</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic?.total_pending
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
                    >{{ trainCenterAnalytic?.total_pending_male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic?.total_pending_female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card mb-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Declined</span>
                <span class="widget-numbers text-dark">{{
                  trainCenterAnalytic?.total_declined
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
                    >{{ trainCenterAnalytic?.total_declined_male }}</span
                  ></span
                ><br />
                <span
                  >Female
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                    >{{ trainCenterAnalytic?.total_declined_female }}</span
                  ></span
                >
              </div>
            </div>
          </div>
        </div>
      </div>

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
              >Pending Certification
              <b-badge href="#" variant="info" id="manageRolePerm" pill
                ><i class="fa fa-question" aria-hidden="true"></i></b-badge
            ></template>
            <b-popover
              :target="'manageRolePerm'"
              :placement="'right'"
              title="Pending Certification"
              triggers="hover focus"
              :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
            >
            </b-popover>
            <div class="row">
              <div class="col-md-12">
                <PendCertificate @dcreate="getAnalytics" />
              </div>
            </div>
          </b-card>
        </div>
        <div class="col-md-12" v-if="currentTab === 'tab2'">
          <b-card class="mb-3" no-body>
            <template v-slot:title
              >Approve Certification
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
                <ApprovedCertificate @dcreate="getAnalytics" />
              </div>
            </div>
          </b-card>
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab3'">
          <b-card class="mb-3" no-body>
            <template v-slot:title
              >Declined Certification
              <b-badge href="#" variant="info" id="manageRolePerm" pill
                ><i class="fa fa-question" aria-hidden="true"></i></b-badge
            ></template>
            <b-popover
              :target="'manageRolePerm'"
              :placement="'right'"
              title="Declined Certification"
              triggers="hover focus"
              :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
            >
            </b-popover>
            <div class="row">
              <div class="col-md-12">
                <DeclinedCertificate @dcreate="getAnalytics" />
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
import ApprovedCertificate from "./ApprovedCertificate/Index.vue";
import PendCertificate from "./PendCertificate/Index.vue";
import DeclinedCertificate from "./DeclinedCertificate/Index.vue";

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
      '<i class="badge badge-pill badge-primary">1</i> Pending Certification ',
    value: "tab1",
    disabled: false,
  },
  {
    title:
      '<i class="badge badge-pill badge-primary">2</i> Approve Certification ',
    value: "tab2",
    disabled: false,
  },

  {
    title:
      '<i class="badge badge-pill badge-primary">3</i> Declined Certification ',
    value: "tab3",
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
    ApprovedCertificate,
    PendCertificate,
    DeclinedCertificate,
  },
  data() {
    return {
      heading: "Certification",
      subheading: "Certification Overview",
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
      if (tab == "3") {
        this.currentTab = newTab;
      }
    },
    getAnalytics(filters = null) {
      axios
        .post(
          this.route(
            "ogsq.training_center.admin.certificate.admin_cert_analytic"
          )
        )
        .then((res) => {
          // return console.log(res.data.data, 887666);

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
      this.getAnalytics();
    });
  },
  mounted() {
    this.getAnalytics();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
      
<style></style>
      