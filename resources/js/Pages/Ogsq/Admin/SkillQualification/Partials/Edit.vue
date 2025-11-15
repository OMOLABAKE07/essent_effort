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
										<th width="25%">Levels</th>
										<th width="22%">Actions</th>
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
										<td>
											<span
												v-if="
													qua.levels &&
													qua.levels.length > 0 &&
													Object.keys(qua.levels[0])
														.length > 0
												"
											>
												<span
													v-for="(
														level, levIndex
													) in qua.levels"
													:key="levIndex"
												>
													<span
														class="badge badge-dark mr-1"
														v-if="
															typeof level ===
															'string'
														"
													>
														{{ level }}
													</span>
													<span
														class="badge badge-dark mr-1"
														v-else-if="
															typeof level ===
															'object'
														"
													>
														{{
															Object.values(
																level
															)[0]
														}}
													</span>

													<span
														v-if="
															levIndex <
															Object.keys(
																qua.levels
															).length -
																1
														"
													>
													</span>
												</span>
											</span>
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
																>set
																levels</span
															>
														</button>
													</div>
													<div>
														<button
															type="button"
															tabindex="0"
															class="dropdown-item"
															@click.prevent="
																setCurrentUnit(
																	qua,
																	index
																)
															"
														>
															<i
																class="dropdown-icon lnr-inbox"
															></i>
															<span
																>set level
																Unit</span
															>
														</button>
													</div>
													<div>
														<button
															type="button"
															tabindex="0"
															class="dropdown-item"
															@click.prevent="
																setViewEditUnits(
																	qua,
																	index
																)
															"
														>
															<i
																class="dropdown-icon lnr-inbox"
															></i>
															<span
																>View/Edit level
																Unit</span
															>
														</button>
													</div>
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
																class="dropdown-icon lnr-inbox"
															></i>
															<span>remove</span>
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
		<b-modal
			:id="`create-skill_lvl` + selected"
			size="md"
			hide-footer
			:title="`Add Qualification Level for  ${selectedQuali?.qualification_name}`"
		>
			<Level
				:my_modal="this.$bvModal"
				:qualification="selectedQuali"
				:selected="selected"
				:edit="true"
				@qualificationLvl="
					(receive) => {
						if (receive && typeof receive === 'object') {
							if (!Array.isArray(form.qualification)) {
								form.qualification = [];
							}

							if (Array.isArray(receive.levels)) {
								const qualificationToUpdate =
									form.qualification.find(
										(q) =>
											q.qualification_name ===
											receive.qualification_name
									);

								if (qualificationToUpdate) {
									const uniqueLevels = receive.levels.filter(
										(newLevel) => {
											return !qualificationToUpdate.levels.some(
												(existingLevel) =>
													JSON.stringify(
														existingLevel
													) ===
													JSON.stringify(newLevel)
											);
										}
									);

									qualificationToUpdate.levels = [
										...(qualificationToUpdate.levels || []),
										...uniqueLevels,
									];
								} else {
									form.qualification.push({
										qualification_name:
											receive.qualification_name,
										levels: [...receive.levels],
									});
								}
							}
						}
					}
				"
			/>
		</b-modal>
		<b-modal
			:id="`create-skill_unit` + selected"
			size="md"
			hide-footer
			:title="`Add Units for  ${selectedQuali?.qualification_name}`"
		>
			<Unit
				:my_modal="this.$bvModal"
				:qualification="selectedQuali"
				:selected="selected"
				:edit="true"
				@qualificationUnit="handleQualificationUnit"
			/>
		</b-modal>

		<b-modal
			:id="`view-edit-units` + selected"
			size="md"
			hide-footer
			:title="`View/Edit Units for  ${selectedQuali?.qualification_name}`"
		>
			<ViewEditUnits
				:my_modal="this.$bvModal"
				:qualification="selectedQuali"
				:selected="selected"
				:edit="true"
				@qualificationUnit="handleQualificationUnit"
				@unitDeleted="handleUnitDeleted"
			/>
		</b-modal>
	</div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import Level from "./Level.vue";
