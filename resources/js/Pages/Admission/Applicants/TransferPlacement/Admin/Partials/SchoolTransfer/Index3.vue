<template>
  <div>
    <div class="">
      <div>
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
      <div class="card">
        <div class="card-body">
          <div class="col-md-12" v-if="currentTab === 'tab1'">
            <InsideState />
          </div>
          <div class="col-md-12" v-if="currentTab === 'tab2'">
            <OutsideState />
          </div>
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
import InsideState from "./InsideState.vue";
import OutsideState from "./OutsideState.vue";

import vSelect from "vue-select";
import Tabs from "vue-tabs-with-active-line";

import VueElementLoading from "vue-element-loading";

import toastr from "toastr";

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
const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  Inside State.',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  Outside State.',
    value: "tab2",
    disabled: false,
  },
];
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
    Pagination,
    Tabs,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    "v-select": vSelect,
    InsideState,
    OutsideState,
  },
  data() {
    return {
      currentTab: "tab1",
      tabs: TABS,
      current_min_staff: null,
      school_transfer: { data: {} },
      user_types: {},
      current: {},
      filters: {},
      sts: false,
      lgas: [],
      loading: false,
      analytics: {
        total: 0,
        total_male: 0,
        total_female: 0,
        declined: 0,
        approved: 0,
        pending: 0,
        outside_ogun_state: 0,
        outside_ogun_state_male: 0,
        outside_ogun_state_female: 0,
        within_ogun_state: 0,
        within_ogun_state_male: 0,
        within_ogun_state_female: 0,
      },
      school_type: {},
      localGovt: {},
      session: [],
      currentLink: "",
      load_analytics: false,
      schools: [],
      admin_status: true,
      showLga: false,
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
  },
  computed: {},
  mounted() {},
};
</script>

