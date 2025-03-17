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
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Programme</span>
						</div>
						<select class="form-control" v-model="filters.selectedProgramme" @change="loadProgramme">
							<option value="">Select Programme</option>
							<option v-for="programme in programmes" :key="programme.ame_programme_id"
								:value="programme.ame_programme_id">
								{{ programme.ame_programme_name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Add Subject</span>
						</div>
						<select class="form-control" v-model="selectedSubjectId" @change="attachSubject">
							<option value="">Select Subject to Add</option>
							<option v-for="subject in availableSubjects" :key="subject.subject_id"
								:value="subject.subject_id">
								{{ subject.subject_name }}
							</option>
						</select>
					</div>
				</div>
				<div class="col-md-4">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Search</span>
						</div>
						<input type="text" class="form-control" v-model="filters.searchQuery"
							placeholder="Search Subject here!!!" @input="filterSubjects" />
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
											'badge badge-success': subj.status?.toLowerCase() === 'active',
											'badge badge-danger': subj.status?.toLowerCase() === 'inactive'
										}">
											{{ subj.status }}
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

		<b-modal id="edit-programme-subject" hide-footer title="Edit Subject">
			<Edit v-if="currentSubject" :my_modal="$bvModal" :subjectData="currentSubject"
				@edit-subject="handleSubjectUpdate" />
		</b-modal>
	</div>
</template>
<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Edit from './Partials/Edit.vue';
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
	props: {
		centerId: {
			type: Number,
			required: true,
		},
	},

	data() {
		return {
			filters: {
				selectedProgramme: '',
				searchQuery: '',
			},
			loading: false,
			programmes: [],
			subjects: [],
			filteredSubjects: [],
			availableSubjects: [],
			currentSubject: null,
			selectedSubjectId: '',
		};
	},
	methods: {
		async fetchProgrammes() {
			this.loading = true;
			try {
				const centerResponse = await axios.get(this.route('ame.get_center', this.centerId));
				const centerType = centerResponse.data.data.center_type;
				const response = await axios.get(this.route('ame.programmes'), { params: { center_type: centerType } });
				this.programmes = response.data.data || [];
			} catch (error) {
				console.error('Error fetching programmes:', error);
				toastr.error("Failed to load programmes");
			} finally {
				this.loading = false;
			}
		},


		async fetchAvailableSubjects() {
			this.loading = true;
			try {
				const response = await axios.get(this.route('ame.subjects'), { params: { center_id: this.centerId } });
				const allSubjects = response.data.data || [];
				// Filter out subjects already attached to the selected programme
				this.availableSubjects = allSubjects.filter(subject =>
					!this.subjects.some(attached => attached.subject_id === subject.subject_id)
				);
				if (!this.availableSubjects.length) {
					toastr.warning("No available subjects found for this center");
				}
			} catch (error) {
				console.error('Error fetching available subjects:', error);
				toastr.error("Failed to load available subjects");
			} finally {
				this.loading = false;
			}
		},

		async loadProgramme() {
			if (!this.filters.selectedProgramme) {
				this.subjects = [];
				this.filteredSubjects = [];
				this.selectedSubjectId = '';
				this.availableSubjects = [];
				return;
			}
			this.loading = true;
			try {
				const response = await axios.get(this.route('ame.programme_subjects', this.filters.selectedProgramme));
				this.subjects = response.data.data || [];
				this.filterSubjects();
				await this.fetchAvailableSubjects(); // Populate available subjects after loading attached ones
			} catch (error) {
				console.error('Error loading programme subjects:', error);
				toastr.error("Failed to load programme subjects");
			} finally {
				this.loading = false;
			}
		},

		filterSubjects() {
			let filtered = [...this.subjects];
			if (this.filters.searchQuery) {
				const query = this.filters.searchQuery.toLowerCase();
				filtered = filtered.filter(subject =>
					subject.subject_name?.toLowerCase().includes(query)
				);
			}
			this.filteredSubjects = filtered;
		},

		async attachSubject() {
			if (!this.selectedSubjectId || !this.filters.selectedProgramme) {
				toastr.error("Please select a programme and subject");
				return;
			}
			this.loading = true;
			try {
				const response = await axios.post(this.route('ame.attach_subject'), {
					ame_programme_id: this.filters.selectedProgramme,
					subject_id: this.selectedSubjectId,
					status: 'Active',
				});
				this.subjects.push(response.data.data);
				this.filterSubjects();
				await this.fetchAvailableSubjects();
				this.selectedSubjectId = '';
				toastr.success("Subject attached successfully");
				this.$emit('programme-subject-changed');
			} catch (error) {
				console.error('Error attaching subject:', error);
				if (error.response?.status === 422) {
					toastr.error("This subject is already attached to the programme");
				} else {
					toastr.error(error.response?.data?.message || "Failed to attach subject");
				}
			} finally {
				this.loading = false;
			}
		},
		editSubject(subject) {
			this.currentSubject = { ...subject };
			this.$bvModal.show("edit-programme-subject");
		},

		async handleSubjectUpdate(updatedSubject) {
			this.loading = true;
			try {
				const response = await axios.put(this.route('ame.update_programme_subject', updatedSubject.id), {
					status: updatedSubject.status,
				});
				const index = this.subjects.findIndex(s => s.id === updatedSubject.id);
				if (index !== -1) {
					this.$set(this.subjects, index, response.data.data);
					this.filterSubjects();
					toastr.success("Subject updated successfully");
				}
				this.$bvModal.hide("edit-programme-subject");
			} catch (error) {
				console.error('Error updating subject:', error);
				toastr.error("Failed to update subject");
			} finally {
				this.loading = false;
			}
		},

		async removeSubject(subjectId) {
			if (confirm("Are you sure you want to remove this subject?")) {
				this.loading = true;
				try {
					await axios.delete(this.route('ame.detach_subject', subjectId));
					this.subjects = this.subjects.filter(subject => subject.id !== subjectId);
					this.filterSubjects();
					await this.fetchAvailableSubjects();
					toastr.success("Subject removed successfully");
				} catch (error) {
					console.error('Error removing subject:', error);
					toastr.error("Failed to remove subject");
				} finally {
					this.loading = false;
				}
			}
		},

		async saveAll() {
			this.loading = true;
			try {
				toastr.success("All subjects saved successfully");
			} catch (error) {
				console.error('Error saving subjects:', error);
				toastr.error("Failed to save subjects");
			} finally {
				this.loading = false;
			}
		},
		addNewSubject(newSubject) {
			if (newSubject.center_id === this.centerId && !this.subjects.some(s => s.subject_id === newSubject.subject_id)) {
				this.availableSubjects.push(newSubject);
			}
		},
	},
	mounted() {
		console.log('Component mounted, centerId:', this.centerId, 7667);
		this.fetchProgrammes();
		this.fetchAvailableSubjects();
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
