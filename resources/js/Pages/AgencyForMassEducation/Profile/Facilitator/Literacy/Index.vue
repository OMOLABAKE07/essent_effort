<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				Vocational Center Facilitators Information
			</div>
			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show('add-facilitator')"
					style="background-color: #28a745 !important; border-color: #28a745 !important;">
					<i class="pe-7s-plus mr-2"></i>
					Add New Facilitator
				</button>
			</div>
		</div>
		<div class="card-body">
			<div class="row mb-3">
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Local Government</span>
						</div>
						<select class="form-control" v-model="filters.lga" @change="filterFacilitators">
							<option value="">Select Local Government</option>
							<option v-for="lga in lgas" :key="lga.id" :value="lga.name">
								{{lga.lganame }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Centre</span>
						</div>
						<select class="form-control" v-model="filters.centre" @change="filterFacilitators">
							<option value="">Select Centre</option>
							<option v-for="centre in centres" :key="centre.id" :value="centre.name">
								{{ centre.name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Search by Name</span>
						</div>
						<input type="text" class="form-control" v-model="filters.name"
							placeholder="Search facilitator name" @input="filterFacilitators">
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
									<th width="25%">Facilitator's Info</th>
									<th width="10%">Gender</th>
									<th width="20%">Centre</th>
									<th width="10%">Status</th>
									<th width="10%">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="(facilitator, index) in filteredFacilitators" :key="facilitator.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>
										<div class="d-flex align-items-center">
											<img :src="facilitator.head.image" alt="Facilitator Image" class="mr-2"
												style="width: 40px; height: 40px; border-radius: 50%;">
											<div>
												<div>{{ facilitator.head.firstName }} {{ facilitator.head.lastName }}
												</div>
												<div>{{ facilitator.head.email }}</div>
												<div>{{ facilitator.head.phone }}</div>
											</div>
										</div>
									</td>
									<td>{{ facilitator.gender }}</td>
									<td>
										<div class="d-flex align-items-center">
											<img :src="facilitator.centre.image" alt="Centre Image" class="mr-2"
												style="width: 40px; height: 40px;">
											<span>{{ facilitator.centre.name }}</span>
										</div>
									</td>
									<td>
										<span :class="{
											'badge badge-success': facilitator.status.toLowerCase() === 'active',
											'badge badge-danger': facilitator.status.toLowerCase() === 'inactive'
										}">
											{{ facilitator.status }}
										</span>
									</td>
									<td>
										<div class="btn-actions-pane-right actions-icon-btn">
											<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right
												ref="actionDropdown">
												<span slot="button-content">
													<font-awesome-icon icon="th" />
												</span>
												<div>
													<button type="button" class="dropdown-item"
														@click="editFacilitator(facilitator)">
														<i class="dropdown-icon lnr-inbox"></i>
														<span>Edit</span>
													</button>
													<div class="dropdown-item">
														<div class="d-flex align-items-center">
															<span class="mr-2">
																{{ facilitator.status.toLowerCase() === 'active' ?
																	'Deactivate Profile' : 'Activate Profile' }}
															</span>
															<ToggleButton
																:value="facilitator.status.toLowerCase() === 'active'"
																:sync="true"
																:labels="{ checked: 'On', unchecked: 'Off' }"
																:color="{ checked: '#28a745', unchecked: '#dc3545' }"
																@change="toggleDeactivateFacilitator(facilitator)" />
														</div>
													</div>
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

		<b-modal id="add-facilitator" hide-footer title="Add New Facilitator">
			<AddNewFacilitator
			:my_modal="$bvModal"
        :center_type_id="center_type_id"
        @facilitator_created="handleFacilitatorCreated"
	/>
		</b-modal>

		<b-modal id="edit-facilitator" hide-footer title="Edit Facilitator">
			<EditFacilitator v-if="currentFacilitator" :my_modal="$bvModal" :facilitatorData="currentFacilitator"
				@edit-facilitator="handleFacilitatorUpdate" />
		</b-modal>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import AddNewFacilitator from './Partials/AddFacilitator.vue';
import EditFacilitator from './Partials/Edit.vue';
import { ToggleButton } from "vue-js-toggle-button";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTh);

export default {
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
		AddNewFacilitator,
		EditFacilitator,
		ToggleButton
	},
	props: {
    center: Object,
    center_type_id: Number
},
	data() {
		return {
			filters: {
				lga: '',
				centre: '',
				name: '',
			},
			loading: false,
			lgas: {},

			localGovernments: [
				{ id: 1, name: "Ijebu-Ode" },
				{ id: 2, name: "Obafemi-Owode" },
				{ id: 3, name: "Abeokuta-South" }
			],
			centres: [
				{ id: 1, name: "Ijebu-Ode Adult Vocational Center" },
				{ id: 2, name: "Obafemi-Owode Vocational Center" },
				{ id: 3, name: "Ilaro Community Vocational Center" }
			],
			facilitators: [
				{
					id: 1,
					head: {
						firstName: "Balogun",
						lastName: "Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021789027",
						image: "https://via.placeholder.com/40"
					},
					gender: "Male",
					centre: {
						type: "Public",
						localGovernment: "Ijebu-Ode",
						name: "Ijebu-Ode Adult Vocational Center",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				},
				{
					id: 2,
					head: {
						firstName: "Balogun",
						lastName: "Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021789027",
						image: "https://via.placeholder.com/40"
					},
					gender: "Female",
					centre: {
						type: "Private",
						localGovernment: "Obafemi-Owode",
						name: "Obafemi-Owode Vocational Center",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				},
				{
					id: 3,
					head: {
						firstName: "Balogun",
						lastName: "Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021789027",
						image: "https://via.placeholder.com/40"
					},
					gender: "Female",
					centre: {
						type: "Public",
						localGovernment: "Abeokuta-South",
						name: "Ilaro Community Vocational Center",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				},
				{
					id: 4,
					head: {
						firstName: "Balogun",
						lastName: "Oladele Ishola",
						email: "balogunoladele@gmail.com",
						phone: "08021789027",
						image: "https://via.placeholder.com/40"
					},
					gender: "Female",
					centre: {
						type: "Private",
						localGovernment: "Obafemi-Owode",
						name: "Obafemi-Owode Vocational Center",
						image: "https://via.placeholder.com/40"
					},
					status: "Active"
				}
			],
			filteredFacilitators: [],
			currentFacilitator: null
		}
	},
	methods: {
		getLgas() {
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => { });
		},
		filterFacilitators() {
			let filtered = this.facilitators;

			if (this.filters.localGovernment) {
				filtered = filtered.filter(
					facilitator => facilitator.centre.localGovernment === this.filters.localGovernment
				);
			}

			if (this.filters.centre) {
				filtered = filtered.filter(
					facilitator => facilitator.centre.name === this.filters.centre
				);
			}

			if (this.filters.name) {
				const query = this.filters.name.toLowerCase();
				filtered = filtered.filter(facilitator =>
					`${facilitator.head.firstName} ${facilitator.head.lastName}`.toLowerCase().includes(query)
				);
			}

			this.filteredFacilitators = filtered;
		},

		editFacilitator(facilitator) {
			this.currentFacilitator = facilitator;
			this.$bvModal.show("edit-facilitator");
		},

		toggleDeactivateFacilitator(facilitator) {
			facilitator.status = facilitator.status === 'Active' ? 'Inactive' : 'Active';
			toastr.success(`Facilitator ${facilitator.status.toLowerCase() === 'active' ? 'activated' : 'deactivated'} successfully`);
			this.filterFacilitators();
		},

		handleFacilitatorCreated(newFacilitator) {
			this.facilitators.push(newFacilitator);
			this.filterFacilitators();
			toastr.success("Facilitator added successfully");
		},

		handleFacilitatorUpdate(updatedFacilitator) {
			const index = this.facilitators.findIndex(
				facilitator => facilitator.id === updatedFacilitator.id
			);
			if (index !== -1) {
				this.$set(this.facilitators, index, {
					...this.facilitators[index],
					head: updatedFacilitator.head,
					gender: updatedFacilitator.gender,
					centre: updatedFacilitator.centre,
					status: updatedFacilitator.status
				});
				this.filterFacilitators();
				toastr.success("Facilitator updated successfully");
			}
		}
	},
	mounted() {
		console.log(this.center);

		this.filteredFacilitators = [...this.facilitators];
		this.getLgas();
	}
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

/* Style the toggle button in the dropdown */
.vue-js-toggle-button {
	display: inline-flex;
	align-items: center;
}

.vue-js-toggle-button label {
	font-size: 0.875rem;
	padding: 2px 10px;
	border-radius: 10px;
	color: white;
}

.vue-js-toggle-button .toggle__label--checked {
	background-color: #28a745 !important;
}

.vue-js-toggle-button .toggle__label--unchecked {
	background-color: #dc3545 !important;
}
</style>
