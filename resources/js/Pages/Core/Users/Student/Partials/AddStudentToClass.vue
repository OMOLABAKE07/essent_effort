<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createStudent">
      <div class="card-body">
        <!-- <div class="alert alert-info shadow-sm" v-if="error_mssg">
                <h4>{{error_mssg}}</h4>
              </div> -->
        <div class="row">
          <div class="col-md-8 my-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Learner's ID</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.lin"
                placeholder="Enter Learner ID"
              />
            </div>
          </div>
          <div class="col-md-4 my-3">
            <button
              type="button"
              class="btn btn-primary btn-block btn-md"
              @click="getStudentByLIN()"
            >
              Search
            </button>
          </div>
          <div class="col-12">
            <div v-if="details">
              <div class="row">
                <div class="col-md-3">
                  <img :src="details.image" alt="" class="w-100" />
                </div>
                <div class="col-md-9">
                  <table class="table table-bordered table-sm">
                    <tr>
                      <th>Fullname</th>
                      <th>
                        {{
                          details.lname +
                          " " +
                          details.fname +
                          " " +
                          details.lname
                        }}
                      </th>
                    </tr>
                    <tr>
                      <th>Date of Birth</th>
                      <th>{{ details.dob }}</th>
                    </tr>
                    <tr>
                      <th>Address</th>
                      <th>{{ details.address }}</th>
                    </tr>
                    <tr>
                      <th>School Name</th>
                      <th>{{ details.school_name }}</th>
                    </tr>
                    <tr>
                      <th>Class</th>
                      <th>{{ details.class_name }} {{ details.class_desc }}</th>
                    </tr>
                    <tr>
                      <th>Gender</th>
                      <th>{{ details.sex }}</th>
                    </tr>
                  </table>
                </div>
                <div class="col-12 my-2">
                  <span class="mr-3 font-weight-bold"
                    >Please Confirm your details before you create an
                    account</span
                  >
                  <button
                    type="button"
                    class="mr-2 btn btn-link btn-sm"
                    @click.prevent="clearDetails"
                  >
                    No
                  </button>
                  <button
                    type="button"
                    class="btn btn-primary btn-sm"
                    @click.prevent="confirmDetails"
                  >
                    Yes it's me
                  </button>
                </div>
              </div>
            </div>
            <div class="alert alert-danger" v-if="showMessage">
              {{ showMessage }}
            </div>
          </div>
          <div class="col-md-12 my-3" v-if="confirm">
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
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <!-- <button v-if="has_permission('core.structure.school.filter')" type="submit" class="btn btn-primary btn-sm" :disabled="!form.school_id" >Create Student</button> -->
        <button type="submit" class="btn btn-primary btn-sm" v-if="confirm">
          Add Class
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
      form: {
        class_school_id: "",
        lin: "",
      },
      selected: {},
      sch_n: "",
      loading: false,
      showMessage: false,
      filters: {},
      details: false,
      schools: [],
      error_mssg: "",
      school_programmes: [],
      class_school: [],
      getClassesLoading: false,
      confirm: false,
      user_type: "",
      school_category: "",
      school_typ: "",
      allStates: [],
      state_id: "",
      state_lgas: [],
      challenge_values: [],
      dobCorrect: false,
      dobError: false,
      learner_detail: {},
      classes: {},
    };
  },
  methods: {
    getStudentByLIN() {
      this.loading = true;
      this.details = false;
      this.showMessage = false;
      this.confirm = false;

      let url = this.route("core.users.students.get_lin_student");
      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          this.details = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
          this.showMessage = err.response.data.message;
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSchoolClasses() {
      var url = this.route("core.users.students.get_sch_class_to_add_student");
      axios
        .post(url, { sch_code: this.$page.props.auth.school.school_code })
        .then((res) => {
          this.classes = res.data.data;
        })
        .catch((err) => {});
    },
    createStudent() {
      this.loading = true;
      let url = this.route("core.users.students.add_class");
      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          toastr.success(res.data.message);
          this.$emit("student_added");
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error(err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    clearDetails() {
      this.details = false;
      this.confirm = false;
    },
    confirmDetails() {
      this.confirm = true;
    },
    closeMe() {
      this.my_modal.hide("add-student");
    },
  },
  mounted() {
    this.getSchoolClasses();
  },
};
</script>
    