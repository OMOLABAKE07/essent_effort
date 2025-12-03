<template>
	<div>
		<transition
			name="fade"
			mode="out-in"
			v-if="this.$page.props.auth.ogsq_org_info"
		>
			<div>
				<page-title
					:heading="heading"
					:subheading="subheading"
					:icon="icon"
				></page-title>
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Dashboard</li>
						<li class="breadcrumb-item active" aria-current="page">
							Onboard Trainee
						</li>
					</ol>
				</nav>
				<VueElementLoading
					:active="loading"
					spinner="line-scale"
					color="var(--primary)"
				/>
				<div class="main-card mb-3 card shadow">
					<div class="card-body">
						<div
							class="row mb-4"
							style="border-bottom: 1px solid #dddddd !important"
						>
							<div class="col-md-3">
								<div class="card mb-3 widget-content">
									<div class="widget-content-wrapper">
										<div class="widget-content-left">
											<div class="widget-heading">
												Total Trainee
											</div>
											<!-- <div class="widget-subheading">Reg. Students</div> -->
										</div>
										<div class="widget-content-right">
											<div
												class="widget-numbers text-success"
											>
												<span>{{
													tot_lin_request
												}}</span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div
									class="card mb-3 widget-content"
									style="cursor: pointer"
									@click="
										$bvModal.show(
											'view-all-student-analytic-approve'
										)
									"
								>
									<div class="widget-content-wrapper">
										<div class="widget-content-left">
											<div class="widget-heading">
												Learners with ULN
											</div>
										</div>
										<div class="widget-content-right">
											<div
												class="widget-numbers text-success"
											>
												<span>{{
													anal_student_ap
												}}</span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div
									class="card mb-3 widget-content"
									style="cursor: pointer"
									@click="
										$bvModal.show(
											'view-all-student-analytic-pend'
										)
									"
								>
									<div class="widget-content-wrapper">
										<div class="widget-content-left">
											<div class="widget-heading">
												Learners without ULN
											</div>
										</div>
										<div class="widget-content-right">
											<div
												class="widget-numbers text-success"
											>
												<span>{{
													anal_student_pend
												}}</span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div
									class="card mb-3 widget-content"
									style="cursor: pointer"
									@click="
										$bvModal.show(
											'view-all-student-analytic-rej'
										)
									"
								>
									<div class="widget-content-wrapper">
										<div class="widget-content-left">
											<div class="widget-heading">
												Rejected ULN
											</div>
										</div>
										<div class="widget-content-right">
											<div
												class="widget-numbers text-success"
											>
												<span>{{
													anal_student_rej
												}}</span>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3 mb-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<span class="input-group-text"
											>Treat Status</span
										>
									</div>
									<select
										class="form-control custom-select"
										v-model="filters.status"
										@change="
											getAllLinRequestStudent(
												filters.status
											)
										"
									>
										<option value="">--select--</option>
										<option value="rejected">
											Rejected
										</option>
										<option value="pending">Pending</option>
										<option value="approved">
											Approved
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-3">
								<div class="input-group">
									<input
										type="text"
										v-model="filters.search"
										class="form-control"
										id=""
										placeholder="Search"
									/>
									<div class="input-group-append">
										<button
											class="btn btn-primary"
											@click="
												getAllLinRequestStudent(filters)
											"
										>
											search
										</button>
									</div>
								</div>
							</div>

							<div
								class="col-md-3 mb-3"
								v-if="
									this.$page.props.auth.ogsq_org_info
										?.org_name
								"
							>
								<button
									class="btn btn-alternate px-5 float-right d-sm-block"
									type="button"
									@click="$bvModal.show('add-student')"
								>
									Add Trainee Info
								</button>
								<!-- remember to attach permission to the below -->
								<!-- <button
									class="btn btn-alternate px-5 float-lg-right d-sm-block"
									type="button"
									@click="$bvModal.show('generate-uln')"
									v-if="
										!this.$page.props.auth.ogsq_org_info
											?.org_name
									"
								>
									Generate Unique Learner Number
								</button> -->
							</div>
							<div class="col-md-12">
								<div class="row mb-3">
									<div class="col-md-12">
										<VueElementLoading
											:active="loading1"
											spinner="line-scale"
											color="var(--primary)"
										/>
										<div
											class="table-responsive-sm"
											v-if="
												all_student_request?.data
													?.length > 0
											"
										>
											<table
												class="table table-striped table-bordered table-hover"
											>
												<thead>
													<tr>
														<th width="3%">S/N</th>
														<th width="30%">
															Trainee Info.
														</th>
														<th width="10%">DOB</th>

														<th width="20%">
															State
														</th>
														<th width="20%">Lga</th>
														<th width="20%">
															Status
														</th>
														<th width="5%">
															Action
														</th>
													</tr>
												</thead>
												<tbody>
													<tr
														v-for="(
															st, index
														) in all_student_request.data"
														:key="index"
													>
														<td>
															<div
																class="badge badge-secondary"
															>
																{{ index + 1 }}
															</div>
														</td>
														<td
															class="fixed-column"
														>
															<div
																class="widget-content p-0"
															>
																<div
																	class="widget-content-wrapper"
																>
																	<div
																		class="widget-content-left mr-3"
																	>
																		<div
																			class="avatar-icon-wrapper mb-3 avatar-icon-xl"
																		>
																			<div
																				class="avatar-icon"
																			>
																				<img
																					:src="
																						st
																							.user
																							.image
																					"
																					alt="Avatar 5"
																				/>
																			</div>
																		</div>
																	</div>
																	<div
																		class="widget-content-left"
																	>
																		<div
																			class="widget-heading"
																		>
																			{{
																				st
																					.user
																					.lname
																			}}
																			{{
																				st
																					.user
																					.fname
																			}}
																			{{
																				st
																					.user
																					.mname
																			}}
																		</div>
																		<div
																			class="widget-subheading"
																		>
																			<span
																				class="text-capitalize"
																				>{{
																					st
																						.user
																						.email
																				}}</span
																			>
																		</div>
																		<div
																			class="widget-subheading"
																		>
																			<span
																				class="text-capitalize badge badge-pill badge-secondary"
																				>{{
																					st
																						.user
																						.sex
																				}}</span
																			>
																		</div>
																	</div>
																	<div
																		class="widget-content-right"
																	>
																		<div
																			class="badge badge-danger"
																		>
																			{{
																				st.unique_learner_no
																					? st.unique_learner_no
																					: "_"
																			}}
																		</div>
																	</div>
																</div>
															</div>
														</td>
														<td>
															{{ st.user.dob }}
														</td>

														<td>
															{{
																st.user.lga
																	.state
																	.stname
															}}
														</td>
														<td>
															{{
																st.user.lga
																	.lganame
															}}
														</td>

														<td>
															<div
																class="ml-1 badge badge-pill badge-success"
																:class="{
																	'badge-success':
																		st.status ==
																		'approved',
																	'badge-danger':
																		st.status ==
																		'rejected',
																	'badge-warning':
																		st.status ==
																		'pending',
																}"
															>
																{{ st.status }}
															</div>
														</td>
														<td>
															<div
																class="btn-actions-pane-right text-capitalize actions-icon-btn"
															>
																<b-dropdown
																	toggle-class="btn-icon btn-icon-only"
																	variant="link"
																	right
																>
																	<span
																		slot="button-content"
																	>
																		<font-awesome-icon
																			icon="th"
																		/>
																	</span>
																	<div>
																		<button
																			type="button"
																			tabindex="0"
																			class="dropdown-item"
																			@click="
																				$bvModal.show(
																					'view-student'
																				);
																				setCurrent(
																					st
																				);
																			"
																		>
																			<span
																				><strong
																					>View
																					Trainee
																					Info</strong
																				></span
																			>
																		</button>
																		<button
																			type="button"
																			tabindex="0"
																			class="dropdown-item"
																			@click="
																				$bvModal.show(
																					'edit-student'
																				);
																				setCurrent(
																					st
																				);
																			"
																		>
																			<span
																				><strong
																					>Edit
																					Trainee
																					Info</strong
																				></span
																			>
																		</button>
																	</div>
																</b-dropdown>
															</div>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
										<div
											class="alert alert-info text-center"
											v-else
										>
											<h3>No record found</h3>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="card-footer">
							<pagination
								:links="all_student_request?.links"
								v-on:fetchDataFrom="getNextPage($event)"
							></pagination>
						</div>
					</div>
				</div>
			</div>
		</transition>
		<transition
			name="fade"
			mode="out-in"
			v-if="!this.$page.props.auth.ogsq_org_info"
		>
			<div>
				<page-title
					:heading="heading"
					:subheading="subheading"
					:icon="icon"
				></page-title>
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item">Dashboard</li>
						<li class="breadcrumb-item active" aria-current="page">
							Onboarding Trainee Admin
						</li>
					</ol>
				</nav>
				<VueElementLoading
					:active="loading"
					spinner="line-scale"
					color="var(--primary)"
				/>
				<div class="main-card mb-3 card shadow">
					<div class="card-body">
						<div class="row">
							<div class="col-md-3">
								<div class="input-group">
									<input
										type="text"
										v-model="filters.search"
										class="form-control"
										id=""
										placeholder="Search"
									/>
									<div class="input-group-append">
										<button
											class="btn btn-primary"
											@click="
												getAllLinRequestStudent(filters)
											"
										>
											search
										</button>
									</div>
								</div>
							</div>

							<div class="col-md-12">
								<div class="row mb-3">
									<div class="col-md-12">
										<VueElementLoading
											:active="loading1"
											spinner="line-scale"
											color="var(--primary)"
										/>
										<div
											class="table-responsive-sm"
											v-if="
												all_requested_organizations
													?.data?.length > 0
											"
										>
											<table
												class="table table-striped table-bordered table-hover"
											>
												<thead>
													<tr>
														<th width="3%">S/N</th>
														<th width="30%">
															Organization Name.
														</th>
														<th width="10%">
															Total Requested
														</th>

														<th width="5%">
															Action
														</th>
													</tr>
												</thead>
												<tbody>
													<tr
														v-for="(
															st, index
														) in all_requested_organizations.data"
														:key="index"
													>
														<td>
															<div
																class="badge badge-secondary"
															>
																{{ index + 1 }}
															</div>
														</td>
														<td
															class="fixed-column"
														>
															<div
																class="widget-content p-0"
															>
																<div
																	class="widget-content-wrapper"
																>
																	<div
																		class="widget-content-left mr-3"
																	>
																		<div
																			class="avatar-icon-wrapper mb-3 avatar-icon-xl"
																		>
																			<div
																				class="avatar-icon"
																			>
																				<img
																					:src="
																						st
																							.organization
																							.image
																					"
																					alt="Avatar 5"
																				/>
																			</div>
																		</div>
																	</div>
																	<div
																		class="widget-content-left"
																	>
																		<div
																			class="widget-heading"
																		>
																			{{
																				st
																					.organization
																					.org_name
																			}}
																		</div>
																		<div
																			class="widget-subheading"
																		>
																			<span
																				class="text-capitalize"
																				>{{
																					st
																						.organization
																						.email
																				}}</span
																			>
																		</div>
																		<div
																			class="widget-subheading"
																		>
																			<span
																				class="text-capitalize badge badge-pill badge-secondary"
																				>{{
																					st
																						.organization
																						.phone
																				}}</span
																			>
																		</div>
																	</div>
																	<div
																		class="widget-content-right"
																	>
																		<div
																			class="badge badge-danger"
																		>
																			{{
																				st.organization
																					? st
																							.organization
																							.center_number
																					: "_"
																			}}
																		</div>
																	</div>
																</div>
															</div>
														</td>

														<td>
															{{
																st.organization
																	.lga.state
																	.stname
															}}
														</td>
														<td>
															{{
																st.organization
																	.lga.lganame
															}}
														</td>

														<td>
															<div
																class="btn-actions-pane-right text-capitalize actions-icon-btn"
															>
																<b-dropdown
																	toggle-class="btn-icon btn-icon-only"
																	variant="link"
																	right
																>
																	<span
																		slot="button-content"
																	>
																		<font-awesome-icon
																			icon="th"
																		/>
																	</span>
																	<div>
																		<button
																			type="button"
																			tabindex="0"
																			class="dropdown-item"
																			@click="
																				$bvModal.show(
																					'view-student'
																				);
																				setCurrent(
																					st
																				);
																			"
																		>
																			<span
																				><strong
																					>View
																					Trainee
																					Info</strong
																				></span
																			>
																		</button>
																		<button
																			type="button"
																			tabindex="0"
																			class="dropdown-item"
																			@click="
																				$bvModal.show(
																					'edit-student'
																				);
																				setCurrent(
																					st
																				);
																			"
																		>
																			<span
																				><strong
																					>Edit
																					Trainee
																					Info</strong
																				></span
																			>
																		</button>
																	</div>
																</b-dropdown>
															</div>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
										<div
											class="alert alert-info text-center"
											v-else
										>
											<h3>No record found</h3>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="card-footer">
							<pagination
								:links="all_student_request?.links"
								v-on:fetchDataFrom="getNextPage($event)"
							></pagination>
						</div>
					</div>
				</div>
			</div>
		</transition>
		<b-modal
			size="lg"
			id="add-student"
			hide-footer
			:title="'Add Trainee Info'"
		>
			<AddStudent
				@student-added="getAllLinRequestStudent"
				:my_modal="this.$bvModal"
			/>
		</b-modal>
		<b-modal
			size="lg"
			id="view-student"
			hide-footer
			:title="'View Student Info'"
		>
			<ViewInfo
				@student-added="getAllLinRequestStudent"
				:my_modal="this.$bvModal"
				:form="current"
			/>
		</b-modal>
		<b-modal
			size="lg"
			id="edit-student"
			hide-footer
			:title="'Edit Learner Info'"
		>
			<EditInfo
				@student-added="getAllLinRequestStudent"
				:my_modal="this.$bvModal"
				:form="current"
			/>
		</b-modal>
	</div>
