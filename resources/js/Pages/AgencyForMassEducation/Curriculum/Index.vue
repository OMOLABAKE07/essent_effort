<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="mt-2">
			<analytics :center-id="currentCenterId" />
		</div>
		<div class="app-inner-layout">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="pt-4">
				<tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'"
					:tab-class="'tab-item'" :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'"
					@onClick="handleClick" />
			</div>
			<div v-if="currentTab === 'tab1'">
				<literacy-center :center-id="literacyCenterId" @subject-changed="handleSubjectChanged"
					@programme-subject-changed="handleProgrammeSubjectChanged" />
			</div>
			<div v-if="currentTab === 'tab2'">
				<vocational-center :center-id="vocationalCenterId" @subject-changed="handleSubjectChanged"
					@programme-subject-changed="handleProgrammeSubjectChanged" />
			</div>
		</div>
	</div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout';
import PageTitle from '@/Layout/Components/PageTitle.vue';
import VuePerfectScrollbar from 'vue-perfect-scrollbar';
import Sparkline from 'vue-sparklines';
import Tabs from 'vue-tabs-with-active-line';
import LiteracyCenter from './LiteracyCenter/Index.vue';
import VocationalCenter from './VocationalCenter/Index.vue';
import Analytics from './Analytics/CurriculumAnalytics.vue';
import VueElementLoading from 'vue-element-loading';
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
	faDotCircle,
);

const TABS = [
	{ title: '<i class="badge badge-pill badge-primary">1</i> Literacy Center', value: 'tab1', disabled: false },
	{ title: '<i class="badge badge-pill badge-primary">2</i> Vocational Center', value: 'tab2', disabled: false },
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
		VocationalCenter,
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		loading: false,
		heading: 'Curriculum',
		subheading: '',
		icon: 'pe-7s-date icon-gradient bg-ripe-malin',
		tabs: TABS,
		currentTab: 'tab1',
		literacyCenterId: 1,
		vocationalCenterId: 2,
	}),
	computed: {
		currentCenterId() {
			const centerId = this.currentTab === 'tab1' ? this.literacyCenterId : this.vocationalCenterId;
			if (!centerId) {
				console.error('No valid centerId for current tab:', this.currentTab);
			}
			return centerId;
		},
	},
	methods: {
		handleClick(newTab) {
			this.loading = true;
			setTimeout(() => {
				this.currentTab = newTab;
				this.loading = false;
			}, 500);
		},
		handleSubjectChanged(newSubject) {
			this.$emit('subject-changed', newSubject);
		},
		handleProgrammeSubjectChanged(data) {
			this.$emit('programme-subject-changed', data);
		},
	},
	mounted() {
		this.$on('subject-changed', this.handleSubjectChanged);
		this.$on('programme-subject-changed', this.handleProgrammeSubjectChanged);
	},
	beforeDestroy() {
		this.$off('subject-changed', this.handleSubjectChanged);
		this.$off('programme-subject-changed', this.handleProgrammeSubjectChanged);
	},
};
</script>

<style>
/* Unchanged */
</style>
