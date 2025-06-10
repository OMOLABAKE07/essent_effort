<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

		<!-- Admin User Dashboard (user_type_id = 1) -->
		<div class="row" v-if="userTypeId == 1">
			<div class="col-12">
				<Analytics />
			</div>

			<div class="col-lg-12 col-xl-6">
				<CenterDistribution />
			</div>
			<div class="col-lg-12 col-xl-6">
				<TopPerformingCenter />
			</div>
			<div class="col-lg-12 col-xl-6">
				<FacilitatorsDistribution />
			</div>
			<div class="col-lg-12 col-xl-6">
				<EnrolmentDistribution />
			</div>

		</div>
	</div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import FacilitatorsDistribution from "./Partial/FacilitatorsDistribution.vue";
import EnrolmentDistribution from "./Partial/EnrolmentDistribution.vue";
import Analytics from "./Partial/Analytics/Analytics.vue";
import CenterDistribution from "./Partial/CenterDistribution.vue";
import TopPerformingCenter from "./Partial/TopPerformingCenter.vue";

export default {
	components: {
		PageTitle,
		FacilitatorsDistribution,
		EnrolmentDistribution,
		Analytics,
		CenterDistribution,
		TopPerformingCenter
	},
	data: () => ({
		heading: "Dashboard",
		subheading: "Welcome to your dashboard",
		icon: "pe-7s-graph icon-gradient bg-ripe-malin",
		userTypeId: 1, // Dummy user type (1=admin, 3=teacher, 6=agent, 7=ogunteach)
		hasStaffTransfer: true,
		teacherType: "teaching", // or "non_teaching"
		postingLetterUrl: "https://example.com/posting-letter.pdf",
		nonTeachingPostingLetterUrl: "https://example.com/non-teaching-posting-letter.pdf",
		hasTeacherPrivileges: true,
		isSubjectTeacher: true,
		check_staff_transfer: {
			status: "active",
			date: "2025-03-03",
			transferId: "TR123456"
		},

	}),
	methods: {
		checkStaffTransfer() {
			// Simulated API call with dummy data
			return new Promise((resolve) => {
				setTimeout(() => {
					resolve({
						data: {
							status: "active",
							date: "2025-03-03",
							transferId: "TR123456"
						}
					});
				}, 1000);
			}).then((res) => {
				this.check_staff_transfer = res.data;
			});
		},

	},
	mounted() {
		this.checkStaffTransfer();
	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
.analytics-circle {
	width: 78px;
	border-radius: 50%;
	background: #808080;
	height: 76px;
}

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
