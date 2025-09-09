<template>
	<div>
		<form @submit.prevent="addCenter">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="alert alert-info shadow-sm" v-if="error_mssg">
				<h4>{{ error_mssg }}</h4>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="card">

						<div class="card-body">
							<div class="alert alert-info">
								<i class="fas fa-info-circle"></i>
								<span class="text-sm text-dark">Centre Infomation</span>
							</div>
							<div class="row">
								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Centre Names</span>
										</div>
										<input type="text" class="form-control" v-model="newCentre.center_name"
											placeholder="Enter centre name" />
									</div>
									<small class="text-danger"
										v-if="errors.center_name && errors.center_name.length > 0">{{
											errors.center_name[0] }}
									</small>
								</div>

								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Type</span>
										</div>
										<select v-model="newCentre.center_type" class="form-control">
											<option value="" disabled>Select Type</option>
											<option value="public">Public</option>
											<option value="private">Private</option>
										</select>
									</div>
									<small class="text-danger"
										v-if="errors.center_type && errors.center_type.length > 0">{{
											errors.center_type[0] }}
									</small>
								</div>

								<div class="col-md-12 border-success">
									<h5>Center Logo</h5>
									<div>
										<ImageUpload @imgData="getDataImg($event)" required />
									</div>

								</div>

								<div class="col-md-12 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Managed By</span>
										</div>
										<select v-model="newCentre.managed_by" class="form-control">
											<option value="" disabled>Select Type</option>
											<option value="ngo">NGO</option>
											<option value="private_organization">Private</option>
											<option value="government">Government</option>
										</select>
									</div>
									<small class="text-danger"
										v-if="errors.managed_by && errors.managed_by.length > 0">{{
											errors?.managed_by[0] }}
									</small>
								</div>

								<div class="col-md-12 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text" v-if="lgaLoading">
												<i class="fa fa-spinner fa-pulse fa-1x"></i>
											</span>
											<span class="input-group-text" v-else>L.G.A Of Origin</span>
										</div>
										<select class="form-control custom-select" v-model="newCentre.lga_id" required>
											<option value="">-- choose --</option>
											<option v-for="lga in lgas" :key="lga.id" :value="lga.id">
												{{ lga.lganame }}
											</option>
										</select>
									</div>
									<small class="text-danger" v-if="errors.lga_id && errors.lga_id.length > 0">{{
										errors?.lga_id[0] }}
									</small>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card">
						<div class="card-body">
							<div class="alert alert-info">
								<i class="fas fa-info-circle"></i>
								<span class="text-sm text-dark">Centre Head Infomation</span>
							</div>
							<div class="row mt-1">
								<div class="col-md-12">
									<h5>Passport</h5>
									<ImageUpload @imgData="getDataImg2($event)" required />
								</div>
								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">First Name</span>
										</div>
										<input type="text" class="form-control" v-model="newCentre.head_fname"
											placeholder="Enter first name" />
									</div>
									<small class="text-danger"
										v-if="errors?.head_fname && errors.head_fname?.length > 0">{{
											errors?.head_fname[0] }}
									</small>
								</div>

								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Middle Name</span>
										</div>
										<input type="text" class="form-control" v-model="newCentre.head_mname"
											placeholder="Enter middle name" />
									</div>
								</div>

								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Last Name</span>
										</div>
										<input type="text" class="form-control" v-model="newCentre.head_lname"
											placeholder="Enter last name" />
									</div>
									<small class="text-danger"
										v-if="errors.head_lname && errors?.head_lname?.length > 0">{{
											errors?.head_lname[0] }}
									</small>
								</div>

								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Email</span>
										</div>
										<input type="email" class="form-control" v-model="newCentre.head_email"
											placeholder="Enter email" @change="checkMail()" />
									</div>
									<small class="text-danger"
										v-if="errors.head_email && errors.head_email?.length > 0">{{
											errors?.head_email[0] }}
									</small>
								</div>
								<div class="col-md-12">
									<div class="alert alert-info" v-if="check_mail2" v-show="!hideAlert">
										<span class="font-weight-bold text-danger">{{ check_mail_msg }}</span>
										<strong class="d-block">Firstname:
											{{ exist_info?.fname }}</strong>
										<strong class="d-block">Lastname:
											{{ exist_info?.lname }}</strong>
										<strong class="d-block">Middlename:
											{{ exist_info?.mname }}</strong>
										<strong class="d-block">Email:
											{{ exist_info?.email }}</strong>
										<strong class="d-block">DOB: {{ exist_info?.dob }}</strong>

										<div class="mt-1">
											<span @click="populateFields" class="w-25 btn-sm btn-success mr-2"
												style="cursor: pointer">Yes</span>
											<span class="w-25 btn-sm btn-danger" style="cursor: pointer"
												@click="hideAlert = true">No</span>
										</div>
									</div>
								</div>

								<div class="col-md-6 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Phone Number</span>
										</div>
										<input type="tel" class="form-control" v-model="newCentre.head_phone"
											v-mask="'###########'" placeholder="Enter phone number"
											@change="checkPhone()" />
									</div>
									<small class="text-danger"
										v-if="errors.head_phone && errors.head_phone?.length > 0">{{
											errors?.head_phone[0] }}
									</small>

								</div>
								<div class="col-md-12" v-if="check_mail2_phone" v-show="!hideAlertPhone">
									<div class="alert alert-info">
										<span class="font-weight-bold text-danger">{{ check_mail_msg_phone }}</span>
										<strong class="d-block">Firstname:
											{{
												exist_info?.fname
											}}</strong>
										<strong class="d-block">Lastname:
											{{
												exist_info?.lname
											}}</strong>
										<strong class="d-block">Middlename:
											{{
												exist_info?.mname
											}}</strong>
										<strong class="d-block">Email:
											{{
												exist_info?.email
											}}</strong>
										<strong class="d-block">DOB:
											{{ exist_info?.dob }}</strong>

										<div class="mt-1">
											<span @click="populateFields" class="w-25 btn-sm btn-success mr-2"
												style="cursor: pointer">Yes</span>
											<span class="w-25 btn-sm btn-danger" style="cursor: pointer"
												@click="hideAlertPhone = true">No</span>
										</div>
									</div>
								</div>
								<div class="col-md-6 mb-1">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Sex</span>
										</div>
										<select v-model="newCentre.sex" class="form-control">
											<option value="" disabled>Select Sex</option>
											<option value="male">Male</option>
											<option value="female">Female</option>
										</select>
									</div>
									<small class="text-danger" v-if="errors.sex && errors?.sex?.length > 0">{{
										errors?.sex[0] }}
									</small>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="d-block text-right card-footer col-md-12 mt-2">
				<button type="type" class="btn btn-alternate">Submit</button>
			</div>
		</form>

	</div>
