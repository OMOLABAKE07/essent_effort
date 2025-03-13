<template>
	<div>
		<div class="row">
			<VueElementLoading :active="loading || analyticsLoading" spinner="line-scale" color="var(--primary)" />
			<div class="col-12">
				<div class="card mb-3">
					<div class="card-header-tab card-header">
						<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
							<i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
							Final School Leaving Certificate
							<span class="position-absolute" style="right: 1%"
								v-if="$page.props.auth.user.user_type_id == 1">
								<button class="btn btn-warning" @click="print()">
									<i class="fa fa-print"></i> Print Bulk
								</button>
								<button class="btn btn-info ml-2" @click="downloadCSV()">Download CSV</button>
								<button class="btn btn-primary" @click="print()">
									<i class="fa fa-print"></i> Print
								</button>
							</span>
						</div>
					</div>
					<div class="card-body">
						<div class="row mb-3 px-4 my-4">
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Sessions</span>
									</div>
									<select class="form-control custom-select" v-model="filters.session_id"
										@change="getRecords(filters)">
										<option value="">--Choose Session--</option>
										<option v-for="se in sessions" :value="se.id" :key="se.id">
											{{ se.session_name }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">LGA</span>
									</div>
									<select class="form-control custom-select" v-model="filters.lga"
										@change="getRecords(filters)">
										<option value="">-- choose one --</option>
										<option v-for="(lg, index) in lgas" :key="index" :value="lg.id">
											{{ lg.lganame }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">School Cat.</span>
									</div>
									<select class="form-control custom-select" v-model="filters.school_category"
										@change="getRecords(filters)">
										<option value="">-- choose type --</option>
										<option value="public">Public</option>
										<option value="aprivate">A.Private</option>
										<option value="uprivate">U.Private</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Search</span>
									</div>
									<input type="text" v-model="filters.search" class="form-control"
										placeholder="Search by school name" @keyup="getRecords(filters)" />
								</div>
							</div>
						</div>

						<div class="col-md-12">
							<!-- <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale"
								color="var(--primary)" />-->
							<div class="table-responsive-sm" v-if="students_data.data && students_data.data.length > 0">
								<table class="table table-bordered table-striped table-hover m-2" id="printMe">
									<thead>
										<tr>
											<th width="5%">#</th>
											<th width="50%">Student Details</th>
											<th width="20%" class="text-center">School</th>
											<th width="15%" class="text-center">Registered</th>
											<th width="10%" class="text-center">Print Status</th>
											<th width="10%" class="text-center">Action</th>
										</tr>
									</thead>
									<tbody>
										<tr v-for="(student, ind) in students_data.data" :key="ind">
											<td>{{ ind + 1 }}</td>
											<td>
												<div class="widget-content p-0">
													<div class="widget-content-wrapper">
														<div class="widget-content-left mr-3">
															<img width="42" height="50" :src="student.photo" alt=""
																class="rounded" />
														</div>
														<div class="widget-content-left">
															<div class="widget-heading">{{ student.full_name }}</div>
															<div class="widget-subheading">ID: {{ student.student_id }}
															</div>
														</div>
													</div>
												</div>
											</td>
											<td class="text-center">{{ student.school_name }} ({{ student.lga.lganame
												}})</td>
											<td class="text-center">
												<span v-if="student.registration_status === 'registered'"
													class="badge badge-primary">Registered</span>
											</td>
											<td class="text-center">
												<span v-if="student.print_status === 'printed'"
													class="badge badge-success">Printed</span>
												<span v-else class="badge badge-info">Print</span>
											</td>
											<td v-if="$page.props.auth.user.user_type_id == 1">
												<div class="btn-actions-pane-right actions-icon-btn">
													<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
														right>
														<span slot="button-content">
															<font-awesome-icon icon="th" />
														</span>
														<div>
															<button type="button" tabindex="0" class="dropdown-item"
																@click="setCurrent(student); $bvModal.show('student-details');">
																<i class="dropdown-icon lnr-inbox"></i>
																<span>{{ student.print_status === 'printed' ? 'Re-print'
																	: 'Print' }}</span>
															</button>
														</div>
													</b-dropdown>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="alert alert-danger" v-else>
								No student records found. Use the filter to query the needed data.
							</div>
						</div>
					</div>
					<div class="card-footer">
						<pagination :links="students_data.links" v-on:fetchDataFrom="getNextPage($event)" />
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import axios from "axios";

library.add(faTh);

export default {
	components: {
		VueElementLoading,
		Pagination,
		"font-awesome-icon": FontAwesomeIcon,
	},
	data: function () {
		return {
			analytics: {},
			lgas: [],
			filters: {
				session_id: "",
				lga: "",
				school_category: "",
				search: "",
			},
			sessions: [],
			availableSchools: [
				"Greenwood High School",
				"Bright Future Academy",
				"Unity Secondary School",
			],
			students_data: { data: [], links: [] }, // Initially empty to avoid premature rendering
			// loading: false,
			current_data: {},
			analyticsLoading: false,
			loading_text: "",
		};
	},
	methods: {
		print() {
			window.print();
		},
		downloadCSV() {
			const csvContent = [
				"Student ID,Full Name,School,LGA,Registration Status,Print Status",
				...this.students_data.data.map(student =>
					`${student.student_id},${student.full_name},${student.school_name},${student.lga.lganame},${student.registration_status},${student.print_status}`
				),
			].join("\n");
			const blob = new Blob([csvContent], { type: "text/csv" });
			const url = window.URL.createObjectURL(blob);
			const link = document.createElement("a");
			link.href = url;
			link.setAttribute("download", "Student_Placement_Information.csv");
			document.body.appendChild(link);
			link.click();
			document.body.removeChild(link);
		},
		fetchMoestLgas() {
			axios.get(this.route("api.get_moest_lga")).then((res) => {
				this.lgas = res.data;
			}).catch((err) => {
				console.log("Error fetching LGAs:", err);
			});
		},
		getNextPage(k) {
			this.getAllStudents(this.filters, k);
		},
		getAllStudents(filters = null, url = false) {
			this.loading = true;
			this.loading_text = "Fetching Students please wait...";
			let uri = url || this.route("learners_enrollment.learner_placement.admin.placement_list.students");
			axios
				.post(uri, { filters: filters })
				.then((res) => {
					this.students_data = res.data.data || { data: [], links: [] };
				})
				.catch((err) => {
					console.log("Error fetching students:", err);
				})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},
		getAnalytics(filters = null, url = false) {
			this.analyticsLoading = true;
			let uri = url || this.route("learners_enrollment.learner_placement.admin.placement_list.analytics");
			axios
				.post(uri, { filters: filters })
				.then((res) => {
					this.analytics = res.data.data || {};
				})
				.catch((err) => {
					console.log("Error fetching analytics:", err);
				})
				.finally(() => {
					this.analyticsLoading = false;
				});
		},
		getRecords(filters) {
			this.getAllStudents(filters);
			this.getAnalytics(filters);
		},
		getSessions() {
			const url = this.route("core.structure.calendar.session.index");
			axios
				.get(url)
				.then((res) => {
					this.sessions = res.data.data || [];
					const activeSes = this.sessions.filter((ele) => ele.status === "active");
					this.filters.session_id = activeSes[0]?.id || "";
					this.getRecords(this.filters);
				})
				.catch((err) => {
					console.log("Error fetching sessions:", err);
				});
		},
		setCurrent(d) {
			this.current_data = d;
		},
	},
	mounted() {
		this.getSessions();
		this.fetchMoestLgas();
	},
};
</script>

<style scoped>
.mySpin {
	display: none;
}

.hover-style:hover {
	color: black !important;
	background-color: rgba(0, 128, 0, 0.765) !important;
}

.pointer {
	cursor: pointer !important;
}

.underline:hover {
	text-decoration: underline !important;
}

.card {
	width: 100%;
}
</style>
