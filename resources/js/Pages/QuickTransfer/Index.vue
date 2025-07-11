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
      <!-- <div class="col-md-12" v-if="currentTab === 'tab1'">
        <b-card class="mb-3" no-body>
          <template v-slot:title>
            <b-badge href="#" variant="info" id="session-tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <OutwardTransfer />
            </div>
          </div>
        </b-card>
      </div> -->

      <div class="col-md-12" v-if="currentTab === 'tab2'">
        <b-card class="mb-3" no-body>
          <template v-slot:title>
            Transfer
            <b-badge href="#" variant="info" id="session-term_tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <InwardTransfer />
            </div>
          </div>
        </b-card>
      </div>
    </div>
  </transition>
  
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import VueElementLoading from 'vue-element-loading'
import Slick from 'vue-slick'
import Spinner from 'vue-spinkit'
import Trend from 'vuetrend'
import Tabs from 'vue-tabs-with-active-line'
import OutwardTransfer from './partials/OutwardTransfer';
import InwardTransfer from './partials/InwardTransfer';
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
library.add(faTh);

export default {
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    Main,
    PageTitle,
    OutwardTransfer,
    InwardTransfer,
    "font-awesome-icon": FontAwesomeIcon,
     Slick,
    trend: Trend,
    Spinner,
    Tabs,
  },
  layout: (h, page) => h(Main, [page]),
  
  data: () => ({
    heading: "QUICK STUDENT TRANSFER",
    subheading: "Transfer Student from onr school to the other",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    currentTab: {},
    tabs: [ 
            // {
            //   title:
            //     '<i class="badge badge-pill badge-primary">1</i>  Outward Transfers.',
            //   value: 'tab1',
            //   disabled: false,
            // },
            {
              title:
                '<i class="badge badge-pill badge-primary">1</i>  Inward Transfers.',
              value: 'tab2',
              disabled: false,
            },
          ],
    currentTab: 'tab2',
    my_modal: Object,
  }),
  

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    handleClick(newTab) {
      var tab = newTab.replace('tab', '')
      if (tab == '1') {
        this.currentTab = newTab
      }
      if (tab == '2') {
        this.currentTab = newTab
      }
      // if (tab == '3') {
      //   this.currentTab = newTab
      // }
      
    },

   
  },
  mounted() {
  },
};
</script>
<style scoped>
</style>
