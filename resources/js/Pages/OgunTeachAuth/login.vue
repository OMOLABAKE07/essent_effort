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
              <span class="span-header">gunTEACh</span>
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
            <div class="my-auto on-mobile" style="margin-top: 4rem !important">
              <h3 class="my-5 text-white text-center">
                Welcome to Ogun State Teaching Experience Acquisition Channel
                <br />
                (OGUN TEACh)
              </h3>
              <h3 class="text-center">Important Information</h3>
              <ul>
                <li
                  style="
                    color: white;
                    font-size: 30px;
                    line-height: 1 !important;
                  "
                >
                  <h5 class="pr-4 text-white">
                    Applicants who had applied before, interviewed but not
                    engaged in the last exercise should just login with their
                    OGT number as username and default password of 12345678
                  </h5>
                </li>
                <li
                  style="
                    color: white;
                    font-size: 30px;
                    line-height: 1 !important;
                  "
                >
                  <h5 class="pr-4 text-white">
                    Those not in the category above or interested to apply for
                    the Ogun TEACh, should click on the Create New Account and
                    follow the process to complete their Online Application.
                  </h5>
                </li>
              </ul>
              <h3
                class="pr-4 text-center mt-md-5 h5"
                style="font-size: 20px !important"
              >
                Note: Intern on the Ogun TEACh and currently serving in a School
                should NOT apply for this exercise.
              </h3>
            </div>
          </div>
          <div class="col-md-1 col-lg-1 col-12"></div>
          <div class="col-md-5 col-lg-5 col-12">
            <!-- <div class="link mt-4">
              <inertia-link :href="'/alumni'">
                Alumini Registration</inertia-link
              >
              |
              <inertia-link :href="'/osf2022rfp'"> Downloads</inertia-link> |
              <inertia-link :href="'/edu-analytics'">
                Education Statistics</inertia-link
              >
            </div> -->
            <b-form @submit.prevent="submit" class="side-form px-4">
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
                        <p id="dossier" class="my-3">Login to OgunTEACh</p>
                        <div class="mb-md-3 mb-2">
                          <span class="single-login mb-4">
                            <p>&nbsp;</p>
                            <!-- (Single Login Interface for Teachers, Students and
                            Parents) -->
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
                        class="p-md-4 my-4"
                        v-model="form.email"
                        required
                        placeholder="Enter email/OGT number"
                        :state="
                          errors.email && errors.email.length > 0 ? false : null
                        "
                        aria-describedby="authEmailInputFeedback"
                      ></b-form-input>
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
                        class="p-md-4 my-4"
                        required
                        :state="
                          errors.password && errors.password.length > 0
                            ? false
                            : null
                        "
                        aria-describedby="authPasswordInputFeedback"
                        placeholder="Enter password..."
                      ></b-form-input>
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
                    <h6 class="mb-0" v-if="batchSatus && batchSatus.status == 'active' && batchSatus.is_current == 'yes'">
                      No account?
                      <inertia-link
                        class="text-primary"
                        :href="route('ogun_teach.index')"
                        >Create New Account</inertia-link
                      >
                    </h6>
                  </div>
                  <div class="modal-footer clearfix">
                    <div class="float-left">
                      <inertia-link
                        class="btn-sm btn btn-link"
                        :href="route('ogun_teach.forgot_password')"
                      >
                        Recover Password
                      </inertia-link>
                    </div>
                    <div class="float-left">
                      <inertia-link
                        class="btn-lg btn btn-link"
                        :href="route('ogun_teach.forgot_ognumber')"
                      >
                        Recover OGT Number
                      </inertia-link>
                    </div>
                    <div class="float-right">
                      <b-button variant="primary" type="submit" size="lg">
                        Login
                      </b-button>
                    </div>
                  </div>
                </div>
                <div class="my-4"></div>
              </div>
            </b-form>
          </div>
          <!-- <div class="links mt-4">
            <a
              href="#"
              class="small-link"
              @click.prevent="$bvModal.show('central-emis')"
              >Central EMIS</a
            >
            <span class="stroke">|</span>
            <a
              href="#"
              class="small-link"
              @click.prevent="$bvModal.show('profile-management')"
              >Profile Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('enrollment-management')"
              >Enrollment Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('school-management')"
              >School Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('classroom-management')"
              >Classroom Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('learning-management')"
              >Learning Management System</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('unified-management')"
              >Unified Examination Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('result-processing')"
              >Result Processing</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('school-mapping')"
              >School Location Mapping</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('revenue-collections')"
              >Revenue Collections Management</a
            >
            <span class="stroke">|</span>
            <a
              href=""
              class="small-link"
              @click.prevent="$bvModal.show('data-analysis')"
              >Data Collections & Analysis</a
            >
          </div> -->
        </div>
      </div>
    </div>

    <div class="border-top footer" style="">
      <div class="text-right text-dark font-weight-bold opacity-8 my-2 mx-5">
        Powered by &nbsp;
        <a href="https://edutams.net/" target="_blank">
          <img
            class="img-fluid"
            src="/images/tams@2x.png"
            alt="logo"
            width="120"
          />
        </a>
      </div>
    </div>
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
      searchLoading: false,
      form_status: false,
      details: {},
      batchSatus:""
    };
  },
  methods: {
    async submit() {
      this.loading = true;
      await this.$inertia.post(route("login"), this.form);
      this.loading = false;
    },

    getBatcheStatus() {
      axios
        .get(this.route("ogun_teach.get-batch-status"))
        .then((res) => {
          this.batchSatus = res.data
          console.log(this.batchSatus);
          
        })
        .catch((err) => {
          toastr.error("Unable to fetch status, try again later");
        })
        .finally();
    },

    getStudent(leaners_id) {
      this.details = {};
      this.searchLoading = true;
      axios
        .get(route("getApplicantDetails", { leaners_id }))
        .then((res) => {
          this.details = res.data;
          this.form.lname = res.data.lname;
          this.form.mname = res.data.mname;
          this.form.fname = res.data.fname;
          this.form.gender = res.data.sex;
          this.form.dob = res.data.dob;
          this.form.image = res.data.image;
          this.form.admission_id = this.admission_id;
          this.form.address = res.data.address;
          this.form.prev_sch_name = res.data.school_name;
          this.form.prev_sch_id = res.data.school_id;
          this.form.prev_sch_lga_id = res.data.state_lga_id;
          this.form.prev_sch_head_teacher = res.data.prev_sch_head_teacher;
          this.form.prev_sch_address = res.data.school_address;
          this.form.prev_sch_category = res.data.school_category;
          this.$bvModal.show("view-student");
        })
        .catch((err) => {
          toastr.error(
            "User with the id " + leaners_id + " does not exist",
            "Ooops!!!"
          );
        })
        .finally(() => {
          this.searchLoading = false;
        });
    },

    switchForm() {
      this.form_status = !this.form_status;
    },
    async register() {
      this.loading = true;
      await this.$inertia.post(route("register_agent"), this.form);
      this.loading = false;
    },
  },
  mounted() {
    this.getBatcheStatus()
  },
};
</script>

