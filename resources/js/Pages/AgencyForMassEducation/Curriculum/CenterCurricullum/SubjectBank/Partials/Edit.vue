<template>
    <div class="main-card card">
        <form @submit.prevent="updateSubject">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Subject name</span></div>
                            <input type="text" class="form-control" v-model="form.subject_name"
                                placeholder="Input subject name here" :disabled="isProgrammeSubject" />
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text">Select status</span></div>
                            <select v-model="form.status" class="form-control">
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
		centerType: {
			type: Object,
			required: true,
    	},
		subjectData: {
			type: Object,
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
            form: {
                subject_name: this.subjectData.subject_name || '',
                status: this.subjectData.status || 'Active',
                subject_id: this.subjectData.subject_id || null,
                id: this.subjectData.id || null,
            },
            isProgrammeSubject: false,
        };
    },
	methods: {
		closeMe() {
			this.my_modal.hide(this.isProgrammeSubject ? "edit-programme-subject" : "edit-subject");
		},
   	    updateSubject() {
      		this.loading = true;

			if (!this.form.subject_name && !this.isProgrammeSubject) {
				toastr.error("Please enter a subject name", "Validation Error");
				this.loading = false;
				return;
			}

      		if (this.isProgrammeSubject) {
			axios
			.put(this.route('ame.update_programme_subject', this.form.id), {
				status: this.form.status,
			})
			.then((response) => {
				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-subject", response.data.data);
				this.closeMe();
			})
			.catch((error) => {
				if (error.response && error.response.data.errors) {
				const errors = error.response.data.errors;
				Object.values(errors).forEach((errorMsg) => toastr.error(errorMsg[0]));
				} else {
				toastr.error(error.response?.data?.message || "Failed to update subject", "Error");
				}
			})
			.finally(() => {
				this.loading = false;
			});
      		} else {
			axios
			.put(this.route('ame.update_subject', this.form.subject_id), {
				subject_name: this.form.subject_name,
				center_type_id: this.centerType.center_type_id,
				status: this.form.status,
			})
			.then((response) => {
				toastr.success("Subject updated successfully", "Success");
				this.$emit("edit-subject", response.data.data);
				this.closeMe();
			})
			.catch((error) => {
				if (error.response && error.response.data.errors) {
				const errors = error.response.data.errors;
				Object.values(errors).forEach((errorMsg) => toastr.error(errorMsg[0]));
				} else {
				toastr.error(error.response?.data?.message || "Failed to update subject", "Error");
				}
			})
			.finally(() => {
				this.loading = false;
			});
			}
    	},
	},

	mounted() {
		// this.SubjectData = { ...this.subjectData };
        this.isProgrammeSubject = !!this.subjectData.id && !this.subjectData.subject_id;
	},
};
</script>

<style scoped>
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}
</style>
