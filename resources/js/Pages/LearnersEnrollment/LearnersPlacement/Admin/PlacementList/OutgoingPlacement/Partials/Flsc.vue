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
							<!-- v-if="has_permission('fslc.print_certificate') && students_data.data && students_data.data.length > 0" -->
							<span class="position-absolute" style="right: 1%">
								<a :href="`/learners_enrollment/learner_placement/admin/process/print-flsc-certificate/${filters.admission_id}/${filters.school_id}`"
									target="_blank" class="btn btn-warning" @click="printBulk()">
									<i class="fa fa-print"></i> Print Certificate
								</a>
								<!-- <button class="btn btn-info ml-2" style="right: 1%" @click="generateDate()">
									<i class="fa fa-calendar"></i> Set Certificate Date
								</button> -->
								<button class="btn btn-info ml-2" style="right: 1%" @click="showDateModal()">
									<i class="fa fa-calendar"></i> Set Certificate Date
								</button>
							</span>
						</div>
					</div>
					<div class="card-body">
						<div class="row mb-3 px-4 my-4">
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Admissions</span>
									</div>
									<select class="form-control custom-select" v-model="filters.admission_id"
										@change="fetchCertificateDate">
										<option value="">--select Admission--</option>
										<option v-for="adm in admissions" :value="adm.id" :key="adm.id">
											{{ adm.session && adm.session.session_name + " " + adm.apptype.apptype_name
												+ " " + adm.admission_name }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">LGA</span>
									</div>
									<select class="form-control custom-select" v-model="filters.lga"
										@change="getSchools">
										<option value="">-- choose one --</option>
										<option v-for="(lg, index) in lgas" :key="index" :value="lg.id">
											{{ lg.lganame }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">School Cat.</span>
									</div>
									<select class="form-control custom-select" v-model="filters.school_category"
										@change="getSchools">
										<option value="">-- choose type --</option>
										<option value="public">Public</option>
										<option value="aprivate">Approved Private</option>
										<option value="uprivate">U.Private</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">School Type</span>
									</div>
									<select class="form-control custom-select" v-model="filters.school_type" @change="
										getSchools
									">
										<option value="">-- choose type --</option>
										<option v-for="(typ, index) in school_type" :key="index" :value="typ.id">
											{{ typ.type }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text" v-if="getSchoolLoading == true"><i
												class="fa fa-spinner fa-pulse fa-1x"></i></span>
										<span class="input-group-text" v-else>School</span>
									</div>
									<select class="form-control custom-select" v-model="filters.school_id">
										<option value="">-- select school --</option>
										<option v-for="school in schools" :value="school.id" :key="school.id">
											{{ school.school_name }} - ({{ school.school_code }})
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Search</span>
									</div>
									<input type="text" v-model="filters.search" class="form-control"
										placeholder="Search by name or ID" />
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<button class="btn btn-alternate" @click="getRecords(filters)">Fetch</button>
							</div>
						</div>

						<div class="col-md-12">
							<div class="alert alert-warning" v-if="errorMessage">{{ errorMessage }}</div>
							<div class="table-responsive-sm" v-if="students_data.data && students_data.data.length > 0">
								<table class="table table-bordered table-striped table-hover m-2" id="printMe">
									<thead>
										<tr>
											<th>#</th>
											<th>Learner Details</th>
											<th>Registered</th>
											<th>Printed</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<tr v-for="(student, index) in students_data.data" :key="student.id">
											<td>{{ index + 1 }}</td>
											<td>
												<div class="widget-content p-0">
													<div class="widget-content-wrapper">
														<div class="widget-content-left mr-3">
															<img width="42" height="50" :src="student.user.image" alt=""
																class="rounded" />
														</div>
														<div class="widget-content-left">
															<div class="widget-heading">
																{{
																	student.user.lname +
																	" " +
																	student.user.fname +
																	" " +
																	student.user.mname
																}}
															</div>
															<div class="widget-subheading">
																{{ student.user.sex }}<br />
																{{ student.user.dob }}
															</div>
														</div>
														<div class="widget-content-right">
															<div class="badge badge-danger">
																{{ student.user.userid }}
															</div>
														</div>
													</div>
												</div>
											</td>
											<td>
												<span
													:class="`badge badge-pill ${student.is_registered && student.is_registered == 'yes' ? 'badge-success' : 'badge-danger'}`">
													{{ student.is_registered && student.is_registered == 'yes' ? 'Yes' :
														'No' }}
												</span>
											</td>
											<td>
												<span
													:class="`badge badge-pill ${student.is_printed && student.is_printed == 'yes' ? 'badge-alternate' : 'badge-danger'}`">
													{{ student.is_printed && student.is_printed == 'yes' ? 'Yes' :
														'No' }}
												</span>
											</td>
											<td>
												<!-- v-if="has_permission('fslc.print_certificate')" -->
												<div class="btn-actions-pane-right text-capitalize actions-icon-btn">
													<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
														right>
														<span slot="button-content">
															<font-awesome-icon icon="th" />
														</span>
														<div>
															<a :href="`/learners_enrollment/learner_placement/admin/process/print-flsc-certificate/${filters.admission_id}/${filters.school_id}/${student.user.id}`"
																type="button" v-if="student.is_printed" tabindex="0"
																class="dropdown-item" target="_blank">
																<i class="fa fa-print mr-3"></i>
																<span>{{ student.is_printed == 'yes' ? 'Re-print' :
																	'Print' }}</span>
															</a>
															<button type="button" v-else tabindex="0"
																class="dropdown-item">
																<i class="fa fa-print mr-3"></i>
															</button>

														</div>
													</b-dropdown>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="alert alert-danger" v-else-if="!errorMessage">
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
		<!-- Date Input Modal -->
		<b-modal id="set-certificate-date" size="md" hide-footer title="Set Certificate Date">
			<div class="form-group">
				<label for="certificateDate">Certificate Date</label>
				<input type="date" id="certificateDate" v-model="certificateDate" class="form-control" required />
			</div>
			<div class="d-flex justify-content-end">
				<button type="button" class="btn btn-danger btn-sm mr-2" @click="closeMe">Cancel</button>
				<button type="submit" class="btn btn-primary btn-sm" @click="saveCertificateDate">Confirm</button>
			</div>
		</b-modal>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh, faSearch } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import axios from "axios";
import toastr from 'toastr'

library.add(faTh, faSearch);

export default {
	components: {
		VueElementLoading,
		Pagination,
		"font-awesome-icon": FontAwesomeIcon,
	},
	data() {
		return {
			loading: false,
			getSchoolLoading: false,
			loading_text: "",
			analyticsLoading: false,
			filters: {
				admission_id: "",
				lga: "",
				school_category: "",
				school_id: "",
				search: "",
				fetch_type: "paginated"
			},
			admissions: [],
			lgas: [],
			students_data: { data: [], links: [] },
			admission: null,
			current_data: {},
			errorMessage: null,
			schools: {},
			school_type: {},
			generatedDate: null,
			certificateDate: "",
		};
	},
	methods: {
		fetchMoestLgas() {
			axios.get(this.route("api.get_moest_lga"))
				.then((res) => {
					this.lgas = res.data || [];
				})
				.catch((err) => {
					console.error("Error fetching LGAs:", err);
				});
		},
		getSchoolType() {
			var url = this.route('core.structure.school.type')
			axios
				.get(url)
				.then((res) => {
					this.school_type = res.data.data
				})
				.catch((err) => { })
		},
		getSchools() {
			this.filters.school_id = ''
			this.getSchoolLoading = true;
			var url = this.route('core.structure.school.get')
			axios
				.post(url, { filters: this.filters })
				.then((res) => {
					this.schools = res.data.data
				})
				.catch((err) => { })
				.finally(() => { this.getSchoolLoading = false })
		},
		getAllNormalPlacementAdmission() {
			this.loading = true;
			this.loading_text = "Fetching Admissions please wait..";
			axios
				.get(route("learners_enrollment.learner_placement.admin.setup.get_all_paginated_admission", { fetch_type: "non-paginated" }))
				.then((res) => {
					this.admissions = res.data.data || [];
					const activeAdm = this.admissions.find((ele) => ele.status === "active");
					if (activeAdm) {
						this.filters.admission_id = activeAdm.id;
					}
				})
				.catch((err) => {
					console.error("Error fetching admissions:", err);
				})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},
		getNextPage(url) {
			this.getAllStudents(this.filters, url);
		},
		getAllStudents(filters = null, url = false) {
			this.loading = true;
			this.loading_text = "Fetching Registered Students please wait...";
			let uri = url || this.route("learners_enrollment.learner_placement.admin.process.get_eligible_learners_flsc");

			return axios.post(uri, { filters })
				.then((res) => {
					if (res.data.status) {
						this.errorMessage = null;
						this.students_data = res.data.data;
						this.admission = res.data.admission;
					} else {
						this.students_data = { data: [], links: [] };
						this.admission = null;
						this.errorMessage = res.data.message || "No data available";
					}
				})
				.catch((err) => {
					console.error("Error fetching students:", err);
					this.students_data = { data: [], links: [] };
					this.admission = null;
					this.errorMessage = "An error occurred while fetching data";
				})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},
		getRecords(filters) {
			this.getAllStudents(filters);
		},
		setCurrent(student) {
			this.current_data = student;
		},

		fetchCertificateDate() {
			if (!this.filters.admission_id) {
				this.generatedDate = null;
				this.certificateDate = "";
				return;
			}

			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
			if (!csrfToken) {
				toastr.error("CSRF token not found");
				return;
			}

			axios
				.get(`/get-certificate-date/${this.filters.admission_id}`, {
					headers: {
						"X-CSRF-TOKEN": csrfToken,
					},
				})
				.then((response) => {
					console.log("Fetch certificate date response:", response.data);
					if (response.data && response.data.certificate_date) {
						// Use YYYY-MM-DD format for <input type="date">
						this.generatedDate = response.data.certificate_date;
						this.certificateDate = response.data.certificate_date; // e.g., "2025-05-22"
					} else {
						this.generatedDate = null;
						this.certificateDate = "";
					}
				})
				.catch((error) => {
					console.error("Error fetching certificate date:", error.response?.data || error.message);
					toastr.error(
						"Failed to fetch certificate date: " +
						(error.response?.data?.message || error.message)
					);
					this.generatedDate = null;
					this.certificateDate = "";
				});
		},
		showDateModal() {
			if (!this.filters.admission_id) {
				toastr.error("Please select an admission first");
				return;
			}
			this.fetchCertificateDate();
			this.$bvModal.show("set-certificate-date");
		},
		closeMe() {
			this.$bvModal.hide("set-certificate-date");
		},
		saveCertificateDate() {
			this.loading = true;
			if (!this.certificateDate) {
				toastr.error("Please select a certificate date");
				this.loading = false;
				return;
			}

			// Validate YYYY-MM-DD format from <input type="date">
			const dateParts = this.certificateDate.split("-");
			if (dateParts.length !== 3) {
				toastr.error("Please select a valid date");
				this.loading = false;
				return;
			}

			const [year, month, day] = dateParts;
			const date = new Date(`${year}-${month}-${day}`);
			if (isNaN(date.getTime())) {
				toastr.error("Invalid date");
				this.loading = false;
				return;
			}

			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
			if (!csrfToken) {
				toastr.error("CSRF token not found");
				this.loading = false;
				return;
			}

			// Use YYYY-MM-DD format for storage
			const certificateDateISO = this.certificateDate;

			axios
				.post(
					"/generate-certificate-date",
					{
						admission_id: this.filters.admission_id,
						certificate_date: certificateDateISO,
						_token: csrfToken,
					}
				)
				.then((response) => {
					console.log("Save certificate date response:", response.data);
					if (response.data.success) {
						this.generatedDate = response.data.certificate_date;
						this.certificateDate = response.data.certificate_date; // Keep YYYY-MM-DD
						toastr.success("Certificate date saved successfully!");
						this.$bvModal.hide("set-certificate-date");
					} else {
						toastr.error(
							response.data.message || "Failed to save certificate date"
						);
					}
				})
				.catch((error) => {
					console.error("Error saving certificate date:", error.response?.data || error.message);
					toastr.error(
						"Failed to save certificate date: " +
						(error.response?.data?.message || error.message)
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},
		// generateDate() {
		// 	console.log('admission_id:', this.filters.admission_id);

		// 	if (!this.filters.admission_id) {
		// 		console.error('admission_id is not set');
		// 		toastr.error('Please select an admission first');
		// 		return;
		// 	}

		// 	const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
		// 	if (!csrfToken) {
		// 		console.error('CSRF token not found');
		// 		toastr.error('CSRF token not found');
		// 		return;
		// 	}

		// 	axios.post('/generate-certificate-date', {
		// 		admission_id: this.filters.admission_id,
		// 		_token: csrfToken
		// 	})
		// 		.then(response => {
		// 			console.log('Response:', response.data);
		// 			if (response.data.success) {
		// 				this.generatedDate = response.data.certificate_date;
		// 				this.$emit('date-generated', this.generatedDate);
		// 				toastr.success('Date generated successfully!');
		// 			}
		// 		})
		// 		.catch(error => {
		// 			console.error('Error:', error.response?.data || error.message);
		// 			toastr.error('Failed to generate date: ' +
		// 				(error.response?.data?.message || error.message));
		// 		});
		// },
	},
	mounted() {
		this.getAllNormalPlacementAdmission();
		this.fetchMoestLgas();
		this.getSchoolType()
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

.btn-sm {
	max-width: 70px;
}
</style>
