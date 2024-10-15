<template>
	<div>
		<apexchart type="area" :options="chartOptions" :series="chartSeries" height="350"></apexchart>
	</div>
</template>

<script>
import { defineComponent } from 'vue';
import VueApexCharts from 'vue-apexcharts'

export default defineComponent({
	name: 'AreaChart',
	components: {
		apexchart: VueApexCharts,
	},
	props: {
		chartSeries: {
			type: Array,
			required: true,
		},
		title: {
			type: String,
			default: 'Stock Price Movement', // Default title if none is provided
		},
		labels: {
			type: Array,
			default: () => [], // Default to an empty array
		},
	},
	computed: {
		chartOptions() {
			return {
				chart: {
					type: 'area',
					stacked: false,
					height: 350,
					zoom: {
						type: 'x',
						enabled: true,
						autoScaleYaxis: true,
					},
					toolbar: {
						autoSelected: 'zoom',
					},
				},
				dataLabels: {
					enabled: true,
				},
				markers: {
					size: 0,
				},
				title: {
					text: this.title,
					align: 'left',
				},
				fill: {
					type: 'gradient',
					gradient: {
						shadeIntensity: 1,
						inverseColors: false,
						opacityFrom: 0.5,
						opacityTo: 0,
						stops: [0, 90, 100],
					},
				},
				yaxis: {
					labels: {
						formatter: function (val) {
							return (val / 1000000).toFixed(0);
						},
					},
					title: {
						text: 'Price',
					},
				},
				xaxis: {
					type: 'datetime',
				},
				tooltip: {
					shared: false,
					y: {
						formatter: function (val) {
							return (val / 1000000).toFixed(0);
						},
					},
				},
			};
		},
	},
});
</script>

<style scoped>
/* Optional styling */
</style>
