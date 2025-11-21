<template>
	<div class="main-card card">
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<form @submit.prevent="saveAllUnits">
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<!-- Add Unit Button at the top -->
						<div class="col-md-12 text-right mb-3">
							<button
								class="btn btn-primary"
								@click="showAddUnitModal()"
								type="button"
							>
								<i class="fa fa-plus"></i> Add Unit
							</button>
						</div>

						<!-- Display all units for all levels -->
						<div
							v-for="(level, levelIndex) in levels"
							:key="levelIndex"
							class="mb-4"
						>
							<h5 class="mb-3">Level: {{ levelValue(level) }}</h5>
							<div
								class="col-sm-12 mb-2"
								v-for="(unit, unitIndex) in getUnitsForLevel(
									levelKey(level)
								)"
								:key="unitIndex"
							>
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Unit {{ unitIndex + 1 }}</span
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
											@click="
												deleteUnit(
													levelKey(level),
													unitIndex
												)
											"
										>
											<i class="fa fa-trash"></i>
										</button>
									</div>
								</div>
							</div>
							<div
								v-if="
									getUnitsForLevel(levelKey(level)).length ===
									0
								"
								class="alert alert-info"
							>
								No units found for this level.
							</div>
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
					Save All Units
				</button>
			</div>
		</form>

		<!-- Add Unit Modal -->
		<b-modal id="add-unit-modal" size="md" hide-footer title="Add New Unit">
			<form @submit.prevent="addNewUnit">
				<div class="form-group">
					<label>Select Level</label>
					<select
						class="form-control"
						v-model="newUnit.level"
						required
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
				<div class="form-group">
					<label>Unit Name</label>
					<input
						type="text"
						class="form-control"
						v-model="newUnit.name"
						placeholder="Enter unit name"
						required
					/>
				</div>
				<div class="d-block text-right card-footer">
					<button
						type="button"
						class="mr-2 btn btn-link btn-sm"
						@click="closeAddUnitModal"
					>
						Cancel
					</button>
					<button type="submit" class="btn btn-primary btn-sm">
						Add Unit
					</button>
				</div>
			</form>
		</b-modal>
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
	faPlus,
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
	faPlus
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
			levels: [],
			allUnits: {}, // Store all units for all levels
			newUnit: {
				level: "",
				name: "",
			},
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

		getUnitsForLevel(levelKey) {
			return this.allUnits[levelKey] || [];
		},

		loadAllUnits() {
			// Initialize allUnits with existing units from qualification
			if (this.qualification && this.qualification.units) {
				this.allUnits = { ...this.qualification.units };

				// Ensure all levels have an entry in allUnits
				this.levels.forEach((level) => {
					const key = this.levelKey(level);
					if (!this.allUnits[key]) {
						this.allUnits[key] = [];
					}
				});
			} else {
				// Initialize empty arrays for each level
				this.levels.forEach((level) => {
					const key = this.levelKey(level);
					this.allUnits[key] = [];
				});
			}

			// Convert all units to objects with value property for editing
			Object.keys(this.allUnits).forEach((levelKey) => {
				if (Array.isArray(this.allUnits[levelKey])) {
					this.allUnits[levelKey] = this.allUnits[levelKey].map(
						(unit) =>
							typeof unit === "object" ? unit : { value: unit }
					);
				} else if (
					typeof this.allUnits[levelKey] === "object" &&
					this.allUnits[levelKey] !== null
				) {
					// Handle case where units is an object with numeric keys
					this.allUnits[levelKey] = Object.values(
						this.allUnits[levelKey]
					).map((unit) =>
						typeof unit === "object" ? unit : { value: unit }
					);
				} else {
					this.allUnits[levelKey] = [];
				}
			});
		},

		showAddUnitModal() {
			this.newUnit = {
				level: "",
				name: "",
			};
			this.$nextTick(() => {
				this.my_modal.show("add-unit-modal");
			});
		},

		closeAddUnitModal() {
			this.my_modal.hide("add-unit-modal");
		},

		addNewUnit() {
			if (!this.newUnit.level || !this.newUnit.name) {
				toastr.error("Please select a level and enter a unit name");
				return;
			}

			// Initialize the level array if it doesn't exist
			if (!this.allUnits[this.newUnit.level]) {
				this.allUnits[this.newUnit.level] = [];
			}

			// Add the new unit
			this.allUnits[this.newUnit.level].push({
				value: this.newUnit.name,
			});

			// Reset form and close modal
			this.newUnit = {
				level: "",
				name: "",
			};
			this.closeAddUnitModal();
			toastr.success("Unit added successfully");
		},

		deleteUnit(levelKey, unitIndex) {
			// Show confirmation dialog
			if (confirm("Are you sure you want to delete this unit?")) {
				// Remove the unit from the local list
				this.allUnits[levelKey].splice(unitIndex, 1);
				toastr.success("Unit deleted successfully");
			}
		},

		saveAllUnits() {
			// Prepare the data structure
			const unitsData = {};

			// Process each level's units
			Object.keys(this.allUnits).forEach((levelKey) => {
				// Filter out empty units and extract values
				unitsData[levelKey] = this.allUnits[levelKey]
					.map((unit) => unit.value)
					.filter((unit) => unit && unit.trim() !== "");
			});

			toastr.success("All units saved successfully");
			this.$emit("unitsUpdated", unitsData);
			this.closeMe();
		},

		closeMe() {
			this.my_modal.hide("manage-units" + this.selected);
		},
	},
	mounted() {
		// Initialize levels from qualification
		if (this.qualification && Array.isArray(this.qualification.levels)) {
			this.levels = this.qualification.levels;
		}

		// Load all existing units
		this.loadAllUnits();

		// If a specific level was passed, pre-select it in the add unit modal
		if (this.qualification && this.qualification.currentLevel) {
			this.newUnit.level = this.qualification.currentLevel;
			// Automatically show the add unit modal
			this.$nextTick(() => {
				this.my_modal.show("add-unit-modal");
			});
		}
	},
};
</script>
