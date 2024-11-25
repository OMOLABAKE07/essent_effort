<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="requestLin" enctype="multipart/form-data">
      <div class="card-body">
        <p class="text-danger text-sm">All fields are required</p>
        <div class="row">
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-4">
                <ImageUpload @imgData="getDataImg($event)" class="mb-0" />
                <small
                  class=""
                  style="display: block; color: red"
                  role="alert"
                  v-if="errorMessage.image"
                >
                  Passport is required</small
                >
              </div>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-12 mt-3">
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
                  <div class="col-md-12 mt-3">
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
                      <!-- <small
              class="mb-2"
              style="display: block; color: red"
              role="alert"
              v-if="errorMessage.image"
              >{{ errorMessage.image[0] }}</small
            > -->
                    </div>
                  </div>
                  <div class="col-md-12 mt-3">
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
                  <div class="col-md-12 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Date of birth</span>
                      </div>
                      <input
                        type="date"
                        class="form-control"
                        v-model="form.dob"
                        required
                      />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Religion</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.religion"
                    required
                  >
                    <option value="">--Select Religion--</option>
                    <option value="Christian">Christian</option>
                    <option value="Muslim">Muslim</option>
                    <option value="Others">Others</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Address</span>
                  </div>
                  <textarea
                    rows="1"
                    class="form-control"
                    v-model="form.address"
                    required
                  ></textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Sex</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.sex"
                    required
                  >
                    <option value="">--Select Gender--</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Class</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.class_school_id"
                    required
                  >
                    <option value="">--select class to add--</option>
                    <option v-for="cl in classes" :key="cl.id" :value="cl.id">
                      {{ cl.name }} {{ cl.armname }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">State of Origin</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="filters.state_id"
                    @change="fetch_state_lga(filters.state_id)"
                  >
                    <option value="">--Select state--</option>
                    <option
                      v-for="(state, i) in allStates"
                      :key="i"
                      :value="state.id"
                    >
                      {{ state.stname }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
                    <span class="input-group-text">LGA of Origin</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.lga_id"
                    required
                  >
                    <option value="">--Select lga--</option>
                    <option
                      v-for="(lga, i) in state_lgas"
                      :key="i"
                      :value="lga.id"
                    >
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <label class="my-3">
          <input
            type="checkbox"
            v-model="checkboxChecked"
            required
            class="pt-2"
          />
          <span class="px-1">Add Parent Information</span>
        </label>
        <div v-if="checkboxChecked">
          <h2>Parent's / Guardian Information</h2>
          <div class="row">
            <div class="col-md-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Phone</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.verify_parent_phone"
                  required
                />
              </div>
            </div>
            <div class="col-md-6">
              <button
                type="button"
                class="btn btn-primary btn-sm"
                @click="checkParentPhone()"
              >
                Verify
              </button>
            </div>
          </div>
          <div v-if="verified">
            <!-- {{ form }} -->
            <div class="row">
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Title</span>
                  </div>
                  <input
                    placeholder="Mr./Mrs./Miss/Dr./Prof. etc."
                    type="text"
                    class="form-control"
                    v-model="form.parent_title"
                    required
                  />
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Relationship</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    required
                    v-model="form.relationship"
                  >
                    <option value="">--Select Relationship--</option>
                    <option value="father">Father</option>
                    <option value="mother">Mother</option>
                    <option value="guardian">Guardian</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Surname</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.parent_surname"
                    required
                  />
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">First Name</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.parent_firstname"
                    required
                  />
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Other Name</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.parent_othername"
                  />
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Phone</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    :disabled="isParentPhoneDisabled"
                    v-model="form.parent_phone"
                    required
                  />
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Email</span>
                  </div>
                  <input
                    type="email"
                    class="form-control"
                    v-model="form.parent_email"
                  />
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Gender</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    required=""
                    v-model="form.parent_gender"
                  >
                    <option value="">--Select Gender--</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </div>
              </div>
              <!-- <div class="row"> -->
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">State of Residence</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="filters.parent_state_id"
                    @change="fetch_states_lga(filters.parent_state_id)"
                  >
                    <option value="">--Select state--</option>
                    <option
                      v-for="(state, i) in allStates"
                      :key="i"
                      :value="state.id"
                    >
                      {{ state.stname }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
                    <span class="input-group-text">LGA of Residence</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.parent_lga_id"
                    required
                  >
                    <option value="">--Select lga--</option>
                    <option
                      v-for="(lga, i) in p_state_lgas"
                      :key="i"
                      :value="lga.id"
                    >
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <!-- </div> -->
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Occupation</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.parent_occupation"
                  />
                </div>
              </div>
              <div class="col-md-12 my-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Address</span>
                  </div>
                  <textarea
                    name=""
                    id=""
                    cols="30"
                    rows="5"
                    class="form-control"
                    v-model="form.parent_address"
                    required
                  ></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12 mb-3" v-if="resemblance.length > 0">
          <div class="alert alert-danger">
            Warning! This learner share similar names with the following
            learners below.
          </div>
          <VuePerfectScrollbar>
            <table class="table table-sm table-bordered table-hover">
              <tbody>
                <tr v-for="(res, index) in resemblance" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="res.image"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ res.lname + " " + res.fname + " " + res.mname }}
                            <br />
                            <div class="badge badge-danger">
                              {{ res.userid }}
                            </div>
                          </div>
                          <div class="float-right">
                            {{ res.name }}
                          </div>
                          <div class="widget-subheading">
                            {{ res.sex }}<br />
                            {{ res.dob }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    {{
                      res.student &&
                      res.student.school &&
                      res.student.school.school_name
                    }}
                  </td>

                  <!-- <td>
                  <button
                    class="btn btn-sm btn-primary mt-2"
                    type="button"
                    v-if="res.userid"
                    @click="mergeStudentRecord(res)"
                  >
                    merge
                  </button>
                </td> -->
                </tr>
              </tbody>
            </table>
          </VuePerfectScrollbar>
          <div
            class="alert alert-warning d-flex justify-content-between"
            v-if="process"
          >
            <div>Do you still wish to continue?</div>
            <div>
              <button
                type="submit"
                class="float-right mr-auto btn btn-primary btn-sm"
                :disabled="checkboxChecked && !verified"
              >
                Add Learner
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button
          type="button"
          class="btn btn-primary btn-sm"
          v-if="!process"
          :disabled="!form.lname && !form.fname && !form.mname"
          @click="getNameResemblance()"
        >
          Confirm Learner
        </button>
        <button
          type="submit"
          class="float-right mr-auto btn btn-primary btn-sm"
          :disabled="checkboxChecked && !verified"
          v-if="resemblance.length === 0 && process"
        >
          Add Learner
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import ImageUpload from "@/Layout/Components/ImageUpload";
export default {
  //   props: {
  //     my_modal: Object,
  //     session_id:Number
  //   },
  props: ["my_modal", "session_id"],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    VueMask,
    ImageUpload,
  },
  data() {
    return {
      loading: false,
      isParentPhoneDisabled: false,
      form: {
        fname: "",
        lname: "",
        mname: "",
        phone: "",
        address: "",
        sex: "",
        lga_id: "",
        religion: "",
        class_school_id: "",
        session_id: "",
        sch_code: "",
        parent_title: "",
        relationship: "",
        parent_surname: "",
        parent_firstname: "",
        parent_othername: "",
        parent_phone: "",
        parent_email: "",
        parent_gender: "",
        parent_occupation: "",
        parent_address: "",
        parent_user_id: "",
        parent_state_id: "",
        parent_lga_id: "",
      },
      classes: {},
      process: false,
      filters: {
        state_id: "",
        parent_state_id: "",
      },
      sch_code: null,
      state_lgas: {},
      p_state_lgas: {},
      allStates: {},
      checkboxChecked: false,
      errorMessage: {},
      verfied: {},
      parent_info: {},
      verified: false,
      resemblance: [],
    };
  },
  //   computed: {
  //     isFormInvalid() {
  //       return !Object.values(this.form).every((value) => value);
  //     },
  //   },
  methods: {
    checkParentPhone() {
      this.loading = true;
      axios
        .post(route("lin_manager.client.verify_phone"), {
          parent_phone: this.form.verify_parent_phone,
        })
        .then((res) => {
          this.loading = false;
          this.verified = true;
          toastr["success"](res.data.message, "Success");
          if (res.data.status == false) {
            this.isParentPhoneDisabled = false;
            this.form.parent_title = " ";
            this.form.relationship = " ";
            this.form.parent_surname = "";
            this.form.parent_firstname = "";
            this.form.parent_othername = "";
            this.form.parent_email = "";
            this.form.parent_gender = "";
            this.form.parent_occupation = "";
            this.form.parent_address = "";
            this.form.parent_user_id = "";
            this.filters.parent_state_id = "";
            this.form.parent_phone = "";
            return (this.form.parent_lga_id = "");
          }
          this.isParentPhoneDisabled = true;
          this.form.parent_title = res.data.parent_info.guardian.title;
          this.form.relationship = res.data.parent_info.guardian.relationship;
          this.form.parent_surname = res.data.parent_info.lname;
          this.form.parent_firstname = res.data.parent_info.fname;
          this.form.parent_othername = res.data.parent_info.mname;
          this.form.parent_phone = res.data.parent_info.phone;
          this.form.parent_email = res.data.parent_info.email;
          this.form.parent_gender = res.data.parent_info.sex;
          this.form.parent_occupation =
            res.data.parent_info.guardian.occupation;
          this.form.parent_address = res.data.parent_info.address;
          this.form.parent_user_id = res.data.parent_info.id;
          this.filters.parent_state_id = res.data.parent_info.lga.state_id;
          this.form.parent_lga_id = res.data.parent_info.lga_id;

          this.fetch_states_lga();
        })
        .catch((err) => {
          this.loading = false;
          this.verified = true;
          this.errorMessage = err.response.data.errors;
          // this.form = {}
          // this.$swal("Error", "Network error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNameResemblance() {
      this.loading = true;
      this.loading_text = "fetching Name resemblance.  please wait..";
      axios
        .post(
          route("lin_manager.admin.getNameResemblanceStudentRequest"),
          this.form
        )
        .then((res) => {
          this.resemblance = res.data.data;
          this.process = true;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    requestLin() {
      this.$swal({
        icon: "info",
        title: "Are sure you want to request LIN for this Learner",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          const formData = new FormData();
          for (const key in this.form) {
            formData.append(key, this.form[key]);
          }
          this.loading = true;
          axios
            .post(route("lin_manager.client.create_student"), formData)
            .then((res) => {
              this.loading = false;
              toastr["success"](res.data.message, "Success");
              this.closeMe();
              this.$emit("student-added");
            })
            .catch((err) => {
              this.errorMessage = err.response.data.errors;
              // this.$swal("Error", "Network error", "error");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getDataImg(data) {
      this.form.image = data;
    },
    getSchoolClasses() {
      var url = this.route("lin_manager.client.get_sch_class", {
        sch_code: this.$page.props.auth.school.school_code,
      });
      axios
        .get(url)
        .then((res) => {
          this.classes = res.data.data;
        })
        .catch((err) => {});
    },
    closeMe() {
      this.my_modal.hide("add-student");
    },
    getAllStates() {
      this.loading = true;
      axios
        .get(this.route("api.states"))
        .then((res) => {
          this.allStates = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
    },
    fetch_state_lga() {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: this.filters.state_id }))
        .then((res) => {
          this.state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
    fetch_states_lga() {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: this.filters.parent_state_id }))
        .then((res) => {
          this.p_state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
  },
  mounted() {
    this.getSchoolClasses();
    this.getAllStates();
    this.form.sch_code = this.$page.props.auth.school.school_code;
    this.form.session_id = this.session_id;
  },
};
</script>

<style></style>
