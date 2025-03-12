<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				Subject Bank
			</div>
			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show('add-subject-bank')"
					style="background-color: #28a745 !important; border-color: #28a745 !important;">
					<i class="pe-7s-plus mr-2"></i>
					Add Subject to Bank
				</button>
			</div>
		</div>
		<div class="card-body">
			<div class="row">
				<div class="col-md-12 mb-3">
					<div class="table-responsive-sm">
						<table class="align-middle table table-bordered table-striped table-hover m-2">
							<thead>
								<tr>
									<th width="10%">S/N</th>
									<th width="20%">Subject</th>
									<th width="10%">Status</th>
									<th width="10%">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="(subj, index) in subjects" :key="subj.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>{{ subj.subject_name }}</td>
									<td>
										<div :class="{
											'badge badge-success': subj.subject_status?.toLowerCase() === 'active',
											'badge badge-danger': subj.subject_status?.toLowerCase() === 'inactive'
										}">
											{{ subj.subject_status }}
										</div>
									</td>
									<td>
										<div class="btn-actions-pane-right actions-icon-btn">
											<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
												<span slot="button-content"><font-awesome-icon icon="th" /></span>
												<div>
													<button type="button" tabindex="0" class="dropdown-item"
														@click="editCurrent(subj); $bvModal.show('edit-subject')">
														<i class="dropdown-icon lnr-inbox"></i>
														<span>Edit subject</span>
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

		<b-modal id="add-subject-bank" hide-footer title="Add Subject to BANK">
			<Addsubject :my_modal="$bvModal" @subject_bank_created="handlesubjectCreated" />
		</b-modal>

		<b-modal id="edit-subject" hide-footer title="Edit Subject">
			<Edit v-if="current" :my_modal="$bvModal" :sessionData="current" @edit-subject="handlesubjectUpdate" />
		</b-modal>
		<b-modal id="delete-subject" hide-footer title="Delete Subject">
			<Delete :my_modal="$bvModal" />
		</b-modal>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Edit from './Partials/Edit.vue';
import Addsubject from './Partials/AddSubject.vue';
import { library } from "@fortawesome/fontawesome-svg-core";
import draggable from "vuedraggable";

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
		Edit,
		Addsubject,
		draggable
	},

	data() {
		return {
			filters: {
				selectedProgramme: ''
			},
			loading: false,
			subjects: [
				{
					id: 1,
					subject_name: "Mathematics",
					subject_status: "Active",
					subject_order: 1,
					terms: [
						{ term_name: "First Term", status: "Active" },
						{ term_name: "Second Term", status: "Active" },
						{ term_name: "Third Term", status: "Active" }
					]
				},
				{
					id: 2,
					subject_name: "English",
					subject_status: "Active",
					subject_order: 2,
					terms: [
						{ term_name: "First Term", status: "Active" },
						{ term_name: "Second Term", status: "Active" },
						{ term_name: "Third Term", status: "Active" }
					]
				},
				{
					id: 3,
					subject_name: "Science",
					subject_status: "Inactive",
					subject_order: 3,
					terms: [
						{ term_name: "First Term", status: "Inactive" },
						{ term_name: "Second Term", status: "Inactive" },
						{ term_name: "Third Term", status: "Inactive" }
					]
				}
			],
			subjectData: {
				subject_name: "",
				subject_status: "",
				subject_order: "",
			},
			current: null
		}
	},
	methods: {

		editCurrent(d) {
			this.current = d;
		},

		handlesubjectUpdate(updatedsubject) {
			const index = this.subjects.findIndex(
				(term) => term.id === updatedsubject.id
			);
			if (index !== -1) {
				this.$set(this.subjects, index, {
					...this.subjects[index],
					subject_name: updatedsubject.subject_name,
					subject_status: updatedsubject.subject_status,
				});
				this.subjects.sort((a, b) => a.subject_order - b.subject_order);
			}
		},

		handlesubjectCreated(newsubject) {
			this.subjects.push(newsubject);
			this.fetchUpdatedData();
		},

		loadProgramme() {
			this.loading = true;
			if (this.filters.selectedProgramme) {
				this.subjects = this.subjects.filter(
					term => term.id === this.filters.selectedProgramme
				);
			}
			setTimeout(() => {
				this.loading = false;
			}, 500);
		},

		fetchUpdatedData() {
			this.loadProgramme();
		}
	},
	mounted() {
		// No need for API calls with hardcoded data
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
</style>
