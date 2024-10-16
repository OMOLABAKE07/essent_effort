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
				<div class="col-lg-5 col-md-12 col-12 ">
					<RadialBarChart :series="[62]" hollowSize="62%" :labels="['Completed']" />
				</div>
				<div class="col-lg-6 col-md-12 col-12 py-md-5 ml-3 ml-md-0">
					<h6 class="task mb-md-3 font-weight-bolder text center">
						Task for the Week
					</h6>
					<div>
						<div class="row">
							<div class="col-2"></div>
							<div class="col-8 d-flex">
								<img src="/images/book-new.png" alt="" class="second-lesson-icon">
								<h5 class="lesson-notes pt-1">Lesson Content</h5>
							</div>
							<div class="col-2"></div>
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
					<div class="mt-md-3">
						<div class="row">
							<div class="col-2"></div>
							<div class="col-8 d-flex">
								<img src="/images/book-new.png" alt="" class="second-lesson-icon">
								<h5 class="lesson-notes pt-1">Assessment</h5>
							</div>
							<div class="col-2"></div>
						</div>
						<div class="row mt-md-5 mt-2">
							<div class="col-5 text-center">
								<h6 class="total-notes">Total Assessment</h6>
								<span class="note-number">10</span>
							</div>
							<div class="vertical-divider"></div>
							<div class="col-6 text-center">
								<h6 class="total-notes">Assessment Completed</h6>
								<span class="note-number">5</span>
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
.item {
	display: flex;
	align-items: center;
	/* Align circles and text vertically */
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

.total-notes-long {
	font-size: 6px;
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

@media only screen and (min-width: 360px) and (max-width: 800px) {
	.text {
		color: #666666;
		font-size: 10px;
		font-weight: 400;
	}

	.total-notes {
		color: black;
		font-size: 10px;
		font-weight: 300;
		margin: 10px auto;
	}

	.total-notes-long {
		font-size: 9px;
	}
}

@media (min-width: 801px) and (max-width: 1024px) {}
</style>
