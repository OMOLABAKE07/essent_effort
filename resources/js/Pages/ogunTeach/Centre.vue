<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div>
			<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			<div class="row">
				<div class="col-md-12">
					<div class="card mx-3 my-3"
						v-if="$page.props.auth.user.teach_qualification && $page.props.auth.user.teach_qualification.profile_complete == 'true'">
						<div class="card-header">
							OgunTEACh Centre
							<div class="ml-auto pr-3">
								<button
								class="btn btn-secondary"
								v-if="$page.props.auth.user.centre && $page.props.auth.user.centre.sit_no != null"
								@click="redirect()"
								>
								<i class="fas fa-print"></i> Print Slip
								</button>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-12">
									<div class="alert alert-info">
										Select a preferred center for your screening exercise
									</div>
								</div>
								<div class="col-12" v-if="message != ''">
									<div class="alert alert-danger" v-if="message">
										<i class="mdi mdi-alert-outline mr-2"></i>
										{{ message }}
									</div>
								</div>
								<!-- <div class="col-md-6 mt-3">
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text">Lgas</span>
										</div>
										<select name="lgas" v-model="form.lga_id" @change="allCentres()" id=""
											class="form-control custom-select">
											<option value="">--select--</option>
											<option v-for="(lg, i) in lgas" :key="i" :value="lg.id">
												{{ lg.lganame }}
											</option>
										</select>
									</div>
								</div> -->
								<div class="col-md-12 mt-3">
									<div class="table-success p-3 rounded-lg">
										<template v-if="centre.length > 0">
											<div class="row">
												<template v-for="(c, i) in centre" >
													<div class="col-lg-4" :key="i">
														<div class="custom-control custom-radio py-2">
															<input class="custom-control-input" type="radio"
																name="exampleRadios" :id="'exampleRadios1' + i" :value="c.id"
																@click="checkQuota(c.id)" v-model="form.centre_id"
																:disabled="c.quota_used >= c.quota ">
															<label class="custom-control-label" :for="'exampleRadios1' + i">
																{{ c.centre_name }} <span v-if="c.quota_used >= c.quota" class="text-danger font-weight-bold">
																	(FILLED)
																</span>
															</label>
														</div>
													</div>

												</template>
											</div>
										</template>
										<h6 v-else>
											No centres created yet
										</h6>
									</div>
								</div>
							</div>
						</div>
						<div class="d-block text-right card-footer">
							<button @click="update()" class="btn btn-primary btn-sm"
								:disabled="message || centre.length == 0 || $page.props.auth.user.centre && $page.props.auth.user.centre.sit_no != null">Confirm
								Selection</button>
						</div>
					</div>
					<div class="card" v-else>
						<div class="card-body">
							<div class="alert alert-info">
								<h3>You are yet to complete your application form</h3>
								<button class="btn btn-success" @click="redirect()">Complete Form</button>
							</div>
						</div>
					</div>
				</div>

			</div>
			<!-- <div v-else>
				<div class="card">
					<h1>hey</h1>
				</div>
			</div> -->
		</div>
	</div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import Sparkline from "vue-sparklines";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Teach from "./partials/Index.vue";
// import Edit from "./Edit.vue";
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
		PageTitle,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
	},
	data: () => ({
		heading: "OgunTEACh",
		subheading: "",
		icon: "pe-7s-graph icon-gradient bg-ripe-malin",
		centre: {},
		loading: false,
		form: {},
		getLgaLoading: false,
		lgas: {},
		message: '',
		d: {}
	}),

	methods: {
		redirect() {
			this.$inertia.visit("/dashboard", {
				method: "get",
				replace: false,
				preserveState: false,
				preserveScroll: false,
				only: [],
			});
		},
		getLgas() {

			this.loading = true;
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => {
					this.loading = false;

				});
		},
		allCentres(filters = null, url = false) {
			this.getLgaLoading = true
			this.loading = true;
			let uri = url ? url : route("ogun_teach.centre.get_centre");
			axios
				.get(uri, { filters: filters })
				.then((res) => {
					this.centre = res.data.centre;
				})
				.finally(() => {
					this.getLgaLoading = false
					this.loading = false;
				});
		},
		checkQuota(id) {
			// return console.log(id);
			let url = this.route("ogun_teach.centre.check_quota", { centre_id: id });

			axios.post(url)
				.then(res => {
					this.message = res.data.message
				}).catch(err => {
					this.message = err.response.data.message
				}).finally(() => { this.loading = false })
		},
		refreshProps() {
            this.$inertia.get(this.$page.url)
                .then(page => {
                    this.$page.props = page.props;
                    // Update your data accordingly if needed
                })
                .catch(error => {
                    console.error('Error refreshing props:', error);
                })
                .finally(() => {
                    this.loading = false;
                });
        },
		update(data) {
			this.$swal({
				icon: "warning",
				title: "Add to centre",
				text: "Are you sure you want to Perform this operation ?",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
				showLoaderOnConfirm: true,
			}).then((result) => {

				if (result.value) {
					this.loading = true;
					let url = this.route("ogun_teach.centre.update_centre_quota");
					axios.post(url, this.form)
						.then(res => {
							this.refreshProps();
							toastr.success(res.data.message);

						}).catch((err) => {
							toastr.error(err.response.data.message);
						}).finally(() => { this.loading = false })
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
					this.loading = false;
				}
			});
		},
		redirect() {
		this.$inertia.visit("/ogun_teach/printslip", {
			method: "get",
			replace: false,
			preserveState: false,
			preserveScroll: false,
			only: [],
		});
		},
	},
	mounted() {

		this.getLgas();
		this.d = this.$page.props.auth.user.centre && this.$page.props.auth.user.centre.centres
		// this.form.lga_id = this.d.lga_id
		this.form.centre_id = this.d?.id
		// if (this.form.lga_id) {
		// 	this.allCentres()
		// 	this.checkQuota(this.form.centre_id)
		// }
		this.allCentres()
		// console.log(this.form,222);

	},
	layout: (h, page) => h(Main, [page]),
};
</script>

<style scope>
.analytics-circle {
	width: 78px;
	border-radius: 50%;
	background: gray;
	height: 76px;
}

/* .btn-primary {
	  background: blue;
	} */

.fixed_height {
	height: 360px;
}

.card-big {
	background: rgba(0, 0, 255, 0.801);
}

.custom-control-label::before,
.custom-control-label::after  {
    width: 1.5rem !important;
    height: 1.5rem !important;
	left: -2.5rem;
}

.custom-control-label {
    vertical-align: middle;
	margin-left: 15px;
	padding-top: 3.5px;
}

@media screen and (max-width: 700px) {
	.fixed_height {
		height: auto;
	}

	.analytics-circle {
		margin: 0 auto;
	}
}
</style>
