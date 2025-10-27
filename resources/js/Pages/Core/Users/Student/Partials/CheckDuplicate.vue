<template>
	<div class="main-card card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-body">
			<div class="row">
				<div class="col-md-12 px-3">
					<table class="table table-striped">
						<thead>
							<tr>
								<th>Full Name</th>
								<th>Select</th>
							</tr>
						</thead>
						<tbody class="tbody">
							<tr v-for="duplicate in duplicates" :key="duplicate.id">
								<td>
									<div class="widget-content p-0">
										<div class="widget-content-wrapper">
											<div class="widget-content-left mr-3">
												<img :src="duplicate.image +
													'?timestamp=' +
													Date.now()
													" width="42" height="50" class="rounded" />
											</div>
											<div class="widget-content-left">
												<div class="widget-heading">
													{{
														duplicate.lname +
														" " +
														duplicate.fname +
														" " +
														duplicate.mname
													}}
												</div>
											</div>
											<div class="widget-content-right">
												<div class="badge badge-danger">
													{{ duplicate.userid }}
												</div>
											</div>
										</div>
									</div>
								</td>
								<td>
									<input type="radio" :name="'duplicateSelection'" :value="duplicate.id"
										@change="handleRadioChange" :checked="selectedDuplicate === duplicate.id
											" />
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="d-block text-right card-footer">
			<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeModal">
				Cancel
			</button>
			<button type="button" class="mr-2 btn btn-secondary btn-sm" @click="sendSelectedUser">
				Submit
			</button>
		</div>
	</div>
</template>
<script>
import VueMask from "v-mask";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";


export default {
	components: {
		VueMask,
		VueElementLoading,
		"v-select": vSelect,
	},
	props: ["my_modal", "edit_student"],
	data() {
		return {
			form: {},
			loading: false,
			duplicates: [],
			selectedDuplicate: null,
		};
	},
	methods: {
		getUserDuplicate() {
			this.loading = true;
			axios
				.post(this.route("core.users.students.get_duplicate"), {
					data: {
						fname: this.form.fname,
						lname: this.form.lname,
						mname: this.form.mname,
						sex: this.form.sex,
						dob: this.form.dob,
					},
				})
				.then((res) => {
					this.duplicates = res.data.data;
				})
				.catch((err) => { })
				.finally(() => (this.loading = false));
		},
		handleRadioChange(event) {
			this.selectedDuplicate = event.target.value;
		},
		sendSelectedUser() {
			// Prepare data with status for each duplicate
			const dataToSend = this.duplicates.map((duplicate) => ({
				userid: duplicate.userid,
				status: duplicate.id === this.selectedDuplicate ? "yes" : "no",
			}));

			axios
				.post(this.route("core.users.students.set_duplicate_status"), {
					data: dataToSend,
				})
				.then((response) => {
					console.log(response, 888);
					toastr.success("Operation Successful", "success");
					this.closeModal();
					// Handle successful response
					// console.log("Merge successful", response);
				})
				.catch((error) => {
					console.error("Merge failed", error);
				});
		},
		closeModal() {
			this.my_modal.hide("check-duplicate");

		},
	},
	mounted() {
		this.form = this.edit_student;
		this.getUserDuplicate();
	},
};
</script>
