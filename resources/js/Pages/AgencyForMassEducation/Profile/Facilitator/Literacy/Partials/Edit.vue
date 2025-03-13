<template>
	<div class="main-card card">
		<form @submit.prevent="updateFacilitator">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">First Name</span>
							</div>
							<input type="text" class="form-control" v-model="localFacilitatorData.head.firstName"
								placeholder="Enter first name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Middle Name</span>
							</div>
							<input type="text" class="form-control" v-model="localFacilitatorData.head.middleName"
								placeholder="Enter middle name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Last Name</span>
							</div>
							<input type="text" class="form-control" v-model="localFacilitatorData.head.lastName"
								placeholder="Enter last name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input type="email" class="form-control" v-model="localFacilitatorData.head.email"
								placeholder="Enter email">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select class="form-control" v-model="localFacilitatorData.head.gender">
								<option value="" disabled>Select Gender</option>
								<option value="male">male</option>
								<option value="female">female</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Phone Number</span>
							</div>
							<input type="tel" class="form-control" v-model="localFacilitatorData.head.phone"
								placeholder="Enter phone number">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">ID/OG Number</span>
							</div>
							<input type="text" class="form-control" v-model="localFacilitatorData.head.idNumber"
								placeholder="Enter ID/OG number">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">State of Origin</span>
							</div>
							<select class="form-control" v-model="localFacilitatorData.head.stateOfOrigin">
								<option value="" disabled>Select State</option>
								<option v-for="state in states" :key="state" :value="state">{{ state }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">LGA of Origin</span>
							</div>
							<select class="form-control" v-model="localFacilitatorData.head.lgaOfOrigin">
								<option value="" disabled>Select State</option>
								<option v-for="state in states" :key="state" :value="state">{{ state }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Image</span>
							</div>
							<input type="file" class="form-control file-input-hidden" id="facilitatorImageInput"
								@change="handleFileUpload" accept="image/*">
							<label class="form-control file-name-display" for="facilitatorImageInput">
								{{ selectedFileName || 'No file chosen' }}
							</label>
						</div>
						<div class="mt-2">
							<small class="text-muted">Only one file can be selected.</small>
							<div v-if="localFacilitatorData.head.image">
								<img :src="localFacilitatorData.head.image" alt="Facilitator Image Preview"
									style="max-width: 100px; max-height: 100px; border-radius: 50%;">
							</div>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<h6>Centre Details</h6>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Type</span>
							</div>
							<select v-model="localFacilitatorData.centre.type" class="form-control">
								<option value="" disabled>Select Type</option>
								<option value="Public">Public</option>
								<option value="Private">Private</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Local Government</span>
							</div>
							<select v-model="localFacilitatorData.centre.localGovernment" class="form-control">
								<option value="" disabled>Select Local Government</option>
								<option v-for="lg in localGovernments" :key="lg.id" :value="lg.name">
									{{ lg.name }}
								</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre Name</span>
							</div>
							<input type="text" class="form-control" v-model="localFacilitatorData.centre.name"
								placeholder="Enter vocational center name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre Logo</span>
							</div>
							<input type="file" class="form-control file-input-hidden" id="centreImageInput"
								@change="handleCentreFileUpload" accept="image/*">
							<label class="form-control file-name-display" for="centreImageInput">
								{{ selectedCentreFileName || 'No file chosen' }}
							</label>
						</div>
						<div class="mt-2">
							<small class="text-muted">Only one file can be selected.</small>
							<div v-if="localFacilitatorData.centre.image">
								<img :src="localFacilitatorData.centre.image" alt="Centre Image Preview"
									style="max-width: 100px; max-height: 100px;">
							</div>
						</div>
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
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

export default {
	props: {
		my_modal: Object,
		facilitatorData: {
			type: Object,
			required: true,
			default: () => ({
				id: null,
				head: {
					firstName: '',
					lastName: '',
					email: '',
					phone: '',
					idNumber: '',
					stateOfOrigin: '',
					image: ''
				},
				gender: '',
				centre: {
					type: '',
					localGovernment: '',
					name: '',
					image: ''
				},
				status: 'Active'
			})
		}
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			states: [
				"Abia", "Adamawa", "Akwa Ibom", "Anambra", "Bauchi", "Bayelsa", "Benue", "Borno", "Cross River",
				"Delta", "Ebonyi", "Edo", "Ekiti", "Enugu", "Gombe", "Imo", "Jigawa", "Kaduna", "Kano", "Katsina",
				"Kebbi", "Kogi", "Kwara", "Lagos", "Nasarawa", "Niger", "Ogun", "Ondo", "Osun", "Oyo", "Plateau",
				"Rivers", "Sokoto", "Taraba", "Yobe", "Zamfara"
			],
			localGovernments: [
				{ id: 1, name: "Ijebu-Ode" },
				{ id: 2, name: "Obafemi-Owode" },
				{ id: 3, name: "Abeokuta-South" }
			],
			localFacilitatorData: this.facilitatorData ? { ...this.facilitatorData } : {
				id: null,
				head: {
					firstName: '',
					lastName: '',
					email: '',
					phone: '',
					idNumber: '',
					stateOfOrigin: '',
					image: ''
				},
				gender: '',
				centre: {
					type: '',
					localGovernment: '',
					name: '',
					image: ''
				},
				status: 'Active'
			},
			selectedFile: null,
			selectedFileName: '',
			selectedCentreFile: null,
			selectedCentreFileName: ''
		};
	},
	watch: {
		facilitatorData: {
			handler(newVal) {
				this.localFacilitatorData = newVal ? { ...newVal } : {
					id: null,
					head: {
						firstName: '',
						lastName: '',
						middleName: '',
						email: '',
						phone: '',
						idNumber: '',
						gender: '',
						stateOfOrigin: '',
						lgaOfOrigin: '',
						image: ''
					},
					gender: '',
					centre: {
						type: '',
						localGovernment: '',
						name: '',
						image: ''
					},
					status: 'Active'
				};
				this.selectedFile = null;
				this.selectedFileName = '';
				this.selectedCentreFile = null;
				this.selectedCentreFileName = '';
			},
			deep: true
		}
	},
	methods: {
		handleFileUpload(event) {
			const file = event.target.files[0];
			if (file) {
				if (!file.type.startsWith('image/')) {
					toastr.error("Please select an image file", "Validation Error");
					return;
				}
				this.selectedFile = file;
				this.selectedFileName = file.name;
				this.localFacilitatorData.head.image = URL.createObjectURL(file);
			} else {
				this.selectedFileName = '';
			}
		},
		handleCentreFileUpload(event) {
			const file = event.target.files[0];
			if (file) {
				if (!file.type.startsWith('image/')) {
					toastr.error("Please select an image file", "Validation Error");
					return;
				}
				this.selectedCentreFile = file;
				this.selectedCentreFileName = file.name;
				this.localFacilitatorData.centre.image = URL.createObjectURL(file);
			} else {
				this.selectedCentreFileName = '';
			}
		},
		updateFacilitator() {
			this.loading = true;

			if (!this.localFacilitatorData.head.firstName) {
				toastr.error("Please enter facilitator first name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.head.lastName) {
				toastr.error("Please enter facilitator last name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.head.email) {
				toastr.error("Please enter facilitator email", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.head.phone) {
				toastr.error("Please enter facilitator phone", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.head.idNumber) {
				toastr.error("Please enter facilitator ID/OG number", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.head.stateOfOrigin) {
				toastr.error("Please select state of origin", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.head.image) {
				toastr.error("Please upload facilitator image", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.gender) {
				toastr.error("Please select gender", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.centre.type) {
				toastr.error("Please select centre type", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.centre.localGovernment) {
				toastr.error("Please select local government", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.centre.name) {
				toastr.error("Please enter vocational center name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localFacilitatorData.centre.image) {
				toastr.error("Please upload vocational center image", "Validation Error");
				this.loading = false;
				return;
			}

			setTimeout(() => {
				const updatedFacilitator = {
					id: this.localFacilitatorData.id,
					head: {
						firstName: this.localFacilitatorData.head.firstName,
						lastName: this.localFacilitatorData.head.lastName,
						email: this.localFacilitatorData.head.email,
						phone: this.localFacilitatorData.head.phone,
						idNumber: this.localFacilitatorData.head.idNumber,
						stateOfOrigin: this.localFacilitatorData.head.stateOfOrigin,
						image: this.localFacilitatorData.head.image || "https://via.placeholder.com/40"
					},
					gender: this.localFacilitatorData.gender,
					centre: {
						type: this.localFacilitatorData.centre.type,
						localGovernment: this.localFacilitatorData.centre.localGovernment,
						name: this.localFacilitatorData.centre.name,
						image: this.localFacilitatorData.centre.image || "https://via.placeholder.com/40"
					},
					status: this.localFacilitatorData.status
				};

				toastr.success("Facilitator updated successfully", "Success");
				this.$emit("edit-facilitator", updatedFacilitator);
				this.my_modal.hide("edit-facilitator");
				this.loading = false;

				this.selectedFile = null;
				this.selectedFileName = '';
				this.selectedCentreFile = null;
				this.selectedCentreFileName = '';

				const fileInput = this.$el.querySelectorAll('input[type="file"]');
				fileInput.forEach(input => input.value = '');
			}, 1000);
		}
	},
	beforeDestroy() {
		if (this.localFacilitatorData.head.image && this.localFacilitatorData.head.image.startsWith('blob:')) {
			URL.revokeObjectURL(this.localFacilitatorData.head.image);
		}
		if (this.localFacilitatorData.centre.image && this.localFacilitatorData.centre.image.startsWith('blob:')) {
			URL.revokeObjectURL(this.localFacilitatorData.centre.image);
		}
	}
};
</script>

<style scoped>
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
