<template>
	<div>
		<page-title
			:heading="heading"
			:subheading="subheading"
			:icon="icon"
		></page-title>
		<transition name="fade" mode="out-in">
			<div class="row">
				<div class="col-sm-12">
					<div class="mb-3 card">
						<div class="card-header-tab card-header">
							<div
								class="card-header-title font-size-lg text-capitalize font-weight-normal"
							>
								<i
									class="header-icon lnr-dice mr-3 text-muted opacity-6"
								>
								</i>
								Transaction History
							</div>
							<div
								class="btn-actions-pane-right text-capitalize actions-icon-btn"
							>
								<!-- <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-card')"
                    >
                      <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                      <span>Add New Session</span>
                    </button>
                  </div>
                </b-dropdown> -->
							</div>
						</div>
						<div class="card-body">
							<VueElementLoading
								:active="loading"
								spinner="line-scale"
								color="var(--primary)"
							/>
							<!-- <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
              </div> -->
							<div class="row mb-3">
								<div class="col-md-3 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text"
												>Search</span
											>
										</div>
										<input
											type="text"
											placeholder="Search..."
											class="form-control"
											v-model="filters.search"
										/>
									</div>
								</div>
								<div class="col-md-3 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text"
												>Status</span
											>
										</div>
										<select
											class="form-control custom"
											v-model="filters.status"
										>
											<option value="">
												--select status--
											</option>
											<option value="pending">
												PENDING
											</option>
											<option value="approved">
												APPROVED
											</option>
											<option value="declined">
												DECLINED
											</option>
										</select>
									</div>
								</div>
								<div class="col-md-2 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text"
												>From</span
											>
										</div>
										<input
											type="date"
											class="form-control"
											v-model="filters.from"
											required
										/>
									</div>
								</div>
								<div class="col-md-2 mb-2">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text"
												>To</span
											>
										</div>
										<input
											type="date"
											class="form-control"
											v-model="filters.to"
											required
										/>
									</div>
								</div>
								<div class="col-md-2">
									<button
										type="button"
										class="btn btn-alternate"
										@click="fetchPayHistory()"
									>
										Search
									</button>
								</div>
							</div>
							<div class="scroll-area-lg">
								<table
									class="table table-sm table-striped table-bordered table-hover"
								>
									<thead>
										<tr>
											<th width="2%">#</th>
											<th width="20%">
												Transaction Batch ID
											</th>
											<th width="15%">Payment Name</th>
											<th width="15%">
												Expected Amount (₦)
											</th>
											<th width="15%">Amount Paid (₦)</th>
											<th width="15%">No. of Student</th>
											<th width="20%">
												Transaction Date
											</th>
											<th width="5%">Status</th>
											<th width="3%">Action</th>
										</tr>
									</thead>
									<tbody>
										<tr
											v-for="(his, index) in history"
											:key="his.id"
										>
											<td>{{ index + 1 }}</td>
											<td>{{ his.batch_id }}</td>
											<td>{{ his.name }}</td>
											<td>
												₦{{
													his.expected_amount.toLocaleString()
												}}
											</td>
											<td v-if="his.amount != ''">
												₦{{
													his.amount.toLocaleString()
												}}
											</td>
											<td v-if="his.amount == ''">-</td>
											<td>
												{{
													his.no_of_student.toLocaleString()
												}}
											</td>
											<td>{{ his.transaction_date }}</td>
											<td>
												<div
													class="mb-2 mr-2 badge badge-pill"
													:class="{
														'badge-success':
															his.status ==
															'approved',
														'badge-danger':
															his.status ==
															'declined',
														'badge-secondary':
															his.status ==
															'pending',
													}"
												>
													{{ his.status }}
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
																v-if="
																	his.status !=
																	'approved'
																"
																tabindex="0"
																class="dropdown-item"
																@click="
																	checkStatus(
																		his.batch_id
																	)
																"
															>
																<i
																	class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
																></i>
																<span
																	>Check
																	Status</span
																>
															</button>

															<button
																type="button"
																tabindex="0"
																class="dropdown-item"
																@click="
																	$bvModal.show(
																		'view-student'
																	);
																	ViewPayment(
																		his.batch_id
																	);
																"
															>
																<i
																	class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
																></i>
																<span
																	>View
																	Learners
																	Paid
																	For</span
																>
															</button>
															<!-- <button
                                type="button"
                                v-if="his.status != 'approved'"
                                tabindex="0"
                                class="dropdown-item"
                                @click="getCurrent(his); $bvModal.show('pos-proof')"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Verify POS</span>
                              </button> -->
															<!-- <a
                                type="a"
                                v-if="his.status == 'approved'"
                                tabindex="0"
                                class="dropdown-item"
                                target="_blank"
                                :href="
                                  '/learners_enrollment/bece/client/receipt/' +
                                  his.batch_id
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Print Receipt</span>
                              </a> -->
														</div>
													</b-dropdown>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
								<div class="text-right text-white">
									<inertia-link :href="'./'">
										<button class="btn btn-warning">
											Back
										</button>
									</inertia-link>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</transition>
		<!-- create Application modal -->
		<!-- <b-modal id="pos-proof" size="lg" hide-footer title="POS Payment Verification">
      <POS :my_modal="this.$bvModal" :transaction="current_transaction" />
    </b-modal> -->
		<!-- END create Application modal -->
		<!-- create Application modal -->
		<b-modal
			id="view-student"
			size="xl"
			hide-footer
			title=" Learners Paid For"
		>
			<ViewAllStudentPaidFor
				:my_modal="this.$bvModal"
				:students_history="students_history"
			/>
		</b-modal>
		<!-- END create Application modal -->
	</div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import ViewAllStudentPaidFor from "./ViewAllStudentPaidFor.vue";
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
import VueElementLoading from "vue-element-loading";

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
	props: ["applicant_id"],
	components: {
		PageTitle,
		ViewAllStudentPaidFor,
		"font-awesome-icon": FontAwesomeIcon,
		VueElementLoading,
	},
	data() {
		return {
			heading: "Transaction History",
			subheading: "",
			icon: "pe-7s-plane icon-gradient bg-tempting-azure",
			loading: false,
			history: {},
			current_transaction: {},
			students_history: {},
			filters: {},
		};
	},
	methods: {
		fetchPayHistory() {
			this.loading = true;
			axios
				.post(
					route(
						"learners_enrollment.learner_placement.admin.process.fetch_fslc_payment_history",
						{ school_id: this.$page.props.auth.school.id }
					),
					{
						filters: this.filters,
					}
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

		getCurrent(data) {
			this.current_transaction = data;
		},
		checkStatus(data) {
			this.loading = true;
			axios
				.post(
					route("learners_enrollment.bece.client.pay_callback", {
						user_id: this.applicant_id,
					}),
					{ request_id: data }
				)
				.then((res) => {
					this.fetchPayHistory();
				})
				.catch((err) => {
					this.$swal("Error", err.response.data.message, "error");
				})
				.finally(() => {
					this.loading = false;
				});
		},
		ViewPayment(data) {
			this.loading = true;
			axios
				.post(
					route(
						"learners_enrollment.learner_placement.admin.process.fetch_flsc_school_payment_history_students",
						{
							school_id: this.$page.props.auth.school.id,
							batch_id: data,
						}
					)
				)
				.then((res) => {
					this.students_history = res.data;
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
	},
	mounted() {
		this.fetchPayHistory();
		eventBus.$on("PaymentSuccessful", () => {
			toastr["success"]("Payment Successful", "Success");
			this.fetchPayHistory();
		});

		eventBus.$on("PaymentFailed", () => {
			this.$swal("Error", "Payment not Successful", "error");
		});
	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
