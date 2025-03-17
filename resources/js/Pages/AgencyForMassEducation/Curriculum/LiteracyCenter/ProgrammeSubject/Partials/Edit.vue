<template>
	<div class="main-card card">
		<form @submit.prevent="updateSubject">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">Subject name</span></div>
							<input type="text" class="form-control" v-model="localSubjectData.subject_name"
								placeholder="Enter subject name" disabled />
						</div>
					</div>
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">Status</span></div>
							<select v-model="localSubjectData.status" class="form-control">
								<option value="Active">Active</option>
								<option value="Inactive">Inactive</option>
							</select>
						</div>
					</div>
					<div class="d-block text-right card-footer col-md-12">
						<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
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
		subjectData: { type: Object, required: true },
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			localSubjectData: { ...this.subjectData },
		};
	},
	methods: {
		closeMe() {
			this.my_modal.hide("edit-programme-subject"); // Match modal ID in Index.vue
		},
		async updateSubject() {
			this.loading = true;

			if (!this.localSubjectData.subject_name) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}

			try {
				const response = await axios.put(this.route('ame.update_programme_subject', this.localSubjectData.id), {
					status: this.localSubjectData.status,
				});
				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-subject", response.data.data);
				this.closeMe();
			} catch (error) {
				toastr.error(error.response?.data?.message || "Failed to update subject", "Error");
			} finally {
				this.loading = false;
			}
		},
	},
	watch: {
		subjectData: {
			handler(newVal) {
				this.localSubjectData = { ...newVal };
			},
			deep: true,
		},
	},
	mounted() {
		this.localSubjectData = { ...this.subjectData };
	},
};
</script>

<style scoped>
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}

.input-group-text {
	background-color: #f8f9fa;
	border: 1px solid #ced4da;
}

.form-control {
	border: 1px solid #ced4da;
}
</style>
