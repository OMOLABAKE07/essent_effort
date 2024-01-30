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
                      <div>Create a Parent Account,</div>
                      <span>Please register your account below.</span>
                    </h4>
                  </div>
                  <b-form-group
                    id="authLNameInputGroup"
                    label-for="authLNameInput"
                    description=""
                  >
                    <b-form-input
                      id="authLNameInput"
                      type="text"
                      v-model="form.lname"
                      required
                      placeholder="Enter Last name"
                      :state="
                        errors.name && errors.lname.length > 0 ? false : null
                      "
                      aria-describedby="authLNameInputFeedback"
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authLNameInputFeedback">
                      {{ errors.lname }}
                    </b-form-invalid-feedback>
                  </b-form-group>

                  <b-form-group
                    id="authfNameInputGroup"
                    label-for="authfNameInput"
                    description=""
                  >
                    <b-form-input
                      id="authfNameInput"
                      type="text"
                      v-model="form.fname"
                      required
                      placeholder="Enter First name"
                      :state="
                        errors.name && errors.fname.length > 0 ? false : null
                      "
                      aria-describedby="authfNameInputFeedback"
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authfNameInputFeedback">
                      {{ errors.fname }}
                    </b-form-invalid-feedback>
                  </b-form-group>

                  <b-form-group
                    id="authmNameInputGroup"
                    label-for="authmNameInput"
                    description=""
                  >
                    <b-form-input
                      id="authmNameInput"
                      type="text"
                      v-model="form.mname"
                      required
                      placeholder="Enter Middle name"
                      :state="
                        errors.mname && errors.mname.length > 0 ? false : null
                      "
                      aria-describedby="authmNameInputFeedback"
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authmNameInputFeedback">
                      {{ errors.mname }}
                    </b-form-invalid-feedback>
                  </b-form-group>

                  <b-form-group
                    id="authEmailInputGroup"
                    label-for="authEmailInput"
                    description="Provide a valid email"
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
                  </b-form-group>

                  <b-form-group
                    id="authPasswordInputGroup"
                    label-for="authPasswordInput"
                  >
                    <b-form-input
                      id="authPasswordInput"
                      type="password"
                      v-model="form.password"
                      required
                      :state="
                        errors.password && errors.password.length > 0
                          ? false
                          : null
                      "
                      aria-describedby="authPasswordInputFeedback"
                      placeholder="Enter password..."
                    >
                    </b-form-input>
                    <b-form-invalid-feedback id="authPasswordInputFeedback">
                      {{ errors.password }}
                    </b-form-invalid-feedback>
                  </b-form-group>

                  <b-form-group
                    id="authPasswordConfirmInputGroup"
                    label-for="authPasswordConfirmInput"
                  >
                    <b-form-input
                      id="authPasswordConfirmInput"
                      type="password"
                      v-model="form.password_confirmation"
                      required
                      autocomplete="new-password"
                      aria-describedby="authPasswordConfirmInputFeedback"
                      placeholder="Confirm password..."
                    >
                    </b-form-input>
                  </b-form-group>

                  <div class="divider" />
                </div>
                <div class="modal-footer clearfix">
                  <div class="float-left">
                    <inertia-link
                      class="btn-lg btn btn-link"
                      :href="route('login')"
                      >Cancel</inertia-link
                    >
                  </div>
                  <div class="float-right">
                    <b-button variant="primary" type="submit" size="lg"
                      >Create Account</b-button
                    >
                  </div>
                </div>
              </div>
            </div>
          </b-form>

          <div class="text-center text-white opacity-8 mt-3">
            Powered by &nbsp; <a href="https://edutams.net/" target="_blank"><img class="img-fluid" src="/images/tams@2x.png" alt="logo" width="120"/></a>
          </div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    errors: Object,
  },
  data() {
    return {
      form: {
        fname: null,
        lname: null,
        mname: null,
        email: null,
        password: null,
        password_confirmation: null,
      },
    };
  },
  methods: {
    submit() {
      this.$inertia.post(route("register"), this.form);
    },
  },
};
</script>

<style>
</style>
