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
							<input type="text" class="form-control" v-model="facilitatorData.user.fname"
								placeholder="Enter first name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Middle Name</span>
							</div>
							<input type="text" class="form-control" v-model="facilitatorData.user.mname"
								placeholder="Enter middle name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Last Name</span>
							</div>
							<input type="text" class="form-control" v-model="facilitatorData.user.lname"
								placeholder="Enter last name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input type="email" class="form-control" v-model="facilitatorData.user.email"
								placeholder="Enter email">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select class="form-control" v-model="facilitatorData.user.sex">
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
							<input type="tel" class="form-control" v-model="facilitatorData.user.phone"
								placeholder="Enter phone number">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">ID/OG Number</span>
							</div>
							<input type="text" class="form-control" v-model="facilitatorData.user.userid"
								placeholder="Enter ID/OG number">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">State of Origin</span>
							</div>
							<select class="form-control" v-model="facilitatorData.user.lga.state.id">
    <option value="" disabled>Select State</option>
    <option v-for="state in states" :key="state.id" :value="state.id">{{ state.stname }}</option>
</select>

						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">LGA of Origin</span>
							</div>
							<select class="form-control" v-model="facilitatorData.user.lga_id">
    <option value="" disabled>Select LGA</option>
    <option v-for="lga in lgaOrigin" :key="lga.id" :value="lga.id">{{ lga.lganame }}</option>
</select>

						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Image</span>
							</div>
							<input type="file" class="form-control file-input-hidden" id="facilitatorImageInput"
    accept="image/*" @change="handleFileUpload">

<label class="form-control file-name-display" for="facilitatorImageInput">
    {{ selectedFileName || 'No file chosen' }}
</label>
						</div>
						<div class="mt-2">
							<small class="text-muted">Only one file can be selected.</small>
							<div v-if="facilitatorData.user.image">
								<img :src="facilitatorData.user.image" alt="Facilitator Image Preview"
									style="max-width: 100px; max-height: 100px; border-radius: 50%;">
							</div>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre</span>
							</div>
							<select v-model="facilitatorData.ame_center.center_id" class="form-control">
	<option value="" disabled>Select Centre</option>
	<option v-for="center in centers" :key="center.center_id" :value="center.center_id">
		{{ center.center_name }}
	</option>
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
		facilitatorData: {
            type: Object,
            default: () => ({})
        },
		centerTypeId: {
			type: Number,
			required: true
		},
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			form: { ...this.facilitatorData },
			states: {},
			centers: [],
			lgaOrigin: {},
			stOrigin: "",
			selectedFileName: this.facilitatorData.user.image,
		};
	},

	methods: {
		fetchStates() {
			axios
				.get(route("api.states"))
				.then((res) => {
					this.states = res.data;
				})
				.catch((err) => { });
		},
		fetchLgaOrigin(state_id) {
			this.lgaLoading = true;
			axios
				.get("/api/state/lgas/" + state_id)
				.then((res) => {
					this.lgaOrigin = res.data;
				})
				.catch((err) => { })
				.finally(() => {
					this.lgaLoading = false;
				});
		},
		getCentersByType() {
			this.loading = true;
			axios.get(route("ame.center.get_centers_by_centerTypes", { center_type_id: this.centerTypeId }))
				.then((res) => {
					this.centers = res.data.data || [];
				})
				.catch((error) => {
					console.error("Error fetching centers:", error);
					this.centers = [];
				})
				.finally(() => {
					this.loading = false;
				});

		},
		handleFileUpload(event) {
        const file = event.target.files[0];
        if (file) {
            this.selectedFileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.facilitatorData.user.image = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    },
	closeMe() {
            this.$bvModal.hide("edit-facilitator");
        },

	updateFacilitator() {
    this.loading = true;
    axios.post(route('ame.profile.update_facilitator', this.facilitatorData.user.id), this.facilitatorData)
        .then(response => {
            toastr.success("Facilitator updated successfully");
            eventBus.$emit('faciliator-updated');
			this.closeMe();
        })
        .catch(error => {
            console.error("Error updating facilitator:", error);
            toastr.error("Failed to update facilitator");
        })
        .finally(() => {
            this.loading = false;
        });
}

	},
	watch: {
		'facilitatorData.user.state_id': function (newStateId) {
        if (newStateId) {
            this.fetchLgaOrigin(newStateId);
        }
    },
    facilitatorData: {
		handler(newVal) {
			if (newVal.user && newVal.user.lga && newVal.user.lga.state) {
				this.facilitatorData.user.state_id = newVal.user.lga.state.id;
				this.fetchLgaOrigin(newVal.user.lga.state.id); // Load LGAs for this state
			}
			if (newVal.user && newVal.user.lga) {
				this.facilitatorData.user.lga_id = newVal.user.lga.id;
			}
		},
		deep: true,
		immediate: true
	}
},

	mounted() {
		this.fetchStates();
		this.getCentersByType();
    console.log("Facilitator Data:", this.facilitatorData);
    if (this.facilitatorData.user && this.facilitatorData.user.state_id) {
        this.fetchLgaOrigin(this.facilitatorData.user.state_id);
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
