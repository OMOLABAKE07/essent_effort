<template>
	<div>
		<div class="card mb-3">
			<div class="card-body">
				<div class="row mb-3 px-4 my-4">
					<div class="col-md-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">LGA</span>
							</div>
							<select class="form-control custom-select" v-model="filters.lga" @change="
								getPaginatedSchools(filters);
							">
								<option value="">
									-- choose one --
								</option>
								<option v-for="(lg, index) in localGovt" :key="index" :value="lg.id">
									{{ lg.lganame }}
								</option>
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">School Type</span>
							</div>
							<select class="form-control custom-select" v-model="filters.school_type_id" @change="
								getPaginatedSchools(filters);
							">
								<option value="">
									-- choose type --
								</option>
								<option v-for="(
													typ, index
												) in school_type" :key="index" :value="typ.id">
									{{ typ.type }}
								</option>
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">School Cat.</span>
							</div>
							<select class="form-control custom-select" v-model="filters.school_category" @change="
								getPaginatedSchools(filters);
							">
								<option value="">
									-- choose type --
								</option>
								<option value="public">
									Public
								</option>
								<option value="aprivate">
									Approved Private
								</option>
								<option value="uprivate">
									Unapproved Private
								</option>
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Search School</span>
							</div>
							<input type="text" v-model="filters.search" class="form-control" id="" @keyup="
								getPaginatedSchools(filters)
								" placeholder="Search by school name" />
						</div>
					</div>
					<!-- <div class="col-md-2 my-3">
						<b-dropdown no-flip text="Export Data" class="mb-2 mr-2" variant="primary">
							<button type="button" tabindex="0" class="dropdown-item" @click="excelExport(filters)">
								As Excel
							</button>
						</b-dropdown>
					</div> -->
				</div>
				<div class="table-responsive">
					<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
					<table class="align-middle my-3 table table-borderless table-striped table-hover m-2">
						<thead>
							<tr>
								<th width="5%">#</th>
								<th width="25%">School Details</th>
								<th width="15%">School Admin Info</th>
								<th width="15%">
									School Owner Info
								</th>
								<th width="15%">
									School Head Info
								</th>
								<th width="5%">Status</th>
								<th width="5%">Action</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(dt, index) in schools.data" :key="index">
								<td class="text-muted">
									{{ index + 1 }}
								</td>
								<td>
									<div class="widget-content p-0">
										<div class="widget-content-wrapper">
											<div class="widget-content-left mr-3">
												<img width="42" height="50" :src="dt.school_logo +
													'?timestamp=' +
													Date.now()
													" alt="" class="rounded" />
											</div>
											<div class="widget-content-left">
												<div class="widget-heading">
													{{
														dt.school_name
													}}
													{{ dt.lganame }}
												</div>
												<div class="widget-subheading">
													{{ dt.type }}
													({{
														dt.school_category
													}})
													<br />

													<div class="badge badge-danger" v-if="
														dt.school_code
													">
														{{
															dt.school_code
														}}
													</div>
													<br />
													<div v-if="
														dt.school_category ==
														'private' &&
														dt.school_type_id ==
														1
													" class="mt-2 badge" :class="{
														'badge-warning':
															dt.approval_status ==
															'ineligible',
														'badge-success':
															dt.approval_status ==
															'eligible',
													}">
														{{
															dt.approval_status ==
																"eligible"
																? "Eligible for placement"
																: "Not eligible for placement"
														}}
													</div>
												</div>


											</div>
											<div class="widget-content-right">
												<div class="widget-content-left" v-if="
													dt.longitude &&
													dt.latitude
												">
													<inertia-link :href="'/location/' +
														dt.schid
														">
														<span class="fa fa-map-marker fa-2x"
															title="View Location Google Map"></span>
													</inertia-link>
												</div>

											</div>
										</div>
									</div>
								</td>

								<td>
									<div class="widget-content p-0" v-if="dt.userid">
										<div class="widget-content-wrapper">
											<div class="widget-content-left mr-3">
												<img width="42" height="50" :src="dt.image + '?timestamp=' + Date.now()"
													alt="" class="rounded" />
											</div>
											<div class="widget-content-left">
												<div class="widget-heading">
													{{ dt.lname + " " + dt.fname + " " + dt.mname }}
												</div>
												<div class="widget-subheading">
													{{ dt.email }}
												</div>
												<div class="widget-subheading">
													{{ dt.phone }}
													<div class="badge badge-danger">
														{{ dt.userid }}
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="alert alert-danger" v-else>
										<p>School Admin not set</p>
									</div>
								</td>
								<td>
									<div class="widget-content p-0" v-if="
										dt.sch_owner_info_fname &&
										dt.sch_owner_info_lname
									">
										<div class="widget-content-wrapper">
											<div class="widget-content-left mr-3">
												<img width="42" height="50" :src="dt?.sch_owner_info_image +
													'?timestamp=' +
													Date.now()
													" alt="" class="rounded" />
											</div>
											<div class="widget-content-left">
												<div class="widget-heading">
													{{
														dt?.sch_owner_info_lname +
														" " +
														dt?.sch_owner_info_fname +
														" " +
														dt?.sch_owner_info_mname
													}}
												</div>
												<div class="widget-subheading">
													{{
														dt?.sch_owner_info_email
													}}
												</div>
												<div class="widget-subheading">
													{{
														dt?.sch_owner_info_phone
													}}
													<div class="badge badge-danger">
														{{
															dt?.sch_owner_info_userid ||
															"Nill"
														}}
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="alert alert-danger" v-else>
										<p>Set School Owner Info</p>
									</div>
								</td>
								<td>
									<div class="widget-content p-0" v-if="
										dt.school_head_info_fname &&
										dt.school_head_info_lname
									">
										<div class="widget-content-wrapper">
											<div class="widget-content-left mr-3">
												<img width="42" height="50" :src="dt?.school_head_info_image +
													'?timestamp=' +
													Date.now()
													" alt="" class="rounded" />
											</div>
											<div class="widget-content-left">
												<div class="widget-heading">
													{{
														dt?.school_head_info_lname +
														" " +
														dt?.school_head_info_fname +
														" " +
														dt?.school_head_info_mname
													}}
												</div>
												<div class="widget-subheading">
													{{
														dt?.school_head_info_email
													}}
												</div>
												<div class="widget-subheading">
													{{
														dt?.school_head_info_phone
													}}
													<br />
													<div class="badge badge-danger">
														{{
															dt?.school_head_info_userid ||
															"Nill"
														}}
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="alert alert-danger" v-else>
										<p>School Head not set</p>
									</div>
								</td>

								<td class="">
									<div class="ml-1 badge badge-pill badge-success badge-success" :class="{
										'badge-success':
											dt.status ==
											'active',
										'badge-danger':
											dt.status ==
											'inactive',
									}">
										{{ dt.status }}
									</div>
								</td>

							</tr>
						</tbody>
					</table>
				</div>
			</div>

			<div class="card-footer table-responsive">
				<pagination :links="schools.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
			</div>
		</div>



	</div>
