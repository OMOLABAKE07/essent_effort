<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				Vocational Center Students Information
			</div>
			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show('add-student')"
					style="background-color: #28a745 !important; border-color: #28a745 !important;">
					<i class="pe-7s-plus mr-2"></i>
					Add New Student
				</button>
			</div>
		</div>
		<div class="card-body">
			<div class="row mb-3">
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Local Government</span>
						</div>
						<select class="form-control" v-model="filters.localGovernment" @change="filterStudents">
							<option value="">Select Local Government</option>
							<option v-for="lg in localGovernments" :key="lg.id" :value="lg.name">
								{{ lg.name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Centre</span>
						</div>
						<select class="form-control" v-model="filters.centre" @change="filterStudents">
							<option value="">Select Centre</option>
							<option v-for="centre in centres" :key="centre.id" :value="centre.name">
								{{ centre.name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Search by Name</span>
						</div>
						<input type="text" class="form-control" v-model="filters.name" placeholder="Search student name"
							@input="filterStudents">
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-3">
					<div class="table-responsive-sm">
						<table class="align-middle table table-bordered table-striped table-hover m-2">
							<thead>
								<tr>
									<th width="5%">S/N</th>
									<th width="25%">Student's Info</th>
									<th width="10%">Gender</th>
									<th width="20%">Centre</th>
									<th width="10%">Status</th>
									<th width="10%">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="(student, index) in filteredStudents" :key="student.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>
										<div class="d-flex align-items-center student-info-container">
											<img :src="student.head.image" alt="Student Image" class="mr-2"
												style="width: 40px; height: 40px; border-radius: 50%;">
											<div class="student-details">
												<div class="student-name">{{ student.head.firstName }} {{
													student.head.lastName }}</div>
												<div class="student-id-badge badge badge-danger">{{
													student.head.idNumber }}</div>
											</div>
										</div>
									</td>
									<td>{{ student.gender }}</td>
									<td>
										<div class="d-flex align-items-center">
											<img :src="student.centre.image" alt="Centre Image" class="mr-2"
												style="width: 40px; height: 40px;">
											<span>{{ student.centre.name }}</span>
											<div class="badge badge-success ml-2">{{ student.centre.code }}</div>
										</div>
									</td>
									<td>
										<span :class="{
											'badge badge-success': student.status.toLowerCase() === 'active',
											'badge badge-danger': student.status.toLowerCase() === 'inactive'
										}">
											{{ student.status }}
										</span>
									</td>
									<td>
										<div class="btn-actions-pane-right actions-icon-btn">
											<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right
												ref="actionDropdown">
												<span slot="button-content">
													<font-awesome-icon icon="th" />
												</span>
												<div>
													<button type="button" class="dropdown-item"
														@click="viewStudent(student)">
														<i class="dropdown-icon lnr-eye"></i>
														<span>View Profile</span>
													</button>
													<button type="button" class="dropdown-item"
														@click="editStudent(student)">
														<i class="dropdown-icon lnr-inbox"></i>
														<span>Edit Student</span>
													</button>
													<div class="dropdown-item">
														<div class="d-flex align-items-center">
															<span class="mr-2">
																{{ student.status.toLowerCase() === 'active' ?
																	'Deactivate Profile' : 'Activate Profile' }}
															</span>
															<ToggleButton
																:value="student.status.toLowerCase() === 'active'"
																:sync="true"
																:labels="{ checked: 'On', unchecked: 'Off' }"
																:color="{ checked: '#28a745', unchecked: '#dc3545' }"
																@change="toggleDeactivateStudent(student)" />
														</div>
													</div>
												</div>
											</b-dropdown>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<b-modal id="add-student" hide-footer title="Add New Student">
			<AddStudent :my_modal="$bvModal" @student_created="handleStudentCreated" />
		</b-modal>

		<b-modal id="edit-student" hide-footer title="Edit Student">
			<EditStudent v-if="currentStudent" :my_modal="$bvModal" :studentData="currentStudent"
				@edit-student="handleStudentUpdate" />
		</b-modal>

		<b-modal id="view-student" hide-footer title="View Student Profile">
			<ViewStudentProfile v-if="currentStudent" :my_modal="$bvModal" :studentData="currentStudent" />
		</b-modal>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import AddStudent from './Partials/AddStudent.vue';
import EditStudent from './Partials/Edit.vue';
import ViewStudentProfile from './Partials/ViewProfile.vue';
import { ToggleButton } from "vue-js-toggle-button";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTh);

export default {
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
		AddStudent,
		EditStudent,
		ViewStudentProfile,
		ToggleButton
	},
	data() {
		return {
			filters: {
				localGovernment: '',
				centre: '',
				name: ''
			},
			loading: false,
			localGovernments: [
				{ id: 1, name: "Ijebu-Ode" },
				{ id: 2, name: "Obafemi-Owode" },
				{ id: 3, name: "Abeokuta-South" }
			],
			centres: [
				{ id: 1, name: "Ijebu-Ode Adult Vocational Center", code: "02519" },
				{ id: 2, name: "Obafemi-Owode Vocational Center", code: "03439" },
				{ id: 3, name: "Ilaro Community Vocational Center", code: "B3420" }
			],
			students: [
				{
					id: 1,
					head: {
						firstName: "Badegeshin",
						lastName: "Thoma Iyanuoluwa",
						stateOfOrigin: "Ogun",
						image: "https://via.placeholder.com/40",
						idNumber: "202432889102"
					},
					gender: "Male",
					centre: {
						type: "Public",
						localGovernment: "Ijebu-Ode",
						name: "Ijebu-Ode Adult Vocational Center",
						code: "02519",
						image: "https://via.placeholder.com/40"
					},
					programme: "Carpentry",
					level: "Beginner",
					status: "Active"
				},
				{
					id: 2,
					head: {
						firstName: "Balogun",
						lastName: "Oladele Ishola",
						stateOfOrigin: "Ogun",
						image: "https://via.placeholder.com/40",
						idNumber: "202432889102"
					},
					gender: "Female",
					centre: {
						type: "Private",
						localGovernment: "Obafemi-Owode",
						name: "Obafemi-Owode Vocational Center",
						code: "03439",
						image: "https://via.placeholder.com/40"
					},
					programme: "Tailoring",
					level: "Intermediate",
					status: "Active"
				},
				{
					id: 3,
					head: {
						firstName: "Oluwashogo",
						lastName: "Bolarinde",
						stateOfOrigin: "Ogun",
						image: "https://via.placeholder.com/40",
						idNumber: "202432889102"
					},
					gender: "Female",
					centre: {
						type: "Public",
						localGovernment: "Abeokuta-South",
						name: "Ilaro Community Vocational Center",
						code: "B3420",
						image: "https://via.placeholder.com/40"
					},
					programme: "Welding",
					level: "Advanced",
					status: "Active"
				},
				{
					id: 4,
					head: {
						firstName: "Adedayo",
						lastName: "Samuel Firepemi",
						stateOfOrigin: "Ogun",
						image: "https://via.placeholder.com/40",
						idNumber: "202432889102"
					},
					gender: "Female",
					centre: {
						type: "Private",
						localGovernment: "Obafemi-Owode",
						name: "Obafemi-Owode Vocational Center",
						code: "B1289",
						image: "https://via.placeholder.com/40"
					},
					programme: "Hair Dressing",
					level: "Beginner",
					status: "Active"
				}
			],
			filteredStudents: [],
			currentStudent: null
		}
	},
	methods: {
		filterStudents() {
			let filtered = this.students;

			if (this.filters.localGovernment) {
				filtered = filtered.filter(
					student => student.centre.localGovernment === this.filters.localGovernment
				);
			}

			if (this.filters.centre) {
				filtered = filtered.filter(
					student => student.centre.name === this.filters.centre
				);
			}

			if (this.filters.name) {
				const query = this.filters.name.toLowerCase();
				filtered = filtered.filter(student =>
					`${student.head.firstName} ${student.head.lastName}`.toLowerCase().includes(query)
				);
			}

			this.filteredStudents = filtered;
		},

		viewStudent(student) {
			this.currentStudent = student;
			this.$bvModal.show("view-student");
		},

		editStudent(student) {
			this.currentStudent = student;
			this.$bvModal.show("edit-student");
		},

		toggleDeactivateStudent(student) {
			student.status = student.status === 'Active' ? 'Inactive' : 'Active';
			toastr.success(`Student ${student.status.toLowerCase() === 'active' ? 'activated' : 'deactivated'} successfully`);
			this.filterStudents();
		},

		handleStudentCreated(newStudent) {
			this.students.push(newStudent);
			this.filterStudents();
			toastr.success("Student added successfully");
		},

		handleStudentUpdate(updatedStudent) {
			const index = this.students.findIndex(
				student => student.id === updatedStudent.id
			);
			if (index !== -1) {
				this.$set(this.students, index, {
					...this.students[index],
					head: updatedStudent.head,
					gender: updatedStudent.gender,
					centre: updatedStudent.centre,
					programme: updatedStudent.programme,
					level: updatedStudent.level,
					status: updatedStudent.status
				});
				this.filterStudents();
				toastr.success("Student updated successfully");
			}
		}
	},
	mounted() {
		this.filteredStudents = [...this.students];
	}
};
</script>

<style scoped>
.badge-success {
	background-color: #28a745 !important;
}

.badge-danger {
	background-color: #dc3545 !important;
}

.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}

