<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="mt-2">
			<analytics :center-type="selectedCenter" />
		</div>
		<div class="app-inner-layout">
			<div class="pt-4">
				<b-tabs v-if="center_types.length > 0" fill>
					<b-tab v-for="(centerType, index) in center_types" :key="centerType.center_type_id"
						:active="index === selectedCenterIndex" @click="handleTabClick(centerType, index)">
						<template #title>
							<i class="badge badge-pill badge-primary">{{ index + 1 }}</i>
							{{ centerType.name || 'Unknown' }} Center
						</template>
						<b-card v-if="index === selectedCenterIndex">
							<CenterCurricullum :centerType="selectedCenter" />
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
import { BTabs, BTab, BCard } from 'bootstrap-vue';
import CenterCurricullum from './CenterCurricullum/Index.vue';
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



export default {
	components: {
		VueElementLoading,
		VuePerfectScrollbar,
		'font-awesome-icon': FontAwesomeIcon,
		Sparkline,
		PageTitle,
		BTabs,
		BTab,
		BCard,
		Analytics,
		CenterCurricullum
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		loading: false,
		heading: 'Curriculum',
		subheading: '',
		icon: 'pe-7s-date icon-gradient bg-ripe-malin',
		center_types: [],
		selectedCenterType: null,
		selectedCenterIndex: 0,
		selectedCenter: null,
	}),

	methods: {
		handleTabClick(centerType, index) {
			this.centerLoading = true;
			setTimeout(() => {
				this.selectedCenterIndex = index;
				this.selectedCenter = centerType;
				// console.log("Updated selectedCenter:", this.selectedCenter);
				this.centerLoading = false;
			}, 500);
		},
		getAllCenterTypes() {
			this.loading = true;
			axios.get(route("ame.center.get_center_types"))
				.then((res) => {
					this.center_types = res.data.data || [];
					if (this.center_types.length > 0) {
						this.selectedCenterIndex = 0;
						this.selectedCenterType = this.center_types[0];
						this.selectedCenter = this.center_types[0];
					}
				})
				.catch((error) => {
					console.error('Error fetching center types:', error);
					this.center_types = [];
				})
				.finally(() => {
					this.loading = false;
				});
		},
	},
	mounted() {
		this.getAllCenterTypes();

	},
};
</script>

<style>

</style>
