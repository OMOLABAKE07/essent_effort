<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				{{ centerType.name }}  Center Facilitators Information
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
							<option v-for="lga in lgas" :key="lga.id" :value="lga.id">
								{{ lga.lganame }}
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
							<option v-for="centre in centers" :key="centre.center_id" :value="centre.center_name">
								{{ centre.center_name }}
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
							<tbody v-if="filteredFacilitators.length > 0">
								<tr v-for="(facilitator, index) in filteredFacilitators" :key="index">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>
										<div class="widget-content p-0">
											<div class="widget-content-wrapper">
												<div class="widget-content-left mr-3">
													<img :src="facilitator?.user?.image" alt="Facilitator Image"
													width="42" height="50" class="rounded">
												</div>
												<div class="widget-content-left">
													<div class="widget-heading">
														{{ facilitator?.user?.lname }} {{ facilitator?.user?.mname }} {{ facilitator?.user?.fname }}
													</div>
														<div class="widget-subheading">
															{{ facilitator?.user?.email }}
														</div>
														<div class="widget-subheading">
															{{ facilitator?.user?.phone }}
														</div>
												</div>
											</div>
										</div>
									</td>

									<td>{{ facilitator?.user?.sex }}</td>
									<td>
										<div class="widget-content p-0">
											<div class="widget-content-wrapper">
												<div class="widget-content-left mr-3">
													<img :src="facilitator?.ame_center?.center_logo" alt="Centre Image"
														width="40" height="40" class="rounded">
												</div>

												<div class="widget-content-left">
													<span class="widget-heading">{{ facilitator?.ame_center?.center_name }}</span>
												</div>

												<div class="widget-content-right">
													<div class="badge badge-danger">{{ facilitator?.ame_center?.center_type }}</div>
												</div>
											</div>
										</div>
									</td>

									<td>
										<span :class="{
											'badge badge-success': facilitator.status.toLowerCase() === 'active',
											'badge badge-danger': facilitator.status.toLowerCase() === 'inactive'
										}">
											{{ facilitator?.status }}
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
																@change="toggleFacilitatorStatus(facilitator)" />
														</div>
													</div>
												</div>
											</b-dropdown>
										</div>
									</td>
								</tr>
							</tbody>
							<tbody v-else>
								<tr>
									<td colspan="6">
										<div class="alert alert-info text-center"> No Record Found</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<b-modal id="add-facilitator" hide-footer title="Add New Facilitator">
			<AddNewFacilitator :my_modal="$bvModal" :centerTypeId="centerType.center_type_id"
				@facilitator_created="handleFacilitatorCreated" />
		</b-modal>

		<b-modal id="edit-facilitator" hide-footer title="Edit Facilitator">
			<EditFacilitator v-if="currentFacilitator" :my_modal="$bvModal" :facilitatorData="currentFacilitator" :centerTypeId="centerType.center_type_id"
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
    centerType: {
        type: Object,
        default: () => ({})
    }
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
			loading: false,
			lgas: [],
			centers: [],
			facilitators: [],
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
		getCentersByType() {
			this.loading = true;
			axios.get(route("ame.center.get_centers_by_centerTypes", { center_type_id: this.centerType.center_type_id }))
				.then((res) => {
					this.centers = res.data.data || [];
				})
				.catch((error) => {
					console.error("Error fetching centers:", error);
					this.centers = [];
				})
				.finally(() => {
					this.loading = false;
				});

		},

		async fetchFacilitators() {
    this.loading = true;
    try {
        const response = await axios.get(route("ame.profile.get_facilitators_by_centerType", { center_type_id: this.centerType.center_type_id }));
        this.facilitators = response.data;
        this.filteredFacilitators = [...this.facilitators];
    } catch (error) {
        console.error("Error fetching facilitators:", error);
        this.facilitators = [];
        this.filteredFacilitators = [];
    } finally {
        this.loading = false;
    }
},


filterFacilitators() {
    let filtered = this.facilitators;
    if (this.filters.lga) {
    filtered = filtered.filter(facilitator =>
        facilitator?.ame_center?.lga_id == this.filters.lga
    );
}



    if (this.filters.centre) {
        filtered = filtered.filter(facilitator =>
            facilitator?.ame_center?.center_name === this.filters.centre
        );
    }

    if (this.filters.name) {
        const query = this.filters.name.toLowerCase();
        filtered = filtered.filter(facilitator =>
            `${facilitator?.user?.lname} ${facilitator?.user?.mname} ${facilitator?.user?.fname}`
                .toLowerCase()
                .includes(query)
        );
    }

    this.filteredFacilitators = filtered;
},



editFacilitator(facilitator) {
    this.currentFacilitator = facilitator;
    this.$bvModal.show("edit-facilitator");
},

toggleFacilitatorStatus(facilitator) {
    this.loading = true;
    const newStatus = facilitator.status.toLowerCase() === 'active' ? 'inactive' : 'active';

    axios.post(route('ame.profile.toggle_facilitator_status'), {
        user_id: facilitator.user.id,
        status: newStatus
    })
    .then(() => {
        facilitator.status = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
        toastr.success(`Facilitator ${newStatus === 'active' ? 'activated' : 'deactivated'} successfully`);

        eventBus.$emit('fas-status-changed');

        this.filterFacilitators();
    })
    .catch((error) => {
        console.error("Error updating facilitator status:", error);
        toastr.error("Failed to update facilitator status. Please try again.");
    })
    .finally(() => {
        this.loading = false;
    });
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
	watch: {
    centerType: {
        handler(newValue) {
            if (newValue && newValue.center_type_id) {
                this.getCentersByType();
                this.fetchFacilitators(newValue.center_type_id);
            }
        },
        immediate: true
    },
	filters: {
        handler() {
            this.filterFacilitators();
        },
        deep: true
    },

},
created() {
    eventBus.$on("facilitator-added", (data) => {
      this.fetchFacilitators();
    });
	eventBus.$on("faciliator-updated", (data) => {
      this.fetchFacilitators();
    });

  },

	mounted() {

		this.filteredFacilitators = [...this.facilitators];
		this.getLgas();
		this.getCentersByType();
		this.fetchFacilitators();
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
