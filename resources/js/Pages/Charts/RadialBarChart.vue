<template>
	<div>
	  <apexchart
		type="radialBar"
		:options="chartOptions"
		:series="series"
		height="350"
	  ></apexchart>
	</div>
  </template>

  <script>
  import { defineComponent } from 'vue';
 import VueApexCharts from 'vue-apexcharts'

  export default defineComponent({
	name: 'RadialBarChart',
	components: {
	  apexchart: VueApexCharts,
	},
	props: {
	  series: {
		type: Array,
		required: true,
	  },
	  labels: {
		type: Array,
		required: true,
	  },
	  hollowSize: {
		type: String,
		default: '70%',
	  },
	},
	computed: {
	  chartOptions() {
		return {
		  chart: {
			height: 350,
			type: 'radialBar',
		  },
		  plotOptions: {
			radialBar: {
			  hollow: {
				size: this.hollowSize,
			  },
			},
			dataLabels: {
              name: {
                show: true,
                fontSize: '16px',
                color: '#333', // Color of the label
                offsetY: -10, // Vertical offset
                position: 'top', // 'top', 'bottom', 'left', 'right' (note: position is not a native feature in radialBar)
              },
			}
		  },
		  labels: this.labels,
		};
	  },
	},
  });
  </script>

  <style scoped>
  /* Optional styling */
  </style>
