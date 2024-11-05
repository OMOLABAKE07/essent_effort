<template>
	<div>
		<div class="row">
			<div class="col-lg-7 col-md-12 col-12 row">
				<div class="col-md-6 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text" v-if="sessionloading == true">
								<i class="fa fa-spinner fa-pulse fa-1x"></i>
							</span>
							<span v-else class="input-group-text">Session</span>
						</div>
						<select class="form-control custom-select" v-model="filter.selectedSesTerm">
							<option value="">-- Select Term --</option>
							<option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term">
								{{ ses_term.session_name + " - " + ses_term.term_name }}
							</option>
						</select>
					</div>

				</div>
				<div class="col-md-6 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text" v-if="loading == true">
								<i class="fa fa-spinner fa-pulse fa-1x"></i>
							</span>
							<span class="input-group-text" v-else>Week</span>
						</div>
						<select class="form-control custom-select" v-model="filter.weekId">
							<option value="">-- Select Weeks --</option>
							<option v-for="wk in weeks" :key="wk.id" :value="wk.id">
								{{ wk.week_name }}
							</option>
						</select>
					</div>

				</div>
			</div>
			<div class="col-md-5"></div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<!-- <div class="card"> -->
					<div class="card-body">
						<div class="circle-holder mx-md-5 ml-0 mr-2">
							<div class="item">
								<div class="circle-green mr-2"></div>
								<p class="text pt-3">High Achiever</p>
							</div>
							<div class="item">
								<div class="circle-yellow mr-2"></div>
								<p class="text pt-3">Average Performance</p>
							</div>
							<div class="item">
								<div class="circle-red mr-2"></div>
								<p class="text pt-3">Need Improvement</p>
							</div>
						</div>

						<div class="row">
							<div class="col-lg-8 col-md-12 col-12">
								<!-- v-if="!loading" -->
								<BarChat :chartdata="chartdata" :options="chatoptions" :key="chatComponentKey" />

							</div>
							<div class="col-lg-4 col-md-12 col-12 py-md-5">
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
											<span class="note-number">{{ total && total.total_lesson_notes }}</span>
										</div>
										<div class="vertical-divider"></div>
										<div class="col-6 text-center">
											<h6 class="total-notes">Note Completed</h6>
											<span class="note-number">{{ total && total.total_lesson_notes_read
												}}</span>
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
											<span class="note-number">{{ total && total.total_quiz }}</span>
										</div>
										<div class="vertical-divider"></div>
										<div class="col-6 text-center">
											<h6 class="total-notes">Assessment Completed</h6>
											<span class="note-number">{{ total && total.total_quiz_taken }}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				<!-- </div> -->
			</div>
		</div>
	</div>
</template>

<script>
import BarChat from '../../../Charts/chart';
export default {
	components: {
		BarChat,
	},
	layout: (h, page) => h(Main, [page]),
	data() {
		return {
			filter: {
				selectedSesTerm: "",
				weekId: "",
				term_id:""
			},
			loading: false,
			sessionloading:false,
			sesTermAll: "",
			weeks: "",
			studentAnalytics: "",
			total:"",

			chatComponentKey: 0,
			chatoptions: {
				layout: {
					padding: {
						left: 0,
						right: 8,
						top: 0,
						bottom: 0,
					},
				},
				scales: {
					yAxes: [
						{
							ticks: {
								beginAtZero: true,
								min: 0,        // Minimum value on the Y-axis
								max: 100,      // Maximum value on the Y-axis
								callback: function (value) {
									return value + "%";  // Add percentage symbol to the labels
								},
								stepSize: 10,  // Define step size between ticks
							},
							gridLines: {
								display: true,
							},
						},
					],
					xAxes: [
						{
							ticks: {
								display: true,
							},
							gridLines: {
								display: false,
							},
						},
					],
				},
				legend: {
					display: false,
				},
				responsive: true,
				maintainAspectRatio: true,
			},

			chartdata: {
				labels: [],
				datasets: [
					{
						label: 'Student Progress',
						backgroundColor: [],
						borderColor: [],
						borderWidth: 1,
						data: [],
					},
				],
			},
		};
	},

	metaInfo() {

	},
	methods: {

		getStudentAnalytics() {
			this.loading = true;
			axios
				.get("/digital_class/student_lesson_note/get-student-analytics", {
					params: {
						selectedSesTerm: this.filter.selectedSesTerm.id,
						term_id: this.filter.selectedSesTerm.term_id,
						weekId: this.filter.weekId,
					}
				})
				.then((res) => {
					this.studentAnalytics = res.data.student_data;
					this.total = res.data.totals;
					this.updateChartData();
				})
				.catch((err) => {
				})
				.finally(() => {
					this.loading = false;
				});
		},
		updateChartData() {
			// Reset data
			this.chartdata.labels = [];
			this.chartdata.datasets[0].data = [];
			this.chartdata.datasets[0].backgroundColor = [];
			this.chartdata.datasets[0].borderColor = [];

			this.studentAnalytics.forEach((item) => {
				this.chartdata.labels.push(item.subject_name); // Add subject name
				this.chartdata.datasets[0].data.push(item.total_percentage); // Add total percentage
				this.chartdata.datasets[0].backgroundColor.push(item.color); // Add dynamic background color
				this.chartdata.datasets[0].borderColor.push(item.color); // Add dynamic border color
			});

			// Trigger chart update
			this.chatComponentKey += 1;
		},
		getAllTerm() {
			this.sessionloading = true;
			axios
				.get(this.route("api.get_session_term"))
				.then((res) => {
					this.sesTermAll = res.data.data;
					const activeSessionTerm = res.data.data.find(element => element.status === "active");
					if (activeSessionTerm) {
						this.filter.selectedSesTerm = activeSessionTerm;
					}
				})
				.catch((err) => {
				})
				.finally(() => {
					this.sessionloading = false;
				});
		},

		loadWeeks() {
			this.loading = true;

			axios
				.get("/digital_class/student_lesson_note/weeks")
				.then((response) => {
					this.weeks = response.data;
				})
				.catch((error) => {
					this.loading = false;
				})
				.finally(() => (this.loading = false));
		},
	},
	computed: {
	},

	created() {

	},
	watch: {
		'filter.selectedSesTerm': function () {
			this.getStudentAnalytics();
		},
		'filter.weekId': function () {
			this.getStudentAnalytics();
		},
	},

	mounted() {
		this.filter.selectedSesTerm = this.$page.props.active_session.id;
		this.filter.term_id = this.$page.props.active_session.term_id;
		this.filter.weekId = this.$page.props.active_week.week_id;
		this.getAllTerm();
		this.loadWeeks();


	},


};
</script>

<style scoped>
.circle-holder {
	display: flex;
	justify-content: space-between;
}

.item {
	display: flex;
	align-items: center;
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

:deep .chartjs-size-monitor #bar-chart{
	height: 300px !important;
}

:deep #bar-chart {
	height: 300px !important;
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
		font-size: 9px;
		font-weight: 300;
		margin: 10px auto;
	}
}

@media (min-width: 801px) and (max-width: 1024px) {}
</style>
