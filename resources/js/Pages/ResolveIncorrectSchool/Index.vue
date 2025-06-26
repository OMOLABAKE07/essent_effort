<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="main-card card">
			<div class="card-header py-3"></div>
			<div class="card-body">
				<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
				<div class="col-md-4 mb-2">
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text">Session Term</span>
						</div>
						<select class="form-control custom-select" v-model="session_term_id" @change="
							check();
							getPaginatedStudents();
						">
							<option value="">--select--</option>
							<option v-for="item in session_term" :key="item.id" :value="item.id">
								{{ item.session_name }} {{ item.term_name }}
							</option>
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="d-block text-right mb-2">
							<button type="submit" class="btn btn-primary btn-sm" @click="submitFilters">Submit</button>
						</div>
						<div class="table-responsive-sm">
							<table class="align-middle table-sm table table-bordered table-hover">
								<thead>
									<tr>
										<th width="5%">S/N</th>
										<th width="30%">Student Info</th>
										<th width="50%">School</th>
										<th width="15%">Classes</th>
									</tr>
								</thead>
								<tbody>
									<tr v-for="(student, index) in student_data.data" :key="index">
										<td>{{ index + 1 }}</td>
										<!-- Student Info -->
										<td>
											<div class="widget-content p-0">
												<div class="widget-content-wrapper">
													<div class="widget-content-left mr-1">
														<img width="40" height="40" alt="Student Image"
															class="rounded mr-2" :src="student.image" />
													</div>
													<div class="widget-content-left">
														<p class="mb-0 mr-2 font-weight-bold">{{ student.full_name }}
														</p>
														<p class="mb-0">{{ student?.sex }}</p>
														<p class="mb-0">{{ student?.email }}</p>
													</div>
													<div class="widget-content-right">
														<span class="badge badge-danger">{{ student?.userId }}</span>
													</div>
												</div>
											</div>
										</td>
										<!-- School Info -->
										<td>
											<div class="row">
												<div class="input-group col-md-5 mb-2 mt-2">
													<div class="input-group-prepend">
														<span class="input-group-text">LGA</span>
													</div>
													<select class="form-control custom-select"
														v-model="rowFilters[index].lga">
														<option value="">--Select--</option>
														<option v-for="lga in lgas" :value="lga.id" :key="lga.id">
															{{ lga.lganame }}
														</option>
													</select>
												</div>
												<div class="input-group col-md-5 mb-2 mt-2">
													<div class="input-group-prepend">
														<span class="input-group-text">School Type</span>
													</div>
													<select class="form-control custom-select"
														v-model="rowFilters[index].school_type">
														<option value="">--Choose--</option>
														<option v-for="sch_t in school_type" :value="sch_t.id"
															:key="sch_t.id">
															{{ sch_t.type }}
														</option>
													</select>
												</div>
												<div class="input-group col-md-5 mb-3">
													<div class="input-group-prepend">
														<span class="input-group-text">School Category</span>
													</div>
													<select class="form-control custom-select"
														v-model="rowFilters[index].school_category">
														<option value="">--Choose--</option>
														<option value="public">Public</option>
														<option value="aprivate">Approved Private</option>
														<option value="uprivate">Unapproved Private</option>
													</select>
												</div>
												<div class="col-md-7 mb-2">
													<div class="d-flex">
														<button class="btn btn-secondary btn-sm p-0 m-0 col-md-2"
															:disabled="!canFetchSchools(index)"
															@click="getSchool(index)">
															fetch
														</button>
														<div>
															<v-select label="school_name" :reduce="school => school.id"
																v-model="rowFilters[index].school_id"
																:options="rowSchools[index] || []"
																@input="schoolId => getClasses(schoolId, index)"></v-select>
														</div>
													</div>
												</div>

											</div>
										</td>
										<!-- Classes -->
										<td>
											<div class="input-group">
												<div class="input-group-prepend">
													<span class="input-group-text">Class</span>
												</div>
												<select class="form-control custom-select"
													v-model="rowFilters[index].class_school_id">
													<option value="">--Select Class--</option>
													<option v-for="cl_sch in rowClasses[index] || []" :key="cl_sch.id"
														:value="cl_sch.id">
														{{ cl_sch.name }}{{ cl_sch.armname }} ({{ cl_sch.prog_name }})
													</option>
												</select>
											</div>
										</td>
									</tr>
								</tbody>
								<tbody v-if="student_data.length === 0">
									<tr>
										<td colspan="5" class="text-center py-4">
											<div class="alert alert-info mb-0">
												<i class="fa fa-info-circle mr-2"></i>
												No records found
											</div>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="d-block text-right mb-2">
							<button type="submit" class="btn btn-primary btn-sm" @click="submitFilters">Submit</button>
						</div>
					</div>
				</div>
			</div>
			<div class="card-footer">
				<pagination :links="student_data.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
			</div>
		</div>
	</div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout';