</template>

<script>
import toastr from 'toastr';
import VuePerfectScrollbar from 'vue-perfect-scrollbar';
import VueElementLoading from 'vue-element-loading';
import UploadPassport from './UploadPassport.vue';
import VueMask from "v-mask";
import ImageUpload from "@/Layout/Components/ImageUpload";




export default {
	name: 'AddCentre',
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		UploadPassport,
		VueMask,
		ImageUpload
	},
	props: {
		my_modal: {
			type: Object,
			required: true,
		},
		centerTypeId: {
			type: [String, Number],
			required: true,
		},
	},
	data() {
		return {
			loading: false,
			lgas: [],
			errors: {},
			error_mssg: "",
			lgaLoading: false,
			newCentre: {
				center_name: '',
				center_type: '',
				center_logo: '',
				lga_id: '',
				managed_by: '',
				center_type_id: this.centerTypeId, // Initialize with prop
				head_fname: '',
				head_mname: '',
				head_lname: '',
				head_email: '',
				head_phone: '',
				sex: '',
				head_image: '',
			},
			formTitle: 'Logo',
			formTitle2: 'Head Image',
			imgType: 'image/x-png,image/gif,image/jpeg',
			imgType2: 'image/x-png,image/gif,image/jpeg',
			check_mail2: false,
			check_mail_msg: "",
			check_mail2_phone: false,
			check_mail_msg_phone: "",
			exist_info_phone: {},
			hideAlert: false,
			hideAlertPhone: false,
		};
	},
	methods: {
		populateFields() {
			this.newCentre.head_fname = this.exist_info.fname;
			this.newCentre.head_lname = this.exist_info.lname;
			this.newCentre.head_mname = this.exist_info.mname;
			this.newCentre.head_email = this.exist_info.email;
			this.newCentre.sex = this.exist_info.sex;
			this.newCentre.head_phone = this.exist_info.phone;
			this.hideAlert = true;
			this.hideAlertPhone = true;
		},
		checkMail() {
			if (!this.newCentre.head_email) {
				this.check_mail2 = false;
				this.hideAlert = true;
				return;
			}
			axios
				.post("/ogsq/check_train_admin_exist", {
					email: this.newCentre.head_email,
				})
				.then((res) => {
					if (res.data.status == true) {
						this.check_mail2 = true;
						this.check_mail_msg = res.data.error;
						this.exist_info = res.data.data;
					}
				})
				.catch((err) => {
					this.$swal("Error", err.response.data.message, "error");
				})
				.finally(() => {
					this.loading = false;
				});
		},
		checkPhone() {
			if (!this.newCentre.head_phone) {
				this.check_mail2_phone = false;
				this.hideAlertPhone = true;
				return;
			}
			axios
				.post("/ogsq/check_train_admin_exist_phone", {
					phone: this.newCentre.head_phone,
				})
				.then((res) => {
					if (res.data.status == true) {
						this.check_mail2_phone = true;
						this.check_mail_msg_phone = res.data.error;
						this.exist_info = res.data.data;
					}
				})
				.catch((err) => {
					this.$swal("Error", err.response.data.message, "error");
				})
				.finally(() => {
					this.loading = false;
				});
		},
		getDataImg(data) {
			this.newCentre.center_logo = data;
		},
		getDataImg2(data) {
			this.newCentre.head_image = data;
		},
		getLgas() {
			this.lgaLoading = true;
			axios
				.get('/api/moest/lgas')
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => {
					console.error('Error fetching LGAs:', err);
				})
				.finally(() => {
					this.lgaLoading = false;
				});
		},
		addCenter() {
			this.loading = true;

			axios
				.post(route('ame.center.create_centers'), this.newCentre)
				.then((res) => {
					if (res.status) {
						toastr.success('Centre added successfully', 'Success');
						this.my_modal.hide('add-new-centre');
						eventBus.$emit('new_centre_created');
					}
				})
				.catch((err) => {
					if (err.response.status >= 500) {
						this.$swal("Error", err.response.data.message, "error");
					} else {
						this.errors = err.response.data.errors;
					}
				})
				.finally(() => {
					this.loading = false;
				});
		},
	},
	mounted() {
		this.getLgas();
	},
};
</script>

<style scoped>
/* Styles remain unchanged */
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}

.input-group-text {
	background-color: #e9ecef;
	border: 1px solid #ced4da;
}

.form-control {
	border: 1px solid #ced4da;
}

h6 {
	font-weight: bold;
	margin-bottom: 10px;
}

.text-muted {
	font-size: 0.875rem;
}

.file-input-hidden {
	position: absolute;
	width: 1px;
	height: 1px;
	padding: 0;
	margin: -1px;
	overflow: hidden;
	clip: rect(0, 0, 0, 0);
	border: 0;
}

.file-name-display {
	background-color: #fff;
	color: #495057;
	border: 1px solid #ced4da;
	border-left: none;
	display: flex;
	align-items: center;
	padding: 0.375rem 0.75rem;
	font-size: 1rem;
	line-height: 1.5;
	flex: 1 1 auto;
	cursor: pointer;
	transition: background-color 0.3s;
}

.file-name-display:hover {
	background-color: #f8f9fa;
}
</style>
