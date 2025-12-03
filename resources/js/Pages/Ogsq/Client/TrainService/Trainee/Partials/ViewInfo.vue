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
												disabled
											/>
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
												disabled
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
												disabled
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
												disabled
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
										disabled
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
										disabled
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
										disabled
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
										disabled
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
										disabled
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
										disabled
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
										disabled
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
								disabled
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
								disabled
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
								disabled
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
								disabled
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
								disabled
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
	props: ["my_modal", "session_id", "form"],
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
		};
	},
	methods: {
		getDataImg(data) {
			this.form.image = data;
		},
		closeMe() {
			this.my_modal.hide("view-student");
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
		fetch_state_lga() {
			this.lgaLoading = true;
			axios
				.get(this.route("api.lgas", { id: this.filters.state_id }))
				.then((res) => {
					this.state_lgas = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch lga, try again later");
				})
				.finally(() => (this.lgaLoading = false));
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
