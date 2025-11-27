<template>
	<div class="main-card card">
		<vue-element-loading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<form enctype="multipart/form-data">
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-2">
						<div class="form-group mb-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Sector</span>
								</div>
								<select
									class="form-control"
									v-model="form.skill_area"
									:disabled="
										selectedSkillAreaFiltered.length === 0
									"
									@change="
										getSkillAreaQualification(
											form.skill_area
										)
									"
								>
									<option value="" disabled>
										Select Certification
									</option>
									<option
										v-for="cert in selectedSkillAreaFiltered"
										:key="cert.sector_id"
										:value="cert.sector_id"
									>
										{{
											cert.skill_area_sector?.sector_name
										}}
									</option>
								</select>
							</div>
							<small
								class="text-danger"
								v-if="errors?.skill_area"
							>
								{{ errors.skill_area }}
							</small>
						</div>
					</div>
					<div class="col-md-12 mb-2" v-if="form.skill_area">
						<div class="form-group mb-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text"
										>Skill Qualification</span
									>
								</div>
								<select
									class="form-control"
									v-model="form.skill_qualification"
									@change="
										getLevels(form.skill_qualification)
									"
								>
									<option value="" disabled>
										Select Qualification
									</option>
									<option
										v-for="cert in skill_qualifications"
										:key="cert.id"
										:value="cert.id"
									>
										{{ cert.qualification_name }}
									</option>
								</select>
							</div>
							<small
								class="text-danger"
								v-if="errors?.skill_qualification"
							>
								{{ errors.skill_qualification }}
							</small>
						</div>
					</div>
					<!-- Levels Dropdown -->
					<div
						class="col-md-12 mb-2"
						v-if="form.skill_qualification && levels.length > 0"
					>
						<div class="form-group mb-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Level</span>
								</div>
								<select
									class="form-control"
									v-model="form.level"
									@change="getUnits(form.level)"
								>
									<option value="" disabled>
										Select Level
									</option>
									<option
										v-for="level in levels"
										:key="level.id"
										:value="level.id"
									>
										{{ level.name }}
									</option>
								</select>
							</div>
							<small class="text-danger" v-if="errors?.level">
								{{ errors.level }}
							</small>
						</div>
					</div>
					<!-- Units Checkboxes -->
					<div
						class="col-md-12 mb-2"
						v-if="form.level && units.length > 0"
					>
						<div class="form-group mb-3">
							<label class="font-weight-bold"
								>Select Units:</label
							>
							<div class="units-container p-3 border rounded">
								<div class="row">
									<div
										v-for="unit in units"
										:key="unit.id"
										class="col-md-6 mb-2"
									>
										<div class="form-check">
											<input
												class="form-check-input"
												type="checkbox"
												:id="'unit-' + unit.id"
												:value="unit.id"
												v-model="form.selected_units"
											/>
											<label
												class="form-check-label"
												:for="'unit-' + unit.id"
											>
												{{ unit.name }}
											</label>
										</div>
									</div>
								</div>
							</div>
							<small
								class="text-danger"
								v-if="errors?.selected_units"
							>
								{{ errors.selected_units }}
							</small>
						</div>
					</div>
					<div
						class="col-md-12 mb-2"
						v-if="form.level && units.length === 0"
					>
						<div class="alert alert-info">
							No Unit attached yet to this level!!!
						</div>
					</div>
					<div class="col-md-12 mb-2">
						<div class="row">
							<div class="col-6">
								<p class="font-weight-bold">
									Are you an existing student?
								</p>
							</div>
							<div
								class="col-6 mb-3 d-flex align-items-center gap-3"
							>
								<div class="form-check">
									<input
										class="form-check-input"
										type="radio"
										name="student_type"
										id="yes"
										value="yes"
										v-model="form.student_type"
										@change="clearDetail()"
									/>
									<label class="form-check-label" for="yes"
										>Yes</label
									>
								</div>
								<div class="form-check">
									<input
										class="form-check-input"
										type="radio"
										name="student_type"
										id="no"
										value="no"
										v-model="form.student_type"
										@change="clearDetail()"
									/>
									<label class="form-check-label" for="no"
										>No</label
									>
								</div>
							</div>
						</div>
					</div>
					<div
						class="col-md-12 mb-2"
						v-if="form.student_type == 'no'"
					>
						<div class="row">
							<!-- Passport Upload for New Students -->
							<div class="col-md-12 mb-3">
								<div class="form-group">
									<label class="font-weight-bold"
										>Passport Photo:</label
									>
									<ImageUpload
										@imgData="getPassportData($event)"
										formTitle="Upload Passport Photo"
										imgType="image/*"
									/>
									<small
										class="text-danger"
										v-if="errors?.passport"
									>
										{{ errors.passport }}
									</small>
								</div>
							</div>
							<div class="col-md-4 mb-2">
								<div class="form-group mb-3">
									<input
										type="text"
										class="form-control"
										placeholder="Student First Name"
										v-model="form.fname"
									/>
									<small
										class="text-danger"
										v-if="errors?.fname"
									>
										{{ errors.fname }}
									</small>
								</div>
							</div>
							<div class="col-md-4 mb-2">
								<div class="form-group mb-3">
									<input
										type="text"
										class="form-control"
										placeholder="Student Last Name"
										v-model="form.lname"
									/>
									<small
										class="text-danger"
										v-if="errors?.lname"
									>
										{{ errors.lname }}
									</small>
								</div>
							</div>
							<div class="col-md-4 mb-2">
								<div class="form-group mb-3">
									<input
										type="text"
										class="form-control"
										placeholder="Student Middle Name"
										v-model="form.mname"
									/>
									<small
										class="text-danger"
										v-if="errors?.mname"
									>
										{{ errors.mname }}
									</small>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="form-group mb-3">
									<input
										type="email"
										class="form-control"
										placeholder="Student email addres"
										v-model="form.email"
									/>
									<small
										class="text-danger"
										v-if="errors?.email"
									>
										{{ errors.email }}
									</small>
								</div>
							</div>
							<div class="col-md-6 mb-2">
								<select
									class="form-control"
									v-model="form.gender"
								>
									<option value="" disabled>Gender</option>
									<option value="male">Male</option>
									<option value="female">Female</option>
								</select>
								<small
									class="text-danger"
									v-if="errors?.gender"
								>
									{{ errors.gender }}
								</small>
							</div>
							<div class="col-md-6 position-relative mb-2">
								<input
									type="date"
									class="form-control"
									v-model="form.dob"
								/>
								<i class="fa fa-calendar-alt calendar-icon"></i>
								<small class="text-danger" v-if="errors?.email">
									{{ errors.email }}
								</small>
							</div>
							<div
								class="col-md-12 mb-2"
								v-if="Object.keys(detail2).length > 0"
							>
								<div class="alert alert-info p-2">
									<p>
										{{ message2 }}, Verify and Re-submit
										again
									</p>
								</div>
								<div class="table-responsive">
									<table
										class="table table-striped table-bordered"
									>
										<thead>
											<tr>
												<th>Fullname</th>
												<th>Email</th>
												<th>Gender</th>
												<th>D.O.B</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td>
													{{
														detail2.fname +
														" " +
														detail2.lname +
														" " +
														detail2.lname
													}}
												</td>
												<td>{{ detail2.email }}</td>
												<td>{{ detail2.sex }}</td>
												<td>{{ detail2.dob }}</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<div
						class="col-md-12 mb-2"
						v-if="form.student_type == 'yes'"
					>
						<div class="row">
							<div class="col-md-12 mb-2">
								<div class="form-group mb-3">
									<div class="input-group">
										<input
											type="text"
											class="form-control"
											placeholder="Enter Registration Number"
											v-model="form.reg_no"
										/>
										<div class="input-group-append">
											<button
												class="btn btn-primary"
												type="button"
												@click="handleSearch"
											>
												Search
											</button>
										</div>
									</div>
									<small
										class="text-danger"
										v-if="errors?.registration_number"
									>
										{{ errors.registration_number[0] }}
									</small>
									<small class="text-danger" v-if="msg != ''">
										{{ msg }}
									</small>
								</div>
							</div>
							<div
								class="col-md-12"
								v-if="Object.keys(detail).length > 0"
							>
								<div class="table-responsive">
									<table
										class="table table-striped table-bordered"
									>
										<thead>
											<tr>
												<th>Fullname</th>
												<th>Email</th>
												<th>Gender</th>
												<th>D.O.B</th>
											</tr>
										</thead>
										<tbody>
											<td>
												{{
													detail?.user?.fname +
													" " +
													detail?.user?.lname +
													" " +
													detail?.user?.lname
												}}
											</td>
											<td>{{ detail?.user?.email }}</td>
											<td>{{ detail?.user?.sex }}</td>
											<td>{{ detail?.user?.dob }}</td>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Submit Button -->
				<div class="text-right" v-if="!is_exist">
					<button
						type="button"
						class="btn btn-sm btn-success"
						style="
							background-color: #118e34 !important;
							border: none;
						"
						:disabled="!is_submitted"
						@click.prevent="submit(false)"
					>
						Submit
					</button>
				</div>
				<div class="text-right" v-else>
					<button
						type="button"
						class="btn btn-sm btn-success"
						style="
							background-color: #118e34 !important;
							border: none;
						"
						:disabled="!is_submitted"
						@click.prevent="submit(true)"
					>
						{{
							form.reg_no && form.student_type == "yes"
								? "Create New Skill"
								: form.student_type == "no" && is_exist
								? "Re Submit"
								: "Submit"
						}}
					</button>
				</div>
			</div>
		</form>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import ImageUpload from "@/Layout/Components/ImageUpload";

