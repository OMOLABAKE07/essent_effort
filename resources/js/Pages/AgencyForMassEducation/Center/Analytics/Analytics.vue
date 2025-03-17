<template>
	<div class="row">
		<!-- <VueElementLoading :active="analytics_loading" spinner="line-scale" color="var(--primary)" /> -->

		<div class="col">
			<p>LITERACY</p>

			<div class="row literacy" style="border: 1px black;">
				<div class="col">
					<div class="card mb-3 widget-chart widget-chart2 text-left">
						<div class="widget-chart-content">
							<div class="widget-chart-flex">
								<div class="widget-title">
									<span class="text-primary">Active Centers</span>
									<span class="widget-numbers text-success">
										{{ analytics_data.total_primary }}
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col">
					<div class="card mb-3 widget-chart widget-chart2 text-left">
						<div class="widget-chart-content">
							<div class="widget-chart-flex">
								<div class="widget-title">
									<span class="text-primary">In-active Centers</span>
									<span class="widget-numbers text-danger">
										{{ analytics_data.total_junior }}
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


		<div class="col">
			<p>VOCATIONAL</p>
			<div class="row vocational" style="border: 1px black;">
				<div class="col">
					<div class="card mb-3 widget-chart widget-chart2 text-left">
						<div class="widget-chart-content">
							<div class="widget-chart-flex">
								<div class="widget-title">
									<span class="text-primary">Active Centers</span>
									<span class="widget-numbers text-success">
										{{ analytics_data.total_senior }}
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col">
					<div class="card mb-3 widget-chart widget-chart2 text-left">
						<div class="widget-chart-content">
							<div class="widget-chart-flex">
								<div class="widget-title">
									<span class="text-primary">In-active Centers</span>
									<span class="widget-numbers text-danger">
										{{ analytics_data.total_combine }}
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</template>

<script>
import VueElementLoading from 'vue-element-loading';

export default {
	components: {
		VueElementLoading,
	},
	data: () => ({
		analytics_data: {},
		analytics_loading: false,
	}),
	methods: {
		getAnalytics() {
		this.analytics_loading = true;
		axios
		  .post(route('ame.center.get_analytics'), this.center_type_id)
		  .then((res) => {
			this.analytics_data = res.data.data || [];
			// if (this.allCenters.length > 0) {
			//   this.selectedCenterIndex = 0;
			//   this.selectedCenter = this.allCenters[0];
			// }
		  })
		  .catch((error) => {
			console.error('Error fetching centers:', error);
			this.analytics_data = [];
		  })
		  .finally(() => {
			this.analytics_loading = false;
		  });
	  },
	},
	watch: {
	  centerTypeId(newVal) {
		this.filters.center_type_id = newVal;
		console.log(this.center_type_id, 67898);
		this.getAnalytics();
	  },
	},
	mounted() {
		this.getAnalytics();

	},
};
</script>

<style scoped>
.widget-chart {
	text-align: center;
	padding: 1.5rem !important;
	position: relative;
}

.widget-chart2 .widget-chart-flex .widget-numbers {
	font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
	font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
	font-size: 1rem !important;
	line-height: 1.75;
}

.widget-chart .widget-numbers {
	font-weight: 700 !important;
	font-size: 1rem !important;
	display: block;
	line-height: 1;
	margin: 0.4rem auto;
}
</style>
