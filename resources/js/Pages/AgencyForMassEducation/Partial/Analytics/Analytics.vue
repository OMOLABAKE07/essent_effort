<template>
	<div class="row">
		<VueElementLoading :active="analytics_loading" spinner="line-scale" color="var(--primary)" />

		<div class="col">
			<div class="card mb-3 widget-chart widget-chart2 text-left">
				<div class="widget-chart-content">
					<div class="widget-chart-flex">
						<div class="widget-title">
							<span class="text-primary">Vocational Centres.</span>
							<span class="widget-numbers text-dark">
								{{ school_analytics.total_primary }}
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
							<span class="text-primary">Literacy Centres</span>
							<span class="widget-numbers text-dark">
								{{ school_analytics.total_junior }}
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
							<span class="text-primary">Total Students.</span>
							<span class="widget-numbers text-dark">
								{{ school_analytics.total_senior }}
							</span>
						</div>
						<div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black;">
							<span>
								Lit Centr. -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ school_analytics.total_senior_public }}
								</span>
							</span>
							<br />
							<span>
								Voca Cent. -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ school_analytics.total_senior_private }}
								</span>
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
							<span class="widget-numbers text-dark">
								{{ school_analytics.total_combine }}
							</span>
						</div>
						<div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black;">
							<span>
								Lit Cent. -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ school_analytics.total_combine_public }}
								</span>
							</span>
							<br />
							<span>
								Voca Cent. -
								<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px;">
									{{ school_analytics.total_combine_private }}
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

export default {
	components: {
		VueElementLoading,
	},
	data: () => ({
		school_analytics: {
			total_primary: 250,
			total_primary_public: 180,
			total_primary_private: 70,
			total_junior: 180,
			total_junior_public: 120,
			total_junior_private: 60,
			total_senior: 150,
			total_senior_public: 100,
			total_senior_private: 50,
			total_combine: 80,
			total_combine_public: 50,
			total_combine_private: 30,
			total_school: 660,
			total_public: 450,
			total_private: 210
		},
		analytics_loading: false,
	}),
	methods: {
		getAnalytics(filters = null) {
			this.analytics_loading = true;

			// Simulate API call with dummy data
			const dummyData = {
				total_primary: 250,
				total_primary_public: 180,
				total_primary_private: 70,
				total_junior: 180,
				total_junior_public: 120,
				total_junior_private: 60,
				total_senior: 150,
				total_senior_public: 100,
				total_senior_private: 50,
				total_combine: 80,
				total_combine_public: 50,
				total_combine_private: 30,
				total_school: 660,
				total_public: 450,
				total_private: 210
			};

			setTimeout(() => {
				this.school_analytics = dummyData;
				this.analytics_loading = false;
			}, 1000);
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
