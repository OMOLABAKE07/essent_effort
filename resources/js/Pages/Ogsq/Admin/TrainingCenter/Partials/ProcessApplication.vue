<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="submitForm">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mt-2 mb-1">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Process Status</span>
              </div>
              <select
                name=""
                class="form-control custom-select"
                v-model="form.process_status"
                required
              >
                <option value="">--Select Process Status--</option>
                <option value="rejected">Reject</option>
                <option value="approved">Approve</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Process Application Status
        </button>
      </div>
    </form>
  </div>
</template>
        <script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  props: ["my_modal", "current"],
  data() {
    return {
      form: this.current,
      loading: false,
      filters: {},
      errors: {},
      lgas: {},
      skill_area: {},
      qualifications: [],
    };
  },
  methods: {
    submitForm() {
      let data = {
        process_status: this.form.process_status,
        id: this.form.id,
      };

      this.loading = true;
      axios
        .put("/ogsq/training_center/process-application/" + data.id, data)
        .then((res) => {
          this.loading = false;
          this.my_modal.hide("process-train-center");
          this.$emit("dcreate");
          eventBus.$emit("reload");

          toastr.success("Application Processed successfully.");
        })
        .catch((err) => {
          this.loading = false;
          this.errors = err.response?.data?.errors || {};
        })
        .finally(() => {});
    },

    closeMe() {
      this.my_modal.hide("process-train-center");
    },
  },

  mounted() {},
};
</script>
    
    
        