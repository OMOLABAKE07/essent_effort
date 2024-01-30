<template>
	<div class="main-card card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<form @submit.prevent="requestLin" enctype="multipart/form-data">
			<div class="card-body">
        <!-- <p class="text-danger text-sm">All fields are required</p> -->
				<div class="row">
					<div class="col-md-12">
						<div class="row">
							<div class="col-md-4">
								<ImageUpload @imgData="getDataImg($event)"  class="mb-0" :prev_img="form.image"/>
                <small
                class=""
                style="display: block; color: red"
                role="alert"
                v-if="errorMessage.image"
                > Passport is required</small
              >
							</div>
							<div class="col-md-8">
								<div class="row">
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text">First Name</span>
											</div>
											<input type="text" class="form-control" v-model="form.fname" required disabled/>
                      <!-- <small
              class="mb-2"
              style="display: block; color: red"
              role="alert"
              v-if="errorMessage.image"
              >{{ errorMessage.image[0] }}</small
            > -->
										</div>
									</div>
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text">Surname</span>
											</div>
											<input type="text" class="form-control" v-model="form.lname" required disabled/>
										</div>
									</div>
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text">Middle Name</span>
											</div>
											<input type="text" class="form-control" v-model="form.mname" required  disabled/>
										</div>
									</div>
									<div class="col-md-12 mt-3">
										<div class="input-group">
											<div class="input-group-prepend">
												<span class="input-group-text">Date of birth</span>
											</div>
											<input type="date" class="form-control" v-model="form.dob" required  disabled />
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Phone</span>
									</div>
									<input type="text" class="form-control" v-mask="'###########'" v-model="form.phone"  disabled/>
								</div>
							</div>
							<div class="col-md-6 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Religion</span>
									</div>
									<select name="" class="form-control custom-select" v-model="form.religion" required  disabled>
										<option value="">--Select Religion--</option>
										<option value="Christian">Christian</option>
										<option value="Muslim">Muslim</option>
										<option value="Others">Others</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Address</span>
									</div>
									<textarea rows="1" class="form-control" v-model="form.address" required  disabled></textarea>
								</div>
							</div>
							<div class="col-md-6 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Email</span>
									</div>
									<input type="text" class="form-control" v-model="form.email"  disabled/>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Sex</span>
									</div>
									<select name="" class="form-control custom-select" v-model="form.sex" required  disabled>
										<option value="">--Select Gender--</option>
										<option value="Male">Male</option>
										<option value="Female">Female</option>
									</select>
								</div>
							</div>

							<div class="col-md-6 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text">Class</span>
									</div>
									<select class="form-control custom-select" v-model="form.class_school_id" required  disabled>
										<option value="">--select class to add--</option>
										<option v-for="cl in classes" :key="cl.id" :value="cl.id">
											{{ cl.name }} {{ cl.armname }}
										</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6 mt-3">
							  <div class="input-group">
								<div class="input-group-prepend">
								  <span class="input-group-text">State Of Birth</span>
								</div>
								<select name="" class="form-control custom-select" v-model="filters.state_id"
                                disabled
								  @change="fetch_state_lga(filters.state_id)">
								  <option value="">--Select state--</option>
								  <option v-for="(state, i) in allStates" :key="i" :value="state.id">
									{{ state.stname }}
								  </option>
								</select>
							  </div>
							</div>
							<div class="col-md-6 mt-3">
							  <div class="input-group">
								<div class="input-group-prepend">
								  <!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
								  <span class="input-group-text">LGA Of Birth</span>
								</div>
								<select name="" class="form-control custom-select" v-model="form.lga_id" required  disabled>
								  <option value="">--Select lga--</option>
								  <option v-for="(lga, i) in state_lgas" :key="i" :value="lga.id">
									{{ lga.lganame }}
								  </option>
								</select>
							  </div>
							</div>
						</div>
					</div>
				</div>
				<label class="my-3">
					<input type="checkbox" v-model="checkboxChecked" class="pt-2" /> <span class="px-1">Add Parent
						Information</span>
				</label>
				<div v-if="checkboxChecked">
					<h2> Parent's Information</h2>
					<div class="row">
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Title</span>
								</div>
								<input placeholder="Mr./Mrs./Miss/Dr./Prof. etc." type="text" class="form-control"
									v-model="form.parent_title" required  disabled/>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Relationship</span>
								</div>
								<select name="" class="form-control custom-select" required="" v-model="form.relationship"  disabled>
									<option value="">--Select Relationship--</option>
									<option value="father">Father</option>
									<option value="mother">Mother</option>
									<option value="guardian">Guardian</option>
								</select>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Surname</span>
								</div>
								<input type="text" class="form-control" v-model="form.parent_surname" required  disabled/>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">First Name</span>
								</div>
								<input type="text" class="form-control" v-model="form.parent_firstname" required  disabled/>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Other Name</span>
								</div>
								<input type="text" class="form-control" v-model="form.parent_othername" required  disabled/>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Phone</span>
								</div>
								<input type="text" class="form-control" v-model="form.parent_phone" required  disabled/>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Email</span>
								</div>
								<input type="email" class="form-control" v-model="form.parent_email"  disabled/>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Gender</span>
								</div>
								<select name="" class="form-control custom-select" required="" v-model="form.parent_gender"  disabled>
									<option value="">--Select Gender--</option>
									<option value="male">Male</option>
									<option value="female">Female</option>
								</select>
							</div>
						</div>
						<div class="col-md-6 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Occupation</span>
								</div>
								<input type="text" class="form-control" v-model="form.parent_occupation" disabled />
							</div>
						</div>
						<div class="col-md-12 my-2">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Address</span>
								</div>
								<textarea name="" id="" cols="30" rows="5" class="form-control"
									v-model="form.parent_address" required  disabled></textarea>
							</div>
						</div>
					</div>

				</div>
			</div>
			<div class="d-block text-right card-footer">
				<button type="button" class="mr-2 btn btn-link btn-sm btn-block" @click="closeMe">
					Cancel
				</button>
				<!-- <button type="submit" class="btn btn-primary btn-sm">
					Add Student
				</button> -->
			</div>
		</form>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueMask from 'v-mask';
