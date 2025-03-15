<template>
	<div class="row">
		<div class="col">
			<p>LITERACY</p>
			<div class="row literacy">
				<div class="col">
					<div class="card mb-3 widget-chart widget-chart2 text-left">
						<div class="widget-chart-content">
							<div class="widget-chart-flex">
								<div class="widget-title">
									<span class="text-primary">Available Programmes</span>
									<span class="widget-numbers text-success">
										{{ analytics.total_literacy_programmes }}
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
										{{ analytics.total_literacy_levels }}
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
			<div class="row vocational">
				<div class="col">
					<div class="card mb-3 widget-chart widget-chart2 text-left">
						<div class="widget-chart-content">
							<div class="widget-chart-flex">
								<div class="widget-title">
									<span class="text-primary">Available Programmes</span>
									<span class="widget-numbers text-success">
										{{ analytics.total_vocational_programmes }}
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
										{{ analytics.total_vocational_levels }}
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
	props: {
		analytics: {
			type: Object,
			required: true,
			default: () => ({
				total_literacy_programmes: 0,
				total_vocational_programmes: 0,
				total_literacy_levels: 0,
				total_vocational_levels: 0,
			}),
		},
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
