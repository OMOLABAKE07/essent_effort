<template>
	<div>
		<div class="row">
			<div class="col-md-8 col-12 row">
				<div class="col-md-4 col-12  mb-2">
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
				<div class="col-md-4 col-12 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Subject</span>
						</div>
						<select class="form-control custom-select">
							<option value="">English</option>
							<option>
							</option>
						</select>
					</div>

				</div>
				<div class="col-md-4 col-12 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Week</span>
						</div>
						<select class="form-control custom-select">
							<option value="">Week One</option>
							<option>
							</option>
						</select>
					</div>
				</div>
			</div>
			<div class="col-4"></div>
		</div>
		<div class="card">
			<div class="row">
				<div class="col-md-5">
					<RadialBarChart :series="[62]" hollowSize="62%" :labels="['Completed']" />
				</div>
				<div class="col-md-7 py-md-5">
					<h6 class="task mb-md-3 font-weight-bolder text-center">
						Task for the Week
					</h6>
					<div class="row">
						<div class="col-5">
							<div class="d-flex align-items-center">
								<img src="/images/book-new.png" alt="" class="lesson-icon">
								<h5 class="lesson-note pt-1">Lesson Content</h5>
							</div>
							<div class="row mt-md-5 mt-2">
								<div class="col-5 text-center">
									<h6 class="total-notes">Total Notes</h6>
									<span class="note-number">10</span>
								</div>
								<div class="vertical-divider"></div>
								<div class="col-6 text-center">
									<h6 class="total-notes">Note Completed</h6>
									<span class="note-number">5</span>
								</div>
							</div>
						</div>
						<div class="vertical-divider"></div>
						<div class="col-6">
							<div class="d-flex align-items-center">
								<img src="/images/book-new.png" alt="" class="lesson-icon">
								<h5 class="lesson-note pt-1">Assessment</h5>
							</div>
							<div class="row mt-md-5 mt-2">
								<div class="col-5 text-center">
									<h6 class="total-notes">Total Assessment</h6>
									<span class="note-number">10</span>
								</div>
								<div class="vertical-divider"></div>
								<div class="col-6 text-center">
									<h6 class="total-notes" style="font-size: 6px;">Assessment
										Completed</h6>
									<span class="note-number">4</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import RadialBarChart from '../../../Charts/RadialBarChart.vue'
export default {
	components: {
		RadialBarChart,
	},
	layout: (h, page) => h(Main, [page]),
	data() {
		return {
			chatComponentKey: 0,
			series: [62],
			chartOptions: {
				chart: {
					height: 350,
					type: 'radialBar',
				},
				plotOptions: {
					radialBar: {
						hollow: {
							size: '70%',
						}
					},
				},
				labels: ['Cricket'],
			},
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
