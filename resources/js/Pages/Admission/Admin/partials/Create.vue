<template>
  <div class="main-card card">
    <form @submit.prevent="createSession">
      <VueElementLoading
        :active="loading"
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
                class="form-control custom"
                v-model="admission_details.session_id"
              >
                <option value="">--select session--</option>
                <option v-for="s in sessions.data" :value="s.id" :key="s.id">
                  {{ s.session_name }}
                </option>
              </select>
            </div>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Application Type</span>
              </div>
              <select
                class="form-control custom"
                v-model="admission_details.app_types_id"
              >
                <option value="">--select application types--</option>
                <option
                  :value="appType.id"
                  v-for="(appType, index) in app_types"
                  :key="index"
                >
                  {{ appType.apptype_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Type</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="admission_details.school_type"
              >
                <option value="">-- choose --</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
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
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import moment from "moment";
export default {
  props: {
    my_modal: Object,
    sessions: {},
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
  },
  data: () => ({
    admission_details: {
      name: "",
      status: "",
      exam_date_and_time: "",
      cut_off: "",
    },
    errors: null,
    loading: false,
    img: false,
    app_types: {},
  }),

  methods: {
    createSession() {
      this.admission_details.email = "idrizzy29@gmail.com";
      this.loading = true;
      axios
        .post(route("admission.create"), this.admission_details)
        .then((res) => {
          this.loading = false;
          this.img = res.data.qrCode;
          toastr["success"](res.data.message);
          this.$inertia.visit("/admission/setup");
        })
        .catch((err) => {
          this.loading = false;
          toastr["error"](err.response.data.message);
        });
    },

    getAppTypes() {
      this.loading = true;
      axios
        .get(route("admission.getAppType"))
        .then((res) => {
          this.loading = false;
          this.app_types = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr["error"](err.response.data.message);
        });
    },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-card");
    },
  },

  mounted() {
    this.getAppTypes();
  },
};
</script>

<style>
</style>
