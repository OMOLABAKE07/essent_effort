<template>
	<div class="main-card mb-3 card">
		<div class="card-header">
			<h5 class="card-title mb-0">Literacy Programme</h5>

			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show('create-programme-modal')"
					style="background-color: #118e34 !important">
					<i class="pe-7s-plus mr-2"></i>
					Add New Programme
				</button>
			</div>
		</div>
		<div class="card-body">
			<table class="table table-striped table-hover">
				<thead>
					<tr>
						<th>S/N</th>
						<th>Programme Name</th>
						<th>Levels</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>1</td>
						<td>Post Literacy</td>
						<td>
							<div class="level-badges">
								<span class="badge badge-primary">Level 1</span>
								<span class="badge badge-secondary">Level 2</span>
								<span class="badge badge-success">Level 3</span>
							</div>
						</td>
						<td>
							<div class="btn-actions-pane-right text-capitalize actions-icon-btn">
								<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
									<span slot="button-content">
										<i class="fa fa-th"></i>
									</span>
									<div>
										<button type="button" tabindex="0" class="dropdown-item">
											<i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
											<span>Edit</span>
										</button>
									</div>
									<div>
										<button type="button" tabindex="0" class="dropdown-item">
											<i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
											<span>Delete</span>
										</button>
									</div>
								</b-dropdown>
							</div>
						</td>
					</tr>
					<tr>
						<td>2</td>
						<td>Basic Literacy</td>
						<td>
							<div class="level-badges">
								<span class="badge badge-primary">Level 1</span>
								<span class="badge badge-secondary">Level 2</span>
								<span class="badge badge-success">Level 3</span>
							</div>
						</td>
						<td>
							<div class="btn-actions-pane-right text-capitalize actions-icon-btn">
								<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
									<span slot="button-content">
										<i class="fa fa-th"></i>
									</span>
									<div>
										<button type="button" tabindex="0" class="dropdown-item">
											<i class="pe-7s-note icon-gradient bg-warning mr-2"></i>
											<span>Edit</span>
										</button>
									</div>
									<div>
										<button type="button" tabindex="0" class="dropdown-item">
											<i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
											<span>Delete</span>
										</button>
									</div>
								</b-dropdown>
							</div>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<b-modal id="create-programme-modal" hide-footer>
			<AddNewSession @close="$bvModal.hide('create-programme-modal')" />
		</b-modal>
	</div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import AddNewSession from '../Literacy/Partials/AddNewSession.vue';

export default {
	components: {
		AddNewSession,
		VueElementLoading
	},
	methods: {
		resetModal() {
			// Optional: Add any reset logic if needed
		}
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