</template>

<script>
import vueEasyPrint from "vue-easy-print";
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import AddStudent from "./Partials/AddStudent.vue";
import ViewInfo from "./Partials/ViewInfo.vue";
import EditInfo from "./Partials/EditInfo.vue";
import ViewReason from "./Partials/ViewReason.vue";

import vSelect from "vue-select";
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
		PageTitle,
		Pagination,
		"font-awesome-icon": FontAwesomeIcon,
		VueElementLoading,
		vueEasyPrint,
		AddStudent,
		ViewInfo,
		EditInfo,
		ViewReason,

		// BarChat,
		// ToggleButton,
	},
	data() {
		return {
			session_term: {},
			student_analytics: [],
			heading: "School LIN Request",
			subheading: ".",
			icon: "pe-7s-user icon-gradient bg-tempting-azure",
			filters: {
				organization_id: "",
			},
			loading: false,
			loading1: false,
			all_student_request: {},
			form: {},
			current: {},
			tot_lin_request: 0,
			anal_student_ap: 0,
			anal_student_pend: 0,
			anal_student_rej: 0,
			reason_detail: "",
		};
	},
	methods: {
		getAllLinRequestStudent(filters = null, url = false) {
			this.loading1 = true;
			let uri = url ? url : route("ogsq.training_center.trainee.all");
			axios
				.post(uri, { filters: this.filters })
				.then((res) => {
					if (this.filters.organization_id) {
						this.all_student_request = res.data.data;

						this.tot_lin_request =
							res.data.analytics.tot_lin_request;
						this.anal_student_ap =
							res.data.analytics.tot_approved_lin;
						this.anal_student_rej =
							res.data.analytics.tot_rejected_lin;
						this.anal_student_pend =
							res.data.analytics.tot_pending_lin;
					}
					if (!this.filters.organization_id) {
						this.all_requested_organizations = res.data.data;
					}
					// this.loading1 = true;
				})
				.catch((err) => {
					// this.loading1 = false;
				})
				.finally(() => {
					this.loading1 = false;
				});
		},
		getNextPage(k) {
			this.getAllLinRequestStudent(this.filters, k);
		},

		setCurrent(data) {
			this.current = data;
		},
	},
	computed: {},
	mounted() {
		this.heading = this.$page.props.auth.ogsq_org_info?.org_name;
		this.filters.organization_id = this.$page.props.auth.ogsq_org_info?.id;
		this.getAllLinRequestStudent();
	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style>
table th,
.table td {
	vertical-align: middle !important;
}

.text-info {
	color: #023cc1 !important;
}

.text-primary {
	color: #0a160b !important;
}

.pointer:hover {
	color: rgb(75, 108, 26);
	cursor: pointer;
	text-decoration: underline;
}

.action_div .dropdown-toggle::after {
	display: none !important;
}
</style>
