<template>
	<div>
		<div class="card">
			<div class="card-header">First School Leaving Certificate</div>
			<div class="card-body">
				<div class="row">
					<div class="col-12">
						<div class="alert alert-info">
							<p class="text-danger">
								<strong
									>Please, ensure that only the platform fee
									is paid to Globus account</strong
								>
							</p>
							<div v-if="school_admission?.status == 'active'">
								<div
									class="row my-3"
									v-for="(
										adm, i
									) in school_admission?.admission_payments"
									:key="i"
								>
									<div class="col-8">
										<h6>{{ getPaymentName(adm) }}</h6>
									</div>

									<div class="col-4">
										<button
											class="btn btn-primary btn-sm"
											@click="
												fetchApprovedStudentPaymentForBece(
													adm?.payment_schedule?.id
												)
											"
											v-if="
												adm?.payment_schedule
													?.payment_name?.code ===
												'flsc_app_fee'
											"
											:disabled="!selected.length"
										>
											Make Platform Fee Payment
										</button>

										<button
											class="btn btn-primary btn-sm"
											v-if="
												adm?.payment_schedule
													?.payment_name?.code ===
													'flsc_sub_reg_fee_public' &&
												$page.props.auth.school
													.school_category ===
													'public'
											"
											:disabled="!selected.length"
											@click="
												fetchApprovedStudentPaymentForBece(
													adm.payment_schedule.id,
													true
												)
											"
										>
											Make Application Fee Payment
											(Public)
										</button>

										<button
											class="btn btn-primary btn-sm"
											v-if="
												adm?.payment_schedule
													?.payment_name?.code ===
													'flsc_sub_reg_fee_private' &&
												($page.props.auth.school
													.school_category ===
													'aprivate' ||
													$page.props.auth.school
														.school_category ===
														'uprivate')
											"
											:disabled="!selected.length"
											@click="
												fetchApprovedStudentPaymentForBece(
													adm.payment_schedule.id,
													true
												)
											"
										>
											Make Application Fee Payment
											(Private)
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3 mb-2">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Admissions filter</span
								>
							</div>
							<select
								class="form-control custom-select"
								v-model="filters.admission_id"
								@change="getRecords(filters)"
							>
								<option value="">--select Admission--</option>
								<option
									v-for="adm in admissions"
									:value="adm.id"
									:key="adm.id"
								>
									{{
										adm.session &&
										adm.session.session_name +
											" " +
											adm.apptype.apptype_name +
											" " +
											adm.admission_name
									}}
								</option>
							</select>
						</div>
					</div>
					<div class="col-md-3 mb-2">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text"
									>Subject Registration</span
								>
							</div>
							<select
								class="form-control custom-select"
								v-model="filters.placed_status"
								@change="getRecords(filters)"
							>
								<option value="">--select--</option>
								<option value="yes">Yes</option>
								<option value="no">No</option>
							</select>
						</div>
					</div>
					<div class="col-md-3 mb-2">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">LIN</span>
							</div>
							<input
								type="text"
								class="form-control"
								v-model="filters.search"
							/>
							<div class="input-group-append">
								<button
									type="button"
									@click="
										getEligibleLearnerForPlacement(filters)
									"
									class="btn btn-primary btn-sm"
								>
									Search
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<VueElementLoading
						:active="loading"
						:text="loading_text"
						spinner="line-scale"
						color="var(--primary)"
					/>
					<div class="col-md-12 mb-3">
						<div
							class="alert alert-success"
							v-if="school_admission.status == 'active'"
						>
							The selected placement batch is open for Learners
							placement. Use the action button at the front of
							each learner to place the learner to school.
						</div>
						<div
							class="alert alert-danger"
							v-if="school_admission.status == 'inactive'"
						>
							Sorry! The selected placement batch is Currently
							Close for Learners Placement
						</div>
						<div>
							<inertia-link
								:href="'/learners_enrollment/learner_placement/admin/process/school-payment-history'"
								class="float-right"
							>
								<button class="btn btn-warning">
									View Payment History
								</button>
							</inertia-link>
						</div>
					</div>
					<div class="col-md-12">
						<div class="alert alert-info text-center" v-if="msg">
							<h5>
								{{
									"Payment Schdule No Yet Set For This FLSRC Admission"
								}}
							</h5>
						</div>
						<div>
							<div
								class="table-responsive-sm"
								v-if="
									placable_learners &&
									placable_learners.length > 0
								"
							>
								<table
									class="table table-sm table-bordered table-hover"
									v-if="
										school_admission.admission_sch_eligible
									"
								>
									<thead>
										<tr>
											<th width="5%">#</th>
											<th width="5%">
												<input
													type="checkbox"
													v-model="selectAll"
													ref="rolesSelected"
													@change="calcSelected"
												/>
											</th>
											<th width="30%">Learner's Info.</th>
											<th width="5%">Platform Fee</th>
											<th width="5%">FSLC Fee</th>
											<th
												v-for="subject in subject_teachers"
												:key="subject.id"
												:title="subject.subject_name"
												style="
													cursor: pointer;
													text-align: center;
												"
											>
												{{ subject.subject_code }}
												<br />
												<i
													class="pe-7s-check pe-2x font-weight-bold text-success"
													@click="
														regPerticularSubject(
															subject
														)
													"
												></i>
												<i
													class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
													@click="
														deRegPerticularSubject(
															subject
														)
													"
												></i>
											</th>
										</tr>
									</thead>
									<tbody>
										<tr
											v-for="(
												plc, index
											) in placable_learners"
											:key="index"
										>
											<td>{{ index + 1 }}</td>
											<td>
												<div>
													<input
														type="checkbox"
														v-model="selected"
														:value="plc.user_id"
														v-if="
															!plc.is_paid ||
															(isApplicationFeePayment &&
																!plc.is_paid)
														"
														:name="'check' + index"
														@change="calcSelected"
													/>
													<span
														class="badge badge-success"
														v-else
														>Paid</span
													>
												</div>
											</td>
											<td>
												<div class="widget-content p-0">
													<div
														class="widget-content-wrapper"
													>
														<div
															class="widget-content-left mr-3"
														>
															<img
																width="42"
																height="50"
																:src="
																	plc.user
																		.image
																"
																alt=""
																class="rounded"
															/>
														</div>
														<div
															class="widget-content-left"
														>
															<div
																class="widget-heading"
															>
																{{
																	plc.user
																		.lname +
																	" " +
																	plc.user
																		.fname +
																	" " +
																	plc.user
																		.mname
																}}
															</div>
															<div
																class="widget-subheading"
															>
																{{ plc.user.sex
																}}<br />
																{{
																	plc.user.dob
																}}
															</div>
														</div>
														<div
															class="widget-content-right"
														>
															<div
																class="badge badge-danger"
															>
																{{
																	plc.user
																		.userid
																}}
															</div>
														</div>
													</div>
												</div>
											</td>
											<td>
												<div
													class="badge badge-success pt-1"
													v-if="plc.platform_fee_paid"
												>
													Paid
												</div>
												<div
													class="badge badge-danger pt-1"
													v-else
												>
													Not Paid
												</div>
											</td>
											<td>
												<div
													class="badge badge-success pt-1"
													v-if="plc.is_paid"
												>
													Paid
												</div>
												<div
													class="badge badge-danger pt-1"
													v-else
												>
													Not Paid
												</div>
											</td>
											<td
												class="text-center font-weight-bold"
												v-for="subject in subject_teachers"
												:key="subject.id"
												v-if="
													plc.is_paid &&
													plc.platform_fee_paid
												"
											>
												<div>
													<div
														:id="
															'spin' +
															subject.id +
															index
														"
														class="mySpin"
													>
														<span
															class="fa fa-spinner fa-spin fa-2x"
														></span>
													</div>
													<div
														:id="
															'mark' +
															subject.id +
															index
														"
													>
														<i
															style="
																cursor: pointer;
															"
															class="pe-7s-check pe-2x font-weight-bold text-success"
															v-if="
																plc?.religion_subject ==
																subject.id
															"
															@click="
																addOrRemoveCourse(
																	plc.user.id,
																	subject.id,
																	index,
																	plc.school_id
																)
															"
														></i>
														<i
															style="
																cursor: pointer;
															"
															class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
															v-else
															@click="
																addOrRemoveCourse(
																	plc.user.id,
																	subject.id,
																	index,
																	plc.school_id
																)
															"
														></i>
													</div>
												</div>
											</td>
											<td v-else>
												<div
													class="alert alert-success"
												>
													<b
														>Complete FSLC Payment
														fees, then register
														subject</b
													>
												</div>
											</td>
										</tr>
									</tbody>
								</table>

								<div class="alert alert-danger" v-else>
									<h5 class="text-center">
										Your School is not Eligible for
										Placement Registration, Please Contact
										the Ministry for more information.
									</h5>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- <div class="card-footer" v-if="school_admission.admission_sch_eligible">
        <pagination :links="placable_learners.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div> -->
		</div>
		<b-modal
			id="view-approved-student"
			size="xl"
			hide-footer
			title="All Approved Student Payment Info"
		>
			<ApprovedStudentPayment
				:my_modal="this.$bvModal"
				:existing_paid_student_data="existing_paid_student_data"
			/>
		</b-modal>
	</div>
