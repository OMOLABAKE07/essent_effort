<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">

      <div class="pt-4">
        <div>
          <tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'" :tab-class="'tab-item'"
            :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'" @onClick="handleClick" />
      
        </div>
        <div class="card">
          <div class="card-body">
            <div class="col-md-12" v-if="currentTab === 'tab1' && $page.props.auth.school.school_category == 'public' && $page.props.auth.school.school_type.id != 1">
              <Tab_one :admission_session_record="admission_session_record"/>
            </div>
            <div class="col-md-12" v-if="currentTab === 'tab2'">
              <Tab_two :admission_session_record="admission_session_record"/>
            </div>
            <div class="col-md-12" v-if="currentTab === 'tab3' && $page.props.auth.school.school_category == 'public' && $page.props.auth.school.school_type.id != 1">
              <Tab_three :admission_session_record="admission_session_record" />
            </div>
      
          </div>
        </div>
      </div>
      
    </transition>
   

  </div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import Place from "./place/index"
import PlaceInto from "./PlacedInto/index"
import Tab_one from "./Tab_one"
import Tab_two from "./Tab_two"
import Tab_three from "./Tab_three"


import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import Tabs from 'vue-tabs-with-active-line';

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)
const TABS = [{
  title: '<i class="badge badge-pill badge-primary">1</i>  Screening Applicants.',
  value: 'tab1',
  disabled: false,
},
{
  title: '<i class="badge badge-pill badge-primary">2</i>  Screening Placement.',
  value: 'tab2',
  disabled: false,
},
  {
    title: '<i class="badge badge-pill badge-primary">3</i>  Direct Placement.',
    value: 'tab3',
    disabled: false,
  }

];
export default {
  components: {
    PageTitle,
    Pagination,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading, Tabs, Place, PlaceInto, Tab_one, Tab_two, Tab_three
    
  },
  props:['migrate','prev_ses_term'],
  data() {
    return {
      heading: 'Placement',
      subheading: '.',
      icon: 'pe-7s-user icon-gradient bg-tempting-azure',
      all_students: {data:[]},
      current: {},
      filters: {},
      currentTab: '',
       tabs: TABS,
      lgas: {},
      analyticsLoading: true,
      loading: false,
      session_term:[],
      currentLink:'',
      lgas:[],
      session:[],
      analytics:false,
      apply_status:false,
      admission_session_record:{},
    }
  },
  methods: {
    
    handleClick(newTab) {

      var tab = newTab.replace('tab', '')
      if (this.$page.props.auth.school.school_category == 'public' && this.$page.props.auth.school.school_type.id != 1) {
        if (tab == '1') {
          this.currentTab = newTab;
        }
        if (tab == '2') {
          this.currentTab = newTab;
        }
        if (tab == '3') {
          this.currentTab = newTab;
        }
      }
      else{
       
        if (tab == '2') {
          this.currentTab = newTab;
        }
       
      }
    },
    fetchMoestLgas() {
      let url = this.route('api.get_moest_lga');
      axios.get(url)
      .then(res => {
        this.lgas = res.data;
      })
    },
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink =k;
    },
    getAllSession(){
        this.loading = true;
        axios
        .get(this.route('api.sessions'))
        .then((res) => {
          this.session = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    print(){
      eventBus.$emit('printStdInfo');
    },
    getActivePlacement(){
      axios
        .get(this.route('api.get_active_placement_admission'))
        .then((res) => {
          this.admission_session_record = res.data
          if (res.data == null) return this.apply_status = false;
          if (res.data.status == "active" && res.data.apply_status == "active") return this.apply_status = true
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    }

  },
  created () {
    eventBus.$on("placement_analytics_data",(data)=>{
      this.analyticsLoading = false;
      this.analytics = data
    });
  },
  mounted() {
    this.getActivePlacement()
    this.fetchMoestLgas()
    this.getAllSession();
    console.log(this.$page.props.auth.school.school_type.id != 1 && this.$page.props.auth.school.school_category == 'public' )
    if (this.$page.props.auth.school.school_type.id == 1) {
      this.currentTab = 'tab2';
    }else{
      this.currentTab = 'tab1';
    }
  },
  layout: (h, page) => h(Main, [page]),
}
</script>
