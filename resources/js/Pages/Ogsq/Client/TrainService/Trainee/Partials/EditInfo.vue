<template>
	<div class="main-card card">
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<form @submit.prevent="requestLin" enctype="multipart/form-data">
			<div class="card-body">
				<p class="text-danger text-sm">All fields are required</p>
				<div class="row">
					<div class="col-md-12">
						<div class="row">
							<div class="col-md-4">
								<ImageUpload
									@imgData="getDataImg($event)"
									class="mb-0"
									:prev_img="form.image"
								/>
								<small
									class=""
									style="display: block; color: red"
									role="alert"
									v-if="errorMessage.image"
								>
									Passport is required</small
								>
							</div>
							<div class="col-md-8">
								<div class="row">
									<div class="col-md-12 mt-3">
										<small class="text-info"
											>Use the search button appended to
											check existing user with specific
											email</small
										>
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text"
													>Email</span
												>
											</div>
											<input
												type="email"
												class="form-control"
												v-model="form.email"
												required
											/>
											<div class="input-group-append">
												<button
													type="button"
													class="btn btn-outline-primary"
													@click="
														checkExistingStudent
													"
													:disabled="
														!form.email ||
														checkingEmail
													"
												>
													<span v-if="checkingEmail">
														<i
															class="fa fa-spinner fa-spin"
														></i>
													</span>
													<span v-else> Search </span>
												</button>
											</div>
										</div>
									</div>
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text"
													>Surname</span
												>
											</div>
											<input
												type="text"
												class="form-control"
												v-model="form.lname"
												required
											/>
										</div>
									</div>
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text"
													>First Name</span
												>
											</div>
											<input
												type="text"
												class="form-control"
												v-model="form.fname"
												required
											/>
										</div>
									</div>
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text"
													>Middle Name</span
												>
											</div>
											<input
												type="text"
												class="form-control"
												v-model="form.mname"
												required
											/>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row mt-3">
							<div class="col-md-4 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Date of birth</span
										>
									</div>
									<input
										type="date"
										class="form-control"
										v-model="form.dob"
										required
									/>
								</div>
							</div>
							<div class="col-md-4 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Religion</span
										>
									</div>
									<select
										name=""
										class="form-control custom-select"
										v-model="form.religion"
										required
									>
										<option value="">
											--Select Religion--
										</option>
										<option value="Christianity">
											Christian
										</option>
										<option value="Islamic">Muslim</option>
										<option value="Others">Others</option>
									</select>
								</div>
							</div>
							<div class="col-md-4 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Phone</span
										>
									</div>
									<input
										type="text"
										class="form-control"
										v-model="form.phone"
										required
									/>
								</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Address</span
										>
									</div>
									<textarea
										rows="1"
										class="form-control"
										v-model="form.address"
										required
									></textarea>
								</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Sex</span
										>
									</div>
									<select
										name=""
										class="form-control custom-select"
										v-model="form.sex"
										required
									>
										<option value="">
											--Select Gender--
										</option>
										<option value="male">Male</option>
										<option value="female">Female</option>
									</select>
								</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>State of Origin</span
										>
									</div>
									<select
										name=""
										class="form-control custom-select"
										v-model="filters.state_id"
										@change="
											fetch_state_lga(filters.state_id)
										"
									>
										<option value="">
											--Select state--
										</option>
										<option
											v-for="(state, i) in allStates"
											:key="i"
											:value="state.id"
										>
											{{ state.stname }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-6 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>LGA of Origin</span
										>
									</div>
									<select
										name=""
										class="form-control custom-select"
										v-model="form.lga_id"
										required
									>
										<option value="">--Select lga--</option>
										<option
											v-for="(lga, i) in state_lgas"
											:key="i"
											:value="lga.id"
										>
											{{ lga.lganame }}
										</option>
									</select>
								</div>
							</div>
						</div>
					</div>
				</div>
				<h4 class="card-title mt-4">
					Professional/Occupational Information
				</h4>

				<div class="row">
					<div class="col-md-6 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Professional/Occupational Area</span
								>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.professional"
								required
							/>
						</div>
					</div>
					<div class="col-md-6 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Current Place Of Work</span
								>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.place_of_work"
								required
							/>
						</div>
					</div>
					<div class="col-md-6 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Work Place Address</span
								>
							</div>
							<textarea
								rows="1"
								class="form-control"
								v-model="form.work_address"
								required
							></textarea>
						</div>
					</div>
					<div class="col-md-6 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Work Phone Number</span
								>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="form.work_phone"
							/>
						</div>
					</div>
					<div class="col-md-6 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Work Place Email</span
								>
							</div>
							<input
								type="email"
								class="form-control"
								v-model="form.work_email"
							/>
						</div>
					</div>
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
				<button type="submit" class="btn btn-primary btn-sm">
					Edit Student Info
				</button>
			</div>
		</form>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import ImageUpload from "@/Layout/Components/ImageUpload";
export default {
	//   props: {
	//     my_modal: Object,
	//     session_id:Number
	//   },
	props: ["my_modal", "form"],
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		VueMask,
		ImageUpload,
	},
	data() {
		return {
			loading: false,
			form: {},
			classes: {},
			filters: {
				state_id: "",
			},
			state_lgas: {},
			allStates: {},
			checkboxChecked: false,
			errorMessage: {},
			checkingEmail: false,
			isExistingStudent: false,
		};
	},
	methods: {
		checkExistingStudent() {
			if (!this.form.email) {
				toastr.warning("Please enter an email address");
				return;
			}

			this.checkingEmail = true;
			this.errorMessage = {};

			axios
				.post("/ogsq/training_center/trainee/check_exist", {
					email: this.form.email,
				})
				.then((res) => {
					if (res.data.data) {
						// Populate form with existing student data
						const student = res.data.data;
						this.form.fname = student.fname || "";
						this.form.lname = student.lname || "";
						this.form.mname = student.mname || "";
						this.form.phone = student.phone || "";
						this.form.address = student.address || "";
						this.form.sex = student.sex || "";
						this.form.lga_id = student.lga_id || "";
						this.form.religion = student.religion || "";
						this.form.dob = student.dob || "";
						this.form.professional = student.professional || "";
						this.form.place_of_work = student.place_of_work || "";
						this.form.work_address = student.work_address || "";
						this.form.work_phone = student.work_phone || "";
						this.form.work_email = student.work_email || "";

						this.isExistingStudent = true;
						toastr.info(
							"Student already exists. Form populated with existing data. You can update any information if needed."
						);
					} else {
						toastr.success(
							"No existing student found with this email."
						);
						this.isExistingStudent = false;
					}
				})
				.catch((err) => {
					toastr.error("Error checking for existing student");
					this.errorMessage = err.response?.data?.errors || {};
				})
				.finally(() => {
					this.checkingEmail = false;
				});
		},
		requestLin() {
			this.$swal({
				icon: "info",
				title: "Are sure you want to update this Trainee?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					const formData = new FormData();
					for (const key in this.form) {
						formData.append(key, this.form[key]);
					}
					this.loading = true;
					axios
						.post(
							route("ogsq.training_center.client.trainee.update"),
							formData
						)
						.then((res) => {
							this.loading = false;
							toastr["success"](res.data.message, "Success");
							this.closeMe();
							this.$emit("student-added");
						})
						.catch((err) => {
							this.errorMessage = err.response.data.errors;
							// this.$swal("Error", "Network error", "error");
						})
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.loading = false;
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},
		getDataImg(data) {
			this.form.image = data;
		},
		closeMe() {
			this.my_modal.hide("edit-student");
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
		fetch_state_lga(stateId = null) {
			this.lgaLoading = true;

			const id = stateId ? stateId : this.filters.state_id;

			return axios
				.get(this.route("api.lgas", { id }))
				.then((res) => {
					this.state_lgas = res.data;
				})
				.catch(() => {
					toastr.error("Unable to fetch LGAs, try again later");
				})
				.finally(() => {
					this.lgaLoading = false;
				});
		},
	},
	mounted() {
		this.form.fname = this.form.user.fname || "";
		this.form.image = this.form.user.image || "";
		this.form.email = this.form.user.email || "";
		this.form.lname = this.form.user.lname || "";
		this.form.mname = this.form.user.mname || "";
		this.form.phone = this.form.user.phone || "";
		this.form.address = this.form.user.address || "";
		this.form.sex = this.form.user.sex || "";
		this.form.lga_id = this.form.user.lga_id || "";
		this.form.religion = this.form.user.religion || "";
		this.form.dob = this.form.user.dob || "";
		this.form.professional = this.form.professional || "";
		this.form.place_of_work = this.form.place_of_work || "";
		this.form.work_address = this.form.work_address || "";
		this.form.work_phone = this.form.work_phone || "";
		this.form.work_email = this.form.work_email || "";
		if (this.form.user.lga.state_id) {
			this.fetch_state_lga(this.form.user.lga.state_id).then(() => {
				this.$nextTick(() => {
					this.form.lga_id = Number(this.form.user.lga_id);
				});
			});
		}
		this.getAllStates();
	},
};
</script>

<style></style>
