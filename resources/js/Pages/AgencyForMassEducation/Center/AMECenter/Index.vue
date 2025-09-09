<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				{{ centerTypeName }} Centre Information
			</div>
			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show('add-new-centre')"
					style="background-color: #28a745 !important; border-color: #28a745 !important;">
					<i class="pe-7s-plus mr-2"></i>
					Add New Centre
				</button>
			</div>
		</div>
		<div class="card-body">
			<div class="row mb-3">
				<div class="col-md-6">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Local Government</span>
						</div>
						<select class="form-control custom-select" v-model="filters.lga_id" required
							@change="getCenters">
							<option value="">-- choose --</option>
							<option v-for="lga in lgas" :key="lga.id" :value="lga.id">
								{{ lga.lganame }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Centre Name</span>
						</div>
						<input type="text" class="form-control" v-model="filters.centreName"
							placeholder="Search centre name" @input="getCenters" />
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-3">
					<div class="table-responsive-sm">
						<table class="align-middle table table-bordered table-striped table-hover m-2">
							<thead>
								<tr>
									<th width="5%">S/N</th>
									<th width="20%">Centre Details</th>
									<th width="20%">Local Government</th>
									<th width="40%">Head of Centre</th>
									<th width="10%">Status</th>
									<th width="5%">Action</th>
								</tr>
							</thead>
							<tbody v-if="allCenters && allCenters?.data?.length > 0">
								<tr v-for="(centre, index) in allCenters.data" :key="centre.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>
										<div class="widget-content p-0">
											<div class="widget-content-wrapper align-items-center">
												<div class="widget-content-left mr-3">
													<img :src="centre?.center_logo" alt="Centre Image" width="60"
														height="40" class="rounded" />
												</div>

												<div class="widget-content-left">
													<div class="widget-heading">{{ centre?.center_name }}</div>
													<span v-if="centre?.center_type" class="badge badge-danger">{{
														centre?.center_type }}</span>
												</div>
											</div>
										</div>
									</td>
									<td>{{ centre?.lga?.lganame }}</td>
									<td>
										<div class="widget-content p-0">
											<div class="widget-content-wrapper align-items-center">
												<div class="widget-content-left mr-3">
													<img :src="centre?.user?.image" alt="Head Image" width="60"
														height="40" class="rounded-circle">
												</div>

												<div class="widget-content-left">
													<div class="widget-heading">
														{{ centre?.user?.lname }} {{ centre?.user?.mname }} {{
															centre?.user?.fname }}
													</div>
													<div class="widget-subheading">{{ centre?.user?.email }}</div>
													<div class="widget-subheading">{{ centre?.user?.phone }}</div>
												</div>
											</div>
										</div>
									</td>

									<td>
										<span :class="{
											'badge badge-success': centre?.status?.toLowerCase() === 'active',
											'badge badge-danger': centre?.status?.toLowerCase() === 'inactive'
										}">
											{{ centre?.status }}
										</span>
									</td>
									<td>
										<div class="btn-actions-pane-right actions-icon-btn">
											<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
												<span slot="button-content">
													<font-awesome-icon icon="th" />
												</span>
												<div>
													<button type="button" class="dropdown-item"
														@click="editCentre(centre)">
														<i class="dropdown-icon lnr-inbox"></i>
														<span>Edit</span>
													</button>
												</div>
											</b-dropdown>
										</div>
									</td>
								</tr>
							</tbody>
							<tbody v-else>
								<tr>
									<td colspan="6" class="text-center alert alert-warning">No Record found.</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="card-footer">
			<pagination :links="allCenters.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
		</div>

		<b-modal id="add-new-centre" hide-footer :title="`Add New ${centerTypeName} Centre`" size="xl">
			<AddCentre :my_modal="$bvModal" :center-type-id="centerTypeId" />
		</b-modal>

		<b-modal id="edit-centre" hide-footer :title="`Edit ${centerTypeName} Centre`" size="md">
			<EditCentre v-if="currentCentre" :my_modal="$bvModal" :centre-data="currentCentre"
				:center-type-id="centerTypeId" />
		</b-modal>
	</div>
