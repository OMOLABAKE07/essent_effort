<template>
	<div class="main-card mb-3 card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header">
			<h5 class="card-title mb-0">{{ this.centerType.name }} Programme</h5>
			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show(`add-programme-${centerType.center_type_id}`)"
					style="background-color: #118e34 !important" :disabled="loading">
					<i class="pe-7s-plus mr-2"></i>
					Add New Programme
				</button>
			</div>
		</div>
		<div class="card-body table-responsive">
			<table class="table table-striped table-hover table-responsive-sm">
				<thead>
					<tr>
						<th>S/N</th>
						<th>Programme Name</th>
						<th>Levels</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<template v-if="programmes.length > 0">
						<tr v-for="(programme, index) in programmes" :key="programme.ame_programme_id">
							<td>{{ index + 1 }}</td>
							<td>{{ programme.ame_programme_name }}</td>
							<td>
								<div class="level-badges">
									<span v-for="(level, i) in programme.ame_levels" :key="i"
										:class="['badge', `badge-${badgeColors[i % badgeColors.length]}`]">
										{{ level }}
									</span>
								</div>
							</td>
							<td>
								<div class="btn-actions-pane-right text-capitalize actions-icon-btn">
									<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
										<span slot="button-content">
											<i class="fa fa-th"></i>
										</span>
										<div>
											<button type="button" tabindex="0" class="dropdown-item"
												@click="editProgramme(programme)">
												<i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
												<span>Edit</span>
											</button>
										</div>
										<div>
											<button type="button" tabindex="0" class="dropdown-item"
												@click="deleteProgramme(programme.id)">
												<i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
												<span>Delete</span>
											</button>
										</div>
									</b-dropdown>
								</div>
							</td>
						</tr>
					</template>
					<tr v-else>
						<td colspan="4" class=" text-center">
							<div class="alert alert-info p-2">
								No Literacy Record Found
							</div>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<b-modal :id="`add-programme-${centerType.center_type_id}`" hide-footer>
			<Create :centerType="centerType" @submit-programme="handleProgrammeSubmit" :my_modal="this.$bvModal" />
		</b-modal>
		<b-modal id="edit-programme-modal" hide-footer v-model="showEditModal">
			<Edit @edit-submit="handleProgrammeSubmit" :programme="selectedProgramme" />
		</b-modal>

	</div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import Create from '../ProgrammeCard/Partials/AddNewProgramme.vue';
import Edit from '../ProgrammeCard/Partials/Edit.vue';
import toastr from "toastr";

export default {
	components: {
		Create,
		Edit,
		VueElementLoading,
		toastr,
	},
	props: ['centerType'],
	data() {
		return {
			badgeColors: ['primary', 'secondary', 'success', 'info', 'warning'],
			selectedProgramme: null,
			loading: false,
			showEditModal: false,
			programmes: {}
		};
	},
	methods: {
		handleProgrammeSubmit(newProgramme) {
			if (this.selectedProgramme) {
				const updatedProgrammes = this.programmes.map(p =>
					p.ame_programme_id === newProgramme.ame_programme_id ? newProgramme : p
				);
				this.$emit('update:programmes', updatedProgrammes);
			} else {
				this.$emit('update:programmes', [...this.programmes, newProgramme]);
			}
			this.$emit('programme-changed');
			this.resetModal();
			this.$bvModal.hide('add-literacy-programme');
			this.$bvModal.hide('edit-programme-modal');
		},
        editProgramme(programme) {
            this.selectedProgramme = { ...programme };
            this.showEditModal = true;
		},
		fetchProgrammes() {
			this.loading = true;
			axios.get(this.route('ame.programmes_by_center_type', { center_type_id: this.centerType.center_type_id }))
				.then(response => {
					this.programmes =  response.data.data;
				})
				.catch(err => {
					console.error('Error fetching programmes:', err);
					toastr.error('Failed to fetch programmes');
				})
				.finally(() => {
					this.loading = false;
				});
		},
		deleteProgramme(id) {
			if (confirm('Are you sure you want to delete this programme?')) {
				this.loading = true;
				axios.post(this.route('ame.delete_ame_programme', id))
					.then(() => {
						this.$emit('update:programmes', this.programmes.filter(p => p.id !== id));
						this.$emit('programme-changed');
						toastr.success("Programme deleted successfully", {
							title: "Success",
							variant: "success",
							solid: true,
						});
					})
					.catch((err) => {
						console.error('Error deleting programme:', err);
						toastr.error("Failed to delete programme", {
							title: "Error",
							variant: "danger",
							solid: true,
						});
					})
					.finally(() => {
						this.loading = false;
					});
			}
		},
		resetModal() {
            this.selectedProgramme = null;
            this.showEditModal = false;
        },
	},

	mounted() {
		this.fetchProgrammes();
	}
}
</script>

<style scoped>
.card-header {
	background-color: #f8f9fa;
	border-bottom: 1px solid #dee2e6;
}

.form-control-sm {
	width: 150px;
	height: 30px;
	font-size: 0.875rem;
}

.table {
	margin-bottom: 0;
}

.table th {
	font-weight: 600;
	color: #6c757d;
	background-color: #f8f9fa;
	border-bottom: 2px solid #dee2e6;
}

.table td {
	vertical-align: middle;
	border-top: 1px solid #dee2e6;
}

.table-striped tbody tr:nth-of-type(odd) {
	background-color: rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
	background-color: rgba(0, 0, 0, 0.075);
}

.level-badges {
	display: flex;
	gap: 5px;
}
</style>
