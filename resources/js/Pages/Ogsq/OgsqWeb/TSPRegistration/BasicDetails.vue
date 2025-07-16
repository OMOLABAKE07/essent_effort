<template>
	<div>
		<Nav />
		<div class="registration-step-one row">
			<div class="image-section p-0 m-0 col-lg-6 d-lg-block">
				<img
					src="/assets/images/ogsqimages/lady_writting.png"
					alt="Registration Image"
					class="registration-image"
					width="100%"
					height="100%"
				/>
			</div>
			<div class="form-section col-lg-6 p-0 m-0">
				<ProgressBar :current-step="1" :total-steps="4" />
				<div class="form-content">
					<div>
						<h2 class="info-title mb-3">Organization Info</h2>
						<div class="form-container">
							<form @submit.prevent="submitForm">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group">
											<input
												type="text"
												class="form-control"
												v-model.trim="
													formData.organizationName
												"
												placeholder="Organization Name"
												required
											/>
											<span
												v-if="errors.organizationName"
												class="error"
												>{{
													errors.organizationName
												}}</span
											>
										</div>
									</div>
									<div class="col-md-12">
										<div class="form-group">
											<input
												type="tel"
												class="form-control"
												v-model.trim="
													formData.phoneNumber
												"
												placeholder="Phone Number"
												required
												v-mask="'###########'"
											/>
											<span
												v-if="errors.phoneNumber"
												class="error"
												>{{ errors.phoneNumber }}</span
											>
										</div>
									</div>
									<div class="col-md-12">
										<div class="form-group">
											<input
												type="email"
												class="form-control"
												v-model.trim="
													formData.emailAddress
												"
												placeholder="Email Address"
												required
											/>
											<span
												v-if="errors.emailAddress"
												class="error"
												>{{ errors.emailAddress }}</span
											>
										</div>
									</div>
									<div class="col-md-12">
										<div class="form-group">
											<select
												class="form-select"
												v-model="
													formData.localGovernment
												"
												required
											>
												<option value="">
													--Choose LGA--
												</option>
												<option
													v-for="lga in lgas"
													:value="lga.id"
													:key="lga.id"
												>
													{{ lga.lganame }}
												</option>
											</select>
											<span
												v-if="errors.localGovernment"
												class="error"
												>{{
													errors.localGovernment
												}}</span
											>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>

					<div>
						<h2 class="info-title mb-2">
							Organization Coordinator
						</h2>
						<div class="alert alert-info d-flex">
							<i class="bi bi-info-circle-fill mr-2"></i>
							<h6 class="mb-0">
								This account will be used to login to your
								organization and default password: is your
								Surname
							</h6>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="surName">Surname</label>
									<input
										type="text"
										class="form-control"
										v-model.trim="formData.surName"
										placeholder="Enter Surname"
										required
									/>
									<span v-if="errors.surName" class="error">{{
										errors.surName
									}}</span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="firstName">First Name</label>
									<input
										type="text"
										class="form-control"
										v-model.trim="formData.firstName"
										placeholder="Enter First Name"
										required
									/>
									<span
										v-if="errors.firstName"
										class="error"
										>{{ errors.firstName }}</span
									>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="middleName">Middle Name</label>
									<input
										type="text"
										class="form-control"
										v-model.trim="formData.middleName"
										placeholder="Enter Middle Name"
									/>
									<span
										v-if="errors.middleName"
										class="error"
										>{{ errors.middleName }}</span
									>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="adminEmail">Email</label>
									<input
										type="email"
										class="form-control"
										v-model.trim="formData.adminEmail"
										placeholder="Enter Email"
										required
										@change="checkEmail()"
									/>

									<span
										v-if="errors.adminEmail"
										class="error"
										>{{ errors.adminEmail }}</span
									>
								</div>
								<div
									class="alert alert-info"
									v-if="check_mail2"
									v-show="!hideAlert"
								>
									<span
										class="font-weight-bold text-danger"
										>{{ check_mail_msg }}</span
									>
									<strong class="d-block"
										>Firstname:
										{{ exist_info?.fname }}</strong
									>
									<strong class="d-block"
										>Surname:
										{{ exist_info?.lname }}</strong
									>
									<strong class="d-block"
										>Middlename:
										{{ exist_info?.mname }}</strong
									>
									<strong class="d-block"
										>Email: {{ exist_info?.email }}</strong
									>
									<strong class="d-block"
										>DOB: {{ exist_info?.dob }}</strong
									>

									<div class="mt-1">
										<span
											@click="populateFields"
											class="w-25 btn-sm btn-success mr-2"
											style="cursor: pointer"
											>Yes</span
										>
										<span
											class="w-25 btn-sm btn-danger"
											style="cursor: pointer"
											@click="hideAlert = true"
											>No</span
										>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="gender">Gender</label>
									<select
										class="form-select"
										v-model="formData.gender"
										required
									>
										<option value="">
											-- Select Gender --
										</option>
										<option value="male">Male</option>
										<option value="female">Female</option>
									</select>
									<span v-if="errors.gender" class="error">{{
										errors.gender
									}}</span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="adminPhone">Phone</label>
									<input
										type="tel"
										class="form-control"
										v-model.trim="formData.adminPhone"
										placeholder="Enter Phone Number"
										required
										v-mask="'###########'"
										@change="checkPhone()"
									/>
									<span
										v-if="errors.adminPhone"
										class="error"
										>{{ errors.adminPhone }}</span
									>
								</div>
								<div
									class="alert alert-info"
									v-if="check_mail2_phone"
									v-show="!hideAlertPhone"
								>
									<span
										class="font-weight-bold text-danger"
										>{{ check_mail_msg_phone }}</span
									>
									<strong class="d-block"
										>Firstname:
										{{ exist_info_phone?.fname }}</strong
									>
									<strong class="d-block"
										>Surname:
										{{ exist_info_phone?.lname }}</strong
									>
									<strong class="d-block"
										>Middlename:
										{{ exist_info_phone?.mname }}</strong
									>
									<strong class="d-block"
										>Email:
										{{ exist_info_phone?.email }}</strong
									>
									<strong class="d-block"
										>DOB:
										{{ exist_info_phone?.dob }}</strong
									>

									<div class="mt-1">
										<span
											@click="populateFields"
											class="w-25 btn-sm btn-success mr-2"
											style="cursor: pointer"
											>Yes</span
										>
										<span
											class="w-25 btn-sm btn-danger"
											style="cursor: pointer"
											@click="hideAlertPhone = true"
											>No</span
										>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label for="qaaCertificate"
										>Level 1 QAA Certificate(if
										Available)</label
									>
									<input
										type="file"
										class="form-control"
										id="qaaCertificate"
										@change="onQaaCertificateChange"
										accept=".pdf,.doc,.docx"
									/>
									<span
										v-if="errors.qaaCertificate"
										class="error"
										>{{ errors.qaaCertificate }}</span
									>
								</div>
							</div>
						</div>
					</div>

					<div class="navigation-buttons">
						<button
							type="button"
							class="btn btn-outline-success"
							@click="goBack"
						>
							<img
								src="/assets/images/ogsqimages/arrowleft.png"
								alt="Back"
								class="arrow-icon me-2"
							/>
							Back
						</button>

						<button
							type="submit"
							class="btn btn-suces"
							@click="submitForm"
						>
							Next
							<img
								src="/assets/images/ogsqimages/arrowright.png"
								alt="Next"
								class="arrow-icon ms-2"
							/>
						</button>

						<!-- <button type="button" class="btn btn-suces" v-if="check_mail2 || check_mail2_phone" @click="submitForm" >
							Next
							<img src="/assets/images/ogsqimages/arrowright.png" alt="Next"
								class="arrow-icon ms-2" />
						</button> -->
					</div>
				</div>
			</div>
		</div>
		<Footer />
	</div>
