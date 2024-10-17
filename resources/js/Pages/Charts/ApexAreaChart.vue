<template>
	<div>
		<apexchart type="area" :options="chartOptions" :series="series" height="350"></apexchart>
	</div>
</template>

<script>
import { defineComponent } from 'vue';
import VueApexCharts from 'vue-apexcharts';

export default defineComponent({
	name: 'AreaChart',
	components: {
		apexchart: VueApexCharts,
	},
	props: {
		series: {
			type: Array,
			required: true,
		},
		weekLabels: {
			type: Array,
			required: true,
		},
		title: {
			type: String,
			default: 'Stock Price Movement',
		},
	},
	computed: {
		chartOptions() {
			return {
				chart: {
					id: 'area-datetime',
					type: 'area',
					height: 350,
					zoom: {
						autoScaleYaxis: true,
					},
				},
				dataLabels: {
					enabled: true,
				},
				markers: {
					size: 0,
					style: 'hollow',
				},
				xaxis: {
					type: 'category',
					categories: this.weekLabels, // Dynamic week labels
					labels: {
						show: true,
						rotate: -45,
					},
					tickAmount: this.weekLabels.length - 1, // Show all ticks for all weeks
				},
				yaxis: {
					labels: {
						formatter: function (val) {
							return val.toFixed(2) + ' min'; // Display in minutes with two decimal places
						},
					},
				},
				tooltip: {
					y: {
						formatter: function (val) {
							return val.toFixed(2) + ' min'; // Tooltip display in minutes
						},
					},
				},
				fill: {
					type: 'gradient',
					gradient: {
						shadeIntensity: 1,
						opacityFrom: 0.7,
						opacityTo: 0.9,
						stops: [0, 100],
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
