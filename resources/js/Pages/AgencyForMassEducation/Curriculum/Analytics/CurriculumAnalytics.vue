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
		 centerType: {
            type: Object,
            default: null,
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
		 'centerType.center_type_id'(newCenterTypeId) {
            if (newCenterTypeId) {
                this.getAnalytics();
            } else {
                this.resetAnalytics();
            }
        },
	},
	methods: {
		async getAnalytics(filters = null) {
            if (!this.centerType?.center_type_id) {
            //     toastr.error('No valid center type ID provided', 'Error');
                return;
            }
            this.analytics_loading = true;
            try {
                const response = await axios.get(this.route('ame.curriculum_analytics'), {
                    params: { center_type_id: this.centerType.center_type_id, ...filters },
                });
                this.school_analytics = response.data.data || {
                    total_programmes: 0,
                    active_subjects: 0,
                    inactive_subjects: 0,
                };
            } catch (error) {
                console.error('Error fetching analytics:', error.response?.data || error);
                // toastr.error(error.response?.data?.message || "Failed to load analytics", "Error");
            } finally {
                this.analytics_loading = false;
            }
        },
	},
	mounted() {
		this.getAnalytics();

	},
	created() {
		eventBus.$on('reload-analytics', () => {
			this.getAnalytics();
		});
	}
};
</script>

<style scoped>
</style>
