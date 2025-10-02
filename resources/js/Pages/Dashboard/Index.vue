<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

		<!-- tab -->
		<div v-if="$page.props.auth.user.user_type_id == 1">
			<div class="pt-4">
				<tabs :tabs="tabs" :currentTab="currentTab" :wrapper-class="'body-tabs shadow-tabs'"
					:tab-class="'tab-item'" :tab-active-class="'tab-item-active'" :line-class="'tab-item-line'"
					@onClick="handleClick" />
			</div>
			<Formal v-if="currentTab === 'tab1'" />
			<InFormal v-if="currentTab === 'tab2'" />
			<NonFormal v-if="currentTab === 'tab3'" />
		</div>

		<div class="row" v-if="$page.props.auth.user.user_type_id == 3">
			<div class="col-md-7">
				<div class="d-flex">
					<div class="col-6" v-if="check_staff_transfer.data">
						<div class="card">
							<div class="card-body">
								<a :href="route('staff_transfer.print_posting_letter')
									" v-if="
									$page.props.auth.user.teacher.type ==
									'teaching'
								" target=" _blank" class="btn btn-danger btn-block text-uppercase">Print Posting/Redeployment Letter</a>

								<a :href="route(
									'staff_transfer.print_non_teaching_posting_letter'
								)
									" v-if="
									$page.props.auth.user.teacher.type ==
									'non_teaching'
								" target="_blank" class="btn btn-danger btn-block text-uppercase">Print Posting Letter</a>
							</div>
						</div>
					</div>
					<div class="col-6" v-if="check_staff_transfer.data.appointment_name">
						<div class="card">
							<div class="card-body">
								<a :href="route('staff_transfer.print_appointment_letter')
									" target=" _blank" class="btn btn-danger btn-block text-uppercase">Print Appointment Letter</a>

								<!-- <a :href="route(
								'staff_transfer.print_non_teaching_posting_letter'
							)
								" v-if="
									$page.props.auth.user.teacher.type ==
									'non_teaching'
								" target="_blank" class="btn btn-danger btn-block text-uppercase">
								Print Posting Letter
							</a> -->
							</div>
						</div>
					</div>
				</div>


				<div class="col-md-12 mb-4" v-if="
					$page.props.class_teacher_allocation.length > 0 ||
					$page.props.is_subject_teacher ||
					$page.props.auth.user.teacher.is_school_admin ==
					'yes' ||
					$page.props.is_current_school_head
				">
					<TeachersQuickLinks />
				</div>
				<div class="col-md-12 mb-4">
					<ClassStudentGraph />
				</div>
			</div>
			<div class="col-md-5">
				<div class="col-md-12 mb-4" v-if="$page.props.is_subject_teacher">
					<StudentSubjectRegistration />
				</div>
				<div class="col-md-12 mb-4">
					<ActivityLogWidget />
				</div>
			</div>
		</div>
		<div class="row" v-if="$page.props.auth.user.user_type_id == 6">
			<div class="col-12">
				<AgentAdmission />
			</div>
		</div>
		<div class="row" v-if="$page.props.auth.user.user_type_id == 7">
			<div class="col-12">
				<OgunTeachDashboard />
			</div>
		</div>
		<div class="row" v-if="
			5 == $page.props.auth.user.user_type_id &&
			$page.props.auth.user.user_type_id == 6
		">
			<div class="col-12">
				<AgentAdmission />
			</div>
		</div>
		<div class="row" v-if="$page.props.auth.user.user_type_id == 9">
			<div class="col-12">
				<TrainCenterDasboard />
			</div>
		</div>
		<!-- create Application modal -->
		<!--<b-modal id="add-school-info" size="md" hide-footer title="Complete School Information">-->
		<!--  <school-info :my_modal="this.$bvModal" :data="current" />-->
		<!--</b-modal>-->
	</div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import Sparkline from "vue-sparklines";
