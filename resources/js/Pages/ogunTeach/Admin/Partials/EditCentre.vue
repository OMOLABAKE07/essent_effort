<template>
	<div class="">
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<form @submit.prevent="EditCentre" enctype="multipart/form-data">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Cente Name</span>
								</div>
								<input type="text" class="form-control" v-model="form.centre_name" required />
							</div>
						</div>
						<!-- <div class="col-md-12 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Lgas</span>
								</div>
								<select name="lgas" v-model="form.lga_id" id="" class="form-control custom-select">
									<option value="">--select--</option>
									<option v-for="(lg, i) in lgas" :key="i" :value="lg.id">
										{{ lg.lganame }}
									</option>
								</select>
							</div>
						</div> -->
						<div class="col-md-12 mt-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">Quota</span>
								</div>
								<input type="number" class="form-control" v-model="form.quota" required />
							</div>
						</div>
					</div>
				</div>

			</div>
			<div class="d-block text-right card-footer">
				<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
				<button type="submit" class="btn btn-primary btn-sm">Update</button>
			</div>
		</form>
	</div>
</template>

<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		VueMask,
		ImageUpload,
		VueElementLoading,
	},
	props: ['my_modal','current'],
	data() {
		return {
			form: this.current,
			sts: false,
			loading: false,
			filters: {},
			lgas: {}
		}
	},
	methods: {
		getLgas() {
			axios
				.get("/api/moest/lgas")
				.then((res) => {
					this.lgas = res.data;
				})
				.catch((err) => { })
				.finally(() => { });
		},
		EditCentre() {
			this.loading = true;
			let url = this.route("ogun_teach.admin.centre.update_centre",{
				centre_id:this.form.id
			});
			axios.post(url, this.form)
				.then(res => {
					this.closeMe();
					toastr.success(res.data.message);
					this.$emit("refresh");

				}).catch(err => {
					toastr.error("Unable to create centre");
				}).finally(() => { this.loading = false })
		},
		closeMe() {
			this.my_modal.hide("edit-centre");
		},

	},
	mounted() {
		this.getLgas()
	},
}
</script>
