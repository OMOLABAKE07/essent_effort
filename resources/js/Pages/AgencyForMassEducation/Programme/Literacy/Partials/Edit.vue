<template>
	<div class="main-card card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header">
			<h5 class="card-title mb-0">Edit Programme</h5>
		</div>
		<div class="card-body">
			<form @submit.prevent="editSession" enctype="multipart/form-data">
				<div class="input-group mb-3">
					<label class="input-group-text" for="ame-center-type">Programme Type</label>
					<select class="form-control" id="ame-center-type" v-model="form.ameCenterType" required>
						<option value="" disabled>Select Type</option>
						<option value="Literacy">Literacy</option>
						<option value="Vocational">Vocational</option>
					</select>
				</div>
				<label for="programmeName" class="form-label">Input Programme Name</label>
				<div class="input-group mb-3">
					<span class="input-group-text" id="inputGroup-sizing-default">Programme Name</span>
					<input type="text" class="form-control" id="programmeName" aria-label="Sizing example input"
						aria-describedby="inputGroup-sizing-default" v-model="form.programmeName" required>
				</div>
				<div v-for="(level, index) in levels" :key="index">
					<label for="formGroupExampleInput" class="form-label">Input Level {{ index + 1 }} Name</label>
					<div class="input-group mb-3" :class="{ 'delete-enabled': index > 0 }">
						<span class="input-group-text" id="inputGroup-sizing-default">Level {{ index + 1 }} Name</span>
						<input type="text" class="form-control" aria-label="Sizing example input"
							aria-describedby="inputGroup-sizing-default" v-model="levels[index]" required>
						<button v-if="index > 0" type="button" class="btn btn-danger" @click="removeLevel(index)">
							<i class="fa fa-trash"></i>
						</button>
					</div>
				</div>
				<div class="text-right">
					<button type="button" class="btn btn-primary" @click="addLevel">Add More</button>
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
	name: "EditSession",
	components: {
		VueElementLoading,
	},
	props: {
		programme: {
			type: Object,
			default: null,
		},
	},
	data() {
		return {
			loading: false,
			form: {
				ameCenterType: "",
				programmeName: "",
			},
			levels: [""],
		};
	},
	mounted() {
		if (this.programme) {
			this.form.ameCenterType = this.programme.ame_center_type;
			this.form.programmeName = this.programme.ame_programme_name;
			this.levels = [...this.programme.ame_levels];
		}
	},
	methods: {
		editSession() {
			if (!this.form.ameCenterType || !this.form.programmeName || this.levels.includes("")) {
				this.$bvToast.toast("Please fill in all fields", {
					title: "Validation Error",
					variant: "danger",
					solid: true,
				});
				return;
			}

			this.loading = true;

			const programmeData = {
				id: this.programme.id,
				ame_center_type: this.form.ameCenterType,
				ame_programme_name: this.form.programmeName,
				ame_levels: this.levels.filter(level => level !== ""),
			};

		     axios.post(this.route('ame.update_ame_programme', this.programme.id), programmeData)
            .then((res) => {
                this.$emit('edit-submit', res.data.data);
                toastr.success(res.data.message || "Programme updated successfully", {
                    title: "Success",
                    variant: "success",
                    solid: true,
                });
                this.$bvModal.hide('edit-programme-modal');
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
			this.levels.push("");
		},
		removeLevel(index) {
			this.levels.splice(index, 1);
		},
	},
	mounted() {
		console.log("Programme Data:", this.programme, 6789);
    if (this.programme) {
        this.form.ameCenterType = this.programme.ame_center_type;
        this.form.programmeName = this.programme.ame_programme_name;
        this.levels = [...this.programme.ame_levels];
    }
	}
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
