<template>
	<div>
		<div class="row">
			<div class="col-md-7 row">
				<div class="col-md-6 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Session</span>
						</div>
						<select class="form-control custom-select" v-model="filter.selectedSesTerm">
							<option value="">-- Select Term --</option>
							<option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
								{{ ses_term.session_name + " - " + ses_term.term_name }}
							</option>
						</select>
					</div>

				</div>
				<div class="col-md-6 mb-2">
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
			<div class="col-md-5"></div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-body">
						<div class="circle-holder mx-5">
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
							<div class="col-8">
								<!-- v-if="!loading" -->
								<BarChat :chartdata="chartdata" :options="chatoptions" :key="chatComponentKey" />

							</div>
							<div class="col-md-4 py-md-5">
								<h6 class="task mb-md-3 font-weight-bolder text center">
									Task for the Week
								</h6>
								<div>
									<div class="d-flex">
										<img src="/images/book-new.png" alt="" class="second-lesson-icon">
										<h5 class="lesson-notes pt-1">Lesson Content</h5>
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
									<div class="d-flex">
										<img src="/images/book-new.png" alt="" class="second-lesson-icon">
										<h5 class="lesson-notes pt-1">Assessment</h5>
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
				wekkId: "",
			},
			loading: false,
			sesTermAll:"",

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
								display: true,
								beginAtZero: true,
							},
							gridLines: {
								display: false,
							},
						},
					],
					xAxes: [
						{
							ticks: {
								display: true,
								// This is where we define the labels for the x-axis
								callback: function (value, index) {
									return ["Math", "ENG", "YOR"][index];
								},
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
				labels: ["Math", "ENG", "YOR"], // Ensure this matches the axis labels
				datasets: [
					{
						label: "Student Progress", // A common label for the dataset
						backgroundColor: ["#0A6914", "RGBA(0,254,0,0.32)", "RGBA(55, 18, 66, 0.76)"],
						borderColor: ["#0A6914", "RGBA(0,254,0,1)", "RGBA(220, 66, 150, 0.76)"],
						borderWidth: 1,
						hoverBackgroundColor: ["RGBA(225,0,0,0.23)", "RGBA(225,0,0,0.23)", "RGBA(112, 58, 157, 0.76)"],
						hoverBorderColor: ["RGBA(0,255,0,0.99)", "RGBA(0,255,0,0.99)", "RGBA(142, 247, 27, 0.59)"],
						borderCapStyle: "round",
						data: [10, 20, 15], // Data for Math
					},

				],
			},
		}
	},

	metaInfo() {

	},
	methods: {
		getAllTerm() {
			this.loading = true;
			axios
				.get(this.route("api.get_session_term"))
				.then((res) => {
					this.sesTermAll = res.data.data;
				})
				.catch((err) => {
					this.$swal("Error", "Error", "error");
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
		this.getAllTerm();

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
