<template>
  <div class="main-card card">
    <form @submit.prevent="updateAdmission">
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Admission Names</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="admission_details.admission_name"
              />
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="admission_details.session_id"
              >
                <option value="">--select session--</option>
                <option v-for="s in sessions" :value="s.id" :key="s.id">
                  {{ s.session_name }}
                </option>
              </select>
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Processing Status</span>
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
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Apply status</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="admission_details.apply_status"
              >
                <option value="">-- choose --</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Amount</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="admission_details.amount"
              />
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Cut Off Mark</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="admission_details.cut_off"
              />
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Exam Date & Time</span>
              </div>
              <input
                type="datetime-local"
                class="form-control"
                v-model="admission_details.exam_date_and_time"
              />
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Resumption Date & Time</span>
              </div>
              <input
                type="datetime-local"
                class="form-control"
                v-model="admission_details.resumption_date_and_time"
              />
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
export default {
  props: {
    my_modal: Object,
    current_admission: {},
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
  },
  data() {
    return {
      admission_details: {
        admission_name: this.current_admission.admission_name,
        session_id: this.current_admission.session_id,
        status: this.current_admission.status,
        apply_status: this.current_admission.apply_status,
        amount: this.current_admission.amount,
        cut_off: this.current_admission.cut_off,
        exam_date_and_time: this.current_admission.exam_date_and_time,
        resumption_date_and_time:
          this.current_admission.resumption_date_and_time,
      },
      sessions: {},
      errors: null,
      loading: false,
      loading_text: "",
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
          route(
            "learners_enrollment.technical_screening_test.admin.setup.update_admission",
            { admission_id: this.current_admission.id }
          ),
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

    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("update-card");
    },
  },

  mounted() {
    this.getAllSessions();
  },
};
</script>

<style>
</style>