import PageTitle from '@/Layout/Components/PageTitle.vue';
import VueElementLoading from 'vue-element-loading';
import { library } from '@fortawesome/fontawesome-svg-core';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faPlus } from '@fortawesome/free-solid-svg-icons';
import Pagination from '@/Layout/Components/Pagination.vue';
import vSelect from 'vue-select';
import toastr from "toastr";


library.add(faPlus);

export default {
	components: {
		'font-awesome-icon': FontAwesomeIcon,
		PageTitle,
		VueElementLoading,
		Pagination,
		'v-select': vSelect,
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		loading: false,
		getClassesLoading: false,
		heading: 'Resolve Incorrect School',
		subheading: '',
		icon: 'pe-7s-settings icon-gradient bg-ripe-malin',
		currentLink: '',
		student_data: {},
		rowFilters: [],
		rowSchools: [],
		rowClasses: [],
		lgas: [],
		school_type: [],
		check_term: {},
		session_term: {},
		session_term_id:""
		
	}),

	methods: {
		getNextPage(url) {
			this.getPaginatedStudents(null, url);
		},
		check() {
			var term = this.session_term.filter(
				(term) => term.id === this.session_term_id
			);

			this.check_term = term;

			if (
				term.length &&
				term[0].term_id == 3 &&
				(this.$page.props.auth.school.school_category == "aprivate" ||
					this.$page.props.auth.school.school_category == "uprivate")
			) {
				this.showStatus = true;
			}
		},

		getSessionTerm() {
			let url = this.route("api.get_session_term");
			axios.get(url).then((res) => {
				this.session_term = res.data.data;
				res.data.data.forEach((element) => {
					if (element.status == "active")
						this.session_term_id = element.id;
				});
				this.check();
			});
		},

		getPaginatedStudents(filters = null, url = false) {
			this.loading = true;
			let uri = url ? url : this.route('resolve_incorrect_school.fetch_student');
			axios
				.post(uri, { filters, session_term_id:this.session_term_id })
				.then((res) => {
					this.student_data = res.data;
					this.rowFilters = res.data.data.map(() => ({
						lga: '',
						school_type: '',
						school_category: '',
						school_id: null,
						class_school_id: '',
					}));
					this.rowSchools = res.data.data.map(() => []);
					this.rowClasses = res.data.data.map(() => []);
				})
				.catch((err) => { })
				.finally(() => {
					this.loading = false;
				});
		},

		canFetchSchools(index) {
			const filters = this.rowFilters[index];
			return (
				filters.lga !== '' &&
				filters.school_type !== '' &&
				filters.school_category !== ''
			);
		},

		getSchool(index) {
			if (!this.canFetchSchools(index)) {
				return;
			}
			this.loading = true;
			let uri = this.route('core.structure.school.get');
			axios
				.post(uri, { filters: this.rowFilters[index] })
				.then((res) => {
					this.$set(this.rowSchools, index, res.data.data);
				})
				.catch((err) => { })
				.finally(() => {
					this.loading = false;
				});
		},

		getClasses(schoolId, index) {
			if (!schoolId) return;
			this.getClassesLoading = true;
			let url = this.route('resolve_incorrect_school.get_school_classes', { school_id: schoolId });
			axios
				.get(url)
				.then((res) => {
					this.$set(this.rowClasses, index, res.data);
					this.getClassesLoading = false;
				})
				.catch((err) => {
					this.getClassesLoading = false;
				});
		},

		getLGA() {
			axios
				.get('/api/state/lgas')
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { });
		},

		getSchoolType() {
			let url = this.route('core.structure.school.type');
			axios
				.get(url)
				.then((res) => {
					this.school_type = res.data.data;
				})
				.catch((err) => { });
		},

		submitFilters() {
			this.loading = true
			const payload = this.student_data.data
				.map((student, index) => ({
					student_id: student.id,
					session_term_id: this.session_term_id,
					filters: {
						...this.rowFilters[index],
						school_id: this.rowFilters[index].school_id?.id || this.rowFilters[index].school_id,
					},
				}))
				.filter(item => item.filters.class_school_id !== '' && item.filters.class_school_id !== null);

			if (payload.length === 0) {
				toastr.error('Please select at least one valid school and class to proceed.');
				return;
			}

			axios
				.post(this.route('resolve_incorrect_school.submit'), { data: payload })
				.then((res) => {
					this.getPaginatedStudents();
					this.loading = false

				})
				.catch((err) => {
					this.loading = false
					console.error(err);
				});
		}
	},

	watch: {
		"session_term_id": {
			handler: function (val) {
				this.getPaginatedStudents();
			},
		},
	},

	mounted() {
		this.getSessionTerm()
		// this.getPaginatedStudents();
		this.getLGA();
		this.getSchoolType();
	},
};
</script>

<style scoped>
.text-mobile {
	font-size: 14px;
	font-weight: 600;
}

@media (max-width: 768px) {
	.text-mobile {
		font-size: 12px;
		max-width: 300px;
	}
}

@media (max-width: 576px) {
	.text-mobile {
		font-size: 12px;
		max-width: 300px;
	}
}
</style>
