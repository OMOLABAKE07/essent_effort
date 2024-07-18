<template>
  <div class="main-card card">
    <form @submit.prevent="changeSchool">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="alert alert-danger" v-if="errorMsg != ''">
          <h6>{{ errorMsg }}</h6>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="alert alert-info">
              Choose from the list of schools for which you are qualified by
              cut-off mark, gender and availablity of space.
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Choose School</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="applicant.new_school_id"
              >
                <option value="">-- choose --</option>
                <option :value="sch.id" v-for="sch in schools" :key="sch.id">
                  {{ sch.school_name }}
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
        <button
          type="submit"
          class="btn btn-primary btn-sm"
          v-if="applicant.new_school_id > 0"
        >
          Change School
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    applicant: Object,
  },
  components: {
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      form: {},
      schools: {},
      errorMsg: "",
    };
  },
  methods: {
    getAvailableSchools() {
      this.loading = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.client.form.get_admission_schools",
            {
              admission_id: this.applicant.admission_id,
            }
          ),
          { sex: this.applicant.user.sex, ce_score: this.applicant.ce_score }
        )
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    changeSchool() {
      this.loading = true;
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.client.form.change_school",
            {
              applicant_id: this.applicant.id,
            }
          ),
          this.applicant
        )
        .then((res) => {
          if (res.data.status) {
            toastr["success"]("School Changed Successfully", "Success");
            this.$emit("schoolChanged");
            this.closeMe();
          } else {
            this.$swal("Error", res.data.message, "error");
          }
        })
        .catch((err) => {
          this.$swal("Error", "Server Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("change-school");
    },
  },
  mounted() {
    this.getAvailableSchools();
  },
};
</script>

<style>
</style>
