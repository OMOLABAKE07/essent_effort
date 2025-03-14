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
							<input type="text" class="form-control" v-model="studentData.user.fname"
								placeholder="Enter first name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Middle Name</span>
							</div>
							<input type="text" class="form-control" v-model="studentData.user.mname"
								placeholder="Enter middle name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Last Name</span>
							</div>
							<input type="text" class="form-control" v-model="studentData.user.lname"
								placeholder="Enter last name">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Gender</span>
							</div>
							<select class="form-control" v-model="studentData.user.sex">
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
							<select class="form-control" v-model="studentData.user.lga.state.id">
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
							<select class="form-control" v-model="studentData.user.lga_id">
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
							<input type="file" class="form-control file-input-hidden" id="studentImageInput"
    accept="image/*" @change="handleFileUpload">

<label class="form-control file-name-display" for="studentImageInput">
    {{ selectedFileName || 'No file chosen' }}
</label>
						</div>
						<div class="mt-2">
							<small class="text-muted">Only one file can be selected.</small>
							<div v-if="studentData.user.image">
								<img :src="studentData.user.image" alt="Student Image Preview"
									style="max-width: 100px; max-height: 100px; border-radius: 50%;">
							</div>
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">ID Number</span>
							</div>
							<input type="text" class="form-control" v-model="studentData.user.userid"
								placeholder="Enter ID number">
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Centre</span>
							</div>
							<select v-model="studentData.ame_center.center_id" class="form-control">
	<option value="" disabled>Select Centre</option>
	<option v-for="center in centers" :key="center.center_id" :value="center.center_id">
		{{ center.center_name }}
	</option>
</select>

						</div>
					</div>
					<div class="col-md-12 mb-3">
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text">Programme</span>
        </div>
        <select v-model="studentData.ame_programme.ame_programme_id" class="form-control"
    @change="loadLevels(studentData.ame_programme.ame_programme_id)">
            <option value="">--- choose ---</option>
            <option v-for="programme in programmes" :key="programme.ame_programme_id"
                :value="programme.ame_programme_id">
                {{ programme.ame_programme_name }}
            </option>
        </select>
    </div>
</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Level</span>
							</div>
							<select v-model="studentData.level" class="form-control">
    <option value="">Select Level</option>
    <option v-for="level in ameLevels" :key="level" :value="level">
        {{ level }}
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
		studentData: {
			type: Object,
			required: true,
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
			form: { ...this.studentData },
			states: {},
			centers: [],
			lgaOrigin: {},
			stOrigin: "",
			selectedFileName: this.studentData.user.image,
			programmes: [],
			ameLevels: [],

		};
	},
	watch: {
    'studentData.user.state_id': function (newStateId) {
        if (newStateId) {
            this.fetchLgaOrigin(newStateId);
        }
    },

   'studentData.ame_programme.ame_programme_id': function (newProgrammeId) {
        if (newProgrammeId) {
            this.loadLevels(newProgrammeId);
			this.studentData.level = '';
        }
    },

    studentData: {
        handler(newVal) {
            if (newVal.user && newVal.user.lga && newVal.user.lga.state) {
                this.studentData.user.state_id = newVal.user.lga.state.id;
                this.fetchLgaOrigin(newVal.user.lga.state.id);
            }
            if (newVal.user && newVal.user.lga) {
                this.studentData.user.lga_id = newVal.user.lga.id;
            }
        },
        deep: true,
        immediate: true
    }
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
		async fetchProgrammes() {
    if (!this.centerTypeId) return;

    this.loading = true;
    try {
        const response = await axios.get(this.route('ame.profile.programmes_by_center_type'), {
            params: { center_type_id: this.centerTypeId }
        });

        this.programmes = response.data.data || [];
    } catch (error) {
        console.error('Error fetching programmes:', error);
        toastr.error("Failed to load programmes");
    } finally {
        this.loading = false;
    }
},

async loadProgrammeLevels(ameProgramId) {
    if (!ameProgramId || !this.centerTypeId) return;

    this.loading = true;
    try {
        const response = await axios.get(this.route('ame.profile.levels_by_program'), {
            params: {
				// ameProgramId
				// this.studentData.ame_programme?.ame_programme_id
                ame_program_id: ameProgramId,
                center_type_id: this.studentData.ame_programme?.center_type_id,
            }
        });

        this.ameLevels = response.data.ame_levels || []; // Extract from ame_levels
    } catch (error) {
        console.error('Error fetching levels:', error);
        toastr.error("Failed to load levels");
    } finally {
        this.loading = false;
    }
},

loadLevels() {
    if (this.studentData.ame_center?.ame_programme?.id) {
        try {
            this.ameLevels = JSON.parse(this.studentData.ame_center.ame_programme.ame_levels);
            if (this.ameLevels.length === 1) {
                this.studentData.ame_center.level = this.ameLevels[0];
            }
        } catch (error) {
            console.error("Error parsing ame_levels JSON:", error);
            this.ameLevels = [];
        }
    }
},



		handleFileUpload(event) {
        const file = event.target.files[0];
        if (file) {
            this.selectedFileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.studentData.user.image = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    },
	closeMe() {
            this.$bvModal.hide("edit-student");
        },

	updateStudent() {
    this.loading = true;
	console.log(this.studentData)
    axios.post(route('ame.profile.update_student'), {studentData:this.studentData})
        .then(response => {
            toastr.success("Student updated successfully");
            eventBus.$emit('student-updated');
            this.closeMe();
        })
        .catch(error => {
            console.error("Error updating student:", error);
            toastr.error("Failed to update student");
        })
        .finally(() => {
            this.loading = false;
        });
}

	},

mounted() {
		this.fetchStates();
		this.getCentersByType();
		this.fetchProgrammes()
		if(this.studentData.ame_programme?.ame_programme_id) {
			this.loadProgrammeLevels(this.studentData.ame_programme?.ame_programme_id)
		}
    console.log("Student Data:", this.studentData);
    if (this.studentData.user && this.studentData.user.state_id) {
        this.fetchLgaOrigin(this.studentData.user.state_id);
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
