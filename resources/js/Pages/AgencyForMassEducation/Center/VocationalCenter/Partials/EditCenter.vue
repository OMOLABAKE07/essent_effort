<template>
	<div class="main-card card">
		<form @submit.prevent="updateCentre">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre Name</span>
							</div>
							<input type="text" class="form-control" v-model="localCentreData.name"
								placeholder="Enter centre name">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Type</span>
							</div>
							<select v-model="localCentreData.type" class="form-control">
								<option value="" disabled>Select Type</option>
								<option value="Public">Public</option>
								<option value="Private">Private</option>
							</select>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre Logo</span>
							</div>
							<input type="file" class="form-control file-input-hidden" id="centreLogoInput"
								@change="handleFileUpload" accept="image/*">
							<label class="form-control file-name-display" for="centreLogoInput">
								{{ selectedFileName || 'No file chosen' }}
							</label>
						</div>
						<!-- Display a note and preview -->
						<div class="mt-2">
							<small class="text-muted">Only one file can be selected.</small>
							<div v-if="localCentreData.image">
								<img :src="localCentreData.image" alt="Centre Logo Preview"
									style="max-width: 100px; max-height: 100px;">
							</div>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Managed By</span>
							</div>
							<select v-model="localCentreData.managedBy" class="form-control">
								<option value="" disabled>Select Managed By</option>
								<option value="NGO">NGO</option>
								<option value="Private Organisation">Private Organisation</option>
								<option value="Government">Government</option>
							</select>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Local Government</span>
							</div>
							<select class="form-control" v-model="localCentreData.localGovernment">
								<option value="" disabled>Select Local Government</option>
								<option v-for="lg in localGovernments" :key="lg.id" :value="lg.name">
									{{ lg.name }}
								</option>
							</select>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<h6>Centre Head Details</h6>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Name</span>
							</div>
							<input type="text" class="form-control" v-model="localCentreData.head.name"
								placeholder="Enter head of centre name">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input type="email" class="form-control" v-model="localCentreData.head.email"
								placeholder="Enter head of centre email">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Phone Number</span>
							</div>
							<input type="tel" class="form-control" v-model="localCentreData.head.phone"
								placeholder="Enter head of centre phone number">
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
		centreData: {
			type: Object,
			required: true,
			default: () => ({
				id: null,
				name: '',
				type: '',
				image: '',
				managedBy: '',
				localGovernment: '',
				head: {
					name: '',
					email: '',
					phone: '',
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
			localGovernments: [
				{ id: 1, name: "Ijebu-Ode" },
				{ id: 2, name: "Obafemi-Owode" },
				{ id: 3, name: "Abeokuta-South" }
			],
			localCentreData: this.centreData ? { ...this.centreData } : {
				id: null,
				name: '',
				type: '',
				image: '',
				managedBy: '',
				localGovernment: '',
				head: {
					name: '',
					email: '',
					phone: '',
					image: ''
				},
				status: 'Active'
			},
			selectedFile: null, // Store the selected file temporarily
			selectedFileName: '' // Store the name of the selected file for display
		};
	},
	watch: {
		centreData: {
			handler(newVal) {
				this.localCentreData = newVal ? { ...newVal } : {
					id: null,
					name: '',
					type: '',
					image: '',
					managedBy: '',
					localGovernment: '',
					head: {
						name: '',
						email: '',
						phone: '',
						image: ''
					},
					status: 'Active'
				};
				// Reset file-related fields since we're editing
				this.selectedFile = null;
				this.selectedFileName = '';
			},
			deep: true
		}
	},
	methods: {
		handleFileUpload(event) {
			const file = event.target.files[0]; // Only take the first file (single file selection)
			if (file) {
				// Validate file type (optional)
				if (!file.type.startsWith('image/')) {
					toastr.error("Please select an image file", "Validation Error");
					return;
				}

				// Store the file for potential upload
				this.selectedFile = file;
				this.selectedFileName = file.name; // Store the file name for display

				// Create a preview URL for the image
				this.localCentreData.image = URL.createObjectURL(file);
			} else {
				this.selectedFileName = ''; // Reset the file name if no file is selected
			}
		},

		updateCentre() {
			this.loading = true;

			// Validation
			if (!this.localCentreData.name) {
				toastr.error("Please enter a centre name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.type) {
				toastr.error("Please select a centre type", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.image) {
				toastr.error("Please upload a centre logo", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.managedBy) {
				toastr.error("Please select who manages the centre", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.localGovernment) {
				toastr.error("Please select a local government", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.head.name) {
				toastr.error("Please enter the head of centre name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.head.email) {
				toastr.error("Please enter the head of centre email", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.localCentreData.head.phone) {
				toastr.error("Please enter the head of centre phone number", "Validation Error");
				this.loading = false;
				return;
			}

			// Simulate API call with timeout
			setTimeout(() => {
				// In a real application, you would upload the file to a server if a new file was selected
				const imageUrl = this.localCentreData.image || "https://via.placeholder.com/40";

				const updatedCentre = {
					id: this.localCentreData.id,
					name: this.localCentreData.name,
					type: this.localCentreData.type,
					image: imageUrl,
					managedBy: this.localCentreData.managedBy,
					localGovernment: this.localCentreData.localGovernment,
					head: {
						name: this.localCentreData.head.name,
						email: this.localCentreData.head.email,
						phone: this.localCentreData.head.phone,
						image: this.localCentreData.head.image || "https://via.placeholder.com/40"
					},
					status: this.localCentreData.status
				};

				toastr.success("Centre updated successfully", "Success");
				this.$emit("edit-vocational-centre", updatedCentre);
				this.my_modal.hide("edit-vocational-centre");
				this.loading = false;

				// Reset file-related fields
				this.selectedFile = null;
				this.selectedFileName = '';

				// Clear the file input
				const fileInput = this.$el.querySelector('input[type="file"]');
				if (fileInput) {
					fileInput.value = '';
				}
			}, 1000);
		}
	},
	beforeDestroy() {
		// Clean up the object URL to prevent memory leaks
		if (this.localCentreData.image && this.localCentreData.image.startsWith('blob:')) {
			URL.revokeObjectURL(this.localCentreData.image);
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

/* Hide the default file input */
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

/* Style the file name display area */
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
