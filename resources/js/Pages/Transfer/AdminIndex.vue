<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <div class="col-md-12">
          <b-card class="mb-3" no-body>
            <template v-slot:title>
              <b-badge href="#" variant="info" id="session-tab" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
              </b-badge>
            </template>
            <div class="row">
              <div class="col-md-12">
                <AllTransfer @filters="getTransferHistoryWithFilters($event)" />
              </div>
            </div>
          </b-card>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import Tabs from "vue-tabs-with-active-line";
import AllTransfer from "./partials/AllTransfer.vue";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTh);

export default {
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    Main,
    PageTitle,
    AllTransfer,
    "font-awesome-icon": FontAwesomeIcon,
    Slick,
    trend: Trend,
    Spinner,
    Tabs,
  },
  layout: (h, page) => h(Main, [page]),

  data: () => ({
    heading: "STUDENT TRANSFER - PRIVATE",
    subheading: "Transfer Student from one school to the other",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    analytics: {},
    currentTab: {},
    filters: {},
    my_modal: Object,
  }),

  methods: {
    getTransferHistoryWithFilters(data) {
      this.filters = data;
    },
  },
  mounted() {},
};
</script>
<style scoped>
.box {
  padding: 10px;
  text-align: center;
  background: white;
  border-radius: 7px;
  transition: all 0.5s linear;
}
.box:hover {
  padding: 12px;
  background: #fafff8;
}

th {
  height: 60px;
  vertical-align: center;
}
</style>
