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
              <div class="modal-content">
                <div class="modal-body">
                  <div class="h5 modal-title text-center">
                    <h4 class="mt-2">
                      <div>Reset Password,</div>
                    </h4>
                  </div>
                  <div class="alert alert-success" role="alert" v-if="status">
                    {{ status }}
                  </div>
                  <b-form-group
                    id="authEmailInputGroup"
                    label-for="authEmailInput"
                  >
                    <b-form-input
                      id="authEmailInput"
                      type="email"
                      v-model="form.email"
                      required
                      placeholder="Enter email..."
                      :state="
                        errors.email && errors.email.length > 0 ? false : null
                      "
                      aria-describedby="authEmailInputFeedback"
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authEmailInputFeedback">
                      {{ errors.email }}
                    </b-form-invalid-feedback>
					<button class="btn btn-link float-right text-danger" @click="$bvModal.show('get-email')">Forgot Email?</button>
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
                      >Send Password Reset Link
                    </b-button>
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
	<b-modal id="get-email" size="md" hide-footer title="Retrieve Email">
      <Retrievemail :my_modal="this.$bvModal" :user="$page.props.auth.user"/>
    </b-modal>
  </div>
</template>

<script>
import Retrievemail from "../partials/retrievemail.vue";
import toastr from "toastr";


export default {
  props: {
    errors: Object,
    status: String,
  },
  remember: {
    data: ["form"],
  },
  components: {
	Retrievemail
	},
  data() {
    return {
      form: {
        email: null,
      },
    };
  },
  methods: {
    submit() {
      this.$inertia.post(route("password.email"), this.form);
      return toastr.success("We have emailed your password reset link!")

    },
  },
};
</script>

<style scoped>
#toast-container .toast-success {
  background-color: #420e5c;
  /* Green background */
  color: white;
  /* White text */
}
</style>
