<template>
  <div class="row">
    <div class="col-md-12" v-if="admissions.apply_status == 'active'">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <b
                >Applying for {{ admissions.session.session_name }}
                {{ admissions.admission_name }}</b
              >
            </div>
          </div>
          <div class="alert alert-info">
            <div class="row">
              <div class="col-md-6">
                <p class="font-weight-bold">
                  What is your Current School category in Ogun State?
                </p>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Present School</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="present_school"
                    @change="clearDetails()"
                  >
                    <option value="">-- choose --</option>
                    <option value="public">
                      From Private/Public Schools Within State
                    </option>
                    <option value="others">From Schools Outside State</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <hr />
          <div class="row">
            <VueElementLoading
              :active="loading"
              :text="loading_text"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="col-md-12" v-if="present_school == 'public'">
              <div class="row">
                <div class="col-md-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Please enter Learners Id</span
                      >
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="search_learners_id"
                      required
                    />
                    <div class="input-group-append">
                      <button
                        class="btn btn-primary"
                        type="button"
                        @click.prevent="GetLearnerDetails(search_learners_id)"
                      >
                        <span
                          v-if="searchLoading"
                          class="fa fa-spinner fa-spin"
                        ></span>
                        Search
                      </button>
                    </div>
                  </div>
                </div>

                <div class="col-md-12 mb-3" v-if="details">
                  <form @submit.prevent="createApplication">
                    <div class="row">
                      <div class="col-md-3">
                        <img :src="details.user?.image" alt="" class="w-100" />
                      </div>
                      <div class="col-md-9">
                        <table class="table table-bordered table-sm">
                          <tr>
                            <th>LIN</th>
                            <td colspan="3">{{ details.user.userid }}</td>
                          </tr>
                          <tr>
                            <th>Fullname</th>
                            <td colspan="3">
                              {{
                                details.user?.lname +
                                " " +
                                details.user?.fname +
                                " " +
                                details.user?.mname
                              }}
                            </td>
                          </tr>
                          <tr>
                            <th>Gender</th>
                            <td>{{ details.user?.sex }}</td>
                            <th>Date of Birth</th>
                            <td>{{ details.user.dob }}</td>
                          </tr>

                          <tr>
                            <th>Address</th>
                            <td colspan="3">{{ details.user?.address }}</td>
                          </tr>

                          <tr>
                            <th>Current School Info.</th>
                            <td colspan="3">
                              {{ details.school?.school_name }} ({{
                                details.school?.school_code
                              }})
                            </td>
                          </tr>
                        </table>
                      </div>
                      <div class="col-md-12 mt-3">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="alert alert-success">
                              Are you sure this is the Learner information you
                              are appling for ?

                              <div class="d-block text-center">
                                <button
                                  type="button"
                                  class="mr-2 btn btn-danger btn-sm"
                                  @click.prevent="clearDetails"
                                >
                                  No
                                </button>
                                <button
                                  type="button"
                                  class="btn btn-primary btn-sm"
                                  @click.prevent="
                                    confirmDetails(details.user.id)
                                  "
                                >
                                  Yes it's me
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="d-block text-right card-footer">
                          <button
                            type="button"
                            class="mr-2 btn btn-link btn-sm"
                            @click="closeMe"
                          >
                            Cancel
                          </button>
                          <button
                            type="submit"
                            class="btn btn-primary btn-sm"
                            v-if="confirm"
                          >
                            Create Account
                          </button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-md-12" v-if="present_school == 'others'">
              <form @submit.prevent="createApplication">
                <div class="row">
                  <div class="col-md-12">
                    <div class="alert alert-info">
                      Complete the application form bellow Please ensure you.
                      <br />
                      provide accurate information about the applicant. This
                      information will have effect on the application form
                      processing
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Surname</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.lname"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">First Name</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.fname"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Middle Name</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.mname"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Gender</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="form.gender"
                      >
                        <option value="">-- choose --</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Date of Birth</span>
                      </div>
                      <input
                        type="date"
                        class="form-control"
                        v-model="form.dob"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">State of origin</span>
                      </div>
                      <select
                        v-if="form.lgas == null"
                        class="form-control custom-select"
                        v-model="stOrigin"
                        required
                        @change="fetchLgaOrigin(stOrigin)"
                      >
                        <option value="">-- choose --</option>
                        <option
                          v-for="state in all_states"
                          :key="state.id"
                          :value="state.id"
                        >
                          {{ state.stname }}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span
                          class="input-group-text"
                          v-if="lgaLoading == true"
                        >
                          <i class="fa fa-spinner fa-pulse fa-1x"></i>
                        </span>
                        <span class="input-group-text" v-else
                          >L.G.A Of Origin</span
                        >
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="form.lga_id"
                        required
                      >
                        <option value="">-- choose --</option>
                        <option
                          v-for="lga in lgaOrigin"
                          :key="lga.id"
                          :value="lga.id"
                        >
                          {{ lga.lganame }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Contact Address</span>
                      </div>
                      <textarea
                        class="form-control"
                        v-model="form.addresss"
                        required
                      >
                      </textarea>
                    </div>
                  </div>
                  <div class="d-block text-right card-footer col-md-12">
                    <button
                      type="button"
                      class="mr-2 btn btn-link btn-sm"
                      @click="closeMe"
                    >
                      Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                      Create Account
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-12" v-else>
      <div class="alert alert-danger">
        Sorry, There is not active Technical Screening Test Application
        available
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      lgaLoading: {},
      admissions: {},
      form_visibity: true,
      searchLoading: false,
      search_learners_id: "",
      lgaOrigin: {},
      stOrigin: {},
      tableStatus: false,
      confirm: false,
      localGovt: {},
      present_school: {},
      schools: {},
      form: {
        lname: "",
        mname: "",
        fname: "",
        gender: "",
        dob: "",
        image: "",
        admission_id: "",
        address: "",
        prev_sch_id: "",
        type: "ce",
        admYear: "",
      },
      errorMsg: "",
      details: false,
    };
  },
  methods: {
    getActiveCEAdmission() {
      this.loading = true;
      this.loading_text = "fetching Active Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.get_active_admission",
            { status_type: "apply_status" }
          )
        )
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    createApplication() {
      this.form.admission_id = this.admissions.id;
      this.loading = true;
      this.loading_text = "Creating application. Please wait...";
      axios
        .post(
          route("learners_enrollment.technical_screening_test.client.create"),
          this.form
        )
        .then((res) => {
          if (res.data.status) {
            toastr.success("Account Created Successfully", "Success");
            this.closeMe();
            this.$emit("applicantcreated");
          } else {
            this.errorMsg = res.data.message;
            let html =
              "<div class='row'><div class='col-md-12'><div class='alert alert-info'>" +
              res.data.message +
              "</div></div><div class='col-md-4'><img height='120px' width='100px' src='" +
              res.data.additional_data.image +
              "'></div><div class='col-md-8'><table class='table table-sm table-bordered'><tr><th>LIN :</th><td>" +
              res.data.additional_data.userid +
              "</td></tr><tr><th>Fullname</th><td>" +
              res.data.additional_data.lname +
              " " +
              res.data.additional_data.fname +
              " " +
              res.data.additional_data.mname +
              "</td></tr><tr><th>Gender</th><td>" +
              res.data.additional_data.sex +
              "</td></tr><tr><th>DoB</th><td>" +
              res.data.additional_data.dob +
              "</td></tr></table></div>";

            if (res.data.allow_apply) {
              html +=
                "<div class='col-md-12'><div class='alert alert-warning'>Will you like to continue the application with this learner information?</div></div></div>";
            } else {
              html += "</div>";
            }

            if (res.data.allow_apply) {
              this.$swal({
                icon: "info",
                title: "Apply for Screening test",
                html: html,
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
              })
                .then((result) => {
                  if (result.value) {
                    this.form = {};
                    this.form.user_id = res.data.additional_data.id;
                    this.form.admission_id = this.admissions.id;
                    this.createApplication();
                  } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                  }
                })
                .catch((err) => {
                  console.log(err);
                })
                .finally(() => {
                  this.closeMe();
                });
            } else {
              this.$swal("<small>Error</small>", html, "error");
            }
          }
        })
        .catch((err) => {
          this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
          this.closeMe();
          this.$emit("applicantcreated");
        });
    },
    closeMe() {
      this.my_modal.hide("create-application");
    },

    clearDetails() {
      this.details = false;
      this.confirm = false;
      this.form = {};
    },

    confirmDetails(uid) {
      this.form.user_id = uid;
      this.form.admission_id = this.admissions.id;
      this.confirm = true;
    },

    fetchAllStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.all_states = res.data;
        })
        .catch((err) => {});
    },
    fetchLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + state_id)
        .then((res) => {
          this.lgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },

    GetLearnerDetails(learner_id) {
      this.searchLoading = true;
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.client.get_technical_learner",
            { learner_id: learner_id }
          )
        )
        .then((res) => {
          if (res.data.status) {
            this.details = res.data.data;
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
            this.form.type = "Technical Screening Test";
          } else {
            this.$swal("Error", res.data.message, "error");
            this.searchLoading = false;
          }
        })
        .catch((err) => {
          this.details = false;
          console.log(err);
          this.$swal("Error", err.message, "error");
        })
        .finally(() => {
          this.searchLoading = false;
        });
    },
    // getPrimarySchools(lga_id) {
    //   this.loading = true;
    //   let uri = this.route("core.structure.school.primary", {
    //     lga_id,
    //     school_type_id: 1,
    //   });
    //   axios
    //     .post(uri)
    //     .then((res) => {
    //       if (res.data.status) {
    //         this.schools = res.data.data;
    //       }
    //     })
    //     .catch((err) => {})
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // },
  },
  mounted() {
    this.getActiveCEAdmission();
    this.fetchAllStates();
  },
};
</script>

<style>
</style>
