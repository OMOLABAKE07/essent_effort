<template>
	<div class="main-card card">
		<form @submit.prevent="addCentre">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre Name</span>
							</div>
							<input type="text" class="form-control" v-model="newCentre.name"
								placeholder="Enter centre name">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Type</span>
							</div>
							<select v-model="newCentre.type" class="form-control">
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
						<!-- Display a note and preview if a file is selected -->
						<div class="mt-2">
							<div v-if="newCentre.image">
								<!-- <img :src="newCentre.image" alt="Centre Logo Preview"
									style="max-width: 100px; max-height: 100px;"> -->
                  					<ImageUpload @imgData="getDataImg($event)" required />
							</div>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Managed By</span>
							</div>
							<select v-model="newCentre.managedBy" class="form-control">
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
							<select class="form-control" v-model="newCentre.localGovernment">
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
							<input type="text" class="form-control" v-model="newCentre.head.name"
								placeholder="Enter head of centre name">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input type="email" class="form-control" v-model="newCentre.head.email"
								placeholder="Enter head of centre email">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Phone Number</span>
							</div>
							<input type="tel" class="form-control" v-model="newCentre.head.phone"
								placeholder="Enter head of centre phone number">
						</div>
					</div>

					<div class="d-block text-right card-footer col-md-12">
						<button type="submit" class="btn btn-success">Add</button>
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
import ImageUpload from "@/Layout/Components/ImageUpload";

export default {
	props: {
		my_modal: Object
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		ImageUpload
	},
	data() {
		return {
			loading: false,
			localGovernments: [
				{ id: 1, name: "Ijebu-Ode" },
				{ id: 2, name: "Obafemi-Owode" },
				{ id: 3, name: "Abeokuta-South" }
			],
			newCentre: {
				name: '',
				type: '',
				image: '', // Will store the preview URL or uploaded URL
				managedBy: '',
				localGovernment: '',
				head: {
					name: '',
					email: '',
					phone: ''
				},
				status: 'Active' // Default status
			},
			selectedFile: null, // Store the selected file temporarily
			selectedFileName: '' // Store the name of the selected file for display
		};
	},
	methods: {
	 getDataImg(data) {
      this.newCentre.image = data;
    },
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
				this.newCentre.image = URL.createObjectURL(file);
			} else {
				this.selectedFileName = ''; // Reset the file name if no file is selected
			}
		},

		addCentre() {
			this.loading = true;

			// Validation
			if (!this.newCentre.name) {
				toastr.error("Please enter a centre name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.type) {
				toastr.error("Please select a centre type", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.image) {
				toastr.error("Please upload a centre logo", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.managedBy) {
				toastr.error("Please select who manages the centre", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.localGovernment) {
				toastr.error("Please select a local government", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.head.name) {
				toastr.error("Please enter the head of centre name", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.head.email) {
				toastr.error("Please enter the head of centre email", "Validation Error");
				this.loading = false;
				return;
			}
			if (!this.newCentre.head.phone) {
				toastr.error("Please enter the head of centre phone number", "Validation Error");
				this.loading = false;
				return;
			}

			// Simulate API call with timeout
			setTimeout(() => {
				// In a real application, you would upload the file to a server here
				// For simulation, we'll use the preview URL or a placeholder
				const imageUrl = this.newCentre.image || "https://via.placeholder.com/40";

				const newCentre = {
					id: Date.now(), // Generate a unique ID
					name: this.newCentre.name,
					type: this.newCentre.type,
					image: imageUrl,
					managedBy: this.newCentre.managedBy,
					localGovernment: this.newCentre.localGovernment,
					head: {
						name: this.newCentre.head.name,
						email: this.newCentre.head.email,
						phone: this.newCentre.head.phone,
						image: "https://via.placeholder.com/40" // Default image for head
					},
					status: this.newCentre.status
				};

				toastr.success("Centre added successfully", "Success");
				this.$emit("centre_created", newCentre);
				this.my_modal.hide("add-centre");

				// Reset form
				this.newCentre.name = '';
				this.newCentre.type = '';
				this.newCentre.image = '';
				this.newCentre.managedBy = '';
				this.newCentre.localGovernment = '';
				this.newCentre.head.name = '';
				this.newCentre.head.email = '';
				this.newCentre.head.phone = '';
				this.newCentre.status = 'Active';
				this.selectedFile = null;
				this.selectedFileName = ''; // Reset the file name display
				this.loading = false;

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
		if (this.newCentre.image && this.newCentre.image.startsWith('blob:')) {
			URL.revokeObjectURL(this.newCentre.image);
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
