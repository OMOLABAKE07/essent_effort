<template>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<form>
					<VueElementLoading :active="loading" :text="loading_text" spinner="line-scale" color="var(--primary)" />
					<div class="card-body">
						<div class="row">
							<div class="col-md-12">
								<h5>Student Information</h5>
								<div class="row">
									<div class="col-md-4 mb-3">
										<img :src=student.image width="150px" height="200px" />
									</div>
									<div class="col-md-8 mb-3">
										<b>Fullname: </b>{{
											student.lname +
											" " +
											student.fname +
											" " +
											student.mname
										}}<br />
										<b>Sex: </b>{{ student.sex }}<br />
										<b>DoB: </b>{{ student.dob }}<br />
									</div>
									<div class="col-md-12 mb-3" v-if="resemblance.length > 0">
										<div class="alert alert-danger">
											Warning! This learner share similar names with the
											following learners below.
										</div>
										<VuePerfectScrollbar>
											<table class="table table-sm table-bordered table-hover">
												<tbody>
													<tr v-for="(res, index) in resemblance" :key="index">
														<td>{{ index + 1 }}</td>
														<td>
															<div class="widget-content p-0">
																<div class="widget-content-wrapper">
																	<div class="widget-content-left mr-3">
																		<!-- <img
										width="42"
										height="50"
										:src="res.image"
										alt=""
										class="rounded"
									  /> -->
																	</div>
																	<div class="widget-content-left">
																		<div class="widget-heading">
																			{{
																				res.lname +
																				" " +
																				res.fname +
																				" " +
																				res.mname
																			}}
																			<br />
																			<div class="badge badge-danger">
																				{{ res.userid }}
																			</div>
																		</div>
																		<div class="float-right">
																			{{ res.name }}
																		</div>
																		<div class="widget-subheading">
																			{{ res.sex }}<br />
																			{{ res.dob }}
																		</div>
																	</div>
																</div>
															</div>
														</td>
														<td>
															{{
																res.student &&
																res.student.school &&
																res.student.school.school_name
															}}
														</td>

														<td>
															<button class="btn btn-sm btn-primary mt-2" type="button" v-if="res.userid"
																@click="mergeStudentRecord(res)">
																merge
															</button>
														</td>
													</tr>
												</tbody>
											</table>
										</VuePerfectScrollbar>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="d-block text-right card-footer col-md-12">
						<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
							Cancel
						</button>
						<button type="button" class="btn btn-primary btn-sm" @click="approveApplication()">
							Generate LIN
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
	props: {
		my_modal: Object,
		student: Object,
	},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
	},
	data() {
		return {
			loading: false,
			loading_text: "",
			errorMsg: "",
			resemblance: [],
		};
	},
	methods: {
		approveApplication() {
			this.loading = true;
			this.loading_text = "Approving Student form. Please wait..";
			this.$swal({
				icon: "info",
				title: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(
							route(
								"lin_manager.admin.approve_duplicate",
								{ student_id: this.student.id }
							)
						)
						.then((res) => {
							// if (res.data.status) {
							//   this.$swal("Success", res.data.message, "success");
							this.closeMe();
							this.$emit("student-form-approved");
							// } else {
							//   this.$swal("Error", res.data.message, "error");
							// }
						})
						.catch((err) => {
							toastr.error(err.response.data.message);
						})
						.finally(() => {
							this.loading = false;
							this.loading_text = "";
						});
				} else {
					this.loading = false
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});

		},
		getNameResemblance() {
			this.loading = true;
			this.loading_text = "fetching Name resemblance.  please wait..";
			axios
				.get(
					route(
						"lin_manager.admin.get_name_resemblance",
						{ student_id: this.student.id }
					)
				)
				.then((res) => {
					this.resemblance = res.data.data;
				})
				.catch((err) => {
					toastr.error(err.response.data.message);
				 })
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},
		mergeStudentRecord(res) {
			this.loading = true;
			this.loading_text = "fetching Name resemblance.  please wait..";
			this.$swal({
				icon: "info",
				title: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(
							route(
								"lin_manager.admin.merge_student",
								{ student_id: this.student.id }
							),
							{ user_id: res.userid, userUUID: res.id }
						)
						.then((res) => {
							toastr.success(res.data.message);
							this.closeMe();
							this.$emit("student-form-approved");
						})
						.catch((err) => { })
						.finally(() => {
							this.loading = false;
							this.loading_text = "";
						});
				} else {
					this.loading = false
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});

		},
		closeMe() {
			this.my_modal.hide("merge");
		},
	},
	mounted() {
		console.log(this.student);
		this.getNameResemblance();
	},
};
</script>

<style></style>
