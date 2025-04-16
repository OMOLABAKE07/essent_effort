<template>
	<div class="main-card card">
		<form @submit.prevent="addFacilitator">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre</span>
							</div>
							<select v-model="form.center_id" class="form-control">
								<option value="" disabled>Select Centre</option>
								<option v-for="center in centers" :key="center.center_id" :value="center.center_id">
									{{ center.center_name }}
								</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors.center_id">{{ errors.center_id[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">First Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.fName" placeholder="Enter first name">
						</div>
						<small class="text-danger" v-if="errors.fName">{{ errors.fName[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Middle Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.mName" placeholder="Enter middle name">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Last Name</span>
							</div>
							<input type="text" class="form-control" v-model="form.lName" placeholder="Enter last name">
						</div>
						<small class="text-danger" v-if="errors.lName">{{ errors.lName[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Email</span>
							</div>
							<input type="email" class="form-control" v-model="form.email" placeholder="Enter email">
						</div>
						<small class="text-danger" v-if="errors.email">{{ errors.email[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Phone Number</span>
							</div>
							<input type="tel" class="form-control" v-model="form.phone" v-mask="'###########'" placeholder="Enter phone number">
						</div>
						<small class="text-danger" v-if="errors.phone">{{ errors.phone[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select class="form-control" v-model="form.gender">
								<option value="" disabled>Select Gender</option>
								<option value="Male">Male</option>
								<option value="Female">Female</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors.gender">{{ errors.gender[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">ID/OG Number</span>
							</div>
							<input type="text" class="form-control" v-model="form.idNumber" placeholder="Enter ID/OG number">
						</div>
						<small class="text-danger" v-if="errors.idNumber">{{ errors.idNumber[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">State of Origin</span>
							</div>
							<select class="form-control custom-select" v-model="form.state_id" required @change="fetchLgaOrigin(form.state_id)">
								<option value="">-- choose --</option>
								<option v-for="state in states" :key="state.id" :value="state.id">
									{{ state.stname }}
								</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors.state_id">{{ errors.state_id[0] }}</small>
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
								<option v-for="lga in lgaOrigin" :key="lga.id" :value="lga.id">
									{{ lga.lganame }}
								</option>
							</select>
						</div>
						<small class="text-danger" v-if="errors.lga_id">{{ errors.lga_id[0] }}</small>
					</div>

					<div class="col-md-12 mb-3">
						<div>
							<small class="text-danger">Only one file can be selected.</small>
							<UploadPassport :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)" />
						</div>
						<small class="text-danger" v-if="errors.image">{{ errors.image[0] }}</small>
					</div>

					<div class="d-block text-right card-footer col-md-12">
						<button type="submit" class="btn btn-success">Add Facilitator</button>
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
import UploadPassport from "./UplodPassport.vue";

export default {
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		UploadPassport
	},
	props: {
		centerTypeId: {
			type: Number,
			required: true
		},
		my_modal: Object
	},
	data() {
		return {
			loading: false,
			lgaLoading: false,
			error_mssg: "",
			errors: {},
			lgaOrigin: {},
			stOrigin: "",
			form: {},
			states: {},
			centers: [],
			formTitle: "Image",
			imgType: "image/x-png,image/gif,image/jpeg",
			selectedFile: null,
			selectedFileName: '',
			selectedCentreFile: null,
			selectedCentreFileName: ''
		};
	},
	methods: {
		getImgData(data) {
			this.form.image = data;
		},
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
		async addFacilitator() {
	this.loading = true;
	this.errors = {};

	try {
		const response = await axios.post(route('ame.profile.add_facilitator'), this.form);

		toastr.success(response.data.message);
		eventBus.$emit('facilitator-added');
		this.closeMe();
	} catch (error) {
		if (error.response && error.response.status === 422) {
			this.errors = error.response.data.errors;
		} else {
			toastr.error('Something went wrong! Please try again.');
		}
	} finally {
		this.loading = false;
	}
},

		closeMe() {
            this.$bvModal.hide("add-facilitator");
        }



	},
	watch: {
		centerType: {
			immediate: true,
			handler(newCenterType) {
				if (newCenterType && newCenterType.center_type_id) {
					this.getCentersByType(newCenterType.center_type_id);
				}
			}
		}
	},

	mounted() {
		this.fetchStates();
		this.getCentersByType();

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