import LgaStudentGraph from "./Partials/LgaStudentGraph";
import Formal from "./Formal.vue";
import InFormal from "./Informal.vue";
import NonFormal from "./NonFormal.vue";
import ClassStudentGraph from "./Partials/ClassStudentGraph";
import SchoolInfo from "./Partials/SchoolInfo";
import TeacherDashboard from "./Partials/TeacherDashboard";
import StudentTeacherDoughnutGraph from "./Partials/StudentTeachersDoughnutGraph.vue";
import StudentTeacherRatioGraph from "./Partials/StudentTeacherRatioGraph";
import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import QuickLinks from "./Partials/QuickLinks";
import TeachersQuickLinks from "./Partials/TeachersQuickLinks.vue";
import StudentSubjectRegistration from "./Partials/StudentSubjectRegistration.vue";
import ActivityLogWidget from "../Core/ActivityLog/widget.vue";
import AgentAdmission from "./Partials/AgentAdmission";
import OgunTeachDashboard from "./Partials/OgunTeachDashboard";
import ClassStudentRatio from "../Analytics/StateWild/ClassStudentRatio";
import TrainCenterDasboard from "../Ogsq/Client/TrainService/Index.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import Tabs from "vue-tabs-with-active-line";

import {
	faAngleDown,
	faArrowLeft,
	faArrowRight,
	faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
	components: {
		PageTitle,
		VueElementLoading,
		SchoolInfo,
		"font-awesome-icon": FontAwesomeIcon,
		VueCircle,
		LgaStudentGraph,
		StudentTeacherDoughnutGraph,
		ClassStudentGraph,
		Sparkline,
		StudentTeacherRatioGraph,
		// SchoolLgaAnalyticsGraph,
		QuickLinks,
		TeacherDashboard,
		TeachersQuickLinks,
		StudentSubjectRegistration,
		ActivityLogWidget,
		AgentAdmission,
		ClassStudentRatio,
		// SearchUser,
		// SearchSchool,
		OgunTeachDashboard,
		TrainCenterDasboard,
		Tabs,
		Formal,
		InFormal,
		NonFormal,
	},
	data: () => ({
		heading: "",
		subheading: "",
		icon: "pe-7s-graph icon-gradient bg-ripe-malin",
		current: {},
		check_staff_transfer: {},
		currentTab: {},
		tabs: [
			{
				title: '<i class="badge badge-pill badge-primary">1</i>  Basic and Secondary.',
				value: "tab1",
				disabled: false,
			},
			{
				title: '<i class="badge badge-pill badge-primary">2</i>  Technical Education.',
				value: "tab2",
				disabled: false,
			},
			{
				title: '<i class="badge badge-pill badge-primary">3</i>  Agency for Mass Education.',
				value: "tab3",
				disabled: false,
			},
		],
		currentTab: "tab1",
	}),
	methods: {
		checkStaffTransfer() {
			axios
				.get(this.route("staff_transfer.check_staff_transfer"))
				.then((res) => {
					this.check_staff_transfer = res.data;
				})
				.catch((err) => { })
				.finally(() => {
					this.loading = false;
				});
		},

		printPostingLetter() {
			axios
				.get(this.route(""))
				.then((res) => { })
				.catch((err) => { })
				.finally(() => {
					this.loading = false;
				});
		},

		// checkIfSchoolRecordIsComplete(){
		//   var isSchoolAdmin = this.$page.props.auth.roles.includes("school_admin");
		//   var check = this.$page.props.auth.school
		//     if(isSchoolAdmin && (!check.longitude || !check.latitude || !check.	wards)){
		//       this.$bvModal.show('add-school-info');
		//     }
		// }
		handleClick(newTab) {
			var tab = newTab.replace("tab", "");
			if (tab == "1") {
				this.currentTab = newTab;
			}
			if (tab == "2") {
				this.currentTab = newTab;
			}
			if (tab == "3") {
				this.currentTab = newTab;
			}
		},
	},
	mounted() {
		this.heading =
			this.$page.props.auth.user.user_type_id != 9
				? "Dashboard"
				: this.$page?.props?.auth?.ogsq_org_info?.org_name;
		this.checkStaffTransfer();
	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style scope>
.analytics-circle {
	width: 78px;
	border-radius: 50%;
	background: gray;
	height: 76px;
}

/* .btn-primary {
    background: blue;
  } */

.fixed_height {
	height: 360px;
}

.card-big {
	background: rgba(0, 0, 255, 0.801);
}

@media screen and (max-width: 700px) {
	.fixed_height {
		height: auto;
	}

	.analytics-circle {
		margin: 0 auto;
	}
}
</style>
