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
                            @change="passSession(admission_details.session_id)"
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
        </div>
        <div class="col-6">
            <Payment :session_data="session_data"  @admissionPaymentSelected="getEmmittedData($event)" />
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
import Payment from "./Payments.vue";
export default {
  props: {
    my_modal: Object,
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
    Payment
  },
  data: () => ({
    admission_details: {},
    sessions: {},
    errors: null,
    loading: false,
    loading_text: "",
    session_data : null
  }),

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
    CreateAdmission() {
      this.loading = true;
      this.loading_text = "Creating admission. Please with...";
      axios
        .post(
          route(
            "learners_enrollment.bece.admin.setup.create_admission"
          ),
          this.admission_details
        )
        .then((res) => {
          toastr.success(res.data.message);
          this.$emit("admission-created");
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
    getEmmittedData($e){
        this.admission_details.admission_payments = $e
    },

    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-card");
    },

    passSession(val){
        this.session_data = val
    }
  },

  mounted() {
    this.getAllSessions();
  },
};
</script>

<style>
</style>
