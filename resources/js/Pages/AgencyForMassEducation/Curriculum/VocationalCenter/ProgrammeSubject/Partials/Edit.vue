<template>
	<div class="main-card card">
		<form @submit.prevent="updateSubject">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Subject name</span>
							</div>
							<input type="text" class="form-control" v-model="localSubjectData.subject_name"
								placeholder="Enter subject name">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Status</span>
							</div>
							<select v-model="localSubjectData.subject_status" class="form-control">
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
		subjectData: {
			type: Object,
			required: true,
			default: () => ({
				id: null,
				programme_id: null,
				subject_name: '',
				subject_status: 'Active'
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
			localSubjectData: this.subjectData ? { ...this.subjectData } : {
				id: null,
				programme_id: null,
				subject_name: '',
				subject_status: 'Active'
			}
		};
	},
	methods: {
		closeMe() {
			this.my_modal.hide("edit-programe-subject");
		},

		updateSubject() {
			this.loading = true;

			if (!this.localSubjectData.subject_name) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}

			// Simulate API call with timeout
			setTimeout(() => {
				const updatedSubject = {
					id: this.localSubjectData.id,
					programme_id: this.localSubjectData.programme_id,
					subject_name: this.localSubjectData.subject_name,
					subject_status: this.localSubjectData.subject_status
				};

				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-programe-subject", updatedSubject);
				this.closeMe();
				this.loading = false;
			}, 1000);
		}
	},
	watch: {
		subjectData: {
			handler(newVal) {
				this.localSubjectData = newVal ? { ...newVal } : {
					id: null,
					programme_id: null,
					subject_name: '',
					subject_status: 'Active'
				};
			},
			deep: true
		}
	},
	mounted() {
		// Initialize with prop data
		this.localSubjectData = this.subjectData ? { ...this.subjectData } : {
			id: null,
			programme_id: null,
			subject_name: '',
			subject_status: 'Active'
		};
	}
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
