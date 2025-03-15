<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="mt-2">
			<analytics :analytics="analytics" />
		</div>
		<div class="app-inner-layout">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="pt-4">
				<tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'"
					:tab-class="'tab-item'" :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'"
					@onClick="handleClick" />
			</div>
			<div v-if="currentTab === 'tab1'">
				<literacy-center :center-id="literacyCenterId" @subject-changed="handleSubjectChanged" />
			</div>
			<div v-if="currentTab === 'tab2'">
				<vocational-center :center-id="vocationalCenterId" @subject-changed="handleSubjectChanged" />
			</div>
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
import Analytics from './Analytics/CurriculumAnalytics.vue';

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
		heading: 'Curriculum ',
		subheading: '',
		icon: 'pe-7s-date icon-gradient bg-ripe-malin',
		tabs: TABS,
		currentTab: 'tab1',
		literacyCenterId: 1,
		vocationalCenterId: 2,
		analytics: {},
	}),
	methods: {
		handleClick(newTab) {
			this.loading = true;
			setTimeout(() => {
				this.currentTab = newTab;
				this.loading = false;
			}, 500);
		},
		fetchAnalytics() {
			this.loading = true;
			axios.get(this.route('ame.curriculum_analytics'))
				.then((res) => { this.analytics = res.data.data; })
				.catch((err) => { console.error('Error fetching analytics:', err); })
				.finally(() => { this.loading = false; });
		},

		handleSubjectChanged(newSubject) {
			this.$refs.programmeSubject?.addNewSubject(newSubject);
		},
		addNewSubject(newSubject) {
			if (newSubject.center_id === this.centerId && !this.subjects.some(s => s.subject_id === newSubject.subject_id)) {
				this.availableSubjects.push(newSubject);
			}
		},
	},
	mounted() {
		this.fetchAnalytics();
	},
}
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
