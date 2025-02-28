<template>
	<div class="main-card card">
		<vue-element-loading :active="loading" spinner="line-scale" color="var(--primary)" />
		<form @submit.prevent="addStudent" enctype="multipart/form-data">
			<div class="card-body">
				<!-- Certification Names (Dynamic, not an input, in red) -->
				<div class="form-group mb-3">
					<select class="form-control" v-model="form.selectedCertification"
						:disabled="selectedCertifications.length === 0">
						<option value="" disabled>Select Certification</option>
						<option v-for="cert in selectedCertifications" :key="cert" :value="cert">
							{{ cert }}
						</option>
					</select>
				</div>

				<!-- Student Name -->
				<div class="form-group mb-3">
					<input type="text" class="form-control" placeholder="Student Name" v-model="form.studentName" />
				</div>

				<!-- Gender and DOB Row -->
				<div class="row mb-3">
					<!-- Gender -->
					<div class="col-md-6">
						<select class="form-control" v-model="form.gender">
							<option value="" disabled>Gender</option>
							<option value="Male">Male</option>
							<option value="Female">Female</option>
							<option value="Other">Other</option>
						</select>
					</div>
					<!-- DOB -->
					<div class="col-md-6 position-relative">
						<input type="date" class="form-control" v-model="form.dob" />
						<i class="fa fa-calendar-alt calendar-icon"></i>
					</div>
				</div>

				<!-- Submit Button -->
				<div class="text-right">
					<button type="submit" class="btn btn-success"
						style="background-color: #118e34 !important; border: none;">
						Submit
					</button>
				</div>
			</div>
		</form>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
	name: "AddStudentModal",
	components: {
		VueElementLoading,
	},
	props: {
		selectedCertifications: {
			type: Array,
			required: true,
			default: () => [],
		},
	},
	data() {
		return {
			loading: false,
			form: {
				studentName: "",
				gender: "",
				dob: "",
				selectedCertification: "",
			},
		};
	},
	methods: {
		addStudent() {
			// Validate form
			if (!this.form.studentName || !this.form.gender || !this.form.dob) {
				this.$bvToast.toast("Please fill in all fields", {
					title: "Validation Error",
					variant: "danger",
					solid: true,
				});
				return;
			}

			this.loading = true;

			// Emit event with student data
			this.$emit("student-added", { ...this.form });

			// Clear form
			this.form.studentName = "";
			this.form.gender = "";
			this.form.dob = "";
			this.form.selectedCertification = "";

			this.loading = false;
		},
	},
};
</script>

<style scoped>
.card-body {
	padding: 20px;
}

.certification-title {
	color: red;
	font-weight: 500;
	font-size: 16px;
}

/* Style the ICT & RELATED readonly input */
.form-control[readonly] {
	background-color: #f0f8ff;
	border: 1px solid #d1d3e2;
	color: #6c757d;
	font-weight: 500;
}

/* Style form inputs */
.form-control {
	border: 1px solid #d1d3e2;
	border-radius: 4px;
	height: 40px;
	font-size: 14px;
}

/* Calendar icon for DOB picker */
.position-relative {
	position: relative;
}

.calendar-icon {
	position: absolute;
	right: 10px;
	top: 50%;
	transform: translateY(-50%);
	color: #6c757d;
	font-size: 16px;
}

/* Submit button */
.btn-success {
	background-color: #118e34 !important;
	border: none;
	padding: 8px 20px;
	font-size: 14px;
	font-weight: 500;
	text-transform: uppercase;
}
</style>
