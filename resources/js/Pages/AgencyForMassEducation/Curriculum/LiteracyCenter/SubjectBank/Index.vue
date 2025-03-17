<template>
	<div class="card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="card-header mt-2">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal">Subject Bank</div>
			<div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3">
				<button class="btn btn-success" @click="$bvModal.show('add-subject-bank')"
					style="background-color: #28a745 !important; border-color: #28a745 !important;">
					<i class="pe-7s-plus mr-2"></i> Add Subject to Bank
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
								<tr v-for="(subj, index) in subjects" :key="subj.ame_subject_id">
									<td class="text-muted">{{ index + 1 }}</td>
									<td>{{ subj.subject_name }}</td>
									<td>
										<div
											:class="{ 'badge badge-success': subj.status === 'Active', 'badge badge-danger': subj.status === 'Inactive' }">
											{{ subj.status }}
										</div>
									</td>
									<td>
										<div class="btn-actions-pane-right actions-icon-btn">
											<b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
												<span slot="button-content"><font-awesome-icon icon="th" /></span>
												<div>
													<button type="button" tabindex="0" class="dropdown-item"
														@click="editCurrent(subj); $bvModal.show('edit-subject')">
														<i class="dropdown-icon lnr-inbox"></i><span>Edit subject</span>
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
		<b-modal id="add-subject-bank" hide-footer title="Add Subject to Bank">
			<add-subject :my_modal="$bvModal" :center-id="centerId" @subject-bank-created="handleSubjectCreated" />
		</b-modal>
		<b-modal id="edit-subject" hide-footer title="Edit Subject">
			<edit v-if="current" :my_modal="$bvModal" :subject-data="current" :center-id="centerId"
				@edit-subject="handleSubjectUpdate" />
		</b-modal>
	</div>
</template>


<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Edit from '../SubjectBank/Partials/Edit.vue';
import AddSubject from '../SubjectBank/Partials/AddSubject.vue';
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
		Edit,
		AddSubject,
	},
	props: {
		centerId: {
			type: Number,
			required: true,
		},
	},
	data() {
		return {
			loading: false,
			subjects: [],
			current: null,
		};
	},
	methods: {
		async fetchSubjects() {
			this.loading = true;
			try {
				const response = await axios.get(this.route('ame.subjects'), { params: { center_id: this.centerId } });
				this.subjects = response.data.data;
			} catch (error) {
				console.error('Error fetching subjects:', error);
				toastr.error("Failed to load subjects");
			} finally {
				this.loading = false;
			}
		},
		editCurrent(subject) {
			this.current = { ...subject };
		},
		async handleSubjectUpdate(updatedSubject) {
			this.loading = true;
			try {
				const response = await axios.put(this.route('ame.update_subject', updatedSubject.subject_id), {
					subject_name: updatedSubject.subject_name,
					center_id: this.centerId,
					status: updatedSubject.status,
				});
				const index = this.subjects.findIndex(s => s.subject_id === updatedSubject.subject_id);
				if (index !== -1) {
					this.$set(this.subjects, index, response.data.data);
					toastr.success("Subject updated successfully");
					this.$emit('subject-changed');
				}
				this.$bvModal.hide('edit-subject');
			} catch (error) {
				console.error('Error updating subject:', error);
				toastr.error("Failed to update subject");
			} finally {
				this.loading = false;
			}
		},
		handleSubjectCreated(newSubject) {
			const formattedSubject = {
				subject_id: newSubject.subject_id || newSubject.id,
				subject_name: newSubject.subject_name,
				status: newSubject.status,
				center_id: newSubject.center_id,
			};
			this.subjects.push(formattedSubject);
			toastr.success("Subject added to bank successfully");
			this.$emit('subject-changed', formattedSubject);
		},


	},
	mounted() {
		this.fetchSubjects();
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
