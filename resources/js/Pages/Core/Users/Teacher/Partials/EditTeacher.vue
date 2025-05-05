<template>
	<div class="main-card card">
		<form enctype="multipart/form-data">
			<VueElementLoading
				:active="loading"
				spinner="line-scale"
				color="var(--primary)"
			/>
			<div class="card-body">
				<div v-if="generalError" class="alert alert-danger">
					{{ generalError }}
				</div>
				<div class="row">
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Staff Id</span>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.userid"
								:required="
									$page.props.auth.user.teacher &&
									$page.props.auth.user.teacher.school &&
									$page.props.auth.user.teacher.school
										.school_category == 'public'
								"
								:readonly="
									$page.props.auth.user.teacher &&
									$page.props.auth.user.teacher.school &&
									$page.props.auth.user.teacher.school
										.school_category == 'private'
								"
							/>
							<div
								v-if="errors.userid && errors.userid[0]"
								class="invalid-feedback"
							>
								{{ errors.userid[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Surname</span>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.lname"
								required
							/>
							<div
								v-if="errors.lname && errors.lname[0]"
								class="invalid-feedback"
							>
								{{ errors.lname[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">First Name</span>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.fname"
								required
							/>
							<div
								v-if="errors.fname && errors.fname[0]"
								class="invalid-feedback"
							>
								{{ errors.fname[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Other Name</span>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.mname"
								required
							/>
							<div
								v-if="errors.mname && errors.mname[0]"
								class="invalid-feedback"
							>
								{{ errors.mname[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Date Of Birth</span
								>
							</div>
							<input
								type="date"
								class="form-control"
								v-model="form.dob"
								required
							/>
							<div
								v-if="errors.dob && errors.dob[0]"
								class="invalid-feedback"
							>
								{{ errors.dob[0] }}
							</div>
						</div>
						<!-- <small class="text-danger" v-if="errors">{{
              errors.dob
              }}</small> -->
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">
									State of origin</span
								>
							</div>
							<select
								class="form-control custom-select"
								v-model="form.state_id"
								@change="fetch_state_lga(form.state_id)"
								required
							>
								<option value>-- Choose --</option>
								<option
									v-for="state in allStates"
									:key="state.id"
									:value="state.id"
								>
									{{ state.stname }}
								</option>
							</select>
							<div
								v-if="errors.state_id && errors.state_id[0]"
								class="invalid-feedback"
							>
								{{ errors.state_id[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">
									<span
										v-if="lgaLoading"
										class="fa fa-spinner fa-spin fa-1x"
									></span>
									<span v-else>Local Govt.</span>
								</span>
							</div>
							<select
								class="form-control custom-select"
								v-model="form.lga_id"
								required
							>
								<option>-- Choose --</option>
								<option
									v-for="lga in state_lgas"
									:key="lga.id"
									:value="lga.id"
								>
									{{ lga.lganame }}
								</option>
							</select>
							<div
								v-if="errors.lga_id && errors.lga_id[0]"
								class="invalid-feedback"
							>
								{{ errors.lga_id[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input
								type="email"
								class="form-control"
								v-model="form.email"
								required
							/>
							<div
								v-if="errors.email && errors.email[0]"
								class="invalid-feedback"
							>
								{{ errors.email[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Phone</span>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.phone"
								required
							/>
							<div
								v-if="errors.phone && errors.phone[0]"
								class="invalid-feedback"
							>
								{{ errors.phone[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select
								name=""
								class="form-control custom-select"
								required=""
								v-model="form.sex"
							>
								<option value="">--Select Gender--</option>
								<option value="male">Male</option>
								<option value="female">Female</option>
							</select>
							<div
								v-if="errors.sex && errors.sex[0]"
								class="invalid-feedback"
							>
								{{ errors.sex }}
							</div>
						</div>
					</div>
					<div class="col-md-6 my-2 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Teacher's Type</span
								>
							</div>
							<select
								name=""
								class="form-control custom-select"
								required=""
								v-model="form.type"
							>
								<option value="">--Select User Type--</option>
								<option value="teaching">Teaching</option>
								<option value="non_teaching">
									Non Teaching
								</option>
							</select>
							<div
								v-if="errors.type && errors.type[0]"
								class="invalid-feedback"
							>
								{{ errors.type[0] }}
							</div>
						</div>
					</div>
					<!-- Conditionally render the input for Current role -->
					<div
						class="col-md-6 mt-3"
						v-if="form.type === 'non_teaching'"
					>
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Current Position</span
								>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.current_position"
								placeholder="Enter Current Position"
							/>
							<div
								v-if="
									errors.current_position &&
									errors.current_position[0]
								"
								class="invalid-feedback"
							>
								{{ errors.current_position[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Date Of First Appointment</span
								>
							</div>
							<input
								type="date"
								class="form-control"
								v-model="form.date_of_first_appointment"
								required
							/>
							<div
								v-if="
									errors.date_of_first_appointment &&
									errors.date_of_first_appointment[0]
								"
								class="invalid-feedback"
							>
								{{ errors.date_of_first_appointment[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Employment Status</span
								>
							</div>
							<select
								name=""
								class="form-control custom-select"
								v-model="form.employment_status_id"
								required
							>
								<option value="">--Select--</option>
								<option
									v-for="emp in employement_status"
									:value="emp.id"
									:key="emp.id"
								>
									{{ emp.name }}
								</option>
							</select>
							<div
								v-if="
									errors.employment_status_id &&
									errors.employment_status_id[0]
								"
								class="invalid-feedback"
							>
								{{ errors.employment_status_id[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Grade</span>
							</div>

							<select
								name=""
								class="form-control custom-select"
								v-model="form.grade_id"
								required
							>
								<option value="">--Select--</option>
								<option
									v-for="(gr, i) in teachers_grade"
									:key="i"
									:value="gr.id"
								>
									{{ gr.name }}
								</option>
							</select>
							<div
								v-if="errors.grade_id && errors.grade_id[0]"
								class="invalid-feedback"
							>
								{{ errors.grade_id[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Specialization</span
								>
							</div>

							<select
								name=""
								class="form-control custom-select"
								v-model="form.specialization_id"
								required
							>
								<option value="">--Select--</option>
								<option
									v-for="(sp, i) in specializations"
									:key="i"
									:value="sp.id"
								>
									{{ sp.name }}
								</option>
							</select>
							<div
								v-if="
									errors.specialization_id &&
									errors.specialization_id[0]
								"
								class="invalid-feedback"
							>
								{{ errors.specialization_id[0] }}
							</div>
						</div>
					</div>

					<div class="col-md-6 mt-3 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Date posted to school</span
								>
							</div>
							<input
								type="date"
								class="form-control"
								v-model="form.date_posted_to_school"
								required
							/>
							<div
								v-if="
									errors.date_posted_to_school &&
									errors.date_posted_to_school[0]
								"
								class="invalid-feedback"
							>
								{{ errors.date_posted_to_school[0] }}
							</div>
						</div>
					</div>

					<div class="col-md-6 mt-3 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Staff Status</span
								>
							</div>
							<select
								name=""
								class="form-control custom-select"
								v-model="form.staff_status"
								required
							>
								<option value="">--Select--</option>
								<option value="active">Active</option>
								<option value="retired">Retired</option>
								<option value="inactive">Inactive</option>
								<option value="suspended">Suspended</option>
								<option value="dead">Dead</option>
								<option value="transferred">Transferred</option>
								<option value="suspended">Suspended</option>
								<option value="withdrawn from service">
									Withdrawn from service
								</option>
								<option value="sacked">Sacked</option>
								<option value="voluntary retirement">
									Voluntary Retirement
								</option>
								<option value="leave of absence">
									Leave Of Absence
								</option>
								<option value="resigned">Resigned</option>
							</select>
							<div
								v-if="
									errors.staff_status &&
									errors.staff_status[0]
								"
								class="invalid-feedback"
							>
								{{ errors.staff_status[0] }}
							</div>
						</div>
					</div>

					<div class="col-md-12 col-12 mt-3 mb-2">
						<button
							type="button"
							@click="addSearchResult(searchInputs)"
							class="btn btn-primary btn-md float-right mr-2"
						>
							<i
								class="mdi mdi-plus-circle"
								aria-hidden="true"
							></i>
							Add Qualifications
						</button>
						<div
							class="table-responsive"
							v-if="searchInputs.length > 0"
						>
							<table
								class="table table-sm table-striped table-bordered table-hover mt-5"
							>
								<thead>
									<tr>
										<th width="3%">#</th>
										<th width="30%">Qualification</th>
										<th width="30%">Institution Name</th>
										<th width="30%">Date</th>
										<th width="7%">
											Is Highest Qualification
										</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<tr
										v-for="(inp, i) in searchInputs"
										:key="'inp' + i"
									>
										<td>{{ i + 1 }}</td>
										<td>
											<div class="input-group">
												<div
													class="input-group-prepend"
												>
													<span
														class="input-group-text"
														>Qualification</span
													>
												</div>
												<select
													name=""
													class="form-control custom-select"
													v-model="inp.qualification"
													:id="`search${i}`"
													@change="runProcess(i)"
													required
												>
													<option value="">
														--Select--
													</option>
													<option
														v-for="(
															qns, i
														) in qualifications"
														:key="i"
														:value="qns.id"
													>
														{{ qns.name }}
													</option>
												</select>
											</div>
										</td>
										<td>
											<div class="input-group">
												<div
													class="input-group-prepend"
												>
													<span
														class="input-group-text"
														>Institution</span
													>
												</div>
												<input
													type="text"
													class="form-control"
													v-model="
														inp.institution_name
													"
												/>
											</div>
										</td>
										<td>
											<div class="input-group">
												<div
													class="input-group-prepend"
												>
													<span
														class="input-group-text"
														>Date</span
													>
												</div>
												<select
													name=""
													class="form-control custom-select"
													v-model="
														inp.qualification_date
													"
													required
												>
													<option value="">
														--Select Year--
													</option>
													<option
														v-for="(
															year, i
														) in years"
														:key="i"
														:value="year"
													>
														{{ year }}
													</option>
												</select>
											</div>
										</td>
										<td>
											<input
												class="form-check-input highest_qualifications ml-2 mt-1"
												:id="'flexRadioDefault' + i"
												type="radio"
												required
												name="flexRadioDefault"
												:value="inp.is_highest"
												v-model="inp.is_highest"
												@click="runProcess(i)"
											/>
										</td>
										<td>
											<button
												v-if="i > 0"
												type="button"
												@click="
													removeSearchResult(
														i,
														searchInputs
													)
												"
												class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash"
											></button>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>

					<!-- <div class="row mt-3"> -->
					<div class="col-md-6 mt-2 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Major Subject</span
								>
							</div>

							<select
								name=""
								class="form-control custom-select"
								v-model="form.major_subject_id"
								required
							>
								<option value="">--Select--</option>
								<option
									v-for="(sub, i) in teachers_subject"
									:key="i"
									:value="sub.id"
								>
									{{ sub.subject_name }}
								</option>
							</select>
							<div
								v-if="
									errors.major_subject_id &&
									errors.major_subject_id[0]
								"
								class="invalid-feedback"
							>
								{{ errors.major_subject_id[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-2 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Minor Subject</span
								>
							</div>

							<select
								name=""
								class="form-control custom-select"
								v-model="form.minor_subject_id"
								required
							>
								<option value="">--Select--</option>
								<option
									v-for="(subj, i) in teachers_subject"
									:key="i"
									:value="subj.id"
								>
									{{ subj.subject_name }}
								</option>
							</select>
							<div
								v-if="
									errors.minor_subject_id &&
									errors.minor_subject_id[0]
								"
								class="invalid-feedback"
							>
								{{ errors.minor_subject_id[0] }}
							</div>
						</div>
					</div>
					<div class="col-md-6 mt-2 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Religion</span>
							</div>
							<select
								name=""
								class="form-control custom-select"
								v-model="form.religion"
							>
								<option value="">--Select Religion--</option>
								<option value="Christianity">
									Christianity
								</option>
								<option value="Islam">Islam</option>
								<option value="Traditional">Traditional</option>
								<option value="others">Other</option>
							</select>
							<div
								v-if="errors.religion && errors.religion[0]"
								class="invalid-feedback"
							>
								{{ errors.religion[0] }}
							</div>
						</div>
					</div>

					<div class="col-md-6 mt-2 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"> Address</span>
							</div>
							<textarea
								class="form-control"
								v-model="form.address"
							></textarea>
							<div
								v-if="errors.address && errors.address[0]"
								class="invalid-feedback"
							>
								{{ errors.address[0] }}
							</div>
						</div>
					</div>
					<!-- </div> -->
				</div>
			</div>
			<div class="d-block text-right card-footer">
				<button
					type="button"
					class="mr-2 btn btn-link btn-sm"
					@click="closeMe"
				>
					Cancel
				</button>
				<button
					type="button"
					class="btn btn-primary btn-sm"
					@click.prevent="updateTeacher()"
				>
					Update Teacher
				</button>
				<!-- v-if="
            $page.props.auth.user.user_type_id == 1 &&
            $page.props.auth.user.ministry_staff.staff_type == 'zonal'
          " -->
				<!-- v-if="
            $page.props.auth.roles.includes('zonal_officer') ||
            $page.props.auth.roles.includes('super_admin') ||
            $page.props.auth.roles.includes('ministry_staff')
          " -->
				<button
					type="button"
					class="btn btn-alternate btn-sm"
					@click.prevent="VerfyTeacher()"
					v-if="
						$page.props.auth.user.ministry_staff &&
						$page.props.auth.user.ministry_staff.staff_type ==
							'administrative'
					"
				>
					Verify
				</button>
			</div>
		</form>
	</div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		VueMask,
		ImageUpload,
		VueElementLoading,
	},
	props: ["my_modal", "data"],
	data() {
		return {
			form: this.data,
			selected: {},
			lgas: [],
			sch_n: "",
			sts: false,
			loading: false,
			details_status: false,
			allStates: [],
			state_lgas: [],
			state_id: "",
			specializations: [],
			e_status: [],
			grades: [],
			qualifications: "",
			employement_status: "",
			searchInputs: null,
			teachers_grade: "",
			teachers_subject: "",
			years: [],
			lgaLoading: false,
			errors: {}, // Store field-specific errors
			generalError: "", // Store general error messages
		};
	},
	methods: {
		setYears() {
			let currentYear = new Date().getFullYear();
			let startYear = 1980;
			while (startYear <= currentYear) {
				this.years.push(startYear++);
			}
		},

		addSearchResult(searchInputs) {
			this.searchInputs.push({});
		},
		runProcess(ind) {
			this.searchInputs.forEach((item, i) => {
				this.searchInputs[i].is_highest = false;
			});

			this.searchInputs[ind].is_highest = true;
		},

		removeSearchResult(i) {
			this.searchInputs.splice(i, 1);
		},

		updateTeacher() {
			this.loading = true;
			this.errors = {};
			this.generalError = "";

			// Validate qualifications
			if (
				!this.searchInputs.length ||
				this.searchInputs.every((inp) => !inp.qualification)
			) {
				this.errors.qualifications = [
					"At least one qualification is required.",
				];
				this.loading = false;
				toastr.error("Please add at least one qualification.");
				return;
			}

			const form_data = new FormData();
			form_data.append("id", this.form.user_id);
			form_data.append("staff_id", this.form.userid || "");
			form_data.append("lname", this.form.lname || "");
			form_data.append("fname", this.form.fname || "");
			form_data.append("mname", this.form.mname || "");
			form_data.append("dob", this.form.dob || "");
			form_data.append("lga_id", this.form.lga_id ?? 0);
			form_data.append("email", this.form.email || "");
			form_data.append("phone", this.form.phone || "");
			form_data.append("sex", this.form.sex || "");
			form_data.append("type", this.form.type || "");
			form_data.append("religion", this.form.religion || "");
			form_data.append("address", this.form.address || "");
			form_data.append(
				"current_position",
				this.form.current_position || ""
			);
			form_data.append(
				"date_of_first_appointment",
				this.form.date_of_first_appointment || ""
			);
			form_data.append(
				"employment_status_id",
				this.form.employment_status_id ?? "null"
			);
			form_data.append(
				"specialization_id",
				this.form.specialization_id ?? "null"
			);
			form_data.append("grade_id", this.form.grade_id ?? "null");
			form_data.append(
				"major_subject",
				this.form.major_subject_id ?? "null"
			);
			form_data.append(
				"minor_subject",
				this.form.minor_subject_id ?? "null"
			);
			form_data.append(
				"date_posted_to_school",
				this.form.date_posted_to_school || ""
			);
			form_data.append("staff_status", this.form.staff_status ?? "null");
			form_data.append(
				"qualifications",
				JSON.stringify(this.searchInputs)
			);

			axios
				.post(
					this.route("core.users.teachers.update_teacher"),
					form_data,
					{
						headers: {
							"Content-Type": "multipart/form-data",
						},
					}
				)
				.then((res) => {
					this.closeMe();
					this.$emit("updated");
					toastr.success(
						res.data.message || "Teacher updated successfully"
					);
				})
				.catch((err) => {
					console.error("Error updating teacher:", err);

					if (err.response) {
						const { status, data } = err.response;

						if (status === 422) {
							// Validation errors
							this.errors = data.errors || {};
							console.log(this.errors, 66);

							toastr.error("Please correct the form errors.");
						} else if (status === 404) {
							// Not found
							this.generalError =
								data.message || "Teacher or user not found.";
							toastr.error(this.generalError);
						} else if (status === 500) {
							// Server error
							this.generalError =
								data.message ||
								"An unexpected error occurred. Please try again later.";
							toastr.error(this.generalError);
						} else {
							// Other errors (e.g., 403, 429)
							this.generalError =
								data.message ||
								"An error occurred while updating the teacher.";
							toastr.error(this.generalError);
						}
					} else if (err.request) {
						// Network error
						this.generalError =
							"Network error. Please check your internet connection and try again.";
						toastr.error(this.generalError);
					} else {
						// Client-side error
						this.generalError =
							"An unexpected error occurred. Please try again.";
						toastr.error(this.generalError);
					}
				})
				.finally(() => {
					this.loading = false;
				});
		},

		VerfyTeacher() {
			this.$swal({
				icon: "info",
				title: "Verify Teacher Profile",
				text: "Are you sure you want to verify this teacher profile?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					this.loading = true;
					let form_data = new FormData();
					form_data.append("id", this.form.user_id);
					form_data.append("status", "yes");
					axios
						.post(
							this.route("core.users.teachers.verify_profile"),
							form_data
						)
						.then((res) => {
							this.closeMe();
							this.$emit("updated");
							toastr.success(
								"Teacher Profile Verified Successfully"
							);
						})
						.catch((err) => {
							toastr.error("Unable to update teacher");
						})
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},
		closeMe() {
			this.my_modal.hide("edit-teacher");
		},
		getAllStates() {
			this.loading = true;
			axios
				.get(this.route("api.states"))
				.then((res) => {
					this.allStates = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch states, try again later");
				})
				.finally(() => (this.loading = false));
		},
		fetch_state_lga(id) {
			this.loading = true;
			axios
				.get(this.route("api.lgas", { id: id }))
				.then((res) => {
					this.state_lgas = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch lga, try again later");
				})
				.finally(() => (this.loading = false));
		},

		fetch_employement_status() {
			this.loading = true;
			axios
				.get(this.route("employement"))
				.then((res) => {
					this.employement_status = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch employement try again later");
				})
				.finally(() => (this.loading = false));
		},

		fetch_specialization() {
			this.loading = true;
			axios
				.get(this.route("specializations"))
				.then((res) => {
					this.specializations = res.data;
				})
				.catch((err) => {
					toastr.error(
						"Unable to fetch specializations, try again later"
					);
				})
				.finally(() => (this.loading = false));
		},
		qualification() {
			this.loading = true;
			axios
				.get(this.route("qualification"))
				.then((res) => {
					this.qualifications = res.data;
				})
				.catch((err) => {
					toastr.error(
						"Unable to fetch qualification, try again later"
					);
				})
				.finally(() => (this.loading = false));
		},

		get_teachers_grades() {
			this.loading = true;
			axios
				.get(this.route("teachers_grades"))
				.then((res) => {
					this.teachers_grade = res.data;
				})
				.catch((err) => {
					toastr.error(
						"Unable to fetch teachers grades, try again later"
					);
				})
				.finally(() => (this.loading = false));
		},

		get_teachers_subjects() {
			this.loading = true;
			axios
				.get(this.route("teachers_subjects"))
				.then((res) => {
					this.teachers_subject = res.data;
				})
				.catch((err) => {
					toastr.error(
						"Unable to fetch teachers subjects, try again later"
					);
				})
				.finally(() => (this.loading = false));
		},
	},
	mounted() {
		console.log(this.data, 444);
		this.getAllStates(),
			this.fetch_state_lga(0),
			this.fetch_employement_status(),
			this.fetch_specialization(),
			this.qualification(),
			this.get_teachers_grades(),
			this.setYears(),
			this.get_teachers_subjects();
		if (this.data.teachers_qualification.length) {
			this.searchInputs = this.data.teachers_qualification.map(
				(el, i) => {
					return {
						qualification: el.qualification_id,
						qualification_date: el.year,
						institution_name: el.institution_name,
						is_highest: el.is_highest == "yes" ? true : false,
					};
				}
			);
			let ind = this.searchInputs
				.map((el) => el.is_highest)
				.indexOf(true);
			//    this.runProcess(ind)
		} else {
			this.searchInputs = [
				{
					qualification: "",
					qualification_date: "",
					institution_name: "",
				},
			];
		}
		this.form.state_id = this.data && this.data.lga.state_id;
	},
};
</script>

<style scoped>
.padding {
	padding-top: -10px;
}

.display {
	display: none;
}
.invalid-feedback {
	display: block;
	color: #dc3545;
	font-size: 0.875rem;
}
.alert-danger {
	margin-bottom: 1rem;
}

/* @media only screen and (max-width: 850px) {
  .mobile_resp {
    padding-bottom: 35px;
  }

  .display {
    display: block;
    margin-left: 10px;
  }
  .mobile_padding {
    padding-bottom: 10px;
  }
  .mobile_padding1 {
    padding-bottom: 40px;
    display: flex;
    justify-content: center;
  }
  .mobile_padding2 {
    display: flex;
    justify-content: center;
    padding-left: 15px;
  }

  .hide_heading {
    display: none;
  }
} */
</style>
