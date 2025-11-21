<template :key="refreshKey">
	<div class="main-card card" :key="refreshKey">
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>

		<form @submit.prevent="submitForm">
			<div class="card-body">
				<div class="row">
					<div class="col-md-12 mt-2 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Sector Name</span
								>
							</div>
							<input
								placeholder="Input Sector Name"
								type="text"
								class="form-control"
								v-model="form.sector"
							/>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Qualification Name</span
								>
							</div>
							<input
								placeholder="Input Qualification Name"
								type="text"
								class="form-control"
								v-model="newQualification"
							/>
							<div class="input-group-append">
								<button
									class="btn btn-primary"
									type="button"
									@click.prevent="addQualification()"
									:disabled="newQualification == ''"
								>
									Add
								</button>
							</div>
						</div>
					</div>

					<div class="col-md-12 mb-3">
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th width="5%">#</th>
										<th width="30%">Qualification Name</th>
										<th width="50%">Levels</th>
										<th width="5%">Actions</th>
									</tr>
								</thead>

								<tbody v-if="form.qualification.length > 0">
									<tr
										v-for="(
											qua, index
										) in form.qualification"
										:key="index"
									>
										<td>{{ index + 1 }}</td>

										<td>
											<input
												type="text"
												class="form-control"
												v-model="qua.qualification_name"
											/>
										</td>

										<!-- Levels column: each level + settings icon -->
										<td>
											<div
												v-if="
													qua.levels &&
													qua.levels.length
												"
											>
												<div
													v-for="(
														level, levIndex
													) in qua.levels"
													:key="levIndex"
													class="d-flex align-items-center mb-1"
												>
													<span
														class="badge badge-dark d-flex align-items-center"
													>
														{{
															typeof level ===
															"object"
																? Object.values(
																		level
																  )[0]
																: level
														}}
													</span>
													<button
														type="button"
														class="btn btn-sm btn-alternate ml-2 p-1"
														v-b-tooltip.hover
														title="Add Unit"
														@click="
															openManageUnitModal(
																qua,
																levIndex
															)
														"
														style="line-height: 0.8"
													>
														Manage
														Unit<font-awesome-icon
															:icon="[
																'fas',
																'plus',
															]"
														/>
													</button>
												</div>
											</div>

											<span
												v-else
												class="badge badge-info"
												>No Level Attached</span
											>
										</td>

										<td>
											<div
												class="btn-actions-pane-right actions-icon-btn"
											>
												<b-dropdown
													toggle-class="btn-icon btn-icon-only"
													variant="link"
													right
												>
													<span slot="button-content">
														<font-awesome-icon
															icon="th"
														/>
													</span>

													<!-- Keep set levels option -->
													<div>
														<button
															type="button"
															tabindex="0"
															class="dropdown-item"
															@click.prevent="
																setCurrent(
																	qua,
																	index
																)
															"
														>
															<i
																class="dropdown-icon lnr-inbox"
															></i>
															<span
																>Set
																Levels</span
															>
														</button>
													</div>

													<!-- Remove qualification -->
													<div>
														<button
															type="button"
															tabindex="0"
															class="dropdown-item"
															@click="
																removeQualification(
																	qua,
																	index
																)
															"
														>
															<i
																class="dropdown-icon lnr-trash"
															></i>
															<span>Remove</span>
														</button>
													</div>
												</b-dropdown>
											</div>
										</td>
									</tr>
								</tbody>

								<tbody v-else>
									<tr>
										<td
											colspan="4"
											class="alert alert-danger text-center"
										>
											No schedule available
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div class="d-block text-right card-footer">
				<button
					type="button"
					class="mr-2 btn btn-link btn-sm"
					@click="closeMe"
				>
					Cancel
				</button>
				<button type="submit" class="btn btn-primary btn-sm">
					Update Skill Area
				</button>
			</div>
		</form>

		<!-- Modal: Add Qualification Level (existing behavior) -->
		<b-modal
			:id="`create-skill_lvl` + selected"
			size="md"
			hide-footer
			title="Add Qualification Level"
			ref="lvlModal"
		>
			<Level
				:my_modal="this.$bvModal"
				:qualification="selectedQuali"
				:selected="selected"
				:edit="true"
				@qualificationLvl="handleQualificationLvl"
			/>
		</b-modal>

		<!-- NEW: Manage Unit Modal -->
		<b-modal
			id="manage-unit-modal"
			size="lg"
			hide-footer
			:title="`Manage Units for ${modalTitleContext}`"
			ref="manageUnit"
		>
			<div>
				<!-- ADD BUTTON AT TOP -->
				<div class="d-flex mb-3 align-items-center">
					<div class="flex-grow-1">
						<strong>Units for: </strong> {{ modalTitleContext }}
					</div>

					<div>
						<!-- input + add on top as requested -->
						<div class="input-group">
							<input
								type="text"
								class="form-control"
								placeholder="New unit"
								v-model="newUnit"
								@keyup.enter="addUnitTop"
							/>
							<div class="input-group-append">
								<button
									class="btn btn-primary"
									:disabled="!newUnit"
									@click="addUnitTop"
								>
									Add Unit
								</button>
							</div>
						</div>
					</div>
				</div>

				<!-- Units list -->
				<div class="table-responsive">
					<table class="table table-striped table-bordered">
						<thead class="thead">
							<tr>
								<td width="95%">Unit Name</td>
								<td width="5%">Action</td>
							</tr>
						</thead>
						<tbody class="tbody">
							<tr
								v-for="(unit, uIndex) in editingUnits"
								:key="uIndex"
							>
								<td>{{ unit }}</td>
								<td>
									<button
										class="btn btn-sm btn-outline-danger"
										@click="removeUnit(uIndex)"
									>
										Remove
									</button>
								</td>
							</tr>

							<tr
								v-if="editingUnits.length === 0"
								class="text-muted"
							>
								<td>No units added yet</td>
							</tr>
						</tbody>
					</table>
				</div>

				<!-- Save button -->
				<div class="mt-3 text-right">
					<button
						class="btn btn-secondary mr-2"
						@click="$bvModal.hide('manage-unit-modal')"
					>
						Close
					</button>
					<button class="btn btn-primary" @click="saveUnits">
						Save Units
					</button>
				</div>
			</div>
		</b-modal>
	</div>
