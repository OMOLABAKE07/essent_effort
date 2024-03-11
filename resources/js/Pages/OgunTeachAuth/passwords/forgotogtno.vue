<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <!-- <div class="app-logo-inverse mx-auto mb-3" /> -->
          <div class="align-center">
            <center>
              <a href="/">
              <img :src="'/images/ministry_logo.png'" width="250px" alt />
              </a>
            </center>
          </div>
          <b-form @submit.prevent="submit">

            <div class="modal-dialog w-100 mx-auto">
              <div class="modal-content" v-if="!show">
                <div class="modal-body">
					<VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
					<div class="alert alert-danger" v-if="message">
						{{ message }}
					</div>
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Forgot OG Number,</div>
                    </h4>
                  </div>
                  <div class="alert alert-success" role="alert" v-if="status">
                    {{ status }}
                  </div>
                  <b-form-group
                    id="authSnmaeInputGroup"
                    label-for="authSnmaeInput"
                  >
                    <b-form-input
                      id="authSnmaeInput"
                      type="text"
                      v-model="form.surname"
                      required
                      placeholder="Enter Surname..."
                      :state="
                        errors.surname && errors.surname.length > 0 ? false : null
                      "
                      aria-describedby="authSnmaeInputFeedback"
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authSnmaeInputFeedback">
                      {{ errors.surname }}
                    </b-form-invalid-feedback>
                  </b-form-group>
				  <b-form-group
                    id="authDOBInputGroup"
                    label-for="authDOBInput"
                  >
                    <b-form-input
                      id="authEmailInput"
                      type="date"
                      v-model="form.date"
                      required
                      placeholder="Enter email..."
                      :state="
                        errors.email && errors.email.length > 0 ? false : null
                      "
                      aria-describedby="authDOBInputFeedback"
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authDOBInputFeedback">
                      {{ errors.email }}
                    </b-form-invalid-feedback>
                  </b-form-group>
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-left">
                    <inertia-link
                      class="btn-lg btn btn-link"
                      :href="route('ogun_teach.login')"
                      >Cancel
                    </inertia-link>
                  </div>
                  <div class="float-right">
                    <b-button variant="primary" type="submit" size="lg"
                      >Recover Og Number
                    </b-button>
                  </div>
                </div>
              </div>
			  <div class="modal-content" v-else>
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
						<h2>This is your OG Number</h2>
						<h2>{{ user.userid }}</h2>
                  </div>
                </div>
				<div class="modal-footer clearfix">
                  <div class="float-right">
                    <inertia-link
                      class="btn-lg btn btn-link"
                      :href="route('ogun_teach.login')"
                      >Back to Login
                    </inertia-link>
                  </div>
                </div>
              </div>
            </div>
          </b-form>

          <div class="text-center text-white opacity-8 mt-3">
            Powered by &nbsp;
            <a href="https://edutams.net/" target="_blank"
              ><img
                class="img-fluid"
                src="/images/tams@2x.png"
                alt="logo"
                width="120"
            /></a>
          </div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
components: {
	VueElementLoading,
},
  props: {
    errors: Object,
    status: String,
  },
  remember: {
    data: ["form"],
  },
  data() {
    return {
      form: {},
	  message:'',
	  loading:false,
	  show:false,
	  user:{}
    };
  },
  methods: {
    // submit() {
    //   this.$inertia.post(route("password.email"), this.form);
    // },
	submit() {
		this.loading = true;
		axios
		.post(
			this.route("ogun_teach.get_ognumber"),this.form)
		.then((res) => {
			this.show = true
			this.user = res.data.user
			// this.$inertia.visit('/dashboard')
		})
		.catch((err) => {
			this.loading = false
			this.message = err.response.data.message
			// toastr.error(err.response.data.message);
		})
		.finally(() => {
			this.loading = false;
		});
		},
  },
};
</script>

<style>
</style>
