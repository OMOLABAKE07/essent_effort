<template>
	<div class="main-card card">
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<!-- <form @submit.prevent="submitForm">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mt-2 mb-1">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Treat Status</span>
              </div>
              <select
                name=""
                class="form-control custom-select"
                v-model="form.batch_status"
                required
              >
                <option value="">--Select Process Status--</option>
                <option value="approved">Approve</option>
                <option value="declined">Decline</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
      </div>
    </form> -->
		<div class="card-body">
			<h5 class="card-title">Student Certifications</h5>
			<pre v-if="false">{{ form }}</pre>
			<div v-if="form.certifications && form.certifications.length > 0">
				<div
					v-for="(certification, certIndex) in form.certifications"
					:key="certIndex"
					class="mb-4 p-3 border rounded"
				>
					<div
						class="d-flex justify-content-between align-items-center mb-3"
					>
						<h6 class="font-weight-bold mb-0">
							Level: {{ certification.registered_level }}
						</h6>
						<button
							class="btn btn-success btn-sm"
							@click="generateCertificate(certIndex)"
						>
							Generate Certificate
						</button>
					</div>
					<div class="table-responsive">
						<table
							class="table table-bordered table-striped table-hover"
						>
							<thead class="thead-dark">
								<tr>
									<th>Unit Name</th>
									<th>Status</th>
									<th>Credit</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
								<tr
									v-for="(
										unit, unitIndex
									) in certification.registered_units"
									:key="unitIndex"
								>
									<td>{{ unit.unit_name }}</td>
									<td>
										<span
											:class="{
												badge: true,
												'badge-success':
													unit.status === 'approved',
												'badge-warning':
													unit.status === 'pending',
												'badge-danger':
													unit.status === 'declined',
											}"
										>
											{{ unit.status }}
										</span>
									</td>
									<td>{{ unit.credit }}</td>
									<td>
										<button
											class="btn btn-primary btn-sm"
											@click="
												openStatusModal(
													certIndex,
													unitIndex,
													unit
												)
											"
										>
											Change Status
										</button>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<div v-else class="alert alert-info">
				No certification data available for this student.
			</div>
		</div>

		<!-- Status Change Modal -->
		<div
			class="modal fade show"
			tabindex="-1"
			role="dialog"
			v-if="showStatusModal"
			style="display: block; background-color: rgba(0, 0, 0, 0.5)"
			@click.self="closeStatusModal"
		>
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Change Unit Status</h5>
						<button
							type="button"
							class="close"
							@click="closeStatusModal"
						>
							<span>&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label>Unit: {{ currentUnit?.unit_name }}</label>
						</div>
						<div class="form-group">
							<label for="statusSelect">Select New Status</label>
							<select
								class="form-control"
								id="statusSelect"
								v-model="newStatus"
							>
								<option value="pending">Pending</option>
								<option value="approved">Approved</option>
								<option value="declined">Rejected</option>
							</select>
						</div>
						<div class="form-group" v-if="newStatus === 'approved'">
							<label for="creditInput">Credit Value</label>
							<input
								type="number"
								class="form-control"
								id="creditInput"
								v-model="unitCredit"
								placeholder="Enter credit value"
								min="0"
								step="0.1"
							/>
						</div>
					</div>
					<div class="modal-footer">
						<button
							type="button"
							class="btn btn-secondary"
							@click="closeStatusModal"
						>
							Cancel
						</button>
						<button
							type="button"
							class="btn btn-primary"
							@click="updateUnitStatus"
						>
							Change Status
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
	faTrashAlt,
	faCheck,
	faCalendarAlt,
	faAngleDown,
	faAngleUp,
	faTh,
	faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
	faTrashAlt,
	faCheck,
	faAngleDown,
	faAngleUp,
	faTh,
	faCalendarAlt,
	faQrcode
);

