<template>
	<div>
		<div class="row">
			<VueElementLoading
				:active="analytics_loading"
				spinner="line-scale"
				color="var(--primary)"
			/>
			<div class="col">
				<div class="card mb-3 widget-chart widget-chart2 text-left">
					<div class="widget-chart-content">
						<div class="widget-chart-flex">
							<div class="widget-title">
								<span class="text-primary">Total</span>
								<span class="widget-numbers text-dark">
									{{ school_analytics.total_school }}
								</span>
							</div>
							<div
								class="widget-subtitle opacity-7 pl-3"
								style="border-left: 1px solid black"
							>
								<span>
									Pub. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{ school_analytics.total_public }}
									</span>
								</span>
								<br />
								<span>
									A.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{ school_analytics.total_aprivate }}
									</span>
								</span>
								<br />
								<span>
									U.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{ school_analytics.total_uprivate }}
									</span>
								</span>
								<br />
								<span>
									A.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_active_aprivate
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_active_uprivate
										}}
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
								<span class="text-primary">Pry.</span>
								<span class="widget-numbers text-dark">
									{{ school_analytics.total_primary }}
								</span>
							</div>
							<div
								class="widget-subtitle opacity-7 pl-3"
								style="border-left: 1px solid black"
							>
								<span>
									Pub. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_primary_public
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_primary_aprivate
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_primary_uprivate
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_primary_aprivate_active
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_primary_uprivate_active
										}}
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
								<span class="text-primary">Jnr</span>
								<span class="widget-numbers text-dark">
									{{ school_analytics.total_junior }}
								</span>
							</div>
							<div
								class="widget-subtitle opacity-7 pl-3"
								style="border-left: 1px solid black"
							>
								<span>
									Pub. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_junior_public
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_junior_aprivate
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_junior_uprivate
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_junior_aprivate_active
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_junior_uprivate_active
										}}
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
								<span class="text-primary">Snr.</span>
								<span class="widget-numbers text-dark">
									{{ school_analytics.total_senior }}
								</span>
							</div>
							<div
								class="widget-subtitle opacity-7 pl-3"
								style="border-left: 1px solid black"
							>
								<span>
									Pub. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_senior_public
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_senior_aprivate
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_senior_uprivate
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv. Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_senior_aprivate_active
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv. Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_senior_uprivate_active
										}}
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
								<span class="text-primary">Cmb.</span>
								<span class="widget-numbers text-dark">
									{{ school_analytics.total_combine }}
								</span>
							</div>
							<div
								class="widget-subtitle opacity-7 pl-3"
								style="border-left: 1px solid black"
							>
								<span>
									Pub. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_combine_public
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_combine_aprivate
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_combine_uprivate
										}}
									</span>
								</span>
								<br />
								<span>
									A.Priv. Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_combine_aprivate_active
										}}
									</span>
								</span>
								<br />
								<span>
									U.Priv.Actv. -
									<span
										class="ml-3 text-right text-danger"
										style="
											font-weight: 500;
											font-size: 12px;
										"
									>
										{{
											school_analytics.total_combine_uprivate_active
										}}
									</span>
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
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		VueElementLoading,
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		school_analytics: {},
		analytics_loading: false,
	}),
	props: {},
	methods: {
		setCurrent(cur) {
			this.current = cur;
		},

		getAnalytics(filters = null) {
			this.analytics_loading = true;
			axios
				.post(this.route("core.structure.school.analytics"), {
					filters: filters,
				})
				.then((res) => {
					this.school_analytics = res.data.data;
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
					this.analytics_loading = false;
				});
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

.widget-content-right .badge-warning {
	background-color: #c5931a !important;
}
</style>
