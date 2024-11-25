<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createStudent" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
          <h4>{{ error_mssg }}</h4>
        </div>
        <div class="row">
          <div class="col-md-4">
            <ImageUpload @imgData="getDataImg($event)" />
          </div>
          <div class="col-md-8">
            <div class="row">
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Birth Certificate No</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.birth_cert_no"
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
                    v-model="form.mname"
                    required
                  />
                </div>
              </div>
              <div class="col-md-7 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Date of birth</span>
                  </div>
                  <input
                    type="date"
                    min="01-01-2005"
                    class="form-control"
                    v-model="form.dob"
                    required
                  />
                  <div v-if="dobError == true" class="text-danger">
                    Please enter the student's correct dob!!!
                  </div>
                </div>
              </div>
              <div class="col-md-5 mt-3">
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
              </div>
              <div class="row mt-3 mr-1 ml-1">
                <div class="col-md-6">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">State of origin</span>
                    </div>
                    <select
                      name=""
                      class="form-control custom-select"
                      v-model="state_id"
                      @change="fetch_state_lga(state_id)"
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
                <div class="col-md-6">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Local Govt. of Origin</span
                      >
                    </div>
                    <select
                      required
                      name=""
                      class="form-control custom-select"
                      v-model="form.lga_id"
                    >
                      <option value="">--Select lgas--</option>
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
                <div class="col-md-6 mt-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">State of birth</span>
                    </div>
                    <select
                      name=""
                      class="form-control custom-select"
                      v-model="form.birth_state_id"
                      @change="fetch_state_lga2(form.birth_state_id)"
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
                      <span class="input-group-text">
                        Local Govt. of Birth</span
                      >
                    </div>
                    <select
                      required
                      name=""
                      class="form-control custom-select"
                      v-model="form.lga_of_birth_id"
                    >
                      <option value="">--Select lgas--</option>
                      <option
                        v-for="(lga, i) in birth_state_lgas"
                        :key="i"
                        :value="lga.id"
                      >
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-12 p-3">
                  <span class="font-weight-bold mr-3"
                    >Physically Challenged:</span
                  >
                  <div
                    class="custom-control custom-radio custom-control-inline mt-3 pl-3"
                  >
                    <input
                      v-model="form.physically_challenged"
                      type="radio"
                      class="custom-control-input"
                      id="phy_challenge_yes"
                      name="example"
                      value="yes"
                    />
                    <label class="custom-control-label" for="phy_challenge_yes"
                      >Yes</label
                    >
                  </div>
                  <div
                    class="custom-control custom-radio custom-control-inline"
                  >
                    <input
                      v-model="form.physically_challenged"
                      type="radio"
                      class="custom-control-input"
                      id="phy_challenge_no"
                      name="example"
                      value="no"
                    />
                    <label class="custom-control-label" for="phy_challenge_no"
                      >No</label
                    >
                  </div>
                  <div v-if="form.physically_challenged == 'yes'" class="mt-3">
                    <div class="mt-3 p-3">
                      <b-form-group v-slot="{ ariaDescribedby }">
                        <b-form-checkbox-group
                          id="checkbox-group-2"
                          v-model="challenge_values"
                          :aria-describedby="ariaDescribedby"
                          name="flavour-2"
                        >
                          <b-form-checkbox
                            v-for="chlng in allChallenges"
                            :key="chlng.name"
                            :value="chlng.id"
                          >
                            {{ chlng.name }}
                          </b-form-checkbox>
                        </b-form-checkbox-group>
                      </b-form-group>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div
            class="col-md-12 mt-3"
            v-if="$page.props.auth.user.user_type_id == 1"
          >
            <div class="">
              <p class="text-muted">Select school for this Student</p>
              <div class="row">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="getSchool(filters)"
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
                      v-model="filters.school_category"
                      @change="getSchool(filters)"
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
                      <span class="input-group-text">School type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type"
                      @change="getSchool(filters)"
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
                    v-model="filters.school_id"
                    :options="schools"
                    @input="showSchoolInfo(filters)"
                  ></v-select>
                </div>
              </div>
              <div class="scholl" v-if="sch_n">
                <p>
                  You selected <b>{{ sch_n }}</b> school for this student
                </p>
                <input type="hidden" name="" id="" v-model="form.school_id" />
              </div>
            </div>
          </div>
          <div
            class="col-md-12 px-3"
            v-if="this.$page.props.auth.user.user_type_id !== 1"
          >
            <p class="text-muted">Next, select student's class</p>
            <div class="row">
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Programme</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.programme_id"
                    @change="getClasses(filters.programme_id)"
                  >
                    <option value="">--Choose--</option>
                    <option
                      v-for="(program, i) in school_programmes"
                      :key="i"
                      :value="program.id"
                    >
                      {{ program.name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span
                      class="input-group-text"
                      v-if="getClassesLoading == true"
                      ><i class="fa fa-spinner fa-pulse fa-1x"></i
                    ></span>
                    <span class="input-group-text" v-else>Class</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.class_school_id"
                  >
                    <option value="">--Select Class--</option>
                    <option
                      v-for="(cl_sch, i) in class_school"
                      :key="i"
                      :value="cl_sch.id"
                    >
                      {{ cl_sch.name }}{{ cl_sch.armname }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button
          v-if="has_permission('core.structure.school.filter')"
          type="submit"
          class="btn btn-primary btn-sm"
          :disabled="!form.school_id"
        >
          Create Student
        </button>
        <button v-else type="submit" class="btn btn-primary btn-sm">
          Create Student
        </button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "v-select": vSelect,
  },
  props: ["my_modal", "lgas", "school_type"],
  data() {
    return {
      form: {},
      selected: {},
      sch_n: "",
      loading: false,
      filters: {},
      schools: [],
      error_mssg: "",
      school_programmes: [],
      class_school: [],
      getClassesLoading: false,
      user_type: "",
      school_category: "",
      school_typ: "",
      allStates: [],
      state_id: "",
      state_lgas: [],
      challenge_values: [],
      dobCorrect: false,
      dobError: false,
    };
  },
  methods: {
    subtractYears(dob, numOfYears, date = new Date()) {
      var maxDate = new Date(date.getTime());
      maxDate.setFullYear(maxDate.getFullYear() - numOfYears);

      dob.setFullYear(dob.getFullYear());

      var dobyear = dob.toLocaleString("default", { year: "numeric" });
      var maxyear = maxDate.toLocaleString("default", { year: "numeric" });

      if (maxyear < dobyear || dobyear < 2000) {
        this.dobError = true;
        this.dobCorrect = false;
      } else {
        this.dobCorrect = true;
      }
    },
    createStudent() {
      this.subtractYears(new Date(this.form.dob), 2);
      if (this.dobCorrect == true) {
        this.loading = true;
        let url = this.route("core.users.students.add_student");
        let form_data = new FormData();
        form_data.append("birth_cert_no", this.form.birth_cert_no);
        form_data.append("lname", this.form.lname);
        form_data.append("fname", this.form.fname);
        form_data.append("mname", this.form.mname);
        form_data.append("sex", this.form.sex);
        form_data.append("dob", this.form.dob);
        form_data.append("lga_id", this.form.lga_id);
        form_data.append("birth_state_id", this.form.birth_state_id);
        form_data.append("lga_of_birth_id", this.form.lga_of_birth_id);
        form_data.append(
          "physically_challenged",
          this.form.physically_challenged
        );
        form_data.append(
          "challenge_values",
          JSON.stringify(this.challenge_values)
        );
        if (this.$page.props.auth.user.user_type_id !== 1) {
          form_data.append("class_id", this.form.class_school_id);
        } else {
          form_data.append("class_id", "notset");
        }
        form_data.append("school_id", this.form.school_id);
        form_data.append("image", this.form.image);

        axios
          .post(url, form_data)
          .then((res) => {
            this.loading = false;
            if (res.status == 209) {
              this.error_mssg = res.data.message;
              toastr.error("Unable to upload");
              return;
            }
            this.closeMe();
            toastr.success("Student created Successfully");
            this.$emit("student_created");
          })
          .catch((err) => {
            this.loading = false;
            toastr.error("Unable to create student");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },
    getDataImg(data) {
      this.form.image = data;
    },
    closeMe() {
      this.my_modal.hide("create-student");
    },
    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    showSchoolInfo(data) {
      this.sch_n = data.school_id.school_name;
      this.form.school_id = data.school_id.id;
    },
    getSchoolProgrammes(id) {
      let url = this.route("api.school_programme", { school_id: id });
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
        // console.log(res.data.data);
        // if(this.school_typ == 1){
        //     this.school_programmes = res.data.data.filter(el=>{
        //         if (el.id != 1 ){
        //             return true;
        //         }
        //     })
        // }
      });
    },
    getClasses(id) {
      this.getClassesLoading = true;
      let url = this.route("api.get_school_classes", { programme_id: id });
      axios
        .get(url)
        .then((res) => {
          this.class_school = res.data.data;
          // console.log(res.data.data)
          if (this.school_typ == 1) {
            if (id == 3) {
              this.class_school = res.data.data.filter((el) => {
                if (el.name == "PRY 1") {
                  return true;
                }
              });
            }
          }
        })
        .catch((err) => {})
        .finally(() => (this.getClassesLoading = false));
    },
    getAllPhysicalChallenges() {
      this.loading = true;
      axios
        .get(this.route("core.users.students.uncompleted.physical_challenges"))
        .then((res) => {
          this.allChallenges = res.data;
        })
        .catch((err) => {
          // toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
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
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },
    fetch_state_lga(id) {
      this.loading = true;
      axios
        .get(this.route("api.lgas", { id: id }))
        .then((res) => {
          this.state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.loading = false));
    },
    fetch_state_lga2(id) {
      this.loading = true;
      axios
        .get(this.route("api.lgas", { id: id }))
        .then((res) => {
          this.birth_state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.loading = false));
    },
  },
  mounted() {
    if (this.$page.props.auth.user.user_type_id !== 1) {
      this.getSchoolProgrammes(this.$page.props.auth.school.id);
      this.form.school_id = this.$page.props.auth.school.id;
    }
    this.user_type = this.$page.props.auth.user.user_type.id;
    this.school_category = this.$page.props.auth.school.school_category;
    this.school_typ = this.$page.props.auth.school.school_type_id;
    // console.log(this.user_type, this.school_category, this.school_typ)
    this.getAllStates();
    this.getAllPhysicalChallenges();
    this.fetch_state_lga(0);
    this.fetch_state_lga2(0);
  },
};
</script>
