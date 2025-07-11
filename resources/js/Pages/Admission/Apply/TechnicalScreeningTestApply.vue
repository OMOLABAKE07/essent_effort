<template>
  <div class="my-wrapper bg-plum-plate bg-animation">
    <div>
      <div class="container">
        <div class="row">
          <div
            class="col-md-6 col-lg-6 col-12 text-center text-md-left text-lg-left on-mobile"
          >
            <div class="row align-items-center">
              <a
                href="/"
                class="navbar-brand mx-0"
                style="
                  background-color: white;
                  border-radius: 50%;
                  height: 60px;
                  padding: 0px;
                "
              >
                <img
                  src="assets/web_assets/img/Ogun.png"
                  alt=""
                  class="top-logo"
                  style="height: 100%"
                />
              </a>
              <span class="span-header">GSERA</span>
              <button
                class="navbar-toggler"
                type="button"
                data-toggle="collapse"
                data-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="Toggle navigation"
              >
                <i class="lni-menu"></i>
              </button>
            </div>
            <div class="on-mobile my-2">
              <h3
                class="text-white"
                style="text-transform: uppercase"
                v-if="
                  admissin_info.apply_status == 'active' &&
                  admissin_info.is_result_uploaded == 'no'
                "
              >
                <p style="font-size: 35px !important">
                  {{ admissin_info.admission_name }}
                </p>
                <p
                  class="open text-center my-4"
                  style="border: 0.5px solid yellow"
                >
                  {{
                    admissin_info.session && admissin_info.session.session_name
                  }}
                  Admission is now Open
                </p>
              </h3>
              <p
                class="open text-center my-4"
                style="border: 0.5px solid yellow"
                v-else-if="
                  admissin_info.apply_status == 'inactive' &&
                  admissin_info.is_result_uploaded == 'yes'
                "
              >
                {{
                  admissin_info.session && admissin_info.session.session_name
                }}
                {{ admissin_info.admission_name }} Result is Out
              </p>
              <h3 class="text-white" style="text-transform: uppercase" v-else>
                <p style="font-size: 35px !important">
                  {{ admissin_info.admission_name }}
                </p>
                <p
                  class="open text-center my-4"
                  style="border: 0.5px solid yellow"
                >
                  {{
                    admissin_info.session && admissin_info.session.session_name
                  }}
                  Admission is Closed
                </p>
              </h3>
              <h3 class="pr-4" style="text-transform: uppercase">
                Please login or create an agent/parent account to Login
              </h3>
            </div>

            <div class="my-3 on-mobile">
              <p
                class="h4 white-text text-white py-3 text-justify"
                style="
                  border-top: 0.5px solid yellow;
                  border-bottom: 0.5px solid yellow;
                  font-size: 16px !important;
                "
              >
                Learner Identification Number (LIN) is REQUIRED for all
                Applicants from Public and Private Schools in Ogun State to
                COMPLETE the online Ogun State Technical & Vocational Education
                Board (OGTVEB) Application. Applicants should contact their
                School Heads for the LIN.
              </p>

              <div class="row">
                <div class="col-md-6 col-lg-6 col-6 my-3">
                  <inertia-link :href="'/login'" target="_blank">
                    <button class="my-btn"><< Back to OGSERA</button>
                  </inertia-link>
                </div>
                <div class="col-md-6 col-lg-6 col-6 my-3">
                  <div v-if="admissin_info.apply_status == 'active'">
                    <button
                      class="my-btn"
                      v-if="!form_status"
                      @click="switchForm"
                    >
                      Create Account
                    </button>
                    <button class="my-btn" v-else @click="switchForm">
                      Login
                    </button>
                  </div>
                  <inertia-link
                    :href="'/admission-cutt-off-info/' + admissin_info.id"
                    v-if="admissin_info.is_result_uploaded == 'yes'"
                  >
                    <button class="my-btn">View Result</button>
                  </inertia-link>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-1 col-lg-1 col-12"></div>
          <div class="col-md-5 col-lg-5 col-12">
            <b-form
              @submit.prevent="submit"
              class="side-form px-4"
              v-if="!form_status"
            >
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="modal-dialog w-100 mx-auto">
                <div class="modal-content">
                  <div class="modal-body px-4">
                    <div class="h5 modal-title text-center">
                      <h4 class="mt-2">
                        <div class="center">
                          <img
                            src="assets/web_assets/img/Ogun.png"
                            alt=""
                            class="top-logo"
                            style="height: 100px"
                          />
                        </div>
                        <p id="dossier" class="my-0">Login to your account</p>
                        <div class="mb-3">
                          <span class="single-login">
                            (If you already have any agent account, Please Login
                            Below 👇)
                          </span>
                        </div>
                      </h4>
                    </div>
                    <b-form-group
                      id="authEmailInputGroup"
                      label-for="authEmailInput"
                      description=""
                    >
                      <b-form-input
                        id="authEmailInput"
                        type="text"
                        class="p-4 my-4"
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
                        class="p-4 my-4"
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

                    <b-form-checkbox
                      v-model="form.remember"
                      id="exampleCheck"
                      class="on-mobile"
                    >
                      Keep me logged in
                    </b-form-checkbox>
                    <div class="divider" />
                    <!-- <h6 class="mb-0">
                        No account?
                        <inertia-link class="text-primary" :href="route('register')"
                          >Create User</inertia-link
                        >
                      </h6> -->
                  </div>
                  <div class="modal-footer clearfix">
                    <div class="float-left">
                      <inertia-link
                        class="btn-lg btn btn-link"
                        :href="route('password.request')"
                        >Recover Password</inertia-link
                      >
                    </div>
                    <div class="float-right">
                      <b-button variant="primary" type="submit" size="lg"
                        >Login</b-button
                      >
                    </div>
                  </div>
                </div>
                <div class="my-4"></div>
              </div>
            </b-form>
            <b-form @submit.prevent="register" class="side-form px-4" v-else>
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="modal-dialog w-100 mx-auto">
                <div class="modal-content">
                  <div class="modal-body">
                    <div class="h5 modal-title text-center">
                      <h4 class="mt-2">
                        <div id="dossier">Create a Parent Account,</div>
                        <span style="font-size: 12px"
                          >Please register your account below.</span
                        >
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
                      id="authmPhoneInputGroup"
                      label-for="authmPhoneInput"
                      description=""
                    >
                      <b-form-input
                        id="authmPhoneInput"
                        type="phone"
                        v-model="form.phone"
                        required
                        v-mask="'###########'"
                        placeholder="Enter Phone Number"
                        :state="
                          errors.phone && errors.phone.length > 0 ? false : null
                        "
                        aria-describedby="authmPhoneInputFeedback"
                      >
                      </b-form-input>
                      <b-form-invalid-feedback id="authmPhoneInputFeedback">
                        {{ errors.phone }}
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
                      <inertia-link
                        :href="'/admission-cutt-off-info/' + admissin_info.id"
                        v-if="admissin_info.is_result_uploaded == 'yes'"
                      >
                        <button class="my-btn">View Result</button>
                      </inertia-link>
                    </div>
                  </div>
                </div>
              </div>
            </b-form>
            <div class="row mb-3 show-mobile p-4 px-5">
              <button
                class="my-btn mb-3"
                v-if="!form_status"
                @click="switchForm"
              >
                Create Account
              </button>
              <button class="my-btn" v-else @click="switchForm">Login</button>
              <inertia-link
                :href="'/admission-cutt-off-info/' + admissin_info.id"
                v-if="admissin_info.is_result_uploaded == 'yes'"
              >
                <button class="my-btn">View Result</button>
              </inertia-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="border-top footer" style="">
      <div class="text-right text-dark font-weight-bold opacity-8 my-2 mx-5">
        Powered by &nbsp;
        <a href="https://edutams.net/" target="_blank"
          ><img
            class="img-fluid"
            src="/images/tams@2x.png"
            alt="logo"
            width="120"
        /></a>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";

