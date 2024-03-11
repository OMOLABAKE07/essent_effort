<template>
	<div>
		<b-form @submit.prevent="submit">
			<div class=" card w-100">
				<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
				<div class="card-body" v-if="!show">
					<div>
						<div class="alert alert-danger" v-if="message">
							{{ message }}
						</div>
						<div class="h5 modal-title text-center">
							<h4 class="mt-2">
								<div>Retreive Email,</div>
							</h4>
						</div>
						<div class="alert alert-success" role="alert" v-if="status">
							{{ status }}
						</div>
						<b-form-group id="authSnmaeInputGroup" label-for="authSnmaeInput">
							<b-form-input id="authSnmaeInput" type="text" v-model="form.ogtno" required
								placeholder="Enter OGT Number..." aria-describedby="authSnmaeInputFeedback">
							</b-form-input>
							<!-- <b-form-invalid-feedback id="authSnmaeInputFeedback">
								{{ errors.surname }}
							</b-form-invalid-feedback> -->
						</b-form-group>
					</div>
					<div class="modal-footer clearfix">
						<div class="float-right">
							<b-button variant="primary" type="submit" size="lg">Recover Email
							</b-button>
						</div>
					</div>
				</div>
				<div class="aler alert-info" v-else>
					<div>
						<div class="h5 modal-title text-center">
							<h2>This is your Email</h2>
							<h2>{{ user.email }}</h2>
						</div>
					</div>
					<div class="modal-footer clearfix">
						<div class="float-right">
							<button @click="ResetPass" type="button" class="btn btn-alternate btn-sm">Reset Password to Default</button>
						</div>
					</div>
				</div>
			</div>
		</b-form>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		VueElementLoading,
	},
	props: {
		errors: Object,
		status: String,
	},
	data() {
		return {
			form: {},
			message: '',
			loading: false,
			show: false,
			user: {}
		};
	},
	methods: {
		// submit() {
		//   this.$inertia.post(route("password.email"), this.form);
		// },
		submit() {
			this.loading = true;
			axios
				.post(
					this.route("ogun_teach.get_email"), this.form)
				.then((res) => {
					this.show = true
					this.user = res.data.user
					// this.$inertia.visit('/dashboard')
				})
				.catch((err) => {
					this.loading = false
					this.message = err.response.data.message
					// toastr.error(err.response.data.message);
				})
				.finally(() => {
					this.loading = false;
				});
		},


		ResetPass() {
		this.loading = true;
        this.$swal({
            icon: "warning",
            title: "Reset Password To Default",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
			axios
				.post(
					this.route("ogun_teach.reset_pass"), {'email':this.user.email})
				.then((res) => {
					this.$swal("Success", "<h1>New Password is 12345678</h1>", "success");

				})
				.catch((err) => {
					this.loading = false
					this.message = err.response.data.message
					// toastr.error(err.response.data.message);
				})
				.finally(() => {
					this.loading = false;
				})
            } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
            }
      });
    },
	},
};
</script>

<style></style>
