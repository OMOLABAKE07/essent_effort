<template>
	<div class="main-card card">
		<VueElementLoading
			:active="loading"
			:text="loading_text"
			spinner="line-scale"
			color="var(--primary)"
		/>
		<div class="card-body">
			<div class="row mb-3">
				<div class="col-md-3 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Search</span>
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
							<span class="input-group-text">Status</span>
						</div>
						<select
							class="form-control custom"
							v-model="filters.status"
						>
							<option value="">--select status--</option>
							<option value="pending">PENDING</option>
							<option value="approved">APPROVED</option>
							<option value="declined">DECLINED</option>
						</select>
					</div>
				</div>
				<div class="col-md-2 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">From</span>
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
							<span class="input-group-text">To</span>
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
			<div class="table-responsive-ms">
				<table class="table table-sm table-bordered table-hover">
					<thead>
						<tr>
							<th>#</th>
							<th>Transaction ID</th>
							<th>Batch ID</th>
							<th>Payment Description</th>
							<th>Expected Amount</th>
							<th>Amount Paid</th>
							<th>Transaction Date</th>
							<th>Approval Statue</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(trans, index) in transactions" :key="index">
							<td>{{ index + 1 }}</td>
							<td>{{ trans.transaction_reference_id }}</td>
							<td>{{ trans.batch_id }}</td>
							<td>{{ trans.transaction_description }}</td>
							<td>{{ trans.expected_amount }}</td>
							<td>{{ trans.amount_paid }}</td>
							<td>{{ trans.transaction_date }}</td>
							<td>
								<div
									class="mb-2 mr-2 badge badge-pill badge-success"
									:class="{
										'badge-success':
											trans.status == 'approved',
										'badge-danger':
											trans.status == 'pending',
										'badge-info':
											trans.status == 'declined',
									}"
								>
									{{ trans.status }}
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
										<span slot="button-content">
											<font-awesome-icon icon="th" />
										</span>
										<div>
											<button
												type="button"
												tabindex="0"
												class="dropdown-item"
												@click="
													requery_transaction(
														trans.batch_id
													)
												"
												v-if="
													trans.status != 'approved'
												"
											>
												<i
													class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
												></i>
												<span>Requery Transaction</span>
											</button>
											<a
												type="a"
												v-if="
													trans.status == 'approved'
												"
												tabindex="0"
												class="dropdown-item"
												:href="
													route(
														'admission.client.ce.print_receipt',
														trans.transaction_reference_id
													)
												"
											>
												<i
													class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
												></i>
												<span>Print Receipt</span>
											</a>
										</div>
									</b-dropdown>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="d-block text-right card-footer">
			<button
				type="button"
				class="mr-2 btn btn-link btn-sm"
				@click="closeMe"
			>
				Close
			</button>
		</div>
	</div>
</template>

<script>
import toastr from "toastr";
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
	props: {
		my_modal: Object,
		applicant: Object,
		user_id: String,
		session_term_id: Number,
	},
	components: {
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
	},
	data() {
		return {
			loading: false,
			loading_text: "",
			transactions: {},
			errorMsg: "",
			filters: {},
		};
	},
	methods: {
		fetchPayments() {
			this.loading = true;
			this.loading_text =
				"fetching all transaction attemp. please wait...";

			axios
				.post(
					route("result.client.dossier.get_my_pay_history", {
						user_id: this.user_id,
						session_term_id: this.session_term_id,
					}),

					{ filters: this.filters }
				)
				.then((res) => {
					if (res.data.status) {
						this.transactions = res.data.data;
						console.log(this.transactions, 999);
					}
				})
				.catch((err) => {
					this.$swal("Error", "Server Issue.Pls try again ", "error");
				})
				.finally(() => {
					this.loading = false;
				});
		},
		requery_transaction(trans_request_id) {
			this.loading = true;
			this.loading_text = "Updating transaction Status. Please wait...";

			axios
				.post(this.route("revenue_manager.client.callback"), {
					transaction_id: trans_request_id,
				})
				.then((res) => {
					console.log(res);
				})
				.catch((err) => {
					// this.$swal("Error", "Network Issue.Pls try again ", "error");
				})
				.finally(() => {
					this.loading = false;
					this.loading_text = "";
					eventBus.$emit("transaction_requeried");
					this.fetchPayments();
				});
		},
		closeMe() {
			this.my_modal.hide("transaction-history");
		},
	},
	mounted() {
		console.log(this.applicant);
		this.fetchPayments();
	},
};
</script>

<style></style>
