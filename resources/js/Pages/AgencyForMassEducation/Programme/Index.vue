<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="col-12">
			<analytics :analytics="analytics" />
		</div>
		<div class="row">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div :class="center_types.length > 1 ? 'col-lg-6' : 'col-lg-12'" v-for="(centerType, i) in center_types"
				:key="centerType.id">
				<ProgrammeView :centerType="centerType" />
			</div>
		</div>
		<!-- <div v-if="currentTab === 'programmes'">
			<div class="row" v-if="userTypeId == 1">
				<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
				<div class="col-lg-12 col-xl-6">
					<literacy :programmes.sync="literacyProgrammes" @programme-changed="fetchData" />
				</div>
				<div class="col-lg-12 col-xl-6">
					<vocational :programmes.sync="vocationalProgrammes" @programme-changed="fetchData" />
				</div>
			</div>
		</div> -->
		<div v-if="currentTab === 'curriculum'">
			<curriculum />
		</div>
	</div>
</template>


<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import ProgrammeView from "./ProgrammeCard/ProgrammeView.vue";
import Analytics from "./Analytics/Analytics.vue";
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		PageTitle,
		ProgrammeView,
		Analytics,
		VueElementLoading,

	},
	data: () => ({
		heading: "Programme",
		subheading: "Programmes",
		icon: "pe-7s-graph icon-gradient bg-ripe-malin",
		userTypeId: 1,
		programmes: [],
		loading: false,
		analytics: {
			total_literacy_programmes: 0,
			total_vocational_programmes: 0,
			total_literacy_levels: 0,
			total_vocational_levels: 0,
		},

		currentTab: 'programmes',
		center_types: [],
		selectedCenterType: null,
		selectedCenterIndex: 0,
		selectedCenter: null,
	}),

	computed: {
		literacyProgrammes: {
			get() { return this.programmes.filter(p => p.ame_center_type === 'Literacy'); },
			set(newValue) {
				this.programmes = [...newValue, ...this.programmes.filter(p => p.ame_center_type !== 'Literacy')];
			},
		},
		vocationalProgrammes: {
			get() { return this.programmes.filter(p => p.ame_center_type === 'Vocational'); },
			set(newValue) {
				this.programmes = [...newValue, ...this.programmes.filter(p => p.ame_center_type !== 'Vocational')];
			},
		},
	},
	methods: {
		handleClick(newTab) {
			this.currentTab = newTab;
		},
		fetchData() {
			this.loading = true;
			Promise.all([
				axios.get(this.route('ame.ame_programme'))
					.then((res) => {
						console.log('Fetched programmes:', res.data.data);
						this.programmes = res.data.data;
					}),
				axios.get(this.route('ame.programme_analytics'))
					.then((res) => {
						console.log('Fetched analytics:', res.data.data);
						this.analytics = res.data.data;
					}),
			])
				.catch(err => {
					console.error('Error fetching data:', err);
					toastr.error('Failed to fetch data');
				})
				.finally(() => { this.loading = false; });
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
		this.getAllCenterTypes()

	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
.analytics-circle {
	width: 78px;
	border-radius: 50%;
	background: #808080;
	height: 76px;
}

.fixed_height {
	height: 360px;
}

.card-big {
	background: rgba(0, 0, 255, 0.801);
}

@media screen and (max-width: 700px) {
	.fixed_height {
		height: auto;
	}

	.analytics-circle {
		margin: 0 auto;
	}
}
</style>