</template>

<script>
import VueElementLoading from 'vue-element-loading';
import Pagination from "@/Layout/Components/Pagination";

// import showStudentSearch from './showStudentSearch';

export default {
	props: {

	},
	components: {
		VueElementLoading,
		Pagination,
		// showStudentSearch,
		// showSchoolSearch
	},
	data() {
		return {
			loading: false,
			user_types: {},
			search_type: '',
			user_type: '',
			users: [],
			filter: {
				school: ''
			},
			schools: {},
			filters: {},
			lgas: {},
			school_adm_cat: {},
			school_type: {},
			localGovt: {},
			current_batch: {},

		}

	},


	methods: {
		getPaginatedSchools(filters = null, url = false) {
			this.loading = true;
			let uri = url ? url : this.route("core.structure.school.paginated");
			axios
				.post(uri, { filters: this.filters })
				.then((res) => {
					if (res.data.status) {
						this.schools = res.data.data;
					}
				})
				.catch((err) => { })
				.finally(() => {
					this.loading = false;
				});
		},
		getNextPage(k) {
			this.getPaginatedSchools(this.filters, k);
		},
		getSchoolType() {
			var url = this.route("core.structure.school.type");
			axios
				.get(url)
				.then((res) => {
					this.school_type = res.data.data;
				})
				.catch((err) => { });
		},
		getSchoolAdmissionCategory() {
			var url = this.route(
				"core.structure.school.get_school_admission_category"
			);
			axios
				.get(url)
				.then((res) => {
					this.school_adm_cat = res.data.data;
				})
				.catch((err) => { });
		},
		fetchMoestLgas() {
			let url = this.route("api.get_moest_lga");
			axios.get(url).then((res) => {
				this.localGovt = res.data;
			});
		},
	},
	mounted() {
		this.getPaginatedSchools();
		this.getSchoolType();
		this.getSchoolAdmissionCategory();
		this.fetchMoestLgas();
	},
}
</script>

<style scoped>
@media only screen and (max-width:850px) {
	.mobile_view {
		width: 100%;
	}
}
</style>
