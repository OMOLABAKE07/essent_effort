<template>
	<div class="">
		<!-- <div class="header bg-white">
			<div class="row">
				<div class="col-md-10"></div>
				<div class="col-md-2 row">
					<div class="mr-3">
						<img src="/images/student-image.png" alt="" class="rounded-circle">
					</div>
					<div class="pt-3">
						<h3 class="student-name">Adesola O <i class="fa fa-solid fa-chevron-down"></i></h3>
					</div>
				</div>
			</div>
		</div> -->
		<div class="welcome-text">
			<h4>
				Welcome Adesola!
			</h4>
			<h6>
				Always stay updated in your student portal
			</h6>
		</div>
		<div class="badge-holder py-2 pl-3">
			<div>
				<h4>Weekly Learning Badge</h4>
			</div>
			<div class="row card-space">
				<!-- Chevron Left Control -->
				<div class="col-1 d-flex align-items-center justify-content-center">
					<i @click="prevCard" class="fa fa-chevron-left"></i>
				</div>

				<!-- Card Carousel Wrapper -->
				<div class="col-10 overflow-hidden">
					<div class="d-flex gap"
						:style="`transform: translateX(${currentPosition}px); transition: transform 0.5s ease;`">
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Weekly streak</h5>
								<img src="/images/reward-cup.png" width="100%" alt="reward cup">
							</div>
						</div>

						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title font-weight-bolder">week one</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/gold-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										500 point
									</h6>
								</div>
							</div>
						</div>

						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">week two</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">week three</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title">Card 2</h5>
								<p class="card-text">Some quick example text for Card 2.</p>
							</div>
						</div>
					</div>
				</div>

				<!-- Chevron Right Control -->
				<div class="col-1 d-flex align-items-center justify-content-center">
					<i @click="nextCard" class="fa fa-chevron-right"></i>
				</div>
			</div>

		</div>
		<div class="row mt-3">
			<div class="col-md-7">
				<div class="card" style="box-shadow: none;">
					<div class="card-body">

						<div class="l-progress pt-2">
							<h3>Learning Progress</h3>
						</div>
						<div class="row">
							<div class="col-md-6"></div>
							<div class="col-md-6">
								<div class="card px-4 py-2">
									<div class="row">
										<div class="col-md-6 general text-center p-2 tab"
											:class="{ 'active': tab === 'tab1' }" @click="tab = 'tab1'">
											<h6>General View</h6>
										</div>
										<div class="col-md-6 view text-center p-2 tab"
											:class="{ 'active': tab === 'tab2' }" @click="tab = 'tab2'">
											<h6>View Per subject</h6>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="content mt-3">
							<div v-if="tab === 'tab1'" class="div1">
								<div class="row">
									<div class="col-md-7 row">
										<div class="col-md-6 mb-2">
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
														<BarChat :chartdata="chartdata" :options="chatoptions"
															:key="chatComponentKey" />

													</div>
													<div class="col-md-4 py-md-5">
														<h6 class="task mb-md-3 font-weight-bolder text center">
															Task for the Week
														</h6>
														<div>
															<div class="d-flex">
																<img src="/images/book-new.png" alt=""
																	class="second-lesson-icon">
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
																<img src="/images/book-new.png" alt=""
																	class="second-lesson-icon">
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
							<div v-else class="div2">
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
											<!-- <DoughNut :labels="this.doughNutSenior.labels"
												:datasets="this.doughNutSenior.datasets" :key="chatComponentKey" /> -->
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
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-5">
				<div class="card" style="box-shadow: none;">
					<div class="card-body">
						<div class="l-progress pt-2">
							<h3 class="font-weight-bolder py-md-4 mb-md-2">Learning Leaderboard</h3>
							<div class="card pb-md-3">
								<div class="awards">
									<!-- <div class="student-image">
										<img src="/images/student-image.png" alt="" class="rounded-circle">
									</div> -->
									<div class="text-center">
										<h2 class="top-learner pt-md-3">June Top Learner</h2>
										<div class="mt-md-4 name-holder">
											<div>
												<h4>Adewunmi Ifeoluwa</h4>
												<h6>Ijebu-Ode Grammar school</h6>
											</div>
											<div class="d-flex record">
												<div>
													<span>700</span>
													<h6 class="point-time">Point</h6>
												</div>
												<div>
													<span>30mins</span>
													<h6 class="point-time">Time</h6>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="mt-md-3" style="overflow-x: hidden;">
									<table class="table table-responsive table-scrolled">
										<thead>
											<tr>
												<th width="5%" class="table-head">Ranking</th>
												<th width="40%" class="table-head">Name</th>
												<th width="15%" class="table-head">Class</th>
												<th width="20%" class="table-head">Time</th>
												<th width="20%" class="table-head">Point</th>
											</tr>
										</thead>
										<tbody>
											<tr class="columns">
												<td class="text-center">1</td>
												<td>Falade Joy</td>
												<td>SS1</td>
												<td>20 MINS</td>
												<td>800</td>
											</tr>
											<tr class="columns">
												<td class="text-center">2</td>
												<td>Falade Joy</td>
												<td>SS1</td>
												<td>20 MINS</td>
												<td>800</td>
											</tr>
											<tr class="columns">
												<td class="text-center">3</td>
												<td>Falade Joy</td>
												<td>SS1</td>
												<td>20 MINS</td>
												<td>800</td>
											</tr>
											<tr class="columns">
												<td class="text-center">4</td>
												<td>Falade Joy</td>
												<td>SS1</td>
												<td>20 MINS</td>
												<td>800</td>
											</tr>
											<tr class="columns">
												<td class="text-center">5</td>
												<td>Falade Joy</td>
												<td>SS1</td>
												<td>20 MINS</td>
												<td>800</td>
											</tr>
										</tbody>
									</table>
									<div class="row">
										<div class="col-6"></div>
										<div class="col-md-5 col-sm-12">
											<button type="button"
												class="btn view-button btn-block d-sm-block d-md-inline-block">View
												Leaderboard</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-7 mt-3">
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
						<AreaChart :series="chartSeries" :title="'Custom Chart Title'" />
					</div>
				</div>
			</div>
			<div class="col-md-5">

			</div>
		</div>
	</div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueCircle from "vue2-circle-progress";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import moment from "moment";
