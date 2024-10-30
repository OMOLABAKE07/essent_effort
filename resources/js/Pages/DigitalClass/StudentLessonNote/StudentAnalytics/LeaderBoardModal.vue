<template>
	<div>
		<div class="px-3 pt-2" style="background-color: #f5f3f4;">
			<div class="card mt-2">
				<div class="mb-md-2 monthly-top">
					<h1 class="pt-2 pt-md-3">{{ filter.selectedMonth }} Top Learner</h1>
					<div class="mt-md-4">
						<div class="row">
							<div class="col-md-3"></div>
							<div class="col-md-4 mx-md-0 mx-auto">
								<div>
									<div class="top-l-name">
										<h4 class="font-weight-bolder">{{ getTopstudent[0] && getTopstudent[0].full_name
											}}</h4>
										<h6>{{ getTopstudent[0] && getTopstudent[0].school_name }}</h6>
										<h5 class="font-weight-bolder">{{ getTopstudent[0] &&
											getTopstudent[0].class_name
											}}</h5>
									</div>
									<div class="d-flex record mt-md-4">
										<div>
											<h6 class="point-time">Point</h6>
											<span>{{ getTopstudent[0] && getTopstudent[0].sum_of_total_points_earned
												}}</span>
										</div>
										<div>
											<h6 class="point-time">Time</h6>
											<span>{{ getTopstudent[0] && getTopstudent[0].sum_total_time_spent
												}}</span>

										</div>
									</div>
								</div>
							</div>
							<div class="col-md-5"></div>
						</div>
					</div>
				</div>
			</div>
			<div style="background-color: #dcdcdc;" class="p-3 mt-3">
				<div class="card p-3">
					<div class="row">
						<div class="col-lg-4 col-md-6 col-12 mb-md-0 mb-2">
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
						<div class="col-lg-4 col-md-6 col-12 mb-md-0 mb-2">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text" v-if="sessionloading == true">
										<i class="fa fa-spinner fa-pulse fa-1x"></i>
									</span>
									<span v-else class="input-group-text">Month</span>
								</div>
								<select class="form-control custom-select" v-model="filter.selectedMonth">
									<option value="">-- Select month --</option>
									<option v-for="(mon , index) in monthly" :key="index" :value="mon.month">
										{{ mon.month}}
									</option>
								</select>
							</div>
						</div>
						<div class="col-lg-4 col-md-6 col-12">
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
				</div>
			</div>
			<div>
				<div class="row mt-5 mb-3">
					<div class="col-md-6 col-lg-4 col-12 mb-md-0 mb-4 mt-md-0 mt-3 order-2 order-lg-1 order-md-2">
						<div class="card special-cards py-md-3 px-md-2 px-3 py-2" style="background-color: #e2f1ea;">
							<div class="row">
								<div class="col-4 col-sm-4 col-md-4">
									<img src="/images/student-image.png" alt="" class="rounded-circle">
								</div>
								<div class="col-5 col-sm-4 col-md-4">
									<div class="award-badge second-award">
										<h1 class="text-center">{{ getTopstudent[1] && getTopstudent[1].position }}</h1>
									</div>
								</div>
								<div class="col-3 col-sm-4 col-md-4 font-weight-bolder">
									<h5 class="font-weight-bolder text-center">{{ getTopstudent[1] &&
										getTopstudent[1].class_name }}</h5>
								</div>
							</div>
							<div class="row mt-2">
								<div class="col-11">
									<div>
										<h3 class="name-crd">
											{{ getTopstudent[1] && getTopstudent[1].full_name }}
										</h3>
										<h5 class="sch-crd">
											{{ getTopstudent[1] && getTopstudent[1].school_name }}

										</h5>
									</div>
								</div>
								<div class="col-1"></div>
							</div>
							<hr style="color: #abbfa7;">
							<div class="time-on">
								<div>
									<p class="large-point font-weight-bolder">
										Time
									</p>
									<p class="min-point">
										{{ getTopstudent[1] && getTopstudent[1].sum_total_time_spent }}
									</p>
								</div>
								<div>
									<p class="large-point font-weight-bolder">
										Point
									</p>
									<p class="min-point">
										{{ getTopstudent[1] && getTopstudent[1].sum_of_total_points_earned }}
									</p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-12 mb-md-0 mb-4  mt-md-0 mt-3 order-1 order-lg-2 order-md-1">
						<div class="card special-cards py-md-3 px-md-2 px-3 py-2" style="background-color: #d7e3bf">
							<div class="row">
								<div class="col-4 col-sm-4 col-md-4">
									<img src="/images/student-image.png" alt="" class="rounded-circle">
								</div>
								<div class="col-5 col-sm-4 col-md-4">
									<div class="award-badge first-award">
										<h1 class="text-center">{{ getTopstudent[0] && getTopstudent[0].position }}</h1>
									</div>
								</div>
								<div class="col-3 col-sm-4 col-md-4 font-weight-bolder">
									<h5 class="font-weight-bolder text-center">{{ getTopstudent[0] &&
										getTopstudent[0].class_name }}</h5>
								</div>
							</div>
							<div class="row mt-2">
								<div class="col-md-11">
									<div>
										<h3 class="name-crd">
											{{ getTopstudent[0] && getTopstudent[0].full_name }}
										</h3>
										<h5 class="sch-crd">
											{{ getTopstudent[0] && getTopstudent[0].school_name }}
										</h5>
									</div>
								</div>
								<div class="col-md-1"></div>
							</div>
							<hr style="color: #abbfa7;">
							<div class="time-on">
								<div>
									<p class="large-point font-weight-bolder">
										Time
									</p>
									<p class="min-point">
										{{ getTopstudent[0] && getTopstudent[0].sum_total_time_spent }}
									</p>
								</div>
								<div>
									<p class="large-point font-weight-bolder">
										Point
									</p>
									<p class="min-point">
										{{ getTopstudent[0] && getTopstudent[0].sum_of_total_points_earned }}
									</p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-12 mt-md-0 mt-3 mt-md-0 mt-3 order-3 order-lg-3 order-md-3">
						<div class="card special-cards py-md-3 px-md-2 px-3 py-2" style="background-color: #cfcdce;">
							<div class="row">
								<div class="col-4 col-sm-4 col-md-4">
									<img src="/images/student-image.png" alt="" class="rounded-circle">
								</div>
								<div class="col-5 col-sm-4 col-md-4">
									<div class="award-badge third-award">
										<h1 class="text-center">{{ getTopstudent[2] && getTopstudent[2].position }}</h1>
									</div>
								</div>
								<div class="col-3 col-sm-4 col-md-4 font-weight-bolder">
									<h5 class="font-weight-bolder text-center">{{ getTopstudent[2] &&
										getTopstudent[2].class_name }}</h5>
								</div>
							</div>
							<div class="row mt-2">
								<div class="col-md-11">
									<div>
										<h3 class="name-crd">
											{{ getTopstudent[2] && getTopstudent[2].full_name }}
										</h3>
										<h5 class="sch-crd">
											{{ getTopstudent[2] && getTopstudent[2].school_name }}
										</h5>
									</div>
								</div>
								<div class="col-md-1"></div>
							</div>
							<hr style="color: #abbfa7;">
							<div class="time-on">
								<div>
									<p class="large-point font-weight-bolder">
										Time
									</p>
									<p class="min-point">
										{{ getTopstudent[2] && getTopstudent[2].sum_total_time_spent }}
									</p>
								</div>
								<div>
									<p class="large-point font-weight-bolder">
										Point
									</p>
									<p class="min-point">
										{{ getTopstudent[2] && getTopstudent[2].sum_of_total_points_earned }}
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
			<div class="row mb-3">
				<div class="col-lg-4 col-10">
					<div class="input-group">
						<input type="text" v-model="filter.search" class="form-control" @input="searchApplicant"
							placeholder="Search by Name." />
					</div>
				</div>
				<div class="col-lg-8 col-2"></div>
			</div>
			<div class="card">
				<table class="table table-sm table-responsive-sm table-striped table-bordered table-hover">
					<thead>
						<tr>
							<th style="width: 10%;">#</th>
							<th style="width: 30%;">Name</th>
							<th style="width: 30%;">School</th>
							<th style="width: 10%;">Class</th>
							<th style="width: 10%;">Point</th>
							<th style="width: 10%;">Time</th>
						</tr>
					</thead>
					<tbody>
						<tr style="border: 1px solid #c9d3b1 ;" v-for="(item, index) in student_points.data"
							:key="index">
							<td>{{ index + 1 }}</td>
							<td>{{ item.full_name }}</td>
							<td>{{ item.school_name }}</td>
							<td>{{ item.class_name }}</td>
							<td>{{ item.sum_of_total_points_earned }}</td>
							<td>{{ item.sum_total_time_spent }}</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="card-footer">
				<pagination :links="student_points.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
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
import Pagination from "@/Layout/Components/Pagination";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import moment from "moment";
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
	components: {
		PageTitle,
		VuePerfectScrollbar,
		VueElementLoading,
		VueCircle,
		Pagination,
		Slick,
		"font-awesome-icon": FontAwesomeIcon,
		trend: Trend,
		Spinner,
	},
	layout: (h, page) => h(Main, [page]),
	name: 'LeaderBoardModal',
	props: {
		my_modal: Object,
	},
	data() {
		return {
			heading: "Leaderboard",
			subheading: "Learning leaderboard",
			icon: "vsm-icon pe-7s-display1",
			loading: false,
			showModal: false,
			monthloading:false,

			sessionloading: false,
			sesTermAll: "",
			weeks: "",
			monthly:"",
			student_points: {},
			getTopstudent: {},
			currentLink: "",


			filter: {
				selectedSesTerm: "",
				weekId: "",
				term_id: "",
				search: "",
				selectedMonth:""
			},
		}
	},
	metaInfo() {
		return {
			title: "Learning leaderboard",
		};
	},
	methods: {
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

		getMonthsBySessionTerm() {
			this.monthloading = true;
			axios
				.get("/digital_class/student_lesson_note/get_months_by_session_term",
					{
						params: {
							session_term_id: this.filter.selectedSesTerm.id,
						}
					})
				.then((res) => {
					this.monthly = res.data;
					if (this.monthly.length && !this.filter.selectedMonth) {
						this.filter.selectedMonth = this.monthly[0].month;
					}
				})
				.catch((err) => {
				})
				.finally(() => {
					this.monthloading = false;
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

		getAllLernersPoint(filters = null, url = false) {
			this.loading = true;
			let uri = url
				? url
				: this.route("digital_class.student_lesson_note.get_all_learners_points");
			axios
				.post(uri,
					{
						// params: {
							session_term_id: this.filter.selectedSesTerm.id,
							week_id: this.filter.weekId,
							term_id: this.filter.selectedSesTerm.term_id,
							period_type: this.filter.selectedMonth,
							search: this.filter.search,
						// }
					})
				.then((res) => {
					this.student_points = res.data;
				})
				.catch((err) => {
				})
				.finally(() => {
					this.loading = false;
				});
		},
		getNextPage(k) {
			this.currentLink = k;
			this.getAllLernersPoint(this.filters, k);
		},
		searchApplicant() {
			this.getAllLernersPoint(this.filter);
		},

		getTopLearners() {
			this.loading = true;
			axios
				.get("/digital_class/student_lesson_note/get_top_learners",
					{
						params: {
							session_term_id: this.filter.selectedSesTerm.id,
							week_id: this.filter.weekId,
							term_id: this.filter.selectedSesTerm.term_id,
							period_type: this.filter.selectedMonth,
						}
					})
				.then((res) => {
					this.getTopstudent = res.data;
				})
				.catch((err) => {
				})
				.finally(() => {
					this.loading = false;
				});
		},
	},

	computed: {
		filteredLinks() {
			// Modify links to remove any unwanted symbols
			return this.student_points.links
				? {
					...this.student_points.links,
					prev: this.student_points.links.prev
						? { ...this.student_points.links.prev, label: 'Previous' }
						: null,
					next: this.student_points.links.next
						? { ...this.student_points.links.next, label: 'Next' }
						: null,
				}
				: {};
		}
	},

	created() {

	},
	watch: {
		'filter.selectedSesTerm': function () {
			this.getMonthsBySessionTerm();
			this.getAllLernersPoint(this.filters)
			this.getTopLearners()
		},
		'filter.weekId': function () {
			this.getAllLernersPoint();
			this.getTopLearners()
		},
		'filter.selectedMonth': function () {
			this.getAllLernersPoint(this.filters);
			this.getTopLearners()
		},
	},

	mounted() {
		this.filter.selectedSesTerm = this.$page.props.active_session.id;
		this.filter.term_id = this.$page.props.active_session.term_id;
		this.filter.weekId = this.$page.props.active_week.week_id;
		this.getAllTerm();
		this.loadWeeks();


	},
}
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

.view h6,
.general h6 {
	font-size: 15px;
}

.tab {
	padding: 2px;
	cursor: pointer;
}
.time-on{
	display: flex;
  	justify-content: space-between; /* Ensures the right div moves to the extreme right */
  	align-items: center;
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
.large-point{
	color: #060a00;
	font-size: 17px;
}
.min-point{
	font-size: 16px;
	color: #5e5c5d;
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
.award-badge h1{
	color: white;
	font-size: 40px;
	padding: 5px;
	font-weight: 900;
}
.second-award{
	background-color: #92979d;
	border-radius: 50%;
	width: 70px;
    height: 70px;
	display: flex;
    align-items: center;
    justify-content: center;
	margin-top: -35px;
}
.first-award{
	background-color: #bb7d32;
	border-radius: 50%;
	width: 70px;
    height: 70px;
	display: flex;
    align-items: center;
    justify-content: center;
	margin-top: -35px;
}

.third-award{
	background-color: #6875aa;
	border-radius: 50%;
	width: 70px;
    height: 70px;
	display: flex;
    align-items: center;
    justify-content: center;
	margin-top: -35px;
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
}

.top-learner {
	color: black;
	font-size: 25px;
	font-weight: 600;
	margin-left: -30px;
}

th {
	font-weight: bolder;
	font-size: 16px;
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
	width: 40%;
}
.record span {
		font-size: 18px;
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
	font-size: 18px;
	font-weight: 500;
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

.monthly-top {
	background: url(/images/Award_bg-removebg-preview.png) no-repeat;
	background-size: cover;
	background-position: top;
	height: auto;
}

.monthly-top h1 {
	color: #7bb113;
	text-align: center;
	font-weight: 900;
	/* font-family: poppins; */
	font-size: 55px;
}
.top-l-name , .record{
	margin-left: 20px;
}
.top-l-name h4 {
	font-size: 30px;
}
.top-l-name h6 {
		font-size: 18px;
	}
.top-name-holder {
	text-align: center;
}

.sch-crd {
	font-size: 10px;
	font-weight: 900;
}

.name-crd {
	font-size: 16px;
	font-weight: 900;
}

.special-cards {
	/* height: 200px; */
}

.has-search .form-control-feedback {
	position: absolute;
	z-index: 2;
	display: block;
	width: 2.5rem;
	height: 2.5rem;
	line-height: 2.5rem;
	text-align: center;
	pointer-events: none;
	color: #aaa;
}

.has-search .form-control {
	padding-left: 2.5rem;
}


@media only screen and (min-width: 360px) and (max-width: 800px) {
	.special-cards {
		height: auto !important;
	}

	.monthly-top {
		background: url(/images/Award_bg-removebg-preview.png) no-repeat;
		background-size: contain;
		position: fixed-top;
		height: auto;
	}

	.monthly-top h1 {
		color: #7bb113;
		text-align: center;
		font-weight: 900;
		font-family: poppins;
		font-size: 18px;
	}

	.top-l-name {
		margin-left: 100px;
	}
	.point-time {
	color: black;
	font-size: 14px;
	font-weight: 500;
	word-wrap: break-word
}
	.top-l-name h4 {
		font-size: 12px;
	}

	.top-l-name h6 {
		font-size: 8px;
	}

	.top-l-name h5 {
		font-size: 10px;
	}

	.time-point {
		margin-left: 50px;
	}

	.record {
		margin-left: 90px;
		width: 40%;
	}

	.record span {
		font-size: 15px;
	}
	.award-badge h1{
	color: white;
	font-size: 30px;
	padding: 5px;
	font-weight: 900;
}
.second-award{
	background-color: #92979d;
	border-radius: 50%;
	width: 50px;
    height: 50px;
	display: flex;
    align-items: center;
    justify-content: center;
	margin-top: -25px;
}
.first-award{
	background-color: #bb7d32;
	border-radius: 50%;
	width: 50px;
    height: 50px;
	display: flex;
    align-items: center;
    justify-content: center;
	margin-top: -25px;
}

.third-award{
	background-color: #6875aa;
	border-radius: 50%;
	width: 50px;
    height: 50px;
	display: flex;
    align-items: center;
    justify-content: center;
	margin-top: -25px;
}


}

@media (min-width: 801px) and (max-width: 1024px) {
	.special-cards {
		height: auto !important;
	}

	.monthly-top {
		background: url(/images/Award_bg-removebg-preview.png) no-repeat;
		background-size: cover;
		/* position: fixed-top; */
		height: 25vh;
	}

	.monthly-top h1 {
		color: #7bb113;
		text-align: center;
		font-weight: 900;
		font-family: poppins;
		font-size: 28px;
	}

	.top-l-name {
		margin-left: 15px;
	}

	.top-l-name h4 {
		font-size: 20px;
	}

	.top-l-name h6 {
		font-size: 15px;
	}

	.top-l-name h5 {
		font-size: 10px;
	}

	.record {
		margin-left: 10px;
		width: 70%;
	}

	.record span {
		font-size: 15px;
	}
	.point-time {
	color: black;
	font-size: 18px;
	font-weight: 500;
	word-wrap: break-word
}

}
</style>
