<template>
	<div class="main-card card">
		<form @submit.prevent="updateSession">
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Subject name</span>
							</div>
							<input type="text" class="form-control" v-model="localSessionData.subject_name"
								placeholder="input subject name here">
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Select status</span>
							</div>
							<select v-model="localSessionData.subject_status" class="form-control">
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
		sessionData: {
			type: Object,
			required: true,
			default: () => ({
				id: null,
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
			localSessionData: this.sessionData ? { ...this.sessionData } : {
				id: null,
				subject_name: '',
				subject_status: 'Active'
			}
		};
	},
	methods: {
		closeMe() {
			this.my_modal.hide("edit-subject");
		},

		updateSession() {
			this.loading = true;

			if (!this.localSessionData.subject_name) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}

			// Simulate API call with timeout
			setTimeout(() => {
				const updatedSession = {
					id: this.localSessionData.id,
					subject_name: this.localSessionData.subject_name,
					subject_status: this.localSessionData.subject_status,
				};

				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-subject", updatedSession);
				this.closeMe();
				this.loading = false;
			}, 1000);
		}
	},
	watch: {
		sessionData: {
			handler(newVal) {
				this.localSessionData = newVal ? { ...newVal } : {
					id: null,
					subject_name: '',
					subject_status: 'Active'
				};
			},
			deep: true
		}
	},
	mounted() {
		// Initialize with prop data
		this.localSessionData = this.sessionData ? { ...this.sessionData } : {
			id: null,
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
</style>