</template>

<script>
import ProgressBar from "../TSPRegistration/Partials/ProgressBar.vue";
import Nav from "../Partials/NavBar.vue";
import Footer from "../Partials/Footer.vue";

export default {
	name: "RegistrationStepOne",
	components: {
		ProgressBar,
		Nav,
		Footer,
	},
	data() {
		return {
			formData: {
				organizationName: "",
				phoneNumber: "",
				emailAddress: "",
				localGovernment: "",
				firstName: "",
				surName: "",
				middleName: "",
				adminEmail: "",
				gender: "",
				adminPhone: "",
				qaaCertificate: null,
				qaaCertificateName: null,
				qaaCertificateType: null,
			},
			errors: {},
			lgas: {},
			check_mail2: false,
			check_mail_msg: "",
			exist_info: {},
			hideAlert: false,

			check_mail2_phone: false,
			check_mail_msg_phone: "",
			exist_info_phone: {},
			hideAlertPhone: false,
		};
	},
	mounted() {
		this.$nextTick(() => window.scrollTo(0, 0));
		this.getAllLga();
		const savedFormData = localStorage.getItem("t$pdvshs/#");

		if (savedFormData) {
			this.formData = JSON.parse(savedFormData);
		}
	},
	watch: {
		formData: {
			deep: true,
			handler(newVal) {
				localStorage.setItem("t$pdvshs/#", JSON.stringify(newVal));
			},
		},
	},

	methods: {
		onQaaCertificateChange(event) {
			const file = event.target.files[0];
			const fieldName = "qaaCertificate";

			if (!file) {
				this.formData[fieldName] = null;
				this.formData.qaaCertificateName = null;
				this.formData.qaaCertificateType = null;
				this.clearError(fieldName);
				return;
			}

			const allowedTypes = [
				"application/pdf",
				"application/msword",
				"application/vnd.openxmlformats-officedocument.wordprocessingml.document",
			];
			if (!allowedTypes.includes(file.type)) {
				this.errors = {
					...this.errors,
					[fieldName]: "Only PDF and DOC/DOCX files are allowed.",
				};
				event.target.value = ""; // Reset file input
				this.formData[fieldName] = null;
				return;
			}

			const maxSizeInMB = 2;
			if (file.size > maxSizeInMB * 1024 * 1024) {
				this.errors = {
					...this.errors,
					[fieldName]: `File size should not exceed ${maxSizeInMB}MB.`,
				};
				event.target.value = ""; // Reset file input
				this.formData[fieldName] = null;
				return;
			}

			this.clearError(fieldName);

			const reader = new FileReader();
			reader.onload = (e) => {
				this.formData[fieldName] = e.target.result;
				this.formData.qaaCertificateName = file.name;
				this.formData.qaaCertificateType = file.type;
			};
			reader.onerror = (error) => {
				this.errors = {
					...this.errors,
					[fieldName]: "Could not read the file.",
				};
			};
			reader.readAsDataURL(file);
		},
		populateFields() {
			this.formData.firstName = this.exist_info.fname;
			this.formData.surName = this.exist_info.lname;
			this.formData.middleName = this.exist_info.mname;
			this.formData.adminEmail = this.exist_info.email;
			this.formData.gender = this.exist_info.sex;
			this.formData.adminPhone = this.exist_info.phone;
			this.hideAlert = true;
			this.hideAlertPhone = true;
		},

		checkEmail() {
			if (!this.formData.adminEmail.trim()) {
				this.check_mail2 = false;
				this.hideAlert = true;
				return;
			}
			axios
				.post("/ogsq/check_train_admin_exist", {
					email: this.formData.adminEmail,
				})
				.then((res) => {
					if (res.data.status === true) {
						this.check_mail2 = true;
						this.hideAlert = false;
						this.check_mail_msg = res.data.error;
						this.exist_info = res.data.data;
					} else {
						this.check_mail2 = false;
						this.hideAlert = true;
					}
				})
				.catch((err) => {
					this.$swal("Error", err.response.data.message, "error");
				});
		},
		checkPhone() {
			if (!this.formData.adminPhone.trim()) {
				this.check_mail2_phone = false;
				this.hideAlertPhone = true;
				return;
			}
			axios
				.post("/ogsq/check_train_admin_exist_phone", {
					phone: this.formData.adminPhone,
				})
				.then((res) => {
					if (res.data.status == true) {
						this.check_mail2_phone = true;
						this.hideAlertPhone = false;
						this.check_mail_msg_phone = res.data.error;
						this.exist_info_phone = res.data.data;
					} else {
						this.check_mail2_phone = false;
						this.hideAlertPhone = true;
					}
				})
				.catch((err) => {
					this.$swal("Error", err.response.data.message, "error");
				});
		},
		goBack() {
			this.$router.push({ name: "home" });
		},
		getAllLga() {
			axios
				.get("/api/state/lgas2")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => {})
				.finally(() => {});
		},
		clearError(field) {
			if (this.errors[field]) {
				this.errors = Object.fromEntries(
					Object.entries(this.errors).filter(([key]) => key !== field)
				);
			}
		},
		validateField(field) {
			switch (field) {
				case "organizationName":
					if (!this.formData.organizationName.trim()) {
						this.errors = {
							...this.errors,
							organizationName: "Organization name is required",
						};
					} else {
						this.clearError("organizationName");
					}
					break;
				case "phoneNumber":
					if (!this.formData.phoneNumber.trim()) {
						this.errors = {
							...this.errors,
							phoneNumber: "Phone number is required",
						};
					} else if (!this.validatePhone(this.formData.phoneNumber)) {
						this.errors = {
							...this.errors,
							phoneNumber: "Please enter a valid phone number",
						};
					} else {
						this.clearError("phoneNumber");
					}
					break;
				case "emailAddress":
					if (!this.formData.emailAddress.trim()) {
						this.errors = {
							...this.errors,
							emailAddress: "Email is required",
						};
					} else if (
						!this.validateEmail(this.formData.emailAddress)
					) {
						this.errors = {
							...this.errors,
							emailAddress: "Please enter a valid email",
						};
					} else {
						this.clearError("emailAddress");
					}
					break;
				case "adminEmail":
					if (!this.formData.adminEmail.trim()) {
						this.errors = {
							...this.errors,
							adminEmail: "Admin Email is required",
						};
					} else if (!this.validateEmail(this.formData.adminEmail)) {
						this.errors = {
							...this.errors,
							adminEmail: "Please enter a valid email",
						};
					} else {
						this.clearError("emailAddress");
					}
					break;

				case "firstName":
					if (!this.formData.firstName) {
						this.errors = {
							...this.errors,
							firstName: "Coordinator FirstName is required",
						};
					} else {
						this.clearError("firstName");
					}
					break;
				case "surName":
					if (!this.formData.surName) {
						this.errors = {
							...this.errors,
							surName: "Coordinator Surname is required",
						};
					} else {
						this.clearError("surName");
					}
					break;
				case "middleName":
					if (!this.formData.middleName) {
						this.errors = {
							...this.errors,
							middleName: "Coordinator middleName is required",
						};
					} else {
						this.clearError("middleName");
					}
					break;
				case "gender":
					if (!this.formData.gender) {
						this.errors = {
							...this.errors,
							gender: "Coordinator gender is required",
						};
					} else {
						this.clearError("gender");
					}
					break;
				case "adminPhone":
					if (!this.formData.adminPhone) {
						this.errors = {
							...this.errors,
							adminPhone: "Coordinator adminPhone is required",
						};
					} else {
						this.clearError("adminPhone");
					}
					break;
				case "localGovernment":
					if (!this.formData.localGovernment) {
						this.errors = {
							...this.errors,
							localGovernment: "Local government is required",
						};
					} else {
						this.clearError("localGovernment");
					}
					break;
			}
			this.scrollToFirstError();
		},
		scrollToFirstError() {
			this.$nextTick(() => {
				const errorElement = document.querySelector(".error");
				if (errorElement) {
					errorElement.scrollIntoView({
						behavior: "smooth",
						block: "center",
					});
				}
			});
		},

		submitForm() {
			this.errors = {};

			this.validateField("organizationName");
			this.validateField("phoneNumber");
			this.validateField("emailAddress");
			this.validateField("localGovernment");
			this.validateField("gender");
			this.validateField("firstName");
			this.validateField("surName");
			this.validateField("middleName");
			this.validateField("adminEmail");
			this.validateField("adminPhone");

			if (Object.keys(this.errors).length > 0) {
				this.scrollToFirstError();
				return;
			}

			if (Object.keys(this.errors).length === 0) {
				// this.$emit("step-completed", this.formData);
				const storageKey = "t$pdvshs/#";

				if (!localStorage.getItem(storageKey)) {
					localStorage.setItem(
						storageKey,
						JSON.stringify(this.formData)
					);
				}

				this.$inertia.visit(route("organization_details"));
			}
		},
		validateEmail(email) {
			const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			return re.test(email);
		},
		validatePhone(phone) {
			const re = /^[0-9]{11}$/;
			return re.test(phone.replace(/\D/g, ""));
		},
	},
};
</script>

