<template>
	<div class="main-card card">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<form @submit.prevent="changeAddmission" enctype="multipart/form-data">
			<div class="card-body shadow-none">
				<div class="row">
					<div class="col-md-12 mb-2">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Old Admission</span>
							</div>
							<input type="text"  id="" v-model="old_session.admission_name" class="form-control" readonly>
							<!-- <select class="form-control custom-select" disabled v-model="form.old_addmission_id">
								<option v-for="adm in get_addmission" :key="adm.id" :value="adm.id">
									{{ adm.admission_name }}
								</option>
							</select> -->
						</div>
					</div>
					<div class="col-md-12 mb-2">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">New Addmission</span>
							</div>
							<select class="form-control custom-select" v-model="form.new_addmission_id">
								<option value="">-- Select --</option>
								<option v-for="adm in current_session_addmission" :key="adm.id" :value="adm.id">
									{{ adm.admission_name }}
								</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="d-block text-right card-footer">
				<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
					Cancel
				</button>
				<button type="submit" class="btn btn-primary btn-sm">
					Change Addmission
				</button>
			</div>
		</form>
	</div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
	components: {
		VueElementLoading,
	},
	props: {
		my_modal: Object,
		payload: Object,
	},
	data() {
		return {
			loading: false,
			form: {
				student: this.payload.current_student
			},
			loading1: false,
			secSchools: [],
			school_classes: [],
			errorMssg: "",
			quota: 0,
			secQuota: {},
			secQuotaStatus: true,
			secSchoolInfo: { student_placement_secondary: [] },
			randomNum: 0,
			randText: "",
			current_session_addmission: {},
			get_addmission:{},
            old_session:{}
		};
	},
	computed: {},
	methods: {
		closeMe() {
			this.my_modal.hide("change-addmission");
		},

		changeAddmission() {
			this.$swal({
				icon: "info",
				title: "Are You Sure You want to Change Addmission",
				text: "Are you sure you want to perform this operation?",
				showCancelButton: true,
				confirmButtonText: "Yes Continue!",
				cancelButtonText: "No, Exit!",
				cancelButtonColor: "#d92550",
				showCloseButton: true,
			}).then((result) => {
				if (result.value) {
					this.loading = true;
					axios
						.post(
							this.route(
								"admission.transfer_placement.admin_report.change_addmission"
							),
							this.form,
						)
						.then((res) => {
							toastr.success(res.data.message);
							this.$emit("admission-changed");
							this.closeMe();
						})
						.catch((err) => { })
						.finally(() => {
							this.loading = false;
						});
				} else {
					this.$swal("Cancelled", "Operation Cancelled", "info");
				}
			});
		},
		getAllCurrentSessionAddmission() {
			let url = this.route("admission.transfer_placement.admin_report.get_addmission_current_session");
			axios.post(url,{session_id:this.payload.current_session}).then((res) => {
				this.current_session_addmission = res.data.data;
				// this.get_addmission= this.current_session_addmission.filter((adm) => adm.id == this.payload.old_addmission_id)
                // console.log(this.get_addmission);
			});
		},
        getoldAddmission() {
            this.loading = true;
			let url = this.route("admission.transfer_placement.admin_report.get_old_addmission");
			axios.post(url,{session_id:this.payload.current_session,old_addmission_id:this.payload.old_addmission_id}).then((res) => {
				this.old_session = res.data.data;
                // console.log(this.old_session);
				// this.get_addmission= this.current_session_addmission.filter((adm) => adm.id == this.payload.old_addmission_id)
                // console.log(this.get_addmission);
			}).catch((err) => { }).finally(() => {
							this.loading = false;
						});;
		},
        
	},

	mounted() {
		console.log(this.payload);
		this.getoldAddmission()
		this.getAllCurrentSessionAddmission();
	},
};
</script>

<style></style>
