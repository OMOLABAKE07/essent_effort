<template>
	<div>
		<page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
		<div>
			<Teach/>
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
import ImageUpload from "@/Layout/Components/ImageUpload";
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
		// ImageUpload,
		// Qualification,
		// Edit,
		Teach
	},
	data: () => ({
		heading: "OgunTEACh",
		subheading: "",
		icon: "pe-7s-graph icon-gradient bg-ripe-malin",
		current: {},
		form: this.$page.props.auth.user,
		schoolcode: "",
		user: { state_of_origin: "" },
		states: [],
		data: {},
		sessionActive: {},
		getLgaLoading: false,
		lgas: [],
		classes: [],
		originalData: {
			userRecords: { class_programme_id: "", class_name: "" },
			relatedClassess: [],
		},
		errorMessage: {},
		state_lgas: {},
		classes: {},
		p_state_lgas: {},
		allStates: {},
		filters: {
			state_id: "",
		},
		qualifications: [],
		//   current: {},
		state_lgas: {},
		lgas: {},
		subjects: {},
		teachqualifications: {},
	}),

	methods: {
		uploadFile(e) {
			const file = e.target.files[0];
			this.url = URL.createObjectURL(file);
			let reader = new FileReader();
			reader.onloadend = (e) => {
				let photo = e.target;
				this.form.file = photo.result;
				console.log(this.form.file);
			};
			reader.readAsDataURL(file);
		},
		closeMe() {
			this.$bvModal.hide("edit-data-update");
		},
		getDataImg(data) {
			this.form.image = data;
		},
		updateRecord() {
			const selectedClass = this.classes.find(
				(c) => c.class_programme_id === this.form.class_programme_id
			);

			if (selectedClass) {
				this.form.class_name = selectedClass.name;
			} else {
				this.form.class_name = "";
			}
		},
		updateData() {
			this.loading = true;
			this.$swal({
				icon: "info",
				title: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(this.route("ogun_teach.update_data"), this.form)
						.then((res) => {
							toastr.success("Action successful");
							this.closeMe();
						})
						.catch((err) => {
							this.$swal("Error", err.response.data.message, "error");
						})
						.finally(() => {
							this.getTeachQualification();
							this.$emit("fetch");
							this.closeMe();
							this.loading = false;
						});
				} else {
					this.loading = false;
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},
		deleteQualification(id) {
			this.loading = true;
			this.$swal({
				icon: "info",
				title: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(
							this.route("ogun_teach.delete-qualification", {
								id: id,
							})
						)
						.then((res) => {
							toastr.success(res.data.message);
							this.getQualifications();
						})
						.catch((err) => {
							toastr.error(err.response.data.message);
							this.getQualifications();
						})
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.loading = false;
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},
		getQualifications() {
			this.loading = true;
			axios
				.get(this.route("ogun_teach.get-qualification"))
				.then((res) => {
					this.qualifications = res.data.qualifications;
				})
				.catch((err) => {
					toastr.error("Unable to fetch states, try again later");
				})
				.finally(() => (this.loading = false));
		},
		getTeachQualification() {
			this.loading = true;
			axios
				.get(this.route("ogun_teach.get-teach-qualification"))
				.then((res) => {
					this.teachqualifications = res.data.teach_qualifications;
					if (this.teachqualifications != null) {
						this.filters.state_id = this.$page.props.auth.user.lga.state.id;
						this.fetch_state_lga();
						this.form.years_of_experience =
							this.teachqualifications.years_of_experience;
						this.form.category_choice =
							this.teachqualifications.category_choice;
						this.getAllSubjects();
						this.form.post_lga_id = this.teachqualifications.lga_id;
						this.form.major_subject_id =
							this.teachqualifications.major_subject_id;
						this.form.minor_subject_id =
							this.teachqualifications.minor_subject_id;
					}
				})
				.catch((err) => {
					console.log(err);
					// toastr.error("AN Error Occured");
				})
				.finally(() => (this.loading = false));
		},
		getAllStates() {
			this.loading = true;
			axios
				.get(this.route("api.states"))
				.then((res) => {
					this.allStates = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch states, try again later");
				})
				.finally(() => (this.loading = false));
		},
		getAllSubjects() {
			this.loading = true;
			axios
				.post(this.route("ogun_teach.fetch"), {
					division: this.form.category_choice,
				})
				.then((res) => {
					this.subjects = res.data.subjects;
				})
				.catch((err) => {
					toastr.error("Unable to fetch states, try again later");
				})
				.finally(() => (this.loading = false));
		},
		fetch_state_lga() {
			this.lgaLoading = true;
			axios
				.get(this.route("api.lgas", { id: this.filters.state_id }))
				.then((res) => {
					this.state_lgas = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch lga, try again later");
				})
				.finally(() => (this.lgaLoading = false));
		},
		fetch_states_lga() {
			this.lgaLoading = true;
			axios
				.get(this.route("api.lgas", { id: this.filters.parent_state_id }))
				.then((res) => {
					this.p_state_lgas = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch lga, try again later");
				})
				.finally(() => (this.lgaLoading = false));
		},
		getLgas() {
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => { });
		},
		CompleteProfile() {
			this.loading = true;
			this.$swal({
				icon: "info",
				title: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					axios
						.post(this.route("ogun_teach.complete_profile"))
						.then((res) => {
							toastr.success("Action successful");
							this.closeMe();
						})
						.catch((err) => {
							this.$swal(
								"Error",
								"Something went wrong, please try again later ",
								"error"
							);
						})
						.finally(() => {
							// location.reload();
							this.getTeachQualification();
							this.closeMe();
							this.loading = false;
						});
				} else {
					this.loading = false;
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},
		redirect() {
			this.$inertia.visit("/ogun_teach/printform", {
				method: "get",
				replace: false,
				preserveState: false,
				preserveScroll: false,
				only: [],
			});
		},
	},
	mounted() {
		this.getAllStates();
		this.getLgas();
		this.getQualifications();
		this.getTeachQualification();
		// this.getAllSubjects()
		// this.fetch_states_lga2()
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

@media screen and (max-width: 700px) {
	.fixed_height {
		height: auto;
	}

	.analytics-circle {
		margin: 0 auto;
	}
}
</style>
