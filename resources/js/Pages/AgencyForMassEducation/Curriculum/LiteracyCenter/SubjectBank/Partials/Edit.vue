<template>
	<div class="main-card card">
		<form @submit.prevent="updateSession">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">Subject name</span></div>
							<input type="text" class="form-control" v-model="localSubjectData.subject_name"
								placeholder="Input subject name here" :disabled="isProgrammeSubject" />
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">Select status</span></div>
							<select v-model="localSubjectData.status" class="form-control">
								<option value="Active">Active</option>
								<option value="Inactive">Inactive</option>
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
		subjectData: {
			type: Object,
			required: true
		},
		centerId: {
			type: Number,
			default: null
		},
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			localSubjectData: { ...this.subjectData },
			isProgrammeSubject: false,
		};
	},
	methods: {
		closeMe() {
			this.my_modal.hide(this.isProgrammeSubject ? "edit-programme-subject" : "edit-subject");
		},
		async updateSession() {
			this.loading = true;

			if (!this.localSubjectData.subject_name) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}

			try {
				let response;
				if (this.isProgrammeSubject) {
					response = await axios.put(this.route('ame.update_programme_subject', this.localSubjectData.id), {
						status: this.localSubjectData.status,
					});
				} else {
					response = await axios.put(this.route('ame.update_subject', this.localSubjectData.subject_id), {
						subject_name: this.localSubjectData.subject_name,
						status: this.localSubjectData.status,
						center_id: this.centerId,
					});
				}

				console.log('Update response:', response.data); // Debug
				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-subject", response.data.data);
				this.closeMe();
			} catch (error) {
				console.error('Error updating subject:', error.response || error);
				toastr.error(error.response?.data?.message || "Failed to update subject", "Error");
				return; // Prevent further execution on error
			} finally {
				this.loading = false;
			}
		},
	},
	watch: {
		subjectData: {
			handler(newVal) {
				this.localSubjectData = { ...newVal };
				this.isProgrammeSubject = !!newVal.ame_programme_id;
			},
			deep: true,
		},
	},
	mounted() {
		this.localSubjectData = { ...this.subjectData };
		this.isProgrammeSubject = !!this.subjectData.ame_programme_id;
	},
};
</script>

<style scoped>
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}
</style>