</template>

<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import Level from "./Level.vue";
// ViewEditUnits removed on purpose as requested
import { library } from "@fortawesome/fontawesome-svg-core";
import {
	faTrashAlt,
	faCheck,
	faCalendarAlt,
	faAngleDown,
	faAngleUp,
	faTh,
	faQrcode,
	faCog,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
	faTrashAlt,
	faCheck,
	faAngleDown,
	faAngleUp,
	faTh,
	faCalendarAlt,
	faQrcode,
	faCog
);

export default {
	components: {
		VueMask,
		ImageUpload,
		VueElementLoading,
		Level,
		"font-awesome-icon": FontAwesomeIcon,
	},
	props: ["my_modal", "current"],
	data() {
		return {
			form: {
				sector: "",
				qualification: [],
			},
			sts: false,
			loading: false,
			filters: {},
			newQualification: "",
			errorMessage: {},
			selected: 0,
			selectedQuali: {},
			refreshKey: 0,

			// Manage Unit modal state
			activeQualification: null,
			activeLevelIndex: null,
			modalTitleContext: "",
			editingUnits: [],
			newUnit: "",
		};
	},
	methods: {
		removeQualification(qua, idx) {
			if (qua.id) {
				this.$swal({
					icon: "info",
					title: "Are you Sure you want to delete?",
					showCancelButton: true,
					confirmButtonText: "Yes Continue!",
					cancelButtonText: "No, I Dont!",
					cancelButtonColor: "#d92550",
					showCloseButton: true,
				}).then((result) => {
					if (result.value) {
						this.loading = true;
						axios
							.delete(
								route("ogsq.skill_area.delete_qualification", {
									id: qua.id,
								})
							)
							.then((res) => {
								toastr.success(res.data.message);
								this.$emit("dcreate");
							})
							.catch((err) => {
								if (
									err.response &&
									err.response.data &&
									err.response.data.type == "exist"
								) {
									toastr.error(err.response.data.message);
								}
								console.log(
									err.response
										? err.response.data.message
										: err
								);
							})
							.finally(() => {
								this.loading = false;
								this.refreshKey += 1;
							});
					} else {
						this.$swal("Cancelled", "Operation Cancelled", "info");
					}
				});
			} else {
				this.form.qualification.splice(idx, 1);
				toastr.success("Removed Successfully !!!");
			}
		},

		setCurrent(qua, index) {
			this.selected = index;
			this.selectedQuali = qua;

			this.$nextTick(() => {
				this.my_modal.show(`create-skill_lvl` + index);
			});
		},

		/* ------------------ Manage Unit modal methods ------------------ */
		openManageUnitModal(qua, levelIndex) {
			this.activeQualification = qua;
			this.activeLevelIndex = levelIndex;

			const levelName =
				typeof qua.levels[levelIndex] === "object"
					? Object.values(qua.levels[levelIndex])[0]
					: qua.levels[levelIndex];
			this.modalTitleContext = `${levelName} — ${qua.qualification_name}`;

			// Load existing units if present
			this.editingUnits = [];
			if (qua.units && qua.units[levelName]) {
				// clone to avoid mutating original until saved
				this.editingUnits = Array.isArray(qua.units[levelName])
					? [...qua.units[levelName]]
					: [];
			}

			this.newUnit = "";

			this.$nextTick(() => {
				this.$bvModal.show("manage-unit-modal");
			});
		},

		addUnitTop() {
			if (!this.newUnit || !this.newUnit.trim()) return;
			this.editingUnits.push(this.newUnit.trim());
			this.newUnit = "";
		},

		addUnit() {
			// backward compatible alias
			this.addUnitTop();
		},

		removeUnit(index) {
			// Get the unit to be removed
			const unitToRemove = this.editingUnits[index];

			// Get the level name
			const levelName =
				typeof this.activeQualification.levels[
					this.activeLevelIndex
				] === "object"
					? Object.values(
							this.activeQualification.levels[
								this.activeLevelIndex
							]
					  )[0]
					: this.activeQualification.levels[this.activeLevelIndex];

			// Check if this is an existing unit (not a newly added one)
			// We can tell by checking if the qualification has units for this level and if the unit exists in the original data
			const originalUnits =
				this.activeQualification.units &&
				this.activeQualification.units[levelName]
					? this.activeQualification.units[levelName]
					: [];

			// Check if unit exists in original data (meaning it was saved previously)
			const isExistingUnit = originalUnits.includes(unitToRemove);

			if (isExistingUnit) {
				// For existing units, make an API call to delete from backend
				this.$swal({
					icon: "warning",
					text: "Are you sure you want to delete this unit from the database?",
					type: "warning",
					showCancelButton: true,
					confirmButtonText: "Yes, Delete!",
					cancelButtonText: "No, Exit!",
					cancelButtonColor: "#d92550",
					showCloseButton: true,
				}).then((result) => {
					if (result.value) {
						axios
							.post(
								route("ogsq.skill_area.delete_unit", {
									qualification_id:
										this.activeQualification.id,
								}),
								{
									level: levelName,
									unit: unitToRemove,
								}
							)
							.then((response) => {
								if (response.data.status) {
									toastr.success(response.data.message);
									// Remove the unit from the local list
									this.editingUnits.splice(index, 1);

									// Also update the original units array to reflect the deletion
									if (
										this.activeQualification.units &&
										this.activeQualification.units[
											levelName
										]
									) {
										const unitIndex =
											this.activeQualification.units[
												levelName
											].indexOf(unitToRemove);
										if (unitIndex > -1) {
											this.activeQualification.units[
												levelName
											].splice(unitIndex, 1);
										}
									}
								} else {
									toastr.error(response.data.message);
								}
							})
							.catch((error) => {
								toastr.error(
									"Error deleting unit: " +
										(error.response?.data?.message ||
											error.message)
								);
							});
					}
				});
			} else {
				// For new units (not yet saved), just remove from local list
				this.editingUnits.splice(index, 1);
			}
		},

		saveUnits() {
			if (!this.activeQualification) return;

			const levelName =
				typeof this.activeQualification.levels[
					this.activeLevelIndex
				] === "object"
					? Object.values(
							this.activeQualification.levels[
								this.activeLevelIndex
							]
					  )[0]
					: this.activeQualification.levels[this.activeLevelIndex];

			if (!this.activeQualification.units)
				this.activeQualification.units = {};

			// ensure clean array
			this.activeQualification.units[levelName] =
				this.editingUnits.filter(
					(u) => u !== undefined && u !== null && u !== ""
				);

			this.$bvModal.hide("manage-unit-modal");
			toastr.success(
				"Units saved locally. Click 'Update Skill Area' to persist to the server."
			);
		},

		/* ------------------ Qualification units handler used by child components (if any) ------------------ */
		handleQualificationUnit(unitData) {
			if (unitData && typeof unitData === "object") {
				const qualificationToUpdate = this.form.qualification.find(
					(q) =>
						q.qualification_name ===
						this.selectedQuali.qualification_name
				);

				if (qualificationToUpdate) {
					if (!qualificationToUpdate.units)
						qualificationToUpdate.units = {};

					if (Array.isArray(unitData.units)) {
						const cleanUnits = unitData.units.filter(
							(unit) =>
								unit !== undefined &&
								unit !== null &&
								unit.trim() !== ""
						);
						qualificationToUpdate.units[unitData.level] =
							JSON.parse(JSON.stringify(cleanUnits));
					} else {
						qualificationToUpdate.units[unitData.level] = [];
					}
				}
			}
		},

		/* ------------------ Level modal callback ------------------ */
		handleQualificationLvl(receive) {
			if (receive && typeof receive === "object") {
				if (!Array.isArray(this.form.qualification))
					this.form.qualification = [];

				if (Array.isArray(receive.levels)) {
					const qualificationToUpdate = this.form.qualification.find(
						(q) =>
							q.qualification_name === receive.qualification_name
					);

					if (qualificationToUpdate) {
						const uniqueLevels = receive.levels.filter(
							(newLevel) => {
								return !qualificationToUpdate.levels.some(
									(existingLevel) =>
										JSON.stringify(existingLevel) ===
										JSON.stringify(newLevel)
								);
							}
						);

						qualificationToUpdate.levels = [
							...(qualificationToUpdate.levels || []),
							...uniqueLevels,
						];
					} else {
						this.form.qualification.push({
							qualification_name: receive.qualification_name,
							levels: [...receive.levels],
						});
					}
				}
			}
		},

		addQualification() {
			this.form.qualification.push({
				qualification_name: this.newQualification,
				levels: [{}],
				units: {},
			});
			this.newQualification = "";
		},

		submitForm() {
			this.loading = true;
			let data = {
				sector: this.form?.sector,
				sector_id: this.form?.sector_id,
				qualification: this.form?.qualification.map((qua) => {
					const formattedUnits = {};
					if (qua?.units) {
						for (const [level, units] of Object.entries(
							qua.units
						)) {
							if (Array.isArray(units)) {
								formattedUnits[level] = JSON.parse(
									JSON.stringify(
										units.filter(
											(unit) =>
												unit !== undefined &&
												unit !== null
										)
									)
								);
							}
						}
					}

					return {
						qualification_name: qua.qualification_name,
						qualification_id: qua.id,
						levels: qua?.levels?.map((level) =>
							typeof level === "object"
								? Object.values(level)[0]
								: level
						),
						units: formattedUnits,
					};
				}),
			};

			this.$swal({
				icon: "warning",
				text: "Are you sure you want to perform this operation?",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Yes Update!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
				showLoaderOnConfirm: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(route("ogsq.skill_area.update_skill_area"), data)
						.then((res) => {
							toastr.success(res.data.message);
							this.closeMe();
							this.$emit("dcreate");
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
					this.loading = false;
				}
			});
		},

		closeMe() {
			this.my_modal.hide("edit-skill_qua");
		},
	},

	mounted() {
		this.form.sector = this.current.sector_name;
		this.form.qualification = this.current.skill_area_qualification || [];
		this.form.sector_id = this.current.id;
	},
};
</script>

<style scoped>
/* Small layout tweaks for the new modal */
.list-group-item {
	word-break: break-word;
}
</style>
