<template>
	<div class="main-card card">
		<form @submit.prevent="updateStudent">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">First Name</span>
							</div>
							<input type="text" class="form-control" v-model="localStudentData.head.firstName"
								placeholder="Enter first name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Middle Name</span>
							</div>
							<input type="text" class="form-control" v-model="localStudentData.head.middleName"
								placeholder="Enter middle name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Last Name</span>
							</div>
							<input type="text" class="form-control" v-model="localStudentData.head.lastName"
								placeholder="Enter last name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select class="form-control" v-model="localStudentData.head.gender">
								<option value="" disabled>Select Gender</option>
								<option value="male">male</option>
								<option value="female">female</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">State of Origin</span>
							</div>
							<select class="form-control" v-model="localStudentData.head.stateOfOrigin">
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
							<select class="form-control" v-model="localStudentData.head.lgaOfOrigin">
								<option value="" disabled>Select LGA</option>
								<option v-for="state in states" :key="state" :value="state">{{ state }}</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Image</span>
							</div>
							<input type="file" class="form-control file-input-hidden" id="studentImageInput"
								@change="handleFileUpload" accept="image/*">
							<label class="form-control file-name-display" for="studentImageInput">
								{{ selectedFileName || 'No file chosen' }}
							</label>
						</div>
						<div class="mt-2">
							<small class="text-muted">Only one file can be selected.</small>
							<div v-if="localStudentData.head.image">
								<img :src="localStudentData.head.image" alt="Student Image Preview"
									style="max-width: 100px; max-height: 100px; border-radius: 50%;">
							</div>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">ID Number</span>
							</div>
							<input type="text" class="form-control" v-model="localStudentData.head.idNumber"
								placeholder="Enter ID number">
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
							<select v-model="localStudentData.centre.type" class="form-control">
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
							<select v-model="localStudentData.centre.localGovernment" class="form-control">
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
							<select v-model="localStudentData.centre.name" class="form-control">
								<option value="" disabled>Select Centre</option>
								<option v-for="centre in centres" :key="centre.id" :value="centre.name">
									{{ centre.name }}
								</option>
							</select>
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
							<div v-if="localStudentData.centre.image">
								<img :src="localStudentData.centre.image" alt="Centre Image Preview"
									style="max-width: 100px; max-height: 100px;">
							</div>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Programme</span>
							</div>
							<input type="text" class="form-control" v-model="localStudentData.programme"
								placeholder="Enter programme">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Level</span>
							</div>
							<select v-model="localStudentData.level" class="form-control">
								<option value="" disabled>Select Level</option>
								<option value="Beginner">Beginner</option>
								<option value="Intermediate">Intermediate</option>
								<option value="Advanced">Advanced</option>
							</select>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select v-model="localStudentData.gender" class="form-control">
								<option value="" disabled>Select Gender</option>
								<option value="Male">Male</option>
								<option value="Female">Female</option>
							</select>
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
		studentData: {
			type: Object,
			required: true,
			default: () => ({
				id: null,
				head: {
					firstName: '',
					middleName: '',
					lastName: '',
					gender: '',
					stateOfOrigin: '',
					lgaOfOrigin: '',
					image: '',
					idNumber: ''
				},
				gender: '',
				centre: {
					type: '',
					localGovernment: '',
					name: '',
					code: '',
					image: ''
				},
				programme: '',
				level: '',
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
			centres: [
				{ id: 1, name: "Ijebu-Ode Adult Vocational Center", code: "02519" },
				{ id: 2, name: "Obafemi-Owode Vocational Center", code: "03439" },
				{ id: 3, name: "Ilaro Community Vocational Center", code: "B3420" }
			],
			localStudentData: this.studentData ? { ...this.studentData } : {
				id: null,
				head: {
					firstName: '',
					lastName: '',
					stateOfOrigin: '',
					image: '',
					idNumber: ''
				},
				gender: '',
				centre: {
					type: '',
					localGovernment: '',
					name: '',
					code: '',
					image: ''
				},
				programme: '',
				level: '',
				status: 'Active'
			},
			selectedFile: null,
			selectedFileName: '',
			selectedCentreFile: null,
			selectedCentreFileName: ''
		};
	},
	watch: {
		studentData: {
			handler(newVal) {
				this.localStudentData = newVal ? { ...newVal } : {
					id: null,
					head: {
						firstName: '',
						lastName: '',
						stateOfOrigin: '',
						image: '',
						idNumber: ''
					},
					gender: '',
					centre: {
						type: '',
						localGovernment: '',
						name: '',
						code: '',
						image: ''
					},
					programme: '',
					level: '',
					status: 'Active'
				};
				this.selectedFile = null;
				this.selectedFileName = '';
				this.selectedCentreFile = null;
				this.selectedCentreFileName = '';
			},
			deep: true
		},
		'localStudentData.centre.name'(newVal) {
			const selectedCentre = this.centres.find(centre => centre.name === newVal);
			if (selectedCentre) {
				this.localStudentData.centre.code = selectedCentre.code;
			} else {
				this.localStudentData.centre.code = '';
			}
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
				this.localStudentData.head.image = URL.createObjectURL(file);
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
				this.localStudentData.centre.image = URL.createObjectURL(file);
			} else {
				this.selectedCentreFileName = '';
			}
		},
		updateStudent() {
			this.loading = true;

			if (!this.localStudentData.head.firstName) {
				toastr.error("Please enter student first name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.head.lastName) {
				toastr.error("Please enter student last name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.head.stateOfOrigin) {
				toastr.error("Please select state of origin", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.head.image) {
				toastr.error("Please upload student image", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.head.idNumber) {
				toastr.error("Please enter student ID number", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.centre.type) {
				toastr.error("Please select centre type", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.centre.localGovernment) {
				toastr.error("Please select local government", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.centre.name) {
				toastr.error("Please select vocational center name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.centre.image) {
				toastr.error("Please upload vocational center image", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.programme) {
				toastr.error("Please enter programme", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.level) {
				toastr.error("Please select level", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localStudentData.gender) {
				toastr.error("Please select gender", "Validation Error");
				this.loading = false;
				return;
			}

			setTimeout(() => {
				const updatedStudent = {
					id: this.localStudentData.id,
					head: {
						firstName: this.localStudentData.head.firstName,
						lastName: this.localStudentData.head.lastName,
						stateOfOrigin: this.localStudentData.head.stateOfOrigin,
						image: this.localStudentData.head.image || "https://via.placeholder.com/40",
						idNumber: this.localStudentData.head.idNumber
					},
					gender: this.localStudentData.gender,
					centre: {
						type: this.localStudentData.centre.type,
						localGovernment: this.localStudentData.centre.localGovernment,
						name: this.localStudentData.centre.name,
						code: this.localStudentData.centre.code,
						image: this.localStudentData.centre.image || "https://via.placeholder.com/40"
					},
					programme: this.localStudentData.programme,
					level: this.localStudentData.level,
					status: this.localStudentData.status
				};

				toastr.success("Student updated successfully", "Success");
				this.$emit("edit-student", updatedStudent);
				this.my_modal.hide("edit-student");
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
		if (this.localStudentData.head.image && this.localStudentData.head.image.startsWith('blob:')) {
			URL.revokeObjectURL(this.localStudentData.head.image);
		}
		if (this.localStudentData.centre.image && this.localStudentData.centre.image.startsWith('blob:')) {
			URL.revokeObjectURL(this.localStudentData.centre.image);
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
