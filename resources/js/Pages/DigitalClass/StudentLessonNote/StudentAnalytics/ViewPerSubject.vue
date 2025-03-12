<template>
	<div>
		<div class="row">
			<div class="col-md-12 col-12 row">
				<div class="col-md-4 col-12  mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text" v-if="loading == true">
								<i class="fa fa-spinner fa-pulse fa-1x"></i>
							</span>
							<span class="input-group-text" v-else>Session</span>
						</div>
						<select class="form-control custom-select" v-model="filter.selectedSesTerm">
							<option value="">-- Select Term --</option>
							<option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term">
								{{ ses_term.session_name + " - " + ses_term.term_name }}
							</option>
						</select>
					</div>

				</div>
				<div class="col-md-5 col-12 mb-2">
					<div class="input-group">

						<div class="input-group-prepend">
							<span class="input-group-text" v-if="subjectloading == true">
								<i class="fa fa-spinner fa-pulse fa-1x"></i>
							</span>
							<span class="input-group-text" v-else>Subject</span>
						</div>
						<select class="form-control custom-select" v-model="filter.sub_code">
							<option value="">-- Select subject --</option>
							<option v-for="sub in subject" :key="sub.id" :value="sub.subject_code">
								{{ sub && sub.subject_name }}
							</option>
						</select>
					</div>

				</div>
				<div class="col-md-3 col-12 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text" v-if="weekloading == true">
								<i class="fa fa-spinner fa-pulse fa-1x"></i>
							</span>
							<span class="input-group-text" v-else>Week</span>
						</div>
						<select class="form-control custom-select" v-model="filter.weekId">
							<option value="">-- Select Weeks --</option>
							<option v-for="wk in weeks" :key="wk.id" :value="wk.id">
								{{ wk && wk.week_name }}
							</option>
						</select>
					</div>
				</div>
			</div>
		</div>
		<!-- <div class="card"> -->
			<div class="row">
				<div class="col-md-5">
					<RadialBarChart :series="series && series.length ? series : [0]" hollowSize="62%"
						:labels="label && label.length ? label : ['No Data']" />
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
									<span class="note-number">{{ total && total.total_lesson_notes ?
										total.total_lesson_notes : 0 }}</span>
								</div>
								<div class="vertical-divider"></div>
								<div class="col-6 text-center">
									<h6 class="total-notes">Note Completed</h6>
									<span class="note-number">{{ total && total.total_lesson_notes_read ?
										total.total_lesson_notes_read : 0
										}}</span>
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
									<span class="note-number">{{ total && total.total_quiz ? total.total_quiz : 0
										}}</span>
								</div>
								<div class="vertical-divider"></div>
								<div class="col-6 text-center">
									<h6 class="total-notes" style="font-size: 6px;">Assessment
										Completed</h6>
									<span class="note-number">{{ total && total.total_quiz_taken ?
										total.total_quiz_taken : 0 }}</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<!-- </div> -->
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
			filter: {
				selectedSesTerm: "",
				weekId: "",
				term_id: "",
				sub_code: "",
			},
			loading: false,
			subjectloading: false,
			weekloading: false,
			sesTermAll: "",
			weeks: "",
			studentAnalytics: "",
			total: "",
			subject: "",
			chatComponentKey: 0,
			series: [],
			label:[],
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
		getStudentAnalytics() {
			this.loading = true;
			axios
				.get("/digital_class/student_lesson_note/get-student-analytics", {
					params: {
						selectedSesTerm: this.filter.selectedSesTerm.id,
						term_id: this.filter.selectedSesTerm.term_id,
						weekId: this.filter.weekId,
						subject_code: this.filter.sub_code,

					}
				})
				.then((res) => {
					this.studentAnalytics = res.data.student_data;

					this.total = res.data.totals;

					this.series = this.studentAnalytics.map(student => student.total_percentage);
					this.label =this.studentAnalytics.map(student => student.subject_name)
				})
				.catch((err) => {
				})
				.finally(() => {
					this.loading = false;
				});
		},

		getSubjects() {
			this.subjectloading = true;
			axios
				.get("/digital_class/student_lesson_note/get_subjects", {
					params: {
						selectedSesTerm: this.filter.selectedSesTerm.id,
						term_id: this.filter.selectedSesTerm.term_id,

					}
				})
				.then((res) => {
					this.subject = res.data;
					if (this.subject.length && !this.filter.sub_code) {
						this.filter.sub_code = this.subject[0].subject_code;
					}
				})
				.catch((err) => {
				})
				.finally(() => {
					this.subjectloading = false;
				});
		},
		getAllTerm() {
			this.loading = true;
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
					this.loading = false;
				});
		},

		loadWeeks() {
			this.weekloading = true;

			axios
				.get("/digital_class/student_lesson_note/weeks")
				.then((response) => {
					this.weeks = response.data;
				})
				.catch((error) => {
					this.weekloading = false;
				})
				.finally(() => (this.weekloading = false));
		},

	},
	watch: {
		'filter.selectedSesTerm': function () {
			this.getStudentAnalytics();
			this.getSubjects();
		},
		'filter.weekId': function () {
			this.getStudentAnalytics();
		},
		'filter.sub_code': function () {
			this.getStudentAnalytics();
		},
	},
	computed: {
	},

	created() {

	},

	mounted() {
		// this.filter.selectedSesTerm = this.$page.props.active_session.id;
		this.filter.term_id = this.$page.props.active_session.term_id;
		this.filter.weekId = this.$page.props.active_week.week_id;
		this.getAllTerm();
		this.loadWeeks();
		this.getSubjects()

	},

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
