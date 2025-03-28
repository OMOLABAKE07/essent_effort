<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				{{ centerType.name }}  Center Students Information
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
				<div class="col-md-4 mb-2" v-if="$page.props.auth.user.user_type_id == 1">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Local Government</span>
						</div>
						<select class="form-control" v-model="filters.lga" @change="filterStudents">
							<option value="">Select Local Government</option>
							<option v-for="lga in lgas" :key="lga.id" :value="lga.id">
								{{ lga.lganame }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4 mb-2" v-if="$page.props.auth.user.user_type_id == 1">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Centre</span>
						</div>
						<select class="form-control" v-model="filters.centre" @change="filterStudents">
							<option value="">Select Centre</option>
							<option v-for="centre in centers" :key="centre.center_id" :value="centre.center_name">
								{{ centre.center_name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Programme</span>
						</div>
						<select class="form-control" v-model="filters.ame_programme_id" @change="onProgrammeChange">
							<option value="">Select Programme</option>
							<option v-for="prog in programmes" :key="prog.ame_programme_id" :value="prog.ame_programme_id">
								{{prog?.ame_programme_name}}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Level</span>
						</div>
						<select class="form-control" v-model="filters.ame_level" @change="filterStudents">
							<option value=''>Select Level</option>
							<option v-for="lev in levels" :key="lev" :value="lev">
								{{lev}}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4 mb-2">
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
									<th width="10%">Current Level</th>
									<th width="10%">Status</th>
									<th width="10%">Action</th>
								</tr>
							</thead>
							<tbody v-if="filteredStudents.length > 0">
								<tr v-for="(student, index) in filteredStudents" :key="student.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>
										<div class="widget-content p-0">
											<div class="widget-content-wrapper">
												<div class="widget-content-left mr-3">
													<img :src="student?.user?.image" alt="Student Image"
														width="50" height="50" class="rounded">
												</div>

												<div class="widget-content-left">
													<div class="widget-heading">{{ student?.user?.lname }} {{ student?.user?.mname }} {{ student?.user?.fname }}</div>
													<div class=" badge badge-danger mt-1">{{ student?.user?.userid }}</div>
												</div>
											</div>
										</div>
									</td>

									<td>{{ student.user.sex }}</td>
									<td>
										<div class="widget-content p-0">
											<div class="widget-content-wrapper">
												<div class="widget-content-left mr-3">
													<img :src="student?.ame_center?.center_logo" alt="Centre Image"
														width="40" height="40" class="rounded">
												</div>

												<div class="widget-content-left">
													<div class="widget-heading">{{ student?.ame_center?.center_name }}</div>
												</div>
												<div class="widget-content-right">
													<div class="badge badge-danger ml-2">{{ student?.ame_center?.center_type }}</div>
												</div>
											</div>
										</div>
									</td>
									<td>{{ student.latest_class_registration?.current_level }}</td>

									<td>
										<span :class="{
											'badge badge-success': student.is_graduated.toLowerCase() === 'no' && student.status.toLowerCase() === 'active',
											'badge badge-danger': student.is_graduated.toLowerCase() === 'no' && student.status.toLowerCase() === 'inactive',
											'badge badge-dark': student.is_graduated.toLowerCase() === 'yes'
										}">
											{{ student.is_graduated.toLowerCase() === 'yes' ? 'Graduated' : student.status }}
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
														@click="editStudent(student)">
														<i class="dropdown-icon lnr-inbox"></i>
														<span>Edit Student</span>
													</button>
													<div v-if="student.is_graduated.toLowerCase() === 'no'" class="dropdown-item">
														<div class="d-flex align-items-center">
															<span class="mr-2">
															{{ student.status.toLowerCase() === 'active' ? 'Deactivate Student' : 'Activate Student' }}
															</span>
															<ToggleButton
															:value="student.status.toLowerCase() === 'active'"
															:sync="true"
															:labels="{ checked: 'On', unchecked: 'Off' }"
															:color="{ checked: '#28a745', unchecked: '#dc3545' }"
															@change="toggleStudentStatus(student)"
															/>
														</div>
														</div>

													<button  v-if="!student.is_highest_level" type="button" class="dropdown-item" @click="promoteStudent(student)">
														<i class="dropdown-icon lnr-arrow-up"></i>
														<span>Promote To Next Level</span>
													</button>
													<button  v-if="student.is_highest_level && student.is_graduated === 'no'"   type="button" class="dropdown-item" @click="graduateStudent(student)">
														<i class="dropdown-icon lnr-graduation-hat"></i>
														<span>Graduate Student</span>
													</button>


												</div>
											</b-dropdown>
										</div>
									</td>
								</tr>
							</tbody>
							<tbody v-else>
								<tr>
									<td colspan="7">
										<div class="alert alert-info text-center">
											No Record Found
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
			<AddNewStudent :my_modal="$bvModal" :centerTypeId="centerType.center_type_id" @student_created="handleStudentCreated" />
		</b-modal>

		<b-modal id="edit-student" hide-footer title="Edit Student">
			<EditStudent v-if="currentStudent" :my_modal="$bvModal" :studentData="currentStudent" :centerTypeId="centerType.center_type_id"
				@edit-student="handleStudentUpdate" />
		</b-modal>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import AddNewStudent from './Partials/AddStudent.vue';
import EditStudent from './Partials/Edit.vue';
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
		AddNewStudent,
		EditStudent,
		ToggleButton
	},
	props: {
    centerType: {
        type: Object,
        default: () => ({})
    }
},
	data() {
		return {
			filters: {
				lga: '',
				centre: '',
				name: '',
				ame_programme_id: '',
				ame_level: '',
			},
			loading: false,
			lgas: {},
			loading: false,
			lgas: [],
			centers: [],
			students: [],
			filteredStudents: [],
			currentStudent: null,
			programmes: [],
			levels: [],
		}
	},
	methods: {
		getLgas() {
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => { });
		},
		getCentersByType() {
			this.loading = true;
			axios.get(route("ame.center.get_centers_by_centerTypes", { center_type_id: this.centerType.center_type_id }))
				.then((res) => {
					this.centers = res.data.data || [];
				})
				.catch((error) => {
					console.error("Error fetching centers:", error);
					this.centers = [];
				})
				.finally(() => {
					this.loading = false;
				});

		},

		async fetchStudents() {
    this.loading = true;
    try {
        const response = await axios.get(route("ame.profile.get_students_by_centerType", { center_type_id: this.centerType.center_type_id }));
        this.students = response.data;
        this.filteredStudents = [...this.students];
    } catch (error) {
        console.error("Error fetching students:", error);
        this.students = [];
        this.filteredStudents = [];
    } finally {
        this.loading = false;
    }
},


filterStudents() {
    let filtered = [...this.students];

    if (this.filters.lga) {
        filtered = filtered.filter(student =>
            student?.ame_center?.lga_id == this.filters.lga
        );
    }

    if (this.filters.centre) {
        filtered = filtered.filter(student =>
            student?.ame_center?.center_name === this.filters.centre
        );
    }

    if (this.filters.ame_programme_id) {
        filtered = filtered.filter(student =>
            student?.ame_programme_id === this.filters.ame_programme_id
        );
    }

    if (this.filters.ame_level) {
        filtered = filtered.filter(student =>
            student?.latest_class_registration?.current_level === this.filters.ame_level
        );
    }

    if (this.filters.name) {
        const query = this.filters.name.toLowerCase();
        filtered = filtered.filter(student =>
            `${student?.user?.lname} ${student?.user?.mname} ${student?.user?.fname}`
                .toLowerCase()
                .includes(query)
        );
    }

    this.filteredStudents = filtered;
},



editStudent(student) {
    this.currentStudent = student;
    this.$bvModal.show("edit-student");
},

toggleStudentStatus(student) {
    this.loading = true;
    const newStatus = student.status.toLowerCase() === 'active' ? 'inactive' : 'active';

    axios.post(route('ame.profile.toggle_student_status'), {
        user_id: student.user.id,
        status: newStatus
    })
    .then(() => {
        student.status = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
        toastr.success(`Student ${newStatus === 'active' ? 'activated' : 'deactivated'} successfully`);
        eventBus.$emit('stu-status-changed');

        this.filterStudents();
    })
    .catch((error) => {
        console.error("Error updating student status:", error);
        toastr.error("Failed to update student status. Please try again.");
    })
    .finally(() => {
        this.loading = false;
    });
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
					status: updatedStudent.status
				});
				this.filterStudents();
				toastr.success("Students updated successfully");
			}
		},
		async promoteStudent(student) {
  this.$swal({
    icon: "warning",
    title: `Promote ${student.user.fname} ${student.user.lname}`,
    text: `Are you sure you want to promote ${student.user.fname} ${student.user.lname} to the next level?`,
    showCancelButton: true,
    confirmButtonText: "Yes, Promote!",
    cancelButtonText: "No, Cancel",
    cancelButtonColor: "#d92550",
    showCloseButton: true,
  }).then(async (result) => {
    if (result.value) {
      try {
        this.loading = true;

        const response = await axios.post(route("ame.profile.promote_student"), {
          student_id: student.id,
          current_level: student.latest_class_registration?.current_level,
          programme_id: student.ame_programme_id,
        });

        toastr.success('Student was successfully promoted');
		eventBus.$emit("student_promoted");
        this.fetchStudents();
      } catch (error) {
        console.error("Error promoting student:", error);
        toastr.error(error.response?.data?.error || "Failed to promote student.");
      } finally {
        this.loading = false;
      }
    } else {
      this.$swal("Cancelled", "Promotion operation cancelled", "info");
    }
  });
},

