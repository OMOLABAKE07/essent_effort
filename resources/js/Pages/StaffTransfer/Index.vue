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
          <template v-slot:title>
            Transfer
            <b-badge href="#" variant="info" id="session-term_tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <MakeTransfer />
            </div>
          </div>
        </b-card>
      </div>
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
              <TransferList />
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
import MakeTransfer from './partials/MakeTransfer';
import TransferList from './partials/TransferList';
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
const TABS = [{
          title:
            '<i class="badge badge-pill badge-primary">1</i> Initiate Transfer',
          value: 'tab1',
          disabled: false,
        },
        {
          title:
            '<i class="badge badge-pill badge-primary">2</i> Transfer List',
          value: 'tab2',
          disabled: false,
        },];

export default {
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    Main,
    PageTitle,
    MakeTransfer,
    TransferList,
    "font-awesome-icon": FontAwesomeIcon,
     Slick,
    trend: Trend,
    Spinner,
    Tabs,
  },
  layout: (h, page) => h(Main, [page]),
  
  data: () => ({
    heading: "STAFF TRANSFER",
    subheading: "Transfer Teachers from one school to another",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    tabs: TABS,
    currentTab: 'tab1',
    my_modal: Object,
  }),
  

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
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
  mounted() {
  },
};
</script>
<style scoped>
</style>
