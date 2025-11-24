<template :key="refreshKey">
	<div class="main-card card">
		<VueElementLoading
			:active="loading"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<form @submit.prevent="createUnit">
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label>Select Level</label>
							<select
								class="form-control"
								v-model="selectedLevel"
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

						<div v-if="selectedLevel">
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
									<div
										class="input-group-append"
										v-if="i > 0 || (i == 0 && unit.value)"
									>
										<button
											type="button"
											class="btn btn-outline-danger"
											@click="removeUnit(i)"
										>
											<i class="fa fa-trash"></i>
										</button>
									</div>
								</div>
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
				<button
					type="submit"
					class="btn btn-primary btn-sm"
					:disabled="!selectedLevel || units.length === 0"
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

		addUnit() {
			this.units.push({ value: "" });
		},

		removeUnit(index) {
			this.units.splice(index, 1);
		},

		createUnit() {
			if (!this.selectedLevel || this.units.length === 0) {
				toastr.error("Please select a level and add at least one unit");
				return;
			}

			// Prepare the data structure as key-value pairs
			const unitData = {
				level: this.selectedLevel,
				units: this.units
					.map((unit) => unit.value)
					.filter((unit) => unit.trim() !== ""),
			};

			toastr.success("Units added successfully");
			this.$emit("qualificationUnit", unitData);
			this.closeMe();
		},

		closeMe() {
			this.my_modal.hide("create-skill_unit" + this.selected);
		},
	},
	mounted() {
		// Initialize levels from qualification
		if (this.qualification && Array.isArray(this.qualification.levels)) {
			this.levels = this.qualification.levels;
		}

		// Initialize units if they exist for this qualification
		if (this.qualification && this.qualification.units) {
			// We'll handle pre-existing units if needed
		}

		// Initialize with empty units array
		this.units = [{ value: "" }];
	},
};
</script>
