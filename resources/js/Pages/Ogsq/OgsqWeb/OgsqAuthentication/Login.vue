<template>
	<div>
		<!-- Add the Nav component here -->
		<Nav />
		<div class="login-container">
			<div class="row g-0 ">
				<!-- Left side with image and overlay -->
				<div class="col-lg-6 d-lg-block position-relative">
					<div>
						<img src="/assets/images/ogsqimages/tailor.png" alt="Tailor at work"
							class="img-fluid  object-fit-cover" />
					</div>
				</div>

				<!-- Right side with login form -->
				<div class="col-lg-6">
					<div class="login-form-container p-4 p-lg-5 mx-5 my-5">
						<div class="text-center">
							<img src="/assets/images/ogsqimages/ogsq_logo.png" alt="GSQ Logo"
								class="img-fluid mb-3 logo" />
							<h2 class="login-text mb-0">Login to <span class="text-success">OG</span><span
									class="text-warning">SQ </span>Account</h2>
						</div>

						<form  class="mt-4">
							<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

							<b-form-group id="authEmailInputGroup" label-for="authEmailInput" label="Email"
								style="font-size: 16px;">
								<b-form-input id="authEmailInput" type="text" v-model="form.email" required
									placeholder="enter your email"
									:state="errors.email && errors.email.length > 0 ? false : null"
									aria-describedby="authEmailInputFeedback" style="font-size: 17px;"></b-form-input>
								<b-form-invalid-feedback id="authEmailInputFeedback">
									{{ errors.email }}
								</b-form-invalid-feedback>
							</b-form-group>

							<!-- Password Input -->
							<b-form-group id="authPasswordInputGroup" label-for="authPasswordInput" label="Password"
								style="font-size: 16px;">
								<b-form-input id="authPasswordInput" type="password" v-model="form.password" required
									placeholder="Enter password..."
									:state="errors.password && errors.password.length > 0 ? false : null"
									aria-describedby="authPasswordInputFeedback"
									style="font-size: 17px;"></b-form-input>
								<b-form-invalid-feedback id="authPasswordInputFeedback">
									{{ errors.password }}
								</b-form-invalid-feedback>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center mb-4">
								<b-form-checkbox v-model="form.remember" id="keepLoggedIn" style="font-size: 15px;">
									Keep me Logged in
								</b-form-checkbox>
							</div>

							<div class="modal-footer clearfix">
								<div>
									<inertia-link class="btn-sm btn btn-link" :href="route('password_reset')"
										style="font-size: 15px;">
										Recover Password
									</inertia-link>
								</div>
							</div>

							<CustomButton variant="success" size="lg" label="Login" class="w-100 custom-button"
								type="button"
								@click.prevent="submitForm"
								/>
						</form>

						<div class="text-center powered-by mt-5">
							<span class="me-2 text-dark" style="font-size: 15px; font-weight: 500;"><i>Powered
									by</i></span>
							<img src="/assets/images/ogsqimages/Ogun_1.png" alt="GSERA Logo" height="30">
							<span class="ms-1" style="font-size: 17px; font-weight: 700;">GSERA</span>
						</div>
					</div>
				</div>
			</div>
		</div>
		<Footer />
	</div>
</template>

<script>
import CustomButton from '../Partials/CustomButton.vue';
import Nav from '../Partials/NavBar.vue';
import Footer from '../Partials/Footer.vue';
import VueElementLoading from "vue-element-loading";


export default {
	name: 'LoginView',
	components: {
		CustomButton,
		Nav,
		Footer,
		VueElementLoading,
	},
	props: {
		errors: Object,
	},
	data() {
		return {
			loading: false,

			form: {
				email: null,
				password: null,
				remember: null,
			},
		};
	},
	methods: {
		 submitForm() {

			this.loading = true;
			 this.$inertia.post(("/login"), this.form);
			this.loading = false;
		}
	},
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Bellefair&family=Kumbh+Sans:wght@100..900&family=League+Spartan:wght@100..900&family=Manrope:wght@200..800&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
.login-container {
	width: 100%;
	background-color: #118E34;
	padding: 10px 5px;
}

.logo {
	width: 40%;
}

.overlay-content {
	position: absolute;
	top: 50%;
	left: 50%;
	transform: translate(-50%, -50%);
	z-index: 2;
	text-align: center;
}

.form-control {
	border: 1px solid #e2e8f0;
	padding: 1.3rem 1.3rem !important;
}

.form-control:focus {
	box-shadow: none;
	border-color: #14833D;
}

.btn-success {
	background-color: #14833D;
	border: none;
}

.btn-success:hover {
	background-color: #116f33;
}

.login-form-container {
	background-color: #fff;
	margin: 0 auto;
	display: flex;
	flex-direction: column;
	justify-content: center;
	border: 2px solid #118E34;
	/* border-radius: 25px; */

}

@media (max-width: 500px) {

	/* Login Container and Layout */
	.login-container {
		padding: 50px 15px;
	}

	.logo {
		width: 60%;
	}

	.login-form-container {
		padding: 1rem !important;
		border-radius: none !important;
	}

	/* Typography and Text Styles */
	.login-text {
		text-align: left;
		font-size: 18px !important;
	}

	.login-form-container h2 {
		font-size: 1.5rem;
	}

	.form-label {
		font-size: 0.875rem;
	}

	.form-control {
		font-size: 0.875rem;
		padding: 0.5rem 0.75rem !important;
	}

	.form-check-label,
	.recover {
		font-size: 0.75rem;
	}

	/* Powered By Section */
	.powered-by {
		font-size: 0.75rem;
	}

	.powered-by img {
		height: 20px;
	}

	/* Custom Button */
	.custom-button {
		font-size: 5px;
		padding: 8px 12px !important;
		width: 50%;
	}

}
</style>
