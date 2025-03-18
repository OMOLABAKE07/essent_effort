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
										{{ analytics_data?.literacy?.active_centers }}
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
										{{ analytics_data?.literacy?.inactive_centers }}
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
										{{ analytics_data?.vocational?.active_centers }}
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
										{{ analytics_data?.vocational?.inactive_centers }}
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
		center: {
		type: Object,
		required: true,
	  },
	  centerTypeId: {
		type: [String, Number],
		required: true,
	  },

	},
	data: () => ({
		analytics_loading: false,
		filters: {
			center_type_id : null,
		},
		analytics_data: {},

	}),
	methods: {
		getAnalytics() {
		this.analytics_loading = true;
		axios
		  .get(route('ame.center.get_analytics'))
		  .then((res) => {
			this.analytics_data = res.data.data || [];
			this.$emit('analytic-data');
		  })
		  .catch((error) => {
			console.error('Error fetching centers:', error);
		  })
		  .finally(() => {
			this.analytics_loading = false;
		  });
	  },
	},
	watch: {
		centerTypeId: {
			immediate: true,
			handler(newVal) {
			this.filters.center_type_id = newVal;
			console.log('Watcher - centerTypeId:', newVal);
			if (newVal !== undefined) {
				this.getAnalytics();
			}
			},
		},
	},
	mounted() {
		eventBus.$on("new_centre_created", (data) => {
			this.getAnalytics();
		});
		eventBus.$on('centre_updated', () => {
			this.getAnalytics();
		})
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
