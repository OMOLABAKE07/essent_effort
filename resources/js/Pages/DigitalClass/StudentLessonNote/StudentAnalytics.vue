<template>
	<div class="">
		<div class="welcome-text">
			<h4>
				Welcome Adesola!
			</h4>
			<h6>
				Always stay updated in your student portal
			</h6>
		</div>
		<div>
			<BadgePoint />
		</div>
		<div class="row mt-3">
			<div class="col-md-7">
				<div class="card" style="box-shadow: none;">
					<div class="card-body">
						<div class=" button-container">
							<button @click="toggleContent" class="mobile-toggle-button btn-success btn-sm">Take
								Assessment</button>
						</div>

						<div class="row">
							<div class="col-lg-6 col-md-12 col-12">
								<div class="l-progress">
									<h3>Learning Progress</h3>
								</div>
								<div class="p-2 mobile-dropdown-content">
									<div class="col-md-3">
										<div style="background-color: #0B6914;" class="p-3 text-center">
											<h1 style="font-size:15px; color: white;">Take Weekly Assessment</h1>
										</div>
										<div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
											<p style="font-size:12px;"><span
													style="color: black; font-weight: 700;">Note:</span>
												You
												must finish the previous assessment before you can
												assess the next.</p>
										</div>

										<div class="p-2" v-for="(week, ind) in weeks" :key="ind">
											<div style=" background-color: #D6DBD4;" class="mb-1 mx-2 text-center"
												:class="{ 'selected-week': week.id === selectedWeekId }">
												<span class="btn" style="font-weight: 700; font-size: 15px;">
													{{ week.week_name }} Assessment
													<span v-if="week.id === selectedWeekId">
														<img src="/images/checked_icon.png" class="selectedWeekId"
															alt="Image" />
													</span>
												</span>

											</div>
										</div>

									</div>
								</div>
							</div>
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
			<div class="col-md-5 large-dropdown-content mt-3">
				<div style="background-color: #0B6914;" class="p-2 text-center">
					<h1 style="font-size:15px; font-weight: 700; color: white;">Take Weekly Assessment</h1>
				</div>
				<div class="p-2" style="background-color: #FDF0D3; border: 2px dotted black;">
					<p style="font-size:12px;">
						<span style="color: black; font-weight: 700;">Note:</span> You
						must finish the previous assessment before you can
						assess the next.
					</p>
				</div>

				<div class="card p-2 scroll-area-lg">

					<div class="" v-for="(week, ind) in weeks" :key="ind">
						<!-- @click="selectWeek(week.id)" -->
						<inertia-link :href="'/digital_class/student_lesson_note/attempt/' + week.id">

							<div style=" background-color: #D6DBD4;" class="mb-1 mx-2 text-center"
								:class="{ 'selected-week': week.id === selectedWeekId }">
								<span class="btn" style="font-weight: 700; font-size: 13px;">
									{{ week.week_name }} Assessment
									<span v-if="week.id === selectedWeekId">
										<img src="/images/checked_icon.png" class="selectedWeekId" alt="Image" />
									</span>
								</span>

							</div>
						</inertia-link>
					</div>
				</div>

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
import BadgePoint from "./StudentAnalytics/BadgePoint.vue";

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
		BadgePoint,

	},
	layout: (h, page) => h(Main, [page]),
	data() {
		return {
			heading: "Student Learning Progress",
			subheading: "Learning Progress Per Subject",
			icon: "vsm-icon pe-7s-display1",
			loading: false,
			badgeloading: false,
			showModal: false,
			chatComponentKey: 0,
			currentPosition: 0,
			cardWidth: 0,
			tab: 'tab1',
			tab2: 'tab2',


			weeks: [],
			selectedWeekId: null,

			
		};
	},

	metaInfo() {
		return {
			title: "Student Learning Progress",
		};
	},
	methods: {

		toggleContent() {
			const content = document.querySelector('.mobile-dropdown-content');
			const button = document.querySelector('.mobile-toggle-button');
			if (content.style.display === 'none' || content.style.display === '') {
				content.style.display = 'block';
				button.classList.add('active');
			} else {
				content.style.display = 'none';
				button.classList.remove('active');
			}
		},
		loadWeeks() {
			this.loading = true;
			axios.get('/digital_class/student_lesson_note/weeks')
				.then(response => {
					this.weeks = response.data;
					if (this.weeks.length > 0) {
						this.selectedWeekId = this.weeks[0].id;
						this.selectWeek(this.selectedWeekId);
					}
				})
				.catch(error => {
					this.loading = false;
				})
				.finally(() => (this.loading = false));
		},

	},
	computed: {
	},

	created() {

	},
	mounted() {
		this.loadWeeks()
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

.selected-week {
	background-color: #7DB117 !important;
}

.selectedWeekId {
	width: 20px;
	height: 20px;
}

.mobile-dropdown-content {
	display: none;
}

.button-container {
	display: flex;
	justify-content: flex-end;
	margin-bottom: 10px;
}

.mobile-toggle-button {
	color: black;
	border: none;
	cursor: pointer;
	font-size: 15px;
	display: flex;
	display: none;
}

.mobile-toggle-button.active {
	background-color: #FDF0D3;
	color: black;
}

/* Style for the content */
.mobile-dropdown-content {
	background-color: #FDF0D3;
	border: 2px dotted black;
}

@media (max-width: 768px) {
	.mobile-dropdown-content {
		display: none;
	}

	.large-dropdown-content {
		display: none;
	}

	.mobile-toggle-button {
		display: block;

	}

}
</style>
