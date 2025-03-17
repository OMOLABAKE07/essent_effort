<template>
	<div class="row">
		<VueElementLoading :active="analytics_loading" spinner="line-scale" color="var(--primary)" />

		<div v-for="(centerType, index) in centerData" :key="index" class="col">
			<div class="card mb-3 widget-chart widget-chart2 text-left">
				<div class="widget-chart-content">
					<div class="widget-chart-flex">
						<div class="widget-title">
							<span class="text-primary">{{ centerType.name }} Center.</span>
							<span class="widget-numbers text-dark">{{ centerType.centers_count }}</span>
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
							<span class="text-primary">Total Students.</span>
							<span class="widget-numbers text-dark">{{ totalStudents }}</span>
						</div>
						<div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black;">
							<span v-for="(centerType, index) in centerData" :key="index">
								{{ centerType.name }} Center -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ centerType.total_students }}
								</span>
								<br />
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
							<span class="text-primary">Graduated Students.</span>
							<span class="widget-numbers text-dark">50</span>
						</div>
						<div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black;">
							<span v-for="(centerType, index) in centerData" :key="index">
								{{ centerType.name }} Center -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									25
								</span>
								<br />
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

export default {
	components: {
		VueElementLoading,
	},
	data: () => ({
		analytics_loading: false,
		centerData: [],
		totalStudents: 0,
		graduatedStudents: 0,
	}),
	methods: {
		async fetchAnalytics() {
			this.analytics_loading = true;
			try {
				const response = await axios.get(route('ame.center_student_overview'));

				const data = response.data;

				this.centerData = data;

				this.totalStudents = this.centerData.reduce((sum, center) => sum + center.total_students, 0);
				this.graduatedStudents = this.centerData.reduce((sum, center) => sum + center.graduated_students, 0);
			} catch (error) {
				console.error('Error fetching analytics data:', error);
			} finally {
				this.analytics_loading = false;
			}
		}

	},
	mounted() {
		this.fetchAnalytics();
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