import BarChat from '../../Charts/chart';
import DoughNut from "../../Charts/Doughnut";
import RadialBarChart from '../../Charts/RadialBarChart.vue'
import AreaChart from '../../Charts/ApexAreaChart.vue'



import Trend from "vuetrend";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
import Vue from "vue";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
	faTrashAlt,
	faCheck,
	faCalendarAlt,
	faAngleDown,
	faAngleUp,
	faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
import JwPagination from "jw-vue-pagination";
Vue.component("jw-pagination", JwPagination);

export default {
	props: ['student_data', 'totals'],
	
	components: {
		RadialBarChart, AreaChart,
		BarChat,
		DoughNut,
		PageTitle,
		VuePerfectScrollbar,
		VueElementLoading,
		VueCircle,
		Slick,
		"font-awesome-icon": FontAwesomeIcon,
		trend: Trend,
		Spinner,
	},
	layout: (h, page) => h(Main, [page]),
	data() {
		return {
			heading: "Student Learning Progress",
			subheading: "Learning Progress Per Subject",
			icon: "vsm-icon pe-7s-display1",
			loading: false,
			showModal: false,
			chatComponentKey: 0,
			currentPosition: 0,
			cardWidth: 0,
			tab: 'tab1',
			chartSeries: [
				{
					name: 'XYZ MOTORS',
					data: [10, 20, 30]
				},
			],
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

			series: [70],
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
		};
	},

	metaInfo() {
		return {
			title: "Student Learning Progress",
		};
	},
	methods: {
		initCarousel() {

			const $ = require('jquery');
			require('bootstrap');
			$('#demo').carousel();
		},

		nextCard() {
			const maxTranslate = -(15 - 8) * this.cardWidth; // Total cards - visible cards
			if (this.currentPosition > maxTranslate) {
				this.currentPosition -= this.cardWidth;
			}
		},
		prevCard() {
			if (this.currentPosition < 0) {
				this.currentPosition += this.cardWidth;
			}
		},

	},
	computed: {
	},

	created() {

	},

	mounted() {
		this.initCarousel();
		this.$nextTick(() => {
			this.cardWidth = this.$el.querySelector('.card').offsetWidth + 20; // Adjust for the margin
		});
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

.student-name {
	color: #0A6914;
	font-size: 18px;
	font-weight: 500;
}

.welcome-text h4 {
	color: black;
	font-size: 20px;
	font-weight: 600;
}

.welcome-text h6 {
	color: black;
	font-size: 9.58px;
	font-weight: 400;
}

.badge-holder {
	background-image: linear-gradient(90deg, #169655 0%, #406753 94%);
	border-radius: 5px;
	overflow: hidden;
	width: 100%;
	height: 100%;
	/* position: relative; */
}

.badge-holder h4 {
	color: white;
	font-size: 18px;
	font-weight: 500;
}

.l-progress {
	color: black;
	font-size: 19.33px;
	font-weight: 600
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
