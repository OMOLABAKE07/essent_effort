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
            <b-badge href="#" variant="info" id="session-tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <Session />
            </div>
          </div>
        </b-card>
      </div>

      <div class="col-md-12" v-if="currentTab === 'tab2'">
        <b-card class="mb-3" no-body>
          <template v-slot:title>
            Session Term Manager
            <b-badge href="#" variant="info" id="session-term_tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <SessionTerm />
            </div>
          </div>
        </b-card>
      </div>

      <div class="col-md-12" v-if="currentTab === 'tab3'">
        <b-card class="mb-3" no-body>
          <template v-slot:title>
            Week Manager
            <b-badge href="#" variant="info" id="week_tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <Week />
            </div>
          </div>
        </b-card>
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab4'">
        <b-card class="mb-3" no-body>
          <template v-slot:title>
            Holiday Manager
            <b-badge href="#" variant="info" id="week_tab" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <div class="row">
            <div class="col-md-12">
              <Holiday />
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
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import VueElementLoading from 'vue-element-loading'
import Slick from 'vue-slick'
import Spinner from 'vue-spinkit'
import Trend from 'vuetrend'
import Tabs from 'vue-tabs-with-active-line'
import { library } from '@fortawesome/fontawesome-svg-core'
import Session from './Session/Index'
import SessionTerm from './SessionTerm/Index';
import Week from './Week/Index'
import Holiday from './Holiday/Index.vue'
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt)
const TABS = [
  
  {
    title:
      '<i class="badge badge-pill badge-primary">1</i>  Session Mananger.',
    value: 'tab1',
    disabled: false,
  },
  {
    title:
      '<i class="badge badge-pill badge-primary">2</i>  Session Term Manager.',
    value: 'tab2',
    disabled: false,
  },
  {
    title:
      '<i class="badge badge-pill badge-primary">3</i>  Week Manager.',
    value: 'tab3',
    disabled: false,
  },
  {
    title:
      '<i class="badge badge-pill badge-primary">4</i>  Holiday Manager.',
    value: 'tab4',
    disabled: false,
  },
]

export default {
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    'font-awesome-icon': FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Session,
    SessionTerm,
    Week,
    Holiday,
    Tabs,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: 'School Calendar Management',
    subheading: 'Manage all School session, and weeks ',
    icon: 'pe-7s-lock icon-gradient bg-tempting-azure',
    tabs: TABS,
    currentTab: 'tab1',
  }),

  methods: {
    handleClick(newTab) {
      var tab = newTab.replace('tab', '')
      if (tab == '1') {
        this.currentTab = newTab
      }
      if (tab == '2') {
        this.currentTab = newTab
      }
      if (tab == '3') {
        this.currentTab = newTab
      }
      if (tab == '4') {
        this.currentTab = newTab
      }
      
    },
  },
}
</script>