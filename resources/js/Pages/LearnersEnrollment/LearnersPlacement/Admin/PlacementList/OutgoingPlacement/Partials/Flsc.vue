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
								<button class="btn btn-warning" @click="printBulk()">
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
										<span class="input-group-text">Admissions</span>
									</div>
									<select class="form-control custom-select" v-model="filters.admission_id">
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
									<select class="form-control custom-select" v-model="filters.lga">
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
									<select class="form-control custom-select" v-model="filters.school_category">
										<option value="">-- choose type --</option>
										<option value="public">Public</option>
										<option value="aprivate">A.Private</option>
										<option value="uprivate">U.Private</option>
									</select>
								</div>
							</div>
							<div class="col-md-3 mb-2">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">School</span>
									</div>
									<select class="form-control custom-select" v-model="filters.school_id">
										<option value="">-- select school --</option>
										<option v-for="school in uniqueSchools" :value="school.school_id"
											:key="school.school_id">
											{{ school.school_name }} ({{ school.school_code }})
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
											<th>Student Details</th>
											<th>School Details</th>
											<th>Payment Status</th>
											<th>Platform Fee</th>
											<th>Registered</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<tr v-for="(student, index) in students_data.data" :key="student.id">
											<td>{{ index + 1 }}</td>
											<td>
												<div>{{ student.fname }} {{ student.mname || '' }} {{ student.lname }}
												</div>
												<div>ID: {{ student.userid }}</div>
											</td>
											<td>
												<div>{{ student.school_name || 'Not Assigned' }}</div>
												<div>Code: {{ student.school_code || 'N/A' }}</div>
											</td>
											<td>{{ student.is_paid ? 'Paid' : 'Unpaid' }}</td>
											<td>{{ student.platform_fee_paid ? 'Paid' : 'Unpaid' }}</td>
											<td>{{ student.is_registered ? 'Yes' : 'No' }}</td>
											<td>
												<button class="btn btn-sm btn-primary" @click="printStudent(student)">
													<i class="fa fa-print"></i> Print
												</button>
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
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh, faSearch } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import axios from "axios";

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
		};
	},
	computed: {
		uniqueSchools() {
			const schoolsMap = new Map();
			this.students_data.data.forEach(student => {
				if (student.school_id && student.school_name && student.school_code) {
					schoolsMap.set(student.school_id, {
						school_id: student.school_id,
						school_name: student.school_name,
						school_code: student.school_code
					});
				}
			});
			return Array.from(schoolsMap.values());
		}
	},
	methods: {
		print() {
			window.print();
		},
		printBulk() {
			this.filters.fetch_type = 'non-paginated';
			this.getRecords(this.filters).then(() => {
				window.print();
				this.filters.fetch_type = 'paginated';
			});
		},
		printStudent(student) {
			const printWindow = window.open('', '_blank');
			printWindow.document.write(`
                <html>
                    <head><title>Print Certificate - ${student.fname} ${student.lname}</title></head>
                    <body>
                        <h1>Final School Leaving Certificate</h1>
                        <p>Student ID: ${student.userid}</p>
                        <p>Name: ${student.fname} ${student.mname || ''} ${student.lname}</p>
                        <p>School: ${student.school_name || 'Not Assigned'}</p>
                        <p>School Code: ${student.school_code || 'N/A'}</p>
                        <p>Admission: ${this.admission ? this.admission.admission_name : 'N/A'}</p>
                        <p>Registration Status: ${student.is_registered ? 'Registered' : 'Not Registered'}</p>
                        <p>Payment Status: ${student.is_paid ? 'Paid' : 'Unpaid'}</p>
                    </body>
                </html>
            `);
			printWindow.document.close();
			printWindow.print();
			if (!student.print_status) {
				student.print_status = 'printed';
			}
		},
		downloadCSV() {
			const csvContent = [
				"Student ID,Full Name,School,School Code,Admission,Registration Status,Payment Status,Print Status",
				...this.students_data.data.map(student =>
					`${student.userid},${student.fname} ${student.mname || ''} ${student.lname},${student.school_name || 'Not Assigned'},${student.school_code || 'N/A'},${this.admission ? this.admission.admission_name : 'N/A'},${student.is_registered ? 'Registered' : 'Unregistered'},${student.is_paid ? 'Paid' : 'Unpaid'},${student.print_status || 'Not Printed'}`
				),
			].join("\n");
			const blob = new Blob([csvContent], { type: "text/csv" });
			const url = window.URL.createObjectURL(blob);
			const link = document.createElement("a");
			link.href = url;
			link.setAttribute("download", "FLSC_Students.csv");
			document.body.appendChild(link);
			link.click();
			document.body.removeChild(link);
		},
		fetchMoestLgas() {
			axios.get(this.route("api.get_moest_lga"))
				.then((res) => {
					this.lgas = res.data || [];
				})
				.catch((err) => {
					console.error("Error fetching LGAs:", err);
				});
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
			let uri = url || this.route("learners_enrollment.learner_placement.admin.process.get_registered_learners_for_flsc");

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
	},
	mounted() {
		this.getAllNormalPlacementAdmission();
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