import Unit from "./Unit.vue";
import ViewEditUnits from "./ViewEditUnits.vue";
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
		VueMask,
		ImageUpload,
		VueElementLoading,
		Level,
		Unit,
		ViewEditUnits,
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
								if (err.response.data.type == "exist") {
									toastr.error(err.response.data.message);
								}
								console.log(err.response.data.message);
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

		// Add this new method to handle unit deletion
		handleUnitDeleted(unitData) {
			// Find the qualification to update
			const qualificationToUpdate = this.form.qualification.find(
				(q) =>
					q.qualification_name ===
					this.selectedQuali.qualification_name
			);

			if (qualificationToUpdate && qualificationToUpdate.units) {
				// Check if the level exists in units
				if (qualificationToUpdate.units[unitData.level]) {
					// Find and remove the specific unit from this level
					const levelUnits =
						qualificationToUpdate.units[unitData.level];
					const unitIndex = levelUnits.indexOf(unitData.unit);

					if (unitIndex !== -1) {
						// Remove the unit
						levelUnits.splice(unitIndex, 1);

						// If no units left for this level, remove the level
						if (levelUnits.length === 0) {
							delete qualificationToUpdate.units[unitData.level];
						}
					}
				}
			}
		},

		setCurrent(qua, index) {
			this.selected = index;
			this.selectedQuali = qua;

			this.$nextTick(() => {
				this.my_modal.show(`create-skill_lvl` + index);
			});
		},

		setCurrentUnit(qua, index) {
			this.selected = index;
			this.selectedQuali = qua;

			this.$nextTick(() => {
				this.my_modal.show(`create-skill_unit` + index);
			});
		},

		setViewEditUnits(qua, index) {
			this.selected = index;
			this.selectedQuali = qua;

			this.$nextTick(() => {
				this.my_modal.show(`view-edit-units` + index);
			});
		},
		closeMe() {
			this.my_modal.hide("edit-skill_qua");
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
			let data = {
				sector: this.form?.sector,
				sector_id: this.form?.sector_id,
				qualification: this.form?.qualification.map((qua) => {
					// Ensure units are properly formatted
					const formattedUnits = {};
					if (qua?.units) {
						for (const [level, units] of Object.entries(
							qua.units
						)) {
							if (Array.isArray(units)) {
								// Create a fresh array to avoid indexed object issues
								// Force it to be a proper array without numeric keys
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
						levels: qua?.levels?.map((level) => {
							return typeof level === "object"
								? Object.values(level)[0]
								: level;
						}),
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
				}
			});
		},
		handleQualificationUnit(unitData) {
			if (unitData && typeof unitData === "object") {
				// Find the qualification to update
				const qualificationToUpdate = this.form.qualification.find(
					(q) =>
						q.qualification_name ===
						this.selectedQuali.qualification_name
				);

				if (qualificationToUpdate) {
					// Initialize units array if it doesn't exist
					if (!qualificationToUpdate.units) {
						qualificationToUpdate.units = {};
					}

					// Add the units for the selected level
					// Structure: { "level1": ["unit1", "unit2"], "level2": ["unit3", "unit4"] }
					// Ensure we create a fresh array to avoid indexed object issues
					if (Array.isArray(unitData.units)) {
						// Create a completely new array with only the values, ensuring it's a proper array
						const cleanUnits = unitData.units.filter(
							(unit) =>
								unit !== undefined &&
								unit !== null &&
								unit.trim() !== ""
						);
						// Force it to be a proper array without numeric keys
						qualificationToUpdate.units[unitData.level] =
							JSON.parse(JSON.stringify(cleanUnits));
					} else {
						qualificationToUpdate.units[unitData.level] = [];
					}
				}
			}
		},
	},
	mounted() {
		this.form.sector = this.current.sector_name;
		this.form.qualification = this.current.skill_area_qualification;
		this.form.sector_id = this.current.id;
	},
};
</script>
