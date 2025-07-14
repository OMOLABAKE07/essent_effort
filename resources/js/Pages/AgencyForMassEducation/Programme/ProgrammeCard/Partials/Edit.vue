<template>
	<div class="main-card card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-body">
			<form @submit.prevent="editAMEProgramme" enctype="multipart/form-data">
				<div class="input-group mb-3">
					<span class="input-group-text" id="inputGroup-sizing-default">Programme Name</span>
					<input type="text" class="form-control" id="programmeName" aria-label="Sizing example input"
						aria-describedby="inputGroup-sizing-default" v-model="form.programmeName" required>
				</div>
				<div class="d-flex justify-content-between">
					<span>
						<h5>Add Level</h5>
					</span>
					<span class="text-right mb-2">
						<button type="button" class="btn btn-sm btn-alternate" @click="addLevel">Add More</button>
					</span>
				</div>
				<div v-for="(level, index) in form.levels" :key="index">
					<div class="input-group mb-3" :class="{ 'delete-enabled': index > 0 }">
						<span class="input-group-text" id="inputGroup-sizing-default">Level Name</span>
						<input type="text" class="form-control" aria-label="Sizing example input"
							aria-describedby="inputGroup-sizing-default" v-model="form.levels[index]" required>
						<button v-if="index > 0" type="button" class="btn btn-danger" @click="removeLevel(index)">
							<i class="fa fa-trash"></i>
						</button>
					</div>
				</div>
				<div class="text-right">
					<button type="submit" class="btn btn-success" :disabled="loading"
						style="background-color: #118e34 !important; border: none;">
						Submit
					</button>
				</div>
			</form>
		</div>
	</div>
</template>

<script>

import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
	name: "EditAMEProgramme",
	components: {
		VueElementLoading,
	},
	props: ['currentProgramme', 'centerType'],
	data() {
		return {
			loading: false,
			form: {
				programmeName: "",
				levels: ["",]
			},
		};
	},
	mounted() {
		this.form.programmeName = this.currentProgramme?.ame_programme_name;
		this.form.levels = this.currentProgramme?.ame_levels;
	},
	methods: {
		editAMEProgramme() {
			if (!this.form.programmeName || this.form.levels.includes("")) {
				this.$bvToast.toast("Please fill in all fields", {
					title: "Validation Error",
					variant: "danger",
					solid: true,
				});
				return;
			}

			this.loading = true;

			axios.post(this.route('ame.update_ame_programme', this.currentProgramme.ame_programme_id), this.form)
				.then((res) => {
					toastr.success(res.data.message || "Programme updated successfully", {
						title: "Success",
						variant: "success",
						solid: true,
					});
					this.$emit('programme-updated');
					eventBus.$emit('reload-analytics');
					this.$bvModal.hide(`edit-programme-modal-${this.centerType.center_type_id}`);
				})
					.catch((err) => {
						console.error('Error updating programme:', err);
						toastr.error("Failed to update programme", {
							title: "Error",
							variant: "danger",
							solid: true,
						});
					})
					.finally(() => {
						this.loading = false;
					});
		},
		addLevel() {
			this.form.levels.push("");
		},
		removeLevel(index) {
			this.form.levels.splice(index, 1);
		},
	},
};
</script>

<style scoped>
.card-body {
	padding: 20px;
}

.input-group.delete-enabled {
	width: 100%;
}

.input-group.delete-enabled .btn {
	border-top-left-radius: 0;
	border-bottom-left-radius: 0;
}

.input-group.delete-enabled .form-control {
	border-top-right-radius: 0;
	border-bottom-right-radius: 0;
}
</style>
