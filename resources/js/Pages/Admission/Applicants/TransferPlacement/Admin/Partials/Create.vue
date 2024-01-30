<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="addToClass" enctype="multipart/form-data">
      <div class="card-body shadow-none">
        <div class="card">
          <!-- <div class="card-body">
                <div class="table-responsive">
                    <table  class="table  table-lg table-hover table-striped">
                        <tbody>
                            <tr>
                                <td>Total Transfer quota</td>
                                <td><span class="badge badge-success text-white">{{10}}</span></td>
                                <td>Used</td>
                                <td><span class="badge badge-info text-white">{{8}}</span></td>
                                <th>Available</th>
                                <td><span class="badge badge-danger text-white">{{2}}</span></td>

                            </tr>
                        </tbody>
                    </table>

                </div>
            </div> -->
        </div>
        <div class="row">
          <div class="col-md-12 mb-2">
            <div class="row mt-3">
              <div class="col-md-5">
                <img
                  style="width: 100%"
                  class="img-fluid"
                  :src="current.applicants && current.applicants.image"
                  alt=""
                />
              </div>
              <div class="col-md-7">
                <div class="row">
                  <div
                    class="col-md-12"
                    v-if="current.applicants && current.applicants.learner_id"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Student Id</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="current.applicants.learner_id"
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
                        v-model="current.applicants.lname"
                        disabled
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
                        v-model="current.applicants.fname"
                        disabled
                      />
                    </div>
                  </div>
                  <div class="col-md-12 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Other Name</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="current.applicants.mname"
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
                        v-model="current.applicants.dob"
                        disabled
                      />
                    </div>
                  </div>
                  <div class="col-md-12 mt-3 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Gender</span>
                      </div>
                      <select
                        name=""
                        class="form-control"
                        disabled
                        v-model="current.applicants.gender"
                      >
                        <option value="">--Select Gender--</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Parent FullName</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="current.applicants.p_full_name"
                        required
                        disabled
                      />
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text"
                          >Parent Phone number</span
                        >
                      </div>
                      <input
                        type="number"
                        class="form-control"
                        v-model="current.applicants.p_phone"
                        required
                        disabled
                      />
                    </div>
                  </div>
                  <div class="col-12 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Parent Address</span>
                      </div>
                      <textarea
                        type="text"
                        class="form-control"
                        v-model="current.applicants.p_address"
                        required
                        disabled
                      ></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <div class="card">
              <p class="p-3">PREVIOUS SCHOOL INFORMATION</p>
              <table
                class="table table-striped p-3"
                v-if="current.applicants.prev_school"
              >
                <tr>
                  <td>School Name</td>
                  <td>{{ current.applicants.prev_school.school_name }}</td>
                </tr>
                <tr>
                  <td>School Category</td>
                  <td>{{ current.applicants.prev_sch_category }}</td>
                </tr>
                <tr>
                  <td>School Email</td>
                  <td>{{ current.applicants.prev_sch_email }}</td>
                </tr>
                <tr>
                  <td>School Phone number</td>
                  <td>{{ current.applicants.prev_sch_phone }}</td>
                </tr>
                <tr>
                  <td>School Address</td>
                  <td>{{ current.applicants.prev_school.address }}</td>
                </tr>
                <tr>
                  <td>School State/LGA</td>
                  <td>
                    {{
                      current.applicants.prev_school.lga.state.stname + " State"
                    }}
                    /{{ current.applicants.prev_school.lga.lganame }}
                  </td>
                </tr>
                <tr>
                  <td>School Head</td>
                  <td>{{ current.applicants.prev_sch_head_teacher }}</td>
                </tr>
              </table>
              <table class="table table-striped p-3" v-else>
                <tr>
                  <td>School Name</td>
                  <td>{{ current.applicants.prev_sch_name }}</td>
                </tr>
                <tr>
                  <td>School Category</td>
                  <td>{{ current.applicants.prev_sch_category }}</td>
                </tr>
                <tr>
                  <td>School Email</td>
                  <td>{{ current.applicants.prev_sch_email }}</td>
                </tr>
                <tr>
                  <td>School Phone number</td>
                  <td>{{ current.applicants.prev_sch_phone }}</td>
                </tr>
                <tr>
                  <td>School Address</td>
                  <td>{{ current.applicants.prev_sch_address }}</td>
                </tr>
                <!-- <tr>
                      <td> School State/LGA</td>
                      <td>{{ current.applicants.prev_sch_lgas.lga.state.stname+' State'  }} /{{ current.applicants.prev_school.lga.lganame  }}</td>
                    </tr> -->
                <tr>
                  <td>School Head</td>
                  <td>{{ current.applicants.prev_sch_head_teacher }}</td>
                </tr>
              </table>
            </div>
          </div>
          <div class="col-md-12" v-if="resemblance">
            <VueElementLoading
              :active="mergeLoading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card">
              <p class="p-3">RESEMBLANCE SCHOOL INFORMATION</p>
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
                              {{
                                res.lname + " " + res.fname + " " + res.mname
                              }}
                              <br />
                              <div class="badge badge-danger">
                                {{ res.userid }}
                              </div>
                            </div>
                            <div class="float-right">{{ res.name }}</div>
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

                    <td>
                      <button
                        class="btn btn-sm btn-primary"
                        type="button"
                        v-if="res.userid"
                        @click="mergeStudentRecord(res)"
                      >
                        merge
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- <div class="col-md-12 mt-3">
              <div class="alert alert-info">
                  <p>Add student to class</p>
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Classes</span>
                      </div>
                      <select class="form-control custom-select" v-model="current.class_school_id" required>
                          <option value="">-- choose --</option>
                          <option :value="sch.id" v-for="sch in school_classes" :key="sch.id">{{sch.name}} {{sch.armname}}</option>
                      </select>
                  </div>
                  <p class="mt-4">
                      <strong class="text-danger">Important information</strong> By clicking Admit student to your school, you agree that this applicant would be placed into your school with the selected class.
                  </p>

              </div>
          </div> -->
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Admit student to school
        </button>
      </div>
    </form>
  </div>
