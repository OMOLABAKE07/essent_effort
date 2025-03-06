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
                <span class="input-group-text">Treat Status</span>
              </div>
              <select
                name=""
                class="form-control custom-select"
                v-model="form.batch_status"
                required
              >
                <option value="">--Select Process Status--</option>
                <option value="approved">Approve</option>
                <option value="declined">Decline</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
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
      this.$swal({
        icon: "info",
        title: `You Are About To  ${
          this.form.batch_status == "approved" ? "Approve" : "Decline"
        } This Application`,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          let data = {
            batch_status: this.form.batch_status,
            ogsq_student_id: this.form.ogsq_student_id,
            reg_id: this.form.reg_id,
            organization_id: this.form.organization_id,
            batch_no: this.form.batch_no,
          };

          this.loading = true;
          axios
            .post("/ogsq/training_center/admin/certificate/treat_status", {
              data: data,
            })
            .then((res) => {
              this.loading = false;
              toastr.success("Application Treated successfully.");
              eventBus.$emit("reload");
              this.closeMe();
            })
            .catch((err) => {
              this.loading = false;
              this.errors = err.response?.data?.errors || {};
            })
            .finally(() => {});
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    closeMe() {
      this.my_modal.hide("treat");
    },
  },

  mounted() {},
};
</script>
      
      
          