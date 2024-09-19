<template>
  <div class="main-card card">
    <form @submit.prevent="CreateAdmission">
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="row">
        <div class="col-6">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Session/Term</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="admission_details.sesterm"
                    @change="passSession(admission_details.sesterm.session_id)"
                  >
                    <option value="">-- Select Session/Term --</option>
                    <option
                      v-for="(st, index) in sesterms"
                      :value="st.id"
                      :key="index"
                    >
                      {{ st.session_name + " " + st.term_name }}
                    </option>
                  </select>
                  <has-error
                    :form="admission_details"
                    field="sesterm"
                  ></has-error>
                </div>
              </div>

              <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="admission_details.status"
                  >
                    <option value="">-- choose --</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-6">
          <Payment
            :session_data="session_data"
            @admissionPaymentSelected="getEmmittedData($event)"
          />
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>
    
    <script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import Payment from "../Partials/Payments.vue";
export default {
  props: {
    my_modal: Object,
    current_admission: {},
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
    Payment,
  },
  data() {
    return {
      sessions: {},
      errors: null,
      loading: false,
      loading_text: "",
      session_data: null,
      sesterms: [],
      admission_details: {
        status: this.current_admission.status,
        sesterm: this.current_admission.session_term.id || {},
        session_id: this.current_admission.session_term.session_id,
      },
    };
  },

  methods: {
    getAllSessions() {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      axios
        .get(route("core.structure.calendar.session.index"))
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    updateAdmission() {
      this.loading = true;
      this.loading_text = "Updating admission. Please with...";
      axios
        .put(
          route("learners_enrollment.bece.admin.setup.update_admission", {
            admission_id: this.current_admission.id,
          }),
          this.admission_details
        )
        .then((res) => {
          toastr.success(res.data.message);
          this.$emit("admission-updated");
          this.closeMe();
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getEmmittedData($e) {
      this.admission_details.admission_payments = $e;
    },

    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-card");
    },

    passSession(val) {
      console.log(val, 222);

      this.session_data = val;
    },
    getAllSesTerm() {
      this.setGradeLoading = true;
      axios
        .get(route("api.get_session_term"))
        .then((res) => {
          this.sesterms = res.data.data;
          console.log(this.sesterms, 333);
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Data ", "error");
        })
        .finally((er) => {
          this.setGradeLoading = false;
        });
    },
  },

  mounted() {
    this.getAllSessions();
    this.getAllSesTerm();

    console.log(this.current_admission, 4333);
  },
};
</script>
    
    <style>
</style>
    