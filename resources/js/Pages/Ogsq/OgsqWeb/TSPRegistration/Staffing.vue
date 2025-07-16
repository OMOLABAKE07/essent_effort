<template>
	<div>
		<Nav />
		<div class="registration-step-four row">
			<!-- Left side - Image -->
			<div class="image-section p-0 m-0 col-6">
				<img src="/assets/images/ogsqimages/cooperate_man.png" alt="Registration Image"
					class="registration-image d-lg-block" width="100%" height="100%" />
			</div>
			<!-- Right side - Form -->
			<div class="col-lg-6">
				<div class="container-fluid">
					<ProgressBar :current-step="4" :total-steps="4" />
					<div class="container">
						<div class="d-flex justify-content-between align-items-center mb-3">
							<div>
								<h2 class="info-title">Trade Selection</h2>
							</div>
							<div>
								<button class="btn btn-sm btn-success float-right" style="background-color: #118e34"
									@click.stop="showModal">
									+ Add New
								</button>
							</div>
						</div>
						<div class="table-responsive mt-3">
							<table class="table table-striped">
								<thead>
									<tr>
										<th>#</th>
										<th>Full Name</th>
										<th>Employment Type</th>
										<th>Experience</th>
										<th>Position</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="
										formData &&
										formData.staffList &&
										formData.staffList.length > 0
									">
										<tr v-for="(
												staff, index
											) in formData.staffList" :key="index">
											<td>{{ index + 1 }}</td>
											<td class="name-cell">
												{{
													staff.lname +
													" " +
													staff.fname +
													" " +
													staff.mname
												}}
											</td>
											<td>
												<span class="employment-type-badge">{{
													staff.employmentType
												}}</span>
											</td>
											<td>{{ staff.experience }}</td>
											<td>{{ staff.position }}</td>
											<td>
												<div class="action-wrapper">
													<button class="btn btn-action" @click="
														toggleActionMenu(
															index
														)
														">
														⋮
													</button>
													<div v-if="
														activeActionIndex ===
														index
													" class="action-popup">
														<span class="popup-item edit" @click.stop="
															editStaff(
																staff,
																index
															)
															">Edit</span>

														<span class="popup-item delete" @click.stop="
															deleteStaff(
																staff,
																index
															)
															">Delete</span>
													</div>
												</div>
											</td>
										</tr>
									</template>
									<tr v-else>
										<td colspan="6" class="alert alert-info text-center">
											<h6>No Staff Added Yet</h6>
										</td>
									</tr>
								</tbody>
							</table>
						</div>

						<div class="navigation-buttons">
							<button type="button" class="btn btn-outline-success" @click="goBack">
								<img src="/assets/images/ogsqimages/arrowleft.png" alt="Back" class="arrow-icon me-2" />
								Back
							</button>
							<button type="submit" class="btn submit-btn" @click="submitForm" :disabled="!isSubmit">
								Submit
							</button>
						</div>
					</div>
				</div>
			</div>

			<!-- Modal -->
			<AddStaffModal :is-open="isModalOpen" @close="hideModal" @submit="handleAddStaff"
				:editingStaffData="editingStaffData" :isEditing="isEditing" />
		</div>
		<Footer />
	</div>
</template>

<script>
import ProgressBar from "../TSPRegistration/Partials/ProgressBar.vue";
import Nav from "../Partials/NavBar.vue";
import Footer from "../Partials/Footer.vue";
import AddStaffModal from "../TSPRegistration/Partials/AddStaffModal.vue";
import toastr from "toastr";

