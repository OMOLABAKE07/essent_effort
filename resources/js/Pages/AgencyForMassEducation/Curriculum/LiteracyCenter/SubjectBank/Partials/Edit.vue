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
			localSessionData: { ...this.sessionData },
			isProgrammeSubject: false,
		};
	},
	methods: {
		closeMe() {
			this.my_modal.hide(this.isProgrammeSubject ? "edit-programme-subject" : "edit-subject");
		},

		async updateSession() {
			this.loading = true;

			if (!this.localSessionData.subject_name) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}

			try {
				let response;
				if (this.isProgrammeSubject) {
					// Update Programme Subject (only status)
					response = await axios.put(this.route('ame.update-programme-subject', this.localSessionData.id), {
						status: this.localSessionData.subject_status,
					});
				} else {
					// Update Subject Bank (name, status, center_id)
					response = await axios.put(this.route('ame.update-subject', this.localSessionData.id), {
						subject_name: this.localSessionData.subject_name,
						status: this.localSessionData.subject_status,
						center_id: this.centerId,
					});
				}

				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-subject", response.data.data);
				this.closeMe();
			} catch (error) {
				console.error('Error updating subject:', error);
				toastr.error("Failed to update subject", "Error");
			} finally {
				this.loading = false;
			}
		},
	},
	watch: {
		sessionData: {
			handler(newVal) {
				this.localSessionData = { ...newVal };
				this.isProgrammeSubject = !!newVal.programme_id; // Detect if it's a Programme Subject
			},
			deep: true,
		},
	},
	mounted() {
		this.localSessionData = { ...this.sessionData };
		this.isProgrammeSubject = !!this.sessionData.programme_id;
	}
};
</script>

<style scoped>
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}
</style>
