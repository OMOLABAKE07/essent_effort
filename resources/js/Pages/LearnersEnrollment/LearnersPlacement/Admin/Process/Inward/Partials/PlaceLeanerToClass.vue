<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      :text="loading_text"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body shadow-none">
      <div class="row">
        <div class="col-md-6 mb-2 border-right">
          <div class="card">
            <div class="card-header">FROM</div>
            <div class="card-body">
              <p>
                {{
                  current.plc.previous_school.school_name +
                  " - " +
                  current.plc.previous_school.school_code
                }}
              </p>
              <div class="row">
                <div class="col-md-5">
                  <img
                    style="width: 100%"
                    class="img-fluid"
                    :src="current.plc.user.image"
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
                          v-model="current.plc.user.userid"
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
                          v-model="current.plc.user.lname"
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
                          v-model="current.plc.user.fname"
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
                          v-model="current.plc.user.mname"
                          disabled
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-6 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Date of birth</span>
                    </div>
                    <input
                      type="date"
                      class="form-control"
                      v-model="current.plc.user.dob"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-md-6 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Gender</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="current.plc.user.sex"
                      disabled
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-2">
          <div class="card">
            <div class="card-header">To</div>

            <form @submit.prevent="placeLearnerToClass">
              <VueElementLoading
                :active="catchmentloading"
                :text="loading_text"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="card-body">
                <p>
                  {{
                    current.plc.school_placed.school_name +
                    " - " +
                    current.plc.school_placed.school_code
                  }}
                </p>
                <div class="row">
                  <div class="col-md-12">
                    <div
                      class="alert alert-info"
                      v-if="current.plc.admission.apptype.id == 1"
                    >
                      This Learner was place to this school through
                      <b>{{ current.plc.admission.apptype.apptype_name }}</b>
                      and <br />the Learner Screening Test Score is
                      <b>{{ current.plc.ce_score }}</b>
                    </div>
                    <div
                      class="alert alert-success"
                      v-if="current.plc.admission.apptype.id == 5"
                    >
                      This Learner was place to this school through
                      <b>{{ current.plc.admission.apptype.apptype_name }}</b>
                    </div>
                  </div>
                  <div class="col-md-12 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Classes</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="form.class_school_id"
                        required
                      >
                        <option value="">-- choose --</option>
                        <option
                          v-for="sc in school_classes"
                          :value="sc.id"
                          :key="sc.id"
                        >
                          {{ sc.name }} {{ sc.armname }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="d-block text-right card-footer">
                <button type="submit" class="mr-2 btn btn-primary btn-sm">
                  Place to Class
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="d-block text-right card-footer">
      <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
        Cancel
      </button>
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
    my_modal: Object,
    current: Object,
  },
  data() {
    return {
      loading: false,
      catchmentloading: false,
      loading_text: "",
      form: {},
      catchment_schools: {},
      stat: {},
      school_classes: {},
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("place_learner");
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
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    placeLearnerToClass() {
      this.catchmentloading = true;
      this.loading_text = "Placing learner to Class. Please Wait...";

      var data = {
        placement_id: this.current.plc.id,
        admission_id: this.current.plc.admission_id,
        session_id: this.current.plc.admission.session_id,
        placed_school_id: this.current.plc.school_placed.id,
        class_school_id: this.form.class_school_id,
        user_id: this.current.plc.user_id,
      };
      axios
        .post(
          this.route(
            "learners_enrollment.learner_placement.admin.process.into.place_to_class"
          ),
          data
        )
        .then((res) => {
          if (res.data.status) {
            toastr.success("Learner placed");
            this.$emit("learner-placed");
            this.closeMe();
          } else {
            return this.$swal("Error", res.data.message, "error");
          }
        })
        .catch((er) => {})
        .finally(() => {
          this.catchmentloading = false;
          this.loading_text = "";
        });
    },
  },
  mounted() {
    this.getSchoolClass(this.current.plc.school_placed.id);
  },
};
</script>

<style>
</style>