export default {
	name: "RegistrationStepFour",
	components: {
		ProgressBar,
		Nav,
		Footer,
		AddStaffModal,
	},
	data() {
		return {
			isModalOpen: false,
			activeActionIndex: null,
			editingStaffIndex: null,
			isEditing: false,
			editingStaffData: null,
			formData: {
				staffList: [],
			},
			isSubmit: false,
			refreshKey: 0,
		};
	},

	methods: {
		showModal() {
			this.isModalOpen = true;
			this.isEditing = false;
			this.editingStaffIndex = null;
			this.editingStaffData = null;
		},

		hideModal() {
			this.isModalOpen = false;
			this.isEditing = false;
			this.editingStaffIndex = null;
			this.editingStaffData = null;
			// this.formData = {};
		},

		editStaff(staff, index) {
			this.editingStaffIndex = index;
			this.editingStaffData = { ...staff };
			this.isModalOpen = true;
			this.isEditing = true;
			this.activeActionIndex = null;
		},

		handleAddStaff(staffData) {

			if (!this.formData) {
				this.formData = {};
			}

			if (!Array.isArray(this.formData.staffList)) {
				this.formData.staffList = [];
			}


			if (this.isEditing && this.editingStaffIndex !== null) {
				this.$set(this.formData.staffList, this.editingStaffIndex, {
					...staffData,
				});
			} else {
				this.formData.staffList.push({ ...staffData });
			}
			const storageKey = "t$pdvshs/#";
			let existData = localStorage.getItem(storageKey);

			let storedData = existData ? JSON.parse(existData) : {};

			storedData.staffList = storedData.staffList || [];
			storedData.staffList = [
				...storedData.staffList,
				...this.formData.staffList,
			];

			localStorage.setItem(storageKey, JSON.stringify(storedData));

			this.hideModal();

			this.isSubmit =
				Array.isArray(this.formData.staffList) &&
				this.formData.staffList.length > 0;
		},

		goBack() {
			this.$inertia.visit(route("requirements"));
		},
		submitForm() {
			let staffList = {
				staffList: this.formData?.staffList,
			};

			const storageKey = "t$pdvshs/#";
			let existData = localStorage.getItem(storageKey);

			if (existData) {
				let formData = JSON.parse(existData);

				let data = { ...formData, ...staffList };

				// return console.log(data);


				this.$swal({
					icon: "info",
					title: "You Are About To Submit This Application",
					text: "Are you sure you want to perform this operation?",
					showCancelButton: true,
					confirmButtonText: "Yes Submit!",
					cancelButtonText: "No, Exit!",
					cancelButtonColor: "#d92550",
					showCloseButton: true,
				}).then((result) => {
					if (result.value) {
						this.loading = true;

						let form = new FormData();
						form.append("adminEmail", data.adminEmail);
						form.append("firstName", data.firstName);
						form.append("lastName", data.surName);
						form.append("middleName", data.middleName);
						form.append("adminPhone", data.adminPhone);
						form.append("gender", data.gender);

						form.append("organizationName", data.organizationName);
						form.append(
							"classroomsAvailable",
							data.classroomsAvailable
						);
						form.append(
							"facilities",
							JSON.stringify(data.facilities)
						);
						form.append("officesAvailable", data.officesAvailable);
						form.append("email", data.emailAddress);
						form.append("isLocationOwned", data.isLocationOwned);
						form.append("emailAddress", data.emailAddress);
						form.append("localGovernment", data.localGovernment);
						form.append(
							"organization_agreement",
							data.organization_agreement
						);
						form.append("phoneNumber", data.phoneNumber);
						form.append("trainingCenter", data.trainingCenter);
						form.append(
							"tradeData",
							JSON.stringify(data.tradeData)
						);

						// Handle CAC certificate from localStorage (Base64 to File)
						const storageKey = "t$pdvshs/#";
						const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
						
						const b64toBlob = (b64Data, contentType='', sliceSize=512) => {
							const byteCharacters = atob(b64Data.split(',')[1]);
							const byteArrays = [];
							for (let offset = 0; offset < byteCharacters.length; offset += sliceSize) {
								const slice = byteCharacters.slice(offset, offset + sliceSize);
								const byteNumbers = new Array(slice.length);
								for (let i = 0; i < slice.length; i++) {
									byteNumbers[i] = slice.charCodeAt(i);
								}
								const byteArray = new Uint8Array(byteNumbers);
								byteArrays.push(byteArray);
							}
							const blob = new Blob(byteArrays, {type: contentType});
							return blob;
						};

						if (saved.cacCertificate && saved.cacCertificateName && saved.cacCertificateType) {
							const blob = b64toBlob(saved.cacCertificate, saved.cacCertificateType);
							const file = new File([blob], saved.cacCertificateName, { type: saved.cacCertificateType });
							form.append('cacCertificate', file);
						}
						
						if (saved.qaaCertificate && saved.qaaCertificateName && saved.qaaCertificateType) {
							const blob = b64toBlob(saved.qaaCertificate, saved.qaaCertificateType);
							const file = new File([blob], saved.qaaCertificateName, { type: saved.qaaCertificateType });
							form.append('qaaCertificate', file);
						}

						data.staffList.forEach((staff, index) => {
							form.append(
								`staffList[${index}][fname]`,
								staff.fname
							);
							form.append(
								`staffList[${index}][lname]`,
								staff.lname
							);
							form.append(
								`staffList[${index}][mname]`,
								staff.mname
							);
							form.append(
								`staffList[${index}][phone]`,
								staff.phone
							);
							form.append(
								`staffList[${index}][email]`,
								staff.email
							);
							form.append(
								`staffList[${index}][experience]`,
								staff.experience
							);
							form.append(
								`staffList[${index}][position]`,
								staff.position
							);
							form.append(
								`staffList[${index}][gender]`,
								staff.gender
							);
							form.append(
								`staffList[${index}][employmentType]`,
								staff.employmentType
							);
							form.append(
								`staffList[${index}][qualification]`,
								staff.qualification
							);
							form.append(
								`staffList[${index}][date]`,
								staff.date
							);
							form.append(
								`staffList[${index}][staffCategory]`,
								staff.staffCategory
							);

							// Append Files (No changes here)
							if (staff.files.cv) {
								form.append(
									`staffList[${index}][cv]`,
									staff.files.cv
								);
							}
							if (staff.files.degree) {
								form.append(
									`staffList[${index}][degree]`,
									staff.files.degree
								);
							}
							if (staff.files.employment) {
								form.append(
									`staffList[${index}][employment]`,
									staff.files.employment
								);
							}
							if (staff.files.previousExperience) {
								form.append(
									`staffList[${index}][previousExperience]`,
									staff.files.previousExperience
								);
							}		
							if (staff.files.cacCertificate) {
								form.append(
									`staffList[${index}][cacCertificate]`,
									staff.files.cacCertificate
								);
							}
							if (staff.files.level1QaaCertificate) {
								form.append(
									`staffList[${index}][level1QaaCertificate]`,
									staff.files.level1QaaCertificate
								);
							}
							if (staff.files.level3QaaCertificate) {
								form.append(
									`staffList[${index}][level3QaaCertificate]`,
									staff.files.level3QaaCertificate
								);
							}
							if (staff.files.iqamCertificate) {
								form.append(
									`staffList[${index}][iqamCertificate]`,
									staff.files.iqamCertificate
								);
							}
						});

						axios
							.post("/ogsq/create_train_center", form)
							.then((res) => {
								if (res.status == 200) {
									toastr.success(res.data.message);
									localStorage.removeItem("t$pdvshs/#");

									this.$inertia.visit(route("tsp"));
								}
							})
							.catch((err) => {
								this.$swal(
									"Error",
									err.response.data.message,
									"error"
								);
							})
							.finally(() => {
								this.loading = false;
							});
					} else {
						this.$swal("Cancelled", "Operation Cancelled", "info");
					}
				});

				// localStorage.setItem(storageKey, JSON.stringify(formData));
			}

			//
		},
		toggleActionMenu(index) {
			this.activeActionIndex =
				this.activeActionIndex === index ? null : index;
		},
		viewStaff(staff) {
			this.activeActionIndex = null;
		},
		deleteStaff(staff, index) {
			if (Array.isArray(this.formData.staffList)) {
				this.formData.staffList.splice(index, 1);
				localStorage.setItem(
					"t$pdvshs/#",
					JSON.stringify(this.formData)
				);
				this.activeActionIndex = null;
				toastr.success("Staff deleted successfully.");
				this.isSubmit = this.formData.staffList.length > 0;
			}
		},
	},
	watch: {
		formData: {
			deep: true,
			handler(newVal) {
				localStorage.setItem("t$pdvshs/#", JSON.stringify(newVal));
			},
		},
	},
	mounted() {
		this.$nextTick(() => window.scrollTo(0, 0));
		const savedFormData = localStorage.getItem("t$pdvshs/#");

		if (savedFormData) {
			this.formData = JSON.parse(savedFormData);
			this.isSubmit =
				Array.isArray(this.formData.staffList) &&
				this.formData.staffList.length > 0;
		} else {
			this.$inertia.visit(route("registration"));
		}
	},
};
</script>

