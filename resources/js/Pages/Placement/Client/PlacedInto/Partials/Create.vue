<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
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
                          {{ sch.name }} {{ sch.armname }}
                        </option>
                      </select>
                    </div>
                  </div>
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
import ConfirmDelete from "./Confirm.vue";
export default {
  components: {
    VueElementLoading,
    ConfirmDelete,
  },
  props: ["current", "my_modal", "lgas"],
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
    save() {
      if (!this.form.school_placement_id == null) {
        return toastr.error("You need to select at least one school");
      }
      let payload = {
        user_id: this.current.user.id,
        registration_b4_placement: this.current.id,
        primary_school_id: this.current.school.id,
        school_placed: this.form.school_placement_id,
      };
      this.loading = true;
      axios
        .post(this.route("placements.client.create"), payload)
        .then((res) => {
          this.$emit("created");
          this.closeMe();
          toastr.success("Added successfully");
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          if (err.response.status == 405) {
            toastr.error(
              "Selected Secondary school  has exceeded its quota limit"
            );
            this.errorMssg =
              "Selected Secondary school  has exceeded its quota limit";
          } else if (err.response.status == 400) {
            toastr.error(err.response.data);
            this.errorMssg =
              "Quota not set for selected secondary school, please contact your ZEO";
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },

    closeModalAndFetchRecord() {
      this.closeMe();
      this.$emit("created");
    },
    getSchoolClass(school_id) {
      this.loading = true;
      axios
        .get(
          this.route("placements.client.get_jss1_classes", {
            school_id: school_id,
          })
        )
        .then((res) => {
          this.school_classes = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
          if (err.response.status == 405) {
            toastr.error(
              "Selected Secondary school  has exceeded its quota limit"
            );
            this.errorMssg =
              "Selected Secondary school  has exceeded its quota limit";
          } else if (err.response.status == 400) {
            toastr.error(err.response.data);
            this.errorMssg =
              "Quota not set for selected secondary school, please contact your ZEO";
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    addToClass() {
      this.regLoading = true;
      axios
        .post(
          this.route("placements.client.add_to_class", {
            school_id: this.current.secondary_school.id,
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
        });
    },
  },

  mounted() {
    // console.log(this.current)
    this.getSchoolClass(this.current.secondary_school.id);
  },
};
</script>

<style>
</style>
