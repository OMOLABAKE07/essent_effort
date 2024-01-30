<template>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <transition name="fade" mode="out-in">
        <div class="row">
            <div class="col-md-3" v-if="sch_type == 2 || sch_type == 4">
                <inertia-link
                    :href="geturl(1)"
                >
                <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="widget-chart-content">
                        <div>
                            <div class="text-center mb-3">
                              <i class="fa fa-cube" style="font-size: 35px"></i>
                            </div>                        
                            <div class="widget-title text-center">
                                <h4 class="text-dark">
                                    Junior School Placement
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                </inertia-link>
            </div>

            <div class="col-md-3" v-if="sch_type == 3 || sch_type == 4">
                <inertia-link
                    :href="geturl(2)"
                >
                <div class="card mb-3 widget-chart widget-chart2 text-left">
                    <div class="widget-chart-content">
                        <div>
                            <div class="text-center mb-3">
                              <i class="fa fa-cube" style="font-size: 35px"></i>
                            </div>
                            <div class="widget-title text-center">
                                <h4 class="text-dark">
                                    Senior School Placement
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
                </inertia-link>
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
//   import Place from "./place/index"
//   import PlaceInto from "./PlacedInto/index"
  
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
      title: '<i class="badge badge-pill badge-primary">1</i>  Place Student.',
      value: 'tab1',
      disabled: false,
    }, {
      title: '<i class="badge badge-pill badge-primary">2</i>  UnPlace Student.',
      value: 'tab2',
      disabled: false,
    }];
  export default {
    components: {
      PageTitle,
      Pagination,
      'font-awesome-icon': FontAwesomeIcon,
      VueElementLoading,Tabs
      
    },
    props:['migrate','prev_ses_term'],
    data() {
      return {
        heading: 'Bece Placement',
        subheading: '.',
        icon: 'pe-7s-user icon-gradient bg-tempting-azure',
        all_students: {data:[]},
        current: {},
        filters: {},
        currentTab: 'tab1',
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
        sch_type:''
      }
    },
    methods: {
      geturl(id) {
        if (id == 1) return "/admission/admin/bece/placement/place_to";
        if (id == 2) return "/admission/admin/bece/placement/sch_placement_list";
  
        // if (id == 4) return "/admission/transfer_placement/relocation";
  
        // return "/admission/client/ce";
      },
  
    },

    mounted() {
        // console.log(this.$page.props.auth.school.school_type.id)
        this.sch_type = this.$page.props.auth.school.school_type.id
    },
    layout: (h, page) => h(Main, [page]),
  }
  </script>
  