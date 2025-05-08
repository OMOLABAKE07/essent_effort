<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div class="main-card card">
			<div class="card-header py-3">

			</div>

			<div class="card-body">
				<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
				<div class="row">
					<div class="col-md-12">
						<div class="table-responsive-sm">
							<table class="align-middle table-sm table table-bordered table-hover">
								<thead>
									<tr>
										<th width="5%">S/N</th>
										<th width="40%">Student Info</th>
										<th width="40%">School</th>
										<th width="15%">Classes</th>
									</tr>
								</thead>
								<tbody>
									<tr v-for="(student, index) in students.data" :key="index">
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
														<p class="mb-0 mr-2 font-weight-bold">
															{{ student.name }}
														</p>
														<p class="mb-0">
															{{ student.gender }}
														</p>
														<p class="mb-0">
															{{ student.email }}
														</p>
													</div>
													<div class="widget-content-right">
														<span class="badge  badge-danger">
															{{ student.lin }}
														</span>
													</div>
												</div>
											</div>
										</td>
										<!-- School Info -->
										<td>
											<div class="row">
												<div class="input-group col-md-6 mb-2 mt-2">
													<div class="input-group-prepend">
														<!-- <span class="input-group-text" v-if="loading"><i
																class="fa fa-spinner fa-pulse fa-1x"></i></span> -->
														<span class="input-group-text">LGA</span>
													</div>
													<select class="form-control custom-select">
														<option value="">--Select--</option>
														<option value="lga1">LGA 1</option>
														<option value="lga2">LGA 2</option>
														<option value="lga3">LGA 3</option>
													</select>
												</div>
												<div class="input-group col-md-6 mb-2 mt-2">
													<div class="input-group-prepend">
														<!-- <span class="input-group-text" v-if="loading"><i
																class="fa fa-spinner fa-pulse fa-1x"></i></span> -->
														<span class="input-group-text">School Code</span>
													</div>
													<select class="form-control custom-select">
														<option value="">--Select--</option>
														<option value="SCH001">SCH001</option>
														<option value="SCH002">SCH002</option>
														<option value="SCH003">SCH003</option>
													</select>
												</div>
												<div class="input-group col-md-6 mb-3">
													<div class="input-group-prepend">
														<!-- <span class="input-group-text" v-if="loading"><i
																class="fa fa-spinner fa-pulse fa-1x"></i></span> -->
														<span class="input-group-text">School Type</span>
													</div>
													<select class="form-control custom-select">
														<option value="">--Select--</option>
														<option value="public">Public</option>
														<option value="private">Private</option>
													</select>
												</div>
												<div class="input-group col-md-6 mb-3">
													<div class="input-group-prepend">
														<!-- <span class="input-group-text" v-if="loading"><i
																class="fa fa-spinner fa-pulse fa-1x"></i></span> -->
														<span class="input-group-text">School</span>
													</div>
													<select class="form-control custom-select">
														<option value="">--Select--</option>
														<option value="school1">School 1</option>
														<option value="school2">School 2</option>
														<option value="school3">School 3</option>
													</select>
												</div>
											</div>
										</td>
										<!-- Classes -->
										<td>
											<div class="input-group">
												<div class="input-group-prepend">
													<!-- <span class="input-group-text" v-if="loading"><i
																class="fa fa-spinner fa-pulse fa-1x"></i></span> -->
													<span class="input-group-text">Class</span>
												</div>
												<select class="form-control custom-select">
													<option value="">--Select--</option>
													<option value="jss1">JSS1</option>
													<option value="jss2">JSS2</option>
													<option value="jss3">JSS3</option>
													<option value="sss1">SSS1</option>
													<option value="sss2">SSS2</option>
													<option value="sss3">SSS3</option>
												</select>
											</div>
										</td>
									</tr>
								</tbody>
								<tbody v-if="students.length === 0">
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
					</div>
				</div>
			</div>
			<div class="card-footer">
				<pagination
					:links="students.links" v-on:fetchDataFrom="getNextPage($event)">
				</pagination>
			</div>
		</div>
	</div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle.vue'
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { faPlus } from "@fortawesome/free-solid-svg-icons";
import Pagination from "@/Layout/Components/Pagination.vue";


library.add(faPlus);

export default {
	components: {
		"font-awesome-icon": FontAwesomeIcon,
		PageTitle,
		VueElementLoading,
		Pagination,
	},
	layout: (h, page) => h(Main, [page]),
	data: () => ({
		loading: false,
		heading: "Resolve Incorrect School",
		subheading: '',
		icon: 'pe-7s-settings icon-gradient bg-ripe-malin',
		currentLink: "",
		students: {
			data: [
				{
					name: "John Doe",
					gender: "Male",
					email: "john@smail.com",
					lin: "LIN123456",
					image: "https://via.placeholder.com/40",
				},
				{
					name: "Jane Smith",
					gender: "Female",
					email: "janesmith@hotmail.com",
					lin: "LIN789012",
					image: "https://via.placeholder.com/40",
				},
				{
					name: "Alex Brown",
					email: "alexbrown@ymail.com",
					gender: "Male",
					lin: "LIN345678",
					image: "https://via.placeholder.com/40",
				},
			],
			links: [
				{ url: null, label: "Previous", active: false },
				{ url: "/students?page=1", label: "1", active: true },
				{ url: "/students?page=2", label: "2", active: false },
				{ url: "/students?page=3", label: "3", active: false },
				{ url: "/students?page=2", label: "Next", active: false }
			]
		}
	}),

	methods: {
		getNextPage(k) {
			this.getStudents(this.currentLink);
			this.currentLink = k;
		},
	}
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
