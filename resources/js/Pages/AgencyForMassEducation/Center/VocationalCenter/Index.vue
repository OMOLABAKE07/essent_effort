<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				Literacy Centre Information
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
						<select class="form-control" v-model="filters.localGovernment" @change="filterCentres">
							<option value="">Select Local Government</option>
							<option v-for="lg in localGovernments" :key="lg.id" :value="lg.name">
								{{ lg.name }}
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
							placeholder="Search centre name" @input="filterCentres">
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
									<th width="25%">Centre Details</th>
									<th width="20%">Local Government</th>
									<th width="25%">Head of Centre</th>
									<th width="10%">Status</th>
									<th width="15%">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="(centre, index) in filteredCentres" :key="centre.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>
										<div class="d-flex align-items-center">
											<img :src="centre.image" alt="Centre Image" class="mr-2"
												style="width: 40px; height: 40px;">
											<span>{{ centre.name }}</span>
										</div>
									</td>
									<td>{{ centre.localGovernment }}</td>
									<td>
										<div class="d-flex align-items-center">
											<img :src="centre.head.image" alt="Head Image" class="mr-2"
												style="width: 40px; height: 40px; border-radius: 50%;">
											<div>
												<div>{{ centre.head.name }}</div>
												<div>{{ centre.head.email }}</div>
												<div>{{ centre.head.phone }}</div>
											</div>
										</div>
									</td>
									<td>
										<span :class="{
											'badge badge-success': centre.status?.toLowerCase() === 'active',
											'badge badge-danger': centre.status?.toLowerCase() === 'inactive'
										}">
											{{ centre.status }}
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
													<button type="button" class="dropdown-item"
														@click="manageCentre(centre)">
														<i class="dropdown-icon lnr-cog"></i>
														<span>Manage</span>
													</button>
												</div>
											</b-dropdown>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<b-modal id="add-new-centre" hide-footer title="Add New Centre">
			<AddCentre :my_modal="$bvModal" @new_centre_created="handleCentreCreated" />
		</b-modal>

		<b-modal id="edit-vocational-centre" hide-footer title="Edit Centre">
			<EditCentre v-if="currentCentre" :my_modal="$bvModal" :centreData="currentCentre"
				@edit-centre="handleCentreUpdate" />
		</b-modal>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import AddCentre from './Partials/AddNewCenter.vue';
import EditCentre from './Partials/EditCenter.vue';
import { library } from "@fortawesome/fontawesome-svg-core";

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
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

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
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
		AddCentre,
		EditCentre
	},

	data() {
		return {
			filters: {
				localGovernment: '',
				centreName: ''
			},
			loading: false,
			localGovernments: [
				{ id: 1, name: "Ijebu-Ode" },
				{ id: 2, name: "Obafemi-Owode" },
				{ id: 3, name: "Abeokuta-South" }
			],
			centres: [
				{
					id: 1,
					name: "Ijebu-Ode Adult Vocational Centre",
					type: "Public",
					image: "https://via.placeholder.com/40",
					managedBy: "Government",
					localGovernment: "Ijebu-Ode",
					head: {
						name: "Balogun Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021798027",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				},
				{
					id: 2,
					name: "Obafemi-Owode Vocational Centre",
					type: "Private",
					image: "https://via.placeholder.com/40",
					managedBy: "NGO",
					localGovernment: "Obafemi-Owode",
					head: {
						name: "Balogun Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021798027",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				},
				{
					id: 3,
					name: "Ilaro Community Vocational Centre",
					type: "Public",
					image: "https://via.placeholder.com/40",
					managedBy: "Government",
					localGovernment: "Abeokuta-South",
					head: {
						name: "Balogun Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021798027",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				},
				{
					id: 4,
					name: "Obafemi-Owode Vocational Centre",
					type: "Private",
					image: "https://via.placeholder.com/40",
					managedBy: "Private Organisation",
					localGovernment: "Obafemi-Owode",
					head: {
						name: "Balogun Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021798027",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				}
			],
			filteredCentres: [],
			currentCentre: null
		}
	},
	methods: {
		filterCentres() {
			let filtered = this.centres;

			// Filter by local government
			if (this.filters.localGovernment) {
				filtered = filtered.filter(
					centre => centre.localGovernment === this.filters.localGovernment
				);
			}

			// Filter by centre name
			if (this.filters.centreName) {
				const query = this.filters.centreName.toLowerCase();
				filtered = filtered.filter(centre =>
					centre.name.toLowerCase().includes(query)
				);
			}

			this.filteredCentres = filtered;
		},

		editCentre(centre) {
			this.currentCentre = centre;
			this.$bvModal.show("edit-vocational-centre");
		},

		manageCentre(centre) {
			// Placeholder for manage functionality
			toastr.info(`Manage centre: ${centre.name}`);
		},

		handleCentreCreated(newCentre) {
			this.centres.push(newCentre);
			this.filterCentres();
			toastr.success("Centre added successfully");
		},

		handleCentreUpdate(updatedCentre) {
			const index = this.centres.findIndex(
				centre => centre.id === updatedCentre.id
			);
			if (index !== -1) {
				this.$set(this.centres, index, {
					...this.centres[index],
					name: updatedCentre.name,
					type: updatedCentre.type,
					image: updatedCentre.image,
					managedBy: updatedCentre.managedBy,
					localGovernment: updatedCentre.localGovernment,
					head: updatedCentre.head,
					status: updatedCentre.status
				});
				this.filterCentres();
				toastr.success("Centre updated successfully");
			}
		}
	},
	mounted() {
		// Initialize filtered centres
		this.filteredCentres = [...this.centres];
	},
};
</script>

<style scoped>
.badge-success {
	background-color: #28a745 !important;
}

.badge-danger {
	background-color: #dc3545 !important;
}

.btn-success {
	background-color: #28a745 !important;
	border-color: #28a745 !important;
}

.table {
	width: 100%;
	margin-bottom: 1rem;
	color: #212529;
}

.table th,
.table td {
	padding: 0.75rem;
	vertical-align: middle;
	border-top: 1px solid #dee2e6;
}

.table thead th {
	vertical-align: bottom;
	border-bottom: 2px solid #dee2e6;
}

.table tbody+tbody {
	border-top: 2px solid #dee2e6;
}

.table-striped tbody tr:nth-of-type(odd) {
	background-color: rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
	background-color: rgba(0, 0, 0, 0.075);
}

.input-group-text {
	background-color: #e9ecef;
	border: 1px solid #ced4da;
}

.form-control {
	border: 1px solid #ced4da;
}
</style>
