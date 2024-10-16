<template>
	<div>
		<div class="card p-2">
			<h3 class="font-weight-bolder py-md-4 mb-md-2">Time Spent Studying</h3>
			<div class="row">
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Session</span>
						</div>
						<select class="form-control custom-select">
							<option value="">2023/2024</option>
							<option>
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-8"></div>
			</div>
			<div>
				<AreaChart :series="series" :title="'Custom Chart Title'" />
			</div>
		</div>
	</div>
</template>

<script>
import AreaChart from '../../../Charts/ApexAreaChart.vue'

export default {
	components: {
		AreaChart,
	},
	layout: (h, page) => h(Main, [page]),
	data() {
		return {
			chatComponentKey: 0,
			series: [{
				data: [
					[1327359600000, 30.95],
					[1327446000000, 31.34],
					[1329951600000, 32.97],
					[1330038000000, 33.41],
					[1330297200000, 33.27],
					[1330383600000, 33.27],
					[1330470000000, 32.89],
					[1330556400000, 33.10],
					[1330642800000, 33.73],
					[1330902000000, 33.22],
					[1330988400000, 31.99],
					[1340316000000, 31.57],
					[1340575200000, 30.84],
					[1340661600000, 31.07],
					[1340748000000, 31.41],
					[1349820000000, 31.51],
					[1349906400000, 31.78],
					[1355094000000, 35.75],
					[1355180400000, 35.54],
					[1355266800000, 35.96],
					[1355353200000, 35.53],
					[1355439600000, 37.56],
					[1355698800000, 37.42],
					[1355785200000, 37.49],
					[1355871600000, 38.09],
					[1355958000000, 37.87],
					[1356044400000, 37.71],
					[1356303600000, 37.53],
					[1356476400000, 37.55],
					[1356562800000, 37.30],
					[1357686000000, 38.66],
					[1357772400000, 38.62],
					[1359414000000, 38.52],
					[1359500400000, 37.94],
					[1359586800000, 37.83],
					[1359673200000, 38.34],
					[1359932400000, 38.10],
					[1360018800000, 38.51],
					[1360105200000, 38.40],
					[1360191600000, 38.07],

				]
			}],
		}
	},

	metaInfo() {

	},
	methods: {

	},
	computed: {
	},

	created() {

	},

	mounted() {

	},

	watch: {},
};
</script>

<style scoped>
.weekly-cards {
	height: 150px;
	border: 0.9px dashed black;
	border-radius: 8px;
	min-width: 10%;
	flex-shrink: 0;
	margin-right: 20px;
	/* Space between cards */
}

.weekly-cards:last-child {
	margin-right: 0;
	/* Remove margin from last card */
}

.overflow-hidden {
	overflow: hidden;
}

.view h6,
.general h6 {
	font-size: 15px;
}

.tab {
	padding: 2px;
	cursor: pointer;
}

.tab.active {
	background-color: #086914;
	color: white;
	padding: 2px;
	border-radius: 25px;
}

.circle-holder {
	display: flex;
	/* Display the items in a row */
	justify-content: space-between;
	/* Space out the items evenly */
}

.item {
	display: flex;
	align-items: center;
	/* Align circles and text vertically */
}

.circle-green {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background-color: #0A6914;
}

.circle-yellow {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background-color: #E7A722;
}

.circle-red {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background-color: #CA430D;
}

.text {
	color: #666666;
	font-size: 12.18px;
	font-weight: 500;
}

.task {
	color: black;
	font-size: 13px;
	font-weight: 500;
	text-align: center;
	margin-left: -40px;
}

.lesson-note {
	color: black;
	font-size: 15px;
	font-weight: 400;
}

.lesson-notes {
	color: black;
	font-size: 13px;
	font-weight: 400;
}

.total-notes {
	color: black;
	font-size: 7px;
	font-weight: 300;
	margin: 10px auto;
}

.lesson-icon {
	width: 30px;
	height: 30px;
	object-fit: contain;
}

.second-lesson-icon {
	width: 25px;
	height: 25px;
	object-fit: contain;
}

.note-number {
	color: black;
	font-size: 16.56px;
	font-weight: 700;
}

.vertical-divider {
	width: 1px;
	background-color: #eceeef;
	height: auto;
}

.awards {
	background: url(/images/Award_bg-removebg-preview.png) no-repeat center center;
	background-size: cover;
	position: relative;
}

.top-learner {
	color: black;
	font-size: 25px;
	font-weight: 600;
	margin-left: -30px;
}

.student-image {
	position: absolute;
	left: 56px;
	bottom: 65px;
}

.student-image img {
	width: 50px;
	height: 50px;
}

.name-holder {
	margin-left: -30px !important;
}

.record {
	margin-left: 160px;
	width: 40%;
}

.table-head {
	color: #77838F;
	font-size: 11.82px;
	font-weight: 500;
	text-transform: uppercase;
	letter-spacing: 0.86px;
	word-wrap: break-word;
	border: none;
}

.columns td {
	color: #393649;
	font-size: 12.81px;
	font-weight: 500;
	letter-spacing: 0.99px;
	word-wrap: break-word
}

.point-time {
	color: black;
	font-size: 9.81px;
	font-weight: 400;
	word-wrap: break-word
}

.view-button {
	background: #0A6914;
	border-radius: 16.42px;
	color: white;
	font-size: 15px;
	font-weight: 700;
	letter-spacing: 0.66px;
	padding: 5px 3px;
}
</style>
