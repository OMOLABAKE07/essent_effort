<template>
	<div>
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<div class="row">
			<div class="col-md-12 mt-4">
				<div class="input-group">
					<div class="input-group-prepend">
						<span class="input-group-text" v-if="getClassesLoading == true"><i
								class="fa fa-spinner fa-pulse fa-1x"></i></span>
						<span class="input-group-text" v-else>Class</span>
					</div>
					<select class="form-control custom-select" v-model="class_school_id">
						<option value="">--Select Class--</option>
						<option v-for="cl_arm in class_arm" :key="cl_arm.id" :value="cl_arm.id">
							{{ cl_arm.name }}{{ cl_arm.class_desc_name }}</option>
					</select>
				</div>
			</div>

		</div>
		<div class="d-block text-right card-footer mt-4">
			<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
			<button type="submit" class="btn btn-primary btn-sm" @click="ChangeArm()">Save</button>
		</div>
	</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
	faTrashAlt,
	faCheck,
	faCalendarAlt,
	faAngleDown,
	faAngleUp,
	faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
	props: ['sessTermId', 'my_modal','current'],
	
	components: {
		VuePerfectScrollbar,
		VueElementLoading,
		"font-awesome-icon": FontAwesomeIcon,
	},
	data() {
		return {
			loading: false,             //  variable to show and hide loader
			query: '',                       //  variable to hold text from search field
			st_active: Number,              //  variable to hold active session-term Id
			session_term: '',                //  variable to hold sessiom-term full details
			studyModes: {},                  //  variable to hold study modes from DB
			st_mod: '',                      //  variable to hold study mode Id
			class_desc: '',                  //  variable to hold class description Id
			class_school: '',                  //  variable to hold class description Id
			class_school_id: '',                  //  variable to hold class description Id
			prog_id: '',                     //  variable to hold programme Id
			students: {},                    //  variable to hold all students from the DB
			selectedStudent: [],             //  variable to hold selected students that was gotten through searching
			programme_id: '',
			payCategories: [],
			class_descriptions: {},
			getClassesLoading: false,
			selectedCat: '',
			class_arm: {}
		}
	},
	methods: {
		//function to get active session term
		getClassArm() {
			let school_id = this.$page.props.auth.school.id
			let class_id = this.current.class_school.class_description[0].class_programme[0].classes_id
			this.getClassesLoading = true;
			let url = this.route('core.structure.registration.get_classes_arms', { class_id: class_id, school_id: school_id });
			axios.get(url)
				.then(res => {
					this.class_arm = res.data;
					this.getClassesLoading = false;
				}).catch(err => {
					this.getClassesLoading = false;
				})
		},

		ChangeArm() {
			this.$swal({
				icon: "warning",
				title: "Are you sure you want to Perform this action ?",
				type: "warning",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
				showLoaderOnConfirm: true,
			}).then((result) => {
				if (result.value) {
					let payload = {
						session_id :this.$page.props.active_session.session.id,
						term_id :this.$page.props.active_session.term_id,
						class_school_id:this.class_school_id,
						user_id: this.current.user_id,
						sessTermId: this.sessTermId
					}
					this.loading = true;
					let url = this.route('core.structure.registration.change_class_arm');
					axios.post(url,payload)
						.then(res => {
							this.$emit('students-class-arm-changed')
							toastr.success("Operation Successful");
							this.loading = false;
							this.closeMe()
						}).catch(err => {
							this.loading = false;
						})
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
					this.loading = false;
				}
			});
		},
		// function to close modal
		closeMe() {
			this.my_modal.hide("change-class-arm");
		},

	},

	mounted() {
		this.getClassArm()
		console.log(this.current);
	}
};
</script>

<style scoped>
.img {
	width: 40px;
	height: 40px;
}

.closed-alert {
	display: none !important;
}
</style>