export default {
	components: {
		"font-awesome-icon": FontAwesomeIcon,
		VueElementLoading,
	},
	props: ["my_modal", "current"],
	data() {
		// Ensure we have a proper form structure
		const formData = {
			...this.current,
			certifications: Array.isArray(this.current.certifications)
				? this.current.certifications
				: [],
		};

		return {
			form: formData,
			loading: false,
			filters: {},
			errors: {},
			lgas: {},
			skill_area: {},
			qualifications: [],
			// Modal data
			showStatusModal: false,
			currentCertIndex: null,
			currentUnitIndex: null,
			currentUnit: null,
			currentCertification: null,
			newStatus: "pending",
			unitCredit: 0,
		};
	},
	watch: {
		current: {
			handler(newVal) {
				console.log("Current prop updated:", newVal);
				// Update form when current prop changes
				this.form = {
					...newVal,
					certifications: Array.isArray(newVal.certifications)
						? newVal.certifications
						: [],
				};
			},
			deep: true,
		},
	},
	methods: {
		submitForm() {
			this.$swal({
				icon: "info",
				title: `You Are About To  ${
					this.form.batch_status == "approved" ? "Approve" : "Decline"
				} This Application`,
				text: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					let data = {
						batch_status: this.form.batch_status,
						ogsq_student_id: this.form.ogsq_student_id,
						reg_id: this.form.reg_id,
						organization_id: this.form.organization_id,
						batch_no: this.form.batch_no,
					};

					this.loading = true;
					axios
						.post(
							"/ogsq/training_center/admin/certificate/treat_status",
							{
								data: data,
							}
						)
						.then((res) => {
							this.loading = false;
							toastr.success("Application Treated successfully.");
							eventBus.$emit("reload");
							this.closeMe();
						})
						.catch((err) => {
							this.loading = false;
							this.errors = err.response?.data?.errors || {};
						})
						.finally(() => {});
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},

		// New method to generate certificate
		generateCertificate(certIndex) {
			// Prevent multiple simultaneous requests
			if (this.loading) {
				toastr.warning(
					"Certificate generation in progress. Please wait."
				);
				return;
			}

			console.log("Generating certificate for index:", certIndex);
			console.log("Form data:", this.form);
			console.log("Certifications array:", this.form.certifications);

			// Check if form exists
			if (!this.form) {
				toastr.error(
					"Form data is missing. Cannot generate certificate."
				);
				console.error("Form data is missing");
				return;
			}

			// Check if certifications array exists
			if (
				!this.form.certifications ||
				!Array.isArray(this.form.certifications)
			) {
				toastr.error(
					"Certifications data is missing or invalid. Cannot generate certificate."
				);
				console.error(
					"Certifications data is missing or invalid:",
					this.form.certifications
				);
				return;
			}

			// Check if certIndex is valid
			if (certIndex < 0 || certIndex >= this.form.certifications.length) {
				toastr.error(
					"Invalid certificate index. Cannot generate certificate."
				);
				console.error(
					"Invalid certificate index:",
					certIndex,
					"Available indices:",
					this.form.certifications.length
				);
				return;
			}

			const cert = this.form.certifications[certIndex];

			// console.log("Certificate object:", cert);

			// Check if cert object exists
			if (!cert) {
				toastr.error(
					"Certificate data is missing. Cannot generate certificate."
				);
				console.error(
					"Certificate data is missing at index:",
					certIndex
				);
				return;
			}

			// Check if cert object has required properties
			if (typeof cert !== "object") {
				toastr.error(
					"Certificate data is invalid. Cannot generate certificate."
				);
				console.error("Certificate data is not an object:", cert);
				return;
			}

			// Prepare data for certificate generation
			const requestData = {
				certification_id: cert.id || null,
				registration_id: this.form.reg_id || this.form.id, // Fallback to form.id if reg_id doesn't exist
				skill_area_id: cert.skill_area_id,
				qualification_id: cert.qualification_id,
				level: cert.registered_level,
			};

			// Log the request data for debugging
			console.log("Certificate request data:", requestData);

			// Validate required data
			if (!requestData.certification_id) {
				toastr.error(
					"Certificate ID is missing. Cannot generate certificate."
				);
				console.error(
					"Certificate ID is missing. Certificate object:",
					cert
				);
				return;
			}

			// Validate other required fields
			if (!requestData.registration_id) {
				toastr.error(
					"Registration ID is missing. Cannot generate certificate."
				);
				console.error(
					"Registration ID is missing. Form data:",
					this.form
				);
				return;
			}

			if (!requestData.skill_area_id) {
				toastr.error(
					"Skill area ID is missing. Cannot generate certificate."
				);
				console.error(
					"Skill area ID is missing. Certificate object:",
					cert
				);
				return;
			}

			if (!requestData.qualification_id) {
				toastr.error(
					"Qualification ID is missing. Cannot generate certificate."
				);
				console.error(
					"Qualification ID is missing. Certificate object:",
					cert
				);
				return;
			}

			if (!requestData.level) {
				toastr.error("Level is missing. Cannot generate certificate.");
				console.error("Level is missing. Certificate object:", cert);
				return;
			}

			this.loading = true;

			// Make API call to generate certificate
			axios
				.post(
					"/ogsq/training_center/admin/certificate/generate_ogsq_certificate",
					requestData,
					{
						responseType: "blob", // Important for handling PDF download
					}
				)
				.then((response) => {
					// Log response for debugging
					console.log("Certificate generation response:", response);

					// Create a blob URL for the PDF
					const url = window.URL.createObjectURL(
						new Blob([response.data])
					);
					const link = document.createElement("a");
					link.href = url;
					link.setAttribute(
						"download",
						`ogsq_certificate_${requestData.certification_id}.pdf`
					);
					document.body.appendChild(link);
					link.click();
					link.remove();
					window.URL.revokeObjectURL(url);

					toastr.success(
						"Certificate generated and downloaded successfully."
					);
				})
				.catch((err) => {
					console.error("Certificate generation error:", err);
					toastr.error(
						"Failed to generate certificate: " +
							(err.response?.data?.message ||
								err.message ||
								"Unknown error")
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},

		// Open status change modal
		openStatusModal(certIndex, unitIndex, unit) {
			this.currentCertIndex = certIndex;
			this.currentUnitIndex = unitIndex;
			this.currentUnit = unit;
			this.currentCertification = this.form.certifications[certIndex];
			this.newStatus = unit.status;
			// Set credit value if it exists in the unit data
			this.unitCredit = unit.credit || 0;
			this.showStatusModal = true;
		},

		// Close status change modal
		closeStatusModal() {
			this.showStatusModal = false;
			this.currentCertIndex = null;
			this.currentUnitIndex = null;
			this.currentUnit = null;
			this.currentCertification = null;
			this.newStatus = "pending";
			this.unitCredit = 0;
		},

		// Update unit status via API
		updateUnitStatus() {
			if (
				this.currentCertIndex === null ||
				this.currentUnitIndex === null
			) {
				toastr.error("Invalid certification or unit index.");
				return;
			}

			const cert = this.currentCertification;
			const unit = this.currentUnit;

			// Prepare data for API call
			const requestData = {
				registration_id: this.form.reg_id,
				skill_area: cert.skill_area_id,
				skill_qualification: cert.qualification_id,
				level: cert.registered_level,
				unit_name: unit.unit_name,
				current_status: unit.status,
				new_status: this.newStatus,
				certification_id: cert.id,
				credit: this.newStatus === "approved" ? this.unitCredit : null,
			};

			this.loading = true;

			// Make API call to update unit status
			axios
				.post(
					"/ogsq/training_center/admin/certificate/update_student_registered_unit_status",
					requestData
				)
				.then((res) => {
					// Update the status in the local data
					unit.status = this.newStatus;
					if (this.newStatus === "approved") {
						unit.credit = parseFloat(this.unitCredit) || 0;
					}

					toastr.success(
						`Status for unit "${unit.unit_name}" updated to ${this.newStatus}.`
					);
					// Update credit value from response if provided
					if (res.data.data && res.data.data.credit !== undefined) {
						unit.credit = res.data.data.credit;
					}
					this.closeStatusModal();
					eventBus.$emit("reload");
				})
				.catch((err) => {
					toastr.error(
						"Failed to update unit status: " +
							(err.response?.data?.message || err.message)
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},

		closeMe() {
			this.my_modal.hide("treat");
		},
	},

	mounted() {},
};
</script>
