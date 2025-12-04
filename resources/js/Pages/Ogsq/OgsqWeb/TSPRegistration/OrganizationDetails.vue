<template>
	<div>
		<Nav />
		<div class="registration-step-two row">
			<!-- Left side - Image -->
			<div class="image-section p-0 m-0 col-lg-6 d-lg-block">
				<img
					src="/assets/images/ogsqimages/smiling_friends.png"
					alt="Registration Image"
					class="registration-image"
					width="100%"
					height="100%"
				/>
			</div>

			<!-- Right side - Form -->
			<div class="form-section col-lg-6">
				<ProgressBar :current-step="2" :total-steps="4" />
				<div class="form-content">
					<h2 class="info-title">Organization Detail</h2>
					<form @submit.prevent="submitForm">
						<div class="row">
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label for="trainingcenter"
										>Address of the training centre</label
									>
									<input
										type="text"
										class="form-control inpt"
										v-model.trim="formData.trainingCenter"
										required
									/>
									<span
										v-if="errors.trainingCenter"
										class="error"
										>{{ errors.trainingCenter }}</span
									>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="form-group mb-4">
									<label for="locationowned"
										>Is the training Location Owned, Leased
										or Rented</label
									>
									<div class="">
										<select
											class="form-select inpt"
											v-model="formData.isLocationOwned"
											required
										>
											<option value="" disabled selected>
												Select Category
											</option>
											<option value="owned">Owned</option>
											<option value="leased">
												Leased
											</option>
											<option value="rented">
												Rented
											</option>
										</select>
										<span
											v-if="errors.isLocationOwned"
											class="error"
											>{{ errors.isLocationOwned }}</span
										>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="facilities-section">
									<h3 class="facilities-title">
										Facilities available in the Centre
									</h3>

									<div class="facilities-grid">
										<div class="row g-0">
											<div class="col-md-6">
												<div class="facility-item">
													<label for="generator"
														>Generator</label
													>
													<input
														type="checkbox"
														id="generator"
														v-model="
															formData.selectedFacilities
														"
														value="generator"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label for="reception"
														>Reception Area</label
													>
													<input
														type="checkbox"
														id="reception"
														v-model="
															formData.selectedFacilities
														"
														value="reception"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<hr class="divider" />
											<div class="col-md-6">
												<div class="facility-item">
													<label for="water"
														>Water Facility</label
													>
													<input
														type="checkbox"
														id="water"
														v-model="
															formData.selectedFacilities
														"
														value="water"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label for="water"
														>Toliet
														Facilities</label
													>
													<input
														type="checkbox"
														id="water"
														v-model="
															formData.selectedFacilities
														"
														value="water"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label for="library"
														>Solar</label
													>
													<input
														type="checkbox"
														id="library"
														v-model="
															formData.selectedFacilities
														"
														value="library"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<hr class="divider" />

											<div class="col-md-6">
												<div class="facility-item">
													<label for="nationalGrid"
														>National Grid</label
													>
													<input
														type="checkbox"
														id="nationalGrid"
														v-model="
															formData.selectedFacilities
														"
														value="nationalGrid"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label
														for="portfolioCabinet"
														>Portfolio
														Cabinet</label
													>
													<input
														type="checkbox"
														id="portfolioCabinet"
														v-model="
															formData.selectedFacilities
														"
														value="portfolioCabinet"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label for="safetyEquipment"
														>Safety Equipment</label
													>
													<input
														type="checkbox"
														id="safetyEquipment"
														v-model="
															formData.selectedFacilities
														"
														value="safetyEquipment"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<hr class="divider" />

											<div class="col-md-6">
												<div class="facility-item">
													<label for="classroom"
														>Class room that can
														accommodate 25
														students</label
													>
													<input
														type="checkbox"
														id="classroom"
														v-model="
															formData.selectedFacilities
														"
														value="classroom"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label for="whiteboard"
														>White / BLACK Board
														available in each
														classroom</label
													>
													<input
														type="checkbox"
														id="whiteboard"
														v-model="
															formData.selectedFacilities
														"
														value="whiteboard"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<hr class="divider" />

											<div class="col-md-6">
												<div class="facility-item">
													<label for="classroomCount"
														>Fully equipped Workshop
														as per QSF requirements
														for the trade</label
													>
													<input
														type="checkbox"
														id="classroomCount"
														v-model="
															formData.selectedFacilities
														"
														value="classroomCount"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<div class="col-md-6">
												<div class="facility-item">
													<label for="ventilation"
														>Ventilation with light
														and fans available in
														each class room</label
													>
													<input
														type="checkbox"
														id="ventilation"
														v-model="
															formData.selectedFacilities
														"
														value="ventilation"
														class="custom-checkbox"
													/>
												</div>
											</div>
											<hr class="divider" />

											<div class="col-md-6">
												<div class="facility-item">
													<label for="workshop"
														>50% equipped workshop
														as per NSQF requirements
														for the trade</label
													>
													<input
														type="checkbox"
														id="workshop"
														v-model="
															formData.selectedFacilities
														"
														value="workshop"
														class="custom-checkbox"
													/>
												</div>
											</div>
										</div>
										<span
											v-if="errors.facilities"
											class="error"
											>{{ errors.facilities }}</span
										>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-3">
								<div class="alert alert-info">
									<p>
										You are require to upload the Center
										View
									</p>
									<b>
										Choose Your Files
										<small class="text-danger"
											>(select file)</small
										>
									</b>
									<input
										type="file"
										accept="image/*"
										ref="frontViewImages"
										@change="onChange6"
									/>
									<br /><br />
									<!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
								</div>
							</div>

							<div
								class="col-md-3 mb-3"
								v-for="(picture, index) in imagesArray6"
								:key="'frt_' + index"
							>
								<div class="card">
									<div class="card-body">
										<img
											:src="picture.url || picture"
											:alt="'frt-' + index"
											width="100px"
											height="100px"
											class="w-100 img-fluid img-thumbnail rounded fixed-img"
										/>
										<div
											class="d-flex justify-content-between align-items-center"
										>
											<font-awesome-icon
												:icon="['fas', 'trash-alt']"
												class="text-danger mr-2"
												style="
													cursor: pointer;
													font-size: 1.2rem;
												"
												@click="removeImage6(index)"
											/>

											<font-awesome-icon
												:icon="['fas', 'pen']"
												class="text-primary mt-2"
												style="
													cursor: pointer;
													font-size: 1.2rem;
												"
											>
												<input
													type="file"
													accept="image/*"
													@change="
														replaceImage6(
															$event,
															index
														)
													"
													class="d-none"
												/>
											</font-awesome-icon>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-3">
								<div class="alert alert-info">
									<p>
										You are require to upload the 4
										Facilities Images Only
									</p>
									<b>
										Choose Your Files
										<small class="text-danger"
											>(select file)</small
										>
									</b>
									<input
										type="file"
										accept="image/*"
										ref="facilityImages"
										@change="onChange5"
									/>
									<br /><br />
									<!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
								</div>
							</div>
							<div
								class="col-md-3 mb-3"
								v-for="(picture, index) in imagesArray5"
								:key="'fi_' + index"
							>
								<div class="card">
									<div class="card-body">
										<img
											:src="picture.url || picture"
											:alt="'img-' + index"
											width="100px"
											height="100px"
											class="w-100 h-50 img-fluid img-thumbnail rounded fixed-img"
										/>
										<div
											class="d-flex justify-content-between align-items-center"
										>
											<font-awesome-icon
												:icon="['fas', 'trash-alt']"
												class="text-danger mr-2"
												style="
													cursor: pointer;
													font-size: 1.2rem;
												"
												@click="removeImage5(index)"
											/>

											<font-awesome-icon
												:icon="['fas', 'pen']"
												class="text-primary mt-2"
												style="
													cursor: pointer;
													font-size: 1.2rem;
												"
											>
												<input
													type="file"
													accept="image/*"
													@change="
														replaceImage5(
															$event,
															index,
															'facilities_images'
														)
													"
													class="d-none"
												/>
											</font-awesome-icon>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="available-spaces">
									<div class="space-inputs">
										<div class="input-box">
											<label class="label"
												>No of Classrooms <br />
												Available</label
											>
											<div class="input-wrapper">
												<input
													type="number"
													class="form-control"
													v-model.number="
														formData.classroomsAvailable
													"
													min="0"
													required
												/>
											</div>
											<span
												v-if="
													errors.classroomsAvailable
												"
												class="error"
												>{{
													errors.classroomsAvailable
												}}</span
											>
										</div>

										<div class="input-box">
											<label class="label"
												>No of Offices <br />
												Available</label
											>
											<div class="input-wrapper">
												<input
													type="number"
													class="form-control"
													v-model.number="
														formData.officesAvailable
													"
													min="0"
													required
												/>
											</div>
											<span
												v-if="errors.officesAvailable"
												class="error"
												>{{
													errors.officesAvailable
												}}</span
											>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<div class="form-group">
									<label for="cacCertificate"
										>Upload CAC Certificate
										(optional)</label
									>
									<input
										type="file"
										class="form-control inpt"
										id="cacCertificate"
										@change="handleFileUpload($event)"
										accept=".pdf,.jpg,.jpeg,.png"
									/>
									<span
										v-if="cacCertificateName"
										class="text-success"
									>
										Selected: {{ cacCertificateName }}
									</span>
								</div>
							</div>
						</div>
					</form>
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
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTrashAlt, faPen } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faPen);

