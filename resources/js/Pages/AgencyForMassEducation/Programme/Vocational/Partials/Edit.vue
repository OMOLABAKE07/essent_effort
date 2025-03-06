<template>
	<div class="main-card card">
		<div class="card-header">
			<h5 class="card-title mb-0">Add New Session</h5>
		</div>
		<div class="card-body">
			<form @submit.prevent="addSession" enctype="multipart/form-data">
				<label for="formGroupExampleInput" class="form-label">Input Programme Name</label>
				<div class="input-group mb-3">
					<span class="input-group-text" id="inputGroup-sizing-default">Programme Name</span>
					<input type="text" class="form-control" aria-label="Sizing example input"
						aria-describedby="inputGroup-sizing-default" v-model="form.programmeName">
				</div>
				<div v-for="(level, index) in levels" :key="index">
					<label for="formGroupExampleInput" class="form-label">Input Level {{ index + 1 }} Name</label>
					<div class="input-group mb-3" :class="{ 'delete-enabled': index > 0 }">
						<span class="input-group-text" id="inputGroup-sizing-default">Level {{ index + 1 }} Name</span>
						<input type="text" class="form-control" aria-label="Sizing example input"
							aria-describedby="inputGroup-sizing-default" v-model="levels[index]">
						<button v-if="index > 0" type="button" class="btn btn-danger" @click="removeLevel(index)">
							<i class="fa fa-trash"></i>
						</button>
					</div>
				</div>
				<div class="text-right">
					<button type="button" class="btn btn-primary" @click="addLevel">Add More</button>
					<button type="submit" class="btn btn-success"
						style="background-color: #118e134 !important; border: none;">
						Submit
					</button>
				</div>
			</form>
		</div>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
	name: "AddStudentModal",
	components: {
		VueElementLoading,
	},
	props: {},
	data() {
		return {
			loading: false,
			form: {
				programmeName: "",
			},
			levels: ["",],
		};
	},
	methods: {
		addSession() {
			// Validate form
			if (!this.form.programmeName || this.levels.includes("")) {
				this.$bvToast.toast("Please fill in all fields", {
					title: "Validation Error",
					variant: "danger",
					solid: true,
				});
				return;
			}

			this.loading = true;

			// Emit event with student data
			this.$emit("student-added", {
				programmeName: this.form.programmeName,
				levels: this.levels.filter(level => level !== ""),
			});

			this.loading = false;
		},
		addLevel() {
			this.levels.push("");
		},
		removeLevel(index) {
			this.levels.splice(index, 1);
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