<style scoped>
* {
	font-family: "Poppins", sans-serif;
}

.registration-step-one {
	display: flex;
	width: 100%;
	height: auto;
	background: #edf0f9;
	margin: 0;
	padding: 0;
}

.form-section {
	flex: 1.3;
	display: flex;
	flex-direction: column;
	background-color: #edf0f9;
	height: 100%;
}

.form-content {
	padding: 1rem 2rem;
	display: flex;
	flex-direction: column;
	overflow-y: auto;
}

.info-title {
	font-size: 1.2rem;
	margin-bottom: 0.5rem;
	color: #333;
}

.form-group {
	margin-bottom: 0 !important;
	height: auto;
	margin: 0;

	padding-bottom: 1.5rem;
}

.form-control,
.form-select {
	padding: 0.75rem;
	border: 1px solid #393939;
	border-radius: 4px;
	background-color: #edf0f9;
	height: 45px;
	width: 100%;
}

.form-control:focus,
.form-select:focus {
	background-color: #edf0f9;
	outline: none;
	box-shadow: none;
	border-color: #28a745;
}

.error {
	color: red;
	font-size: 0.8rem;
	margin-top: 0.25rem;
}

.navigation-buttons {
	display: flex;
	justify-content: space-between;
	padding: 1rem 2rem;
	margin-top: 8rem;
	background: #edf0f9;
	border-top: 1px solid #eee;
}

