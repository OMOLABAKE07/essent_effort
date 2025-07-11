<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      :text="loading_text"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="addToClass" enctype="multipart/form-data">
      <div class="card-body shadow-none">
        <div class="row">
          <div class="col-md-12 mb-2">
            <div class="row mt-3">
              <div class="col-md-5">
                <img
                  style="width: 100%"
                  class="img-fluid"
                  :src="current.image"
                  alt=""
                />
              </div>
              <div class="col-md-7">
                <div class="row">
                  <div class="col-md-12">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Student Id</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="current.userid"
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
                        v-model="current.lname"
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
                        v-model="current.fname"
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
                        v-model="current.mname"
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
                        v-model="current.dob"
                        disabled
                      />
                    </div>
                  </div>
                  <div class="col-md-12 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Gender</span>
                      </div>
                      <select
                        name=""
                        class="form-control"
                        disabled
                        v-model="current.sex"
                      >
                        <option value="">--Select Gender--</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Classes</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="current.class_school_id"
                        required
                      >
                        <option value="">-- choose --</option>
                        <option
                          :value="sch.id"
                          v-for="sch in school_classes"
                          :key="sch.id"
                        >
                          {{ sch.name }} {{ sch.armname }} {{ sch.dept_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-4">
          <div
            class="alert alert-info m-2 text-center"
            style="width: 100% !important"
          >
            <strong>Note:</strong> Please check student's bece result to Place
            into appropriate department
          </div>
          <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="col-md-12">
            <h4 class="mb-3">Bece Result</h4>
            <div class="table-responsive-sm bece">
              <table class="table table-sm table-striped table-hover">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Grade</th>
                  </tr>
                </thead>
                <template v-if="preview_bece.length">
                  <tbody>
                    <tr v-for="(stu, index) in preview_bece" :key="index">
                      <td v-if="stu.score.grade != '-'" scope="row">
                        {{ index + 1 }}
                      </td>
                      <td v-if="stu.score.grade != '-'">
                        {{ stu.subject_name }}
                      </td>
                      <td v-if="stu.score.grade != '-'">
                        {{ stu.score.grade }}
                      </td>
                    </tr>
                  </tbody>
                </template>
                <template v-else>
                  <div class="alert alert-info text-center">
                    <h3>Result not found</h3>
                  </div>
                </template>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Add to Class
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
// import ConfirmDelete from "./Confirm.vue"
export default {
  components: {
    VueElementLoading,
    // ConfirmDelete,
  },
  props: ["current", "my_modal", "lgas", "session"],
  data() {
    return {
      loading: false,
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
      preview_bece: {},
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
      this.my_modal.hide("add-placemet-to-class");
    },

    closeModalAndFetchRecord() {
      this.closeMe();
      this.$emit("created");
    },
    getSchoolClass(school_id) {
      this.loading = true;
      axios
        .get(
          this.route("admission.admin.bece.placement.get_ss1_classes", {
            school_id: school_id,
          })
        )
        .then((res) => {
          this.school_classes = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Get School Class");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    addToClass() {
      this.regLoading = true;
      this.loading = true;
      this.text = "Adding to class please wait...";
      this.current.session_id = this.session;
      // return console.log(this.current)
      this.current.user_identity = this.current.user_id;
      axios
        .post(
          this.route("admission.admin.bece.placement.add_to_class", {
            school_id: this.current.current_sch_id,
          }),
          this.current
        )
        .then((res) => {
          this.$emit("created");
          this.closeMe();
        })
        .catch((err) => {
          if (err.response.data.message) {
            swal("Error", err.response.data.message, "error");
          } else {
            swal("Error", this.getMessage("failedMessage"), "error");
          }
        })
        .finally(() => {
          this.loading = false;
          this.text = "";
        });
    },
    preview_bece_result(filters = null) {
      this.loading = true;
      let learner_id = this.current.userid;
      let uri =
        "/admission/admin/bece/view_dossier/student_preview_bece_result/" +
        learner_id;
      axios
        .get(uri, { filters: filters })
        .then((res) => {
          this.preview_bece = res.data.registrations[0].results;
          this.applicant_no = res.data.registrations[0].applicant_no;
          this.session = res.data.session;
          this.loading = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },

  mounted() {
    this.getSchoolClass(this.current.current_sch_id);
    this.preview_bece_result();
    
  },
};
</script>

<style>
</style>