<style lang="scss" scoped>
.contact-btn {
  // width: 200px !important;
  padding: 1rem !important;
  color: white !important;
  font-size: 19px !important;
  background: #c3b615;
  // width: 100% !important;
  margin: 10px;
}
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
  //   -webkit-text-stroke-width: 2px;
  //   -webkit-text-stroke-color: white;
  //   -webkit-text-fill-color: black;
  //   text-shadow: 3px 3px 5px grey;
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
.digi {
  font-size: 25px !important;
  font-weight: 700;
}
.stroke {
  color: black;
}
.links {
  font-size: 20px;
  color: #fff;
}
.small-link {
  color: #fff !important;
}
.link {
  color: black !important;
  font-size: 18px;
  margin-top: 10px;
  // margin-left: 100px !important;
}
.link a {
  color: black !important;
}
.modal-contents {
  font-size: 17px;
}
li {
  line-height: 2.5 !important;
}
.modal-head {
  line-height: 1.5 !important;
}
.on-lgscreen {
  display: none;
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
    height: 100% !important;
  }
  .single-login {
    font-size: 8px !important;
    font-weight: 600;
  }
  .on-mobile {
    display: none;
  }
  .on-lgscreen {
    display: block;
  }
  .show-mobile {
    display: block;
  }
  h2 {
    font-size: 1.4rem !important;
    font-weight: 600;
    text-align: center;
  }
  .my-btn {
    border: 2px solid white;
    padding: 3px 2px;
    background: #d5cf0f;
    color: black;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 500;
    width: 100%;
  }
  .links {
    text-align: center;
  }
  h3 {
    font-size: 1.5rem !important;
    font-weight: 600;
    color: white;
  }
  .link {
    margin-left: 15px !important;
    margin-top: 20px;
    margin-bottom: 20px;
    text-align: center;
  }
  .digi {
    font-size: 23px !important;
    font-weight: 700;
    text-align: center;
  }
}
</style>
