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
                  current.plc.school.school_name +
                  " - " +
                  current.plc.school.school_code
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
        <div
          class="col-md-6 mb-2"
          v-if="current.school_admission.apply_status == 'active'"
        >
          <div class="card">
            <div class="card-header">To</div>
            <form @submit.prevent="placeToSchool">
              <VueElementLoading
                :active="catchmentloading"
                :text="loading_text"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="card-body">
                <div class="row">
                  <div class="col-12 mb-2">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text">Placement School</div>
                      </div>
                      <select
                        name=""
                        required
                        class="form-control custom-select input-select"
                        v-model="form.school_placement_id"
                        id="one"
                        @change="
                          getPlacementStatistics(form.school_placement_id)
                        "
                      >
                        <option value="">select</option>
                        <option
                          v-for="(ctmtn, ind) in catchment_schools"
                          :key="ind"
                          :value="ctmtn.sec_sch_id"
                        >
                          {{ ctmtn.school_name + "-" + ctmtn.school_code }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="row">
                      <div class="col-12 mb-2">
                        <div
                          class="alert alert-danger"
                          v-if="
                            Number(stat.primary_school_quota) <=
                            Number(stat.primary_school_placed)
                          "
                        >
                          Your School has reached it placement Quota
                        </div>
                      </div>
                      <div class="col-12 mb-2">
                        <div
                          class="alert alert-danger"
                          v-if="
                            Number(stat.secondary_school_quota) <=
                            Number(stat.secondary_school_received)
                          "
                        >
                          The selected School has reached it maximum placable
                          quota
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="d-block text-right card-footer"
                v-if="
                  Number(stat.primary_school_quota) >
                    Number(stat.primary_school_placed) &&
                  Number(stat.secondary_school_quota) >
                    Number(stat.secondary_school_received)
                "
              >
                <button type="submit" class="mr-2 btn btn-primary btn-sm">
                  Place to School
                </button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-md-6 mb-2" v-else>
          <div class="alert alert-danger">
            Sorry. You can not place your learner because the application is
            closed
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
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("place_learner");
    },
    getCatchmentSchool() {
      this.form = {
        pry_sch_id: this.current.plc.school_id,
        session_id: this.current.school_admission.session_id,
        sex: this.current.plc.user.sex,
      };
      axios
        .post(
          this.route(
            "learners_enrollment.learner_placement.admin.process.get_catchment_schools"
          ),
          this.form
        )
        .then((res) => {
          this.catchment_schools = res.data.data;
        })
        .catch((er) => {})
        .finally(() => {});
    },

    getPlacementStatistics(id) {
      this.catchmentloading = true;
      this.loading_text = "loading catchment analysis";
      var data = {
        pry_sch_id: this.current.plc.school_id,
        session_id: this.current.school_admission.session_id,
        admission_id: this.current.school_admission.id,
        sec_sch_id: id,
      };
      axios
        .post(
          this.route(
            "learners_enrollment.learner_placement.admin.process.get_catchment_schools_stat"
          ),
          data
        )
        .then((res) => {
          this.stat = res.data.data;
        })
        .catch((er) => {})
        .finally(() => {
          this.catchmentloading = false;
        });
    },
    placeToSchool() {
      this.catchmentloading = true;
      this.loading_text = "Placing learner to School. Please Wait...";

      var data = {
        pry_sch_id: this.current.plc.school_id,
        session_id: this.current.school_admission.session_id,
        admission_id: this.current.school_admission.id,
        school_placed: this.form.school_placement_id,
        user_id: this.current.plc.user_id,
      };
      axios
        .post(
          this.route(
            "learners_enrollment.learner_placement.admin.process.place_to_school"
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
    this.getCatchmentSchool();
  },
};
</script>

<style>
</style>
