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
								<GeneralView/>
							</div>
							<div v-else class="div2">
								<ViewPerSubject/>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-5">
				<LearningLeaderboard/>
			</div>
		</div>
		<div class="row">
			<div class="col-md-7 mt-3">
				<TimeStudied/>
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
import Trend from "vuetrend";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
import Vue from "vue";
import GeneralView from "./StudentAnalytics/GeneralView.vue";
import ViewPerSubject from "./StudentAnalytics/ViewPerSubject.vue";
import LearningLeaderboard from "./StudentAnalytics/LearningLeaderboard.vue";
import TimeStudied from "./StudentAnalytics/TimeStudied.vue";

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
		PageTitle,
		VuePerfectScrollbar,
		VueElementLoading,
		VueCircle,
		Slick,
		"font-awesome-icon": FontAwesomeIcon,
		trend: Trend,
		Spinner,
		GeneralView,
		ViewPerSubject,
		LearningLeaderboard,
		TimeStudied,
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
@media only screen and (min-width: 360px) and (max-width: 800px){
	.weekly-cards {
        min-width: 49.5%; /* Adjust width for smaller screens */
        margin-right: 10px; /* Smaller margin for mobile */
    }
}
</style>
