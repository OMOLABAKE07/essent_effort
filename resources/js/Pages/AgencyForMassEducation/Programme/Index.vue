<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

		<div class="row">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div :class="center_types.length > 1 ? 'col-lg-6' : 'col-lg-12'" v-for="centerType in center_types"
				:key="centerType.id">
				<analytics :centerType="centerType" />
			</div>
		</div>
		<div class="row">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div :class="center_types.length > 1 ? 'col-lg-6' : 'col-lg-12'" v-for="centerType in center_types"
				:key="centerType.id">
				<ProgrammeView :centerType="centerType" />
			</div>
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
		center_types: [],
	}),

	methods: {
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
