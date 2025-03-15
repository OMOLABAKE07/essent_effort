<template>
	<div class="main-card card">
		<form @submit.prevent="addSubject">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Subject name</span>
							</div>
							<input type="text" class="form-control" v-model="newSubject.subject_name"
								placeholder="Input subject name here">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Select status</span>
							</div>
							<select v-model="newSubject.status" class="form-control">
								<option value="Active">Active</option>
								<option value="Inactive">Inactive</option>
							</select>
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

export default {
	props: {
		my_modal: Object,
		centerId: {
			type: Number,
			required: true,
		},
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			newSubject: {
				subject_name: '',
				status: 'Active',
				center_id: this.centerId,
			},
		};
	},
	mounted() {
		console.log('centerId prop:', this.centerId, 789765);
	},
	methods: {
		async addSubject() {
			this.loading = true;

			if (!this.newSubject.subject_name) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}
			console.log('Sending data to /ame/subjects:', JSON.stringify(this.newSubject));
			try {
				const response = await axios.post(this.route('ame.create_subject'), this.newSubject);
				toastr.success("Subject added successfully", "Success");
				this.$emit("subject_bank_created", response.data.data);
				this.my_modal.hide("add-subject-bank");

				// Reset form
				this.newSubject.subject_name = '';
				this.newSubject.status = 'Active';
			} catch (error) {
				console.error('Full error response:', error.response);
				if (error.response && error.response.data.errors) {
					const errors = error.response.data.errors;
					Object.values(errors).forEach(errorMsg => toastr.error(errorMsg[0]));
				} else {
					toastr.error("Failed to add subject", "Error");
				}
			} finally {
				this.loading = false;
			}
		},
	},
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
</style>