</template>

  <script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
  components: {
    VueElementLoading,
  },
  props: ["current", "my_modal"],
  data() {
    return {
      loading: false,
      mergeLoading: false,
      form: { school_placement_id: "" },
      loading1: false,
      secSchools: [],
      school_classes: [],
      errorMssg: "",
      quota: 0,
      secQuota: {},
      secQuotaStatus: true,
      secSchoolInfo: { student_placement_secondary: [] },
      randomNum: 0,
      randText: "",
      prev_school_state: "",
      states: [],
      resemblance: {},
      all_classes: [],
      all_states: [],
      school_type: [],
      lgaOrigin: [],
      prevSchoolLga: [],
      ogunLgas: [],
      lgaLoading: false,
    };
  },
  computed: {
    totalPlaced() {
      if (this.current.school.student_placement.length) {
        return this.current.school.student_placement.length;
      }
      return 0;
    },
  },
  methods: {
    closeMe() {
      this.my_modal.hide("add-to-school");
    },
    fetchStates() {
      axios
        .get(route("api.states_without_ogun"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {});
    },
    fetchClasses() {
      axios
        .get(route("api.get_all_classes"))
        .then((res) => {
          this.all_classes = res.data.all_classes;
        })
        .catch((err) => {});
    },
    fetchAllStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.all_states = res.data;
        })
        .catch((err) => {});
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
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

    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },

    closeModalAndFetchRecord() {
      this.closeMe();
      this.$emit("created");
    },
    getSchoolClass(school_id) {
      this.loading = true;
      axios
        .get(
          this.route("admission.transfer_placement.spa.get_school_classes", {
            school_id: school_id,
          })
        )
        .then((res) => {
          this.school_classes = res.data.data;
        })
        .catch((err) => {
          this.loading = false;

          toastr.error(err.response.data);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    addToClass() {
      this.$swal({
        icon: "info",
        title: "Add student to school",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let data = { ...this.current };

          axios
            .post(
              this.route(
                "admission.transfer_placement.admin_report.admit_student"
              ),
              data
            )
            .then((res) => {
              toastr.success("Student admitted successful");
              this.$emit("created");
              this.closeMe();
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    fetchPrevSchoolLga(prev_school_state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + prev_school_state_id)
        .then((res) => {
          this.prevSchoolLga = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    getNameResemblance() {
      this.loading = true;
      this.loading_text = "fetching Name resemblance.  please wait..";
      axios
        .get(
          route("admission.transfer_placement.spa.get_name_resemblance", {
            applicant_id: this.current.applicant_id,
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
      this.mergeLoading = true;
      this.loading_text = "Merging Student.  please wait..";
      axios
        .post(
          route("admission.transfer_placement.admin_report.merge_student", {
            applicant_id: this.current.applicant_id,
          }),
          { user_id: res.student.user_id }
        )
        .then((res) => {
          this.getNameResemblance();
        })
        .catch((err) => {})
        .finally(() => {
          this.mergeLoading = false;
          this.loading_text = "";
        });
    },
  },

  mounted() {
    this.fetchStates();
    this.fetchClasses();
    this.fetchAllStates();
    this.getSchoolType();
    this.fetchLgaOrigin();
    this.fetchOgunLga();
    if (
      this.current.applicants &&
      this.current.applicants.prev_sch_lgas.state_id
    ) {
      this.fetchPrevSchoolLga(this.current.applicants.prev_sch_lgas.state_id);
    }
    // console.log(this.current)
    this.current.applicants.gender =
      this.current.applicants.gender.toLowerCase();
    this.getSchoolClass(this.current.school_id);
    this.getNameResemblance();
  },
};
</script>

  <style>
</style>
