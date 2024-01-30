<template>
	<div>
		<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
		<form @submit.prevent="save" enctype="multipart/form-data">
			<div class="card">
				<div class="card-body shadow-none">
					<div class="row">
						<div class="col-md-12 mt-3">
							<div class="input-group">
							<div class="input-group-append">
								<div class="input-group-text">Category Choice</div>
							</div>
							<select
								name=""
								v-model="form.sch_type"
								class="form-control custom-select"
							>
								<option value="">--select status--</option>
								<option value="SUBEB">SUBEB</option>
								<option value="TESCOM">TESCOM</option>
								<option value="TECHNICAL">TECHNICAL</option>
							</select>
							</div>
                      	</div>
						<div class="col-md-12 mt-3">
								<div class="input-group">
									<div class="input-group-prepend">
										<!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
										<span class="input-group-text">LGA of Posting</span>
									</div>
									<select name="" class="form-control custom-select" v-model="form.lga_id" required>
										<option value="">--Select lga--</option>
										<option v-for="(lga, i) in state_lgas" :key="i" :value="lga.id">
											{{ lga.lganame }}
										</option>
									</select>
								</div>
							</div>
					</div>
				</div>
				<div class="d-block text-right card-footer">
					<button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm">Submit</button>
				</div>
			</div>
		</form>
	</div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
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
		VueElementLoading,
		'font-awesome-icon': FontAwesomeIcon,
		ImageUpload,
	},
	props: ['current', 'my_modal', 'details'],
	data() {
		return {
			loading: false,
			form: {},
			schoolcode: '',
			user: { state_of_origin: '' },
			states: [],
			data: {},
			sessionActive: {},
			getLgaLoading: false,
			lgas: [],
			classes: [],
			originalData: { userRecords: { class_programme_id: '', class_name: '' }, relatedClassess: [] },
			errorMessage: {},
			state_lgas: {},
			classes: {},
			p_state_lgas: {},
			allStates: {}, filters: {
				state_id: "",

			},
			state_lgas:{}

		}
	},
	methods: {

		closeMe() {
			this.$bvModal.hide("add-qualification");
		},
		save() {
			this.loading = true;
			axios
				.post(this.route("ogun_teach.add-qualification"),this.form)
				.then((res) => {
					toastr.success("Action successful");
					this.closeMe()
				})
				.catch((err) => {

					this.$swal("Error", "Something went wrong, please try again later ", "error");

				})
				.finally(() => {
					this.$emit('fetch');
					this.closeMe()
					this.loading = false;
				});

		},
		fetch_states_lga() {
			this.lgaLoading = true;
			axios
				.get(this.route("api.ogun-lga"))
				.then((res) => {
					this.state_lgas = res.data;
				})
				.catch((err) => {
					toastr.error("Unable to fetch lga, try again later");
				})
				.finally(() => (this.lgaLoading = false));
		},


	},

	mounted() {
		this.fetch_states_lga();
	}

}
</script>
