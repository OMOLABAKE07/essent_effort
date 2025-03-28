<template>
	<div class="row">
		<VueElementLoading :active="analytics_loading" spinner="line-scale" color="var(--primary)" />

		<div class="col-6" v-for="analytics in studentAnalytics" :key="analytics.center_type_id">
			<h6 class="font-weight-bold">{{ analytics.center_type_name || 'Unknown' }} Center</h6>

			<div class="card mb-3 widget-chart widget-chart2 text-left">
				<div class="widget-chart-content">
					<div class="widget-chart-flex">
						<div class="widget-title">
							<span class="text-primary">Total</span>
							<span class="widget-numbers text-dark">
								{{ analytics.total_students || 0 }}
							</span>
						</div>
						<div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black;">
							<span>
								Male -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ analytics.total_male || 0 }}
								</span>
							</span>
							<br />
							<span>
								Female -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ analytics.total_female || 0 }}
								</span>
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
import axios from 'axios';

export default {
	components: {
		VueElementLoading,
	},
	data() {
		return {
			studentAnalytics: [],
			analytics_loading: false,
		};
	},
	methods: {
		async getStudentAnalytics() {
			this.analytics_loading = true;
			try {
				const res = await axios.get(route("ame.profile.get_student_analytics"));
				this.studentAnalytics = res.data.data || [];
			} catch (error) {
				console.error('Error fetching student analytics:', error);
				this.studentAnalytics = [];
			} finally {
				this.analytics_loading = false;
			}
		},
	},
	mounted() {
		this.getStudentAnalytics();
		eventBus.$on("stu-status-changed", (data) => {
      this.getStudentAnalytics();
    });
	eventBus.$on("student-added", (data) => {
      this.getStudentAnalytics();
    });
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