export default {
	name: "RegistrationStepTwo",
	components: {
		ProgressBar,
		Nav,
		Footer,
		"font-awesome-icon": FontAwesomeIcon,
	},
	data() {
		return {
			imagesArray5: [],
			imagesArray6: [],
			formData: {
				trainingCenter: "",
				isLocationOwned: "",
				selectedFacilities: [],
			},
			cacCertificateName: null,
			errors: {},
			availableFacilities: [
				{ id: "generator", label: "Generator / UPS" },
				{ id: "reception", label: "Reception Area" },
				{ id: "water", label: "Drinking Water Facility" },
				{ id: "library", label: "Library With Book" },
				{ id: "nationalGrid", label: "National Grid" },
				{ id: "portfolioCabinet", label: "Portfolio Cabinet" },
				{ id: "safetyEquipment", label: "Safety Equipment" },
				{
					id: "classroom",
					label: "Class room that can accommodate 25 students",
				},
				{
					id: "classroomCount",
					label: "No of class rooms available in each accommodation",
				},
				{
					id: "whiteboard",
					label: "White / BLACK Board available in each classroom",
				},
				{
					id: "ventilation",
					label: "Ventilation with light and fans available in each class room",
				},
				{
					id: "workshop",
					label: "Fully equipped Workshop as per OGF requirements for the trade",
				},
				{ id: "offices", label: "No of offices available" },
			],
		};
	},

	mounted() {
		this.$nextTick(() => window.scrollTo(0, 0));
		const savedFormData = localStorage.getItem("t$pdvshs/#");
		if (savedFormData) {
			const parsedData = JSON.parse(savedFormData);
			this.formData = {
				...this.formData,
				...parsedData,
				selectedFacilities: Array.isArray(parsedData.selectedFacilities)
					? parsedData.selectedFacilities
					: [],
			};
			this.cacCertificateName = parsedData.cacCertificateName || null;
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
		onChange5(event) {
			const file = event.target.files[0];

			if (this.imagesArray5.length >= 4) {
				toastr.error("You can only upload 4 images.");
				return;
			}

			if (file) {
				const reader = new FileReader();

				reader.onload = (e) => {
					const newIndex = this.imagesArray5.length;
					this.imagesArray5.push({
						file: file,
						url: e.target.result,
						index: newIndex,
					});
				};

				reader.readAsDataURL(file);
			}
		},
		goBack() {
			this.$inertia.visit(route("tsp"));
		},
		replaceImage6(event, index) {
			const file = event.target.files[0];
			if (file) {
				const reader = new FileReader();

				reader.onload = (e) => {
					this.imagesArray6.splice(index, 1, e.target.result);
				};

				reader.readAsDataURL(file);

				const formData = new FormData();

				formData.append("front_view_image", file);
				formData.append("arrIndex", index);
				formData.append("school_id", this.form.school_id);
				formData.append("school_code", this.form.school_code);

				axios
					.post(route("flagship.admin.change_file"), formData)
					.then((res) => {
						if (res.data.status) {
							toastr.success(res.data.message);
							this.$emit("manage");
							// this.closeMe();
						}
					})
					.catch((err) => {
						console.log(err);
					})
					.finally(() => {});
			}
		},
		replaceImage(event, index) {
			const file = event.target.files[0];
			if (file) {
				const reader = new FileReader();

				reader.onload = (e) => {
					this.imagesArray.splice(index, 1, e.target.result);
				};

				reader.readAsDataURL(file);

				const formData = new FormData();

				formData.append("hostel_facilities_image", file);
				formData.append("arrIndex", index);
				formData.append("school_id", this.form.school_id);
				formData.append("school_code", this.form.school_code);

				axios
					.post(route("flagship.admin.change_file"), formData)
					.then((res) => {
						if (res.data.status) {
							toastr.success(res.data.message);
							this.$emit("manage");
							// this.closeMe();
						}

						//   this.reloadPage();
					})
					.catch((err) => {
						console.log(err);
					})
					.finally(() => {
						//   this.$inertia.reload();
					});
			}
		},
		onChange6(event) {
			const file = event.target.files[0];

			if (this.imagesArray6.length >= 4) {
				toastr.error("You can only upload 4 images.");
				return;
			}

			if (file) {
				const reader = new FileReader();

				reader.onload = (e) => {
					const newIndex = this.imagesArray6.length;
					this.imagesArray6.push({
						file: file,
						url: e.target.result,
						index: newIndex,
					});
				};

				reader.readAsDataURL(file);
			}
		},

		clearError(field) {
			if (this.errors[field]) {
				delete this.errors[field];
			}
		},

		validateField(field) {
			switch (field) {
				case "trainingCenter":
					if (!this.formData.trainingCenter.trim()) {
						this.errors.trainingCenter =
							"Training center name is required";
					} else {
						this.clearError("trainingCenter");
					}
					break;
				case "isLocationOwned":
					if (!this.formData.isLocationOwned) {
						this.errors.isLocationOwned = "Please select an option";
					} else {
						this.clearError("isLocationOwned");
					}
					break;
				case "facilities":
					if (
						!this.formData.selectedFacilities ||
						this.formData.selectedFacilities.length === 0
					) {
						this.errors.facilities = "Select at least one facility";
					} else {
						this.clearError("facilities");
					}
					break;
				case "classroomsAvailable":
					if (!this.formData.classroomsAvailable) {
						this.errors.classroomsAvailable =
							"Please select an option";
					} else {
						this.clearError("classroomsAvailable");
					}
					break;
				case "officesAvailable":
					if (!this.formData.officesAvailable) {
						this.errors.officesAvailable =
							"Please select an option";
					} else {
						this.clearError("officesAvailable");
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

			this.validateField("trainingCenter");
			this.validateField("isLocationOwned");
			this.validateField("facilities");
			this.validateField("officesAvailable");
			this.validateField("classroomsAvailable");
			if (this.imagesArray5 && this.imagesArray5.length > 0) {
				this.imagesArray5.forEach((image) => {
					if (typeof image != "string") {
						formData.append("facilities_images[]", image.file);
						formData.append("facilities_images_idx[]", image.index);
					}
				});
			}

			if (Object.keys(this.errors).length > 0) {
				this.scrollToFirstError();
				return;
			}

			if (Object.keys(this.errors).length === 0) {
				const formDataWithFacilities = {
					...this.formData,
					facilities: this.formData.selectedFacilities,
				};

				// this.$emit("step-completed", formDataWithFacilities);

				const storageKey = "t$pdvshs/#";
				let existData = localStorage.getItem(storageKey);

				if (existData) {
					let formData = JSON.parse(existData);

					formData = { ...formData, ...formDataWithFacilities };

					localStorage.setItem(storageKey, JSON.stringify(formData));
				}

				this.$inertia.visit(route("requirements"));
			}
		},
		handleFileUpload(event) {
			const file = event.target.files[0];
			const storageKey = "t$pdvshs/#";
			const saved = JSON.parse(localStorage.getItem(storageKey) || "{}");
			if (!file) {
				delete saved.cacCertificate;
				delete saved.cacCertificateName;
				delete saved.cacCertificateType;
				this.cacCertificateName = null;
				localStorage.setItem(storageKey, JSON.stringify(saved));
				return;
			}
			const reader = new FileReader();
			reader.onload = (e) => {
				saved.cacCertificate = e.target.result;
				saved.cacCertificateName = file.name;
				saved.cacCertificateType = file.type;
				localStorage.setItem(storageKey, JSON.stringify(saved));
				this.cacCertificateName = file.name;
			};
			reader.readAsDataURL(file);
		},
		removeImage5(index) {
			this.imagesArray5.splice(index, 1);
			const formData = new FormData();

			formData.append("req_coulmn", "facilities_images");
			formData.append("arrIndex", index);
			formData.append("school_id", this.form.school_id);
			formData.append("school_code", this.form.school_code);

			axios
				.post(route("flagship.admin.removeFile"), formData)
				.then((res) => {
					if (res.data.status) {
						toastr.success(res.data.message);
						this.$emit("manage");
					}
				})
				.catch((err) => {
					console.log(err);
				})
				.finally(() => {});
		},
		removeImage6(index) {
			this.imagesArray6.splice(index, 1);
			const formData = new FormData();

			formData.append("req_coulmn", "front_view_images");
			formData.append("arrIndex", index);
			formData.append("school_id", this.form.school_id);
			formData.append("school_code", this.form.school_code);

			axios
				.post(route("flagship.admin.removeFile"), formData)
				.then((res) => {
					if (res.data.status) {
						toastr.success(res.data.message);
						this.$emit("manage");
					}
				})
				.catch((err) => {
					console.log(err);
				})
				.finally(() => {});
		},

		replaceImage5(event, index) {
			const file = event.target.files[0];
			if (file) {
				const reader = new FileReader();

				reader.onload = (e) => {
					this.imagesArray5.splice(index, 1, e.target.result);
				};

				reader.readAsDataURL(file);

				const formData = new FormData();

				formData.append("learners_image", file);
				formData.append("arrIndex", index);
				formData.append("school_id", this.form.school_id);
				formData.append("school_code", this.form.school_code);

				axios
					.post(route("flagship.admin.change_file"), formData)
					.then((res) => {
						if (res.data.status) {
							toastr.success(res.data.message);
							this.$emit("manage");
							// this.closeMe();
						}
					})
					.catch((err) => {
						console.log(err);
					})
					.finally(() => {});
			}
		},
	},
};
</script>

<style scoped>
* {
	font-family: "Poppins", sans-serif;
}

.registration-step-two {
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
.label {
	background: #e0f2ea96;
	border: 1px solid #e0f2ea96;
	padding: 10px 10px;
	margin-right: 0 !important;
	border-radius: 1px 0 0 1px;
	height: 60%;
	display: flex;
	align-items: center;
}

.form-content {
	padding: 1rem 2rem;
	display: flex;
	flex-direction: column;
	overflow-y: auto;
}

.input-wrapper {
	flex: 1;
	background: #fff;
	padding: 0.25rem;
	border-radius: 0 1px 1px 0;
	border: 1px solid #e0e0e0;
	border-left: none;
	height: 60%;
}

.input-wrapper input {
	width: 100%;
	padding: 0.5rem;
	border: none;
	background: transparent;
	outline: none;
}

.input-wrapper input:focus {
	background: white;
}

.info-title {
	font-size: 1.2rem;
	margin-bottom: 1.5rem;
	color: #333;
}

.facilities-section {
	background-color: #7fff7f1f;
	border-radius: 8px;
	padding: 1.5rem;
	width: 97%;
}

.facilities-title {
	font-size: 1rem;
	margin-bottom: 1rem;
	color: #333;
}

.divider {
	border: none;
	border-top: 1px solid #d9d9d9;
	margin: 0.5rem 0 1rem 0;
}

.facility-item {
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 0.75rem 1rem;
	border-radius: 4px;
}

.custom-checkbox {
	width: 29px;
	height: 29px;
	border: 3px solid #393939;
	border-radius: 4px;
	cursor: pointer;
	margin-left: 1rem;
	position: relative;
	appearance: none;
	-webkit-appearance: none;
	-moz-appearance: none;
	background-color: transparent;
}

.custom-checkbox:checked {
	background-color: #0e640e;
	border-color: #393939;
}

.custom-checkbox:checked::after {
	content: "\2713";
	position: absolute;
	left: 50%;
	top: 50%;
	transform: translate(-50%, -50%);
	color: white;
	font-size: 20px;
}

/* Ensure consistent sizing across browsers */
input[type="checkbox"].custom-checkbox {
	min-width: 29px;
	min-height: 29px;
	max-width: 29px;
	max-height: 29px;
}

.inpt,
.form-select {
	padding: 0.75rem;
	border: 1px solid #393939;
	border-radius: 4px;
	background-color: #edf0f9;
	height: 45px;
	width: 100%;
}

/* .form-control,
.form-select {
	padding: 0.75rem;
	border: 1px solid #393939;
	border-radius: 4px;
	background-color: #edf0f9;
	height: 45px;
	width: 100%;
} */
.form-control:focus,
.form-select:focus {
	background-color: #edf0f9;
	outline: none;
	box-shadow: none;
	border-color: #393939;
}

/* .custom-select {
  position: relative;
} */

.available-spaces {
	width: 97%;
	margin-top: 1.5rem;
}

.space-inputs {
	display: flex;
	gap: 2rem;
}

.input-box {
	flex: 1;
	display: flex;
	align-items: flex-start;
	gap: 0;
	position: relative;
}
.input-box label {
	color: #333;
	font-size: 0.9rem;
	white-space: nowrap;
	padding-top: 0.5rem;
}

.input-box .error {
	position: absolute;
	bottom: -1.2rem;
	left: 0;
	font-size: 0.8rem;
	color: #dc3545;
}

.custom-select::after {
	position: absolute;
	right: 1rem;
	top: 50%;
	transform: translateY(-50%);
	border: solid #333;
	border-width: 0 2px 2px 0;
	padding: 3px;
	transform: translateY(-50%) rotate(45deg);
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
	margin-top: 2rem;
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

@media (max-width: 992px) {
	.registration-step-two {
		flex-direction: column;
	}

	.form-content {
		padding: 1.5rem;
	}

	.info-title,
	.facilities-section {
		margin: 0;
		padding: 1rem;
	}

	.navigation-buttons {
		margin-top: 2rem;
	}
}

@media (max-width: 576px) {
	.form-content {
		padding: 1rem;
	}

	.facilities-section {
		padding: 1rem;
	}

	.facility-item {
		flex-direction: row;
		padding: 0.5rem;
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
.fixed-img {
	/* width: 100px !important; */
	height: 200px !important;
	object-fit: contain !important;
}
</style>