</template>

<script>
import toastr from 'toastr';
import Pagination from "@/Layout/Components/Pagination";

import VuePerfectScrollbar from 'vue-perfect-scrollbar';
import VueElementLoading from 'vue-element-loading';
import AddCentre from './Partials/AddNewCenter.vue';
import EditCentre from './Partials/EditCenter.vue';
import { library } from '@fortawesome/fontawesome-svg-core';
import {
	faCalendarAlt,
	faAngleDown,
	faStar,
	faAngleUp,
	faTh,
	faBusinessTime,
	faArrowLeft,
	faArrowRight,
	faCog,
	faDotCircle,
} from '@fortawesome/free-solid-svg-icons';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

library.add(
	faAngleDown,
	faCalendarAlt,
	faStar,
	faAngleUp,
	faTh,
	faBusinessTime,
	faCog,
	faArrowLeft,
	faArrowRight,
	faDotCircle
);

export default {
	name: 'CenterIndex',
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		'font-awesome-icon': FontAwesomeIcon,
		AddCentre,
		EditCentre,
		Pagination,

	},
	props: {
		center: {
			type: Object,
			required: true,
		},
		centerTypeId: {
			type: [String, Number],
			required: true,
		},
	},
	data() {
		return {
			filters: {
				lga_id: '',
				centreName: '',
				center_type_id: this.centerTypeId,
			},
			loading: false,
			lgas: [],
			allCenters: [],
			currentCentre: null,
			currentLink: "",

		};
	},
	computed: {
		centerTypeName() {
			return this.center.name || 'Unknown'; // Use the center name from props (e.g., "Literacy" or "Vocational")
		},
	},
	methods: {
		// method to get the next page of items
		getNextPage(k) {
			this.currentLink = k;
			this.getCenters(this.filters, k);
		},
		getLgas() {
			axios
				.get('/api/moest/lgas')
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => {
					console.error('Error fetching LGAs:', err);
				});
		},
		getCenters(filters = null, url = false) {
			this.loading = true;
			const payload = {
				...this.filters,
				center_type_id: this.centerTypeId,
			};
			let uri = url
				? url
				: this.route('ame.center.get_all_centers');
			axios
				.post(uri, payload)
				.then((res) => {
					this.allCenters = res.data.data || [];
				})
				.catch((error) => {
					console.error('Error fetching centers:', error);
					this.allCenters = [];
				})
				.finally(() => {
					this.loading = false;
				});
		},
		editCentre(centre) {
			this.currentCentre = centre;
			this.$bvModal.show('edit-centre');
		},
	},
	watch: {
		centerTypeId(newVal) {
			this.filters.center_type_id = newVal;
			this.getCenters();
		},
	},
	created() {
		eventBus.$on("centre_updated", (data) => {
			this.getCenters();
		});

		eventBus.$on("new_centre_created", (data) => {
			this.getCenters();
		});

	},
	mounted() {
		this.getCenters();
		this.getLgas();

	},
};
</script>

<style scoped>
/* Styles remain unchanged */
.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}

.input-group-text {
	background-color: #e9ecef;
	border: 1px solid #ced4da;
}

.form-control {
	border: 1px solid #ced4da;
}

h6 {
	font-weight: bold;
	margin-bottom: 10px;
}

.text-muted {
	font-size: 0.875rem;
}

.file-input-hidden {
	position: absolute;
	width: 1px;
	height: 1px;
	padding: 0;
	margin: -1px;
	overflow: hidden;
	clip: rect(0, 0, 0, 0);
	border: 0;
}

.file-name-display {
	background-color: #fff;
	color: #495057;
	border: 1px solid #ced4da;
	border-left: none;
	display: flex;
	align-items: center;
	padding: 0.375rem 0.75rem;
	font-size: 1rem;
	line-height: 1.5;
	flex: 1 1 auto;
	cursor: pointer;
	transition: background-color 0.3s;
}

.file-name-display:hover {
	background-color: #f8f9fa;
}
</style>