export default {
	name: "AddStudentModal",
	components: {
		VueElementLoading,
		ImageUpload,
	},
	props: {
		selectedSkillAreaFiltered: {
			type: Array,
			required: true,
			default: () => [],
		},
	},
	data() {
		return {
			loading: false,
			form: {
				student_type: "yes",
				selected_units: [],
				passport: null, // Add passport field
			},
			errors: {},
			detail: {},
			msg: "",
			is_submitted: false,
			detail2: {},
			is_exist: false,
			message2: "",
			skill_qualifications: [],
			levels: [],
			units: [],
		};
	},
	methods: {
		// Add method to handle passport data
		getPassportData(data) {
			this.form.passport = data;
		},
		handleSearch() {
			axios
				.post("/ogsq/training_center/client/check_existing_student", {
					registration_number: this.form.reg_no,
				})
				.then((res) => {
					this.detail = res.data.data;
					this.is_submitted = true;
					this.is_exist = true;
				})
				.catch((err) => {
					if (err.response?.status == 422) {
						this.errors = err.response?.data?.errors || {};
						this.msg = "";
					}
					if (err.response?.status == 500) {
						this.msg =
							err.response.data?.message || "An error occurred";
						this.errors = {};
					}
				})
				.finally(() => {});
		},
		// Get levels when qualification is selected
		getLevels(qualification_id) {
			if (!qualification_id) return;

			this.loading = true;
			this.levels = [];
			this.units = [];
			this.form.level = "";
			this.form.selected_units = [];

			// Use the new endpoint for fetching levels
			axios
				.get(`/ogsq/fetch_qualification_levels/${qualification_id}`)
				.then((res) => {
					if (res.data.status) {
						this.levels = res.data.data || [];
					} else {
						toastr.error(
							res.data.message || "Failed to load levels"
						);
					}
				})
				.catch((err) => {
					console.error(
						"Error fetching levels:",
						err.response?.data || err
					);
					toastr.error(
						"Failed to load levels: " +
							(err.response?.data?.message || "Unknown error")
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},
		// Get units when level is selected
		getUnits(level) {
			if (!level && level !== 0) return;

			this.loading = true;
			this.units = [];
			this.form.selected_units = [];

			// Use the new endpoint for fetching units
			axios
				.get(
					`/ogsq/fetch_qualification_units/${this.form.skill_qualification}?level=${level}`
				)
				.then((res) => {
					if (res.data.status) {
						this.units = res.data.data || [];
					} else {
						toastr.error(
							res.data.message || "Failed to load units"
						);
					}
				})
				.catch((err) => {
					console.error(
						"Error fetching units:",
						err.response?.data || err
					);
					toastr.error(
						"Failed to load units: " +
							(err.response?.data?.message || "Unknown error")
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},
		submit(is_exist = false) {
			this.errors = {};

			let data = {
				student_type: this.form.student_type,
				fname: this.form.fname ?? this.detail?.user?.fname,
				mname: this.form.mname ?? this.detail?.user?.mname,
				lname: this.form.lname ?? this.detail?.user?.mname,
				email: this.form.email ?? this.detail?.user?.email,
				gender: this.form.gender ?? this.detail?.user?.sex,
				skill_area: this.form.skill_area,
				skill_qualification: this.form.skill_qualification,
				level: this.form.level,
				selected_units: this.form.selected_units,
				dob: this.form.dob ?? this.detail?.user?.dob,
				reg_no: this.form.reg_no,
				passport: this.form.passport, // Include passport for new students
			};

			if (data.student_type === "yes") {
				if (!data.reg_no) {
					this.errors.reg_no = "Reg number cannot be empty";
				}
			} else {
				// Validation for new students
				if (!data.fname) {
					this.errors.fname = "First Name cannot be empty";
				}
				if (!data.lname) {
					this.errors.lname = "Last Name cannot be empty";
				}
				if (!data.mname) {
					this.errors.mname = "Middle Name cannot be empty";
				}
				if (!data.email) {
					this.errors.email = "Email cannot be empty";
				}
				if (!data.gender) {
					this.errors.gender = "Gender is required";
				}
				if (!data.dob) {
					this.errors.dob = "Date of Birth is required";
				}
				if (!data.passport) {
					this.errors.passport = "Passport photo is required";
				}
			}

			if (!data.skill_area) {
				this.errors.skill_area = "Skill Area Required";
			}

			if (!data.skill_qualification) {
				this.errors.skill_qualification =
					"Skill Qualification is required";
			}

			if (!data.level) {
				this.errors.level = "Level is required";
			}

			if (!data.selected_units || data.selected_units.length === 0) {
				this.errors.selected_units =
					"At least one unit must be selected";
			}

			if (Object.keys(this.errors).length > 0) {
				return;
			}

			this.form.qualification = this.skill_qualifications.find(
				(q) => q.id === data.skill_qualification
			);

			this.form = data;
			if (is_exist == false) {
				axios
					.post(
						"/ogsq/training_center/client/check_existing_student_with_mail",
						{
							email: this.form.email,
						}
					)
					.then((res) => {
						if (res.data.data) {
							this.detail2 = res.data.data;
							this.message2 = res.data.message;
							this.is_exist = true;
						} else {
							this.detail2 = {};
							this.message2 = "";
							this.is_exist = false;
							this.$emit("student-added", { ...this.form });

							this.clearDetail();
						}
					})
					.catch((err) => {})
					.finally(() => {});
			} else {
				this.$emit("student-added", { ...this.form });

				this.clearDetail();
			}
		},
		clearDetail() {
			this.detail = {};
			this.msg = "";
			this.errors = {};
			this.form.lname = "";
			this.form.mname = "";
			this.form.email = "";
			this.form.fname = "";
			this.form.dob = "";
			this.form.gender = "";
			this.form.reg_no = "";
			this.form.passport = null; // Clear passport
			// this.form.level = "";
			// this.form.selected_units = [];
			// this.levels = [];
			// this.units = [];
			this.is_submitted = true;
			if (this.form.student_type === "yes") {
				this.is_submitted = false;
			}
		},
		getSkillAreaQualification(skill_area_id) {
			// Clear dependent fields
			this.form.skill_qualification = "";
			this.form.level = "";
			this.form.selected_units = [];
			this.levels = [];
			this.units = [];

			if (!skill_area_id) return;

			axios
				.get(
					this.route(
						"ogsq.training_center.client.coordinator_organization_skill_area_qualification",
						skill_area_id
					)
				)
				.then((res) => {
					this.skill_qualifications = res.data.data;
				})
				.catch((err) => {
					console.error(
						"Error fetching qualifications:",
						err.response?.data || err
					);
					toastr.error(
						"Failed to load qualifications: " +
							(err.response?.data?.message || "Unknown error")
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},
	},
};
</script>

<style scoped>
.card-body {
	padding: 20px;
}

.certification-title {
	color: red;
	font-weight: 500;
	font-size: 16px;
}

/* Style the ICT & RELATED readonly input */
.form-control[readonly] {
	background-color: #f0f8ff;
	border: 1px solid #d1d3e2;
	color: #6c757d;
	font-weight: 500;
}

/* Style form inputs */
.form-control {
	border: 1px solid #d1d3e2;
	border-radius: 4px;
	height: 40px;
	font-size: 14px;
}

/* Calendar icon for DOB picker */
.position-relative {
	position: relative;
}

.calendar-icon {
	position: absolute;
	right: 10px;
	top: 50%;
	transform: translateY(-50%);
	color: #6c757d;
	font-size: 16px;
}

/* Submit button */
.btn-success {
	background-color: #118e34 !important;
	border: none;
	padding: 8px 20px;
	font-size: 14px;
	font-weight: 500;
	text-transform: uppercase;
}

/* Units container */
.units-container {
	max-height: 300px;
	overflow-y: auto;
	background-color: #f8f9fa;
}

.unit-item {
	padding: 8px;
	border-bottom: 1px solid #dee2e6;
}

.unit-item:last-child {
	border-bottom: none;
}
</style>