export default {
  components: {
    VueElementLoading,
  },
  props: {
    errors: Object,
  },
  data() {
    return {
      form: {
        remember: null,
        fname: null,
        lname: null,
        mname: null,
        email: null,
        password: null,
        password_confirmation: null,
      },
      loading: false,
      form_status: false,
      admissin_info: false,
      admission_cut_off: false,
    };
  },
  methods: {
    async submit() {
      this.loading = true;
      await this.$inertia.post(route("login"), this.form);
      this.loading = false;
    },

    switchForm() {
      this.form_status = !this.form_status;
    },

    async getAdmissionCutOff(admission_id) {
      this.admission_cut_off = await axios.get(
        "/admission-cutt-off-info/" + admission_id
      );
      this.admission_cut_off = this.admission_cut_off.data;
    },

    async register() {
      this.loading = true;
      axios
        .post(route("register_agent"), this.form)
        .then((res) => {
          this.$inertia.visit("/dashboard");
        })
        .catch((error) => {
          this.$swal(
            "Cancelled",
            "Account with these credentials already exist",
            "info"
          );
          this.loading = false;
        });
    },
    async getAdmissionInfo() {
      try {
        this.admissin_info = await axios.get(
          "/admission-info?adm_type=Technical Screening Test"
        );
        this.admissin_info = this.admissin_info.data;
        this.getAdmissionCutOff(this.admissin_info.id);
      } catch (error) {
        // console.log(error.message)
      }
    },
  },
  mounted() {
    this.getAdmissionInfo();
  },
};
</script>

