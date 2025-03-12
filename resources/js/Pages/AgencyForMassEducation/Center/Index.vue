<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="mt-2">
			<Analytics />
		</div>
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="app-inner-layout">
			<div class="pt-4">
				<tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'"
					:tab-class="'tab-item'" :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'"
					@onClick="handleClick" />
			</div>
			<div v-if="currentTab === 'tab1'">
				<LiteracyCenter />
			</div>
			<div v-if="currentTab === 'tab2'">
				<VocationalCenter />
			</div>
			<!-- <div v-if="currentTab === 'tab3'">
                <HolidayManager />
            </div> -->
		</div>
	</div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle.vue'
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import Sparkline from 'vue-sparklines'
import Tabs from 'vue-tabs-with-active-line';
import LiteracyCenter from './LiteracyCenter/Index.vue';
import VocationalCenter from './VocationalCenter/Index.vue';
import Analytics from './Analytics/Analytics.vue';
import VueElementLoading from "vue-element-loading";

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

const TABS = [
	{
		title: '<i class="badge badge-pill badge-primary">1</i>  Literacy Center',
		value: 'tab1',
		disabled: false,
	},
	{
		title: '<i class="badge badge-pill badge-primary">2</i>  Vocational Center',
		value: 'tab2',
		disabled: false,
	},
	// {
	//     title: '<i class="badge badge-pill badge-primary">3</i> Holiday Manager',
	//     value: 'tab3',
	//     disabled: false,
	// }
];

export default {
	components: {
		VueElementLoading,
		VuePerfectScrollbar,
		'font-awesome-icon': FontAwesomeIcon,
		Sparkline,
		PageTitle,
		Tabs,
		Analytics,
		LiteracyCenter,
		VocationalCenter
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		loading: false,
		heading: 'Center ',
		subheading: '',
		icon: 'pe-7s-date icon-gradient bg-ripe-malin',
		tabs: TABS,
		currentTab: 'tab1',
	}),
	methods: {
		handleClick(newTab) {
			// Show loading spinner when tab is clicked
			this.loading = true;

			// Simulate a loading delay (e.g., fetching data for the new tab)
			setTimeout(() => {
				var tab = newTab.replace('tab', '');
				if (tab == '1') {
					this.currentTab = newTab;
				}
				if (tab == '2') {
					this.currentTab = newTab;
				}
				// if (tab == '3') {
				//     this.currentTab = newTab;
				// }

				// Hide loading spinner after the tab content is "loaded"
				this.loading = false;
			}, 1000); // Adjust the delay (in milliseconds) as needed
		},
		moveToProcessed() {
			this.handleClick('tab2', 'tab3');
		}
	}
};
</script>

<style>
.school-analytics p {
	margin: 0 !important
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
	opacity: .8;
	font-size: 12px;
}
</style>