.btn {
	padding: 0.5rem 2rem;
	display: flex;
	align-items: center;
	gap: 0.5rem;
}

.btn-outline-success {
	border-color: #28a745;
	color: #118e34;
}

.btn-outline-success:hover {
	background-color: #28a745;
	color: white;
}

.btn-suces {
	background-color: #118e34;
	color: white;
	border-color: #28a745;
}

.btn-suces:hover {
	background-color: #28a745;
	color: white;
	border-color: #28a745;
}

.arrow-icon {
	width: 20px;
	height: 20px;
}

h6 {
	font-size: 15px;
}

@media (max-width: 992px) {
	.registration-step-one {
		flex-direction: column;
	}

	.form-content {
		padding: 1.5rem;
	}

	.form-group {
		padding-left: 1.5rem;
	}

	.info-title {
		padding: 0 1.5rem;
	}

	.navigation-buttons {
		margin-top: 4rem;
	}
}

@media (max-width: 576px) {
	.form-content {
		padding: 1rem;
	}

	.form-group {
		padding-left: 1rem;
	}

	.info-title {
		padding: 0 1rem;
	}

	.navigation-buttons {
		padding: 1rem;
		flex-direction: column;
		gap: 1rem;
	}

	.btn {
		width: 100%;
		justify-content: center;
	}
}
</style>