<style scoped>
.registration-step-four {
	display: flex;
	width: 100%;
	height: auto;
	background: #edf0f9;
	margin: 0;
	padding: 0;
}

.registration-image {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

/* .form-section {
  background: #edf0f9;
  min-height: 100vh;
  padding: 0 1rem;
} */

/* .form-content {
  width: 100%;
} */

.info-title {
	font-size: 1.5rem;
	font-weight: 500;
	color: #333;
	margin: 0;
}

.btn-add-new {
	background: #118e34;
	color: white;
	border: none;
	padding: 6px 14px;
	font-size: 0.9rem;
	border-radius: 4px;
	width: 50px !important;
}

/* .btn-add-new:hover {
	background: #28a745;
	color: white;
	border: none;
	padding: 6px 14px;
	font-size: 0.9rem;
	border-radius: 4px;
} */

.table-container {
	background: #fff;
	border-radius: 8px;
	padding: 1.5rem;
	margin-bottom: 2rem;
	width: 92%;
	margin-left: 1rem;
}

/* .table {
  width: 100%;
  margin: 0;
} */

.table th {
	color: #333;
	background-color: #d9d9d9;
	font-weight: 500;
	padding: 1rem;
	border: none;
	font-size: 0.95rem;
}

/*
.table td {
  padding: 1rem;
  border-top: 1px solid #dee2e6;
  vertical-align: middle;
  color: #666;
  font-size: 0.95rem;
} */

/* .name-cell {
  min-width: 180px;
  white-space: nowrap;
} */

.btn-action {
	color: #666;
	font-size: 1.2rem;
	padding: 0;
	background: none;
	border: none;
	font-weight: bold;
}

.navigation-buttons {
	display: flex;
	justify-content: space-between;
	padding: 2rem 4rem;
	/* margin-top: 1rem; */
}

.back-btn {
	border: 1px solid #118e34;
	color: #118e34;
	padding: 8px 24px;
	display: flex;
	align-items: center;
}

.back-btn:hover {
	color: #118e34;
	border: 1px solid #0ff851;
}

.submit-btn {
	background: #118e34;
	border: none;
	color: white;
	padding: 8px 24px;
}

.submit-btn:hover {
	background: #28a745;
	color: white;
}

.arrow-icon {
	width: 20px;
	height: 20px;
	margin-right: 8px;
}

.action-wrapper {
	position: relative;
	display: inline-block;
}

.action-popup {
	position: absolute;
	bottom: 100%;
	right: 0;
	background: white;
	border-radius: 4px;
	box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
	padding: 4px 0;
	min-width: 80px;
	margin-bottom: 5px;
	z-index: 9999;
}

.action-popup::after {
	content: "";
	position: absolute;
	top: 100%;
	right: 10px;
	border-width: 5px;
	border-style: solid;
	border-color: white transparent transparent transparent;
}

.popup-item {
	display: block;
	padding: 4px 12px;
	font-size: 0.85rem;
	color: #333;
	cursor: pointer;
	transition: background-color 0.2s;
	text-align: left;
	white-space: nowrap;
}

.popup-item:hover {
	background-color: #f8f9fa;
}

.employment-type-badge {
	font-size: 0.8rem;
}

.popup-item.delete {
	color: #dc3545;
}

.popup-item.delete:hover {
	background-color: #fff5f5;
}

.popup-item.edit {
	color: #118e34;
}

.popup-item.edit:hover {
	background-color: #f0fff4;
}

/* .table thead {
  position: relative;
  z-index: 1;
} */

/* .table-responsive {
  position: relative;
  z-index: 1;
} */

.modal {
	z-index: 1050;
	/* Ensure modal is above other content */
}

.modal-backdrop {
	z-index: 1040;
	/* Below modal but above rest of page */
}

@media (max-width: 1200px) {
	/* .form-section {
    padding: 0 0.5rem;
  } */

	.navigation-buttons {
		padding: 1.5rem 2rem;
	}

	.info-title {
		font-size: 1.3rem;
	}
}

@media (max-width: 992px) {
	.registration-step-four {
		flex-direction: column;
	}

	.image-section {
		display: none;
	}

	/* .form-section {
    width: 100%;
    min-height: auto;
    padding: 1rem;
  } */

	/* .form-section.col-7,
  .image-section.col-5 {
    width: 100%;
    max-width: 100%;
    flex: 0 0 100%;
  } */

	.navigation-buttons {
		padding: 1.5rem;
		margin-top: 2rem;
	}
}

@media (max-width: 768px) {
	.info-title {
		font-size: 1.2rem;
	}

	.btn-add-new {
		font-size: 0.8rem;
		padding: 5px 10px;
	}

	/* .table th,
  .table td {
    padding: 0.75rem;
    font-size: 0.85rem;
  } */

	.rank-badge {
		padding: 2px 15px;
		font-size: 0.8rem;
	}

	.navigation-buttons {
		padding: 1rem;
		flex-direction: column;
		gap: 1rem;
	}

	.back-btn,
	.submit-btn {
		width: 100%;
		justify-content: center;
	}
}

@media (max-width: 576px) {
	/* .form-content {
    padding: 0;
  } */

	.info-title {
		font-size: 1.1rem;
	}

	/* .table-responsive {
    margin: 0;
    padding: 0.25rem;
  }

  .table {
    font-size: 0.8rem;
  } */

	/* .table th,
  .table td {
    padding: 0.5rem;
    font-size: 0.8rem;
  } */

	/* .name-cell {
    min-width: 120px;
  } */

	.rank-badge {
		padding: 2px 10px;
		font-size: 0.75rem;
	}

	/* .d-flex.justify-content-between {
    padding: 0.5rem !important;
    flex-direction: column;
    gap: 1rem;
  } */

	.btn-add-new {
		width: 100%;
	}
}

@media (max-width: 480px) {
	/* .table-responsive {
    overflow-x: auto;
  }

  .table {
    min-width: 500px;
  } */

	.navigation-buttons {
		margin-top: 1rem;
		padding: 0.5rem;
	}
}
</style>
