<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				Programme Subjects
			</div>
		</div>
		<div class="card-body">
			<div class="row mb-3">
				<div class="col-md-6">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Programme</span>
						</div>
						<select class="form-control" v-model="filters.selectedProgramme" @change="loadProgramme">
							<option value="">Select Programme</option>
							<option v-for="programme in programmes" :key="programme.id" :value="programme.id">
								{{ programme.name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Search</span>
						</div>
						<input type="text" class="form-control" v-model="filters.searchQuery"
							placeholder="Search Subject here!!!" @input="filterSubjects">
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 mb-3">
					<div class="table-responsive-sm">
						<table class="align-middle table table-bordered table-striped table-hover m-2">
							<thead>
								<tr>
									<th width="10%">S/N</th>
									<th width="30%">Subject</th>
									<th width="20%">Status</th>
									<th width="20%">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="(subj, index) in filteredSubjects" :key="subj.id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>{{ subj.subject_name }}</td>
									<td>
										<span :class="{
											'badge badge-success': subj.subject_status?.toLowerCase() === 'active',
											'badge badge-danger': subj.subject_status?.toLowerCase() === 'inactive'
										}">
											{{ subj.subject_status }}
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
														@click="editSubject(subj)">
														<i class="dropdown-icon lnr-inbox"></i>
														<span>Edit</span>
													</button>
													<button type="button" class="dropdown-item text-danger"
														@click="removeSubject(subj.id)">
														<i class="dropdown-icon lnr-trash"></i>
														<span>Remove</span>
													</button>
												</div>
											</b-dropdown>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
						<div class="mt-2">
							<button class="btn btn-success" @click="saveAll">Save All</button>
						</div>
					</div>
				</div>
			</div>
		</div>

		<b-modal id="edit-programe-subject" hide-footer title="Edit Subject">
			<Edit v-if="currentSubject" :my_modal="$bvModal" :subjectData="currentSubject"
				@edit-subject="handleSubjectUpdate" />
		</b-modal>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Edit from './Partials/Edit.vue'; // Adjust the path as needed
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
		draggable,
		Edit
	},

	data() {
		return {
			filters: {
				selectedProgramme: '',
				searchQuery: ''
			},
			loading: false,
			programmes: [
				{ id: 1, name: "Basic Literacy" },
				{ id: 2, name: "Advanced Literacy" },
				{ id: 3, name: "Vocational Training" }
			],
			subjects: [
				{
					id: 1,
					programme_id: 1,
					subject_name: "Reading & Writing",
					subject_status: "Active"
				},
				{
					id: 2,
					programme_id: 1,
					subject_name: "Reading & Writing",
					subject_status: "Active"
				},
				{
					id: 3,
					programme_id: 1,
					subject_name: "Reading & Writing",
					subject_status: "Active"
				},
				{
					id: 4,
					programme_id: 2,
					subject_name: "Critical Thinking",
					subject_status: "Inactive"
				}
			],
			filteredSubjects: [],
			currentSubject: null
		}
	},
	methods: {
		loadProgramme() {
			this.loading = true;
			this.filterSubjects();
			setTimeout(() => {
				this.loading = false;
			}, 500);
		},

		filterSubjects() {
			let filtered = this.subjects;

			// Filter by selected programme
			if (this.filters.selectedProgramme) {
				filtered = filtered.filter(
					subject => subject.programme_id === parseInt(this.filters.selectedProgramme)
				);
			}

			// Filter by search query
			if (this.filters.searchQuery) {
				const query = this.filters.searchQuery.toLowerCase();
				filtered = filtered.filter(subject =>
					subject.subject_name.toLowerCase().includes(query)
				);
			}

			this.filteredSubjects = filtered;
		},

		editSubject(subject) {
			this.currentSubject = subject;
			this.$bvModal.show("edit-programe-subject");
		},

		handleSubjectUpdate(updatedSubject) {
			const index = this.subjects.findIndex(
				subject => subject.id === updatedSubject.id
			);
			if (index !== -1) {
				this.$set(this.subjects, index, {
					...this.subjects[index],
					subject_name: updatedSubject.subject_name,
					subject_status: updatedSubject.subject_status,
					programme_id: updatedSubject.programme_id
				});
				this.filterSubjects();
				toastr.success("Subject updated successfully");
			}
		},

		removeSubject(subjectId) {
			this.subjects = this.subjects.filter(subject => subject.id !== subjectId);
			this.filterSubjects();
			toastr.success("Subject removed successfully");
		},

		saveAll() {
			this.loading = true;
			setTimeout(() => {
				toastr.success("All subjects saved successfully");
				this.loading = false;
			}, 1000);
		}
	},
	mounted() {
		// Initialize filtered subjects
		this.filteredSubjects = this.subjects.filter(subject => subject.programme_id === 1);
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
	background-color: #f8f9fa;
	border: 1px solid #ced4da;
}

.form-control {
	border: 1px solid #ced4da;
}
</style>