import ImageUpload from '@/Layout/Components/ImageUpload';
export default {
	//   props: {
	//     my_modal: Object,
	//     session_id:Number
	//   },
	props: ["my_modal", "session_id","form"],
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		VueMask,
		ImageUpload
	},
	data() {
		return {
			loading: false,
            form:this.form,
			// form: {
			// 	fname: "",
			// 	lname: "",
			// 	mname: "",
			// 	phone: "",
			// 	address: "",
			// 	sex: "",
			// 	lga_id: "",
			// 	religion: "",
			// 	class_school_id: "",
			// 	session_id: "",
			// 	sch_code: "",
			// },
			classes: {},
			filters: {
				state_id: "",
			},
			sch_code: null,
			state_lgas: {},
			allStates: {},
			checkboxChecked: false,
      errorMessage: {},

		};
	},
	methods: {
		requestLin() {
			const formData = new FormData();
			for (const key in this.form) {
				formData.append(key, this.form[key]);
			}
			this.loading = true;
			axios
				.post(route("lin_manager.client.create_student"), formData)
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
		},
		getDataImg(data) {

			this.form.image = data;
		},
		getSchoolClasses() {
			var url = this.route("lin_manager.client.get_sch_class", {
				sch_code: this.$page.props.auth.school.school_code,
			});
			axios
				.get(url)
				.then((res) => {
					this.classes = res.data.data;
				})
				.catch((err) => { });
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
		this.getSchoolClasses();
		this.getAllStates();
		this.form.sch_code = this.$page.props.auth.school.school_code;
		this.form.session_id = this.session_id;
	},
};
</script>

<style></style>
