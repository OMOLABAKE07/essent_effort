<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

		<div class="mt-2">
			<Analytics  :centerType="selectedCenter" />
		</div>

		<VueElementLoading :active="centerLoading" spinner="line-scale" color="var(--primary)" />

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
							<CenterFacilitators :centerType="selectedCenter" />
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
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle.vue'
import VueElementLoading from "vue-element-loading";
import { BTabs, BTab, BCard } from 'bootstrap-vue';
import CenterFacilitators from './Literacy/Index.vue';
import Analytics from '../Analytics/FacilitatorAnalytics.vue';
import { library } from '@fortawesome/fontawesome-svg-core'
import {
	faCalendarAlt, faAngleDown, faStar, faAngleUp, faTh,
	faBusinessTime, faArrowLeft, faArrowRight, faCog, faDotCircle
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import axios from 'axios';

library.add(
	faAngleDown, faCalendarAlt, faStar, faAngleUp,
	faTh, faBusinessTime, faCog, faArrowLeft, faArrowRight, faDotCircle
);

export default {
	components: {
		VueElementLoading,
		PageTitle,
		Analytics,
		CenterFacilitators,
		BTabs,
		BTab,
		BCard,
		'font-awesome-icon': FontAwesomeIcon
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		loading: false,
		centerLoading: false,
		heading: 'Center ',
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
				console.log("Updated selectedCenter:", this.selectedCenter);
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
