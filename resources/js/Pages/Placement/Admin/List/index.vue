<template>
  <div>
    <div class="app-inner-layout">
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
          <Primary :localGovt="localGovt" />
      </div>
      <div class="col-md-12" v-if="currentTab === 'tab2'">
        <Secondary :localGovt="localGovt" />
      </div>
      <!-- <School :localGovt="localGovt" /> -->

    </div>

  </div>
</template>

<script>
import toastr from 'toastr'
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle.vue'
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import VueElementLoading from 'vue-element-loading'
import Sparkline from 'vue-sparklines'
import Tabs from 'vue-tabs-with-active-line';
import School from "./Partials/School.vue";
import Primary from "./Partials/Primary.vue";
import Secondary from "./Partials/Secondary.vue";
import Pagination from '@/Layout/Components/Pagination'
import { library } from '@fortawesome/fontawesome-svg-core'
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
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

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
  faDotCircle,
)
const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Placement From Primary.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Placement To Secondary.',
    value: 'tab2',
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary"><i class="fa fa-refresh fa-2x fa-spin"></i></i>  Update Quota.',
    value: 'tab3',
    disabled: false,
  }];
export default {
  components: {
    VuePerfectScrollbar,
    School,
    Primary,
    Secondary,
    'font-awesome-icon': FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,Tabs,
  },
  layout: (h, page) => h(Main,    [page]),
  data: () => ({
    heading: 'Learners\' Placement List  ',
    subheading: '',
    icon: 'pe-7s-study icon-gradient bg-ripe-malin',
    lgas: {},
    filters: {},
    loading: false,
    form: {},
    tabs: TABS,
    currentTab: 'tab1',

    localGovt:[]
  }),

  methods: {

    handleClick(newTab) {
      var tab = newTab.replace('tab', '')
      if(tab == '1'){
          this.currentTab = newTab;
      }
      if(tab == '2'){
        this.currentTab = newTab;
      }
      if(tab == '3'){
        this.updatePublicPrimarySchoolQuota();
      }
    },

     fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },

    updatePublicPrimarySchoolQuota(url = false) {
      this.loading = true
      let uri = url ? url : this.route('placements.admin.list.updatePublicPrimarySchoolQuota')
      axios
      .post(uri)
      .then((res) => {
        toastr.success('Quota Updated Successfully');
      })
      .catch((err) => {
      })
      .finally(() => {
        this.loading = false
      })
    },
  },
  mounted() {
    this.fetchMoestLgas()
    // this.updatePublicPrimarySchoolQuota()

  },
}
</script>
<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>