</template>
<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import vueEasyPrint from "vue-easy-print";
import toastr from "toastr";
import ApprovedStudentPayment from "./ApprovedStudentPayment.vue";

import {
	faTrashAlt,
	faCheck,
	faCalendarAlt,
	faAngleDown,
	faAngleUp,
	faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
	props: {},
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
		Spinner,
		Pagination,
		vueEasyPrint,
		ApprovedStudentPayment,
	},
	data() {
		return {
			loading: false,
			loading_text: "",
			filters: {
				fetch_type: "non-paginated",
			},
			admissions: {},
			placable_learners: {},
			school_admission: {},
			slected_data: {},
			analytics: {},
			analyticsLoading: false,
			placable_learners_print: [],
			selected: [],
			existing_paid_student_data: [],
			approved_std_payment: 0,
			calculateSelected: [],
			countIsPaid: [],
			countIsPaidYes: [],
			admissions: {},
			jss3StudCount: 0,
			subject_teachers: {},
			subAllocationLoading: false,
			msg: false,
			applicantsCount: 0,
			isApplicationFeePayment: false,
		};
	},

	methods: {
		getPaymentName(adm) {
			const schoolCategory = this.$page.props.auth.school.school_category;
			const paymentCode = adm?.payment_schedule?.payment_name?.code;

			if (
				schoolCategory === "public" &&
				paymentCode === "flsc_sub_reg_fee_public"
			) {
				return (
					(
						adm?.payment_schedule?.amount *
						this.calculateSelected.length
					).toLocaleString() +
					" ₦" +
					"(" +
					adm.payment_schedule.payment_name.name +
					")"
				);
			}

			if (
				(schoolCategory === "aprivate" ||
					schoolCategory === "uprivate") &&
				paymentCode === "flsc_sub_reg_fee_private"
			) {
				return (
					(
						adm?.payment_schedule?.amount *
						this.calculateSelected.length
					).toLocaleString() +
					" ₦" +
					"(" +
					adm.payment_schedule.payment_name.name +
					")"
				);
			}

			if (paymentCode === "flsc_app_fee") {
				return (
					(
						adm?.payment_schedule?.amount *
						this.calculateSelected.length
					).toLocaleString() +
					" ₦" +
					"(" +
					adm.payment_schedule.payment_name.name +
					")"
				);
			}

			return "";
		},
		setSelectedItem(d) {
			this.slected_data = d;
		},

		getAllNormalPlacememtAdmission() {
			this.loading = true;
			this.loading_text = "fetching Admissions please wait..";
			axios
				.get(
					route(
						"learners_enrollment.learner_placement.admin.setup.get_all_paginated_admission",
						{ fetch_type: "non-paginated" }
					)
				)
				.then((res) => {
					this.admissions = res.data.data;

					var activeAdm = this.admissions.filter((ele) => {
						return ele.status == "active";
					});

					this.filters.admission_id = activeAdm[0] && activeAdm[0].id;

					this.getRecords();
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},

		getEligibleLearnerForPlacement(filters = null, url = false) {
			this.loading = true;
			const admission_id = this.filters.admission_id;
			const fetch_type = this.filters.fetch_type;

			this.loading_text = "Fetching Eligible Learner for placement";
			("Fetching all eligble Learners for your school please wait...");
			let uri = url
				? url
				: this.route(
						"learners_enrollment.learner_placement.admin.process.get_eligible_learners_flsc"
				  );
			axios
				.post(uri, { admission_id, fetch_type })
				.then((res) => {
					this.placable_learners = res.data.data;
					this.school_admission = res.data.admission;
					this.applicantsCount = res.data?.data?.length;

					this.msg = false;
				})
				.catch((err) => {
					this.loading = false;
					this.placable_learners = {};
					this.school_admission = {};
					//   console.log(err?.response.data.message);
					this.msg = true;
					//   this.msg = err?.response.data.message;
				})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
				});
		},

		// getEligibleLearnerForPlacement(admission_id = null, fetch_type = "non-paginated", url = false) {
		// 	this.loading = true;
		// 	this.loading_text = "Fetching Eligible Learner for placement";
		// 	const admission_id = this.filters.admission_id,
		// 	let uri = url
		// 		? url
		// 		: this.route(
		// 			"learners_enrollment.learner_placement.admin.process.get_eligible_learners_flsc"
		// 		);
		// 	axios
		// 		.post(uri, {
		// 			admission_id,
		// 			fetch_type: fetch_type,
		// 		})
		// 		.then((res) => {
		// 			this.placable_learners = res.data.data;
		// 			this.school_admission = res.data.admission;
		// 			this.applicantsCount = res.data?.data?.length;
		// 			this.msg = false;
		// 		})
		// 		.catch((err) => {
		// 			this.loading = false;
		// 			this.placable_learners = {};
		// 			this.school_admission = {};
		// 			this.msg = true;
		// 		})
		// 		.finally(() => {
		// 			this.loading = false;
		// 			this.loading_text = "";
		// 		});
		// },
		fetchApprovedStudentPaymentForBece(id, isApplicationFee = false) {
			this.loading = true;
			this.isApplicationFeePayment = isApplicationFee;

			if (isApplicationFee) {
				const invalidSelection = this.selected.some((studentId) => {
					const student = this.placable_learners.find(
						(s) => s.user_id === studentId
					);
					return !student?.platform_fee_paid;
				});

				if (invalidSelection) {
					toastr["error"](
						"Some selected students haven't paid their platform fee",
						"Error"
					);
					this.loading = false;
					return;
				}
			}

			axios
				.post(
					route(
						"learners_enrollment.bece.client.payment_student_approve",
						{
							payment_schedule_id: id,
						}
					),
					{ selectedApplicant: this.selected }
				)
				.then((res) => {
					this.existing_paid_student_data =
						res.data?.check_existing_paid_for_student || [];

					if (this.existing_paid_student_data.length > 0) {
						this.$bvModal.show("view-approved-student");
					} else {
						this.makePayment(id, isApplicationFee);
					}
				})
				.catch((err) => {
					this.$swal(
						"Error",
						"Network Issue. Please try again",
						"error"
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},

		makePayment(id, isApplicationFee = false) {
			if (!this.selected.length) {
				toastr["error"](
					"Please select at least one student for payment",
					"Error"
				);
				return;
			}

			this.$swal({
				icon: "warning",
				title: isApplicationFee
					? "Pay for FSLC fee"
					: "Please ensure that only the platform fee is paid to Globus account",
				text: "Are you sure you want to perform this operation?",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Yes, Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
				showLoaderOnConfirm: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(
							route(
								"learners_enrollment.learner_placement.admin.process.payment",
								{
									payment_schedule_id: id,
								}
							),
							{
								selectedApplicant: this.selected,
								status: isApplicationFee,
							}
						)
						.then((res) => {
							if (res?.data?.status === false) {
								this.makeSkoolPayPayment(res.data);
							} else {
								this.$inertia
									.post(
										route(
											"learners_enrollment.learner_placement.admin.process.redirect"
										),
										{
											data: res?.data,
										}
									)
									.then(() => {
										this.getRecords();
									})
									.catch(() => {
										toastr["error"](
											"Payment processing failed",
											"Error"
										);
									})
									.finally(() => {
										this.loading = false;
									});
							}
						})
						.catch((err) => {
							console.log(err);

							toastr["error"](
								"Network Issue. Please try again",
								"Error"
							);
						})
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
					this.loading = false;
				}
			});
		},

		getNextPage(k) {
			this.getEligibleLearnerForPlacement(this.filters, k);
			this.approvedPayment(this.filters?.admission_id);
		},
		getRecords() {
			this.getEligibleLearnerForPlacement(this.filters);
			this.approvedPayment(this.filters?.admission_id);
		},

		fetchPayHistory(applicant_id) {
			this.loading = true;
			axios
				.post(
					route("admission.client.bece.fetch_bece_payment_history", {
						user_id: applicant_id,
					})
				)
				.then((res) => {
					this.history = res.data;
				})
				.catch((err) => {
					this.$swal(
						"Error",
						"Network Issue.Pls try again ",
						"error"
					);
				})
				.finally(() => {
					this.loading = false;
				});
		},

		async requery_if_private(data) {
			// this is to find a student that has not paid from the students on this page..
			// if found, and the school is private school, fetch the payment history of that student and start running
			// check status on each of the students payment history provided the transaction is pending...

			var findStudent = data.find((stu) => {
				return stu.is_paid == "no";
			});

			if (
				(this.$page.props.auth.school.school_category == "uprivate" ||
					this.$page.props.auth.school.school_category ==
						"aprivate") &&
				findStudent
			) {
				try {
					var studentHistories = await axios.post(
						route(
							"admission.client.bece.fetch_bece_payment_history",
							{
								user_id: findStudent.id,
							}
						)
					);

					studentHistories.data.forEach((ele) => {
						if (ele.status == "pending") {
							this.checkStatus(findStudent.id, ele.batch_id);
						}
					});
					// if(this.count){
					//   this.fetchParentApplicants(this.admissions.id);
					// }
					// this.count++;
				} catch (error) {}
			}
		},

		checkStatus(applicant_id, batch_id) {
			this.loading = true;
			axios
				.post(
					route("admission.client.bece.pay_callback", {
						user_id: applicant_id,
					}),
					{ request_id: batch_id }
				)
				.then((res) => {
					this.fetchParentApplicants(this.admissions.id);
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
				});
		},
		approvedPayment(admission) {
			console.log(admission);

			this.loading = true;
			axios
				.get(
					route(
						"learners_enrollment.learner_placement.admin.process.get_approved_payment",
						{
							admission_id: admission
								? admission
								: this.admissions.id,
							school_id: this.$page.props.auth.school.id,
						}
					)
				)
				.then((res) => {
					this.approved_std_payment = res.data;
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
				});
		},
		getSubjects() {
			this.subAllocationLoading = true;
			axios({
				method: "get",
				url: this.route(
					"core.structure.registration.subject_teacher.get_subjects_religion",
					{
						school_id: this.$page.props.auth.school.id,
					}
				),
			})
				.then((res) => {
					this.subject_teachers = res.data;
				})
				.catch((err) => {
					this.$swal("Error", "error", "error");
				})
				.finally(() => {
					this.subAllocationLoading = false;
				});
		},

		//add or remove registration
		addOrRemoveCourse(user_id, subj_id, index, school_id) {
			document.getElementById("spin" + subj_id + index).style.display =
				"block";
			document.getElementById("mark" + subj_id + index).style.display =
				"none";
			this.loading = true;
			axios({
				method: "post",
				url: this.route(
					"learners_enrollment.learner_placement.admin.process.register_flsc_subject"
				),
				data: {
					user_id: user_id,
					subj_id: subj_id,
					school_id: school_id,
				},
			})
				.then((res) => {
					this.getRecords();
					document.getElementById(
						"mark" + subj_id + index
					).style.display = "block";
					document.getElementById(
						"spin" + subj_id + index
					).style.display = "none";
					toastr.success("Registration Successful", "Success");
				})
				.catch((err) => {
					document.getElementById(
						"mark" + subj_id + index
					).style.display = "block";
					document.getElementById(
						"spin" + subj_id + index
					).style.display = "none";
					toastr.error("Error", "Error");
				})
				.finally(() => {
					document.getElementById(
						"mark" + subj_id + index
					).style.display = "block";
					document.getElementById(
						"spin" + subj_id + index
					).style.display = "none";
					this.loading = false;
				});
		},

		regPerticularSubject(subject) {
			this.$swal({
				icon: "warning",
				title: "Register " + subject.subject_name + " for all student",
				text: "Are you sure you want to Perform this operation ?",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
				showLoaderOnConfirm: true,
			}).then((result) => {
				if (result.value) {
					this.loading = true;
					axios({
						method: "post",
						url: this.route(
							"learners_enrollment.learner_placement.admin.process.registerFslcSubjectForAllStudent"
						),
						data: {
							filters: {
								placable_learners: this.placable_learners,
								subject_id: subject.id,
							},
						},
					})
						.then((res) => {
							toastr.success("Operation Successful", "success");
							this.loading = false;
							this.getRecords();
						})
						.catch((err) => {
							this.loading = false;
							toastr.error(
								"Error Registering Subjects for Students",
								"error"
							);
						})
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
					this.loading = false;
				}
			});
		},
		deRegPerticularSubject(subject) {
			this.$swal({
				icon: "warning",
				title: "Remove " + subject.subject_name + " for all student",
				text: "Are you sure you want to Perform this operation ?",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
				showLoaderOnConfirm: true,
			}).then((result) => {
				if (result.value) {
					this.loading = true;
					axios({
						method: "post",
						url: this.route(
							"learners_enrollment.learner_placement.admin.process.de_register_subject_for_all_fslc_student"
						),
						data: {
							filters: {
								placable_learners: this.placable_learners,
								subject_id: subject.id,
							},
						},
					})
						.then((res) => {
							toastr.success("Operation Successful", "success");
							this.loading = false;
							this.getRecords();
						})
						.catch((err) => {
							this.loading = false;
							toastr.error(
								"Error Registering Subjects for Students",
								"error"
							);
						})
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
					this.loading = false;
				}
			});
		},
		calcSelected() {
			this.calculateSelected = this.selected;
		},
	},
	mounted() {
		this.getAllNormalPlacememtAdmission();
		this.getSubjects();
	},
	computed: {
		selectAll: {
			get() {
				if (!this.placable_learners) return false;

				const eligibleStudents = this.isApplicationFeePayment
					? this.placable_learners.filter(
							(s) => s.platform_fee_paid && !s.is_paid
					  )
					: this.placable_learners.filter((s) => !s.is_paid);

				return this.selected.length === eligibleStudents.length;
			},
			set(value) {
				let selected = [];

				if (value) {
					this.placable_learners?.forEach((student) => {
						if (this.isApplicationFeePayment) {
							if (student.platform_fee_paid && !student.is_paid) {
								selected.push(student.user_id);
							}
						} else {
							if (!student.is_paid) {
								selected.push(student.user_id);
							}
						}
					});
				}

				this.selected = selected;
				this.calcSelected();
			},
		},
	},
};
</script>
<style scoped>
.mySpin {
	display: none;
}
</style>
