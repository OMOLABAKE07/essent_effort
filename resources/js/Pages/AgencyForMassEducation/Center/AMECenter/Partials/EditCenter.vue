<template>
	<div class="main-card card">
		<form @submit.prevent="editCenter">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="alert alert-info shadow-sm" v-if="error_mssg">
					<h4>{{ error_mssg }}</h4>
				</div>
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.center_name"
								placeholder="Enter centre name" />
						</div>
						<small class="text-danger" v-if="errors?.center_name && errors?.center_name?.length > 0">{{
							errors?.center_name[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Type</span>
							</div>
							<select v-model="form.center_type" class="form-control">
								<option value="" disabled>Select Type</option>
								<option value="public">Public</option>
								<option value="private">Private</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors?.center_type && errors?.center_type?.length > 0">{{
							errors?.center_type[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Status</span>
							</div>
							<select v-model="form.status" class="form-control">
								<option value="" disabled>Select Status</option>
								<option value="active">Active</option>
								<option value="inactive">Inactive</option>
							</select>
						</div>
					</div>

					<div class="col-md-12">
						<h5>Center Logo</h5>
						<div class="mb-3">
							<!-- <img
				  v-if="form.center_logo"
				  :src="form.center_logo"
				  style="max-width: 100%; max-height: 170px"
				/>
			  </div>
			  <UploadPassport :formTitle="formTitle" :imgType="imgType" @imgData="getImgData" /> -->
							<ImageUpload :prev_img="form.center_logo" @imgData="getDataImg($event)" />
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Managed By</span>
							</div>
							<select v-model="form.managed_by" class="form-control">
								<option value="" disabled>Select Type</option>
								<option value="ngo">NGO</option>
								<option value="private_organization">Private</option>
								<option value="government">Government</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors?.managed_by && errors?.managed_by?.length > 0">{{
							errors?.managed_by[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text" v-if="lgaLoading">
									<i class="fa fa-spinner fa-pulse fa-1x"></i>
								</span>
								<span class="input-group-text" v-else>L.G.A Of Origin</span>
							</div>
							<select class="form-control custom-select" v-model="form.lga_id" required>
								<option value="">-- choose --</option>
								<option v-for="lga in lgas" :key="lga.id" :value="lga.id">
									{{ lga.lganame }}
								</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors?.lga_id && errors?.lga_id?.length > 0">{{
							errors?.lga_id[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<h6>Centre Head Details</h6>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">First Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.head_fname"
								placeholder="Enter first name" />
						</div>
						<small class="text-danger" v-if="errors?.head_fname && errors?.head_fname?.length > 0">{{
							errors?.head_fname[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Middle Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.head_mname"
								placeholder="Enter middle name" />
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Last Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.head_lname"
								placeholder="Enter last name" />
						</div>
						<small class="text-danger" v-if="errors?.head_lname && errors?.head_lname?.length > 0">{{
							errors?.head_lname[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input type="email" class="form-control" v-model="form.head_email"
								placeholder="Enter email" />
						</div>
						<small class="text-danger" v-if="errors?.head_email && errors?.head_email?.length > 0">{{
							errors?.head_email[0] }}
						</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Phone Number</span>
							</div>
							<input type="tel" class="form-control" v-model="form.head_phone" v-mask="'###########'"
								placeholder="Enter phone number" />
						</div>
						<small class="text-danger" v-if="errors?.head_phone && errors?.head_phone?.length > 0">{{
							errors?.head_phone[0] }}
						</small>
					</div>

					<div class="col-md-12">
						<div class="mb-3">
							<!-- <img
				  v-if="form.head_image"
				  :src="form.head_image"
				  style="max-width: 100%; max-height: 170px"
				/> -->
							<ImageUpload :prev_img="form.head_image" @imgData="getDataImg2($event)" />
						</div>
						<!-- <UploadPassport :formTitle="formTitle2" :imgType="imgType2" @imgData="getImgData2" /> -->
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Sex</span>
							</div>
							<select v-model="form.sex" class="form-control">
								<option value="" disabled>Select Sex</option>
								<option value="male">Male</option>
								<option value="female">Female</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors?.sex && errors?.sex?.length > 0">{{
							errors?.sex[0] }}
						</small>
					</div>

					<div class="d-block text-right card-footer col-md-12">
						<button type="submit" class="btn btn-success">Update</button>
					</div>
				</div>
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
	name: 'EditCentre',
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
		centreData: {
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
			form: {
				center_name: '',
				center_type: '',
				center_logo: '',
				status: '',
				lga_id: '',
				managed_by: '',
				center_type_id: this.centerTypeId,
				head_fname: '',
				head_mname: '',
				head_lname: '',
				head_email: '',
				head_phone: '',
				sex: '',
				head_image: '',
				center_id: null,
				user_id: null, // Initialize as null, set in mounted
			},
			formTitle: 'Logo',
			formTitle2: 'Head Image',
			imgType: 'image/x-png,image/gif,image/jpeg',
			imgType2: 'image/x-png,image/gif,image/jpeg',
		};
	},
	methods: {
		getDataImg(data) {
			this.form.center_logo = data;
		},
		getDataImg2(data) {
			this.form.head_image = data;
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
		editCenter() {
			this.loading = true;
			// const formData = new FormData();
			// formData.append('center_name', this.form.center_name || '');
			// formData.append('center_type', this.form.center_type || '');
			// formData.append('managed_by', this.form.managed_by || '');
			// formData.append('center_logo', this.form.center_logo || '');
			// formData.append('status', this.form.status || '');
			// formData.append('lga_id', this.form.lga_id || '');
			// formData.append('center_type_id', this.centerTypeId || '');
			// formData.append('head_fname', this.form.head_fname || '');
			// formData.append('head_mname', this.form.head_mname || '');
			// formData.append('head_lname', this.form.head_lname || '');
			// formData.append('head_email', this.form.head_email || '');
			// formData.append('head_phone', this.form.head_phone || '');
			// formData.append('head_image', this.form.head_image || '');
			// formData.append('sex', this.form.sex || '');
			// formData.append('user[id]', this.form.user_id || '');

			axios
				.post(route('ame.center.edit_center', this.form.center_id), this.form)
				.then((res) => {
					if (res.status) {
						toastr.success('Centre updated successfully', 'Success');
						this.my_modal.hide('edit-centre');
						eventBus.$emit('centre_updated');
					}
				})
				.catch((error) => {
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
		if (this.centreData) {
			this.form.center_name = this.centreData?.center_name || '';
			this.form.center_type = this.centreData?.center_type || '';
			this.form.center_logo = this.centreData.center_logo || '';
			this.form.status = this.centreData.status || '';
			this.form.lga_id = this.centreData?.lga_id || '';
			this.form.managed_by = this.centreData?.managed_by.toLowerCase() || '';
			this.form.center_type_id = this.centerTypeId;
			this.form.head_fname = this.centreData.user?.fname || '';
			this.form.head_mname = this.centreData.user?.mname || '';
			this.form.head_lname = this.centreData.user?.lname || '';
			this.form.head_email = this.centreData.user?.email || '';
			this.form.head_phone = this.centreData.user?.phone || '';
			this.form.sex = this.centreData.user?.sex || '';
			this.form.head_image = this.centreData.user?.image || '';
			this.form.center_id = this.centreData.center_id || null;
			this.form.user_id = this.centreData.user?.id || null; // Set user_id here
		}
		this.getLgas();
	},
};
</script>

<style scoped>
/* Styles unchanged */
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
