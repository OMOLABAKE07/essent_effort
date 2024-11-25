<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createTeacher" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
          <h4>{{ error_mssg }}</h4>
        </div>
        <div class="row">
          <div class="col-md-3">
            <ImageUpload @imgData="getDataImg($event)" />
          </div>
          <div class="col-md-9">
            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Staff Id</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.staff_id"
                    :required="
                      $page.props.auth.user.teacher &&
                      $page.props.auth.user.teacher.school &&
                      $page.props.auth.user.teacher.school.school_category ==
                        'public'
                    "
                    :readonly="
                      $page.props.auth.user.teacher &&
                      $page.props.auth.user.teacher.school &&
                      $page.props.auth.user.teacher.school.school_category ==
                        'private'
                    "
                  />
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.staff_id
                }}</small>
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
                    <span class="input-group-text">Other Name</span>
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
                    <span class="input-group-text">Date Of Birth</span>
                  </div>
                  <input
                    type="date"
                    class="form-control"
                    v-model="form.date_of_birth"
                    required
                  />
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.date_of_birth
                }}</small>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Email</span>
                  </div>
                  <input
                    type="email"
                    class="form-control"
                    v-model="form.email"
                    required
                  />
                </div>

                <small class="text-danger" v-if="errors">{{
                  errors.email
                }}</small>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Phone</span>
                  </div>
                  <input
                    type="number"
                    class="form-control"
                    v-model="form.phone"
                    required
                  />
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.phone
                }}</small>
              </div>

              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Gender</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    required=""
                    v-model="form.sex"
                  >
                    <option value="">--Select Gender--</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.sex
                }}</small>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Teacher's Type</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    required
                    v-model="form.type"
                  >
                    <option value="">--Select User Type--</option>
                    <option value="teaching">Teaching</option>
                    <option value="non_teaching">Non Teaching</option>
                  </select>
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.type
                }}</small>
              </div>
              <!-- Conditionally render the input for Current role -->
              <div class="col-md-6 mt-3" v-if="form.type === 'non_teaching'">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Current Position</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.current_position"
                    placeholder="Enter Current Position"
                  />
                </div>
                <small class="text-danger" v-if="errors.current_position">{{
                  errors.current_position
                }}</small>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"
                      >Date Of First Appointment</span
                    >
                  </div>
                  <input
                    type="date"
                    class="form-control"
                    v-model="form.date_of_first_appointment"
                    required
                  />
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.date_of_first_appointment
                }}</small>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Employment Status</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.employment_status_id"
                    required
                  >
                    <option value="">--Select--</option>
                    <option
                      v-for="emp in employement_status"
                      :value="emp.id"
                      :key="emp.id"
                    >
                      {{ emp.name }}
                    </option>
                  </select>
                </div>
                <small class="text-danger" v-if="errors">{{
                  errors.employment_status_id
                }}</small>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Grade</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.grade_id"
                    required
                  >
                    <option value="">--Select--</option>
                    <option
                      v-for="(gr, i) in teachers_grade"
                      :key="i"
                      :value="gr.id"
                    >
                      {{ gr.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Specialization</span>
                  </div>

                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.specialization_id"
                    required
                  >
                    <option value="">--Select--</option>
                    <option
                      v-for="(sp, i) in specializations"
                      :key="i"
                      :value="sp.id"
                    >
                      {{ sp.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Date posted to school</span>
                  </div>
                  <input
                    type="date"
                    class="form-control"
                    v-model="form.date_posted_to_school"
                    required
                  />
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <fieldset class="border p-2">
              <legend class="w-auto">Qualifications/Teaching Subject</legend>
              <div class="card mb-3">
                <div class="card-header">
                  Qualification
                  <div class="btn-actions-pane-right">
                    <button
                      type="button"
                      @click="addSearchResult(searchInputs)"
                      class="btn btn-primary btn-sm float-right mr-2"
                    >
                      <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
                      Add Qualifications
                    </button>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Qualification</th>
                          <th>Institution Name</th>
                          <th>Date</th>
                          <th>Is Highest Qualification</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(inp, i) in searchInputs" :key="'inp' + i">
                          <td>{{ i + 1 }}</td>
                          <td>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >Qualification</span
                                >
                              </div>
                              <select
                                name=""
                                class="form-control custom-select"
                                v-model="inp.qualification"
                                :id="`search${i}`"
                                @change="runProcess(i)"
                                required
                              >
                                <option value="">--Select--</option>
                                <option
                                  v-for="(qns, i) in qualifications"
                                  :key="i"
                                  :value="qns.id"
                                >
                                  {{ qns.name }}
                                </option>
                              </select>
                            </div>
                          </td>
                          <td>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >Institution</span
                                >
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="inp.institution_name"
                              />
                            </div>
                          </td>
                          <td>
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Date</span>
                              </div>
                              <select
                                name=""
                                class="form-control custom-select"
                                v-model="inp.qualification_date"
                                required
                              >
                                <option value="">--Select Year--</option>
                                <option
                                  v-for="(year, i) in years"
                                  :key="i"
                                  :value="year"
                                >
                                  {{ year }}
                                </option>
                              </select>
                            </div>
                          </td>
                          <td>
                            <input
                              class="form-check-input highest_qualifications ml-2 mt-1"
                              :id="'flexRadioDefault' + i"
                              type="radio"
                              required
                              name="flexRadioDefault"
                              v-model="inp.is_highest"
                              @click="runProcess(i)"
                            />
                          </td>
                          <td>
                            <button
                              v-if="i > 0"
                              type="button"
                              @click="removeSearchResult(i, searchInputs)"
                              class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash"
                            ></button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <div class="card">
                <div class="card-header">Subject Area.</div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Major Subject</span>
                        </div>

                        <select
                          name=""
                          class="form-control custom-select"
                          v-model="form.majorSubject"
                          required
                        >
                          <option value="">--Select--</option>
                          <option
                            v-for="(sub, i) in teachers_subject"
                            :key="i"
                            :value="sub.id"
                          >
                            {{ sub.subject_name }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Minor Subject</span>
                        </div>

                        <select
                          name=""
                          class="form-control custom-select"
                          v-model="form.minorSubject"
                          required
                        >
                          <option value="">--Select--</option>
                          <option
                            v-for="(subj, i) in teachers_subject"
                            :key="i"
                            :value="subj.id"
                          >
                            {{ subj.subject_name }}
                          </option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </fieldset>
          </div>

          <div
            class="col-md-12 md-3"
            v-if="$page.props.auth.user.user_type_id == 1"
          >
            <fieldset class="border p-2">
              <legend class="w-auto">Select school for this teacher</legend>
              <div class="row">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="school_select.lga"
                      @change="getSchool(school_select)"
                    >
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="school_select.school_category"
                      @change="getSchool(school_select)"
                    >
                      <option value="">--Choose --</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="school_select.school_type"
                      @change="getSchool(school_select)"
                    >
                      <option value="">--Choose --</option>
                      <option
                        v-for="sch_t in school_type"
                        :value="sch_t.id"
                        :key="sch_t.id"
                      >
                        {{ sch_t.type }}
                      </option>
                    </select>
                  </div>
                </div>

                <div class="col-md-4 mb-2">
                  <v-select
                    label="school_name"
                    v-model="school_select.school_id"
                    :options="schools"
                    :required="true"
                  ></v-select>
                </div>
              </div>
            </fieldset>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Create Teacher
        </button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "v-select": vSelect,
  },
  props: ["my_modal", "school_type"],
  data() {
    return {
      errors: {},
      form: {},
      selected: {},
      lgas: [],
      sch_n: "",
      sts: false,
      getClassesLoading: false,
      school_select: {
        school_id: {},
      },
      schools: [],
      loading: false,
      filters: {},
      error_mssg: "",
      employement_status: "",
      teachers_grade: "",
      specializations: [],
      searchInputs: null,
      qualifications: "",
      years: [],
      teachers_subject: "",
    };
  },
  methods: {
    setYears() {
      let currentYear = new Date().getFullYear();
      let startYear = 1980;
      while (startYear <= currentYear) {
        this.years.push(startYear++);
      }
    },

    addSearchResult(searchInputs) {
      this.searchInputs.push({});
    },

    runProcess(ind) {
      this.searchInputs.forEach((item, i) => {
        this.searchInputs[i].is_highest = false;
      });

      this.searchInputs[ind].is_highest = true;
    },

    removeSearchResult(i) {
      this.searchInputs.splice(i, 1);
    },

    createTeacher() {
      this.loading = true;

      let form_data = new FormData();
      let url = this.route("core.users.teachers.add_teacher");
      form_data.append("staff_id", this.form.staff_id);
      form_data.append("lname", this.form.lname);
      form_data.append("fname", this.form.fname);
      form_data.append("mname", this.form.mname);
      form_data.append("current_position", this.form.current_position);
      form_data.append("date_of_birth", this.form.date_of_birth);
      form_data.append("email", this.form.email);
      form_data.append("sex", this.form.sex);
      form_data.append("phone", this.form.phone);
      form_data.append("type", this.form.type);
      form_data.append(
        "date_of_first_appointment",
        this.form.date_of_first_appointment
      );
      form_data.append("employment_status_id", this.form.employment_status_id);
      form_data.append("grade_id", this.form.grade_id);
      form_data.append("specialization_id", this.form.specialization_id);
      form_data.append(
        "date_posted_to_school",
        this.form.date_posted_to_school
      );
      form_data.append("major_subject", this.form.majorSubject);
      form_data.append("minor_subject", this.form.minorSubject);
      form_data.append("qualifications", JSON.stringify(this.searchInputs));
      form_data.append("image", this.form.image);
      form_data.append(
        "school_id",
        this.$page.props.auth.user.user_type_id == 1
          ? this.school_select.school_id.id
          : this.$page.props.auth.school.id
      );

      axios
        .post(url, form_data)
        .then((res) => {
          if (res.status == 209) {
            this.error_mssg = res.data.message;
            toastr.error("Unable to upload");
            return;
          }
          this.error_mssg = "";
          this.closeMe();
          toastr.success("Teacher created Successfully");
          this.$emit("teacher_created");
        })
        .catch((err) => {
          //   toastr.error("Unable to create teacher");
          if (err.response.status >= 500) {
            this.$swal("Error", err.response.data.message, "error");
          } else {
            this.errors = err.response.data.errors;
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getDataImg(data) {
      this.form.image = data;
    },

    closeMe() {
      this.my_modal.hide("create-teacher");
    },

    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },

    getSchool(filters = null) {
      this.loading = true;
      axios
        .post(this.route("core.structure.school.get"), { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    fetch_employement_status() {
      this.loading = true;
      axios
        .get(this.route("employement"))
        .then((res) => {
          this.employement_status = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch employement try again later");
        })
        .finally(() => (this.loading = false));
    },

    get_teachers_grades() {
      this.loading = true;
      axios
        .get(this.route("teachers_grades"))
        .then((res) => {
          this.teachers_grade = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch teachers grades, try again later");
        })
        .finally(() => (this.loading = false));
    },

    fetch_specialization() {
      this.loading = true;
      axios
        .get(this.route("specializations"))
        .then((res) => {
          this.specializations = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch specializations, try again later");
        })
        .finally(() => (this.loading = false));
    },

    qualification() {
      this.loading = true;
      axios
        .get(this.route("qualification"))
        .then((res) => {
          this.qualifications = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch qualification, try again later");
        })
        .finally(() => (this.loading = false));
    },

    get_teachers_subjects() {
      this.loading = true;
      axios
        .get(this.route("teachers_subjects"))
        .then((res) => {
          this.teachers_subject = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch teachers subjects, try again later");
        })
        .finally(() => (this.loading = false));
    },
  },
  mounted() {
    this.fetch_employement_status(),
      this.get_teachers_grades(),
      this.fetch_specialization(),
      (this.searchInputs = [
        { qualification: "", qualification_date: "", institution_name: "" },
      ]),
      this.qualification(),
      this.setYears(),
      this.get_teachers_subjects(),
      this.fetchMoestLgas();
  },
};
</script>


<style scoped>
.padding {
  padding-top: -10px;
}

.display {
  display: none;
}

@media only screen and (max-width: 850px) {
  .mobile_resp {
    padding-bottom: 35px;
  }

  .display {
    display: block;
    margin-left: 10px;
  }
  .mobile_padding {
    padding-bottom: 10px;
  }
  .mobile_padding1 {
    padding-bottom: 40px;
    display: flex;
    justify-content: center;
  }
  .mobile_padding2 {
    display: flex;
    justify-content: center;
    padding-left: 15px;
  }

  .hide_heading {
    display: none;
  }
}
</style>
