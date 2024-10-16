<template>
	<div>
		<apexchart type="area" :options="chartOptions" :series="series" height="350"></apexchart>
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
		series: {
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
              id: 'area-datetime',
              type: 'area',
              height: 350,
              zoom: {
                autoScaleYaxis: true
              }
            },
			annotations: {
              yaxis: [{
                y: 30,
                borderColor: '#999',
                label: {
                  show: true,
                  text: 'Support',
                  style: {
                    color: "#fff",
                    background: '#00E396'
                  }
                }
              }],
              xaxis: [{
                x: new Date('14 Nov 2012').getTime(),
                borderColor: '#999',
                yAxisIndex: 0,
                label: {
                  show: true,
                  text: 'Rally',
                  style: {
                    color: "#fff",
                    background: '#775DD0'
                  }
                }
              }]
            },
				dataLabels: {
					enabled: true,
				},
				markers: {
              size: 0,
              style: 'hollow',
            }, xaxis: {
              type: 'datetime',
              min: new Date('01 Mar 2012').getTime(),
              tickAmount: 6,
            },
			tooltip: {
              x: {
                format: 'dd MMM yyyy'
              }
            },
			fill: {
              type: 'gradient',
              gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.9,
                stops: [0, 100]
              }
            },
			selection: 'one_year',
			};
		},
	},
});
</script>

<style scoped>
/* Optional styling */
</style>
