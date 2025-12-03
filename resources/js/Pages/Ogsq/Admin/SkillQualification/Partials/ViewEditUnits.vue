<template>
	<div class="main-card card">
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<form @submit.prevent="saveUnits">
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label>Select Level</label>
							<select
								class="form-control"
								v-model="selectedLevel"
								@change="loadUnitsForLevel"
							>
								<option value="">Select a level</option>
								<option
									v-for="(level, index) in levels"
									:key="index"
									:value="levelKey(level)"
								>
									{{ levelValue(level) }}
								</option>
							</select>
						</div>

						<div v-if="selectedLevel && units.length > 0">
							<div class="alert alert-info mb-3">
								<h5>Units for "{{ selectedLevel }}"</h5>
							</div>
							<div
								class="col-sm-12 mb-3 mt-3"
								v-for="(unit, i) in units"
								:key="i"
							>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Unit {{ i + 1 }}</span
										>
									</div>
									<input
										type="text"
										class="form-control"
										v-model="unit.value"
										required
									/>
									<div class="input-group-append">
										<button
											type="button"
											class="btn btn-outline-danger"
											@click="deleteUnit(i)"
										>
											<i class="fa fa-trash"></i>
										</button>
									</div>
								</div>
							</div>
						</div>

						<div v-else-if="selectedLevel">
							<div class="alert alert-info">
								No units found for this level.
							</div>
						</div>

						<div
							class="col-md-12 text-right mb-3"
							v-if="selectedLevel"
						>
							<button
								class="btn btn-alternate"
								@click="addUnit()"
								type="button"
							>
								Add More Units
							</button>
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
				<button
					type="submit"
					class="btn btn-primary btn-sm"
					:disabled="!selectedLevel"
				>
					Save Units
				</button>
			</div>
		</form>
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
		VueMask,
		ImageUpload,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
	},
	props: ["my_modal", "qualification", "selected", "edit"],
	data() {
		return {
			loading: false,
			filters: {},
			errorMessage: {},
			refreshKey: 0,
			selectedLevel: "",
			units: [],
			levels: [],
		};
	},
	methods: {
		levelKey(level) {
			if (typeof level === "string") {
				return level;
			} else if (typeof level === "object") {
				return Object.keys(level)[0];
			}
			return "";
		},

		levelValue(level) {
			if (typeof level === "string") {
				return level;
			} else if (typeof level === "object") {
				return Object.values(level)[0];
			}
			return "";
		},

		loadUnitsForLevel() {
			// Clear existing units
			this.units = [];

			// Load units for the selected level if they exist
			if (
				this.selectedLevel &&
				this.qualification &&
				this.qualification.units &&
				this.qualification.units[this.selectedLevel]
			) {
				const levelUnits = this.qualification.units[this.selectedLevel];
				// Ensure levelUnits is an array before mapping
				if (Array.isArray(levelUnits)) {
					this.units = levelUnits.map((unit) => ({ value: unit }));
				} else if (
					typeof levelUnits === "object" &&
					levelUnits !== null
				) {
					// Handle case where levelUnits is an object with numeric keys
					// Convert object values to array
					const unitArray = Object.values(levelUnits);
					this.units = unitArray.map((unit) => ({ value: unit }));
				}
			}

			// Always add at least one empty unit field
			if (this.units.length === 0) {
				this.units.push({ value: "" });
			}
		},

		addUnit() {
			this.units.push({ value: "" });
		},

		// Updated method to delete a unit from the list
		deleteUnit(index) {
			// Get the unit value to be deleted
			const unitToDelete = this.units[index].value;

			// If this is an existing unit (not a new empty one), make an API call to delete it
			if (unitToDelete && unitToDelete.trim() !== "") {
				// Show confirmation dialog
				if (confirm("Are you sure you want to delete this unit?")) {
					this.loading = true;

					// Make API call to delete the unit
					axios
						.post(
							route("ogsq.skill_area.delete_unit", {
								qualification_id: this.qualification.id,
							}),
							{
								level: this.selectedLevel,
								unit: unitToDelete,
							}
						)
						.then((response) => {
							if (response.data.status) {
								toastr.success(response.data.message);
								// Remove the unit from the local list
								this.units.splice(index, 1);
								// Emit event to update parent component
								this.$emit("unitDeleted", {
									level: this.selectedLevel,
									unit: unitToDelete,
								});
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
						})
						.finally(() => {
							this.loading = false;
						});
				}
			} else {
				// For new empty units, just remove from the list
				this.units.splice(index, 1);
			}
		},

		// Updated method to remove unit from local list (for new units)
		removeUnit(index) {
			this.units.splice(index, 1);
		},

		saveUnits() {
			if (!this.selectedLevel) {
				toastr.error("Please select a level");
				return;
			}

			// Prepare the data structure as key-value pairs
			const unitData = {
				level: this.selectedLevel,
				units: this.units
					.map((unit) => unit.value)
					.filter((unit) => unit.trim() !== ""),
			};

			toastr.success("Units saved successfully");
			this.$emit("qualificationUnit", unitData);
			this.closeMe();
		},

		closeMe() {
			this.my_modal.hide("view-edit-units" + this.selected);
		},
	},
	mounted() {
		// Initialize levels from qualification
		if (this.qualification && Array.isArray(this.qualification.levels)) {
			this.levels = this.qualification.levels;
		}

		// Auto-select the first level if available
		if (this.levels.length > 0) {
			this.selectedLevel = this.levelKey(this.levels[0]);
			this.loadUnitsForLevel();
		}
	},
};
</script>