.table {
	width: 100%;
	margin-bottom: 1rem;
	color: #212529;
}

.table th,
.table td {
	padding: 0.75rem;
	vertical-align: middle;
	border-top: 1px solid #dee2e6;
}

.table thead th {
	vertical-align: bottom;
	border-bottom: 2px solid #dee2e6;
}

.table tbody+tbody {
	border-top: 2px solid #dee2e6;
}

.table-striped tbody tr:nth-of-type(odd) {
	background-color: rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
	background-color: rgba(0, 0, 0, 0.075);
}

.input-group-text {
	background-color: #e9ecef;
	border: 1px solid #ced4da;
}

.form-control {
	border: 1px solid #ced4da;
}

/* Style the toggle button in the dropdown */
.vue-js-toggle-button {
	display: inline-flex;
	align-items: center;
}

.vue-js-toggle-button label {
	font-size: 0.875rem;
	padding: 2px 10px;
	border-radius: 10px;
	color: white;
}

.vue-js-toggle-button .toggle__label--checked {
	background-color: #28a745 !important;
}

.vue-js-toggle-button .toggle__label--unchecked {
	background-color: #dc3545 !important;
}

/* Custom styles for student info alignment */
.student-info-container {
	align-items: flex-start;
}

.student-details {
	display: flex;
	flex-direction: column;
	align-items: flex-start;
}

.student-name {
	text-align: left;
	margin-bottom: 0.25rem;
}

.student-id-badge {
	align-self: flex-start;
}
</style>
