<template>
	<div class="row">
		<VueElementLoading :active="analytics_loading" spinner="line-scale" color="var(--primary)" />

		<div class="col">
			<div class="card mb-3 widget-chart widget-chart2 text-left">
				<div class="widget-chart-content">
					<div class="widget-chart-flex">
						<div class="widget-title">
							<span class="text-primary">AVAILABLE PROGRAMMES</span>
							<span class="widget-numbers text-dark">
								{{ school_analytics.total_programmes || 0 }}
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
							<span class="text-primary">ACTIVE SUBJECTS</span>
							<span class="widget-numbers text-success">
								{{ school_analytics.active_subjects || 0 }}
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
							<span class="text-primary">INACTIVE SUBJECTS</span>
							<span class="widget-numbers text-danger">
								{{ school_analytics.inactive_subjects || 0 }}
							</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import VueElementLoading from 'vue-element-loading';
import toastr from 'toastr';

export default {
	components: { VueElementLoading },
	props: {
		centerId: {
			type: Number,
			required: true,
		},
	},
	data() {
		return {
			school_analytics: {
				total_programmes: 0,
				active_subjects: 0,
				inactive_subjects: 0,
			},
			analytics_loading: false,
		};
	},
	watch: {
		centerId(newCenterId) {
			if (newCenterId) this.getAnalytics();
		},
	},
	methods: {
		async getAnalytics(filters = null) {
			if (!this.centerId) {
				toastr.error('No valid center ID provided', 'Error');
				return;
			}
			this.analytics_loading = true;
			try {
				const response = await axios.get(this.route('ame.curriculum_analytics'), {
					params: { center_id: this.centerId, ...filters },
				});
				this.school_analytics = response.data.data || {
					total_programmes: 0,
					active_subjects: 0,
					inactive_subjects: 0,
				};
			} catch (error) {
				console.error('Error fetching analytics:', error.response?.data || error);
				toastr.error(error.response?.data?.message || "Failed to load analytics", "Error");
			} finally {
				this.analytics_loading = false;
			}
		},
	},
	mounted() {
		this.getAnalytics();
		this.$parent.$on('subject-changed', () => this.getAnalytics());
		this.$parent.$on('programme-subject-changed', () => this.getAnalytics());
	},
	beforeDestroy() {
		this.$parent.$off('subject-changed');
		this.$parent.$off('programme-subject-changed');
	},
};
</script>

<style scoped>
/* Unchanged */
</style>
