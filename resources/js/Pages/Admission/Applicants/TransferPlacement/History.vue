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
								Transaction History for
								<!-- &nbsp; <b class="mr-auto">{{ history.user.lname }} {{ history.user.fname }} {{ history.user.mname }}</b> -->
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
							<div class="alert alert-info">
								<p class="h6">
									If you have a Decline Transaction for which
									account has been debited, click on the Check
									Status from the Action Menu to auto update
									your transaction. The status will be
									automatically updated as APPROVED if the
									transaction is found successful. Otherwise,
									check with your Bank
								</p>
							</div>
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
											v-model="filter.search"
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
											v-model="filter.status"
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
											v-model="filter.from"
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
											v-model="filter.to"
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
											<th width="5%">#</th>
											<th width="15%">Transaction ID</th>
											<th width="15%">Payment Code</th>
											<th width="15%">Amount (₦)</th>
											<th>Transaction Date</th>
											<th width="15%">Status</th>
											<th width="5%">Action</th>
										</tr>
									</thead>
									<tbody>
										<tr
											v-for="(
												his, index
											) in history.history"
											:key="his.id"
										>
											<td>{{ index + 1 }}</td>
											<td>
												{{
													his.transaction_reference_id
												}}
											</td>
											<td>
												{{
													getPayCode(his.raw_response)
												}}
											</td>
											<td>{{ his.amount }}</td>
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
																		'approved' &&
																	his.gateway_type ==
																		'bpms'
																"
																tabindex="0"
																class="dropdown-item"
																@click="
																	checkStatus(
																		his.transaction_reference_id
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
																v-if="
																	his.status !=
																		'approved' &&
																	his.gateway_type ==
																		'skoolpay'
																"
																tabindex="0"
																class="dropdown-item"
																@click="
																	checkStatusAutocredit(
																		his.transaction_reference_id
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
															<a
																type="a"
																v-if="
																	his.status ==
																	'approved'
																"
																tabindex="0"
																class="dropdown-item"
																:href="
																	'../client/ce/print_receipt/' +
																	his.transaction_reference_id
																"
															>
																<i
																	class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
																></i>
																<span
																	>Print
																	Receipt</span
																>
															</a>
														</div>
													</b-dropdown>
												</div>
											</td>
										</tr>
									</tbody>
								</table>
								<div class="text-right text-white">
									<inertia-link :href="back_page">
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
		<!-- <b-modal id="create-card" size="lg" hide-footer title="Create Session">
      <create :my_modal="this.$bvModal" />
    </b-modal> -->
		<!-- END create Application modal -->
	</div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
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
	props: ["applicant_id", "back_page"],
	components: {
		PageTitle,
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
			filter: {},
		};
	},
	methods: {
		fetchPayHistory() {
			this.loading = true;
			axios
				.post(
					route(
						"admission.transfer_placement.transactions.fetch_payment_history",
						{ user_id: this.applicant_id }
					),

					{
						filters: this.filter,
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
		checkStatus(data) {
			this.loading = true;
			axios
				.post(
					"/admission/transfer_placement/transactions/callback_home",
					{ request_id: data }
				)
				.then((res) => {
					this.fetchPayHistory();
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
				});
		},
		checkStatusAutocredit(data) {
			this.loading = true;
			axios
				.post(
					"/admission/transfer_placement/transactions/pay/callback-autocredit",
					{ request_id: data }
				)
				.then((res) => {
					this.fetchPayHistory();
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
				});
		},
		getPayCode(response) {
			if (response && response.status) {
				return response.payment_code;
			}
			return null;
		},
	},
	mounted() {
		this.fetchPayHistory();
	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
