<template>
	<div>
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<p>{{centerType?.name}}</p>
		<div class="row literacy">
			<div class="col">
				<div class="card mb-3 widget-chart widget-chart2 text-left">
					<div class="widget-chart-content">
						<div class="widget-chart-flex">
							<div class="widget-title">
								<span class="text-primary">Available Programmes</span>
								<span class="widget-numbers text-success">
									{{ analyticsData?.total_programmes }}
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
								<span class="text-primary">Levels</span>
								<span class="widget-numbers text-danger">
									{{ analyticsData?.total_levels }}
								</span>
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
	props: ['centerType'],
	data() {
		return {
			loading: false,
			analyticsData: {}
		}
	},
	methods: {
		fetchProgrammeAnalytics() {
			this.loading = true;
			axios.get(route("ame.programme_analytics", this.centerType.center_type_id))
				.then((res) => {
					this.analyticsData = res.data.data
				})
				.catch((error) => {
					console.error('Error fetching center types:', error);
					this.center_types = [];
				})
				.finally(() => {
					this.loading = false;
				});
		}
	},

	mounted() {
		this.fetchProgrammeAnalytics();

		eventBus.$on('reload-analytics', () => {
			this.fetchProgrammeAnalytics();
		});
	}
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
