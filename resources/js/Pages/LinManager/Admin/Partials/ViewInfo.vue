<template>
  <div>
    <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <form>
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-4">
                  <img :src="student.image" alt="" class="img-fluid" />
                </div>
                <div class="col-md-8">
                  <div class="row">
                    <div class="col-md-12 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">First Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="student.fname"
                          required
                          disabled
                        />
                      </div>
                    </div>
                    <div class="col-md-12 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Surname</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="student.lname"
                          required
                          disabled
                        />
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
                          v-model="student.mname"
                          required
                          disabled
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
                          v-model="student.dob"
                          required
                          disabled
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
                      v-model="student.religion"
                      required
                      disabled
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
                      v-model="student.address"
                      required
                      disabled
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
                      v-model="student.sex"
                      required
                      disabled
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
                    <input
                      type="text"
                      class="form-control"
                      v-model="student.class_name"
                      disabled
                    />
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mt-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA Of Birth</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="student.lganame"
                      disabled
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mt-3">
            <h2>Parent's Information</h2>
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
                    v-model="student.parent_title"
                    required
                    disabled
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
                    required=""
                    v-model="student.relationship"
                    disabled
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
                    v-model="student.parent_surname"
                    required
                    disabled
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
                    v-model="student.parent_firstname"
                    required
                    disabled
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
                    v-model="student.parent_othername"
                    required
                    disabled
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
                    v-model="student.parent_phone"
                    required
                    disabled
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
                    v-model="student.parent_email"
                    disabled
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
                    v-model="student.parent_gender"
                    disabled
                  >
                    <option value="">--Select Gender--</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Occupation</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="student.parent_occupation"
                    disabled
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
                    v-model="student.parent_address"
                    required
                    disabled
                  ></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
      <div class="col-md-12">
        <h4 class="my-3 mx-2"><i>For Admin Only !!!</i></h4>
      </div>
      <div class="col-md-12 mb-3" v-if="resemblance.length > 0">
        <div class="alert alert-danger">
          Warning! This learner share similar names with the following learners
          below.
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
      </div>
    </div>
    <div class="d-block text-right card-footer col-md-12">
      <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
        Cancel
      </button>
      <button
        type="button"
        class="btn btn-primary btn-sm"
        @click="approveApplication()"
      >
        Approve Application
      </button>
      <button
        type="button"
        class="btn btn-danger btn-sm float-left"
        @click="$bvModal.show('reason')"
        v-if="student.learner_id == null"
      >
        Reject Application
      </button>
    </div>
    <b-modal
      size="lg"
      id="reason"
      hide-footer
      :title="'Give Reason For Rejection'"
    >
      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body">
          <div class="col-md-12 my-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Reason</span>
              </div>
              <textarea
                rows="4"
                class="form-control"
                v-model="reason"
              ></textarea>
            </div>
          </div>
        </div>
        <div class="d-block text-right card-footer">
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm"
            @click="closerej"
          >
            Cancel
          </button>
          <button
            type="submit"
            class="btn btn-primary btn-sm"
            :disabled="reason == ''"
            @click="reject()"
          >
            Give Reason
          </button>
        </div>
      </div>
    </b-modal>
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
  props: ["my_modal", "session_id", "form"],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    VueMask,
    ImageUpload,
  },
  data() {
    return {
      loading: false,
      student: this.form,
      resemblance: [],
      classes: {},
      filters: {
        state_id: "",
      },
      sch_code: null,
      state_lgas: {},
      allStates: {},
      checkboxChecked: false,
      errorMessage: {},
      clicked: false,
      reason: "",
    };
  },
  methods: {
    approveApplication() {
      this.loading = true;
      this.loading_text = "Approving Student form. Please wait..";
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              route("lin_manager.admin.verify", {
                student_id: this.student.lin_id,
              })
            )
            .then((res) => {
              this.closeMe();
              this.$swal("Success", res.data.message, "success");
              this.$emit("student-form-approved");
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
              this.loading_text = "";
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    reject() {
      this.loading = true;
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this action?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              route("lin_manager.admin.reject_lin", {
                id: this.student.lin_id,
                reason: this.reason,
              })
            )
            .then((res) => {
              this.$swal("Success", res.data.message, "success");
              this.$emit("student-form-approved");
              this.closerej();
            })
            .catch((err) => {
              console.log(err);
              this.$swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.loading = false;
              this.loading_text = "";
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getNameResemblance() {
      this.loading = true;
      this.loading_text = "fetching Name resemblance.  please wait..";
      axios
        .get(
          route("lin_manager.admin.get_name_resemblance", {
            student_id: this.form.lin_id,
          })
        )
        .then((res) => {
          this.resemblance = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    mergeStudentRecord(res) {
      this.loading = true;
      this.loading_text = "fetching Name resemblance.  please wait..";
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              route("lin_manager.admin.merge_student", {
                student_id: this.student.lin_id,
              }),
              {
                user_id: res.userid,
                sch_code: this.form.school_code,
                student_id: res.id,
              }
            )
            .then((res) => {
              toastr.success(res.data.message);
              this.closeMe();
              this.$emit("student-form-approved");
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
            })
            .finally(() => {
              this.loading = false;
              this.loading_text = "";
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getSchoolClasses() {
      var url = this.route("lin_manager.client.get_sch_class", {
        sch_code: this.form.school_code,
      });
      axios
        .get(url)
        .then((res) => {
          this.classes = res.data.data;
        })
        .catch((err) => {});
    },
    closeMe() {
      this.my_modal.hide("view-student");
    },
    closerej() {
      this.my_modal.hide("reason");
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
        .get(this.route("api.lgas", { id: this.student.state_id }))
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
    // this.getSchoolClasses();
    this.getNameResemblance();
    this.getAllStates();
    this.student.sch_code = this.$page.props.auth.school.school_code;
    this.student.session_id = this.session_id;
  },
};
</script>

<style></style>
