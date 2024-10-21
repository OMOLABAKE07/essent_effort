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
			<div class="row">
				<!-- Chevron Left Control -->
				<div class="col-1 d-flex align-items-center justify-content-center">
					<i @click="prevCard" class="fa fa-chevron-left text-white control" style="cursor: pointer;"></i>
				</div>

				<!-- Card Carousel Wrapper -->
				<div class="col-md-10 col-9 overflow-hidden">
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
								<h5 class="card-title weeks-font font-weight-bolder">Week one</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/gold-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-green">
										<i class="fa fa-check text-white"></i>
									</div>
								</div>
							</div>
						</div>

						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week two</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/gold-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">300 point</span>
									</h6>
									<div class="text-center back-green">
										<i class="fa fa-check text-white"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week three</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/gold-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">50 point</span>
									</h6>
									<div class="text-center back-green">
										<span class="claim">claim</span>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week four</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">50 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week five</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">50 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week six</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week seven</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week eight</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week nine</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week ten</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week eleven</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week twelve</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week thirteen</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="card weekly-cards">
							<div class="card-body">
								<h5 class="card-title weeks-font">Week fourteen</h5>
								<div class="card-text">
									<div class="text-center">
										<img src="/images/silver-diamond.png" width="50%" alt="reward">
									</div>
									<h6 class="text-center">
										<span style="color:rgba(0, 0, 0, 0.13)">500 point</span>
									</h6>
									<div class="text-center back-grey">
										<i class="fa fa-lock"></i>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Chevron Right Control -->
				<div class="col-1 d-flex align-items-center justify-content-center">
					<i @click="nextCard" class="fa fa-chevron-right text-white control" style="cursor: pointer;"></i>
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
							<div class="col-lg-6 col-md-12 col-12"></div>
							<div class="col-lg-6 col-md-12 col-12">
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
								<GeneralView />
							</div>
							<div v-else class="div2">
								<ViewPerSubject />
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-5">
				<LearningLeaderboard />
			</div>
		</div>
		<div class="row">
			<div class="col-md-7 mt-3">
				<TimeStudied />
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

			badgePoint:"",
		};
	},

	metaInfo() {
		return {
			title: "Student Learning Progress",
		};
	},
	methods: {
		claimReward(weekId) {
			// Logic to claim reward for the specified week
			console.log("Claiming reward for week:", weekId);
		},
		getAllBadgePoints() {
			this.loading = true;
			axios
				.get("/digital_class/student_lesson_note/get-all-badge-point")
				.then((res) => {
					this.badgePoint = res.data;
					
				})
				.catch((err) => {
				})
				.finally(() => {
					this.loading = false;
				});
		},
		initCarousel() {
			const $ = require('jquery');
			require('bootstrap');
			$('#demo').carousel();
		},

		setVisibleCards() {
			// Set number of visible cards based on screen size
			if (window.innerWidth <= 576) {
				this.visibleCards = 2; // Mobile
				this.cardWidth = (this.$el.querySelector('.weekly-cards').offsetWidth + 10); // 45% width with 10px margin for mobile
			} else if (window.innerWidth <= 800) {
				this.visibleCards = 4; // Tablet
				this.cardWidth = (this.$el.querySelector('.weekly-cards').offsetWidth + 10); // 25% width with 10px margin for tablet
			} else {
				this.visibleCards = 8; // Desktop
				this.cardWidth = (this.$el.querySelector('.weekly-cards').offsetWidth + 20); // 10% width with 20px margin for large screens
			}

			this.totalCards = 15; // Total number of cards

			// Calculate maxTranslate to allow scrolling until the last card is fully visible
			this.maxTranslate = -(this.totalCards - this.visibleCards) * this.cardWidth;

			// Update maxTranslate when the screen size changes
			window.addEventListener('resize', () => {
				this.setVisibleCards(); // Recalculate everything on resize
			});
		},

		nextCard() {
			// Move one card at a time, but ensure you don't go beyond the maxTranslate
			const newPosition = this.currentPosition - this.cardWidth;
			if (newPosition >= this.maxTranslate) {
				this.currentPosition = newPosition;
			} else {
				this.currentPosition = this.maxTranslate; // Stop at the last card
			}
		},

		prevCard() {
			// Move one card at a time, but ensure you don't go beyond the start (0 position)
			const newPosition = this.currentPosition + this.cardWidth;
			if (newPosition <= 0) {
				this.currentPosition = newPosition;
			} else {
				this.currentPosition = 0; // Stop at the first card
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
			// Dynamically calculate the card width including margin
			this.cardWidth = this.$el.querySelector('.card').offsetWidth + parseInt(getComputedStyle(this.$el.querySelector('.card')).marginRight);
			this.setVisibleCards();
		});
		// Recalculate visible cards and max translate on resize
		window.addEventListener('resize', this.setVisibleCards);

		this.getAllBadgePoints()
	},

	beforeDestroy() {
		window.removeEventListener('resize', this.setVisibleCards);
	},

	watch: {},
};
</script>
<style scoped>
.weekly-cards {
	height: 160px;
	border: 0.9px dashed black;
	border-radius: 8px;
	min-width: 10%;
	flex-shrink: 0;
	margin-right: 20px;
}

.weekly-cards:last-child {
	margin-right: 10px;
}

.weeks-font {
	font-size: 10px;
	font-weight: 500;
}

.overflow-hidden {
	overflow: hidden;
}

.student-name {
	color: #0A6914;
	font-size: 18px;
	font-weight: 500;
}

.back-green {
	background-color: #0A6914;
	border-radius: 4.42px;
	padding: 1.5px;
}

.back-grey {
	background-color: #bababa;
	border-radius: 4.42px;
	padding: 1.5px;
	color: #5e6067;
}

.control {
	font-size: 20px;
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

.claim {
	font-size: 12px;
	color: #E9E2E2;
	font-weight: 500;
}

.text {
	color: #666666;
	font-size: 12.18px;
	font-weight: 500;
}

@media only screen and (min-width: 360px) and (max-width: 800px) {
	.weekly-cards {
		height: auto;
		min-width: 45%;
		margin-right: 10px;
	}

	.weekly-cards:last-child {
		margin-right: 0px;
	}

	.general h6 {
		font-size: 13px;
	}

	.tab {
		padding: 2px;
		cursor: pointer;
	}

	.control {
		font-size: 10px;
	}

	.tab.active {
		background-color: #086914;
		color: white;
		padding: 2px;
		border-radius: 25px;
	}

	.l-progress {
		color: black;
		font-size: 14.33px;
		font-weight: 600
	}

}

@media (min-width: 801px) and (max-width: 1024px) {
	.weekly-cards {
		height: auto;
		min-width: 25%;
		margin-right: 10px;
	}

	.view h6,
	.general h6 {
		font-size: 15px;
	}

	.tab {
		padding: 2px;
		cursor: pointer;
	}

	.control {
		font-size: 18px;
	}

	.tab.active {
		background-color: #086914;
		color: white;
		padding: 2px;
		border-radius: 25px;
	}
}
</style>
