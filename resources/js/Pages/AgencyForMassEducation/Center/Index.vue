<template>
	<div>
	  <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
	  <div class="mt-2">
		<Analytics  v-if="selectedCenter"
		 :center="selectedCenter" :centerTypeId="selectedCenter.center_type_id"
		 @analytic-data="getAllCenters"/>
	  </div>
	  <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
	  <div class="app-inner-layout">
		<div class="pt-4">
		  <b-tabs v-if="allCenters.length > 0" fill>
			<b-tab
			  v-for="(center, index) in allCenters"
			  :key="center.center_id"
			  :active="index === selectedCenterIndex"
			  @click="handleTabClick(center, index)"
			>
			  <template #title>
				<i class="badge badge-pill badge-primary">{{ index + 1 }}</i>
				{{ center.name || 'Unknown' }} Center
			  </template>
			  <b-card v-if="index === selectedCenterIndex">
				<CenterIndex :center="selectedCenter" :center-type-id="selectedCenter.center_type_id" />
			</b-card>
			</b-tab>
		  </b-tabs>
		  <div class="card card-body" v-else>
			<div class="row">
			  <div class="col-md-12 text-center">
				<div class="alert alert-danger">
				  <span>No centers defined.</span>
				</div>
			  </div>
			</div>
		  </div>
		</div>
	  </div>
	</div>
  </template>

  <script>
  import Main from '@/Layout/Wrappers/baseLayout';
  import PageTitle from '@/Layout/Components/PageTitle.vue';
  import VuePerfectScrollbar from 'vue-perfect-scrollbar';
  import Sparkline from 'vue-sparklines';
  import Analytics from './Analytics/Analytics.vue';
  import VueElementLoading from 'vue-element-loading';
  import { BTabs, BTab, BCard } from 'bootstrap-vue';
  import Literacy from './LiteracyCenter/Index.vue';
  import CenterIndex from './AMECenter/Index.vue';

  import { library } from '@fortawesome/fontawesome-svg-core';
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
  } from '@fortawesome/free-solid-svg-icons';
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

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
	faDotCircle
  );

  export default {
	components: {
	  VueElementLoading,
	  VuePerfectScrollbar,
	  'font-awesome-icon': FontAwesomeIcon,
	  Sparkline,
	  PageTitle,
	  CenterIndex,
	  Analytics,
	  Literacy,
	  BTabs,
	  BTab,
	  BCard,
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
	  loading: false,
	  heading: 'Centers',
	  subheading: '',
	  icon: 'pe-7s-date icon-gradient bg-ripe-malin',
	  allCenters: [],
	  selectedCenterIndex: 0,
	  selectedCenter: null,
	}),
	methods: {
	  handleTabClick(center, index) {
		this.loading = true;
		setTimeout(() => {
		  this.selectedCenterIndex = index;
		  this.selectedCenter = this.allCenters[index];
		  this.loading = false;
		}, 1000);
	  },
	  getAllCenters() {
		this.loading = true;
		axios
		  .get(route('ame.center.get_center_types'))
		  .then((res) => {
			this.allCenters = res.data.data || [];
			if (this.allCenters.length > 0) {
				if(this.selectedCenterIndex == 0){
					this.selectedCenterIndex = 0;
					this.selectedCenter = this.allCenters[0];
				}else{
					this.selectedCenterIndex = 1;
					this.selectedCenter = this.allCenters[1];
				}

			}
		  })
		  .catch((error) => {
			console.error('Error fetching centers:', error);
			this.allCenters = [];
		  })
		  .finally(() => {
			this.loading = false;
		  });
	  },
	},
	mounted() {
	  this.getAllCenters();
	},
  };
  </script>

  <style>
  .school-analytics p {
	margin: 0 !important;
  }

  .analytics-count p {
	font-size: 14px;
	font-weight: 500;
  }

  .school-analytics {
	margin-top: 10px;
  }

  .analytics-count p:first-child {
	font-size: 16px;
  }

  .school-analytics div:first-child {
	border-right: 1px solid black;
  }

  .user-analytics {
	flex-direction: row !important;
  }

  .user-analytics b {
	font-size: 19px;
  }

  .user-analytics h5 {
	opacity: 0.8;
	font-size: 12px;
  }
  </style>