<style lang="scss" scoped>
.my-wrapper {
  height: 100vh;
}
#wrapper {
  // background-image: linear-gradient(180deg, #4cd137 70%, #4cd137 100%) !important;
}
.span-header {
  font-family: sans-serif;
  font-size: 70px;
  font-weight: 700;
  color: black;
  -webkit-text-stroke-width: 2px;
  -webkit-text-stroke-color: white;
  -webkit-text-fill-color: black;
  text-shadow: 3px 3px 5px grey;
}
.open {
  font-family: sans-serif;
  font-size: 30px;
  font-weight: 700;
  color: white;
  -webkit-text-stroke-width: 1px;
  -webkit-text-stroke-color: black;
  -webkit-text-fill-color: white;
  text-shadow: 3px 3px 5px grey;
}
.footer {
  background: #cbd2d9;
  width: 100%;
  bottom: 0%;
  position: fixed;
}
.my-btn {
  border: 4px solid white;
  padding: 10px;
  background: #d5cf0f;
  color: black;
  border-radius: 5px;
  font-size: 15px;
  font-weight: 600;
  width: 100%;
}
.my-btn:hover {
  background: #8f8a0a;
  color: white;
}

#dossier {
  font-family: sans-serif;
  font-size: 24px;
  font-weight: 700;
}
.single-login {
  font-size: 10px !important;
  font-weight: 600;
}
.side-form {
  margin-top: 70px;
}
.show-mobile {
  display: none;
}
h2 {
  font-size: 3rem !important;
  font-weight: 700;
  color: #ffffff;
}
h3 {
  font-size: 2rem !important;
  font-weight: 700;
  color: #ffec0d;
}
@media only screen and (max-width: 976px) {
  #dossier {
    font-family: sans-serif;
    font-size: 15px;
    font-weight: 600;
  }
  .side-form {
    margin-top: -5px;
  }

  .my-wrapper {
    height: 1 !important;
  }
  .single-login {
    font-size: 9px !important;
    font-weight: 700;
  }
  .on-mobile {
    display: none;
  }
  .show-mobile {
    display: block;
  }
  h2 {
    font-size: 2rem !important;
    font-weight: 600;
  }
  h3 {
    font-size: 1.5rem !important;
    font-weight: 600;
    color: white;
  }
}
</style>