graduateStudent(student) {
  this.$swal({
    icon: "warning",
    title: `Graduate ${student.user.fname} ${student.user.lname}`,
    text: `Are you sure you want to graduate ${student.user.fname} ${student.user.lname}?`,
    showCancelButton: true,
    confirmButtonText: "Yes, Graduate!",
    cancelButtonText: "No, Cancel",
    cancelButtonColor: "#d92550",
    showCloseButton: true,
  }).then((result) => {
    if (result.value) {
      this.loading = true;

      axios
        .post(route("ame.profile.graduate_student"), {
          student_id: student.id,
        })
        .then((res) => {
          toastr.success("Student graduated successfully");
          eventBus.$emit("student_graduated");
		  this.fetchStudents();
        })
        .catch((err) => {
          this.$swal("Error", "Something went wrong. Please try again.", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    } else {
      this.$swal("Cancelled", "Graduation operation cancelled", "info");
    }
  });
},
async fetchProgrammes() {
    if (!this.centerType) return;

    this.loading = true;
    try {
        const response = await axios.get(this.route('ame.programmes_by_center_type'), {
            params: { center_type_id: this.centerType.center_type_id }
        });

        this.programmes = response.data.data || [];
    } catch (error) {
        console.error('Error fetching programmes:', error);
        toastr.error("Failed to load programmes");
    } finally {
        this.loading = false;
    }
},
async loadLevels(ameProgramId) {
    if (!ameProgramId || !this.centerType) return;

    this.loading = true;
    try {
        const response = await axios.get(this.route('ame.profile.levels_by_program'), {
            params: {
                ame_program_id: this.filters.ame_programme_id,
                center_type_id: this.centerType.center_type_id
            }
        });

        this.levels = response.data.ame_levels || [];
    } catch (error) {
        console.error('Error fetching levels:', error);
        toastr.error("Failed to load levels");
    } finally {
        this.loading = false;
    }
},

onProgrammeChange() {
    if (this.filters.ame_programme_id) {
        this.loadLevels(this.filters.ame_programme_id);
        this.filterStudents();
    } else {
        this.levels = [];
        this.fetchStudents();
    }
},


	},
	watch: {
    centerType: {
        handler(newValue) {
            if (newValue && newValue.center_type_id) {
                this.getCentersByType();
                this.fetchStudents(newValue.center_type_id);
            }
        },
        immediate: true
    },
	filters: {
        handler() {
            this.filterStudents();
        },
        deep: true
    },

},
created() {
    eventBus.$on("student-added", (data) => {
      this.fetchStudents();
    });
	eventBus.$on("student-updated", (data) => {
      this.fetchStudents();
    });

  },
	mounted() {
		this.filteredStudents = [...this.students];
		this.getLgas();
		this.fetchProgrammes();
		this.getCentersByType();
		this.fetchStudents();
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
	/* Align items to the top for better badge alignment */
}

.student-details {
	display: flex;
	flex-direction: column;
	align-items: flex-start;
	/* Align name and badge to the left */
}

.student-name {
	text-align: left;
	/* Ensure name is left-aligned */
	margin-bottom: 0.25rem;
	/* Add some space between name and badge */
}

.student-id-badge {
	align-self: flex-start;
	/* Ensure badge starts from the left */
}
</style>
