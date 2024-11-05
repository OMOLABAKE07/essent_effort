<template>
	<div>
		<div class="card px-4" style="box-shadow: none;">
		<div>
			<h3 class="font-weight-bolder py-md-4 mb-md-2">Time Spent Studying</h3>
			<div class="row">
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text" v-if="timeloading == true">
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
				<div class="col-md-8"></div>
			</div>
			<div>
				<AreaChart :series="series" :weekLabels="weekLabels"  :title="'Custom Chart Title'" />
			</div>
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
			timeloading:false,

			filter: {
				selectedSesTerm: "",
				// weekId: "",
				term_id: ""
			},
			chatComponentKey: 0,
			sesTermAll: [],
			series: [],
			weekLabels: [],
			timeStudied:"",
		}
	},

	metaInfo() {

	},
	methods: {
		// convertTimeToMinutes(timeString) {
		// 	const [minutes, seconds] = timeString.split(':').map(Number);
		// 	return (minutes + seconds / 60).toFixed(2); // Convert to total minutes
		// },
		convertTimeToMinutes(timeString) {
			const [minutes, seconds] = timeString.split(':').map(Number);
			// Format the result as `1.38` where `.38` directly represents seconds
			return `${minutes}.${seconds.toString().padStart(2, '0')}`;
		},

		getTimeStudied() {
			this.timeloading = true;
			axios
				.get("/digital_class/student_lesson_note/get_time_studied", {
					params: {
						selectedSesTerm: this.filter.selectedSesTerm.id,
						term_id: this.filter.selectedSesTerm.term_id,
					}
				})
				.then((res) => {
					this.timeStudied = res.data;
					console.log(this.timeStudied, 54635);
					

					// Prepare chart data
					this.weekLabels = this.timeStudied.map(week => week.week_name);
					this.series = [
						{
							name: 'Total Time',
							data: this.timeStudied.map(week => this.convertTimeToMinutes(week.time)) // Convert time format
						}
					];

				})
				.catch((err) => {
				})
				.finally(() => {
					this.timeloading = false;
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
	},
	computed: {
	},

	created() {

	},

	mounted() {
		this.filter.selectedSesTerm = this.$page.props.active_session.id;
		this.filter.term_id = this.$page.props.active_session.term_id;
		// this.filter.weekId = this.$page.props.active_week.week_id;
		this.getAllTerm()
	},

	watch: {
		'filter.selectedSesTerm': function () {
			this.getTimeStudied();
		},
		// 'filter.weekId': function () {
		// 	this.getStudentAnalytics();
		// },
	},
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
